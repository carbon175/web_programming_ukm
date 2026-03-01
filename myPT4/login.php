<?php
require_once 'database.php';

session_start(); // 启动会话

if (isset($_SESSION['loggedin'])) {
    header("LOCATION: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $UserID = $_POST['userid'];
    $Pass = $_POST['password'];
    if (empty($UserID) || empty($Pass)) {
        $_SESSION['error'] = 'Please fill in the blanks.';
    } else {
        $stmt = $db->prepare("SELECT * FROM tbl_staffs_a193543 WHERE FLD_STAFF_EMAIL = :id LIMIT 1");
        $stmt->bindParam(':id', $UserID);

        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($Pass, $user['FLD_STAFF_PASSWORD'])) {
            unset($user['FLD_STAFF_PASSWORD']);
            $_SESSION['loggedin'] = true;
            $_SESSION['user'] = $user;

            header("LOCATION: index.php");
            exit();
        } else {
            $_SESSION['error'] = 'Invalid login credentials. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Pharmacy Ordering System : Login</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet'>
    <style>
        /* 设置背景颜色 */
        body {
          background-image: url('background.jpg');
        }
        /* 样式用于将登录框居中 */
        .container {
            width: 100%;
            max-width: 400px;
            margin-top: 100px; /* 控制登录框与顶部的距离 */
            background-color: #ffffff; /* 登录框的背景颜色 */
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1); /* 添加阴影效果 */
        }
    </style>
</head>
<body>
<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h2 class="panel-title text-center">LOGIN</h2>
        </div>
        <div class="panel-body">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                <div class="form-group">
                    <label for="inputUserID">Email</label>
                    <input type="text" class="form-control" id="inputUserID" name="userid" placeholder="User Email">
                </div>
                <div class="form-group">
                    <label for="inputUserPass">Password</label>
                    <input type="password" class="form-control" id="inputUserPass" name="password" placeholder="Password">
                </div>

                <?php
                if (isset($_SESSION['error'])) {
                    echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
                    unset($_SESSION['error']);
                }
                ?>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("body, select, input, button").css({
            "font-family": "Comfortaa"
        });
    });
</script>
</body>
</html>
