<?php
 
include_once 'database.php';
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
//Create
if (isset($_POST['create'])) {
 
  try {
 
$stmt = $conn->prepare("INSERT INTO tbl_products_a193543(fld_product_num,fld_product_name, fld_product_price, fld_product_type, fld_product_method, fld_product_description,fld_product_manufacturing_date,fld_product_image) VALUES (:pid, :name, :price, :type, :method, :description, :mdate, :image)");

$stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
$stmt->bindParam(':name', $name, PDO::PARAM_STR);
$stmt->bindParam(':price', $price, PDO::PARAM_STR);
$stmt->bindParam(':type', $type, PDO::PARAM_STR);
$stmt->bindParam(':method', $method, PDO::PARAM_STR);
$stmt->bindParam(':description', $description, PDO::PARAM_STR);
$stmt->bindParam(':mdate', $mdate, PDO::PARAM_STR);
$stmt->bindParam(':image', $image, PDO::PARAM_STR);

$pid = isset($_POST['pid']) ? $_POST['pid'] : null;
$name = isset($_POST['name']) ? $_POST['name'] : null;
$price = isset($_POST['price']) ? $_POST['price'] : null;
$type = isset($_POST['type']) ? $_POST['type'] : null;
$method = isset($_POST['method']) ? $_POST['method'] : null;
$description = isset($_POST['description']) ? $_POST['description'] : null;
$mdate = isset($_POST['mdate']) ? $_POST['mdate'] : null;

// Handle file upload
if(isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] == UPLOAD_ERR_OK) {
    // Generate filename using product number
    $image = $pid. basename($_FILES['fileToUpload']['name']);
    move_uploaded_file($_FILES['fileToUpload']['tmp_name'], "pictures/" . $image);
} else {
    // If no file is uploaded or there's an error, set a default image name or handle as appropriate
    $image = 'nophoto.png'; // Change 'default.jpg' to the appropriate default image file name
}

// Now execute the query
$stmt->execute();

    }
 
   catch (PDOException $e) {
        // 检查是否是主键冲突错误
        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            echo "<script>alert('Error: This Product ID already exists.');</script>";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
 
//Update
if (isset($_POST['update'])) {
    try {
        // 获取表单数据
        $pid = $_POST['pid'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $method = $_POST['method'];
        $type = $_POST['type'];
        $mdate = $_POST['mdate'];
        $description = $_POST['description'];

        // 获取原产品的图片信息
        $sql_get_image = "SELECT fld_product_image FROM tbl_products_a193543 WHERE fld_product_num = :pid";
        $stmt_get_image = $conn->prepare($sql_get_image);
        $stmt_get_image->bindParam(':pid', $pid, PDO::PARAM_STR);
        $stmt_get_image->execute();
        $old_image = $stmt_get_image->fetch(PDO::FETCH_ASSOC)['fld_product_image'];

        // 如果有新图片上传，更新产品图片字段
        // 如果有新图片上传，更新产品图片字段
// 如果有新图片上传，更新产品图片字段
if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['size'] > 0) {
    // 删除原来的图片文件
    if ($old_image != 'nophoto.png' && file_exists("pictures/" . $old_image)) {
        unlink("pictures/" . $old_image);
    }

    // 上传新图片
    $target_dir = "pictures/";
    $imageFileType = strtolower(pathinfo($_FILES["fileToUpload"]["name"], PATHINFO_EXTENSION));
    $new_image_name = $pid . '.' . $imageFileType; // 使用旧的产品ID作为文件名前缀

    $target_file = $target_dir . $new_image_name;

    $uploadOk = 1;

    // 检查文件是否为图片
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // 检查文件大小
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // 允许特定文件格式
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // 检查上传标志
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " has been uploaded.";
            // 更新数据库中的产品图片字段
            $image = $new_image_name; // 使用新的文件名
            $sql = "UPDATE tbl_products_a193543 SET fld_product_name = :name, fld_product_price = :price, fld_product_method = :method, fld_product_type = :type, fld_product_manufacturing_date = :mdate, fld_product_description = :description, fld_product_image = :image WHERE fld_product_num = :pid";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':price', $price, PDO::PARAM_STR);
            $stmt->bindParam(':method', $method, PDO::PARAM_STR);
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':mdate', $mdate, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);
            $stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
            $stmt->execute();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

else {
            // 如果没有上传新的图片文件，只更新其他字段，而不更新图片字段
            $sql = "UPDATE tbl_products_a193543 SET fld_product_name = :name, fld_product_price = :price, fld_product_method = :method, fld_product_type = :type, fld_product_manufacturing_date = :mdate, fld_product_description = :description WHERE fld_product_num = :pid";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':price', $price, PDO::PARAM_STR);
            $stmt->bindParam(':method', $method, PDO::PARAM_STR);
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':mdate', $mdate, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
            $stmt->execute();
        }

        // 跳转回产品列表页面
        header("Location: products.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
 
//Delete
if (isset($_GET['delete'])) {
 
  try {
 
      $stmt = $conn->prepare("DELETE FROM tbl_products_a193543 WHERE fld_product_num = :pid");
     
      $stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
       
    $pid = $_GET['delete'];
     
    $stmt->execute();
 
    header("Location: products.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Edit
if (isset($_GET['edit'])) {
 
  try {
 
      $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543 WHERE fld_product_num = :pid");
     
      $stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
       
    $pid = $_GET['edit'];
     
    $stmt->execute();
 
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
  $conn = null;
?>