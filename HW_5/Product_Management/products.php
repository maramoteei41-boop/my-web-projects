
<?php
session_start();
include "db.php";

// التحقق من صلاحية المدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

// حذف المنتج
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // الحصول على اسم الصورة
    $sql = "SELECT image FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if ($product) {

        // حذف المنتج من قاعدة البيانات
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            // حذف الصورة من المجلد
            $imagePath = "images/" . basename($product['image']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    header("Location: products.php");
    exit;
}

// جلب جميع المنتجات
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>عرض المنتجات</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 20px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product {
            background-color: white;
            width: 250px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 5px #ccc;
            text-align: center;
        }

        .product img {
            width: 180px;
            height: 160px;
            object-fit: cover;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }

        .edit {
            background-color: #2196F3;
            color: white;
        }

        .delete {
            background-color: #e53935;
            color: white;
        }
    </style>

</head>

<body>

    <h2>قائمة المنتجات</h2>

    <a href="dashboard.php">العودة إلى لوحة التحكم</a>

    <br><br>

    <a href="add_product.php">
        <button>إضافة منتج جديد</button>
    </a>

    <hr>

    <div class="container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="product">

                    <img src="images/<?php echo htmlspecialchars(basename($row['image'])); ?>"
                         alt="صورة المنتج">

                    <h3>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </h3>

                    <p>السعر: <?php echo htmlspecialchars($row['price']); ?></p>

                    <p>كوبون الخصم: <?php echo htmlspecialchars($row['coupon']); ?></p>

                    <p>المبلغ المتبقي: <?php echo htmlspecialchars($row['remaining']); ?></p>

                    <a href="edit_product.php?id=<?php echo $row['id']; ?>">
                        <button class="edit">تعديل</button>
                    </a>

                    <a href="products.php?delete=<?php echo $row['id']; ?>"
                       onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                        <button class="delete">حذف</button>
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>لا توجد منتجات حاليًا.</p>

        <?php } ?>

    </div>

</body>
</html>
