<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Auto-create uploads folder jika belum wujud
ensureUploadsFolder();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'login':
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $admin = loginAdmin($username, $password);
            if ($admin) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                
                // Set session cookie parameters for persistence
                $cookieParams = session_get_cookie_params();
                setcookie(
                    session_name(),
                    session_id(),
                    time() + (86400 * 30), // 30 days
                    $cookieParams["path"],
                    $cookieParams["domain"],
                    $cookieParams["secure"],
                    $cookieParams["httponly"]
                );
                
                // Regenerate session ID untuk keselamatan
                session_regenerate_id(true);
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Login berjaya',
                    'username' => $admin['username']
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Nama pengguna atau kata laluan salah'
                ]);
            }
            break;
            
        case 'logout':
            // Clear semua session data
            $_SESSION = array();
            
            // If it's desired to kill the session, also delete the session cookie.
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            // Finally, destroy the session.
            session_destroy();
            
            echo json_encode(['success' => true, 'message' => 'Logout berjaya']);
            break;
            
        case 'get_info':
            $category = $_POST['category'] ?? '';
            if ($category) {
                $data = getInformationByCategory($category);
                
                echo json_encode(['success' => true, 'data' => $data]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Kategori tidak ditentukan']);
            }
            break;
            
        case 'add_info':
            if (!isset($_SESSION['admin_logged_in'])) {
                echo json_encode(['success' => false, 'message' => 'Tidak dibenarkan. Sila login semula.']);
                break;
            }
            
            $category_name = $_POST['category'] ?? '';
            $title = $_POST['title'] ?? '';
            $date = $_POST['date'] ?? '';
            $description = $_POST['description'] ?? '';
            $position = $_POST['position'] ?? '';
            
            $category_id = getCategoryId($category_name);
            
            if (!$category_id) {
                echo json_encode(['success' => false, 'message' => 'Kategori tidak sah']);
                break;
            }
            
            // Handle file upload
            $file_path = '';
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'uploads/';
                
                $file_name = time() . '_' . basename($_FILES['file']['name']);
                $target_path = $upload_dir . $file_name;
                
                // Check file size (5MB limit)
                if ($_FILES['file']['size'] > 5000000) {
                    echo json_encode(['success' => false, 'message' => 'Fail terlalu besar. Maksimum 5MB.']);
                    break;
                }
                
                // Check file type
                $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
                $file_type = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));
                if (!in_array($file_type, $allowed_types)) {
                    echo json_encode(['success' => false, 'message' => 'Hanya fail PDF, JPG, JPEG, PNG dibenarkan.']);
                    break;
                }
                
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
                    $file_path = $upload_dir . $file_name;
                }
            }
            
            if (addInformation($category_id, $title, $date, $description, $file_path, $position)) {
                echo json_encode(['success' => true, 'message' => 'Maklumat berjaya ditambah']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menambah maklumat']);
            }
            break;
            
        case 'update_info':
            if (!isset($_SESSION['admin_logged_in'])) {
                echo json_encode(['success' => false, 'message' => 'Tidak dibenarkan. Sila login semula.']);
                break;
            }
            
            $id = $_POST['id'] ?? '';
            $title = $_POST['title'] ?? '';
            $date = $_POST['date'] ?? '';
            $description = $_POST['description'] ?? '';
            $position = $_POST['position'] ?? '';
            
            // Handle file upload
            $file_path = null;
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'uploads/';
                
                $file_name = time() . '_' . basename($_FILES['file']['name']);
                $target_path = $upload_dir . $file_name;
                
                // Check file size (5MB limit)
                if ($_FILES['file']['size'] > 5000000) {
                    echo json_encode(['success' => false, 'message' => 'Fail terlalu besar. Maksimum 5MB.']);
                    break;
                }
                
                // Check file type
                $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
                $file_type = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));
                if (!in_array($file_type, $allowed_types)) {
                    echo json_encode(['success' => false, 'message' => 'Hanya fail PDF, JPG, JPEG, PNG dibenarkan.']);
                    break;
                }
                
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
                    $file_path = $file_name;
                }
            }
            
            if (updateInformation($id, $title, $date, $description, $file_path, $position)) {
                echo json_encode(['success' => true, 'message' => 'Maklumat berjaya dikemaskini']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengemaskini maklumat']);
            }
            break;
            
        case 'delete_info':
            if (!isset($_SESSION['admin_logged_in'])) {
                echo json_encode(['success' => false, 'message' => 'Tidak dibenarkan. Sila login semula.']);
                break;
            }
            
            $id = $_POST['id'] ?? '';
            
            if (deleteInformation($id)) {
                echo json_encode(['success' => true, 'message' => 'Maklumat berjaya dipadam']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal memadam maklumat']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Tindakan tidak dikenali: ' . $action]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method tidak dibenarkan']);
}
?>