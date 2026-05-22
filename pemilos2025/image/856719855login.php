<?php 
session_start();
require 'config/koneksi.php';
if(@$_SESSION['role']){
    header("Location: /vote/index.php");
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];


    $res = mysqli_query($con,"SELECT * FROM user WHERE username='$username'");
    $pass = mysqli_fetch_assoc($res);
    
    if(password_verify($password,$pass['password'])){
        $_SESSION['role'] = $pass['role'];
        if($_SESSION['role'] === 'panitia'){
        header('Location: /vote/index.php');

        }else{
        header('Location: admin/user/user.php');

        }
    }else{
        header('Location: login.php');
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
</head>
<body>
   <div class="wraplog">
     <div class="login">
        <form action="" method='post'>
        <ul>
            <div class='setlogin'>Login</div>
            <li>
                <label for="username">Username</label>
                <input type="text" name="username" id="username">
            </li>
            <li>
                 <label for="password">Password</label>
                <input type="text" name="password" id="password">
            </li>
            <li>
                <button type='submit' name='login'>Login</button>
            </li>
        </ul>
    </form>
    </div>
   </div>
</body>
</html>