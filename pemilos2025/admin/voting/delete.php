<?php 
session_start();
if(isset($_SESSION['role'])){
    if(@$_SESSION['role'] === "panitia"){
        Header("Location: /vote/index.php");

    }

}else{
        Header("Location: /vote/index.php");

}

require '../../config/koneksi.php';

if(isset($_GET['delete'])){
    mysqli_query($con,"DELETE FROM voting");
      echo '
    <script>
        alert("Token Deleted !");
        document.location.href = "voting.php";
    </script>
    ';
}

?>