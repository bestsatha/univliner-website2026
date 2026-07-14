<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - UnivLiner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Favicons -->
    <link href="../menuweb/icon.png" rel="icon">
    <link href="menuweb/icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Athiti:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nixie+One&family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

</head>
<body>
    <?php include("../menuweb/navbar2.php") ?>
<br><br><br>
    <main class="main">
<div class="container">
        <br><br><center>
                <h2 style="text-align: center; color:#ff8c92; font-size: 36px; font-weight:700; font-family:'Nixie One';">GAMES</h2>
                <h4 style="color:#ff8c92; font-weight:500;">ตะลุยระบบขนส่งเมืองกาฬสินธุ์!</h4>
                 <h5>👇 เลือกเกมส์ที่ต้องการเล่นได้เลยชาวมอออ!</h5></center>

            <div class="row">
                <div class="col-md-4">
                    <div class="card" style="width: 100%; height: 100%; margin: 0.2rem">
                    <img src="<?=$baseURL4?>/image/png/16x9.png" class="card-img-top" alt="...">
                    <div class="card-body">
                    <h5 class="card-title">โบกรถซิ่ง/เคลียร์ทางรถราง</h5>
                    <p class="card-text">Create by Suchart Studio == Modify for Kalasin by UnivLiner</p>
                    <a href="buszing.php" class="btn btn-primary">Play Now!</a></div></div>
                </div>

                <div class="col-md-4">
                    <div class="card" style="width: 100%; height: 100%; margin: 0.2rem;">
                    <img src="<?=$baseURL4?>/image/png/wallpaper010569.png" class="card-img-top" alt="...">
                    <div class="card-body">
                    <h5 class="card-title">คุณเหมาะจะไปเดตกับใครใน UnivLiner ?</h5>
                    <p class="card-text">วาเลนไทน์นี้ เราชวนชาวมอมาทำควิซออกเดตกับสาวๆ UnivLiner เพราะเธอเป็นแฟนฉันแล้วรู้ตัวบ้างไหม แล้วเมื่อไหร่หนอฉันจะได้เป็นแฟนของเธอ? ❤️</p>
                    <a href="datemember.php" class="btn btn-primary">Play Now!</a></div></div>
                </div>

                <div class="col-md-4">
                    <div class="card" style="width: 100%; height: 100%; margin: 0.2rem">
                    <img src="<?=$baseURL4?>/image/png/16x9.png" class="card-img-top" alt="...">
                    <div class="card-body">
                    <h5 class="card-title">ทายเนื้อเพลง ALALA</h5>
                    <p class="card-text">ทดสอบความเป็น Baby A ของคุณ! อ่านท่อนเนื้อเพลงแล้วทายมาว่าเป็นเพลงอะไร</p>
                    <a href="lyrics.php" class="btn btn-primary">Play Now!</a></div></div>
                </div>

                <!-- <div class="col-md-4">
                    <div class="card" style="width: 100%; height: 100%; margin: 0.2rem">
                    <img src="<?=$baseURL4?>/image/png/16x9.png" class="card-img-top" alt="...">
                    <div class="card-body">
                    <h5 class="card-title">จัดอันดับเมมเบอร์ในใจคุณ</h5>
                    <p class="card-text">จัดอันดับเมมเบอร์ UnivLiner ในใจคุณ ด้วยระบบจับคู่สุ่มซ้าย-ขวา</p>
                    <a href="#" class="btn btn-primary">Play Now!</a></div></div>
                </div> -->
            </div>
        
        <br><br>
</div></main>




<?php include("../menuweb/footer.php") ?>
 
<script src="../main.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>