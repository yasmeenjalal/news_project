<?php
// 1. استدعاء ملف الاتصال بقاعدة البيانات
require_once 'db.php';

// متغيرات لحفظ رسائل الخطأ أو النجاح لتظهر للمستخدم
$error = '';
$success = '';

// 2. التحقق من أن المستخدم قام بالضغط على زر التسجيل (إرسال الفورم)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // استقبال البيانات وتنظيفها من الفراغات الزائدة
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // التحقق من أن جميع الحقول ممتلئة
    if (empty($name) || empty($email) || empty($password)) {
        $error = "الرجاء ملء جميع الحقول المطلوبة!";
    } else {
        // تشفير كلمة المرور لحمايتها قبل تخزينها في قاعدة البيانات
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            // تجهيز استعلام SQL لإدخال البيانات
            $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $pdo->prepare($sql);

            // تنفيذ الاستعلام وربط المتغيرات
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            $success = "تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.";
        } catch (PDOException $e) {
            // التحقق من إذا كان البريد الإلكتروني مسجلاً مسبقاً (Unique)
            if ($e->errorInfo[1] == 1062) {
                $error = "هذا البريد الإلكتروني مسجل بالفعل!";
            } else {
                $error = "حدث خطأ أثناء التسجيل: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        .register-container { max-width: 400px; background: white; padding: 30px; margin: 0 auto; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #218838; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; }
        .success { background-color: #d4edda; color: #155724; }
        .link { text-align: center; margin-top: 15px; display: block; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>إنشاء حساب جديد</h2>

    <?php if (!empty($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="form-group">
            <label>الاسم الكامل:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">تأكيد التسجيل</button>
    </form>

    <a href="login.php" class="link">لديك حساب بالفعل؟ سجل دخولك من هنا</a>
</div>

</body>
</html>