<?php
// 1. بدء الجلسة (Session) لحفظ بيانات المستخدم عند تسجيل الدخول
session_start();

// 2. استدعاء ملف الاتصال بقاعدة البيانات
require_once 'db.php';

$error = '';

// 3. التحقق من إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "الرجاء إدخال البريد الإلكتروني وكلمة المرور!";
    } else {
        try {
            // البحث عن المستخدم بواسطة البريد الإلكتروني
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // التحقق من وجود المستخدم ومطابقة كلمة المرور المشفرة
            if ($user && password_verify($password, $user['password'])) {
                // حفظ بيانات المستخدم في الجلسة (Session) لنعرف من قام بالدخول
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // توجيهه مباشرة إلى الصفحة الرئيسية (Dashboard)
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة!";
            }
        } catch (PDOException $e) {
            $error = "حدث خطأ ما: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        .login-container { max-width: 400px; background: white; padding: 30px; margin: 0 auto; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #0069d9; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; }
        .link { text-align: center; margin-top: 15px; display: block; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>تسجيل الدخول</h2>

    <?php if (!empty($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">دخول</button>
    </form>

    <a href="register.php" class="link">ليس لديك حساب؟ أنشئ حساباً جديداً من هنا</a>
</div>

</body>
</html>