<?php
// استدعاء بيانات الوسوم
$tags = json_decode(file_get_contents('http://localhost/api/tags.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الوسوم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة الوسوم</h1>
        <ul>
            <?php foreach ($tags as $tag) { ?>
                <li>
                    <a href="tag_details.php?id=<?php echo $tag['id']; ?>"><?php echo $tag['name']; ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء بيانات الوسوم ديناميكيا
        fetch('http://localhost/api/tags.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>