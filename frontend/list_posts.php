<?php
// استدعاء بيانات المنشورات
$posts = json_decode(file_get_contents('http://localhost/api/posts.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المنشورات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة المنشورات</h1>
        <ul>
            <?php foreach ($posts as $post) { ?>
                <li>
                    <a href="post_details.php?id=<?php echo $post['id']; ?>"><?php echo $post['title']; ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء بيانات المنشورات ديناميكيا
        fetch('http://localhost/api/posts.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>