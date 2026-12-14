<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

$current_user = $_SESSION["username"];
$is_aymen = false;

if ($current_user == "aymen" && isset($_SESSION["password"]) && $_SESSION["password"] == "aymen11") {
    $is_aymen = true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $is_aymen == true) {
    $lang_name = $_POST["lang_name"];
    $teach_level = $_POST["teach_level"];
    $importance = $_POST["importance"];
    $download_link = $_POST["download_link"];

    if ($lang_name != "" && $teach_level != "" && $importance != "" && $download_link != "") {
        $insertSql = "INSERT INTO programming_course (lang_name, teach_level, importance, download_link)
                      VALUES ('$lang_name', '$teach_level', '$importance', '$download_link')";
        if ($pdo->exec($insertSql) !== false) {
            header("Location: course_page.php");
            exit;
        }
    }
}

$sql = "SELECT course_id, lang_name, teach_level, importance, download_link FROM programming_course ORDER BY course_id ASC";
$stmt = $pdo->query($sql);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($courses);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مقرر البرمجة</title>
    <style>
        body {
            background-color: #f5f7fa;
            margin: 30px;
        }
        .top-bar {
            width: 80%;
            margin: 0 auto 20px auto;
            text-align: left;
        }
        .form-box {
            width: 80%;
            margin: 0 auto 25px auto;
            background: #fff;
            padding: 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        .form-box input {
            padding: 8px;
            margin: 5px;
        }
        .form-box button {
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
    </style>
</head>
<body>

    <div class="top-bar">
        مرحباً: <strong><?php echo $current_user; ?></strong> |
        <a href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>

    <?php if ($is_aymen == true) { ?>
        <div class="form-box">
            <h3>إضافة مقرر برمجة جديد</h3>
            <form method="POST" action="course_page.php">
                <input type="text" name="lang_name" placeholder="اسم اللغة" required>
                <input type="text" name="teach_level" placeholder="مستوى التدريس" required>
                <input type="text" name="importance" placeholder="أهميتها" required>
                <input type="text" name="download_link" placeholder="رابط التحميل" required>
                <button type="submit">إرسال</button>
            </form>
        </div>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم اللغة</th>
                <th>مستوى التدريس</th>
                <th>أهميتها</th>
                <th>رابط التحميل</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) {
                 for ($i = 0; $i < $count; $i++) { ?>
                <?php
                $id = $courses[$i]["course_id"];
                $lang = $courses[$i]["lang_name"];
                $level = $courses[$i]["teach_level"];
                $imp = $courses[$i]["importance"];
                $link = $courses[$i]["download_link"];
                ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $lang; ?></td>
                    <td><?php echo $level; ?></td>
                    <td><?php echo $imp; ?></td>
                    <td><a href="<?php echo $link; ?>" target="_blank">تحميل</a></td>
                </tr>
            <?php } } else { ?>
                <tr>
                    <td colspan="5">لا توجد بيانات في جدول المقرر حالياً</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>