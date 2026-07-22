<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

if (isset($_POST['add'])) {

    $name = $_POST['student_name'];
    $gender = $_POST['gender'];
    $birth = $_POST['birth_date'];
    $class = $_POST['class_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO students
    (student_name, gender, birth_date, class_name, phone, address)
    VALUES
    ('$name','$gender','$birth','$class','$phone','$address')";

    mysqli_query($conn, $sql);
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>إدارة الطلاب</h2>

<form method="POST">
    <input type="text" name="student_name" placeholder="اسم الطالب" required><br><br>

    <select name="gender">
        <option>ذكر</option>
        <option>أنثى</option>
    </select><br><br>

    <input type="date" name="birth_date"><br><br>

    <input type="text" name="class_name" placeholder="الصف"><br><br>

    <input type="text" name="phone" placeholder="الهاتف"><br><br>

    <textarea name="address" placeholder="العنوان"></textarea><br><br>

    <button type="submit" name="add">إضافة طالب</button>
</form>

<hr>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>الاسم</th>
        <th>الجنس</th>
        <th>الصف</th>
        <th>الهاتف</th>
<th>الإجراءات</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

   <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['class_name']; ?></td>
    <td><?php echo $row['phone']; ?></td>

   <td>
    <a href="edit_student.php?id=<?php echo $row['id']; ?>">
        تعديل
    </a>

    |

    <a href="delete_student.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('هل تريد حذف هذا الطالب؟');">
        حذف
    </a>
</td>
</tr>

    <?php } ?>

</table>

<br>
<a href="dashboard.php">العودة للوحة التحكم</a>

</body>
</html>