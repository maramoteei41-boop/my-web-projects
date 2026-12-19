
<?php
session_start();
include "db.php";

// التحقق من صلاحية المدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

// الحصول على رقم المنتج
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات المنتج
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("المنتج غير موجود");
}

$message = "";

// تنفيذ التحديث
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $coupon = $_POST['coupon'];
    $remaining = $_POST['remaining'];

    // الاحتفاظ بالصورة القديمة
    $imageName = $product['image'];

    // إذا اختار المستخدم صورة جديدة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $imageType = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($imageType, $allowedTypes)) {

            $message = "نوع الصورة غير مسموح به";

        } else {

            $newImage = time() . "_" . basename($_FILES['image']['name']);
            $imagePath = "images/" . $newImage;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {

                $oldImagePath = "images/" . basename($product['image']);

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }

                $imageName = $newImage;

            } else {
                $message = "فشل رفع الصورة الجديدة";
            }
        }
    }

    // حفظ التعديلات
    if ($message == "") {

        $sql = "UPDATE products
                SET name = ?, price = ?, coupon = ?,
                    remaining = ?, image = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sdddsi",
            $name,
            $price,
            $coupon,
            $remaining,
            $imageName,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: products.php");
            exit;

        } else {
            $message = "حدث خطأ أثناء تحديث المنتج";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
</head>

<body>

    <h2>تعديل بيانات المنتج</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>اسم المنتج:</label>

        <input type="text" name="name"
               value="<?php echo htmlspecialchars($product['name']); ?>"
               required>

        <br><br>

        <label>سعر المنتج:</label>

        <input type="number" name="price" step="0.01" min="0"
               value="<?php echo htmlspecialchars($product['price']); ?>"
               required>

        <br><br>

        <label>كوبون الخصم:</label>

        <input type="number" name="coupon" step="0.01" min="0"
               value="<?php echo htmlspecialchars($product['coupon']); ?>"
               required>

        <br><br>

        <label>المبلغ المتبقي:</label>

        <input type="number" name="remaining" step="0.01" min="0"
               value="<?php echo htmlspecialchars($product['remaining']); ?>"
               required>

        <br><br>

        <label>الصورة الحالية:</label>

        <br>

        <img src="images/<?php echo htmlspecialchars(basename($product['image'])); ?>"
             width="150" height="120" alt="صورة المنتج">

        <br><br>

        <label>اختيار صورة جديدة (اختياري):</label>

        <input type="file" name="image" accept="image/*">

        <br><br>

        <button type="submit" name="update">تحديث</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <br>

    <a href="products.php">العودة إلى المنتجات</a>

</body>
</html>
