<?php
session_start();
session_destroy(); // تدمير الجلسة ومسح البيانات
header("Location: login.php"); // إعادته لصفحة تسجيل الدخول
exit();
?>