<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UnivLiner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Favicons -->
  <link href="menuweb/icon.png" rel="icon">
  <link href="menuweb/icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Athiti:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nixie+One&family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

</head>
<body>
<?php include("menuweb/navbar.php") ?>
    <main class="hero-section">
        <div class="image-container">
            <img src="<?=$baseURL4?>/image/png/cover-030769.png" alt="ALALA_BothHands" class="hero-image">
        </div>
<br><br>
  </main>
<section id="watchnow" class="watchnow">
<div class="container">
  <h2 style="text-align: center; color:#ff8c92; font-size: 36px; font-weight:600; font-family:'Nixie One';">WATCH NOW!</h2> <br>
    <div class="row">
      <div class="col-md-6">  <!-- ขนาดเดิม 470X260 -->
        <iframe width="100%" height="350" src="https://www.youtube.com/embed/LVJ8ApVGMU4?si=eCBqxF4aSUpIEaba" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="col-md-6">
          <iframe width="100%" height="350" src="https://www.youtube.com/embed/LVpRN6wP-Jo?si=OI4FsSTBWTohOJnf" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>  </center>
      </div>
    </div>

<br><br>  
</div>

</section>



<?php include("menuweb/footer.php") ?>
 
<script src="main.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>