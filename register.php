<?php 
include("connection.php");

$msg = '';
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $user_type = $_POST['user_type'];
    $sql = mysqli_query($conn,"SELECT * FROM `users` WHERE email='$email' AND password = '$password'");
    if (mysqli_num_rows($sql) > 0) {
        $msg = "User already exist!";
    } else {
        $sql_inser = mysqli_query($conn,"INSERT INTO `users`(`name`, `email`, `password`, `user_type`) VALUES ('$name','$email','$password','$user_type')");
        header('location:login.php');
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
            <h2>Registration</h2>
            <p class="msg"><?= $msg;?></p>
            <div class="form-group mb-3">
                <input type="text" name="name" placeholder="Enter Your name" class="form-control" require>
            </div>
            <div class="form-group mb-3">
                <input type="text" name="email" placeholder="Enter Your email" class="form-control" require>
            </div>
            <div class="form-group mb-3">
                <select name="user_type" id="" class="form-control">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group mb-3">
                <input type="password" name="password" placeholder="Enter Your password" class="form-control" require>
            </div>
            <div class="form-group mb-3">
                <input type="password" name="cpassword" placeholder="Confirm Your password" class="form-control" require>
            </div>
            <button class="btn font-weight-bold" name="submit">Register Now</button>
            <p>Already have an Account? <a href="login.php">Login Now</a> </p>
        </form>
    </div>
</body>
</html>