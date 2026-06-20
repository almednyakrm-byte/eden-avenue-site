<?php
// استدعاء بيانات تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $response = json_decode(file_get_contents('http://localhost/api/auth.php?username=' . $username . '&password=' . $password), true);
    if ($response['success']) {
        // تسجيل الدخول بنجاح
        header('Location: index.php');
        exit;
    } else {
        // خطأ في تسجيل الدخول
        echo '<p>خطأ في تسجيل الدخول</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تسجيل الدخول</h1>
        <form action="" method="post">
            <label for="username">اسم المستخدم</label>
            <input type="text" id="username" name="username"><br><br>
            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password"><br><br>
            <input type="submit" value="تسجيل الدخول">
        </form>
    </div>
    <script>
        // استدعاء بيانات تسجيل الدخول ديناميكيا
        fetch('http://localhost/api/auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ username: 'username', password: 'password' })
        })
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>