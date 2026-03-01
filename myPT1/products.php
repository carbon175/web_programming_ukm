<?php

$products = array(
    array('pid' => "P001", 'name' => "AMPICILLIN", 'price' => "21.5", 'type' => "ANTIBIOTIC", 'method' => "ORAL", 'description'=> "Antibaterial agent",'date' => "01/01/2024"),
    array('pid' => "P002", 'name' => "FOLIC ACID", 'price' => "25", 'type' => "VITAMIN", 'method' => "ORAL",'description'=>"DNA synthesis", 'date' => "14/01/2024"),
    array('pid' => "P003", 'name' => "FLUTAMIDE", 'price' => "10", 'type' => "ANTIANDROGEN", 'method' => "ORAL",'description'=>"Prostate cancer", 'date' => "19/01/2024"),
    array('pid' => "P004", 'name' => "GLUCAGON", 'price' => "5.6", 'type' => "HORMONE", 'method' => "INTRAMUSCULAR",'description'=>"Blood sugar increase", 'date' => "23/01/2024"),
    array('pid' => "P005", 'name' => "GLYCERIN", 'price' => "30", 'type' => "LAXATIVE", 'method' => "ORAL", 'description'=>"Moisturizer, laxative",'date' => "08/02/2024"),
    array('pid' => "P006", 'name' => "GINGER", 'price' => "30", 'type' => "HERB", 'method' => "ORAL", 'description'=>"Anti-inflammatory",'date' => "01/01/2024"),
    array('pid' => "P007", 'name' => "GINSENG", 'price' => "20", 'type' => "HERB", 'method' => "ORAL", 'description'=>"Energy, immune support",'date' => "29/01/2024"),
    array('pid' => "P008", 'name' => "HEPARIN", 'price' => "10", 'type' => "ANTICOAGULANT", 'method' => "SUBCUTANEOUS",'description'=>"Blood Thinner", 'date' => "19/01/2024"),
    array('pid' => "P009", 'name' => "IBUPROFEN", 'price' => "40", 'type' => "NSAID", 'method' => "ORAL", 'description'=>"Pain Reliever",'date' => "12/01/2024"),
    array('pid' => "P010", 'name' => "INDOCIN", 'price' => "25", 'type' => "NSAID", 'method' => "ORAL", 'description'=>"Anti-inflammatory",'date' => "19/01/2024"),
);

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
      <input name="pid" type="text"> <br>
      Name
      <input name="name" type="text"> <br>
      Price
      <input name="price" type="text"> <br>
      Type
      <input name="type" type="text"> <br> 
      Method
      <select name="method">
        <option value="Oral">Oral</option>
        <option value="Intramuscular">Intramuscular</option>
        <option value="Subcutaneous">Subcutaneous</option>
        <option value="Topical">Topical</option>
        <option value="Intravenous">Intravenous</option>
        <option value="Transdermal">Transdermal</option>
      </select> <br>
      Description
      <input name="type" type="text"> <br> 
      Manufacturing Date
      <input type="Date" name="date" placeholder="mm/dd/yyyy"> <br>
      
      <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Product ID</td>
        <td>Name</td>
        <td>Price</td>
        <td>Type</td>
      <td>Method</td>
      <td>Description</td>
        <td>Manufacturing Date</td>
      </tr>
     </tr>
      <?php foreach ($products as $product): ?>
        <tr>
          <td><?php echo $product['pid']; ?></td>
          <td><?php echo $product['name']; ?></td>
          <td><?php echo $product['price']; ?></td>
          <td><?php echo $product['type']; ?></td>
          <td><?php echo $product['method']; ?></td>
           <td><?php echo $product['description']; ?></td>
          <td><?php echo $product['date']; ?></td>
          <td>
            <a href="products_details.php?pid=<?php echo $product['pid']; ?>">Details</a>
            <a href="products.php">Edit</a>
            <a href="delete_product.php?pid=<?php echo $product['pid']; ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </center>
</body>
</html>

