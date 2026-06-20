<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة لتسجيل الدخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = 'SELECT * FROM user WHERE username = ? AND password = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user) {
        // إنشاء جلسة للمستخدم
        $_SESSION['user_id'] = $user['id'];
        return true;
    } else {
        return false;
    }
}

// دالة لتسجيل مستخدم جديد
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = 'INSERT INTO user (username, password, email) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $username, $password, $email);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لجلب بيانات المستخدم
function getUser($id) {
    // استعلام لجلب بيانات المستخدم
    $query = 'SELECT * FROM user WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (login($username, $password)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        if (register($username, $password, $email)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_user') {
        $id = $_GET['id'];
        $user = getUser($id);
        echo json_encode($user);
    }
}
?>