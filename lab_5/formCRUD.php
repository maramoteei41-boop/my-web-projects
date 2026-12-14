<?php
include "db.php";

$edit_id = "";
$teacher_name = "";
$specialty = "";
$grad_year = "";
$email = "";
$is_edit = false;

// هنا للحذف 
if (isset($_GET["delete_id"])) {
    $del_id = $_GET["delete_id"];
    $delSql = "DELETE FROM teachers WHERE teacher_id = $del_id";
    $pdo->exec($delSql);
    header("Location: formCRUD.php");
    exit;
}

//  عند التعديل 
if (isset($_GET["edit_id"]))
     {
    $eid = $_GET["edit_id"];
    $stmtEdit = $pdo->query("SELECT * FROM teachers WHERE teacher_id = $eid");
    $rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if ($rowEdit) {
        $is_edit = true;
        $edit_id = $rowEdit["teacher_id"];
        $teacher_name = $rowEdit["teacher_name"];
        $specialty = $rowEdit["specialty"];
        $grad_year = $rowEdit["grad_year"];
        $email = $rowEdit["email"];
    }
}

// التحديث عندما نرسل الفورم
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name_val = $_POST["teacher_name"];
    $spec_val = $_POST["specialty"];
    $year_val = $_POST["grad_year"];
    $email_val = $_POST["email"];

    if ($name_val != "" && $spec_val != "" && $year_val != "" && $email_val != "") {
        if (isset($_POST["edit_id"]) && $_POST["edit_id"] != "") {
            $id_val = $_POST["edit_id"];
            $updateSql = "UPDATE teachers
                          SET teacher_name = '$name_val',
                              specialty = '$spec_val',
                              grad_year = $year_val,
                              email = '$email_val'
                          WHERE teacher_id = $id_val";
            $pdo->exec($updateSql);
        } else {
            // الحفض وليس التعديل 
            $insertSql = "INSERT INTO teachers (teacher_name, specialty, grad_year, email)
                          VALUES ('$name_val', '$spec_val', $year_val, '$email_val')";
            $pdo->exec($insertSql);
        }

        header("Location: formCRUD.php");
        exit;
    }
}

//البحث بالاسم أو نعرض الكل
$search_name = "";
if (isset($_GET["search_name"]) && $_GET["search_name"] != "") {
    $search_name = $_GET["search_name"];
    $sql = "SELECT * FROM teachers WHERE teacher_name LIKE '%$search_name%' ORDER BY teacher_id ASC";
} else {
    $sql = "SELECT * FROM teachers ORDER BY teacher_id ASC";
}
    
$stmt = $pdo->query($sql);
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($teachers);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة بيانات المعلمين</title>
    <style>
        body {
            background-color: #f5f7fa;
            margin: 30px;
        }
        .box {
            width: 80%;
            margin: 0 auto 20px auto;
            background: #fff;
            padding: 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        .box input {
            padding: 8px;
            margin: 5px;
        }
        .box button {
            padding: 8px 16px;
            background-color: #2c3e50;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        .btn-edit {
            color: #1967d2;
            font-weight: bold;
            text-decoration: none;
            margin: 0 5px;
        }
        .btn-del {
            color: #c5221f;
            font-weight: bold;
            text-decoration: none;
            margin: 0 5px;
        }
    </style>
</head>
<body>

    <!-- نموذج الإضافة والتحديث -->
    <div class="box">
        <h3><?php if ($is_edit == true) { echo "تعديل بيانات معلم"; } else { echo "إضافة معلم جديد"; } ?></h3>

        <form method="POST" action="formCRUD.php">
            <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">

            <input type="text" name="teacher_name" placeholder="اسم المعلم" value="<?php echo $teacher_name; ?>" required>
            <input type="text" name="specialty" placeholder="التخصص" value="<?php echo $specialty; ?>" required>
            <input type="number" name="grad_year" placeholder="سنة التخرج" value="<?php echo $grad_year; ?>" required>
            <input type="email" name="email" placeholder="الإيميل" value="<?php echo $email; ?>" required>

            <button type="submit">
                <?php if ($is_edit == true) { echo "تحديث"; } else { echo "حفظ"; } ?>
            </button>

            <?php if ($is_edit == true) { ?>
                <a href="formCRUD.php">إلغاء</a>
            <?php } ?>
        </form>
    </div>

    <!-- نموذج البحث بالاسم -->
    <div class="box">
        <form method="GET" action="formCRUD.php">
            <input type="text" name="search_name" placeholder="ابحث باسم المعلم" value="<?php echo $search_name; ?>">
            <button type="submit">بحث</button>
            <?php if ($search_name != "") { ?>
                <a href="formCRUD.php">عرض الكل</a>
            <?php } ?>
        </form>
    </div>

    <!--  عرض المعلمين -->
    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الاسم</th>
                <th>التخصص</th>
                <th>سنة التخرج</th>
                <th>الإيميل</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) 
            { for ($i = 0; $i < $count; $i++) 
                { ?>
                <?php
                $t_id = $teachers[$i]["teacher_id"];
                $t_name = $teachers[$i]["teacher_name"];
                $t_spec = $teachers[$i]["specialty"];
                $t_year = $teachers[$i]["grad_year"];
                $t_email = $teachers[$i]["email"];
                ?>
                <tr>
                    <td><?php echo $t_id; ?></td>
                    <td><?php echo $t_name; ?></td>
                    <td><?php echo $t_spec; ?></td>
                    <td><?php echo $t_year; ?></td>
                    <td><?php echo $t_email; ?></td>
                    <td>
                        <a class="btn-edit" href="formCRUD.php?edit_id=<?php echo $t_id; ?>">تعديل</a>
                        <a class="btn-del" href="formCRUD.php?delete_id=<?php echo $t_id; ?>">حذف</a>
                    </td>
                </tr>
            <?php } }
             else { ?>
                <tr>
                    <td colspan="6">لا توجد بيانات معلمين حالياً</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>