
<?php
session_start();
include "db.php";

// التأكد من أن المستخدم مدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['save'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $coupon = $_POST['coupon'];
    $remaining = $_POST['remaining'];

    // التأكد من رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $imagePath = "images/" . $imageName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $imageType = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($imageType, $allowedTypes)) {
            $message = "نوع الصورة غير مسموح به";
        } elseif (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $message = "فشل رفع الصورة";
        } else {

            $sql = "INSERT INTO products (name, price, coupon, remaining, image)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sddds",
                $name,
                $price,
                $coupon,
                $remaining,
                $imageName
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: products.php");
                exit;
            } else {
                unlink($imagePath);
                $message = "حدث خطأ أثناء حفظ المنتج";
            }
        }

    } else {
        $message = "يرجى اختيار صورة للمنتج";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج</title>
</head>

<body>

    <h2>إضافة منتج جديد</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>اسم المنتج:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>سعر المنتج:</label>
        <input type="number" name="price" step="0.01" min="0" required>
        <br><br>

        <label>كوبون الخصم:</label>
        <input type="number" name="coupon" step="0.01" min="0" required>
        <br><br>

        <label>المبلغ المتبقي:</label>
        <input type="number" name="remaining" step="0.01" min="0" required>
        <br><br>

        <label>صورة المنتج:</label>
        <input type="file" name="image" accept="image/*" required>
        <br><br>

        <button type="submit" name="save">حفظ المنتج</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <br>

    <a href="dashboard.php">العودة إلى لوحة التحكم</a>

</body>
</html>
