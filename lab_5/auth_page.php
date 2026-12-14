<?php
session_start();
include "db.php";
if (isset($_GET["logout"])) {
    session_unset(); // من الكاش 
    session_destroy(); // من السرفر 
    header("Location: auth_page.php");
    exit;
}
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $action_type = $_POST["action_type"];
    if ($username != "" && $password != "") {
        if ($action_type == "register") {
            $checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = '$username'");
            $foundUser = $checkStmt->fetch(PDO::FETCH_ASSOC);
            if ($foundUser) {
                $msg = "اسم الطالب مستخدم مسبقاً اختر اسماً آخر";
            } else {
                $insertUserSql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
                if ($pdo->exec($insertUserSql) !== false) {
                    $_SESSION["username"] = $username;
                    $_SESSION["password"] = $password;
                    header("Location: course_page.php");
                    exit;
                } else {
                    $msg = "حدث خطأ أثناء إنشاء الحساب";
                }
            }
        }

        if ($action_type == "login") {
            $loginStmt = $pdo->query("SELECT user_id, username, password FROM users WHERE username = '$username' AND password = '$password'");
            $userRow = $loginStmt->fetch(PDO::FETCH_ASSOC);

            if ($userRow) {
                $_SESSION["username"] = $username;
                $_SESSION["password"] = $password;
                header("Location: course_page.php");
                exit;
            } else {
                $msg = "اسم الطالب أو كلمة السر غير صحيحة";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول وإنشاء حساب</title>
    <style>
        body {
            background-color: #f5f7fa;
            margin: 50px;
        }
        .box {
            width: 420px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #ccc;
            text-align: center;
        }
        .box input {
            width: 85%;
            padding: 9px;
            margin: 8px 0;
        }
        .btns {
            margin-top: 12px;
        }
        .btns button {
            padding: 9px 16px;
            margin: 0 5px;
            cursor: pointer;
            border: none;
            color: #fff;
        }
        .btn-login {
            background-color: #2c3e50;
        }
        .btn-reg {
            background-color: #137333;
        }
        .msg {
            margin-top: 12px;
            color: #c5221f;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>لوحة الدخول والحساب</h2>

        <form method="POST" action="auth_page.php">
            <input type="text" name="username" placeholder="اسم الطالب" required>
            <input type="password" name="password" placeholder="كلمة السر" required>

            <div class="btns">
                <button type="submit" name="action_type" value="login" class="btn-login">تسجيل دخول</button>
                <button type="submit" name="action_type" value="register" class="btn-reg">إنشاء حساب</button>
            </div>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>
    </div>

</body>
</html>