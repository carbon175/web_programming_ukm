<?php
 
if (isset($_POST['edit_form'])) {
 
  include "db.php";
 
  try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       
        $stmt = $conn->prepare("UPDATE myguestbook_extra SET user = :name, email = :email, comment = :comment, find = :find, checkbox_front_page = :checkbox_front_page, checkbox_form = :checkbox_form, checkbox_user_interface = :checkbox_user_interface WHERE id = :record_id");
 
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
     $stmt->bindParam(':find', $find, PDO::PARAM_STR);
    $stmt->bindParam(':checkbox_front_page', $checkbox_front_page, PDO::PARAM_INT); // Add this line
    $stmt->bindParam(':checkbox_form', $checkbox_form, PDO::PARAM_INT); // Add this line
    $stmt->bindParam(':checkbox_user_interface', $checkbox_user_interface, PDO::PARAM_INT); // Add this line
    $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);
       
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    $find = $_POST['find'];
    $checkbox_front_page = isset($_POST['checkbox_front_page']) ? 1 : 0; // Add this line
    $checkbox_form = isset($_POST['checkbox_form']) ? 1 : 0; // Add this line
    $checkbox_user_interface = isset($_POST['checkbox_user_interface']) ? 1 : 0; 
    $id = $_POST['id'];
 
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