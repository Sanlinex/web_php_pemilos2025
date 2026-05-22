<?php
    
session_start();
    

require '../../config/koneksi.php';




if(isset($_SESSION['role'])){
    if(@$_SESSION['role'] === "panitia"){
        Header("Location: /vote/index.php");

    }

}else{
        Header("Location: /vote/index.php");

}
if(isset($_POST['add'])){
    $jumlah = $_POST['jumlah'];
    for($i = 0; $i < $jumlah; $i++){
        $token  = rand(1,700) . "abzsdle";
        $token = str_shuffle($token);
         mysqli_query($con,"INSERT INTO voting SET token_id='$token', status='unvoted'");
    } 
    echo '
    <script>
        document.location.href = "voting.php";
        alert("Token Created");
    </script>
    ';
    
  
}


?>

