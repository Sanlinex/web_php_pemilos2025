<?php 

session_start();
require '../../config/koneksi.php';
// $_SESSION['role'] = 'admin';
if(isset($_SESSION['role'])){
    if(@$_SESSION['role'] === "panitia"){
        Header("Location: /vote/index.php");

    }

}else{
        Header("Location: /vote/index.php");

}


$suara = $con->query("SELECT sum(suara) AS suara FROM voted");
$suara = mysqli_fetch_assoc($suara);

$jumpas = $con->query("SELECT count(paslon_id) AS jumpas FROM paslon");
$jumpas = mysqli_fetch_assoc($jumpas);


$juara = $con->query("SELECT nama_paslon,sum(suara) AS jumlah_voted FROM voted INNER JOIN paslon ON paslon.paslon_id=voted.paslon_id GROUP BY paslon.paslon_id ORDER BY jumlah_voted DESC");
while($rows = mysqli_fetch_assoc($juara)){
    $row[] = $rows;
};


// unset($_SESSION['role']);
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
            <li class='active'><a href="/admin/dashboard/index.php">Dashboard</a></li>
            <li><a href="/admin/paslon/paslon.php">Calon</a></li>
            <li><a href="/admin/user/user.php">Users</a></li>

            <li><a href="../../logout.php">Logout</a></li>

        </ul>
    </div>



    <div class="wrapform">
              <div class="wraps3">
             <div class="wraps1">
                <p class='tit1'>Dashboard</p>
            <p>Admin \ <b>Dashboard</b></p>
            </div>
            
           </div>
        <div class="form2">
            <div class="wrapcard2">
                <div class="card4 blue">
                    <div class="wpss">
                        <p class='tit3'><?php if(empty($suara['suara'])){ ?>
                        	0
                            <?php } else { ?>
                            <?= $suara['suara'] ?>
                            
                            <?php } ?>
                        </p>
                    <p>Total Voting</p>
                    </div>
                    <i class="fa-solid fa-check-to-slot"></i>
                </div>
                <a href="../paslon/paslon.php">
                <div class="card4 green">
                    <div class="wpss">
                        <p class='tit3'><?php echo $jumpas['jumpas']?></p>
                    <p>Jumlah Paslon</p>
                    </div>
                   <i class="fa-solid fa-user-tie"></i>
                </div>
                </a>
            </div>
        </div>
        
      <div class="form1">
          <h4>Suara Paslon</h4>
           <table>
                <thead>
                    <tr>
                        <th>Juara</th>
                        <th>Paslon</th>
                        <th>Total Voting</th>
                      
                        <!-- <th>Misi</th>
                        <th>Jumlah Suara</th> -->
                        <!-- <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                 
                     <?php if(!empty($row)){?>

                     
<?php foreach($row as $i => $rows){ ?>
                         <tr>
                        <td>Juara <?= $i+1 ?></td>
                        <td><?= $rows['nama_paslon'] ?></td>
                        <td><?= $rows['jumlah_voted'] ?> Suara</td>
                          
                               
                          
                           
                        
                    </tr>
                     <?php } ?>
                     <?php }?>
                </tbody>
                
                
           </table>
          
            
                    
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

// echo $_SESSION['is_admin'];
// if(@!$_SESSION['is_admin'] == 'Y'){
//     header("Location: /vote/index.php");
// }
require '../../config/koneksi.php';

if(isset($_POST['add'])){
    $nama_paslon = $_POST['nama_paslon'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $slogan = $_POST['slogan'];

    $tmp_name = $_FILES['image']['tmp_name'];
    $namefile =  rand() . $_FILES['image']['name'];
    $destination ='../../image/' . $namefile;
    move_uploaded_file($tmp_name,$destination);
    mysqli_query($con, "INSERT INTO paslon SET nama_paslon='$nama_paslon', visi='$visi', misi='$misi',slogan='$slogan',image='$namefile'");
    Header('Location: paslon.php');
}

?>