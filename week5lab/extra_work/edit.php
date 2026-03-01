<?php
 
if (isset($_GET['id'])) {
 
  include "db.php";
 
  try {
      $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       
      $stmt = $conn->prepare("SELECT * FROM myguestbook_extra WHERE id = :record_id");
      $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);
      $id = $_GET['id'];
 
      $stmt->execute();
      $result = $stmt->fetch(PDO::FETCH_ASSOC);
 
  } catch(PDOException $e) {
      echo "Error: " . $e->getMessage();
  }
 
  $conn = null;
} else {
  echo "Error: You have executed a wrong PHP. Please contact the web administrator.";
  die();
}
 
 ?>
 
<!DOCTYPE html>
<html>
<head>
  <title>My Guestbook</title>
</head>
 
<body>
 
<form method="post" action="update.php">
  Nama :
  <input type="text" name="name" size="40" required value="<?php echo $result["user"]; ?>">
  <br>
  Email :
  <input type="text" name="email" size="25" required value="<?php echo $result["email"]; ?>">
  <br>
  Comments :<br>
  <textarea name="comment" cols="30" rows="8" required><?php echo $result["comment"]; ?></textarea>
  <br>
  How did you find me?
  <select name="find">
    <option value="From a friend" <?php if ($result["find"] == "From a friend") echo "selected"; ?>>From a friend</option>
    <option value="I googled you" <?php if ($result["find"] == "I googled you") echo "selected"; ?>>I googled you</option>
    <option value="Just surf on in" <?php if ($result["find"] == "Just surf on in") echo "selected"; ?>>Just surf on in</option>
    <option value="From your Facebook" <?php if ($result["find"] == "From your Facebook") echo "selected"; ?>>From your Facebook</option>
  </select>
  <br>
  I like your:
  <br>
  <input type="checkbox" id="checkbox1" name="checkbox_front_page" value="Front page" <?php if ($result["checkbox_front_page"] == 1) echo "checked"; ?>>
  <label for="checkbox1">Front page</label><br>

  <input type="checkbox" id="checkbox2" name="checkbox_form" value="Form" <?php if ($result["checkbox_form"] == 1) echo "checked"; ?>>
  <label for="checkbox2">Form</label><br>

  <input type="checkbox" id="checkbox3" name="checkbox_user_interface" value="User interface" <?php if ($result["checkbox_user_interface"] == 1) echo "checked"; ?>>
  <label for="checkbox3">User interface</label><br>
  
  <br>
  <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
  <input type="submit" name="edit_form" value="Modify Comment">
  <input type="reset">
  <br>
</form>
 
</body>
</html>
