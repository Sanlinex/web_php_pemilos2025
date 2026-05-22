<?php 
session_start();
if(isset($_SESSION['role'])){
    if(@$_SESSION['role'] === "panitia"){
        Header("Location: /pemilos2025/vote/index.php");

    }

}else{
        Header("Location: /pemilos2025/vote/index.php");

}

require '../../config/koneksi.php';
if(isset($_GET['id'])){
$id =$_GET['id'];
mysqli_query($con,"DELETE FROM user WHERE user_id='$id'");
header('Location: user.php');
}

?>