<?php 
include("connection.php");
session_start();
$msg = '';
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = mysqli_query($conn,"SELECT * FROM `users` WHERE email = '$email' AND password = '$password' ");
    if (mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);

        if ($row['user_type'] == 'user') {
            $_SESSION['user'] = $row['email'];
            $_SESSION['id'] = $row['id'];
            header('Location: user.php');
            exit;
        } elseif ($row['user_type'] == 'admin') {
            $_SESSION['admin'] = $row['email'];
            $_SESSION['id'] = $row['id'];
            header('Location: admin.php');
            exit;
        } else {
            $msg = 'Incorrect user type.';
        }
    } else {
        $msg = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="form">
        <form action="" method="post">
            <h2>Login</h2>
            <p class="msg"><?= $msg;?></p>
            <div class="form-group mb-3">
                <input type="text" name="email" placeholder="Enter Your email" class="form-control" require>
            </div>
            <div class="form-group mb-3">
                <input type="password" name="password" placeholder="Enter Your password" class="form-control" require>
            </div>
            <button class="btn font-weight-bold" name="submit">Login Now</button>
            <p>Don't have an Account? <a href="register.php">Register Now</a> </p>
        </form>
    </div>
</body>
</html>