<!DOCTYPE html>
<html>
<head>
  <title>My Pharmacy Ordering System : Customers</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="customers.php" method="post">
      Customer ID
      <input name="cid" type="text"> <br>
      Name
      <input name="name" type="text"> <br>
       Phone Number
      <input name="phone" type="text"> <br>
      Address
      <input name="address" type="text"> <br>
      Email
      <input name="email" type="text"> <br>
      Age
      <input type="Number" name="age"><br>
     <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Customer ID</td>
        <td>Name</td>
        <td>Phone Number</td>
        <td>Address</td>
        <td>Email</td>
        <td>Age</td>
        <td></td>
      </tr>
      <tr>
        <td>C001</td>
        <td>John Mok</td>
        <td>+6011-28596045</td>
        <td>PAYA PULAI</td>
        <td>johnmok725@gmail.com</td>
        <td>22</td>
        <td>
          <a href="customers.php">Edit</a>
          <a href="customers.php">Delete</a>
        </td>
      </tr>
      <tr>
         <td>C002</td>
        <td>Jared</td>
        <td>+6018-75967845</td>
        <td>KAMPUNG TENGAH</td>
        <td>jz@gmail.com</td>
        <td>21</td>
        <td>
          <a href="customers.php">Edit</a>
          <a href="customers.php">Delete</a>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>