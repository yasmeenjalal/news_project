<?php
// إعدادات الاتصال بالسيرفر المحلي
$host = 'localhost';
$dbname = 'news_db'; // اسم قاعدة البيانات التي أنشأناها
$username = 'root';  // الاسم الافتراضي في XAMPP
$password = '';      // كلمة المرور الافتراضية تكون فارغة في XAMPP

try {
    // الاتصال باستخدام تقنية PDO لضمان الحماية والأمان
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // تفعيل وضع الأخطاء لإظهار أي مشكلة بوضوح أثناء البرمجة
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // في حال فشل الاتصال، ستظهر هذه الرسالة
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>