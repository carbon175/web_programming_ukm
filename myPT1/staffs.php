<!DOCTYPE html>
<html>
<head>
  <title>My Pharmacy Ordering System : Staffs</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="staffs.php" method="post">
      Staff ID
      <input name="sid" type="text"> <br>
      Name
      <input name="name" type="text"> <br>
      Position
      <input name="position" type="text"> <br>
      Salary
      <input name="salary" type="Number"> <br>
    
      <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Staff ID</td>
        <td>Name</td>
        <td>Position</td>
        <td>Salary (RM)</td>
        <td></td>
      </tr>
      <tr>
        <td>S001</td>
        <td>Larry</td>
        <td>Pharmacist</td>
        <td>5000</td>
        <td>
          <a href="staffs.php">Edit</a>
          <a href="staffs.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>S002</td>
        <td>James</td>
        <td>Cashier</td>
        <td>4000</td>
        <td>
          <a href="staffs.php">Edit</a>
          <a href="staffs.php">Delete</a>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>