<?php
// products_export.php

include_once 'products_crud.php';

try {
    // Fetch data from the database
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543");
    $stmt->execute();
    $result = $stmt->fetchAll();

    // Set the response headers to force download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=products.csv');

    // Create a file pointer connected to the output stream
    $output = fopen('php://output', 'w');

    // Write the header row
    fputcsv($output, array('Product ID', 'Name', 'Price', 'Type', 'Method', 'Manufacturing Date', 'Description'));

    // Write the data rows
    foreach ($result as $row) {
        fputcsv($output, array($row['fld_product_num'], $row['fld_product_name'], $row['fld_product_price'], $row['fld_product_type'], $row['fld_product_method'], $row['fld_product_manufacturing_date'], $row['fld_product_description']));
    }

    // Close the file pointer
    fclose($output);
} catch (PDOException $e) {
    // Handle any PDO exceptions
    echo "Error: " . $e->getMessage();
} catch (Exception $e) {
    // Handle any other exceptions
    echo "Error: " . $e->getMessage();
}
?>
