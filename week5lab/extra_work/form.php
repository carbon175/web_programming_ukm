<!DOCTYPE html>
<html>
<head>
  <title>My Guestbook</title>
</head>
 
<body>
 
<form method="post" action="insert.php">
  Nama :
  <input type="text" name="name" size="40" required>
  <br>
  Email :
  <input type="text" name="email" size="25" required>
  <br>
  Comments :<br>
  How did you find me?<td><select name="find">
<option value="From a friend">From a friend</option>
<option value="I googled you">I googled you</option>
<option value="Just surf on in">Just surf on in</option>
<option value="From your Facebook">From your Facebook</option>
</select></td>
  <br>
  I like your:
  <br>
 <input type="checkbox" id="checkbox1" name="checkbox_front_page" value="Front page">
<label for="checkbox1">Front page</label><br>

<input type="checkbox" id="checkbox2" name="checkbox_form" value="Form">
<label for="checkbox2">Form</label><br>

<input type="checkbox" id="checkbox3" name="checkbox_user_interface" value="User interface">
<label for="checkbox3">User interface</label><br>
  <br>
  <textarea name="comment" cols="30" rows="8" required></textarea>
  <br>
  <input type="submit" name="add_form" value="Add a New Comment">
  <input type="reset">
  <br>
</form>
 
</body>
</html>