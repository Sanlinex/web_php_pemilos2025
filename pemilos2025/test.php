<?php


require 'config/koneksi.php';

// for($set = 1; $set < 750;$set++){
//    $random = rand(1,750);
//     mysqli_query($con,"INSERT INTO user SET
//      username='$random',
//      password='1',
//      is_admin='Y'");
// }


$sp= '8238dafagedekec8347376il';
for($set = 0; $set < 750; $set++){
    $set1 = str_shuffle(minmax()). rand();
    echo $set1 . '<br>';
}






?>