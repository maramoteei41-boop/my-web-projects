
<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "admin") {
                header("Location: dashboard.php");
                exit;
            } 
            elseif ($user['role'] == "enduser") {
                header("Location: store.php");
                exit;
            }

        } else {
            $error = "كلمة المرور غير صحيحة";
        }

    } else {
        $error = "اسم المستخدم غير موجود";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>

<body>

    <h2>تسجيل الدخول إلى النظام</h2>

    <form method="POST">

        <label>اسم المستخدم:</label>
        <input type="text" name="username" required>

        <br><br>

        <label>كلمة المرور:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="login">دخول</button>

    </form>

    <p style="color:red;">
        <?php echo $error; ?>
    </p>

</body>
</html>
