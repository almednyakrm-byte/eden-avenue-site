<?php
// استدعاء بيانات الفئة
$category_id = $_GET['id'];
$category = json_decode(file_get_contents('http://localhost/api/categories.php?id=' . $category_id), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الفئة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تفاصيل الفئة</h1>
        <p><?php echo $category['name']; ?></p>
        <p><?php echo $category['description']; ?></p>
    </div>
    <script>
        // استدعاء بيانات الفئة ديناميكيا
        fetch('http://localhost/api/categories.php?id=' + <?php echo $category_id; ?>)
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>