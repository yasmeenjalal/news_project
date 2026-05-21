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

// 3. التحقق من وجود معرف الخبر (ID) في الرابط وجلب بياناته القديمة
if (!isset($_GET['id'])) {
    header("Location: view_news.php");
    exit();
}

$news_id = $_GET['id'];

try {
    // جلب بيانات الخبر الحالي
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
    $stmt->execute([':id' => $news_id]);
    $news = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$news) {
        die("الخبر غير موجود!");
    }

    // جلب الفئات لعرضها في القائمة المنسدلة
    $cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("حدث خطأ في السيرفر: " . $e->getMessage());
}

// 4. معالجة البيانات عند الضغط على "تحديث الخبر" (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $details = trim($_POST['details']);
    $image_path = $news['image']; // افتراضياً نحتفظ بالصورة القديمة

    // التحقق من إذا قام المستخدم برفع صورة جديدة
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = 'uploads/';
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $new_image_name = uniqid('news_', true) . '.' . $image_ext;
        $target_file = $upload_dir . $new_image_name;

        if (move_uploaded_file($image_tmp, $target_file)) {
            $image_path = $target_file; // اعتماد مسار الصورة الجديدة
        } else {
            $error = "فشل رفع الصورة الجديدة.";
        }
    }

    if (empty($title) || empty($category_id) || empty($details)) {
        $error = "الرجاء ملء جميع الحقول المطلوبة!";
    } elseif (empty($error)) {
        try {
            // استعلام تحديث بيانات الخبر (UPDATE)
            $sql_update = "UPDATE news SET title = :title, details = :details, image = :image, category_id = :category_id WHERE id = :id";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([
                ':title' => $title,
                ':details' => $details,
                ':image' => $image_path,
                ':category_id' => $category_id,
                ':id' => $news_id
            ]);

            $success = "تم تحديث بيانات الخبر بنجاح!";
            // إعادة جلب البيانات المحدثة لتظهر في الفورم فوراً
            $stmt->execute([':id' => $news_id]);
            $news = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $error = "حدث خطأ أثناء التحديث: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الخبر</title>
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
        .current-img { width: 120px; height: 80px; object-fit: cover; border-radius: 4px; margin-top: 8px; display: block; }
        .btn { width: 100%; padding: 12px; background-color: #ffc107; color: #212529; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        .btn:hover { background-color: #e0a800; }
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
            <h2>تعديل بيانات الخبر القديمة</h2>

            <?php if (!empty($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="edit_news.php?id=<?php echo $news_id; ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>عنوان الخبر:</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label>اختر فئة الخبر:</label>
                    <select name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php if($category['id'] == $news['category_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>تفاصيل ومحتوى الخبر:</label>
                    <textarea name="details" required><?php echo htmlspecialchars($news['details']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>الصورة الحالية للخبر:</label>
                    <img src="<?php echo htmlspecialchars($news['image']); ?>" class="current-img" alt="الصورة القديمة">
                    <br>
                    <label style="margin-top: 10px;">رفع صورة جديدة (اختياري):</label>
                    <input type="file" name="image" accept="image/*">
                </div>

                <button type="submit" class="btn">تحديث وحفظ التعديلات</button>
            </form>

            <a href="view_news.php" class="back-link">العودة لقائمة الأخبار</a>
        </div>
    </div>

</body>
</html>