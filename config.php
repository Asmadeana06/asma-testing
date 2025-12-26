<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kvsp1gpt');

// Mulai session di sini agar tersedia di semua file
if (session_status() === PHP_SESSION_NONE) {
    // Pengaturan session untuk lebih aman
    ini_set('session.cookie_lifetime', 86400); // 1 hari
    ini_set('session.gc_maxlifetime', 86400);
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'] ?? 'localhost',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Auto-create uploads folder
function ensureUploadsFolder() {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
        // Buat file security
        file_put_contents($upload_dir . 'index.html', '<html><body><h1>Directory access forbidden</h1></body></html>');
        file_put_contents($upload_dir . '.htaccess', 
            "Order deny,allow\nDeny from all\n<Files ~ \"\\.(jpg|jpeg|png|gif|pdf)$\">\nAllow from all\n</Files>");
    }
}

// Panggil function untuk buat folder
ensureUploadsFolder();

// Buat koneksi
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Fungsi untuk mendapatkan data (FIXED)
function getInformationByCategory($category) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT i.*, c.name as category_name, c.description as category_desc
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = ? 
        ORDER BY i.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([$category]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Pastikan file_path tidak NULL
    foreach ($results as &$result) {
        if (empty($result['file_path'])) {
            $result['file_path'] = '';
        }
    }
    
    return $results;
}

// Fungsi untuk mendapatkan semua maklumat (untuk admin)
function getAllInformation() {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT i.*, c.name as category_name, c.description as category_desc
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        ORDER BY i.created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk menambah maklumat baru
function addInformation($category_id, $title, $date, $description, $file_path = '', $position = '') {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO information (category_id, title, date, description, file_path, position) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$category_id, $title, $date, $description, $file_path, $position]);
}

// Fungsi untuk mengemaskini maklumat
function updateInformation($id, $title, $date, $description, $file_path = null, $position = '') {
    global $pdo;
    
    if ($file_path) {
        $stmt = $pdo->prepare("UPDATE information SET title = ?, date = ?, description = ?, file_path = ?, position = ? WHERE id = ?");
        return $stmt->execute([$title, $date, $description, $file_path, $position, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE information SET title = ?, date = ?, description = ?, position = ? WHERE id = ?");
        return $stmt->execute([$title, $date, $description, $position, $id]);
    }
}

// Fungsi untuk memadam maklumat
function deleteInformation($id) {
    global $pdo;
    
    $stmt = $pdo->prepare("DELETE FROM information WHERE id = ?");
    return $stmt->execute([$id]);
}

// FUNGSI LOGIN DIPERBAIKI
function loginAdmin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // Check jika password adalah hash
        if (password_verify($password, $admin['password'])) {
            return $admin;
        }
        // Check jika password plain text match (untuk testing)
        elseif ($admin['password'] === $password) {
            return $admin;
        }
    }
    
    return false;
}

// Fungsi untuk mendapatkan kategori
function getCategories() {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM info_categories ORDER BY id");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mendapatkan category_id dari nama kategori
function getCategoryId($category_name) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM info_categories WHERE name = ?");
    $stmt->execute([$category_name]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null;
}

// Fungsi untuk check jika admin sudah login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Fungsi untuk logout
function logoutAdmin() {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_id']);
    session_destroy();
}

// ========== FUNGSI KHAS UNTUK PEPERIKSAAN ==========

/**
 * Fungsi untuk mendapatkan maklumat peperiksaan secara khusus
 * @param string $search_term - Term carian (optional)
 * @return array
 */
function getExamsInformation($search_term = '') {
    global $pdo;
    
    $sql = "
        SELECT i.*, c.name as category_name, c.description as category_desc
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan'
    ";
    
    $params = [];
    
    if (!empty($search_term)) {
        $sql .= " AND (i.title LIKE ? OR i.description LIKE ? OR i.position LIKE ?)";
        $params = ["%$search_term%", "%$search_term%", "%$search_term%"];
    }
    
    $sql .= " ORDER BY 
        CASE 
            WHEN i.date >= CURDATE() THEN 0 
            ELSE 1 
        END,
        i.date ASC,
        i.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    
    if (!empty($params)) {
        $stmt->execute($params);
    } else {
        $stmt->execute();
    }
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Klasifikasikan peperiksaan berdasarkan tarikh
    foreach ($results as &$result) {
        $exam_date = strtotime($result['date']);
        $today = strtotime('today');
        
        if ($exam_date === false || $result['date'] === '0000-00-00') {
            $result['exam_status'] = 'no_date';
        } elseif ($exam_date < $today) {
            $result['exam_status'] = 'completed';
        } elseif ($exam_date == $today) {
            $result['exam_status'] = 'today';
        } elseif ($exam_date <= strtotime('+7 days')) {
            $result['exam_status'] = 'upcoming_week';
        } else {
            $result['exam_status'] = 'future';
        }
    }
    
    return $results;
}

/**
 * Fungsi untuk menambah peperiksaan baru
 * @param string $title - Tajuk peperiksaan
 * @param string $exam_date - Tarikh peperiksaan
 * @param string $session - Sesi/Semester
 * @param string $description - Keterangan
 * @param string $file_path - Path fail (optional)
 * @param string $exam_type - Jenis peperiksaan (optional)
 * @return bool
 */
function addExamInformation($title, $exam_date, $session, $description, $file_path = '', $exam_type = '') {
    global $pdo;
    
    // Dapatkan category_id untuk peperiksaan
    $category_id = getCategoryId('peperiksaan');
    
    if (!$category_id) {
        // Jika kategori peperiksaan tidak wujud, buat dulu
        $stmt = $pdo->prepare("INSERT INTO info_categories (name, description) VALUES ('peperiksaan', 'Maklumat Peperiksaan')");
        $stmt->execute();
        $category_id = $pdo->lastInsertId();
    }
    
    // Format position: Session | Jenis
    $position = trim($session);
    if (!empty($exam_type)) {
        $position .= ' | ' . trim($exam_type);
    }
    
    $stmt = $pdo->prepare("INSERT INTO information (category_id, title, date, description, file_path, position) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$category_id, $title, $exam_date, $description, $file_path, $position]);
}

/**
 * Fungsi untuk mengemaskini maklumat peperiksaan
 * @param int $id - ID maklumat
 * @param string $title - Tajuk peperiksaan
 * @param string $exam_date - Tarikh peperiksaan
 * @param string $session - Sesi/Semester
 * @param string $description - Keterangan
 * @param string|null $file_path - Path fail baru (optional)
 * @param string $exam_type - Jenis peperiksaan (optional)
 * @return bool
 */
function updateExamInformation($id, $title, $exam_date, $session, $description, $file_path = null, $exam_type = '') {
    global $pdo;
    
    $position = trim($session);
    if (!empty($exam_type)) {
        $position .= ' | ' . trim($exam_type);
    }
    
    if ($file_path) {
        $stmt = $pdo->prepare("UPDATE information SET title = ?, date = ?, description = ?, file_path = ?, position = ? WHERE id = ?");
        return $stmt->execute([$title, $exam_date, $description, $file_path, $position, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE information SET title = ?, date = ?, description = ?, position = ? WHERE id = ?");
        return $stmt->execute([$title, $exam_date, $description, $position, $id]);
    }
}

/**
 * Fungsi untuk mendapatkan peperiksaan yang akan datang
 * @param int $limit - Bilangan rekod
 * @return array
 */
function getUpcomingExams($limit = 5) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT i.*, c.name as category_name
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan' 
        AND i.date >= CURDATE()
        ORDER BY i.date ASC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Fungsi untuk mendapatkan statistik peperiksaan
 * @return array
 */
function getExamStatistics() {
    global $pdo;
    
    $stats = [];
    
    // Total peperiksaan
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total 
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan'
    ");
    $stmt->execute();
    $stats['total'] = $stmt->fetchColumn();
    
    // Peperiksaan akan datang
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as upcoming 
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan' 
        AND i.date >= CURDATE()
    ");
    $stmt->execute();
    $stats['upcoming'] = $stmt->fetchColumn();
    
    // Peperiksaan lepas
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as completed 
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan' 
        AND i.date < CURDATE()
    ");
    $stmt->execute();
    $stats['completed'] = $stmt->fetchColumn();
    
    // Peperiksaan minggu ini
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as this_week 
        FROM information i 
        JOIN info_categories c ON i.category_id = c.id 
        WHERE c.name = 'peperiksaan' 
        AND i.date >= CURDATE() 
        AND i.date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ");
    $stmt->execute();
    $stats['this_week'] = $stmt->fetchColumn();
    
    return $stats;
}
?>