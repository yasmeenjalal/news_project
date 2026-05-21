<?php
// 1. بدء الجلسة للتحقق من أن المستخدم مسجل الدخول بالفعل
session_start();

// إذا حاول شخص دخول الصفحة بدون تسجيل دخول، يتم تحويله لصفحة login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - نظام إدارة الأخبار</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f7f6; display: flex; }

        /* تنسيق القائمة الجانبية (Sidebar) */
        .sidebar { width: 250px; background-color: #343a40; color: white; min-height: 100vh; padding: 20px 0; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #fff; }
        .sidebar a { display: block; color: #ddd; padding: 15px 20px; text-decoration: none; font-size: 16px; border-bottom: 1px solid #4b5259; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .sidebar a.logout { background-color: #dc3545; color: white; margin-top: 50px; border: none; }
        .sidebar a.logout:hover { background-color: #bd2130; }

        /* مساحة المحتوى الرئيسي */
        .main-content { flex: 1; padding: 30px; }
        .header { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .welcome-msg { font-size: 18px; color: #333; }

        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>إدارة الأخبار</h3>
        <a href="add_category.php">إضافة فئة</a>
        <a href="view_categories.php">عرض الفئات</a>
        <a href="add_news.php">إضافة خبر</a>
        <a href="view_news.php">عرض جميع الأخبار</a>
        <a href="deleted_news.php">عرض الأخبار المحذوفة</a>
        <a href="logout.php" class="logout">تسجيل الخروج</a>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="welcome-msg">
                مرحباً بك يا <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> في لوحة التحكم 👋
            </div>
        </div>

        <div class="card">
            <h2>مرحباً بك في النظام</h2>
            <p>من خلال القائمة الجانبية يمكنك إدارة الفئات والأخبار الخاصة بالنظام بكل سهولة.</p>
        </div>
    </div>

</body>
</html>