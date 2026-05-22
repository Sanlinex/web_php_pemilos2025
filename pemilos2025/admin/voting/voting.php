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

$res = mysqli_query($con,"SELECT * FROM voting");
$token = $res->fetch_all(MYSQLI_ASSOC);


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Calon</title>
    <script src="https://kit.fontawesome.com/3f6b15dff5.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div class="navside">
        <div class="wp"><b class='pems'>SMK Yuppentek 2</b></div>
        <!-- <hr> -->
        <h5>General</h5>
 <ul>
            <li><a href="">Dashboard</a></li>
            <li><a href="/admin/paslon/paslon.php">Calon</a></li>
            <li><a href="/admin/user/user.php">Users</a></li>
            <li><a href="/admin/voting/voting.php">Voting</a></li>

            <li><a href="../../logout.php">Logout</a></li>

        </ul>
    </div>



    <div class="wrapform">
            <h2>Token</h2>
        <div class="form1">
           <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Token</th>
                        <th>Status</th>
                   
                    </tr>
                </thead>
                <tbody>
                  <?php foreach($token as $i => $tokens) {?>
                      <tr>
                         <td><?php echo $i + 1 ?></td>
                        <td><?= $tokens['token_id'] ?></td>
                        <?php if($tokens['status'] === 'voted'){ ?>
                            <td><div class='voted'>
                                Voted
                            </div></td>
                            <?php }else{ ?>
                            <td><div class='unvoted'>
                                Unvoted
                            </div></td>
                                <?php } ?>
                       
                        
                       
                          
                        
                    </tr>
                    <?php } ?>
                </tbody>
                
                
           </table>
           <div class="bwarp"style='padding:10px 0;'>
           
                               <div class="wb">
                              <a href="delete.php?delete=delete">
                                <button class='men sred' type='submit' name='delete'><i class="fa-solid fa-trash"></i></button>
                            </a>
                           </div>
                           <div class="wb">
                             <form action="add.php" method='post'>
                                <input type="number" name="jumlah" id="jumlah">
                                <button class='men sblue' type='submit' name='add'><i class="fa-solid fa-plus"></i></button>
                             </form>
                           
                           </div>
                     
        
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


