<?php
session_start();
include("db.php");

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM students WHERE id=$id"
);

$student = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name = $_POST['student_name'];
    $gender = $_POST['gender'];
    $birth = $_POST['birth_date'];
    $class = $_POST['class_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE students SET
            student_name='$name',
            gender='$gender',
            birth_date='$birth',
            class_name='$class',
            phone='$phone',
            address='$address'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>تعديل الطالب</title>
</head>
<body>

<h2>تعديل بيانات الطالب</h2>

<form method="POST">

    <input type="text"
           name="student_name"
           value="<?php echo $student['student_name']; ?>"
           required><br><br>

    <input type="text"
           name="gender"
           value="<?php echo $student['gender']; ?>">
    <br><br>

    <input type="date"
           name="birth_date"
           value="<?php echo $student['birth_date']; ?>">
    <br><br>

    <input type="text"
           name="class_name"
           value="<?php echo $student['class_name']; ?>">
    <br><br>

    <input type="text"
           name="phone"
           value="<?php echo $student['phone']; ?>">
    <br><br>

    <textarea name="address"><?php
        echo $student['address'];
    ?></textarea>

    <br><br>

    <button type="submit" name="update">
        حفظ التعديلات
    </button>

</form>

</body>
</html>