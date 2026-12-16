<?php
header("Content-Type: application/json");

include "../db.php";

$sql = "SELECT id, name, email FROM users";

$result = mysqli_query($conn, $sql);

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode($users);

mysqli_close($conn);
?>