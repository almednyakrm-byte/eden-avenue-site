<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة لإضافة منشور جديد
function addPost($title, $content, $category_id, $tag_id) {
    // استعلام لإضافة منشور جديد
    $query = 'INSERT INTO post (title, content, category_id, tag_id) VALUES (?, ?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssii', $title, $content, $category_id, $tag_id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لجلب جميع المنشورات
function getPosts() {
    // استعلام لجلب جميع المنشورات
    $query = 'SELECT * FROM post';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// دالة لجلب منشور محدد
function getPost($id) {
    // استعلام لجلب منشور محدد
    $query = 'SELECT * FROM post WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة لتحديث منشور
function updatePost($id, $title, $content, $category_id, $tag_id) {
    // استعلام لتحديث منشور
    $query = 'UPDATE post SET title = ?, content = ?, category_id = ?, tag_id = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssiii', $title, $content, $category_id, $tag_id, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لحذف منشور
function deletePost($id) {
    // استعلام لحذف منشور
    $query = 'DELETE FROM post WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_post') {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];
        $tag_id = $_POST['tag_id'];
        if (addPost($title, $content, $category_id, $tag_id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_posts') {
        $posts = getPosts();
        echo json_encode($posts);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'get_post') {
        $id = $_GET['id'];
        $post = getPost($id);
        echo json_encode($post);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_PUT['action']) && $_PUT['action'] == 'update_post') {
        $id = $_PUT['id'];
        $title = $_PUT['title'];
        $content = $_PUT['content'];
        $category_id = $_PUT['category_id'];
        $tag_id = $_PUT['tag_id'];
        if (updatePost($id, $title, $content, $category_id, $tag_id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete_post') {
        $id = $_DELETE['id'];
        if (deletePost($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
?>