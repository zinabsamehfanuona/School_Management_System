<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>مرحباً <?php echo $_SESSION['name']; ?></h1>

<ul>
    <li><a href="students.php">إدارة الطلاب</a></li>
    <li><a href="#">إدارة المعلمين</a></li>
    <li><a href="#">إدارة الصفوف</a></li>
    <li><a href="#">إدارة المواد</a></li>
    <li><a href="#">إدارة العلامات</a></li>
    <li><a href="logout.php">تسجيل الخروج</a></li>
</ul>

</body>
</html>