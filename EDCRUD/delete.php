<?php
include "db_connect.php";
$id = $_GET["id"];
$sql = "UPDATE `menus` SET `dateDeleted` = NOW() WHERE ID = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: index.php?msg=DELETED");
}
else {
  echo "Failed: " . mysqli_error($conn);
}