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

if (isset($_GET['pid']) && ($_GET['pid'] != "")) {
    $id = $_GET['pid'];
    $key = array_search($id, array_column($products, 'pid'));
    if ($key !== false) {
        $selectedProduct = $products[$key];
    } else {
        echo "Error: Product not found.";
        die();
    }
} else {
    echo "Error: Product ID is missing.";
    die();
}
$image_path = "pictures/" . $selectedProduct['pid'] . ".jpg";
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Pharmacy Ordering System : Products Details</title>
</head>
<body>
    <center>
        <a href="index.php">Home</a> |
        <a href="products.php">Products</a> |
        <a href="customers.php">Customers</a> |
        <a href="staffs.php">Staffs</a> |
        <a href="orders.php">Orders</a>
        <hr>
        Product ID: <?php echo $selectedProduct['pid']; ?> <br>
        Name: <?php echo $selectedProduct['name']; ?> <br>
        Price: <?php echo $selectedProduct['price']; ?> <br>
        Type: <?php echo $selectedProduct['type']; ?> <br>
        Method of administration: <?php echo $selectedProduct['method']; ?> <br>
        Description: <?php echo $selectedProduct['description']; ?> <br>
        Manufacturing Date: <?php echo $selectedProduct['date']; ?> <br>
       <img src="<?php echo $image_path; ?>" width="50%" height="50%">
    </center>
</body>
</html>
