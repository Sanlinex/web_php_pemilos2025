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

if(isset($_GET['search'])){
  $search = $_GET['search'];
$res = mysqli_query($con,"SELECT * FROM user WHERE username LIKE '$search'");
$paslon = $res->fetch_all(MYSQLI_ASSOC);


}else{
    $res = mysqli_query($con,"SELECT * FROM user");
$paslon = $res->fetch_all(MYSQLI_ASSOC);


}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Calon</title>
    <link rel="stylesheet" href="../../style.css">
    <script src="https://kit.fontawesome.com/3f6b15dff5.js" crossorigin="anonymous"></script>

</head>
<body>
    <div class="navside">
        <div class="wp"><b class='pems'>SMK Yuppentek 2</b></div>
        <!-- <hr> -->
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
                <p class='tit1'>User</p>
            <p>Admin / User</p>
            </div>
            <div class="wraps2">
                <form action="">
                    <label for="search">Search</label>

                    <input type="text" name="search" id="search">
                    <button><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
           </div>

        <div class="form1">
           <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <!-- <th>Misi</th>
                        <th>Jumlah Suara</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                  <?php foreach($paslon as $paslons) {?>
                      <tr>
                        <td><?= $paslons['username'] ?></td>
                        <?php if($paslons['role'] =='admin'){?>
                            <td><div class='admin'>Administrator</div></td>
                            <?php }else{?>
                            <td><div class='Users'>Panitia</div></td>
                               
                            <?php }?>
                            <td >
                           <div class="wb">
                          
                            <a href="/admin/user/delete.php?id=<?php echo $paslons['user_id'] ?>">
                                <button class='bedit b2' type='submit' name='delete'><i class="fa-solid fa-trash"></i></button>
                            </a>
                           </div>
                        </td>
                        
                    </tr>
                    <?php } ?>
                </tbody>
                
                
           </table>
           <div class="bwarp"style='padding:10px 0;'>
            <a href="add.php" >
                        <button class='badd'>Add Manually+</button>
                    </a>
           </div>
            
                    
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


