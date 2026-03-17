<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant";

$conn = mysqli_connect($servername, $username, $password);


if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SHOW DATABASES LIKE '$dbname'");
$db_exists = mysqli_num_rows($result) > 0;

if (!$db_exists) {

  $sql = "CREATE DATABASE `$dbname`";
  if (mysqli_query($conn, $sql)) {
    mysqli_select_db($conn, $dbname);

    // ============================================================
    // TABLE CREATION QUERIES
    // ============================================================

    // Products table
    mysqli_query($conn, "CREATE TABLE products (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      price DECIMAL(10,2) NOT NULL,
      imagePath VARCHAR(255) NOT NULL
    )");

    // Menus table
    mysqli_query($conn, "CREATE TABLE menus (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      dateCreated DATETIME NOT NULL,
      dateDeleted DATETIME,
      dateUpdated DATETIME
    )");

    // Menu-Products junction table
    mysqli_query($conn, "CREATE TABLE menuproducts (
      id INT AUTO_INCREMENT PRIMARY KEY,
      menu_id INT NOT NULL,
      product_id INT NOT NULL,
      FOREIGN KEY (menu_id) REFERENCES menus(id),
      FOREIGN KEY (product_id) REFERENCES products(id)
    )");

    // ============================================================
    // END OF TABLE CREATION QUERIES
    // ============================================================

  } else {
    die("Error creating database: " . mysqli_error($conn));
  }


} else {
  mysqli_select_db($conn, $dbname);

  $required_tables = ['products', 'menus', 'menuproducts'];

  foreach ($required_tables as $table) {
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($table_check) == 0) {

      switch ($table) {
        case 'products':
          mysqli_query($conn, "CREATE TABLE products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            imagePath VARCHAR(255) NOT NULL
          )");
          break;

        case 'menus':
          mysqli_query($conn, "CREATE TABLE menus (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            dateCreated DATETIME NOT NULL,
            dateDeleted DATETIME,
            dateUpdated DATETIME
          )");
          break;

        case 'menuproducts':
          mysqli_query($conn, "CREATE TABLE menuproducts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            menu_id INT NOT NULL,
            product_id INT NOT NULL,
            FOREIGN KEY (menu_id) REFERENCES menus(id),
            FOREIGN KEY (product_id) REFERENCES products(id)
          )");
          break;
      }
    }
  }
}

// echo "Connected successfully";
?>