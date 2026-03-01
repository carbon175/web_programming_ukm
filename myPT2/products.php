<?php
  include_once 'products_crud.php';
?>
 
<!DOCTYPE html>
<html>
<head>
  <title>My Pharmacy Ordering System : Products</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="products.php" method="post">
      Product ID
      <input name="pid" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_num']; ?>"> <br>
      Name
      <input name="name" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_name']; ?>"> <br>
      Price (RM)
      <input name="price" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_price']; ?>"> <br>
      Type
      <input name="type" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_type']; ?>"> <br>
      Method of administration
      <select name="method">
        <option value="ORAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="ORAL") echo "selected"; ?>>
        ORAL</option>
        <option value="INTRAMUSCULAR" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRAMUSCULAR") echo "selected"; ?>>INTRAMUSCULAR</option>
        <option value="SUBCUTANEOUS" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="SUBCUTANEOUS") echo "selected"; ?>>SUBCUTANEOUS</option>
        <option value="INTRAVENOUS" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRAVENOUS") echo "selected"; ?>>INTRAVENOUS</option>
        <option value="INTRANASAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRANASAL") echo "selected"; ?>>INTRANASAL</option>
        <option value="TRANSDERMAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="TRANSDERMAL") echo "selected"; ?>>TRANSDERMAL</option>
        <option value="TOPICAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="TOPICAL") echo "selected"; ?>>
        TOPICAL</option>
      </select> <br>
      Description
      <input name="description" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_description']; ?>"> <br>
      Manufacturing Date
      <input name="mdate" type="Date" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_manufacturing_date']; ?>"> <br>
      <?php if (isset($_GET['edit'])) { ?>
      <input type="hidden" name="oldpid" value="<?php echo $editrow['fld_product_num']; ?>">
      <button type="submit" name="update">Update</button>
      <?php } else { ?>
      <button type="submit" name="create">Create</button>
      <?php } ?>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Product ID</td>
        <td>Name</td>
        <td>Price (RM)</td>
        <td>Type</td>
        <td>Method</td>
        <td>Description</td>
        <td>Manufacturing Date</td>
      </tr>
      <?php
      // Read
      try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543");
        $stmt->execute();
        $result = $stmt->fetchAll();
      }
      catch(PDOException $e){
            echo "Error: " . $e->getMessage();
      }
      foreach($result as $readrow) {
      ?>   
      <tr>
        <td><?php echo $readrow['fld_product_num']; ?></td>
        <td><?php echo $readrow['fld_product_name']; ?></td>
        <td><?php echo $readrow['fld_product_price']; ?></td>
        <td><?php echo $readrow['fld_product_type']; ?></td>
        <td><?php echo $readrow['fld_product_method']; ?></td>
        <td><?php echo $readrow['fld_product_description']; ?></td>
        <td><?php echo date('d/m/Y', strtotime($readrow['fld_product_manufacturing_date'])); ?></td>
        <td>
          <a href="products_details.php?pid=<?php echo $readrow['fld_product_num']; ?>">Details</a>
          <a href="products.php?edit=<?php echo $readrow['fld_product_num']; ?>">Edit</a>
          <a href="products.php?delete=<?php echo $readrow['fld_product_num']; ?>" onclick="return confirm('Are you sure to delete?');">Delete</a>
        </td>
      </tr>
      <?php
      }
      $conn = null;
      ?>
 
    </table>
  </center>
</body>
</html>