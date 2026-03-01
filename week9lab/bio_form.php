<?php
 
$univ = array
  (
  array("name"=>"Universiti Putra Malaysia","abb"=>"UPM"),
  array("name"=>"Universiti Kebangsaan Malaysia","abb"=>"UKM"),
  array("name"=>"Universiti Malaya","abb"=>"UM"),
  array("name"=>"Universiti Sains Malaysia","abb"=>"USM"),
  array("name"=>"Universiti Teknologi Malaysia","abb"=>"UTM")
  );
 
 ?>
 
<!DOCTYPE html>
<html>
<head>
  <title>Biodata</title>
 
<style type="text/css">
    input[type="text"], input[type="number"], input[type="email"], input[type="date"], input[type="tel"],input[type="url"],input[type="submit"], input[type="reset"], textarea, select {
        width: 100%;
        padding: 12px 20px;
        margin: 10px 0px;
        box-sizing: border-box;
        font-family: 'Lucida Sans', Verdana, sans-serif;
    }
    
    input[type="range"], input[type="color"] {
        width: 20%;
        padding: 6px 10px;
        margin: 10px 0px;
        box-sizing: border-box;
        font-family: 'Lucida Sans', Verdana, sans-serif;
    }
    label {
    font-family: 'Lucida Sans', Verdana, sans-serif;
    font-weight: bold;
}
</style>
</head>
<body>
<h1>Biodata Form</h1>
<hr>
<form action="validate_biodata.php" method="post">
     
<label for="idname" >Name:</label>
<input type="text" name="name" id="idname" placeholder="Insert your name" autofocus><br>
     
<label for="idage">Age:</label>
<input type="number" name="age" id="idage" min="0" max="100" step="1"><br>
     
<label for="idsex">Sex:</label><br>
<input type="radio" name="sex" id="idsex" value="male"  style="margin : 10px;">Male<br>
<input type="radio" name="sex" id="idsex" value="female" style="margin : 10px;">Female<br>
<label for="idaddress">Address:</label><br>

<textarea name="address" id="idaddress" cols="200" rows="5" placeholder="Insert your address"></textarea><br>
     
<label for="idemail">Email:</label>
<input type="email" id="idemail" name="email" placeholder="Insert your email"><br>
     
<label for="iddob">Date of Birth:</label>
<input type="date" id="iddob" name="dob"><br>
     
<label for="idheight">Height:</label><br>
<input type="range" name="height" id="heightId" min = "100" max = "200" oninput="outputId.value = heightId.value">
<output id="outputId">150</output>cm<br>
     
<label for="idtel">Tel:</label>
<input type="tel" name="phone" id="idtel" pattern="\+60\d{2}-\d{7}" placeholder="+60##-#######"><br>
     
<label for="idcolor">My Favorite Color:</label><br>
<input type="color" name="color" id="idcolor"><br>
     
<label for="idfbtwig">Fb/TW/IG:</label><br>
<input type="url" name="fbtwig" id="idfbtwig" placeholder="Insert the URL"><br>
     
<label for="iduniv"></label>My University:
<select name="university" id="iduniv">
  <option value="" selected>Select</option>
  <?php
  foreach ($univ as $u) {
    echo "<option value=".$u['abb'].">".$u['name']."</option>";
  }
  ?>
</select><br>
 
<input type="submit" name="biodata_form" value="Submit My Biodata" style="background-color: blue; border: none; color: white; padding: 16px 32px; text-decoration: none; margin: 4px 2px; cursor: pointer;"> <br>
<input type="reset" style="background-color: blue; border: none; color: white; padding: 16px 32px; text-decoration: none; margin: 4px 2px; cursor: pointer;"> 
</form>
 
</body>
</html>