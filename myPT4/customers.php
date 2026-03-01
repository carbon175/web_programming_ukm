<?php
include_once 'customers_crud.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 检查是否已经登录
if (!isset($_SESSION['loggedin'])) {
    header("LOCATION: login.php");
    exit();
}

$userRole = $_SESSION['user']['FLD_STAFF_ROLE'];
if($userRole != "Admin"){
header("LOCATION: index.php");
}
if (isset($_GET['edit'])) {
    $edit_cid = $_GET['edit'];
    // 查询数据库检查产品是否存在
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_customers_a193543 WHERE fld_customer_num = :cid");
        $stmt->bindParam(':cid', $edit_cid, PDO::PARAM_STR);
        $stmt->execute();
        $editrow = $stmt->fetch(PDO::FETCH_ASSOC);

        // 如果产品不存在，则重定向到products.php
        if (!$editrow) {
            header("LOCATION: customers.php");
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
  <title>My Pharmacy Ordering System : Customers</title>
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
    <?php if ($userRole != "Normal Staff") { ?>
        <div class="row">
            <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
                <div class="page-header">
                     <h2><?php echo isset($_GET['edit']) ? 'Edit Customer' : 'Create New Customer'; ?></h2>
                </div>
                <form action="customers.php" method="post" class="form-horizontal" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label for="customerid" class="col-sm-3 control-label">ID</label>
                        <div class="col-sm-9">
                            <input name="cid" type="text" class="form-control" id="customerid" placeholder="Customer ID" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_num']; ?>" 
                            <?php if(isset($_GET['edit'])) echo 'readonly'; ?> 
               required> 

                            <br>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="customername" class="col-sm-3 control-label">Name</label>
                        <div class="col-sm-9">
                            <input name="name" type="text" class="form-control" id="customername" placeholder="Customer Name" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_name']; ?>" required> <br>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customerphone" class="col-sm-3 control-label">Phone Number</label>
                        <div class="col-sm-9">
                            <input name="phone"  type="text" class="form-control" id="customerphone" placeholder="Customer Phone Number" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_phone_no']; ?>" required> <br>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="customeraddress" class="col-sm-3 control-label">Address</label>
                        <div class="col-sm-9">
                            <input name="address" type="text" class="form-control" id="customeraddress" placeholder="Customer Address" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_address']; ?>" required> <br>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="customeremail" class="col-sm-3 control-label">Email</label>
                        <div class="col-sm-9">
                            <input name="email" type="text" class="form-control" id="customeremail" placeholder="Customer Email" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_email']; ?>" required> <br>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="customerage" class="col-sm-3 control-label">Age</label>
                        <div class="col-sm-9">
                            <input name="age" type="Number" class="form-control" id="customerage" placeholder="Customer Age" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_customer_age']; ?>" required> <br>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-9">
                            <?php if (isset($_GET['edit'])) { ?>
                            <input type="hidden" name="oldcid" value="<?php echo $editrow['fld_customer_num']; ?>">
                            <button class="btn btn-default" type="submit" name="update"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Update</button>
                            <?php } else { ?>
                            <button class="btn btn-default" type="submit" name="create"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Create</button>
                            <?php } ?>
                            <button class="btn btn-default" type="reset"><span class="glyphicon glyphicon-erase" aria-hidden="true"></span> Clear</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php } ?>
        <div class="row">
            <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
                <div class="page-header">
                    <h2>Customers List</h2>
                </div>

                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Email</th>
                        <th>Age</th>
                        <?php if ($userRole == "Admin" ||$userRole == "Supervisor") { ?>
                            <th></th>
                        <?php } ?>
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
                        $stmt = $conn->prepare("SELECT * FROM tbl_customers_a193543 LIMIT $start_from, $per_page");
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        echo "Error: " . $e->getMessage();
                    }
                    foreach ($result as $readrow) {
                    ?>
                        <tr>
                            <td><?php echo $readrow['fld_customer_num']; ?></td>
                            <td><?php echo $readrow['fld_customer_name']; ?></td>
                            <td><?php echo $readrow['fld_customer_phone_no']; ?></td>
                            <td><?php echo $readrow['fld_customer_address']; ?></td>
                            <td><?php echo $readrow['fld_customer_email']; ?></td>
                            <td><?php echo $readrow['fld_customer_age']; ?></td>
                            <?php if ($userRole == "Admin" || $userRole == "Supervisor") { ?>
                                <td>
                                    <a href="customers.php?edit=<?php echo $readrow['fld_customer_num']; ?>" class="btn btn-success btn-xs" role="button">Edit</a>
                                    <a href="customers.php?delete=<?php echo $readrow['fld_customer_num']; ?>" onclick="return confirm('Are you sure to delete?');" class="btn btn-danger btn-xs" role="button">Delete</a>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php
                    }
                    ?>
                </table>

                <nav>
                    <ul class="pagination">
                        <?php
                        try {
                            $stmt = $conn->prepare("SELECT * FROM tbl_customers_a193543");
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
                            <li><a href="customers.php?page=<?php echo $page - 1 ?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                        <?php
                        }
                        for ($i = 1; $i <= $total_pages; $i++)
                            if ($i == $page)
                                echo "<li class=\"active\"><a href=\"customers.php?page=$i\">$i</a></li>";
                            else
                                echo "<li><a href=\"customers.php?page=$i\">$i</a></li>";
                        ?>
                        <?php if ($page == $total_pages) { ?>
                            <li class="disabled"><span aria-hidden="true">»</span></li>
                        <?php } else { ?>
                            <li><a href="customers.php?page=<?php echo $page + 1 ?>" aria-label="Previous"><span aria-hidden="true">»</span></a></li>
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
       
        var phone = document.getElementById("customerphone").value;
        var phonePattern = /^(\+?6?01)[0|1|2|3|4|6|7|8|9]\-*[0-9]{7,8}$/;
        if (!phonePattern.test(phone)) {
            alert("Phone number must be in the format.");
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
