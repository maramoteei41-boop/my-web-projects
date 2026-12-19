
<?php

include "db.php";

$username = "admin";
$password = password_hash("Admin@12345", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT INTO users (username, password, role)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin Account Created Successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}

?>

