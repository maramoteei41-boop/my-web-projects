
<?php
session_start();

// التحقق من تسجيل الدخول وصلاحية المدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
</head>

<body>

    <h1>مرحباً بك في لوحة التحكم</h1>

    <h3>
        أهلاً <?php echo htmlspecialchars($_SESSION['username']); ?>
    </h3>

    <hr>

    <h2>إدارة المحل</h2>

    <a href="add_product.php">
        <button>انقر لإضافة منتج</button>
    </a>

    <br><br>

    <a href="users.php">
        <button>انقر لإدارة المستخدمين</button>
    </a>

    <br><br>

    <a href="products.php">
        <button>انقر لعرض المنتجات</button>
    </a>

    <br><br>

    <a href="logout.php">
        <button>تسجيل خروج</button>
    </a>

</body>
</html>
