<?php
  include_once 'products_crud.php';
?>
 
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title>My Pharmacy Ordering System : Products</title>
   <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
 
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
   <?php include_once 'nav_bar.php'; ?>
 
<div class="container-fluid">
 <div class="row">
    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
      <div class="page-header">
        <h2>Create New Product</h2>
      </div>

    <form action="products.php" method="post" class="form-horizontal">
       <div class="form-group">
          <label for="productid" class="col-sm-3 control-label">ID</label>
          <div class="col-sm-9">
      <input name="pid" type="text" class="form-control" id="productid" placeholder="Product ID" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_num']; ?>" required> <br>
      </div>
        </div>
      <div class="form-group">
          <label for="productname" class="col-sm-3 control-label">Name</label>
          <div class="col-sm-9">
      <input name="name" type="text" class="form-control" id="productname" placeholder="Product Name" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_name']; ?>"  required> <br>
      </div>
        </div>
        <div class="form-group">
          <label for="productprice" class="col-sm-3 control-label">Price (RM)</label>
          <div class="col-sm-9">
      <input name="price" type="text" class="form-control" id="productprice" placeholder="Product Price" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_price']; ?>" required> <br>
       </div>
        </div>
        <div class="form-group">
          <label for="producttype" class="col-sm-3 control-label">Type</label>
          <div class="col-sm-9">
      <input name="type" type="text" class="form-control" id="producttype" placeholder="Product Type" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_type']; ?>" required> <br>
        </div>
        </div>    
        <div class="form-group">
          <label for="productmethod" class="col-sm-3 control-label">Method</label>
          <div class="col-sm-9">
            <select name="method" class="form-control" id="productmethod" required>
        <option value="ORAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="ORAL") echo "selected"; ?>>ORAL</option>
        <option value="INTRAMUSCULAR" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRAMUSCULAR") echo "selected"; ?>>INTRAMUSCULAR</option>
        <option value="SUBCUTANEOUS" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="SUBCUTANEOUS") echo "selected"; ?>>SUBCUTANEOUS</option>
        <option value="INTRAVENOUS" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRAVENOUS") echo "selected"; ?>>INTRAVENOUS</option>
        <option value="INTRANASAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="INTRANASAL") echo "selected"; ?>>INTRANASAL</option>
        <option value="TRANSDERMAL" <?php if(isset($_GET['edit'])) if($editrow['fld_product_method']=="TRANSDERMAL") echo "selected"; ?>>TRANSDERMAL</option>
      </select> <br>
    </div>
  </div>
  <div class="form-group">
        
    <label for="productdescription" class="col-sm-3 control-label">Description</label>
      <div class="col-sm-9">
      <input name="description" type="text" class="form-control" id="productdescription" placeholder="Description" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_description']; ?>" required> <br>
          </div>
        </div>
      <div class="form-group">
          <label for="productdate" class="col-sm-3 control-label">Manufacturing Date</label>
          <div class="col-sm-9"> 
      <input name="mdate" type="Date" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_manufacturing_date']; ?>" required> <br>
        </div>
        </div> 

        <div class="form-group">
          <div class="col-sm-offset-3 col-sm-9">
          <?php if (isset($_GET['edit'])) { ?>
          <input type="hidden" name="oldpid" value="<?php echo $editrow['fld_product_num']; ?>">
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
    <hr>
  
  <div class="row">
    <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-10 col-md-offset-1">
      <div class="page-header">
        <h2>Products List</h2>
      </div>
      <table class="table table-striped table-bordered">
  <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price(RM)</th>
                <th>Type</th>
                <th>Method</th>
                <th>Description</th>
                <th>Manufacturing Date</th>
                <th></th>
            </tr>
      <?php
      // Read
      $per_page = 5;
      if (isset($_GET["page"]))
        $page = $_GET["page"];
      else
        $page = 1;
      $start_from = ($page-1) * $per_page;
      try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543");
           $stmt = $conn->prepare("select * from tbl_products_a193543 LIMIT $start_from, $per_page");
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
          <a href="products_details.php?pid=<?php echo $readrow['fld_product_num']; ?>" class="btn btn-warning btn-xs" role="button">Details</a>
          <a href="products.php?edit=<?php echo $readrow['fld_product_num']; ?>" class="btn btn-success btn-xs" role="button"> Edit </a>
          <a href="products.php?delete=<?php echo $readrow['fld_product_num']; ?>" onclick="return confirm('Are you sure to delete?');" class="btn btn-danger btn-xs" role="button">Delete</a>
        </td>
      </tr>
      <?php } ?>
 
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
            $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543");
            $stmt->execute();
            $result = $stmt->fetchAll();
            $total_records = count($result);
          }
          catch(PDOException $e){
                echo "Error: " . $e->getMessage();
          }
          $total_pages = ceil($total_records / $per_page);
          ?>
          <?php if ($page==1) { ?>
            <li class="disabled"><span aria-hidden="true">«</span></li>
          <?php } else { ?>
            <li><a href="products.php?page=<?php echo $page-1 ?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
          <?php
          }
          for ($i=1; $i<=$total_pages; $i++)
            if ($i == $page)
              echo "<li class=\"active\"><a href=\"products.php?page=$i\">$i</a></li>";
            else
              echo "<li><a href=\"products.php?page=$i\">$i</a></li>";
          ?>
          <?php if ($page==$total_pages) { ?>
            <li class="disabled"><span aria-hidden="true">»</span></li>
          <?php } else { ?>
            <li><a href="products.php?page=<?php echo $page+1 ?>" aria-label="Previous"><span aria-hidden="true">»</span></a></li>
          <?php } ?>
        </ul>
      </nav>
    </div>
</div>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
 
</body>
</html>