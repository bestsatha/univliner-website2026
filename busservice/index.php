<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Bus Service - UnivLiner</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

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
        <h2 style="text-align:  center; color:#ff8c92; font-size: 48px; font-weight:700; font-family: 'Nixie One';">Bus Service</h2>

        <div class="container">
            <!-- Row 1 -->
            <h2 style=" color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Maps</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="news-card">
                        <a href="all-routes"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/RouteMapCG.png" alt="">
                            <h4 class="news-header"><a href="all-routes" style="color:#da5f79; font-weight: 550;">แผนที่รวมทุกเส้นทาง</a></h4>
                            <p class="news-detail">รวมแผนที่เส้นทางทุกสายเดินรถที่บริการโดย UnivLiner</p>
                    </div>
                </div>
                <h2 style=" color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Unit KS</h2>

                <div class="col-md-4">
                    <div class="news-card">
                        <a href="line1411"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/PromoMap-1411.png" alt="">
                            <h4 class="news-header"><a href="line1411" style="color:#da5f79; font-weight: 550;">สายที่ 1411</a></h4>
                            <p class="news-detail">ฮ่องฮี - ม.กาฬสินธุ์(นามน)
                                <br>Hong Hee - Kalasin U. (Namon)
                            </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="news-card">
                        <a href="line1414"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/PromoMap-1414.png" alt="">
                            <h4 class="news-header"><a href="line1414" style="color:#da5f79; font-weight: 550;">สายที่ 1414</a></h4>
                            <p class="news-detail">กาฬสินธุ์ - กุฉินารายณ์ - เขาวง (ทางด่วน)
                                <br>Kalasin - Kuchinarai - Khao Wong (Expressway)
                            </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card">
                        <a href="line4517"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/RouteDetail4517.png" alt="">
                            <h4 class="news-header"><a href="line4517" style="color:#da5f79; font-weight: 550;">สายที่ 4517</a></h4>
                            <p class="news-detail">ม.กาฬสินธุ์(นามน) - คำม่วง - บ.ดงสวนพัฒนา
                                <br>Kalasin U. (Namon) - Kham Muang - Ban Dongsuan Pattana
                            </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card">
                        <a href="line4600"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/RouteDetail4600.png" alt="">
                            <h4 class="news-header"><a href="line4600" style="color:#da5f79; font-weight: 550;">สายที่ 4600</a></h4>
                            <p class="news-detail">สมเด็จ - บ.หนองบัวใน
                                <br>Somdet - Ban Nong Buanai
                            </p>
                    </div>
                </div>


                <h2 style="color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Unit BK</h2>
                <div class="col-md-4">
                    <div class="news-card">
                        <a href="line45"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/RouteDetail45.png" alt="">
                            <h4 class="news-header"><a href="line45" style="color:#da5f79; font-weight: 550;">สายที่ ต.45</a></h4>
                            <p class="news-detail">ม.หอการค้าฯ - แยกรามคำแหง
                                <br>UTCC - Ramkhamhaeng Intersection
                            </p>
                    </div>
                </div>


                <h2 style=" color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Special Route</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="news-card">
                            <a href="univwin"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/1x1.png" alt="">
                                <h4 class="news-header"><a href="univwin" style="color:#da5f79; font-weight: 550;">Connector Line</a></h4>
                                <p class="news-detail">รถล่องเชื่อมต่อ กทม. - กาฬสินธุ์<br>เส้นทาง ARL มักกะสัน - ม.กาฬสินธุ์ (นามน)</p>
                        </div>
                    </div>


                    <!-- Row 1 -->
                    <h2 style=" color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Feeder</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="news-card">
                                <a href="univwin"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/univwin_promo.png" alt="">
                                    <h4 class="news-header"><a href="univwin" style="color:#da5f79; font-weight: 550;">UnivWin</a></h4>
                                    <p class="news-detail">บริการมอเตอร์ไซค์รับจ้างโดยทีมงาน UnivLiner</p>
                            </div>
                        </div>
                    </div>
                    <br><br>

                    <h2 style=" color:#ff8c92; font-size: 36px; font-weight:700; font-family: 'Nixie One';">Terminal</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="news-card">
                                <a href="busterminal"><img class="news-imgcover" src="<?= $baseURL4 ?>/image/png/univwin_promo.png" alt="">
                                    <h4 class="news-header"><a href="busterminal" style="color:#da5f79; font-weight: 550;">Bus Terminal</a></h4>
                                    <p class="news-detail">สถานีเดินรถต่างๆ ของ UnivLiner</p>
                            </div>
                        </div>
                    </div>
                    <br><br>
                </div>

    </main>

    <?php include("../menuweb/footer.php") ?>

    <script src="../main.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>