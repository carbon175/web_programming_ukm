<?php
 
if (isset($_POST['add_form'])) {
 
  include "db.php";
 
  try {
      $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       
      // Prepare the SQL statement
      $stmt = $conn->prepare("INSERT INTO myguestbook_extra(user, email, postdate, posttime,
        comment, find, checkbox_front_page, checkbox_form, checkbox_user_interface) VALUES (:user, :email, :pdate, :ptime, :comment, :find, :checkbox_front_page, :checkbox_form, :checkbox_user_interface)");
     
      // Bind the parameters
      $stmt->bindParam(':user', $name, PDO::PARAM_STR);
      $stmt->bindParam(':email', $email, PDO::PARAM_STR);
      $stmt->bindParam(':pdate', $postdate, PDO::PARAM_STR);
      $stmt->bindParam(':ptime', $posttime, PDO::PARAM_STR);
      $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
      $stmt->bindParam(':find', $find, PDO::PARAM_STR);
   $stmt->bindParam(':checkbox_front_page', $checkbox_front_page, PDO::PARAM_INT);
$stmt->bindParam(':checkbox_form', $checkbox_form, PDO::PARAM_INT);
$stmt->bindParam(':checkbox_user_interface', $checkbox_user_interface, PDO::PARAM_INT);


     $find = $_POST['find']; // Assuming 'find' is the name attribute of your dropdown

    // Retrieve checkbox data
    $checkbox_front_page = isset($_POST['checkbox_front_page']) ? 1 : 0;
$checkbox_form = isset($_POST['checkbox_form']) ? 1 : 0;
$checkbox_user_interface = isset($_POST['checkbox_user_interface']) ? 1 : 0;
      $name =$_POST['name'];
      $email =$_POST['email'];
      $postdate = date('Y-m-d',time());
      $posttime = date('H:i:s',time());
      $comment =$_POST['comment'];
     
    $stmt->execute();
 
      header("Location:list.php");
      }
 
    catch(PDOException $e)
    {
        echo "Error: " . $e->getMessage();
    }
 
    $conn = null;
  }
else {
  echo "Error: You have execute a wrong PHP. Please contact the web administrator.";
  die();
}
 
 ?>