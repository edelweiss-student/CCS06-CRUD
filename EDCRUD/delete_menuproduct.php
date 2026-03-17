<?php
include "db_connect.php";
$id = $_GET["id"];
$sql = "DELETE FROM `menuproducts` WHERE menuID = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: index.php?msg=DELETED");
    exit();
} else {
    echo "Failed: " . mysqli_error($conn);
}
?>