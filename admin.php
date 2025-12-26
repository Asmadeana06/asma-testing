<?php
session_start();
require_once 'config.php';

// Redirect ke index.php jika belum login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit();
}

$categories = getCategories();
$all_info = getAllInformation();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - KVSP1 Edu Assistant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .admin-header h1 {
            margin: 0;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .admin-welcome {
            font-weight: 500;
            color: white;
            padding: 8px 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 30px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.95rem;
        }
        
        .btn-chatbot {
            background: var(--success);
            color: white;
        }
        
        .btn-logout {
            background: var(--danger);
            color: white;
        }
        
        .btn-chatbot:hover {
            background: #0da271;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .admin-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            align-items: center;
            flex: 1;
            max-width: 400px;
        }
        
        .search-box input {
            flex: 1;
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        
        .search-btn {
            padding: 10px 20px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }
        
        .sort-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sort-box label {
            font-weight: 600;
            color: var(--dark);
        }
        
        .sort-box select {
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .sort-box select:focus {
            border-color: var(--secondary);
            outline: none;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .info-table th,
        .info-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-table th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            font-weight: 600;
            position: relative;
            cursor: pointer;
            user-select: none;
        }
        
        .info-table th i {
            margin-left: 5px;
            opacity: 0.7;
        }
        
        .info-table th.asc i.fa-sort::before {
            content: "\f0de";
            color: var(--accent);
        }
        
        .info-table th.desc i.fa-sort::before {
            content: "\f0dd";
            color: var(--accent);
        }
        
        .info-table tr:hover {
            background: #f8fafc;
        }
        
        .info-table tr.selected {
            background: #e0f2fe !important;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .edit-btn, .delete-btn, .view-btn {
            display: flex;
            align-items: center;
            gap: 5px;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            color: white;
            transition: all 0.3s ease;
        }
        
        .edit-btn { 
            background: var(--secondary); 
        }
        .edit-btn:hover { 
            background: #2563eb;
            transform: translateY(-2px);
        }
        
        .delete-btn { 
            background: var(--danger); 
        }
        .delete-btn:hover { 
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .view-btn { 
            background: var(--success); 
        }
        .view-btn:hover { 
            background: #0da271;
            transform: translateY(-2px);
        }
        
        .file-preview {
            max-width: 100px;
            max-height: 100px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .file-preview:hover {
            border-color: var(--secondary);
            transform: scale(1.05);
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
        
        .table-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .total-count {
            background: var(--primary);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        
        .form-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }
        
        .file-upload {
            border: 2px dashed #ddd;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-upload:hover {
            border-color: var(--secondary);
            background: #f8fafc;
        }
        
        .hidden-field {
            display: none;
        }
        
        .admin-form-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .info-list-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        h2 {
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* BUTTON TAMBAH MAKLUMAT BARU YANG LEBIH CANTIK */
        .add-info-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .add-info-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: all 0.5s ease;
        }
        
        .add-info-btn:hover::before {
            left: 100%;
        }
        
        .add-info-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .add-info-btn:active {
            transform: translateY(-1px);
        }
        
        .add-info-btn i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }
        
        .add-info-btn:hover i {
            transform: rotate(15deg);
        }
        
        /* FORM STYLE IMPROVEMENT */
        .admin-form {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
        }
        
        .form-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .form-section-title i {
            color: var(--secondary);
            font-size: 1.3rem;
        }
        
        /* LOGO KVSP1 DI HEADER */
        .admin-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .logo-small {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid white;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-small img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div class="admin-logo">
                <div class="logo-container">
                    <div class="logo-small">
                        <img src="uploads/logokvsp1.png" alt="KVSP1 Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='KVSP1';">
                    </div>
                    <h1><i class="fas fa-user-cog"></i> Panel Admin KVSP1</h1>
                </div>
            </div>
            <div class="admin-actions">
                <span class="admin-welcome">Selamat datang, <?php echo $_SESSION['admin_username']; ?></span>
                <a href="index.php" class="action-btn btn-chatbot">
                    <i class="fas fa-robot"></i> Kembali ke Chatbot
                </a>
                <button class="action-btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Log Keluar
                </button>
            </div>
        </div>

        <!-- Form Tambah Maklumat -->
        <div class="admin-form-section">
            <h2><i class="fas fa-plus-circle"></i> Tambah Maklumat Baru</h2>
            <div class="admin-form">
                <div class="form-group">
                    <label for="infoType">Jenis Maklumat</label>
                    <select id="infoType" onchange="toggleFields()">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['name']; ?>">
                                <?php 
                                // Ubah nama kategori peperiksaan
                                if ($category['name'] === 'peperiksaan') {
                                    echo 'Peperiksaan';
                                } else {
                                    echo $category['description'];
                                }
                                ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="infoTitle" id="titleLabel">Tajuk</label>
                    <input type="text" id="infoTitle" placeholder="Contoh: Takwim Semester 1 2024">
                </div>
                
                <div class="form-group hidden-field" id="dateField">
                    <label for="infoDate">Tarikh</label>
                    <input type="date" id="infoDate">
                </div>
                
                <div class="form-group hidden-field" id="positionField">
                    <label for="infoPosition">Jawatan</label>
                    <input type="text" id="infoPosition" placeholder="Contoh: Pensyarah Matematik">
                </div>
                
                <div class="form-group">
                    <label for="infoDescription">Keterangan Lengkap</label>
                    <textarea id="infoDescription" placeholder="Huraian lengkap maklumat..." rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="infoFile">Muat Naik Fail (PDF/Image)</label>
                    <div class="file-upload" onclick="document.getElementById('infoFile').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--secondary); margin-bottom: 10px;"></i>
                        <p>Klik untuk muat naik fail</p>
                        <small>Format yang disokong: PDF, JPG, PNG (Maksimum: 5MB)</small>
                    </div>
                    <input type="file" id="infoFile" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                    <div id="fileNameDisplay" style="margin-top: 10px; font-size: 0.9rem; color: #666;"></div>
                </div>
                
                <button class="add-info-btn" onclick="addInformation()">
                    <i class="fas fa-plus"></i> Tambah Maklumat Baru
                </button>
            </div>
        </div>

        <!-- Senarai Maklumat -->
        <div class="info-list-section">
            <h2><i class="fas fa-list"></i> Senarai Maklumat</h2>
            
            <!-- Controls: Search & Sort -->
            <div class="admin-controls">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Cari maklumat..." onkeyup="searchTable()">
                    <button class="search-btn" onclick="searchTable()">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
                <div class="sort-box">
                    <label for="sortSelect">Susun mengikut:</label>
                    <select id="sortSelect" onchange="sortTable()">
                        <option value="date_desc">Tarikh (Terbaru)</option>
                        <option value="date_asc">Tarikh (Terlama)</option>
                        <option value="title_asc">Tajuk (A-Z)</option>
                        <option value="title_desc">Tajuk (Z-A)</option>
                        <option value="category">Kategori</option>
                    </select>
                </div>
            </div>
            
            <div class="table-info">
                <div>Jumlah rekod: <span class="total-count" id="totalCount"><?php echo count($all_info); ?></span></div>
                <div>Ditunjukkan: <span id="shownCount"><?php echo count($all_info); ?></span> rekod</div>
            </div>
            
            <table class="info-table" id="infoTable">
                <thead>
                    <tr>
                        <th onclick="sortTableByColumn(0)">Jenis <i class="fas fa-sort"></i></th>
                        <th onclick="sortTableByColumn(1)">Tajuk <i class="fas fa-sort"></i></th>
                        <th onclick="sortTableByColumn(2)">Tarikh/Jawatan <i class="fas fa-sort"></i></th>
                        <th>Fail</th>
                        <th onclick="sortTableByColumn(4)">Keterangan <i class="fas fa-sort"></i></th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($all_info as $info): ?>
                    <tr>
                        <td>
                            <?php 
                            // Ubah nama kategori peperiksaan
                            if ($info['category_name'] === 'peperiksaan') {
                                echo 'Peperiksaan';
                            } else {
                                echo $info['category_desc'];
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($info['title']); ?></td>
                        <td>
                            <?php 
                            if (in_array($info['category_name'], ['pensyarah', 'pengurusan'])) {
                                echo htmlspecialchars($info['position']) ?: '-';
                            } else {
                                echo $info['date'] ? date('d/m/Y', strtotime($info['date'])) : '-';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($info['file_path']): ?>
                                <?php if (pathinfo($info['file_path'], PATHINFO_EXTENSION) === 'pdf'): ?>
                                    <a href="<?php echo $info['file_path']; ?>" target="_blank" class="view-btn">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                <?php else: ?>
                                    <img src="<?php echo $info['file_path']; ?>" alt="Preview" class="file-preview" 
                                         onclick="openImageModal('<?php echo $info['file_path']; ?>')">
                                <?php endif; ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars(substr($info['description'], 0, 50)) . (strlen($info['description']) > 50 ? '...' : ''); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="edit-btn" onclick="editInformation(<?php echo $info['id']; ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="delete-btn" onclick="deleteInformation(<?php echo $info['id']; ?>)">
                                    <i class="fas fa-trash"></i> Padam
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div id="noResults" class="no-results" style="display: none;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <p>Tiada maklumat ditemukan untuk carian anda.</p>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-edit"></i> Edit Maklumat</h3>
            <div class="form-group">
                <label for="editTitle" id="editTitleLabel">Tajuk</label>
                <input type="text" id="editTitle">
            </div>
            <div class="form-group hidden-field" id="editDateField">
                <label for="editDate">Tarikh</label>
                <input type="date" id="editDate">
            </div>
            <div class="form-group hidden-field" id="editPositionField">
                <label for="editPosition">Jawatan</label>
                <input type="text" id="editPosition">
            </div>
            <div class="form-group">
                <label for="editDescription">Keterangan</label>
                <textarea id="editDescription" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label for="editFile">Fail Baru (Pilihan)</label>
                <div class="file-upload" onclick="document.getElementById('editFile').click()">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--secondary); margin-bottom: 10px;"></i>
                    <p>Klik untuk muat naik fail baru</p>
                    <small>Biarkan kosong jika tidak mahu menukar fail</small>
                </div>
                <input type="file" id="editFile" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                <div id="editFileNameDisplay" style="margin-top: 10px; font-size: 0.9rem; color: #666;"></div>
            </div>
            <div class="form-buttons">
                <button class="add-info-btn" onclick="updateInformation()" style="padding: 12px 25px; font-size: 1rem;">
                    <i class="fas fa-save"></i> Kemaskini
                </button>
                <button class="action-btn btn-logout" onclick="closeEditModal()" style="background: #666;">
                    Batal
                </button>
            </div>
            <input type="hidden" id="editId">
            <input type="hidden" id="editCategory">
        </div>
    </div>

    <!-- Modal Gambar -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeImageModal()" style="position: absolute; top: 15px; right: 15px; background: var(--danger); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 1.5rem; cursor: pointer;">&times;</button>
            <img id="modalImage" src="" alt="Preview" style="max-width: 100%; max-height: 80vh; border-radius: 10px;">
        </div>
    </div>

    <script>
        let currentEditId = null;

        function toggleFields() {
            const category = document.getElementById('infoType').value;
            const dateField = document.getElementById('dateField');
            const positionField = document.getElementById('positionField');
            const titleLabel = document.getElementById('titleLabel');
            
            // Reset semua field
            dateField.classList.add('hidden-field');
            positionField.classList.add('hidden-field');
            
            // Konfigurasi berdasarkan kategori
            switch(category) {
                case 'takwim':
                    titleLabel.textContent = 'Tajuk';
                    dateField.classList.add('hidden-field');
                    break;
                    
                case 'pensyarah':
                    titleLabel.textContent = 'Nama';
                    positionField.classList.remove('hidden-field');
                    break;
                    
                case 'guru_bertugas':
                    titleLabel.textContent = 'Tajuk';
                    dateField.classList.add('hidden-field');
                    break;
                    
                case 'pengurusan':
                    titleLabel.textContent = 'Nama';
                    positionField.classList.remove('hidden-field');
                    break;
                    
                case 'peperiksaan':
                    titleLabel.textContent = 'Tajuk Peperiksaan';
                    // UNTUK PEPERIKSAAN: TAMPILKAN FIELD TARIKH SAHAJA, TIDAK PERLU JAWATAN
                    dateField.classList.remove('hidden-field');
                    positionField.classList.add('hidden-field');
                    break;
                    
                case 'aktiviti':
                case 'pencapaian':
                default:
                    titleLabel.textContent = 'Tajuk';
                    dateField.classList.remove('hidden-field');
                    break;
            }
        }

        function toggleEditFields(category) {
            const dateField = document.getElementById('editDateField');
            const positionField = document.getElementById('editPositionField');
            const editTitleLabel = document.getElementById('editTitleLabel');
            
            // Reset semua field
            dateField.classList.add('hidden-field');
            positionField.classList.add('hidden-field');
            
            // Konfigurasi berdasarkan kategori
            switch(category) {
                case 'takwim':
                    editTitleLabel.textContent = 'Tajuk';
                    dateField.classList.add('hidden-field');
                    break;
                    
                case 'pensyarah':
                    editTitleLabel.textContent = 'Nama';
                    positionField.classList.remove('hidden-field');
                    break;
                    
                case 'guru_bertugas':
                    editTitleLabel.textContent = 'Tajuk';
                    dateField.classList.add('hidden-field');
                    break;
                    
                case 'pengurusan':
                    editTitleLabel.textContent = 'Nama';
                    positionField.classList.remove('hidden-field');
                    break;
                    
                case 'peperiksaan':
                    editTitleLabel.textContent = 'Tajuk Peperiksaan';
                    // UNTUK PEPERIKSAAN: TAMPILKAN FIELD TARIKH SAHAJA, TIDAK PERLU JAWATAN
                    dateField.classList.remove('hidden-field');
                    positionField.classList.add('hidden-field');
                    break;
                    
                case 'aktiviti':
                case 'pencapaian':
                default:
                    editTitleLabel.textContent = 'Tajuk';
                    dateField.classList.remove('hidden-field');
                    break;
            }
        }

        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeImageModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        async function apiCall(action, data = {}) {
            try {
                const formData = new FormData();
                formData.append('action', action);
                
                for (const key in data) {
                    if (key === 'file' && data[key]) {
                        formData.append(key, data[key]);
                    } else {
                        formData.append(key, data[key]);
                    }
                }
                
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                return { success: false, message: 'Ralat rangkaian' };
            }
        }

        async function addInformation() {
            const category = document.getElementById('infoType').value;
            const title = document.getElementById('infoTitle').value;
            const date = document.getElementById('infoDate').value;
            const position = document.getElementById('infoPosition').value;
            const description = document.getElementById('infoDescription').value;
            const fileInput = document.getElementById('infoFile');
            const file = fileInput.files[0];

            if (!title) {
                alert('Sila masukkan tajuk/nama maklumat!');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'add_info');
            formData.append('category', category);
            formData.append('title', title);
            formData.append('description', description);
            
            // Konfigurasi field berdasarkan kategori
            if (category === 'pensyarah' || category === 'pengurusan') {
                formData.append('position', position);
                formData.append('date', '');
            } 
            else if (category === 'takwim' || category === 'guru_bertugas') {
                formData.append('date', '');
                formData.append('position', '');
            }
            else if (category === 'peperiksaan') {
                // UNTUK PEPERIKSAAN: HANYA TARIKH, TANPA JAWATAN
                formData.append('date', date);
                formData.append('position', '');
            }
            else {
                formData.append('date', date);
                formData.append('position', '');
            }
            
            if (file) {
                formData.append('file', file);
            }

            // Tampilkan loading
            const button = document.querySelector('.add-info-btn');
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            button.disabled = true;

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Maklumat berjaya ditambah!');
                    location.reload();
                } else {
                    alert('Gagal menambah maklumat: ' + result.message);
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Ralat rangkaian: ' + error.message);
                button.innerHTML = originalHTML;
                button.disabled = false;
            }
        }

        function editInformation(id) {
            const row = event.target.closest('tr');
            const cells = row.getElementsByTagName('td');
            
            const categoryDesc = cells[0].textContent.toLowerCase();
            let category = '';
            
            if (categoryDesc.includes('takwim')) category = 'takwim';
            else if (categoryDesc.includes('aktiviti')) category = 'aktiviti';
            else if (categoryDesc.includes('pensyarah')) category = 'pensyarah';
            else if (categoryDesc.includes('guru bertugas')) category = 'guru_bertugas';
            else if (categoryDesc.includes('pengurusan')) category = 'pengurusan';
            else if (categoryDesc.includes('pencapaian')) category = 'pencapaian';
            else if (categoryDesc.includes('peperiksaan')) category = 'peperiksaan';
            
            document.getElementById('editId').value = id;
            document.getElementById('editTitle').value = cells[1].textContent;
            document.getElementById('editDescription').value = cells[4].textContent.replace('...', '');
            document.getElementById('editCategory').value = category;
            
            toggleEditFields(category);
            
            // Isi data berdasarkan kategori
            if (category === 'pensyarah' || category === 'pengurusan') {
                document.getElementById('editPosition').value = cells[2].textContent;
            } else if (category === 'aktiviti' || category === 'pencapaian' || category === 'peperiksaan') {
                const dateText = cells[2].textContent;
                if (dateText !== '-') {
                    const parts = dateText.split('/');
                    if (parts.length === 3) {
                        document.getElementById('editDate').value = `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
                    }
                }
                // Untuk peperiksaan tidak perlu position
            }
            
            document.getElementById('editModal').style.display = 'flex';
            currentEditId = id;
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            currentEditId = null;
        }

        async function updateInformation() {
            const id = document.getElementById('editId').value;
            const title = document.getElementById('editTitle').value;
            const date = document.getElementById('editDate').value;
            const position = document.getElementById('editPosition').value;
            const description = document.getElementById('editDescription').value;
            const category = document.getElementById('editCategory').value;
            const fileInput = document.getElementById('editFile');
            const file = fileInput.files[0];

            if (!title) {
                alert('Sila masukkan tajuk/nama maklumat!');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'update_info');
            formData.append('id', id);
            formData.append('title', title);
            formData.append('description', description);
            
            // Konfigurasi field berdasarkan kategori
            if (category === 'pensyarah' || category === 'pengurusan') {
                formData.append('position', position);
                formData.append('date', '');
            } 
            else if (category === 'takwim' || category === 'guru_bertugas') {
                formData.append('date', '');
                formData.append('position', '');
            }
            else if (category === 'peperiksaan') {
                // UNTUK PEPERIKSAAN: HANYA TARIKH, TANPA JAWATAN
                formData.append('date', date);
                formData.append('position', '');
            }
            else {
                formData.append('date', date);
                formData.append('position', '');
            }
            
            if (file) {
                formData.append('file', file);
            }

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Maklumat berjaya dikemaskini!');
                    location.reload();
                } else {
                    alert('Gagal mengemaskini maklumat: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Ralat rangkaian: ' + error.message);
            }
        }

        async function deleteInformation(id) {
            if (!confirm('Adakah anda pasti ingin memadam maklumat ini?')) {
                return;
            }

            const result = await apiCall('delete_info', { id: id });

            if (result.success) {
                alert('Maklumat berjaya dipadam!');
                location.reload();
            } else {
                alert('Gagal memadam maklumat: ' + result.message);
            }
        }

        async function logout() {
            const result = await apiCall('logout');
            if (result.success) {
                window.location.href = 'index.php';
            }
        }

        // SEARCH FUNCTION
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('infoTable');
            const tr = table.getElementsByTagName('tr');
            const noResults = document.getElementById('noResults');
            let foundCount = 0;
            
            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < td.length - 1; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                if (found) {
                    tr[i].style.display = '';
                    tr[i].classList.add('selected');
                    foundCount++;
                    setTimeout(() => tr[i].classList.remove('selected'), 1000);
                } else {
                    tr[i].style.display = 'none';
                }
            }
            
            if (foundCount === 0 && filter !== '') {
                noResults.style.display = 'block';
                table.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                table.style.display = 'table';
            }
            
            document.getElementById('shownCount').textContent = foundCount;
        }
        
        // SORT FUNCTION
        function sortTable() {
            const select = document.getElementById('sortSelect');
            const value = select.value;
            const table = document.getElementById('infoTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aCells = a.querySelectorAll('td');
                const bCells = b.querySelectorAll('td');
                
                switch(value) {
                    case 'date_desc':
                        const aDate = aCells[2].textContent;
                        const bDate = bCells[2].textContent;
                        return compareDates(bDate, aDate);
                        
                    case 'date_asc':
                        const aDate2 = aCells[2].textContent;
                        const bDate2 = bCells[2].textContent;
                        return compareDates(aDate2, bDate2);
                        
                    case 'title_asc':
                        return aCells[1].textContent.localeCompare(bCells[1].textContent, 'ms');
                        
                    case 'title_desc':
                        return bCells[1].textContent.localeCompare(aCells[1].textContent, 'ms');
                        
                    case 'category':
                        return aCells[0].textContent.localeCompare(bCells[0].textContent, 'ms');
                        
                    default:
                        return 0;
                }
            });
            
            rows.forEach(row => tbody.appendChild(row));
            document.getElementById('shownCount').textContent = rows.length;
        }
        
        function compareDates(dateA, dateB) {
            if (dateA === '-' && dateB === '-') return 0;
            if (dateA === '-') return 1;
            if (dateB === '-') return -1;
            
            const partsA = dateA.split('/');
            const partsB = dateB.split('/');
            
            if (partsA.length === 3 && partsB.length === 3) {
                const a = new Date(partsA[2], partsA[1] - 1, partsA[0]);
                const b = new Date(partsB[2], partsB[1] - 1, partsB[0]);
                return a - b;
            }
            
            return dateA.localeCompare(dateB);
        }
        
        function sortTableByColumn(columnIndex) {
            const table = document.getElementById('infoTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            const header = table.querySelectorAll('th')[columnIndex];
            const isAscending = !header.classList.contains('asc');
            
            table.querySelectorAll('th').forEach(th => {
                th.classList.remove('asc', 'desc');
            });
            
            header.classList.add(isAscending ? 'asc' : 'desc');
            
            rows.sort((a, b) => {
                const aCell = a.querySelectorAll('td')[columnIndex].textContent;
                const bCell = b.querySelectorAll('td')[columnIndex].textContent;
                
                let comparison = 0;
                if (columnIndex === 2) {
                    comparison = compareDates(aCell, bCell);
                } else {
                    comparison = aCell.localeCompare(bCell, 'ms');
                }
                
                return isAscending ? comparison : -comparison;
            });
            
            rows.forEach(row => tbody.appendChild(row));
            document.getElementById('shownCount').textContent = rows.length;
        }
        
        document.getElementById('infoFile').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Tiada fail dipilih';
            document.getElementById('fileNameDisplay').innerHTML = 
                `<i class="fas fa-file"></i> Fail dipilih: <strong>${fileName}</strong>`;
        });
        
        document.getElementById('editFile').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Tiada fail dipilih';
            document.getElementById('editFileNameDisplay').innerHTML = 
                `<i class="fas fa-file"></i> Fail baru: <strong>${fileName}</strong>`;
        });

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            const imageModal = document.getElementById('imageModal');
            
            if (event.target === modal) {
                closeEditModal();
            }
            if (event.target === imageModal) {
                closeImageModal();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleFields();
            document.getElementById('searchInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchTable();
                }
            });
            
            // Animasi untuk button tambah
            const addBtn = document.querySelector('.add-info-btn');
            if (addBtn) {
                addBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                addBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>