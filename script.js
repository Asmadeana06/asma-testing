// ============================================
// KVSP1 EDU ASSISTANT - SCRIPT UTAMA
// ============================================

// Konfigurasi
const CONFIG = {
    API_URL: 'api.php',
    PROJECT_FOLDER: '', // Diubah menjadi kosong untuk path relatif
    ANIMATION_DELAY: 300,
    TYPING_SPEED: 1000
};

// State Aplikasi
let appState = {
    isAdminLoggedIn: false,
    currentUser: null,
    isTyping: false,
    messageHistory: []
};

// Cache DOM Elements
const DOM = {
    chatMessages: document.getElementById('chatMessages'),
    userInput: document.getElementById('userInput'),
    sendBtn: document.getElementById('sendBtn'),
    adminBtn: document.getElementById('adminBtn'),
    loginModal: document.getElementById('loginModal'),
    closeLogin: document.getElementById('closeLogin'),
    loginBtn: document.getElementById('loginBtn'),
    suggestionBtns: document.querySelectorAll('.suggestion-btn'),
    passwordInput: document.getElementById('password'),
    usernameInput: document.getElementById('username'),
    imageModal: document.getElementById('imageModal'),
    modalImage: document.getElementById('modalImage')
};

// ============================================
// FUNGSI UTAMA API
// ============================================

/**
 * Fungsi untuk berkomunikasi dengan API
 * @param {string} action - Tindakan API
 * @param {Object} data - Data yang dihantar
 * @returns {Promise} - Response dari API
 */
async function apiCall(action, data = {}) {
    try {
        console.log(`API Call: ${action}`, data);
        
        const formData = new FormData();
        formData.append('action', action);
        
        for (const key in data) {
            if (data[key] !== undefined && data[key] !== null) {
                formData.append(key, data[key]);
            }
        }
        
        const response = await fetch(CONFIG.API_URL, {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        console.log('API Response:', result);
        return result;
        
    } catch (error) {
        console.error('API Error:', error);
        showNotification('Ralat rangkaian. Sila periksa sambungan internet anda.', 'error');
        return { 
            success: false, 
            message: 'Ralat rangkaian. Sila cuba lagi.' 
        };
    }
}

// ============================================
// FUNGSI CHATBOT - DIPERBAIKI UNTUK PEPERIKSAAN
// ============================================

/**
 * Tambah mesej ke chat dengan animasi
 * @param {string} text - Teks mesej
 * @param {boolean} isUser - Adakah mesej dari pengguna
 * @param {string} filePath - Path fail (jika ada)
 */
function addMessage(text, isUser = false, filePath = null) {
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('message');
    messageDiv.classList.add(isUser ? 'user-message' : 'bot-message');
    
    // Setup animation
    messageDiv.style.opacity = '0';
    messageDiv.style.transform = isUser ? 'translateX(30px)' : 'translateX(-30px)';
    
    // Format teks dengan HTML
    let formattedText = text;
    
    // Jika ada file path, tambah preview
    if (filePath) {
        // Pastikan path adalah relatif dari root
        const fullPath = filePath.startsWith('http') ? filePath : filePath;
        const fileExt = filePath.split('.').pop().toLowerCase();
        
        if (fileExt === 'pdf') {
            formattedText += `<br><a href="${fullPath}" target="_blank" class="file-pdf-link">
                <i class="fas fa-file-pdf"></i> Buka PDF
            </a>`;
        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExt)) {
            formattedText += `<br><img src="${fullPath}" alt="Preview" class="chat-image" 
                onclick="openImageModal('${fullPath}')">`;
        }
    }
    
    messageDiv.innerHTML = formattedText;
    DOM.chatMessages.appendChild(messageDiv);
    
    // Animate in
    setTimeout(() => {
        messageDiv.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        messageDiv.style.opacity = '1';
        messageDiv.style.transform = 'translateX(0)';
        smoothScrollToBottom(DOM.chatMessages);
    }, 10);
    
    // Simpan dalam history
    appState.messageHistory.push({
        text,
        isUser,
        timestamp: new Date().toISOString(),
        filePath
    });
    
    // Limit history to 50 messages
    if (appState.messageHistory.length > 50) {
        appState.messageHistory.shift();
    }
}

/**
 * Tunjukkan indikator mengetik
 * @returns {HTMLElement} - Elemen typing indicator
 */
function showTypingIndicator() {
    const typingDiv = document.createElement('div');
    typingDiv.classList.add('message', 'bot-message');
    typingDiv.innerHTML = `
        <div class="typing-indicator">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    `;
    
    typingDiv.style.opacity = '0';
    DOM.chatMessages.appendChild(typingDiv);
    
    setTimeout(() => {
        typingDiv.style.transition = 'opacity 0.3s ease';
        typingDiv.style.opacity = '1';
        smoothScrollToBottom(DOM.chatMessages);
    }, 10);
    
    appState.isTyping = true;
    return typingDiv;
}

/**
 * Sembunyikan indikator mengetik
 * @param {HTMLElement} typingIndicator - Elemen typing indicator
 */
function hideTypingIndicator(typingIndicator) {
    if (typingIndicator && typingIndicator.parentNode) {
        typingIndicator.style.opacity = '0';
        setTimeout(() => {
            if (typingIndicator.parentNode) {
                DOM.chatMessages.removeChild(typingIndicator);
            }
        }, 300);
    }
    appState.isTyping = false;
}

/**
 * Proses soalan pengguna dan dapatkan jawapan - DIPERBAIKI UNTUK PEPERIKSAAN
 * @param {string} question - Soalan dari pengguna
 * @returns {Promise<string>} - Jawapan dalam format HTML
 */
async function processQuestion(question) {
    question = question.toLowerCase().trim();
    
    // Simpan soalan untuk analitik (contoh)
    console.log('User question:', question);
    
    // Kategori soalan - DIPERBAIKI DENGAN KATA KUNCI PEPERIKSAAN
    let category = '';
    const keywords = {
        'aktiviti': ['aktiviti', 'acara', 'program', 'event', 'karnival', 'sukan'],
        'takwim': ['takwim', 'jadual', 'kalendar', 'cuti', 'timetable', 'akademik', 'semester'],
        'pensyarah': ['pensyarah', 'cikgu', 'pengajar', 'lecturer', 'teacher', 'guru'],
        'pengurusan': ['pengurusan', 'pihak', 'management', 'admin', 'ketua'],
        'pencapaian': ['pencapaian', 'achievement','kejayaan', 'sumbangan', 'prestasi'],
        'guru_bertugas': ['guru bertugas', 'jadual bertugas', 'bertugas', 'tugas'],
        'peperiksaan': ['peperiksaan', 'exam', 'ujian', 'test', 'final', 'midterm', 'quiz', 'kuiz', 'sijil', 'kertas', 'soalan', 'jawapan', 'markah']
    };
    
    // Cari kategori berdasarkan keyword
    for (const [cat, words] of Object.entries(keywords)) {
        if (words.some(word => question.includes(word))) {
            category = cat;
            break;
        }
    }
    
    // Jika ada kategori, dapatkan maklumat dari API
    if (category) {
        try {
            const result = await apiCall('get_info', { category });
            
            if (result.success && result.data && result.data.length > 0) {
                const displayName = getCategoryDisplayName(category);
                
                // FORMAT KHAS UNTUK PEPERIKSAAN
                if (category === 'peperiksaan') {
                    return formatExamResponse(result.data, question);
                }
                
                let response = `<strong>📅 ${displayName}:</strong><br><br>`;
                
                result.data.forEach((item, index) => {
                    response += `<div class="info-box" style="animation-delay: ${index * 0.1}s">`;
                    
                    // Format berdasarkan kategori
                    if (category === 'pensyarah' || category === 'pengurusan') {
                        response += `<strong>👤 ${item.title}</strong><br>`;
                        if (item.position) {
                            response += `<em>${item.position}</em><br>`;
                        }
                    } else if (category === 'peperiksaan') {
                        response += `<strong>📝 ${item.title}</strong>`;
                        if (item.date && item.date !== '0000-00-00') {
                            response += ` <small style="color: #666;">(${formatDate(item.date)})</small>`;
                        }
                        response += `<br>`;
                        if (item.position) {
                            response += `<em>${item.position}</em><br>`;
                        }
                    } else {
                        response += `<strong>📌 ${item.title}</strong>`;
                        if (item.date && item.date !== '0000-00-00') {
                            response += ` <small style="color: #666;">(${formatDate(item.date)})</small>`;
                        }
                        response += `<br>`;
                    }
                    
                    // Deskripsi
                    if (item.description) {
                        response += `${item.description}<br>`;
                    }
                    
                    // File (jika ada)
                    if (item.file_path && item.file_path.trim() !== '') {
                        // Gunakan path langsung dari database
                        const fullPath = item.file_path;
                        const fileExtension = item.file_path.split('.').pop().toLowerCase();
                        
                        if (fileExtension === 'pdf') {
                            response += `
                            <div style="margin-top: 10px;">
                                <a href="${fullPath}" target="_blank" class="file-pdf-link">
                                    <i class="fas fa-file-pdf"></i> 📄 Buka PDF
                                </a>
                            </div>`;
                        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
                            response += `
                            <div style="margin-top: 10px;">
                                <img src="${fullPath}" alt="${item.title}" class="chat-image" 
                                     onclick="openImageModal('${fullPath}')">
                                <br>
                                <small style="color: #9ca3af;">🖱️ Klik gambar untuk lihat saiz penuh</small>
                            </div>`;
                        }
                    }
                    
                    response += `</div>`;
                });
                
                return response;
                
            } else {
                // Jawapan khusus jika tiada maklumat peperiksaan
                if (category === 'peperiksaan') {
                    return `
                    <strong>📚 Maklumat Peperiksaan</strong><br><br>
                    <div style="background: #fff3e0; padding: 15px; border-radius: 10px; border-left: 4px solid #ff9800;">
                        <i class="fas fa-info-circle"></i> Tiada jadual peperiksaan terkini ditemui.<br><br>
                        <strong>Sila hubungi:</strong><br>
                        📍 Unit Peperiksaan KVSP1<br>
                        📞 04-1234567<br>
                        📧 peperiksaan@kvsp1.edu.my
                    </div>
                    `;
                }
                return `Maaf, tiada maklumat ${getCategoryDisplayName(category)} buat masa ini.`;
            }
            
        } catch (error) {
            console.error('Error processing question:', error);
            return "Maaf, terdapat ralat ketika memproses soalan anda. Sila cuba lagi.";
        }
    }
    
    // Jawapan untuk soalan umum - DITAMBAH UNTUK PEPERIKSAAN
    const generalResponses = {
        'alamat': "<strong>📍 Lokasi KVSP1:</strong><br><br>Kolej Vokasional Sungai Petani 1<br>08000 Sungai Petani, Kedah<br>📞 Tel: 09-4221234<br>📧 Email: info@kvsp1.edu.my<br><br>🕒 Waktu Operasi:<br>Isnin - Khamis: 8:00 AM - 5:00 PM<br>Jumaat: 8:00 AM - 12:15 PM, 2:45 PM - 5:00 PM",
        
        'maklumat': "<strong>ℹ️ Tentang KVSP1:</strong><br><br>Kolej Vokasional Sungai Petani 1 (KVSP1) merupakan institusi pendidikan vokasional yang menawarkan pelbagai program teknikal dan vokasional untuk pelajar.<br><br>🏆 <strong>Misi:</strong> Melahirkan graduan vokasional yang berdaya saing, beretika dan berinovasi.<br>🎯 <strong>Visi:</strong> Menjadi institusi vokasional terunggul di peringkat kebangsaan.",
        
        'hello': "Hai! 👋 Saya KVSP1 Edu Assistant. Saya di sini untuk membantu anda dengan maklumat terkini tentang Kolej Vokasional Sungai Petani 1.<br><br>Bagaimana saya boleh membantu anda hari ini?",
        
        'terima kasih': "Sama-sama! 😊<br>Jika anda ada sebarang pertanyaan lain tentang KVSP1, jangan segan untuk bertanya.<br><br>📚 <em>\"Ilmu tanpa amal ibarat pokok tanpa buah\"</em>",
        
        'bantuan': "<strong>🆘 Cara Penggunaan:</strong><br><br>1️⃣ <strong>Tanya secara langsung</strong> dalam kotak teks di bawah<br>2️⃣ <strong>Klik butang cadangan soalan</strong> untuk soalan lazim<br>3️⃣ <strong>Admin login</strong> untuk menguruskan maklumat<br><br>📋 <strong>Contoh soalan:</strong><br>• 'Apa aktiviti bulan depan?'<br>• 'Siapa pensyarah Kejuruteraan?'<br>• 'Bila tarikh cuti penggal?'<br>• 'Jadual guru bertugas minggu ini'<br>• 'Jadual peperiksaan semester'",
        
        'peperiksaan': `
            <strong>📚 Sistem Peperiksaan KVSP1</strong><br><br>
            
            <div style="background: #e3f2fd; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #2196f3;">
                <strong><i class="fas fa-info-circle"></i> Jenis Peperiksaan:</strong><br>
                • Peperiksaan Akhir Semester<br>
                • Peperiksaan Pertengahan Semester<br>
                • Kuiz & Ujian Berterusan<br>
                • Peperiksaan Sijil Vokasional<br>
                • Peperiksaan Amali
            </div>
            
            <div style="background: #f3e5f5; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #9c27b0;">
                <strong><i class="fas fa-calendar-check"></i> Prosedur Peperiksaan:</strong><br>
                • Semakan Jadual: 2 minggu sebelum peperiksaan<br>
                • Tempoh Peperiksaan: 2-3 minggu<br>
                • Keputusan: 4-6 minggu selepas peperiksaan<br>
                • Rayuan: Dalam tempoh 7 hari selepas keputusan
            </div>
            
            <div style="background: #e8f5e9; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #4caf50;">
                <strong><i class="fas fa-phone-alt"></i> Hubungi Unit Peperiksaan:</strong><br>
                📞 04-1234567 (Ext: 123)<br>
                📧 peperiksaan@kvsp1.edu.my<br>
                🏢 Blok Pentadbiran, Tingkat 2
            </div>
            
            <strong>📝 Contoh soalan peperiksaan:</strong><br>
            <div class="info-item">"Jadual peperiksaan akhir semester"</div>
            <div class="info-item">"Tarikh peperiksaan pertengahan semester"</div>
            <div class="info-item">"Peperiksaan sijil kejuruteraan"</div>
            <div class="info-item">"Jadual ujian berterusan"</div>
            <div class="info-item">"Bila peperiksaan akhir tahun?"</div>
        `
    };
    
    // Cari jawapan yang sesuai
    for (const [key, response] of Object.entries(generalResponses)) {
        if (question.includes(key)) {
            return response;
        }
    }
    
    // Jika tidak faham soalan
    return `
    Maaf, saya tidak faham soalan anda. 😅<br><br>
    
    <strong>💡 Cubalah soalan seperti:</strong><br>
    <div class="info-item">"Jadual peperiksaan akhir semester"</div>
    <div class="info-item">"Tarikh peperiksaan pertengahan semester"</div>
    <div class="info-item">"Peperiksaan sijil kejuruteraan"</div>
    <div class="info-item">"Jadual ujian berterusan"</div>
    <div class="info-item">"Apa aktiviti yang akan datang?"</div>
    <div class="info-item">"Siapa pensyarah Matematik?"</div>
    <div class="info-item">"Maklumat Takwim Pengajian Akademik?"</div>
    <div class="info-item">"Bila tarikh cuti semester?"</div>
    
    <br>
    Atau klik butang cadangan soalan di atas untuk bantuan pantas.
    `;
}

/**
 * Format response khusus untuk peperiksaan
 * @param {Array} exams - Data peperiksaan
 * @param {string} question - Soalan asal
 * @returns {string} - Response yang diformat
 */
function formatExamResponse(exams, question) {
    let response = `<strong>📚 Jadual Peperiksaan KVSP1</strong><br><br>`;
    
    // Klasifikasikan peperiksaan
    const today = new Date();
    const nextWeek = new Date();
    nextWeek.setDate(today.getDate() + 7);
    
    const upcomingExams = [];
    const pastExams = [];
    const noDateExams = [];
    
    exams.forEach(exam => {
        const examDate = exam.date && exam.date !== '0000-00-00' ? new Date(exam.date) : null;
        
        if (!examDate) {
            noDateExams.push(exam);
        } else if (examDate >= today) {
            upcomingExams.push(exam);
        } else {
            pastExams.push(exam);
        }
    });
    
    // Urutkan peperiksaan akan datang
    upcomingExams.sort((a, b) => new Date(a.date) - new Date(b.date));
    
    // Tunjukkan peperiksaan akan datang dulu
    if (upcomingExams.length > 0) {
        response += `<div style="background: #e8f5e9; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #4caf50;">
            <strong><i class="fas fa-calendar-alt"></i> PEPERIKSAAN AKAN DATANG (${upcomingExams.length})</strong>
        </div>`;
        
        upcomingExams.forEach((exam, index) => {
            const examDate = new Date(exam.date);
            const daysUntil = Math.ceil((examDate - today) / (1000 * 60 * 60 * 24));
            
            let statusBadge = '';
            if (daysUntil === 0) {
                statusBadge = `<span style="background: #f44336; color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-left: 10px;">HARI INI</span>`;
            } else if (daysUntil <= 3) {
                statusBadge = `<span style="background: #ff9800; color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-left: 10px;">${daysUntil} HARI LAGI</span>`;
            } else if (daysUntil <= 7) {
                statusBadge = `<span style="background: #2196f3; color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-left: 10px;">${daysUntil} HARI LAGI</span>`;
            }
            
            response += `
            <div class="info-box" style="animation-delay: ${index * 0.1}s">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: #f44336; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            📝
                        </div>
                        <div>
                            <strong style="font-size: 1.1rem;">${exam.title}</strong>
                            ${statusBadge}
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; margin: 10px 0;">
                    <div style="background: #e3f2fd; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-calendar-day" style="color: #2196f3;"></i>
                        <strong>${formatDate(exam.date)}</strong>
                    </div>
                    
                    ${exam.position ? `
                    <div style="background: #f3e5f5; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-graduation-cap" style="color: #9c27b0;"></i>
                        <span>${exam.position}</span>
                    </div>
                    ` : ''}
                </div>
                
                ${exam.description ? `
                <div style="margin-top: 10px; padding: 12px; background: #f9f9f9; border-radius: 8px; border-left: 3px solid #00acc1;">
                    ${exam.description}
                </div>
                ` : ''}
                
                ${exam.file_path && exam.file_path.trim() !== '' ? `
                <div style="margin-top: 15px;">
                    ${getFilePreview(exam.file_path, exam.title)}
                </div>
                ` : ''}
            </div>`;
        });
    }
    
    // Tunjukkan peperiksaan lepas jika diminta
    if (pastExams.length > 0 && question.includes('lepas') || question.includes('lalu')) {
        response += `<div style="background: #f5f5f5; padding: 15px; border-radius: 10px; margin: 20px 0; border-left: 4px solid #9e9e9e;">
            <strong><i class="fas fa-history"></i> PEPERIKSAAN LEPAS (${pastExams.length})</strong>
        </div>`;
        
        pastExams.slice(0, 3).forEach((exam, index) => {
            response += `
            <div class="info-box" style="animation-delay: ${index * 0.1}s; opacity: 0.8;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: #9e9e9e; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        ✓
                    </div>
                    <div>
                        <strong>${exam.title}</strong><br>
                        <small style="color: #666;">${formatDate(exam.date)} • ${exam.position || ''}</small>
                    </div>
                </div>
            </div>`;
        });
    }
    
    // Jika tiada peperiksaan akan datang
    if (upcomingExams.length === 0) {
        response += `
        <div style="background: #fff3e0; padding: 20px; border-radius: 10px; text-align: center; margin: 20px 0;">
            <i class="fas fa-calendar-times" style="font-size: 3rem; color: #ff9800; margin-bottom: 15px;"></i>
            <h3 style="color: #ff9800; margin-bottom: 10px;">Tiada Peperiksaan Akan Datang</h3>
            <p>Sila hubungi Unit Peperiksaan untuk maklumat terkini.</p>
            <div style="margin-top: 15px;">
                <a href="mailto:peperiksaan@kvsp1.edu.my" style="display: inline-flex; align-items: center; gap: 8px; background: #ff9800; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-envelope"></i> Email Unit Peperiksaan
                </a>
            </div>
        </div>`;
    }
    
    // Footer info
    response += `
    <div style="margin-top: 25px; padding: 15px; background: linear-gradient(135deg, #1a237e 0%, #283593 100%); color: white; border-radius: 10px;">
        <strong><i class="fas fa-info-circle"></i> Maklumat Peperiksaan</strong><br>
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-top: 10px;">
            <div>
                <i class="fas fa-phone"></i> 04-1234567<br>
                <small>Ext: 123 (Unit Peperiksaan)</small>
            </div>
            <div>
                <i class="fas fa-envelope"></i> peperiksaan@kvsp1.edu.my<br>
                <small>Waktu Operasi: 8:00 AM - 5:00 PM</small>
            </div>
        </div>
    </div>`;
    
    return response;
}

/**
 * Dapatkan preview fail
 * @param {string} filePath - Path fail
 * @param {string} title - Tajuk fail
 * @returns {string} - HTML untuk preview
 */
function getFilePreview(filePath, title) {
    const fullPath = filePath;
    const fileExtension = filePath.split('.').pop().toLowerCase();
    
    if (fileExtension === 'pdf') {
        return `
        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="${fullPath}" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #f44336 0%, #ef5350 100%); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 15px rgba(244, 67, 54, 0.2);">
                <i class="fas fa-file-pdf"></i> 📄 Buka Jadual Peperiksaan
            </a>
            <small style="color: #666;">(Klik untuk muat turun)</small>
        </div>`;
    } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
        return `
        <div style="margin-top: 10px;">
            <img src="${fullPath}" alt="${title}" class="chat-image" 
                 onclick="openImageModal('${fullPath}')" style="max-width: 300px; border-radius: 8px;">
            <br>
            <small style="color: #9ca3af;">🖱️ Klik gambar untuk lihat saiz penuh</small>
        </div>`;
    }
    
    return '';
}

/**
 * Format tarikh ke format Malaysia
 * @param {string} dateString - String tarikh
 * @returns {string} - Tarikh yang diformat
 */
function formatDate(dateString) {
    if (!dateString || dateString === '0000-00-00' || dateString === '') {
        return 'Tarikh belum ditetapkan';
    }
    
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return dateString;
        }
        
        return date.toLocaleDateString('ms-MY', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    } catch (error) {
        console.error('Error formatting date:', error);
        return dateString;
    }
}

/**
 * Dapatkan nama paparan untuk kategori
 * @param {string} category - Nama kategori
 * @returns {string} - Nama paparan
 */
function getCategoryDisplayName(category) {
    const categoryNames = {
        'takwim': 'Takwim Akademik',
        'aktiviti': 'Aktiviti Terkini',
        'pensyarah': 'Maklumat Pensyarah',
        'pengurusan': 'Pihak Pengurusan',
        'pencapaian': 'Pencapaian',
        'guru_bertugas': 'Jadual Guru Bertugas',
        'peperiksaan': 'Jadual Peperiksaan'
    };
    
    return categoryNames[category] || category;
}

// ============================================
// FUNGSI UI & ANIMASI
// ============================================

/**
 * Scroll smooth ke bawah chat
 * @param {HTMLElement} element - Elemen untuk scroll
 */
function smoothScrollToBottom(element) {
    if (!element) return;
    
    element.scrollTo({
        top: element.scrollHeight,
        behavior: 'smooth'
    });
}

/**
 * Buka modal gambar
 * @param {string} src - Sumber gambar
 */
function openImageModal(src) {
    if (!DOM.imageModal || !DOM.modalImage) {
        createImageModal();
    }
    
    DOM.modalImage.src = src;
    DOM.modalImage.alt = 'Preview gambar dari KVSP1';
    DOM.imageModal.style.display = 'flex';
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

/**
 * Tutup modal gambar
 */
function closeImageModal() {
    if (DOM.imageModal) {
        DOM.imageModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

/**
 * Buat modal gambar jika belum wujud
 */
function createImageModal() {
    const modal = document.createElement('div');
    modal.id = 'imageModal';
    modal.className = 'image-modal';
    modal.innerHTML = `
        <div class="image-modal-content">
            <button class="image-modal-close" onclick="closeImageModal()">&times;</button>
            <img id="modalImage" src="" alt="Preview">
        </div>
    `;
    document.body.appendChild(modal);
    
    // Update DOM cache
    DOM.imageModal = modal;
    DOM.modalImage = document.getElementById('modalImage');
    
    // Close on background click
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeImageModal();
        }
    });
}

/**
 * Tunjukkan notifikasi
 * @param {string} message - Mesej notifikasi
 * @param {string} type - Jenis notifikasi (success, error, warning, info)
 */
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    
    notification.innerHTML = `
        <i class="fas fa-${icons[type]}"></i>
        <span>${message}</span>
    `;
    
    // Add styles if not exists
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                display: flex;
                align-items: center;
                gap: 10px;
                z-index: 9999;
                animation: slideIn 0.3s ease, fadeOut 0.3s ease 2.7s;
                animation-fill-mode: forwards;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                max-width: 350px;
            }
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes fadeOut {
                to { opacity: 0; }
            }
            .notification-success { background: linear-gradient(135deg, #00c853, #00e676); }
            .notification-error { background: linear-gradient(135deg, #f44336, #ef5350); }
            .notification-warning { background: linear-gradient(135deg, #ff9800, #ffb74d); }
            .notification-info { background: linear-gradient(135deg, #2196f3, #42a5f5); }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }
    }, 3000);
}

/**
 * Animate elements on page load
 */
function animatePageElements() {
    // Animate welcome message
    const welcomeMsg = DOM.chatMessages.querySelector('.bot-message');
    if (welcomeMsg) {
        welcomeMsg.style.opacity = '0';
        welcomeMsg.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            welcomeMsg.style.transition = 'all 0.6s ease';
            welcomeMsg.style.opacity = '1';
            welcomeMsg.style.transform = 'translateY(0)';
        }, 300);
    }
    
    // Animate suggestion buttons
    setTimeout(() => {
        DOM.suggestionBtns.forEach((btn, index) => {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(10px)';
            
            setTimeout(() => {
                btn.style.transition = `all 0.4s ease ${index * 0.1}s`;
                btn.style.opacity = '1';
                btn.style.transform = 'translateY(0)';
            }, 500 + (index * 100));
        });
    }, 500);
}

// ============================================
// FUNGSI ADMIN & LOGIN
// ============================================

/**
 * Fungsi login admin
 */
async function handleLogin() {
    const username = DOM.usernameInput ? DOM.usernameInput.value : '';
    const password = DOM.passwordInput ? DOM.passwordInput.value : '';
    
    if (!username || !password) {
        showNotification('Sila masukkan nama pengguna dan kata laluan!', 'warning');
        return;
    }
    
    // Show loading
    const loginBtn = document.getElementById('loginBtn');
    const originalText = loginBtn.innerHTML;
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    loginBtn.disabled = true;
    
    try {
        const result = await apiCall('login', { username, password });
        
        if (result.success) {
            showNotification('Login berjaya!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Login gagal!', 'error');
            // Shake animation for error
            DOM.loginModal.querySelector('.login-form').classList.add('shake');
            setTimeout(() => {
                DOM.loginModal.querySelector('.login-form').classList.remove('shake');
            }, 500);
        }
    } catch (error) {
        showNotification('Ralat sistem. Sila cuba lagi.', 'error');
    } finally {
        // Restore button
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    }
}

/**
 * Fungsi logout
 */
async function logout() {
    if (!confirm('Adakah anda pasti ingin log keluar?')) {
        return;
    }
    
    try {
        const result = await apiCall('logout');
        if (result.success) {
            showNotification('Log keluar berjaya!', 'success');
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 500);
        } else {
            showNotification('Log keluar gagal: ' + result.message, 'error');
        }
    } catch (error) {
        console.error('Logout error:', error);
        showNotification('Ralat rangkaian semasa logout', 'error');
    }
}

/**
 * Toggle modal login
 * @param {boolean} show - Tunjukkan atau sembunyikan modal
 */
function toggleLoginModal(show = true) {
    if (!DOM.loginModal) return;
    
    if (show) {
        DOM.loginModal.style.display = 'flex';
        // Reset form - TIDAK ADA VALUE DEFAULT
        if (DOM.usernameInput) DOM.usernameInput.value = '';
        if (DOM.passwordInput) DOM.passwordInput.value = '';
        // Focus on username
        setTimeout(() => {
            if (DOM.usernameInput) DOM.usernameInput.focus();
        }, 300);
    } else {
        DOM.loginModal.style.display = 'none';
    }
}

// ============================================
// EVENT LISTENERS
// ============================================

/**
 * Setup semua event listeners
 */
function setupEventListeners() {
    // Send button click
    if (DOM.sendBtn) {
        DOM.sendBtn.addEventListener('click', handleSendMessage);
    }
    
    // Enter key in input
    if (DOM.userInput) {
        DOM.userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                handleSendMessage();
            }
        });
        
        // Input focus animation
        DOM.userInput.addEventListener('focus', () => {
            DOM.userInput.parentElement.style.boxShadow = '0 0 0 3px rgba(0, 172, 193, 0.2)';
        });
        
        DOM.userInput.addEventListener('blur', () => {
            DOM.userInput.parentElement.style.boxShadow = 'none';
        });
    }
    
    // Suggestion buttons
    if (DOM.suggestionBtns) {
        DOM.suggestionBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const question = btn.getAttribute('data-question');
                if (question && DOM.userInput) {
                    DOM.userInput.value = question;
                    handleSendMessage();
                }
            });
        });
    }
    
    // Admin button
    if (DOM.adminBtn) {
        DOM.adminBtn.addEventListener('click', () => toggleLoginModal(true));
    }
    
    // Close login modal
    if (DOM.closeLogin) {
        DOM.closeLogin.addEventListener('click', () => toggleLoginModal(false));
    }
    
    // Login button
    if (DOM.loginBtn) {
        DOM.loginBtn.addEventListener('click', handleLogin);
    }
    
    // Enter key in password field
    if (DOM.passwordInput) {
        DOM.passwordInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                handleLogin();
            }
        });
    }
    
    // Close modal on outside click
    window.addEventListener('click', (event) => {
        // Image modal
        if (DOM.imageModal && event.target === DOM.imageModal) {
            closeImageModal();
        }
        
        // Login modal
        if (DOM.loginModal && event.target === DOM.loginModal) {
            toggleLoginModal(false);
        }
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (DOM.imageModal && DOM.imageModal.style.display === 'flex') {
                closeImageModal();
            }
            if (DOM.loginModal && DOM.loginModal.style.display === 'flex') {
                toggleLoginModal(false);
            }
        }
    });
    
    // Auto-resize textarea (if implemented later)
    if (DOM.userInput && DOM.userInput.tagName === 'TEXTAREA') {
        DOM.userInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    }
}

/**
 * Handle sending message
 */
async function handleSendMessage() {
    const question = DOM.userInput ? DOM.userInput.value.trim() : '';
    
    if (!question) {
        DOM.userInput.focus();
        return;
    }
    
    // Add user message
    addMessage(question, true);
    DOM.userInput.value = '';
    
    // Show typing indicator
    const typingIndicator = showTypingIndicator();
    
    // Process question after delay
    setTimeout(async () => {
        try {
            const response = await processQuestion(question);
            hideTypingIndicator(typingIndicator);
            addMessage(response);
        } catch (error) {
            console.error('Error in handleSendMessage:', error);
            hideTypingIndicator(typingIndicator);
            addMessage('Maaf, terdapat ralat sistem. Sila cuba lagi.');
        }
    }, CONFIG.TYPING_SPEED);
}

// ============================================
// INISIALISASI APLIKASI
// ============================================

/**
 * Initialize aplikasi
 */
function initApp() {
    console.log('Initializing KVSP1 Edu Assistant...');
    
    // Setup event listeners
    setupEventListeners();
    
    // Animate elements
    animatePageElements();
    
    // Add shake animation style
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
    `;
    document.head.appendChild(style);
    
    // Check if admin is logged in
    checkAdminStatus();
    
    // Welcome message after initialization
    setTimeout(() => {
        console.log('KVSP1 Edu Assistant ready!');
    }, 1000);
}

/**
 * Check admin login status
 */
async function checkAdminStatus() {
    try {
        // You can implement actual check here
        // For now, we'll just check session cookie or localStorage
        const isLoggedIn = document.cookie.includes('admin_logged_in') || 
                          localStorage.getItem('admin_logged_in');
        
        if (isLoggedIn) {
            appState.isAdminLoggedIn = true;
        }
    } catch (error) {
        console.error('Error checking admin status:', error);
    }
}

// ============================================
// EKSPORT FUNGSI UNTUK GLOBAL ACCESS
// ============================================

window.openImageModal = openImageModal;
window.closeImageModal = closeImageModal;
window.logout = logout;
window.handleLogin = handleLogin;
window.toggleLoginModal = toggleLoginModal;

// ============================================
// START APLIKASI
// ============================================

// Tunggu DOM siap sepenuhnya
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}

// Backup: Start app after 2 seconds max
setTimeout(() => {
    if (!appState.initialized) {
        console.warn('Forcing app initialization...');
        initApp();
    }
}, 2000);