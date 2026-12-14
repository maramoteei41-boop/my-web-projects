<?php
include "db.php";

if (isset($_POST["add"])) {

    // استقبال بيانات النموذج
    $name = $_POST["name"];
    $age = $_POST["age"];
    $item_order = $_POST["item_order"];

    // استقبال الصورة
    $tmp_name = $_FILES["image"]["tmp_name"];
    $image_name = $_FILES["image"]["name"];

    // إنشاء اسم مميز للصورة لتجنب تكرار الأسماء
    $extension = pathinfo($image_name, PATHINFO_EXTENSION);
    $new_image_name = uniqid() . "." . $extension;

    // تحديد مكان حفظ الصورة
    $destination = "uploads/" . $new_image_name;

    if (move_uploaded_file($tmp_name, $destination)) {

        // حفظ البيانات في قاعدة البيانات
        $sql = "INSERT INTO items (name, age, item_order, image)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "siis",
            $name,
            $age,
            $item_order,
            $destination
        );

        if ($stmt->execute()) {

            // العودة للصفحة بعد نجاح الإضافة
            header("Location: index.php");
            exit;

        } else {
            echo "حدث خطأ أثناء حفظ البيانات";
        }

    } else {
        echo "حدث خطأ أثناء رفع الصورة";
    }
}
?>

<?php

// جلب جميع العناصر من قاعدة البيانات
$sql = "SELECT * FROM items ORDER BY item_order ASC";

$result = $conn->query($sql);

$items = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة العناصر</title>
    <style>

    body {
        font-family: Arial;
        text-align: center;
        background-color: #f5f5f5;
    }

    .items-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }

    .item-card {
        background-color: white;
        width: 200px;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 8px #ccc;
    }

    .item-card img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }

</style>
</head>

<body>

    <h2>إضافة عنصر جديد</h2>

    <form method="POST" action="" enctype="multipart/form-data">

        <label>الاسم:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>العمر:</label>
        <input type="number" name="age" required>

        <br><br>

        <label>الترتيب:</label>
        <input type="number" name="item_order" required>

        <br><br>

        <label>الصورة:</label>
        <input type="file" name="image" accept="image/*" required>

        <br><br>

        <button type="submit" name="add">إضافة</button>

    </form>

    <h2>العناصر المضافة</h2>

<div class="items-container">

    <?php foreach ($items as $item) { ?>

        <div class="item-card">

            <img src="<?php echo $item['image']; ?>" width="150">

            <h3><?php echo $item['name']; ?></h3>

            <p>العمر: <?php echo $item['age']; ?></p>

            <p>الترتيب: <?php echo $item['item_order']; ?></p>

        </div>

    <?php } ?>

</div>

</body>
</html>
