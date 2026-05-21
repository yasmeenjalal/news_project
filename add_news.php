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

// 3. جلب الفئات المتاحة لعرضها في القائمة المنسدلة (Select Option)
try {
    $cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "حدث خطأ أثناء جلب الفئات: " . $e->getMessage();
}

// 4. معالجة البيانات عند إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $details = trim($_POST['details']);
    $user_id = $_SESSION['user_id']; // ID المستخدم الحالي من السيشين

    // التعامل مع رفع الصورة
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];

    // تحديد مسار حفظ الصورة المرفوعة
    $upload_dir = 'uploads/';
    // توليد اسم فريد للصورة لمنع تكرار الأسماء
    $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
    $new_image_name = uniqid('news_', true) . '.' . $image_ext;
    $target_file = $upload_dir . $new_image_name;

    // التحقق من الحقول
    if (empty($title) || empty($category_id) || empty($details) || empty($image_name)) {
        $error = "الرجاء ملء جميع الحقول واختيار صورة للخبر!";
    } else {
        // رفع الصورة فعلياً إلى مجلد uploads
        if (move_uploaded_file($image_tmp, $target_file)) {
            try {
                // استعلام إدخال الخبر في قاعدة البيانات
                $sql = "INSERT INTO news (title, details, image, category_id, user_id)
                        VALUES (:title, :details, :image, :category_id, :user_id)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':title' => $title,
                    ':details' => $details,
                    ':image' => $target_file, // حفظ مسار الصورة
                    ':category_id' => $category_id,
                    ':user_id' => $user_id
                ]);

                $success = "تم إضافة الخبر ونشر الصورة بنجاح!";
            } catch (PDOException $e) {
                $error = "حدث خطأ أثناء حفظ الخبر: " . $e->getMessage();
            }
        } else {
            $error = "فشل رفع الصورة إلى السيرفر، تأكد من صلاحيات المجلد.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة خبر جديد</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f7f6; display: flex; }
        .sidebar { width: 250px; background-color: #343a40; color: white; min-height: 100vh; padding: 20px 0; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #fff; }
        .sidebar a { display: block; color: #ddd; padding: 15px 20px; text-decoration: none; font-size: 16px; border-bottom: 1px solid #4b5259; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .sidebar a.logout { background-color: #dc3545; color: white; margin-top: 50px; border: none; }
        .sidebar a.logout:hover { background-color: #bd2130; }

        .main-content { flex: 1; padding: 30px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); max-width: 650px; margin: 0 auto; }
        h2 { margin-top: 0; color: #333; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-group input[type="text"], .form-group select, .form-group textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; }
        .form-group textarea { height: 120px; resize: vertical; }
        .btn { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background-color: #0069d9; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; }
        .success { background-color: #d4edda; color: #155724; }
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
            <h2>إضافة خبر جديد</h2>

            <?php if (!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="add_news.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>عنوان الخبر:</label>
                    <input type="text" name="title" placeholder="أدخل عنواناً جذاباً للخبر..." required>
                </div>

                <div class="form-group">
                    <label>اختر فئة الخبر:</label>
                    <select name="category_id" required>
                        <option value="">-- اختر الفئة المناسبة --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>تفاصيل ومحتوى الخبر:</label>
                    <textarea name="details" placeholder="اكتبي تفاصيل الخبر هنا بكل وضوح..." required></textarea>
                </div>

                <div class="form-group">
                    <label>صورة الخبر الإيضاحية:</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <button type="submit" class="btn">نشر وإضافة الخبر</button>
            </form>
        </div>
    </div>

</body>
</html>