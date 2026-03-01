<!DOCTYPE html>
<html>
<head>
  <title>My Guestbook</title>
</head>
<body>
 
<div align="center">
  <table width="379" height="286" border="3" bordercolor="#ff9999">
    <tr>
      <td height="190" bgcolor="#ffcccc">
          <p align="center"><strong>My Guestbook</strong></p>
          <p align="center">Date : <?php echo date("d-m-Y",time()); ?></p>
          <p align="center">Time : <?php echo date("H:i",time()); ?></p>
          <p align="center"><a href="form.php">Add</a> | <a href="list.php">List| <a href="extra_work/index.php">Extra Work</a></p>
      </td>
    </tr>
  </table>
</div>
 
</body>
</html>