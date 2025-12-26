<?php
session_start();
require_once 'config.php';

// Debug session
error_log("Session status: " . (isset($_SESSION['admin_logged_in']) ? 'Logged in' : 'Not logged in'));
error_log("Session username: " . ($_SESSION['admin_username'] ?? 'Not set'));
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KVSP1 Edu Assistant - Sistem Maklumat Kolej Vokasional</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* STYLE UNTUK LOGIN MODAL */
        .login-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(8px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        
        .login-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            position: relative;
        }
        
        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 2rem;
            color: #333;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .close-btn:hover {
            background: #f0f0f0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            background: #0d1540;
            transform: translateY(-2px);
        }
        
        .login-info {
            margin-top: 25px;
            padding: 15px;
            background: rgba(0, 172, 193, 0.08);
            border-radius: 8px;
            font-size: 0.9rem;
            color: #555;
            border-left: 3px solid #00acc1;
        }
        
        /* STYLE UNTUK IMAGE MODAL */
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            backdrop-filter: blur(10px);
            z-index: 3000;
            justify-content: center;
            align-items: center;
        }
        
        .image-modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
        }
        
        .image-modal-close {
            position: absolute;
            top: -50px;
            right: 0;
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .image-modal-close:hover {
            background: rgba(255,255,255,0.3);
        }
        
        /* ANIMASI SHAKE UNTUK ERROR LOGIN */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER SECTION DENGAN LOGO KECIL -->
        <header>
            <div class="logo">
                
            
                
                <div class="logo-icon pulse">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="logo-text">
                    <h1>KVSP1 Edu Assistant</h1>
                    <p>Sistem Maklumat Kolej Vokasional Sungai Petani 1</p>
                </div>
            </div>
            
            <?php if (isset($_SESSION['admin_logged_in'])): ?>
                <div class="admin-info">
                    <span class="admin-welcome">
                        <i class="fas fa-user-circle"></i> Selamat datang, <?php echo $_SESSION['admin_username']; ?>
                    </span>
                    <a href="admin.php" class="admin-btn">
                        <i class="fas fa-user-cog"></i> Panel Admin
                    </a>
                    <button class="admin-btn btn-logout" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i> Log Keluar
                    </button>
                </div>
            <?php else: ?>
                <button class="admin-btn" id="adminBtn">
                    <i class="fas fa-user-shield"></i> Admin Login
                </button>
            <?php endif; ?>
        </header>
        
        <!-- WELCOME SECTION -->
        <div class="welcome-section" style="
            padding: 30px;
            background: linear-gradient(135deg, rgba(26, 35, 126, 0.05) 0%, rgba(0, 172, 193, 0.05) 100%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
        ">
            <div style="
                max-width: 800px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            ">
                <div style="
                    background: linear-gradient(135deg, #00acc1 0%, #26c6da 100%);
                    width: 70px;
                    height: 70px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    font-size: 1.8rem;
                    box-shadow: 0 6px 20px rgba(0, 172, 193, 0.3);
                ">
                    <i class="fas fa-robot"></i>
                </div>
                <div style="text-align: left;">
                    <h2 style="
                        color: #1a237e;
                        margin-bottom: 8px;
                        font-size: 1.6rem;
                        font-weight: 700;
                    ">
                        Selamat Datang ke KVSP1 Edu Assistant 🤖
                    </h2>
                    <p style="
                        color: #555;
                        font-size: 1rem;
                        line-height: 1.6;
                        max-width: 600px;
                    ">
                        Saya di sini untuk membantu anda dengan semua maklumat terkini mengenai Kolej Vokasional 
                        Sungai Petani 1. Tanya apa sahaja - dari jadual akademik hingga aktiviti terkini!
                    </p>
                </div>
            </div>
        </div>
        
        <!-- CHAT SECTION -->
        <div class="chat-container">
            <div class="chat-header">
                <div class="chat-header-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h2>Tanya apa sahaja tentang KVSP1</h2>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <!-- Initial Welcome Message -->
                <div class="message bot-message">
                    <p><strong>👋 Hai! Saya pembantu virtual KVSP1</strong></p>
                    <p>Saya boleh membantu anda dengan:</p>
                    
                    <div class="info-item"><strong>📅</strong> Takwim akademik dan pengajian</div>
                    <div class="info-item"><strong>🎯</strong> Aktiviti terkini dan akan datang</div>
                    <div class="info-item"><strong>👨‍🏫</strong> Maklumat pensyarah dan pengurusan</div>
                    <div class="info-item"><strong>📚</strong> Maklumat semester dan program</div>
                    <div class="info-item"><strong>📝</strong> Maklumat peperiksaan</div>
                    <div class="info-item"><strong>📢</strong> Pencapaian penting</div>
                    
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed rgba(0,0,0,0.1);">
                        <p style="margin-bottom: 12px; font-weight: 600; color: #00acc1;">
                            <i class="fas fa-lightbulb"></i> Contoh soalan yang boleh anda tanya:
                        </p>
                        
                        <div class="suggestions">
                            <button class="suggestion-btn" data-question="Apa aktiviti yang akan datang?">
                                <i class="fas fa-calendar-alt"></i> Aktiviti Akan Datang
                            </button>
                            <button class="suggestion-btn" data-question="Siapa pensyarah Matematik?">
                                <i class="fas fa-chalkboard-teacher"></i> Pensyarah Matematik
                            </button>
                            <button class="suggestion-btn" data-question="Maklumat Takwim Pengajian Akademik">
                                <i class="fas fa-calendar-check"></i> Takwim Akademik
                            </button>
                            <button class="suggestion-btn" data-question="Jadual peperiksaan akhir semester">
                                <i class="fas fa-file-alt"></i> Jadual Peperiksaan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chat-input">
                <input type="text" id="userInput" placeholder="Tanya soalan mengenai KVSP1... (Contoh: 'Apa aktiviti terkini?')">
                <button id="sendBtn" title="Hantar mesej">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div style="
            padding: 15px 30px;
            text-align: center;
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        ">
            <p>
                <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> KVSP1 Edu Assistant. 
                Hak Cipta Terpelihara. 
                <span style="opacity: 0.8; margin-left: 10px;">
                    <i class="fas fa-phone"></i> 09-4221234 | 
                    <i class="fas fa-envelope"></i> info@kvsp1.edu.my
                </span>
            </p>
        </div>
    </div>
    
    <!-- MODAL LOGIN (DI LUAR CONTAINER UTAMA) -->
    <div class="login-modal" id="loginModal">
        <div class="login-form">
            <button class="close-btn" id="closeLogin">&times;</button>
            <h2><i class="fas fa-lock"></i> Admin Login</h2>
            
            <div class="form-group">
                <input type="text" id="username" placeholder="Nama Pengguna">
            </div>
            
            <div class="form-group">
                <input type="password" id="password" placeholder="Kata Laluan">
            </div>
            
            <button class="login-btn" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Log Masuk
            </button>
            
            
        </div>
    </div>
    
    <!-- IMAGE MODAL -->
    <div class="image-modal" id="imageModal">
        <div class="image-modal-content">
            <button class="image-modal-close" onclick="closeImageModal()">&times;</button>
            <img id="modalImage" src="" alt="Preview">
        </div>
    </div>
    
    <script>
        // ============================================
        // KVSP1 EDU ASSISTANT - SCRIPT UTAMA (DIPERBAIKI)
        // ============================================

        // Konfigurasi
        const CONFIG = {
            API_URL: 'api.php',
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
                    body: formData,
                    credentials: 'same-origin'
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('API Response:', result);
                return result;
                
            } catch (error) {
                console.error('API Error:', error);
                return { 
                    success: false, 
                    message: 'Ralat rangkaian. Sila cuba lagi.' 
                };
            }
        }

        // ============================================
        // FUNGSI CHATBOT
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
            
            // Format teks dengan HTML
            let formattedText = text;
            
            // Jika ada file path, tambah preview
            if (filePath) {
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
         * Proses soalan pengguna dan dapatkan jawapan
         * @param {string} question - Soalan dari pengguna
         * @returns {Promise<string>} - Jawapan dalam format HTML
         */
        async function processQuestion(question) {
            question = question.toLowerCase().trim();
            
            // Simpan soalan untuk analitik (contoh)
            console.log('User question:', question);
            
            // Kategori soalan
            let category = '';
            const keywords = {
                'aktiviti': ['aktiviti', 'acara', 'program', 'event', 'karnival', 'sukan'],
                'takwim': ['takwim', 'jadual', 'kalendar', 'cuti', 'timetable', 'akademik', 'semester'],
                'pensyarah': ['pensyarah', 'cikgu', 'pengajar', 'lecturer', 'teacher', 'guru'],
                'pengurusan': ['pengurusan', 'pihak', 'management', 'admin', 'ketua'],
                'pencapaian': ['pencapaian', 'achievement','kejayaan', 'sumbangan', 'prestasi'],
                'guru_bertugas': ['guru bertugas', 'jadual bertugas', 'bertugas', 'tugas'],
                'peperiksaan': ['peperiksaan', 'exam', 'ujian', 'test', 'final', 'midterm', 'quiz', 'kuiz']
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
                        return `Maaf, tiada maklumat ${getCategoryDisplayName(category)} buat masa ini.`;
                    }
                    
                } catch (error) {
                    console.error('Error processing question:', error);
                    return "Maaf, terdapat ralat ketika memproses soalan anda. Sila cuba lagi.";
                }
            }
            
            // Jawapan untuk soalan umum
            const generalResponses = {
                'alamat': "<strong>📍 Lokasi KVSP1:</strong><br><br>Kolej Vokasional Sungai Petani 1<br>08000 Sungai Petani, Kedah<br>📞 Tel: 09-4221234<br>📧 Email: info@kvsp1.edu.my<br><br>🕒 Waktu Operasi:<br>Isnin - Khamis: 8:00 AM - 5:00 PM<br>Jumaat: 8:00 AM - 12:15 PM, 2:45 PM - 5:00 PM",
                
                'maklumat': "<strong>ℹ️ Tentang KVSP1:</strong><br><br>Kolej Vokasional Sungai Petani 1 (KVSP1) merupakan institusi pendidikan vokasional yang menawarkan pelbagai program teknikal dan vokasional untuk pelajar.<br><br>🏆 <strong>Misi:</strong> Melahirkan graduan vokasional yang berdaya saing, beretika dan berinovasi.<br>🎯 <strong>Visi:</strong> Menjadi institusi vokasional terunggul di peringkat kebangsaan.",
                
                'hello': "Hai! 👋 Saya KVSP1 Edu Assistant. Saya di sini untuk membantu anda dengan maklumat terkini tentang Kolej Vokasional Sungai Petani 1.<br><br>Bagaimana saya boleh membantu anda hari ini?",
                
                'terima kasih': "Sama-sama! 😊<br>Jika anda ada sebarang pertanyaan lain tentang KVSP1, jangan segan untuk bertanya.<br><br>📚 <em>\"Ilmu tanpa amal ibarat pokok tanpa buah\"</em>",
                
                'bantuan': "<strong>🆘 Cara Penggunaan:</strong><br><br>1️⃣ <strong>Tanya secara langsung</strong> dalam kotak teks di bawah<br>2️⃣ <strong>Klik butang cadangan soalan</strong> untuk soalan lazim<br>3️⃣ <strong>Admin login</strong> untuk menguruskan maklumat<br><br>📋 <strong>Contoh soalan:</strong><br>• 'Apa aktiviti bulan depan?'<br>• 'Siapa pensyarah Kejuruteraan?'<br>• 'Bila tarikh cuti penggal?'<br>• 'Jadual guru bertugas minggu ini'<br>• 'Jadual peperiksaan semester'"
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
            <div class="info-item">"Apa aktiviti yang akan datang?"</div>
            <div class="info-item">"Siapa pensyarah Matematik?"</div>
            <div class="info-item">"Maklumat Takwim Pengajian Akademik?"</div>
            <div class="info-item">"Bila tarikh cuti semester?"</div>
            <div class="info-item">"Jadual guru bertugas?"</div>
            <div class="info-item">"Jadual peperiksaan akhir semester?"</div>
            <div class="info-item">"Alamat KVSP1?"</div>
            
            <br>
            Atau klik butang cadangan soalan di atas untuk bantuan pantas.
            `;
        }

        /**
         * Format tarikh ke format Malaysia
         * @param {string} dateString - String tarikh
         * @returns {string} - Tarikh yang diformat
         */
        function formatDate(dateString) {
            if (!dateString || dateString === '0000-00-00' || dateString === '') {
                return '';
            }
            
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return dateString;
                }
                
                return date.toLocaleDateString('ms-MY', {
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
                'peperiksaan': 'Maklumat Peperiksaan'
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
            DOM.imageModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // ============================================
        // FUNGSI ADMIN & LOGIN (DIPERBAIKI)
        // ============================================

        /**
         * Fungsi login admin
         */
        async function handleLogin() {
            const username = DOM.usernameInput ? DOM.usernameInput.value : '';
            const password = DOM.passwordInput ? DOM.passwordInput.value : '';
            
            if (!username || !password) {
                alert('Sila masukkan nama pengguna dan kata laluan!');
                return;
            }
            
            // Show loading
            const loginBtn = DOM.loginBtn;
            const originalText = loginBtn.innerHTML;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            loginBtn.disabled = true;
            
            try {
                const result = await apiCall('login', { username, password });
                
                if (result.success) {
                    alert('Login berjaya!');
                    setTimeout(() => {
                        location.reload(); // Reload untuk update UI
                    }, 1000);
                } else {
                    alert('Login gagal: ' + result.message);
                    // Shake animation for error
                    DOM.loginModal.querySelector('.login-form').classList.add('shake');
                    setTimeout(() => {
                        DOM.loginModal.querySelector('.login-form').classList.remove('shake');
                    }, 500);
                }
            } catch (error) {
                alert('Ralat sistem. Sila cuba lagi.');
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
                    alert('Log keluar berjaya!');
                    setTimeout(() => {
                        // Clear session dan reload
                        window.location.href = 'index.php';
                    }, 500);
                } else {
                    alert('Log keluar gagal: ' + result.message);
                }
            } catch (error) {
                console.error('Logout error:', error);
                alert('Ralat rangkaian semasa logout');
            }
        }

        /**
         * Toggle modal login (FIXED - HANYA TOMBOL ADMIN YANG BUKA MODAL)
         * @param {boolean} show - Tunjukkan atau sembunyikan modal
         */
        function toggleLoginModal(show = true) {
            if (!DOM.loginModal) return;
            
            if (show) {
                DOM.loginModal.style.display = 'flex';
                // TIDAK ADA VALUE DEFAULT - kosongkan field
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
        // EVENT LISTENERS (DIPERBAIKI)
        // ============================================

        /**
         * Setup semua event listeners (FIXED)
         */
        function setupEventListeners() {
            // Send button click - HANYA untuk chat
            if (DOM.sendBtn) {
                DOM.sendBtn.addEventListener('click', handleSendMessage);
            }
            
            // Enter key in chat input - HANYA untuk chat
            if (DOM.userInput) {
                DOM.userInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        e.stopPropagation();
                        handleSendMessage();
                    }
                });
            }
            
            // Suggestion buttons - HANYA untuk chat
            if (DOM.suggestionBtns) {
                DOM.suggestionBtns.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const question = btn.getAttribute('data-question');
                        if (question && DOM.userInput) {
                            DOM.userInput.value = question;
                            handleSendMessage();
                        }
                    });
                });
            }
            
            // Admin button - HANYA tombol ini yang buka modal login
            if (DOM.adminBtn) {
                DOM.adminBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleLoginModal(true);
                });
            }
            
            // Close login modal button
            if (DOM.closeLogin) {
                DOM.closeLogin.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleLoginModal(false);
                });
            }
            
            // Login button
            if (DOM.loginBtn) {
                DOM.loginBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    handleLogin();
                });
            }
            
            // Enter key in password field
            if (DOM.passwordInput) {
                DOM.passwordInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        e.stopPropagation();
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
        }

        /**
         * Handle sending message
         */
        async function handleSendMessage() {
            const question = DOM.userInput ? DOM.userInput.value.trim() : '';
            
            if (!question) {
                if (DOM.userInput) DOM.userInput.focus();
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
            
            // Welcome message after initialization
            setTimeout(() => {
                console.log('KVSP1 Edu Assistant ready!');
            }, 1000);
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
    </script>
</body>
</html>