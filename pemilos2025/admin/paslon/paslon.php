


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

if(isset($_GET["search"])){
$search = $_GET["search"];
$res = mysqli_query($con,"SELECT * FROM paslon WHERE nama_paslon LIKE '%$search%'");
$paslon = $res->fetch_all(MYSQLI_ASSOC);
}else{
$res = mysqli_query($con,"SELECT * FROM paslon");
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
            <li class='active'><a href="/admin/paslon/paslon.php">Calon</a></li>
            <li><a href="/admin/user/user.php">Users</a></li>

            <li><a href="../../logout.php">Logout</a></li>

        </ul>
    </div>



    <div class="wrapform">
             <div class="wraps3">
             <div class="wraps1">
                <p class='tit1'>Paslon</p>
            <p>Admin \ Paslon</a></p>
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
                        <th>Paslon</th>
                        <th>Visi</th>
                        <th>Misi</th>
                        <th>Slogan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                  <?php foreach($paslon as $paslons) {?>
                      <tr>
                        <td><?= $paslons['nama_paslon'] ?></td>
                        <td><?= $paslons['visi'] ?></td>
                          <td class='misi'><pre><?= $paslons['misi'] ?></pre></td>
                        <td><?= $paslons['slogan'] ?></td>
                        <td >
                           <div class="wb">
                             <a href="/admin/paslon/edit.php?id=<?php echo $paslons['paslon_id'] ?>">
                                <button class='bedit b1' type='submit' name='edit'><i class="fa-solid fa-pen-to-square"></i></button>
                             </a>
                            <a href="/admin/paslon/delete.php?id=<?php echo $paslons['paslon_id'] ?>">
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


