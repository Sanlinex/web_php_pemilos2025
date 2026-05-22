<?php
session_start();
//var_dump($load === 1 ? '' :'disabled');
//var_dump($load);
$load = 1;
// unset($_SESSION['message']);
require '../config/koneksi.php';
$res = mysqli_query($con,"SELECT * FROM paslon");
$paslon = $res->fetch_all(MYSQLI_ASSOC);


// unset($_SESSION['is_admin']);
$res1 = mysqli_query($con,"SELECT nama_paslon,image,voted.paslon_id,sum(suara) as suara from voted inner join paslon on paslon.paslon_id=voted.paslon_id group by voted.paslon_id order by suara DESC");
$paslon1 = $res1->fetch_all(MYSQLI_ASSOC);
// var_dump($paslon1);



if(isset($_POST['plus'])){
     
  
    $paslon_id = $_POST['id'];
    mysqli_query($con,"INSERT INTO voted SET paslon_id=$paslon_id, suara=1");
   if(mysqli_affected_rows($con) > 0){
     $_SESSION['message'] = true;
         echo "<script>
     document.location.href = 'index.php';
     </script>";
          

      exit();

   }else{
     echo "<script>
     alert('Voting Non Valid');
     document.location.href = 'index.php';
     </script>";
   }
}

// if(isset($_POST['plus'])){
//     $id = $_POST['id'];
//     $token_id = $_POST['token_id'];
//     echo $token_id; 
//     $res = mysqli_query($con,"SELECT * FROM voting WHERE token_id='$token_id'");
//     if($res->num_rows > 0){
//        $rep = mysqli_fetch_assoc($res);
//        if($rep['status'] === "voted"){
//             echo "<script>
//         alert('Token Anda Sudah Terpakai!');
//         document.location.href = 'index.php';
//         </script>";
//         exit;
//        }else{
//         $res = mysqli_query($con,"UPDATE voting SET status='voted' WHERE token_id='$token_id'");
//         mysqli_query($con,"UPDATE paslon SET jumlah_suara=jumlah_suara + 1 WHERE paslon_id=$id");
//         $_SESSION['message'] = 'Pemilihan Berhasil';
//         echo "<script>
//         alert('Tonight');
//         </script>";
//         Header("Location: index.php");
//         exit;
//        }
//     }
//       echo "<script>
//         alert('Token Yang Anda Masukan Salah');
//         </script>";
//         Header("Location: index.php");
//         exit;
    
// }

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEMILOS - Pemilihan Ketua OSIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
  <?php if(@$_SESSION['message']){?>

        
   
    <div class="alert-overlay active" id="alertOverlay">
        <div class="alert-box">
            <div class="alert-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="alert-title">Berhasil Voted!</h2>
            <p class="alert-message">Terima kasih telah menggunakan hak suara Anda. Suara Anda telah tercatat dengan aman.</p>
            
            <div class="timer-container">
                <span class="timer-label">Alert akan tertutup dalam:</span>
                <div class="timer" id="timer">5</div>
            </div>
            
            <div class="alert-note">
                <i class="fas fa-info-circle"></i> Anda tidak dapat berinteraksi dengan halaman ini selama alert aktif.
            </div>
        </div>
    </div>

<script>
     function showVotingAlert() {
            const alertOverlay = document.getElementById('alertOverlay');
            alertOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            let countdown = 3;
            const timerElement = document.getElementById('timer');
            timerElement.textContent = countdown;
            const timer = setInterval(function() {
                countdown--;
                timerElement.textContent = countdown;
                if (countdown <= 0) {
                    clearInterval(timer);
                    alertOverlay.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            }, 1000);
        }


        showVotingAlert();
</script>


    <?php } ?>

       


    
    


    <header>
        <div class="container">
            <h1><i class="fas fa-vote-yea"></i> PEMILOS 2025</h1>
            <p class='set1'>Pemilihan Ketua OSIS Periode 2025/2026</p>
        </div>
    </header>
   
     <div class="wrapborder">
        <div>
        <img src="../image/WhatsApp Image 2025-10-17 at 08.39.02_b6251dfe.jpg" alt="">
        </div>
         <div >
        <img src="../image/WhatsApp Image 2025-10-13 at 23.10.24_79f7c8f8.jpg" alt="">
        </div>
         <div >
        <img src="../image/WhatsApp Image 2025-10-13 at 23.10.24_df709779.jpg" alt="">
        </div>
     </div>
    <div class="container">
        <section class="intro">
            <h2>Pilih Calon Ketua OSIS Favoritmu</h2>
            <p>Pemilihan Ketua OSIS periode 2025-2026 telah dibuka. Setiap suara sangat berarti untuk menentukan masa depan organisasi siswa di sekolah kita. Bacalah visi dan misi masing-masing kandidat dengan seksama sebelum menentukan pilihan.</p>
        </section>
        
        <div class="navigation">
            <button class="nav-btn active" data-page="voting">
                <i class="fas fa-vote-yea"></i> Voting
            </button>
            <button class="nav-btn" data-page="ranking">
                <i class="fas fa-trophy"></i> Ranking
            </button>
            
        </div>
        
      
     
        <div id="voting" class="page active">
            <section class="candidates">
        
             
                 <?php foreach($paslon as $i => $paslons) {?>
                    <div class="candidate-card">
                    <div class="candidate-img" style="background-image:url('../image/<?= $paslons['image'] ?>');">
                        <div class="candidate-number"><?= $i+1 ?></div>
                       
                    </div>
                    <div class="candidate-info">
                       <div class="wraps">
                         <h3 class="candidate-name">Paslon <?= $i+1 ?></h3>
                        <p class="candidate-class"><?= $paslons['nama_paslon'] ?></p>
                       </div>
                        
                        <div class="vision-mission">
                            <h4><i class="fas fa-eye"></i> Visi</h4>
                            <p><?= $paslons['visi'] ?></p>
                            
                            <h4><i class="fas fa-bullseye"></i> Misi</h4>
                           <p><pre><?= $paslons['misi'] ?></pre></p>
                        </div>
                        
                       <div class="wraps">
                         <p class="candidate-quote"><?= $paslons['slogan'] ?></p>
                         <?php if(isset($_SESSION['role'])){ ?>
                            <button class="btn btn-vote" data-candidate="<?= $paslons['nama_paslon'] ?>" data-id="<?= $paslons['paslon_id']?>">Pilih Paslon <?= $i+1 ?></button>

                        <?php } ?>
                       </div>
                    </div>
                </div>
                    <?php }?>
                    
                
            </section>
        </div>
        
  
        <div id="ranking" class="page">
            <section class="ranking-container">
                <div class="ranking-header">
                    <h2 class="ranking-title"><i class="fas fa-trophy"></i> Peringkat Kandidat</h2>
                    <div class="ranking-info">
                        <p>Berdasarkan jumlah suara yang terkumpul</p>
                    </div>
                </div>
                
                <div class="ranking-list">
                    <?php foreach($paslon1 as $i => $paslons1){?>
                    <div class="fst<?=$i+1?>">
                        <i class="fa-solid fa-medal fa-2xl t<?=$i+1?>"></i>
                        <div class="l1">
                            <h3 class="candidate-name">Peringkat <?=$i+1?></h3>
                        <p class="candidate-class"> <?=$paslons1['nama_paslon']?></p>
                            
                            <h4>Jumlah Suara : <?=$paslons1['suara']?> </h4>
                            
                            <div class="per">
                                <div class="percen<?=$i+1?>" style='width:<?= round(($paslons1['suara'] / 700) * 100) ?>%'></div>
                                <h3><?= round(($paslons1['suara'] / 700) * 100) ?>%</h3>

                            </div>
                        </div>
                        <div class="r1">

                        </div>
                    </div>
                        <?php } ?>
                </div>
            </section>
        </div>
        
    
        <div id="results" class="page">
            <section class="results">
                <h2>Hasil Sementara</h2>
                <div id="results-container">
                  
                </div>
            </section>
        </div>
    </div>
    
   
    <div class="modal" id="confirmationModal">
        <div class="modal-content">
            <h3>Konfirmasi Pilihan</h3>
            <p>Anda akan memilih <strong id="selectedCandidate"></strong> sebagai Ketua OSIS.</p>
            <p>Apakah Anda yakin dengan pilihan ini?</p>
          <form action="" method='post'>
             <!-- <label for="token_id">Token ID</label>
                    <input type="text" name='token_id' id='token_id'> -->
            <div class="modal-buttons">
                
                    <input type="hidden" name="id" id="idhidden">
                   
                    <button class="btn btn-confirm" id="confirmVote" name='plus'>Ya, Saya Yakin</button>
                
                <div class="btn btn-cancel" id="cancelVote">Batal</div>
            </div>
            </form>

        </div>
    </div>
    
  
    <div class="modal" id="thankYouModal">
        <div class="modal-content">
            <h3>Terima Kasih!</h3>
            <p>Suara Anda telah tercatat. Partisipasi Anda sangat berarti untuk kemajuan OSIS sekolah kita.</p>
            <button class="btn" id="closeThankYou">Tutup</button>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2025 Panitia Pemilihan Ketua OSIS SMK Yuppentek 2 Curug.</p>
                <div class="social-icons">
                    <a href="https://www.instagram.com/smkyuppentek2official?igsh=MTRldHlscmpjYXU5eQ=="><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/share/1GzYCwCKb9/"><i class="fab fa-facebook"></i></a>
                    <a href="https://youtube.com/@smkyuppentek-2official537?si=MmlVAa9EprfkEKQW"><i class="fab fa-youtube"></i></a>
                    <?php if(@$_SESSION['role']){ ?>
                    <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>
                   <?php } ?>
                </div>
            </div>
        </div>
    
    
    </footer>
    




       



    <script>
     
     
        let hasVoted = localStorage.getItem('hasVoted') === 'true';
        
       
        const voteButtons = document.querySelectorAll('.btn-vote');
        const confirmationModal = document.getElementById('confirmationModal');
        const thankYouModal = document.getElementById('thankYouModal');
        const selectedCandidateElement = document.getElementById('selectedCandidate');
        const confirmVoteButton = document.getElementById('confirmVote');
        const cancelVoteButton = document.getElementById('cancelVote');
        const closeThankYouButton = document.getElementById('closeThankYou');
        const resultsContainer = document.getElementById('results-container');
        const rankingList = document.getElementById('ranking-list');
        const navButtons = document.querySelectorAll('.nav-btn');
        const pages = document.querySelectorAll('.page');
        
     


              let wa1 = document.querySelector('.wa1');
             
                setTimeout(() => {
                wa1.classList.toggle('active');
                }, 1000);

        let selectedCandidate = null;
        
       
    
        
         function hideAlert() {
            const overlay = document.getElementById('alertOverlay');
            overlay.classList.remove('active');
        }
           document.addEventListener('keydown', function(e) {
            if (e.key === 'F11') {
                e.preventDefault();
                toggleFullscreen();
            }
            
            // ESC juga bisa untuk keluar fullscreen
            if (e.key === 'Escape') {
                closeFullscreen();
            }
        });
                function openFullscreen() {
            const elem = document.documentElement;
            
            if (elem.requestFullscreen) {
                elem.requestFullscreen();
            } else if (elem.webkitRequestFullscreen) {
                elem.webkitRequestFullscreen();
            } else if (elem.msRequestFullscreen) {
                elem.msRequestFullscreen();
            } else if (elem.mozRequestFullScreen) { 
                elem.mozRequestFullScreen();
            }
        }
              function closeFullscreen() {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) { 
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { 
                document.msExitFullscreen();
            } else if (document.mozCancelFullScreen) { 
                document.mozCancelFullScreen();
            }
        }
        openFullscreen();

           function toggleFullscreen() {
            if (!document.fullscreenElement) {
                openFullscreen();
            } else {
                closeFullscreen();
            }
        }
     
   
        voteButtons.forEach(button => {
            
            button.addEventListener('click', function() {
                
                if (hasVoted) {
                    alert('Anda sudah melakukan voting. Setiap siswa hanya boleh memilih sekali.');
                    return;
                }
                
                selectedCandidate = this.getAttribute('data-candidate');
                 let id = this.getAttribute('data-id');
                 let idhidden = document.getElementById('idhidden');

                 idhidden.value = id;
               
                selectedCandidateElement.textContent = selectedCandidate;
                confirmationModal.style.display = 'flex';
            });
        });
        
     confirmVoteButton.addEventListener('click', function() {
           voteButtons.forEach(btn =>{
                  btn.disabled = true;
         });	
       
                confirmationModal.style.display = 'none';
         
         
     })
        confirmVoteButton.addEventListener('click', function() {
            
           
            const candidateIndex = candidates.findIndex(c => c.name === selectedCandidate);
            if (candidateIndex !== -1) {
                console.log("dwdw");
                confirmationModal.style.display = 'none';
                
                candidates[candidateIndex].votes++;
             
                localStorage.setItem('candidates', JSON.stringify(candidates));
                localStorage.setItem('hasVoted', 'true');
                hasVoted = true;
               
                voteButtons.forEach(button => {
                    button.disabled = true;
                    button.textContent = 'Sudah Memilih';
                });
                
           
                console.log("dwdw");
                
              
                updateResults();
                updateRanking();
            }
        });
        
  
        cancelVoteButton.addEventListener('click', function() {
            confirmationModal.style.display = 'none';
            selectedCandidate = null;
        });
        
   
        closeThankYouButton.addEventListener('click', function() {
            thankYouModal.style.display = 'none';
        });
        
      
        navButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetPage = this.getAttribute('data-page');
                
           
                navButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
               
                pages.forEach(page => {
                    page.classList.remove('active');
                    if (page.id === targetPage) {
                        page.classList.add('active');
                    }
                });
                
              
            });
        });
        
    
        if (hasVoted) {
            voteButtons.forEach(button => {
                button.disabled = true;
                button.textContent = 'Sudah Memilih';
            });
        }
        
     
        updateResults();
        updateRanking();
        
     
        document.querySelectorAll('.mission-list').forEach(list => {
          
            if (list.children.length > 4) {
                list.classList.add('collapsed');
                
                const expandBtn = document.createElement('button');
                expandBtn.className = 'expand-btn';
                expandBtn.innerHTML = '<i class="fas fa-chevron-down"></i> Lihat Selengkapnya';
                
                expandBtn.addEventListener('click', function() {
                    list.classList.toggle('collapsed');
                    if (list.classList.contains('collapsed')) {
                        expandBtn.innerHTML = '<i class="fas fa-chevron-down"></i> Lihat Selengkapnya';
                    } else {
                        expandBtn.innerHTML = '<i class="fas fa-chevron-up"></i> Lihat Lebih Sedikit';
                    }
                });
                
                list.parentNode.insertBefore(expandBtn, list.nextSibling);
            }
        });

   
    </script>
   <?php unset($_SESSION['message'])?>

</body>
</html>