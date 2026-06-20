<?php
// استدعاء بيانات الأقسام
$categories = json_decode(file_get_contents('http://localhost/api/categories.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الأقسام</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة الأقسام</h1>
        <ul>
            <?php foreach ($categories as $category) { ?>
                <li>
                    <a href="category_details.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء بيانات الأقسام ديناميكيا
        fetch('http://localhost/api/categories.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>