
<?php
session_start();
include "db.php";

// التحقق من أن المستخدم مدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

$message = "";

// إضافة مستخدم جديد
if (isset($_POST['save'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // التحقق من نوع الحساب
    if (!in_array($role, ['admin', 'enduser'])) {

        $message = "نوع الحساب غير صحيح";

    } elseif (strlen($password) < 6) {

        $message = "كلمة المرور يجب أن تتكون من 6 أحرف على الأقل";

    } else {

        // تشفير كلمة المرور
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // حفظ المستخدم في قاعدة البيانات
        $sql = "INSERT INTO users (username, password, role)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $username,
            $hashedPassword,
            $role
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "تم إنشاء الحساب بنجاح";

        } else {

            if (mysqli_errno($conn) == 1062) {
                $message = "اسم المستخدم موجود مسبقًا";
            } else {
                $message = "حدث خطأ أثناء إنشاء الحساب";
            }
        }
    }
}

// عرض المستخدمين
$sql = "SELECT id, username, role FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
</head>

<body>

    <h2>إدارة المستخدمين</h2>

    <h3>إنشاء حساب جديد</h3>

    <form method="POST">

        <label>اسم المستخدم:</label>

        <input type="text" name="username" required>

        <br><br>

        <label>كلمة المرور:</label>

        <input type="password" name="password" required>

        <br><br>

        <label>نوع الحساب:</label>

        <select name="role" required>

            <option value="admin">admin</option>

            <option value="enduser">enduser</option>

        </select>

        <br><br>

        <button type="submit" name="save">حفظ</button>

    </form>

    <p style="color:green;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <hr>

    <h3>المستخدمون المسجلون</h3>

    <table border="1" cellpadding="10">

        <tr>
            <th>رقم المستخدم</th>
            <th>اسم المستخدم</th>
            <th>نوع الحساب</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($row['username']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['role']); ?>
                </td>

            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="dashboard.php">العودة إلى لوحة التحكم</a>

</body>
</html>
