<?php
// استدعاء بيانات الوسم
$tag_id = $_GET['id'];
$tag = json_decode(file_get_contents('http://localhost/api/tags.php?id=' . $tag_id), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الوسم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تفاصيل الوسم</h1>
        <p><?php echo $tag['name']; ?></p>
        <p><?php echo $tag['description']; ?></p>
    </div>
    <script>
        // استدعاء بيانات الوسم ديناميكيا
        fetch('http://localhost/api/tags.php?id=' + <?php echo $tag_id; ?>)
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>