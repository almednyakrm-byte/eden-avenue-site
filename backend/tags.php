<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة لإضافة علامة جديدة
function addTag($name) {
    // استعلام لإضافة علامة جديدة
    $query = 'INSERT INTO tag (name) VALUES (?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $name);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لجلب جميع العلامات
function getTags() {
    // استعلام لجلب جميع العلامات
    $query = 'SELECT * FROM tag';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// دالة لجلب علامة محددة
function getTag($id) {
    // استعلام لجلب علامة محددة
    $query = 'SELECT * FROM tag WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة لتحديث علامة
function updateTag($id, $name) {
    // استعلام لتحديث علامة
    $query = 'UPDATE tag SET name = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $name, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لحذف علامة
function deleteTag($id) {
    // استعلام لحذف علامة
    $query = 'DELETE FROM tag WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_tag') {
        $name = $_POST['name'];
        if (addTag($name)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_tags') {
        $tags = getTags();
        echo json_encode($tags);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'get_tag') {
        $id = $_GET['id'];
        $tag = getTag($id);
        echo json_encode($tag);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_PUT['action']) && $_PUT['action'] == 'update_tag') {
        $id = $_PUT['id'];
        $name = $_PUT['name'];
        if (updateTag($id, $name)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete_tag') {
        $id = $_DELETE['id'];
        if (deleteTag($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
?>