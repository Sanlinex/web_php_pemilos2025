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
$id = $_GET['id'];
$res = mysqli_query($con,"SELECT * FROM paslon WHERE paslon_id=$id");
$paslon = mysqli_fetch_assoc($res);


if(isset($_POST['edit'])){
    // var_dump($_POST);
    $id = $_GET['id'];
    
    $tmp_name = $_FILES['image']['tmp_name'];
    $namefile = rand() . $_FILES['image']['name'];
    $destination ='../../image/'. $namefile;
    $old = $_POST['old'];
    $nama_paslon = $_POST['nama_paslon'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $slogan = $_POST['slogan'];

 
    if(empty($tmp_name)){
        $namefile = $old;

    }else{
      
        move_uploaded_file($tmp_name,$destination);
    }
    mysqli_query($con,"UPDATE paslon SET nama_paslon='$nama_paslon', visi='$visi', misi='$misi',slogan='$slogan',image='$namefile' WHERE paslon_id=$id");
    Header("Location: paslon.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Calon</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div class="navside">
        <div class="wp"><b class='pems'>SMK Yuppentek 2</b></div>
        <!-- <hr> -->
        <h5>General</h5>
    <ul>
            <li><a href="/admin/dashboard/index.php">Dashboard</a></li>
            <li class='active'><a href="/admin/paslon/paslon.php">Calon</a></li>
            <li><a href="/admin/user/user.php">Users</a></li>
           

            <li><a href="../../logout.php">Logout</a></li>

        </ul>
    </div>



    <div class="wrapform">
             <div class="wraps3">
             <div class="wraps1">
                <p class='tit1'>Edit Paslon</p>
            <p>Admin \ <a href="paslon.php">Paslon</a> \ Edit</p>
            </div>
            
           </div>
        <div class="form1">
            <form action="" method='post' enctype='multipart/form-data'>
                <ul>
                    <li>
                        <label for="nama_paslon">Nama Paslon</label>
                        <input type="text" name="nama_paslon" value='<?= $paslon['nama_paslon'] ?>' id="nama_paslon">
                    </li>
                    <li>
                         <label for="visi">Visi</label>
                        <input type="text" value='<?= $paslon['visi'] ?>' name="visi" id="visi">
                    </li>
                     <li>
                         <label for="slogan">Slogan</label>
                        <input type="text" value='<?= $paslon['slogan'] ?>' name="slogan" id="slogan">
                    </li>
                     <li>
                         <label for="misi">Misi</label>
                         <textarea name="misi" id="misi"><?= $paslon['misi'] ?></textarea>
                    </li>
                    <li>
                        <img src="../../image/<?= $paslon['image'] ?>" class='ed' alt="">
                        <input type="hidden" value='<?= $paslon['image'] ?>' name='old'>
                    </li>
                     <li>
                         <label for="image">Image</label>
                        <input type="file" name="image" id="image">
                    </li>
                     <li>
                         <div class="bwarp">
                            <button type='submit' class='badd' name='edit'>Save</button>
                         </div>
                    </li>
                    
                </ul>
            </form>
        </div>
    </div>




 

    <script>
           let wp = document.querySelector('.wp');
    let pems = document.querySelector('.pems');
    let navside = document.querySelector('.navside');


    wp.addEventListener('click',()=>{
        navside.classList.toggle('active');
        
    })
    </script>
</body>
</html>



<?php
require '../../config/koneksi.php';

if(isset($_POST['add'])){
    $nama_paslon = $_POST['nama_paslon'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $destination ='../../image/'. rand() . $_FILES['image']['name'];
    move_uploaded_file($tmp_name,$destination);
    mysqli_query($con, "INSERT INTO paslon SET nama_paslon='$nama_paslon', visi='$visi', misi='$misi',jumlah_suara=0,image='$destination'");
    Header('Location: paslon.php');
}

?>