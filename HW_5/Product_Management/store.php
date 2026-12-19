
<?php
session_start();
include "db.php";

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// منع المدير من الدخول إلى واجهة المستخدم العادي
if ($_SESSION['role'] != "enduser") {
    header("Location: dashboard.php");
    exit;
}

// جلب المنتجات من قاعدة البيانات
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>منتجات المحل</title>

    <style>

        body {
            font-family: Arial;
            background-color: #f4f4f4;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            background-color: #2196F3;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        img {
            width: 100px;
            height: 90px;
            object-fit: cover;
        }

        .logout {
            background-color: #e53935;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

    </style>

</head>

<body>

    <h2>مرحباً بك في متجرنا</h2>

    <p>
        أهلاً
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </p>

    <h3>المنتجات المتوفرة</h3>

    <table>

        <tr>
            <th>اسم المنتج</th>
            <th>سعر المنتج</th>
            <th>كوبون الخصم</th>
            <th>المبلغ المتبقي</th>
            <th>صورة المنتج</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['price']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['coupon']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['remaining']); ?>
                    </td>

                    <td>
                        <img
                            src="images/<?php echo htmlspecialchars(basename($row['image'])); ?>"
                            alt="صورة المنتج">
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="5">لا توجد منتجات متوفرة حاليًا</td>
            </tr>

        <?php } ?>

    </table>

    <br><br>

    <a href="logout.php" class="logout">تسجيل الخروج</a>

</body>

</html>
