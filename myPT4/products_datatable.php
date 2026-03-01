<?php
include_once 'products_crud.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pharmacy Ordering System : Products</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.25/datatables.min.css" />
    <style>
        input[type="file"] {
            display: none;
        }
    </style>
</head>

<body>
    <?php include_once 'nav_bar.php'; ?>
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['FLD_STAFF_ROLE'] == 'admin') : ?>
        <div class="container-fluid dark" style="padding-bottom: 30px;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="page-header">
                            <?php if (isset($editrow) && count($editrow) > 0) : ?>
                                <h2>Editing #<?php echo $fID; ?></h2>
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
                                    <input type="text" class="form-control" id="productid" placeholder="Product ID"
                                        value="<?php echo isset($_GET['edit']) ? $fID : $NextID; ?>" readonly required>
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
                                <label for="producttype" class="col-sm-3 control-label">Type</label>
                                <div class="col-sm-9">
                                    <select name="type" class="form-control" id="producttype" required>
                                        <option value="">Please select</option>
                                        <option value="Type A" <?php echo (isset($_GET['edit']) && $editrow['fld_product_type'] == 'Type A') ? 'selected' : ''; ?>>Type A</option>
                                        <option value="Type B" <?php echo (isset($_GET['edit']) && $editrow['fld_product_type'] == 'Type B') ? 'selected' : ''; ?>>Type B</option>
                                        <option value="Type C" <?php echo (isset($_GET['edit']) && $editrow['fld_product_type'] == 'Type C') ? 'selected' : ''; ?>>Type C</option>
                                        <!-- Add more options if needed -->
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productmethod" class="col-sm-3 control-label">Method</label>
                                <div class="col-sm-9">
                                    <input name="method" type="text" class="form-control" id="productmethod"
                                        placeholder="Product Method"
                                        value="<?php echo isset($_GET['edit']) ? $editrow['fld_product_method'] : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productmanufacturingdate" class="col-sm-3 control-label">Manufacturing Date</label>
                                <div class="col-sm-9">
                                    <input name="manufacturingdate" type="date" class="form-control" id="productmanufacturingdate"
                                        value="<?php echo isset($_GET['edit']) ? $editrow['fld_product_manufacturing_date'] : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="productimage" class="col-sm-3 control-label">Image</label>
                                <div class="col-sm-9">
                                    <input type="file" accept="image/*" name="fileToUpload" id="productimage"
                                        onchange="loadFile(event);" />
                                    <?php if (isset($_GET['edit']) && $editrow['fld_product_image'] != '') : ?>
                                        <a href="#" class="btn btn-danger disabled" role="button">Delete</a>
                                    <?php endif; ?>
                                </div>
                            </div>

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
                                <img src="products/no-photo.png" id="productPhoto" alt="Product Image"
                                    style="width: 100%;height: 225px;">
                                <div class="caption text-center">
                                    <h3 id="productImageTitle" style="word-break: break-all;">Product Image</h3>
                                    <p>
                                        <label class="btn btn-primary">
                                            <input type="file" accept="image/*" name="fileToUpload" id="inputImage"
                                                onchange="loadFile(event);" />
                                            <i class="fa fa-cloud-upload"></i> Upload
                                        </label>
                                        <?php if (isset($_GET['edit']) && $editrow['fld_product_image'] != '') : ?>
                                            <a href="#" class="btn btn-danger disabled" role="button">Delete</a>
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
                </div>
                <button class="btn btn-primary" id="exportBtn" >Export CSV</button>
                <table id="productList" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Type</th>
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
                                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['FLD_STAFF_ROLE'] == 'admin') : ?>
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
            $("#productList").DataTable();
        });
    </script>
</body>

</html>
