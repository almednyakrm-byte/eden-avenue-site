<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة لإضافة تعليق جديد
function addComment($post_id, $user_id, $content) {
    // استعلام لإضافة تعليق جديد
    $query = 'INSERT INTO comment (post_id, user_id, content) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iis', $post_id, $user_id, $content);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لجلب جميع التعليقات
function getComments() {
    // استعلام لجلب جميع التعليقات
    $query = 'SELECT * FROM comment';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// دالة لجلب تعليق محدد
function getComment($id) {
    // استعلام لجلب تعليق محدد
    $query = 'SELECT * FROM comment WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة لتحديث تعليق
function updateComment($id, $content) {
    // استعلام لتحديث تعليق
    $query = 'UPDATE comment SET content = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $content, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لحذف تعليق
function deleteComment($id) {
    // استعلام لحذف تعليق
    $query = 'DELETE FROM comment WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_comment') {
        $post_id = $_POST['post_id'];
        $user_id = $_POST['user_id'];
        $content = $_POST['content'];
        if (addComment($post_id, $user_id, $content)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_comments') {
        $comments = getComments();
        echo json_encode($comments);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'get_comment') {
        $id = $_GET['id'];
        $comment = getComment($id);
        echo json_encode($comment);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_PUT['action']) && $_PUT['action'] == 'update_comment') {
        $id = $_PUT['id'];
        $content = $_PUT['content'];
        if (updateComment($id, $content)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete_comment') {
        $id = $_DELETE['id'];
        if (deleteComment($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
?>