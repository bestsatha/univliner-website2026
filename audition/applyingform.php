<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>สมัครเป็นพนักงานขับรถโดยสาร (Member) - UnivLiner</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../assets/img/icon.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Athiti:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nixie+One&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: QuickStart
  * Template URL: https://bootstrapmade.com/quickstart-bootstrap-startup-website-template/
  * Updated: May 04 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>


<body>
<?php include("../menuweb/navbar.php") ?>
<br><br><br><br><br>
  <main class="main">
    <h3><center>สมัครเป็นพนักงานขับรถโดยสาร (Member)</center></h3>
  <div class="container"><!-- BEGIN WAYBACK TOOLBAR INSERT -->
<!-- END WAYBACK TOOLBAR INSERT -->
 <h5>
<div id="loading-overlay" style="display: none;">
    <div class="lds-roller">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>
<div id="app">
    <div id="logo"><img src="#" alt=""></div>
    <!--    <h1>Dreamers Thailand</h1>-->

    <div id="register-success" style="text-align: center;display: none">
        <h1 style="color: #5ec097">Thank you</h1>
        <h2 style="color: #5ec097">Successfully registered</h2>

    </div>
    <form method="post" action="apply_insert.php" enctype="multipart/form-data" id="register-form">
        <div class="form-group">
            <label for="first_name" class="col-form-label">ชื่อ-สกุล / Name-Last name<span class="text-danger">*</span></label>
            <input id="first_name" name="first_name" placeholder="First Name" maxlength="100" type="text" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="nick_name" class="col-form-label">ชื่อเล่น / Nickname<span class="text-danger">*</span></label>
            <input id="nick_name" name="nick_name" placeholder="Nick Name" maxlength="100" type="text" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="birth" class="col-form-label">วัน/เดือน/ปี เกิด(ปี ค.ศ.) / Date of Birth<span class="text-danger">*</span></label>
            <input id="birth" name="birth" placeholder="dd/mm/yyyy" type="text" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="home_town" class="col-form-label">ที่อยู่ปัจจุบัน / Address<span class="text-danger">*</span></label>
            <input id="home_town" name="home_town" placeholder="Home town" type="text" maxlength="150" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="email" class="col-form-label">Email<span class="text-danger">*</span></label>
            <input id="email" name="email" placeholder="Email" type="email" maxlength="150" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="mobile" class="col-form-label">เบอร์โทรศัพท์มือถือ / Phone Number<span class="text-danger">*</span></label>
            <input id="mobile" name="mobile" placeholder="Phone number" maxlength="10" type="tel" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="facebook" class="col-form-label">Facebook<span class="text-danger">*</span></label>
            <input id="facebook" name="facebook" placeholder="https://www.facebook.com/..." type="url" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="instagram" class="col-form-label">Instagram<span class="text-danger">*</span></label>
            <input id="instagram" name="instagram" placeholder="@username" type="text" class="form-control" required="required">
        </div>
        <br>
        <div class="form-group">
            <label for="tiktok" class="col-form-label">Tiktok</label>
            <input id="tiktok" name="tiktok" placeholder="@username" type="text" class="form-control">
        <br>
        <div class="form-group">
            <label for="question" class="col-form-label">ทำไมถึงอยากเป็นพขร. (Member) กับทาง UnivLiner<span class="text-danger">*</span></label>
            <textarea id="question" name="question" required="required" class="form-control"></textarea>
        </div>
        <br>
        <div class="form-group">
            <label for="question" class="col-form-label">เคย Audition หรือเคยเป็นสมาชิกวงไอดอล หรือเคยมีผลงานใดมาบ้าง ?<span class="text-danger">*</span></label>
            <textarea id="question" name="question" required="required" class="form-control"></textarea>
        </div>
        <br>
        <div class="form-group">
            <label for="question" class="col-form-label">จุดเด่นของตัวเอง<span class="text-danger">*</span></label>
            <textarea id="question" name="question" required="required" class="form-control"></textarea>
        </div>
        <br>
        <div class="form-group">
            <label for="question" class="col-form-label">คิดว่าตัวเองเป็นคนยังไง และ นิสัยส่วนตัว<span class="text-danger">*</span></label>
            <textarea id="question" name="question" required="required" class="form-control"></textarea>
        </div>
        <br>
        <div class="form-group">
            <label class="col-form-label">อัพโหลดรูปถ่ายครึ่งตัว หน้าตรง (งดเว้นการแต่งหน้า และไม่ใช้ฟิลเตอร์ในการถ่ายรูป)<span class="text-danger">*</span><br></label>
            <div>
                <div class="custom-upload">
                    <label for="pic_1">
                        <i class="fa fa-plus"></i>
                        <span>Photo</span>
                        <input type="file" name="pic_1" id="pic_1" accept=".jpg,.png,.heic" required="">
                    </label>
                </div>
            </div>
        </div>
        <br>
        <div class="form-group">
            <label class="col-form-label">อัพโหลดรูปถ่ายเต็มตัว หน้าตรง (งดเว้นการแต่งหน้า และไม่ใช้ฟิลเตอร์ในการถ่ายรูป)<span class="text-danger">*</span><br></label>
            <div>
                <div class="custom-upload">
                    <label for="pic_1">
                        <i class="fa fa-plus"></i>
                        <span>Photo</span>
                        <input type="file" name="pic_1" id="pic_1" accept=".jpg,.png,.heic" required="">
                    </label>
                </div>
            </div>
        </div>
        <br>
        <div class="form-group">
            <label class="col-form-label">อัพโหลดไฟล์ คลิปแนะนำตัวเองไม่เกิน 2 นาที (สามารถแต่งหน้าได้)
                <br>โดยให้ zip file เพื่อทำการอัพโหลด<span class="text-danger">*</span>
                <br><a href="https://youtu.be/kUKTypTsHYE?si=EDLVWuMIwqlPRHAf" style="color: #000000;">ตัวอย่างวิดีโอการแนะนำตัว</a></label>
            <div>
                <div class="custom-upload">
                    <label for="pic_1">
                        <i class="fa fa-plus"></i>
                        <span>Video</span>
                        <input type="file" name="pic_1" id="pic_1" accept=".zip,.rar" required="">
                    </label>
                </div>
            </div>
        </div>
        <br>
        <div class="form-group">
            <label class="col-form-label">อัพโหลดไฟล์ แสดงความสามารถโดยเป็นการร้องเพลง หรือเต้นอย่างใดอย่างหนึ่ง และความสามารถพิเศษที่อยากนำเสนออีกหนึ่งอย่าง ไม่เกิน 5 นาที (สามารถแต่งหน้าได้)
            <br>โดยให้ zip file เพื่อทำการอัพโหลด<span class="text-danger">*</span>
                <br><a href="https://youtu.be/ztSTTP6IzEI?si=f_rGNTSLGdyPK8dp" style="color: #000000;">ตัวอย่างวิดีโอการเต้น</a></label>
            <div>
                <div class="custom-upload">
                    <label for="pic_1">
                        <i class="fa fa-plus"></i>
                        <span>Video</span>
                        <input type="file" name="pic_1" id="pic_1" accept=".zip,.rar" required="">
                    </label>
                </div>
            </div>
        </div>
        <br>
        <div class="form-group">
            <label class="col-form-label">ใส่ลิ้งค์วิดีโอที่นี่ตรงนี้ ในกรณีอัพวิดีโอตามด้านบนไม่ได้</label>
            <input name="video[]" placeholder="Link video 1" type="url" class="form-control" required="">
        </div>
        <br>
        <div class="form-group">
            <div style="text-align: center; margin-top: 30px">
                <button name="submit" type="submit" class="btn btn-success" style=" background: #5ec097;">CONFIRM REGISTER
                </button>
            </div>
        </div>
        <br>
    </form>
</div>
<script src="https://web.archive.org/web/20230222150743js_/https://code.jquery.com/jquery-3.6.3.min.js" integrity="" crossorigin="anonymous"></script>
<script src="https://web.archive.org/web/20230222150743js_/https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/web/20230222150743js_/https://dreamersthailand.one.in.th/jquery.form.min.js"></script>
<script src="/web/20230222150743js_/https://dreamersthailand.one.in.th/vanilla-masker.js"></script>
<script>


    $(document).ready(function () {
        // $('#mobile').formatter({
        //     'pattern': '{{9999999999}}'
        // });
        var birth = document.getElementById('birth')
        VMasker(birth).maskPattern("99/99/9999");

        var mobile = document.getElementById('mobile')
        VMasker(mobile).maskPattern("0999999999");
        var options = {
            beforeSubmit: showRequest,
            success: showResponse,
            error: showError
        };
        $('#register-form').ajaxForm(options);
        $('#loading-overlay').fadeOut(200)

        $('input[type="file"]').change(function () {
            let _this = $(this)
            var filePath = _this.val();

            // Allowing file type
            var allowedExtensions =
                /(\.jpg|\.jpeg|\.png|\.heic)$/i;

            if (!allowedExtensions.exec(filePath)) {
                Swal.fire(
                    'Invalid file type!',
                    'Support .jpg, .png, .heic Maximum 10 MB',
                    'info'
                )
                _this.val('')
                return false;
            } else {

                // Image preview
                if (_this.prop('files') && _this.prop('files')[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        _this.parent().find('i').remove()
                        _this.parent().find('span').remove()
                        _this.parent().prepend('<img src="' + e.target.result
                            + '" style="width: 100%;height: auto"/>')
                    };

                    reader.readAsDataURL(_this.prop('files')[0]);
                }
            }
        })
    });

    // pre-submit callback
    function showRequest(formData, jqForm, options) {
        options.headers = {'Authorization': 'Bearer ' + $('#token').val()}
        $('#loading-overlay').show()
        return true;
    }

    function showResponse(responseText, statusText, xhr, $form) {
        if(responseText.status==='success') {
            $('#loading-overlay').hide()
            $('#register-success').show()
            $('#register-form').remove()
        }else{
            Swal.fire({
                title: 'Can\'t registered.',
                icon: 'error',
                html: 'Some thing wen wrong!',
            })
        }
    }

    function showError(responseText, statusText) {
        if (responseText.status === 422) {
            let html = '';
            for (let i in responseText.responseJSON.errors) {
                html += responseText.responseJSON.errors[i] + '<br>';
            }
            Swal.fire({
                title: 'incomplete information',
                icon: 'info',
                html: html,
            })

        } else if (responseText.status === 403) {
            Swal.fire(
                'cannot process!',
                responseText.message,
                'info'
            )
        } else {
            Swal.fire(
                'Error!',
                'There was an error registering.',
                'error'
            )
        }
        $('#loading-overlay').fadeOut(200)

    }

</script>


</h5>
</div>
    
  </main>

  <?php include("../menuweb/footer.php") ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../assets/js/main.js"></script>

</body>

</html>