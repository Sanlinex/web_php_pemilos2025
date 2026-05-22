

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

// $res = mysqli_query($con,"") 
if(isset($_POST['add'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($con,"INSERT INTO user SET username='$username',password='$password',role='$role'");
    header("Location: user.php");
    exit;

 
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
     
        <h5>General</h5>
      <ul>
            <li><a href="/admin/dashboard/index.php">Dashboard</a></li>
            <li><a href="/admin/paslon/paslon.php">Calon</a></li>
            <li class='active'><a href="/admin/user/user.php">Users</a></li>

            <li><a href="../../logout.php">Logout</a></li>

        </ul>
    </div>



    <div class="wrapform">
            <div class="wraps3">
             <div class="wraps1">
                <p class='tit1'>Add User</p>
            <p>Admin / <a href="user.php">User</a> / Add</p>
            </div>
           
           </div>
        <div class="form1">
            <form action="" method='post'>
                <ul>
                    <li>
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required>
                    </li>
                    <li>
                         <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </li>
                     <li>
                        <label for="role">Role</label>
                        <select name="role" id="role">
                            <option value="admin">Admin</option>
                            <option value="panitia">Panitia</option>
                        </select>
                     </li>
                     <li>
                         <div class="bwarp">
                            <button type='submit' class='badd' name='add'>Save</button>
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
    $namefile =  rand() . $_FILES['image']['name'];
    $destination ='../../image/' . $namefile;
    move_uploaded_file($tmp_name,$destination);
    mysqli_query($con, "INSERT INTO paslon SET nama_paslon='$nama_paslon', visi='$visi', misi='$misi',jumlah_suara=0,image='$namefile'");
    Header('Location: paslon.php');
}

?>