<?php
include_once 'products_crud.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 检查是否已经登录
if (!isset($_SESSION['loggedin'])) {
    header("LOCATION: login.php");
    exit();
}

$userRole = $_SESSION['user']['FLD_STAFF_ROLE'];

if (isset($_GET['edit'])) {
    $edit_pid = $_GET['edit'];
    // 查询数据库检查产品是否存在
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543 WHERE fld_product_num = :pid");
        $stmt->bindParam(':pid', $edit_pid, PDO::PARAM_STR);
        $stmt->execute();
        $editrow = $stmt->fetch(PDO::FETCH_ASSOC);

        // 如果产品不存在，则重定向到products.php
        if (!$editrow) {
            header("LOCATION: products.php");
            exit();
        }
    } catch (PDOException $e) {
         echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

   <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title>My Pharmacy Ordering System : Products</title>
   <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
</div>    
   <style>
    .btn-secondary {
        background-color: #327fba; /* Change this to any color you want */
        color:white;
    }
    
</style>
<link href='https://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet'>
 <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.25/datatables.min.css" />
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
</head>
<body>

    <?php include_once 'nav_bar.php'; ?>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['FLD_STAFF_ROLE'] == 'Admin'  ) : ?>
        <div class="container-fluid dark" style="padding-bottom: 30px;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="page-header">
                            <?php if (isset($editrow) && count($editrow) > 0) : ?>
                                <h2>Editing #<?php echo $pid; ?></h2>
                            <?php else : ?>
                                <h2>Create New Product</h2>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form action="products.php" method="post" class="form-horizontal" enctype="multipart/form-data">
                        <div class="col-md-8">
                            <?php if (isset($_GET['edit'])) : ?>
                                <input type="hidden" name="pid" value="<?php echo $editrow['fld_product_num']; ?>" />
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="productid" class="col-sm-3 control-label">ID</label>
                                <div class="col-sm-9">
                                    <input name="pid" type="text" class="form-control" id="productid" placeholder="Product ID" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_num'] ; ?>"
                                    <?php if(isset($_GET['edit'])) echo 'readonly'; ?> 
               required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productname" class="col-sm-3 control-label">Name</label>
                                <div class="col-sm-9">
                                    <input name="name" type="text" class="form-control" id="productname"
                                        placeholder="Product Name"
                                        value="<?php echo isset($_GET['edit']) ? $editrow['fld_product_name'] : ''; ?>"
                                        required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productprice" class="col-sm-3 control-label">Price</label>
                                <div class="col-sm-9">
                                    <input name="price" type="number" class="form-control" id="productprice"
                                        placeholder="Product Price"
                                        value="<?php echo isset($_GET['edit']) ? number_format($editrow['fld_product_price'], 2) : ''; ?>"
                                        min="0.0" step="0.01" required>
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
      </select> 

                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productmethod" class="col-sm-3 control-label">Type</label>
                                <div class="col-sm-9">
                                    <input name="type" type="text" class="form-control" id="producttype"
                                        placeholder="Product Method"
                                        value="<?php echo isset($_GET['edit']) ? $editrow['fld_product_type'] : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productmanufacturingdate" class="col-sm-3 control-label">Manufacturing Date</label>
                                <div class="col-sm-9">
                                    <input name="mdate" type="date" class="form-control" id="productmanufacturingdate"
                                        value="<?php echo isset($_GET['edit']) ? $editrow['fld_product_manufacturing_date'] : ''; ?>" required>
                                </div>
                            </div>

                        <form action="products.php" method="post" class="form-horizontal" enctype="multipart/form-data">
    <!-- Other form fields -->

     <div class="form-group">
        <label for="productimage" class="col-sm-3 control-label">Image</label>
        <div class="col-sm-9">
            <input type="file" accept="image/*" name="fileToUpload" id="productimage" onchange="loadFile(event);" />
            <?php if (isset($_GET['edit']) && $editrow['fld_product_image'] != '') : ?>
                <!-- 如果在编辑模式下，并且有图片，则显示预览 -->
                <img src="pictures/<?php echo $editrow['fld_product_image']; ?>" id="previewImage" style="max-width: 100%; height: auto;">
            <?php else : ?>
                <!-- 在创建新产品模式下显示默认图片 -->
                <img src="pictures/nophoto.png" id="previewImage" style="max-width: 100%; height: auto;">
            <?php endif; ?>
        </div>
    </div>

    <!-- Other form fields -->

</form>


                            <div class="form-group">
                                <label for="productdescription" class="col-sm-3 control-label">Description</label>
                                <div class="col-sm-9">
                                    <textarea name="description" class="form-control" id="productdescription"
                                        placeholder="Product Description" rows="5"
                                        required><?php echo isset($_GET['edit']) ? $editrow['fld_product_description'] : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-offset-3 col-sm-9">
                                    <?php if (isset($_GET['edit'])) : ?>
                                        <input type="hidden" name="oldpid"
                                            value="<?php echo $editrow['fld_product_num']; ?>">
                                        <button class="btn btn-default" type="submit" name="update"><span
                                                class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Update
                                        </button>
                                    <?php else : ?>
                                        <button class="btn btn-default" type="submit" name="create"><span
                                                class="glyphicon glyphicon-plus" aria-hidden="true"></span> Create
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-default" type="reset"><span
                                            class="glyphicon glyphicon-erase" aria-hidden="true"></span> Clear
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4" style="height: 100%">
   <div class="thumbnail dark-1">
    <?php
    // 设置图片路径
    $imagePath = isset($_GET['edit']) ? "pictures/" . $editrow['fld_product_image'] : "pictures/nophoto.png";
    ?>
    <img src="<?php echo $imagePath; ?>" id="productPhoto" class="img-responsive" style="width: 100%; height: 100%">
    <div class="caption text-center">
        <h3 id="productImageTitle" style="word-break: break-all;">Product Image</h3>
        <p>
            <?php if (isset($_GET['edit']) && $editrow['fld_product_image'] != '') : ?>
                <!-- 如果在编辑模式且有图片，添加编辑按钮等 -->
            <?php endif; ?>
        </p>
    </div>
</div>

</div>
                    </form>
                </div>
            </div>
        </div>

    <?php endif; ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
                <div class="page-header">
                    <h2>Products List</h2>
                    <button class="btn btn-secondary" id="exportExcelBtn"><span class="glyphicon glyphicon-export" aria-hidden="true"></span> Export to Excel</button>
                    <form id="exportForm" action="products_export.php" method="post" style="display: none;">
    <input type="hidden" id="exportData" name="exportData" value="">
</form>
                </div>
                <table id="productList" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Type</th>
                            <th>Mfg Date</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        try {
                            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                            $stmt = $conn->prepare("SELECT * FROM tbl_products_a193543");
                            $stmt->execute();
                            $result = $stmt->fetchAll();
                        } catch (PDOException $e) {
                            echo "Error: " . $e->getMessage();
                        }
                        foreach ($result as $readrow) {
                            ?>
                            <tr>
                                <td><?php echo $readrow['fld_product_num']; ?></td>
                                <td><?php echo $readrow['fld_product_name']; ?></td>
                                <td><?php echo 'RM ' . number_format($readrow['fld_product_price'], 2); ?></td>
                                <td><?php echo $readrow['fld_product_type']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($readrow['fld_product_manufacturing_date'])); ?></td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-warning btn-xs" role="button" data-toggle="modal" data-target="#productDetailsModal<?php echo $readrow['fld_product_num']; ?>">Details</a>

                            <!-- 模态框 -->
                            <div class="modal fade" id="productDetailsModal<?php echo $readrow['fld_product_num']; ?>" tabindex="-1" role="dialog" aria-labelledby="productDetailsModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="productDetailsModalLabel">Product Details</h5>
                                            <button type="button" class="close custom-close-button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container-fluid">
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                                                        <!-- 将图片放在这里 -->
                                                        <?php if ($readrow['fld_product_image'] == "") {
                                                            echo "No image";
                                                        } else { ?>
                                                            <img src="pictures/<?php echo $readrow['fld_product_image']; ?>" class="img-responsive" style="display: inline-block;">
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!-- 将表格放在这里 -->
                                                        <div class="panel panel-default">
                                                            <div class="panel-heading"><strong>Product Details</strong></div>
                                                            <div class="panel-body">
                                                                Below are specifications of the product.
                                                            </div>
                                                            <table class="table">
                                                                <tr>
                                                                    <td class="col-xs-4 col-sm-4 col-md-4"><strong>Product ID</strong></td>
                                                                    <td><?php echo $readrow['fld_product_num']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Name</strong></td>
                                                                    <td><?php echo $readrow['fld_product_name']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Price (RM)</strong></td>
                                                                    <td>RM <?php echo $readrow['fld_product_price']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Type</strong></td>
                                                                    <td><?php echo $readrow['fld_product_type']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Method</strong></td>
                                                                    <td><?php echo $readrow['fld_product_method']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Description</strong></td>
                                                                    <td><?php echo $readrow['fld_product_description']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Manufacturing Date</strong></td>
                                                                    <td><?php echo $readrow['fld_product_manufacturing_date']; ?></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['FLD_STAFF_ROLE'] == 'Admin') : ?>
                                        <a href="products.php?edit=<?php echo $readrow['fld_product_num']; ?>"
                                            class="btn btn-success btn-xs" role="button"> Edit </a>
                                        <a href="products.php?delete=<?php echo $readrow['fld_product_num']; ?>"
                                            onclick="return confirm('Are you sure to delete?');" class="btn btn-danger btn-xs"
                                            role="button">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.25/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script type="application/javascript">
        var loadFile = function (event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('productPhoto');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
            document.getElementById('productImageTitle').innerText = event.target.files[0]['name'];
        };

$(document).ready(function () {
    var table = $("#productList").DataTable({
        "lengthMenu": [[5, 10, 20, 30, -1], [5, 10, 20, 30, "All"]]
    });

    // 手动控制全局搜索
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            var searchTerm = $('#productList_filter input').val().toLowerCase();
            var price = data[2].toLowerCase(); // 第三列 (索引为2) 是 "Price" 列

             if (searchTerm === '') {
            return true;
        }
        
            if (price.includes(searchTerm)) {
                return false;
            }
            return true;
        }
    );

    $('#exportExcelBtn').on('click', function() {
        window.location.href = 'products_export.php';
    });
});


    </script>

       <script type="text/javascript">
    $(document).ready(function() {
      $("body, select, input, button").css({
        "font-family": "Comfortaa"
      });
    });
  </script>
  <script>
    // Funktion, um das Bildvorschau zu aktualisieren
    function loadFile(event) {
        var image = document.getElementById('previewImage');
        image.src = URL.createObjectURL(event.target.files[0]);
    }
</script>
</body>

</html>
