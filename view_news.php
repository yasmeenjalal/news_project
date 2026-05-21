<?php
// 1. بدء الجلسة والتحقق من تسجيل الدخول
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. استدعاء ملف الاتصال بقاعدة البيانات
require_once 'db.php';

$message = '';
$message_class = '';

// 3. معالجة عملية الحذف الناعم (Soft Delete) عند الضغط على زر الحذف
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        // تحديث حالة الخبر إلى deleted بدلاً من مسحه نهائياً
        $sql_delete = "UPDATE news SET status = 'deleted' WHERE id = :id";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([':id' => $delete_id]);

        $message = "تم نقل الخبر إلى سلة المحذوفات بنجاح!";
        $message_class = "success";
    } catch (PDOException $e) {
        $message = "حدث خطأ أثناء الحذف: " . $e->getMessage();
        $message_class = "error";
    }
}

// 4. جلب الأخبار النشطة (active) فقط مع اسم الفئة واسم المستخدم الذي أضافها
try {
    $sql = "SELECT news.*, categories.name AS category_name, users.name AS user_name
            FROM news
            LEFT JOIN categories ON news.category_id = categories.id
            LEFT JOIN users ON news.user_id = users.id
            WHERE news.status = 'active'
            ORDER BY news.id DESC";
    $stmt = $pdo->query($sql);
    $all_news = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("حدث خطأ أثناء جلب الأخبار: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض جميع الأخبار</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f7f6; display: flex; }
        .sidebar { width: 250px; background-color: #343a40; color: white; min-height: 100vh; padding: 20px 0; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #fff; }
        .sidebar a { display: block; color: #ddd; padding: 15px 20px; text-decoration: none; font-size: 16px; border-bottom: 1px solid #4b5259; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .sidebar a.logout { background-color: #dc3545; color: white; margin-top: 50px; border: none; }
        .sidebar a.logout:hover { background-color: #bd2130; }

        .main-content { flex: 1; padding: 30px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #333; }

        /* تنسيق جدول الأخبار */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px 15px; border: 1px solid #dee2e6; text-align: right; vertical-align: middle; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f8f9fa; }

        .news-img { width: 80px; height: 50px; object-fit: cover; border-radius: 4px; }

        /* أزرار التحكم */
        .btn-action { padding: 6px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 14px; margin-left: 5px; display: inline-block; }
        .btn-edit { background-color: #ffc107; color: #212529; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-delete { background-color: #dc3545; }
        .btn-delete:hover { background-color: #c82333; }

        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; }
        .success { background-color: #d4edda; color: #155724; }
        .no-data { text-align: center; color: #666; padding: 20px; }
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
            <h2>جميع الأخبار المنشورة</h2>

            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_class; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>عنوان الخبر</th>
                        <th>الفئة</th>
                        <th>الكاتب</th>
                        <th>تفاصيل الخبر</th>
                        <th style="width: 150px;">العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($all_news) > 0): ?>
                        <?php foreach ($all_news as $news): ?>
                            <tr>
                                <td><img src="<?php echo htmlspecialchars($news['image']); ?>" class="news-img" alt="صورة الخبر"></td>
                                <td><strong><?php echo htmlspecialchars($news['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($news['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($news['user_name']); ?></td>
                                <td><?php echo mb_strimwidth(htmlspecialchars($news['details']), 0, 50, "..."); ?></td>
                                <td>
                                    <a href="edit_news.php?id=<?php echo $news['id']; ?>" class="btn-action btn-edit">تعديل</a>
                                    <a href="view_news.php?delete_id=<?php echo $news['id']; ?>" class="btn-action btn-delete" onclick="return confirm('هل أنت متأكد من نقل هذا الخبر للمحذوفات؟')">حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">لا توجد أخبار منشورة حالياً!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>