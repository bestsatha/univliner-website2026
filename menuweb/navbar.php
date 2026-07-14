<?php
$baseURL="http://localhost/univliner";
$baseURL2="http://localhost/univliner_tms";
$baseURL3="http://localhost/univliner_events";
$baseURL4="http://localhost/univliner_media";
$baseURL5="http://localhost/univliner_kbm";
$baseURL6="http://localhost/univliner_ksutour";
?>

<nav class="navbar">
    <div class="logo">
        <a href="<?=$baseURL?>/" class="logomenu  d-flex align-items-center me-auto">
        <img src="<?=$baseURL4?>/image/png/Logo2026whiteborder2.png" width="170%" alt="UnivLiner">
      </a></div>
    <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>
</nav>

<?php include("navdetail.php") ?>