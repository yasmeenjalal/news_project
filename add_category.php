<?php
// 1. بدء الجلسة والتحقق من تسجيل الدخول
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. استدعاء ملف الاتصال بقاعدة البيانات
require_once 'db.php';

$error = '';
$success = '';

// 3. معالجة البيانات عند إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {
        $error = "الرجاء إدخال اسم الفئة!";
    } else {
        try {
            // استعلام إدخال الفئة الجديدة في جدول categories
            $sql = "INSERT INTO categories (name) VALUES (:name)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':name' => $category_name]);

            $success = "تم إضافة الفئة بنجاح!";
        } catch (PDOException $e) {
            $error = "حدث خطأ أثناء الإضافة: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة فئة جديدة</title>
    <style>
        /* الحفاظ على نفس تصميم الـ Dashboard */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f7f6; display: flex; }
        .sidebar { width: 250px; background-color: #343a40; color: white; min-height: 100vh; padding: 20px 0; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #fff; }
        .sidebar a { display: block; color: #ddd; padding: 15px 20px; text-decoration: none; font-size: 16px; border-bottom: 1px solid #4b5259; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .sidebar a.logout { background-color: #dc3545; color: white; margin-top: 50px; border: none; }
        .sidebar a.logout:hover { background-color: #bd2130; }

        .main-content { flex: 1; padding: 30px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); max-width: 500px; margin: 0 auto; }
        h2 { margin-top: 0; color: #333; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background-color: #218838; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; }
        .success { background-color: #d4edda; color: #155724; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; }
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
        <div class="card">
            <h2>إضافة فئة أخبار جديدة</h2>

            <?php if (!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="add_category.php" method="POST">
                <div class="form-group">
                    <label>اسم الفئة (مثل: أخبار رياضية):</label>
                    <input type="text" name="category_name" placeholder="أدخل اسم الفئة هنا..." required>
                </div>
                <button type="submit" class="btn">حفظ الفئة</button>
            </form>

            <a href="dashboard.php" class="back-link">العودة للرئيسية</a>
        </div>
    </div>

</body>
</html>