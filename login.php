<?php
session_start();
include("db.php");

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['full_name'];

        header("Location: dashboard.php");
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>School Management System</h2>

<form method="POST">
    <input type="text" name="username"
           placeholder="Username" required><br><br>

    <input type="password" name="password"
           placeholder="Password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($error)) {
    echo $error;
}
?>

</body>
</html>