<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة لإضافة تصنيف جديد
function addCategory($name) {
    // استعلام لإضافة تصنيف جديد
    $query = 'INSERT INTO category (name) VALUES (?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $name);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لجلب جميع التصنيفات
function getCategories() {
    // استعلام لجلب جميع التصنيفات
    $query = 'SELECT * FROM category';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// دالة لجلب تصنيف محدد
function getCategory($id) {
    // استعلام لجلب تصنيف محدد
    $query = 'SELECT * FROM category WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// دالة لتحديث تصنيف
function updateCategory($id, $name) {
    // استعلام لتحديث تصنيف
    $query = 'UPDATE category SET name = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $name, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة لحذف تصنيف
function deleteCategory($id) {
    // استعلام لحذف تصنيف
    $query = 'DELETE FROM category WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_category') {
        $name = $_POST['name'];
        if (addCategory($name)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_categories') {
        $categories = getCategories();
        echo json_encode($categories);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'get_category') {
        $id = $_GET['id'];
        $category = getCategory($id);
        echo json_encode($category);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_PUT['action']) && $_PUT['action'] == 'update_category') {
        $id = $_PUT['id'];
        $name = $_PUT['name'];
        if (updateCategory($id, $name)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete_category') {
        $id = $_DELETE['id'];
        if (deleteCategory($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
?>