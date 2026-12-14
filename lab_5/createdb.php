<?php
include "db.php";
//   جدول المقرر
$sqlCourseTable = "CREATE TABLE IF NOT EXISTS programming_course (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    lang_name VARCHAR(100) NOT NULL,
    teach_level VARCHAR(50) NOT NULL,
    importance VARCHAR(100) NOT NULL,
    download_link VARCHAR(255) NOT NULL
)";
$pdo->exec($sqlCourseTable);
echo "<p>تم إنشاء جدول programming_course بنجاح.</p>";
//  جدول المستخدمين
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
)";
// المعلمين
$sqlTeachersTable = "CREATE TABLE IF NOT EXISTS teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    grad_year INT NOT NULL,
    email VARCHAR(150) NOT NULL,
    photo_path VARCHAR(255) DEFAULT NULL
)";
$pdo->exec($sqlTeachersTable);
echo "<p>تم إنشاء جدول teachers بنجاح.</p>";

$pdo->exec($sqlUsersTable);
echo "<p>تم إنشاء جدول users بنجاح.</p>";

// نضيف حساب المدير
$checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = 'aymen'");
$existingAymen = $checkStmt->fetch(PDO::FETCH_ASSOC);

if (!$existingAymen) {
    $pdo->exec("INSERT INTO users (username, password) VALUES ('aymen', 'aymen11')");
    echo "<p>تم إضافة حساب المدير</p>";
}

echo '<br><a href="auth_page.php">الانتقال إلى صفحة تسجيل الدخول وإنشاء الحساب</a>';