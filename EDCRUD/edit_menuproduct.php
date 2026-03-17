<?php
include "db_connect.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
    $menuID = $_POST['menuID'];
    $product_ids = isset($_POST['productID']) ? $_POST['productID'] : [];

    if (empty($menuID) || empty($product_ids)) {
        echo "<script>alert('Please select a menu and at least one product.');</script>";
    } else {
        $delete_sql = "DELETE FROM `menuproducts` WHERE menuID = $id";
        mysqli_query($conn, $delete_sql);

        $success = true;
        foreach ($product_ids as $p_id) {
            $insert_sql = "INSERT INTO `menuproducts`(`menuID`, `productID`) VALUES ('$menuID', '$p_id')";
            if (!mysqli_query($conn, $insert_sql)) {
                $success = false;
                echo "Failed: " . mysqli_error($conn);
                break;
            }
        }

        if ($success) {
            header("Location: index.php?msg=UPDATED");
            exit(); 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>PHP CRUD Application</title>
</head>
<body>
  <nav class="navbar navbar-light justify-content-center fs-3 mb-5" style="background-color: #00ff5573;">
    PHP Complete CRUD Application
  </nav>

  <div class="container">
    <div class="text-center mb-4">
      <h3>Edit Menu Product Information</h3>
      <p class="text-muted">click update when finished</p>
    </div>

    <?php
    $selectedMenuId = $id;
    $selectedProductIds = [];
    $prod_sql = "SELECT productID FROM `menuproducts` WHERE menuID = $id";
    $prod_result = mysqli_query($conn, $prod_sql);
    while($row = mysqli_fetch_assoc($prod_result)) {
        $selectedProductIds[] = $row['productID'];
    }
    ?>

    <div class="container d-flex justify-content-center">
      <form action="" method="post" style="width:50vw; min-width:300px;">
        <div class="mb-3">
          <label class="form-label">Menu:</label>
          <select class="form-select" name="menuID" required>
            <?php
            $menus_sql = "SELECT * FROM `menus` WHERE `dateDeleted` IS NULL";
            $menus_result = mysqli_query($conn, $menus_sql);
            while ($menu = mysqli_fetch_assoc($menus_result)) {
                $menuName = isset($menu['Name']) ? $menu['Name'] : $menu['name'];
                $selected = ($menu['ID'] == $selectedMenuId) ? 'selected' : '';
                echo "<option value='".$menu['ID']."' $selected>".$menuName."</option>";
            }
            ?>
          </select>
          <br>
          <label class="form-label">Products:</label>
          <div id="products-container">
            <?php
            $products_sql = "SELECT * FROM `products`";
            $products_result = mysqli_query($conn, $products_sql);
            $all_products = [];
            while ($product = mysqli_fetch_assoc($products_result)) {
                $all_products[] = $product;
            }

            if (empty($selectedProductIds)) {
                $selectedProductIds = ['']; 
            }

            foreach($selectedProductIds as $sel_id) {
                echo '<div class="product-entry d-flex mb-2">';
                echo '<select class="form-select" name="productID[]" required>';
                echo '<option value="" disabled ' . (empty($sel_id) ? 'selected' : '') . '>Select a product</option>';
                foreach ($all_products as $product) {
                    $productName = isset($product['name']) ? $product['name'] : $product['Name'];
                    $selected = ($product['ID'] == $sel_id) ? 'selected' : '';
                    echo "<option value='".$product['ID']."' ".$selected.">".$productName."</option>";
                }
                echo '</select>';
                $disabledBtn = (count($selectedProductIds) <= 1) ? 'disabled' : '';
                echo '<button type="button" class="btn btn-danger ms-2 remove-product-btn" '.$disabledBtn.'><i class="fa-solid fa-trash"></i></button>';
                echo '</div>';
            }
            ?>
          </div>
          <div class="text-end mb-3">
              <button type="button" class="btn btn-dark btn-sm" id="add-product-btn"><i class="fa-solid fa-plus"></i> Add Product</button>
          </div>
        </div>

        <div>
          <button type="submit" class="btn btn-success" name="submit">Update</button>
          <a href="index.php" class="btn btn-danger">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.addEventListener("DOMContentLoaded", function() {
      const container = document.getElementById('products-container');
      const addBtn = document.getElementById('add-product-btn');

      addBtn.addEventListener('click', function() {
          const firstEntry = container.querySelector('.product-entry');
          const newEntry = firstEntry.cloneNode(true);
          newEntry.querySelector('select').value = '';
          newEntry.querySelector('.remove-product-btn').disabled = false;
          container.appendChild(newEntry);
          updateRemoveButtons();
          updateProductOptions();
      });

      container.addEventListener('click', function(e) {
          if (e.target.closest('.remove-product-btn')) {
              const entry = e.target.closest('.product-entry');
              if (container.children.length > 1) {
                  entry.remove();
                  updateRemoveButtons();
                  updateProductOptions();
              }
          }
      });

      function updateRemoveButtons() {
          const entries = container.querySelectorAll('.product-entry');
          entries.forEach((entry) => {
              const btn = entry.querySelector('.remove-product-btn');
              btn.disabled = entries.length === 1;
          });
      }

      function updateProductOptions() {
          const selects = Array.from(container.querySelectorAll('select[name="productID[]"]'));
          const selectedValues = selects.map(select => select.value).filter(val => val !== '');
          
          selects.forEach(select => {
              const options = Array.from(select.options);
              options.forEach(option => {
                  if (option.value === '') return;
                  if (selectedValues.includes(option.value) && select.value !== option.value) {
                      option.style.display = 'none';
                      option.disabled = true;
                  } else {
                      option.style.display = '';
                      option.disabled = false;
                  }
              });
          });
      }

      container.addEventListener('change', function(e) {
          if (e.target.tagName === 'SELECT') {
              updateProductOptions();
          }
      });

      updateProductOptions();
  });
  </script>
</body>
</html>