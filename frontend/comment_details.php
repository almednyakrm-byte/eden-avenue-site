<?php
// استدعاء بيانات التعليق
$comment_id = $_GET['id'];
$comment = json_decode(file_get_contents('http://localhost/api/comments.php?id=' . $comment_id), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل التعليق</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تفاصيل التعليق</h1>
        <p><?php echo $comment['text']; ?></p>
        <p><?php echo $comment['author']; ?></p>
    </div>
    <script>
        // استدعاء بيانات التعليق ديناميكيا
        fetch('http://localhost/api/comments.php?id=' + <?php echo $comment_id; ?>)
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>