<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>ฺBus Tracking - UnivLiner</title>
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
<center><h2 style="text-align: center; color:#ff8c92; font-size: 36px; font-weight:700; 
font-family: 'Nixie One';">Bus Tracking</h2></center>
<h5>อยู่ระหว่าางการทดสอบระบบ เปิดใช้เร็วๆนี้ <br> Trial Run, Coming Soon.</h5></div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <div style="width: 100%; height: 0; padding-bottom: 56.25%; position: relative;">
    <iframe style="position: absolute; width: 100%; height: 100%"  width="100%" height="100vh" src="<?=$baseURL2?>/tracking" class="full-iframe" allowfullscreen></iframe>
  </div>
</main>



<?php include("../menuweb/footer.php") ?>
 
<script src="../main.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>