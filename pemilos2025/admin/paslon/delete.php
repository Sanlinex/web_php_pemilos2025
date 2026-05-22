<?php

session_start();
// echo $_SESSION['is_admin'];
if(isset($_SESSION['role'])){
    if(@$_SESSION['role'] === "panitia"){
        Header("Location: /pemilos2025/vote/index.php");

    }

}else{
        Header("Location: /pemilos2025/vote/index.php");

}


require '../../config/koneksi.php';


$id =$_GET['id'];
mysqli_query($con,"DELETE FROM paslon WHERE paslon_id=$id");
mysqli_query($con,"DELETE FROM voted WHERE paslon_id=$id");

Header('Location: paslon.php');

?>