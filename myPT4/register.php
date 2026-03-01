<?php
require_once 'database.php';

// 如果用户已登录，重定向到主页
if (isset($_SESSION['loggedin'])) {
    header("LOCATION: index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 获取表单数据
    $UserID = htmlspecialchars($_POST['userid']);
    $Email = $_POST['email'];
    $FullName = $_POST['fullname'];
    $Pass = $_POST['password'];
    $ConfirmPass = $_POST['confirm_password'];

    // 验证表单字段是否为空
    if (empty($UserID) || empty($Pass) || empty($ConfirmPass)) {
        $_SESSION['error'] = 'Please fill in all fields.';
    } elseif ($Pass !== $ConfirmPass) { // 验证密码和确认密码是否匹配
        $_SESSION['error'] = 'Passwords do not match.';
    } else {
        // 检查用户是否已存在
        $stmt = $db->prepare("SELECT * FROM tbl_staffs_a193543 WHERE fld_staff_num = :id LIMIT 1");
        $stmt->bindParam(':id', $UserID);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $_SESSION['error'] = 'User already exists.';
        } else {
            // 将密码哈希化
            $hashed_password = password_hash($Pass, PASSWORD_DEFAULT);
            
            // 将用户添加到数据库
            $stmt = $db->prepare("INSERT INTO tbl_staffs_a193543 (fld_staff_num, fld_staff_name, fld_staff_email, FLD_STAFF_PASSWORD, FLD_STAFF_ROLE) VALUES (:id, :name, :email, :password, :role)");
            
            $stmt->bindParam(':id', $UserID);
            $stmt->bindParam(':name', $FullName);
            $stmt->bindParam(':email', $Email);
            $stmt->bindParam(':password', $hashed_password);
              $role = 'Normal Staff'; // 默认角色
            $stmt->bindParam(':role', $role);
            $stmt->execute();
            
            // 注册成功后重定向到登录页面
            header("LOCATION: login.php");
            exit();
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
    <title>My Pharmacy Ordering System : Register</title>
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/jpg" href="favicon.ico" />
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h2 class="panel-title text-center">REGISTER</h2>
                </div>
                <div class="panel-body">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                        <div class="form-group">
                            <label for="inputUserID">Staff ID</label>
                            <input type="text" class="form-control" id="inputUserID" name="userid"
                                   placeholder="Enter Staff ID" value="<?php echo isset($_POST['userid']) ? $_POST['userid'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="inputUserPass">Email</label>
                            <input type="email" class="form-control" id="inputUserPass" name="email"
                                   placeholder="Email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="inputUserPass">Full Name</label>
                            <input type="text" class="form-control" id="inputUserPass" name="fullname"
                                   placeholder="Full Name" value="<?php echo isset($_POST['fullname']) ? $_POST['fullname'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="inputUserPass">Password</label>
                            <input type="password" class="form-control" id="inputUserPass" name="password"
                                   placeholder="Enter Password">
                        </div>
                        <div class="form-group">
                            <label for="inputUserConfirmPass">Confirm Password</label>
                            <input type="password" class="form-control" id="inputUserConfirmPass" name="confirm_password"
                                   placeholder="Confirm Password">
                        </div>
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $_SESSION['error']; ?>
                            </div>
                        <?php unset($_SESSION['error']); endif; ?>
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>
                </div>
                <div class="panel-footer text-center">
                    Already have an account? <a href="login.php">Login here</a>.
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
