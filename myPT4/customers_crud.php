<?php
 
include_once 'database.php';
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
//Create
if (isset($_POST['create'])) {
 
  try {
 
    $stmt = $conn->prepare("INSERT INTO tbl_customers_a193543(fld_customer_num, fld_customer_name,
      fld_customer_phone_no, fld_customer_address, fld_customer_email, fld_customer_age) VALUES(:cid, :name, :phone,
      :address, :email, :age)");
   
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
       
    $cid = $_POST['cid'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $email = $_POST['email'];
     $age = $_POST['age'];
    $stmt->execute();
    header("LOCATION: customers.php");
    }
 
  catch (PDOException $e) {
        // 检查是否是主键冲突错误
        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            echo "<script>alert('Error: This Customer ID already exists.');</script>";
        } else {
            echo "Error: " . $e->getMessage();
        }
        
    }
}
 
//Update
if (isset($_POST['update'])) {
   
  try {
 
    $stmt = $conn->prepare("UPDATE tbl_customers_a193543 SET fld_customer_num = :cid,
      fld_customer_name = :name, fld_customer_phone_no = :phone, fld_customer_address = :address, fld_customer_email=:email, fld_customer_age =:age WHERE fld_customer_num = :oldcid");
   
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':oldcid', $oldcid, PDO::PARAM_STR);

    $cid = $_POST['cid'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $oldcid = $_POST['oldcid'];

    $stmt->execute();
 
    header("Location: customers.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Delete
if (isset($_GET['delete'])) {
 
  try {
 
    $stmt = $conn->prepare("DELETE FROM tbl_customers_a193543 WHERE fld_customer_num = :cid");
   
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
       
    $cid = $_GET['delete'];
     
    $stmt->execute();
 
    header("Location: customers.php");
    }
 
  catch (PDOException $e) {
        // 检查是否是主键冲突错误
        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            echo "<script>alert('Error: This Staff ID already exists.');</script>";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
 
//Edit
if (isset($_GET['edit'])) {
   
  try {
 
    $stmt = $conn->prepare("SELECT * FROM tbl_customers_a193543 WHERE fld_customer_num = :cid");
   
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
       
    $cid = $_GET['edit'];
     
    $stmt->execute();
 
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
    }
 
  catch (PDOException $e) {
        // 检查是否是主键冲突错误
        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            echo "<script>alert('Error: This Staff ID already exists.');</script>";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
 
  $conn = null;
 
?>