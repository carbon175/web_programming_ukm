<?php
 
include_once 'database.php';
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
//Create
if (isset($_POST['create'])) {
    // 检查密码是否匹配
    
        try {
            // 准备 SQL 语句
            $stmt = $conn->prepare("INSERT INTO tbl_staffs_a193543 (fld_staff_num, fld_staff_name, FLD_STAFF_ROLE, fld_staff_position, fld_staff_salary, FLD_STAFF_EMAIL, FLD_STAFF_PASSWORD) 
                                    VALUES (:sid, :name, :role, :position, :salary, :email, :password)");

            // 绑定参数
            $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':position', $position, PDO::PARAM_STR);
            $stmt->bindParam(':salary', $salary, PDO::PARAM_INT);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);

            // 获取表单数据
            $sid = $_POST['sid'];
            $name = $_POST['name'];
            $role = $_POST['role'];
            $position = $_POST['position'];
            $salary = $_POST['salary'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // 加密密码

           $stmt->execute();
    header("LOCATION: staffs.php");

    }catch (PDOException $e) {
        // 检查是否是主键冲突错误
        if (strpos($e->getMessage(), "Duplicate entry") !== false) {
            echo "<script>
                    if (confirm('Error: This Staff ID already exists.')) {
                        window.location.href = 'staffs.php';
                    } else {
                        window.location.href = 'staffs.php';
                    }
                 </script>";
            exit(); // 确保在 JavaScript 执行后立即退出
        } else {
            echo "Error: " . $e->getMessage();
        }
        // 其他错误处理逻辑
    }

}

//Update
if (isset($_POST['update'])) {
    try {
        $stmt = $conn->prepare("UPDATE tbl_staffs_a193543 SET
            fld_staff_name = :name,
            fld_staff_position = :position,
            fld_staff_salary = :salary,
            fld_staff_role = :role
            WHERE fld_staff_num = :oldsid");

        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':position', $position, PDO::PARAM_STR);
        $stmt->bindParam(':salary', $salary, PDO::PARAM_INT);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->bindParam(':oldsid', $oldsid, PDO::PARAM_STR);

        $name = $_POST['name'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
        $role = $_POST['role'];
        $oldsid = $_POST['oldsid'];

        $stmt->execute();

        header("Location: staffs.php");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

 
//Delete
if (isset($_GET['delete'])) {
 
  try {
 
    $stmt = $conn->prepare("DELETE FROM tbl_staffs_a193543 where fld_staff_num = :sid");
   
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
       
    $sid = $_GET['delete'];
     
    $stmt->execute();
 
    header("Location: staffs.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Edit
if (isset($_GET['edit'])) {
   
  try {
 
    $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a193543 where fld_staff_num = :sid");
   
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
       
    $sid = $_GET['edit'];
     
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