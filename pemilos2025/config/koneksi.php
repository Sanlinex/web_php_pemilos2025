<?php 

// $con = new mysqli("sql100.infinityfree.com",'if0_40110377','MGnXj5FrMXYQtS','if0_40110377_db_pemilos2025');
$con = new mysqli("localhost",'root','','pemilos2025');
$passowrd = password_hash('123',PASSWORD_DEFAULT);
// var_dump($passowrd);
// mysqli_query($con,"INSERT INTO user SET username='ichsan',password='$passowrd',role='admin'")

?>