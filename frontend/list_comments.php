<?php
// استدعاء بيانات التعليقات
$comments = json_decode(file_get_contents('http://localhost/api/comments.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة التعليقات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة التعليقات</h1>
        <ul>
            <?php foreach ($comments as $comment) { ?>
                <li>
                    <a href="comment_details.php?id=<?php echo $comment['id']; ?>"><?php echo $comment['text']; ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء بيانات التعليقات ديناميكيا
        fetch('http://localhost/api/comments.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>