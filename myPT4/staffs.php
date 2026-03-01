<?php
require_once 'staffs_crud.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 检查是否已经登录
if (!isset($_SESSION['loggedin'])) {
    header("LOCATION: login.php");
    exit();
}

// 获取用户角色
$userRole = $_SESSION['user']['FLD_STAFF_ROLE'];
if($userRole != "Admin"){
header("LOCATION: index.php");
}
if (isset($_GET['edit'])) {
    $edit_sid = $_GET['edit'];
    // 查询数据库检查产品是否存在
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a193543 WHERE fld_staff_num = :sid");
        $stmt->bindParam(':sid', $edit_sid, PDO::PARAM_STR);
        $stmt->execute();
        $editrow = $stmt->fetch(PDO::FETCH_ASSOC);

        // 如果产品不存在，则重定向到products.php
        if (!$editrow) {
            header("LOCATION: staffs.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title>My Pharmacy Ordering System : Staffs</title>
  <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
 
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
     <link href='https://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet'>
</head>
<body>
    <?php include_once 'nav_bar.php'; ?>
 
<div class="container-fluid">
    <div class="row">
    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
      <div class="page-header">
        <h2><?php echo isset($_GET['edit']) ? 'Edit Staff' : 'Create New Staff'; ?></h2>
        
      </div>
    <form action="staffs.php" method="post" class="form-horizontal" onsubmit="return validateForm()">
     <div class="form-group">
          <label for="staffid" class="col-sm-3 control-label">ID</label>
          <div class="col-sm-9">
       <input name="sid" type="text" class="form-control" id="staffid" placeholder="Staff ID" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_staff_num']; ?>" 
       <?php if(isset($_GET['edit'])) echo 'readonly'; ?> 
               required>

       <br>
      </div>
        </div>
         <div class="form-group">
          <label for="staffname" class="col-sm-3 control-label">Name</label>
          <div class="col-sm-9">
       <input name="name" type="text" class="form-control" id="staffname" placeholder="Staff Name" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_staff_name']; ?>"required> <br>
       </div>
        </div>
        <?php if (!isset($_GET['edit'])) { ?>
         <div class="form-group">
          <label for="staffemail" class="col-sm-3 control-label">Email Address</label>
          <div class="col-sm-9">
       <input name="email" type="email" class="form-control" id="staffemail" placeholder="Staff Email" value="<?php if(isset($_GET['edit'])) echo $editrow['FLD_STAFF_EMAIL']; ?>"required> <br>
       </div>
        </div>
         <?php }?>
     <?php if (!isset($_GET['edit'])) { ?>
  <div class="form-group">
           <label for="inputUserPass" class="col-sm-3 control-label">Password</label>
          <div class="col-sm-9">
       <input type="password" class="form-control" id="inputUserPass" name="password"
                                   placeholder="Enter Password" required><br>
       </div>
        </div>
         <div class="form-group">
           <label for="inputUserConfirmPass" class="col-sm-3 control-label">Confirm Password</label>
          <div class="col-sm-9">
       <input type="password" class="form-control" id="inputUserConfirmPass" name="confirmpassword"
                                   placeholder="Confirm Password" required><br>
       </div>
        </div>
     <?php }?>
      <div class="form-group">
          <label for="staffposition" class="col-sm-3 control-label">Position</label>
          <div class="col-sm-9">
      <input name="position" type="text" class="form-control" id="staffposition" placeholder="Staff Position" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_staff_position']; ?>"required> <br>
       </div>
        </div>
      <div class="form-group">
          <label for="staffsalary" class="col-sm-3 control-label">Salary</label>
          <div class="col-sm-9">
       <input name="salary" type="text" class="form-control" id="staffsalary" placeholder="Staff Salary" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_staff_salary']; ?>"required> <br>
     </div>
        </div>
        <div class="form-group">
          <label for="staffrole" class="col-sm-3 control-label">Staff Role</label>
          <div class="col-sm-9">
       <div class="form-group">
   <label class="radio-inline">
    <input type="radio" name="role" value="Non-admin" <?php if(isset($_GET['edit']) && $editrow['FLD_STAFF_ROLE'] == "Non-admin") echo "checked"; ?> required>
    Non-admin
</label>
<label class="radio-inline">
    <input type="radio" name="role" value="Admin" <?php if(isset($_GET['edit']) && $editrow['FLD_STAFF_ROLE'] == "Admin") echo "checked"; ?> required>
    Admin
</label>
</div>
     </div>
        </div>
         <div class="form-group">
          <div class="col-sm-offset-3 col-sm-9">
     <?php if (isset($_GET['edit'])) { ?>
    <input type="hidden" name="oldsid" value="<?php echo $editrow['fld_staff_num']; ?>">
    <button class="btn btn-default" type="submit" name="update">
        <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Update
    </button>
<?php }else { ?>
    <button class="btn btn-default" type="submit" name="create">
        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Create
    </button>
<?php } ?>
<button class="btn btn-default" type="reset">
    <span class="glyphicon glyphicon-erase" aria-hidden="true"></span> Clear
</button>
</div>
</div>
    </form>
    </div>
  </div>
      <div class="row">
    <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
      <div class="page-header">
        <h2>Staffs List</h2>
      </div>
    <table class="table table-striped table-bordered">
    <tr>
        <th>Staff ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Position</th>
        <th>Role</th>
        <th>Salary (RM)</th>
        <th></th>
    </tr>
    <?php
    // Read
    $per_page = 5;
    if (isset($_GET["page"]))
        $page = $_GET["page"];
    else
        $page = 1;
    $start_from = ($page - 1) * $per_page;
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a193543 LIMIT $start_from, $per_page");
        $stmt->execute();
        $result = $stmt->fetchAll();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    foreach ($result as $readrow) {
        ?>
        <tr>
            <td><?php echo $readrow['fld_staff_num']; ?></td>
            <td><?php echo $readrow['fld_staff_name']; ?></td>
            <td><?php echo $readrow['FLD_STAFF_EMAIL']; ?></td>
            <td><?php echo $readrow['fld_staff_position']; ?></td>
            <td><?php echo $readrow['FLD_STAFF_ROLE']; ?></td>
            <td><?php echo $readrow['fld_staff_salary']; ?></td>
            <td>
    <a href="staffs.php?edit=<?php echo $readrow['fld_staff_num']; ?>" class="btn btn-success btn-xs" role="button">Edit</a>
    <?php if ($userRole == "Admin") { ?>
        <a href="staffs.php?delete=<?php echo $readrow['fld_staff_num']; ?>"
           onclick="return confirm('Are you sure to delete?');"
           class="btn btn-danger btn-xs" role="button">Delete</a>
    <?php } else { ?>
        <a href="javascript:void(0);" onclick="alert('Insufficient rights to delete staff.');" class="btn btn-danger btn-xs" role="button">Delete</a>
    <?php } ?>
</td>

        </tr>
        <?php
    }
    $conn = null;
    ?>
</table>
</div>
</div>
<div class="row">
    <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
        <nav>
            <ul class="pagination">
                <?php
                try {
                    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a193543");
                    $stmt->execute();
                    $result = $stmt->fetchAll();
                    $total_records = count($result);
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
                $total_pages = ceil($total_records / $per_page);
                ?>
                <?php if ($page == 1) { ?>
                    <li class="disabled"><span aria-hidden="true">«</span></li>
                <?php } else { ?>
                    <li><a href="staffs.php?page=<?php echo $page - 1 ?>" aria-label="Previous"><span
                                    aria-hidden="true">«</span></a></li>
                <?php
                }
                for ($i = 1; $i <= $total_pages; $i++)
                    if ($i == $page)
                        echo "<li class=\"active\"><a href=\"staffs.php?page=$i\">$i</a></li>";
                    else
                        echo "<li><a href=\"staffs.php?page=$i\">$i</a></li>";
                ?>
                <?php if ($page == $total_pages) { ?>
                    <li class="disabled"><span aria-hidden="true">»</span></li>
                <?php } else { ?>
                    <li><a href="staffs.php?page=<?php echo $page + 1 ?>" aria-label="Previous"><span
                                    aria-hidden="true">»</span></a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</div>
</div>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js/bootstrap.min.js"></script>
 <script type="text/javascript">
  function validateForm() {
        var password = document.getElementById("inputUserPass").value;
        var confirmPassword = document.getElementById("inputUserConfirmPass").value;
        if (password != confirmPassword) {
            alert("Passwords do not match!");
            return false;
        }
        return true;
    }
    $(document).ready(function() {
      $("body, select, input, button").css({
        "font-family": "Comfortaa"
      });
    });
  </script>
</body>
</html>
