<?php 
    // --- Bagian 1: Inisialisasi PHP dan Logika Backend ---
    session_start();
    require 'function/dbc.php';
    require 'function/query.php';

    // Logika Maintenance
    $query_data_maintenance = "SELECT status FROM maintenance";
    $data_maintenance = query($query_data_maintenance);

    if ($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"])) {
        header("Location: maintenance_page");
        exit;
    }
    
    $revenue = 2; // Variabel yang kurang jelas kegunaannya
    $content_index = 0;

    // Link Assets
    $footer_image_social_link = "img/footer/social/";
    $footer_image_app_link = "img/footer/app/";
    $loading_link = "img/loading/";
    $ads_link = "img/iklan/";
    $navigasi_logo = "img/";
    $logo_link = "";
    $menu = "navbar";

    // Konten
    $side_menu_category = 'contact-us';

    $query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";
    $params = array("s" , $side_menu_category);
    $content_title = queryReadAll($query_content_title, $params);

    // Error Handling: Redirect jika konten tidak ditemukan
    if (empty($content_title)) {
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
        header("Location: ". $protocol ."://".$_SERVER['HTTP_HOST']."/error") ;
        exit;
    }
?>

<?php include 'template_header.php' ?>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/web/sidebar.css">
    <link rel="stylesheet" href="css/web/navigation.css">
    <link rel="stylesheet" href="css/web/footer.css">
    <link rel="stylesheet" href="css/web/index.css">
    <link rel="stylesheet" href="css/web/table.css">
    <link rel="stylesheet" href="css/web/overlay-image.css">
    <link rel="stylesheet" href="css/web/loading.css">
    <link rel="stylesheet" href="css/web/iklan.css">
    <link rel="stylesheet" href="css/web/contact-us-custom.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            background: black;
        }

        .bg-aurora {
            position: fixed;
            inset: 0;
            z-index: -1;
            /* Pastikan background gradient dan animasi ditaruh di contact-us-custom.css */
            /* Dihilangkan dari sini untuk kerapian */
        }
/* --- Global Reset dan Background Aurora --- */
.bg-aurora {
    position: fixed;
    inset: 0;
    z-index: -1;
    /* Glow kiri memanjang */
    background: radial-gradient(1000px 400px at 20% 10%, rgba(150, 0, 255, 0.9), rgba(60, 0, 80, 0.1) 70%, transparent 100%),
    /* Glow kanan memanjang */
    radial-gradient(900px 450px at 85% 10%, rgba(170, 0, 255, 0.9), rgba(60, 0, 80, 0.1) 70%, transparent 100%),
    /* Garis diagonal tajam */
    linear-gradient(155deg, rgba(200, 0, 255, 0.9) 0%, rgba(200, 0, 255, 0.35) 5%, rgba(0, 0, 0, 0) 15%),
    /* Fade hitam bawah */
    linear-gradient(180deg, transparent 40%, black 90%);
    filter: blur(35px);
    animation: auroraMove 12s ease-in-out infinite alternate;
}

@keyframes auroraMove {
    0% { transform: translateY(0px) translateX(0px) scale(1); opacity: 1; }
    50% { transform: translateY(-25px) translateX(15px) scale(1.03); opacity: 0.95; }
    100% { transform: translateY(-15px) translateX(-10px) scale(1.02); opacity: 1; }
}

/* --- Gaya Formulir Kustom --- */
.contact-card {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.form-control {
    padding: 16px 15px 12px 15px;
    border-radius: 10px;
    border: 1.5px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.05);
    color: white;
    transition: all .3s ease;
}

.form-control:focus { 
    outline: none;
    border-color: #9600ff;
    box-shadow: 0 0 10px rgba(150, 0, 255, 0.5);
    background: rgba(255,255,255,0.1);
}

/* Floating Label Logic */
.floating_label {
    position: relative; /* Penting untuk posisi label */
}
.floating_label input::placeholder {
    color: transparent; 
}
.floating_label label {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.7);
    font-size: 14px;
    pointer-events: none;
    transition: 0.25s ease;
    background: transparent;
    padding: 0 4px;
}
/* Style saat input fokus atau terisi */
.floating_label input:focus + label,
.floating_label input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #fff;
    background: transparent; /* Penting agar label menutupi latar belakang input saat naik */
}


/* Validation Styles */
.errorValidation {
    outline: none;
    border-radius: 5px;
    border: 3px solid red;
    box-shadow: 0 0 5px red;
}

.errorValidation:focus { 
    outline: none;
    border-color: red;
    box-shadow: 0 0 10px red;
}

.valid { color: green; }
.invalid { color: red; }

/* Info Card Style */
.info-card {
    background: rgba(150, 0, 255, 0.1);
    border-radius: 15px;
    border-left: 5px solid #9600ff;
    height: 100%;
}

.info-item label {
    font-size: 1.1em;
    margin-bottom: 5px;
}

.info-item p {
    margin-top: 0.2em;
    line-height: 1.5;
}
	/* Link Text */
    .nav-item a {
        /* color: #ffffff !important; */
        text-decoration: none !important;
        font-weight: 500;
        font-size: 1rem;
        transition: 0.3s;
    }

    /* Hover & Active States */
    .nav-item:hover {
        background: rgba(163, 51, 255, 0.1);
        transform: translateX(5px);
    }

    /* State Aktif (Berdasarkan side_menu_order) */
    .nav-item.active-item {
        background: rgba(163, 51, 255, 0.15);
    }
    
    .nav-item.active-item a {
        color: #a333ff !important;
        font-weight: 700;
    }

    /* Action Buttons (Primary) */
    .btn-custom-action {
        background-color: #3b82f6 !important; /* Biru cerah sesuai gambar */
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        color: white;
        transition: 0.3s;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        width: 100%;
        margin-top: 15px;
    }

    .btn-custom-action:hover {
        background-color: #2563eb !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3);
    }
	.navbar-nav {
        gap: 8px; /* Jarak antar menu */
    }

    .nav-item {
        list-style: none;
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    </style>
</head>

<?php include 'template_navbar.php' ?>

<div class="bg-aurora"></div>

<div class="content-lv2 pl-0">
    <div class="container my-5">
        <h1  
            data-aos="zoom-out-down" 
            data-aos-duration="1500"
            class="editableLabel text-center w-100 mb-2"
            style="color:<?= $title_color ?>; font-weight: bold;"
            id="content<?= $content_index ?>" 
            contentID=<?= $content_title[0]["content_id"] ?> 
            for="content<?= $content_index ?>_input">
            <?= $content_title[0]["content_name"] ?>
        </h1>
        <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit]</u></span>
        <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="255" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
        <?php $content_index++; ?>

        <p  
            data-aos="zoom-out-down" 
            data-aos-duration="1500"
            class="editableLabel text-center w-100 mb-5"
            style="color: <?= $paragraph_color ?>"
            id="content<?= $content_index ?>" 
            contentID=<?= $content_title[1]["content_id"] ?> 
            for="content<?= $content_index ?>_input">
            <?= $content_title[1]["content_name"] ?>
        </p>
        <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-5" style="cursor: pointer;">[Edit]</u></span>
        <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="255" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
        <?php $content_index++; ?>
    </div>


    <div class="container contact-card my-5">
        <div class="row">
            
            <div class="col-lg-7 order-lg-1">
                <h3 class="mb-4 mt-3" style="color: <?= $title_color ?>; font-weight: bold;">Kirim Pesan Anda</h3>
                <form action="" method="POST" id="modalForm">
                    
                    <div data-aos="fade-down" data-aos-duration="2500" class="form-group my-4 floating_label">
                        <input type="text" name="name" id="name" placeholder=" " maxlength="150" required class="form-control">
                        <label for="name" style="color: <?= $paragraph_color ?>"><?= $content_title[2]["content_name"] ?></label>
                        <?php $content_index++; // Pastikan index sesuai ?>
                    </div>  
                    
                    <div data-aos="fade-down" data-aos-duration="2500" class="form-group my-4 floating_label">
                        <input type="text" name="phone" id="phone" placeholder=" " maxlength="20" onkeypress="return isNumberKey(event)" required class="form-control">
                        <label for="phone" style="color: <?= $paragraph_color ?>">nomor telepon yang bisa dihubungi :</label>
                        <?php $content_index++; ?>
                    </div>
                    
                    <div data-aos="fade-down" data-aos-duration="2500" class="form-group my-4 floating_label">
                        <input type="email" name="email" id="email" placeholder=" " maxlength="150" required class="form-control">
                        <label for="email" style="color: <?= $paragraph_color ?>">balas pesan ini ke :</label>
                        <?php $content_index++; ?>
                    </div>
                    
                    <div data-aos="fade-down" data-aos-duration="2500" data-aos-offset ="-250" class="form-group my-4">
                        <label class="d-block mb-2" for="message" style="color: <?= $title_color ?>; font-weight: bold; font-size: 17px;">Pesan yang ingin kamu sampaikan</label>
                        <textarea name="message" placeholder="Masukkan pesan" id="message" maxlength="1000" required class="form-control" rows="6" style="resize: none;"></textarea>
                        <?php $content_index++; ?>
                    </div>
                    
                    <div class="row justify-content-end mt-5">
                        <div class="col-md-5 col-lg-5">
                            <button data-aos="fade-right" 
                                    data-aos-duration="2500"
                                    data-aos-offset="-100"
                                    type="submit" 
                                    name="submit" 
                                    class="btn btn-primary px-5 btn-block" 
                                    onclick="SendEmail(); return false;"
                                    style="background-color: <?= $button_color ?>; color: <?= $font_color ?>">Kirim</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0 order-lg-2">
                <div class="info-card p-4">

                    <h4 class="mb-4" style="color: <?= $title_color ?>; font-weight: bold; font-size: 18px;">
                        International Music Exam Centre (I-MEC)

						PT. Anugerah Musik Internasional
                    </h4>

                    <div data-aos="zoom-out-down" data-aos-duration="1500" class="info-item mb-4">
                        <!-- <label class="d-block" style="color:<?= $title_color ?>; font-weight: bold;">Nama Kantor</label> -->
                        <p class="editableLabel mb-0" style="color:<?= $paragraph_color ?>" id="content<?= $content_index ?>" contentID=<?= $content_title[6]["content_id"] ?> for="content<?= $content_index ?>_input"><?= nl2br($content_title[6]["content_name"]) ?></p>
                        <?php $content_index++; ?>
                    </div>

					<br>
					<br>
					<br>
					<br>
				
                    <div data-aos="zoom-out-down" data-aos-duration="1500" class="info-item mb-4">
                        <label class="d-block" style="color:<?= $title_color ?>; font-weight: bold;">Kontak (Telepon/Email)</label>
						<br>
                        <p class="editableLabel mb-0" style="color:<?= $paragraph_color ?>">Phone. | WA 0878 2703 7150 <br>Email: info.musicexam@gmail.com</p>
                        <?php $content_index++; ?>
                    </div>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'template_footer.php'; ?>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script src="js/web/navigation.js"></script>
<script src="js/web/contact-us/contact-us.js"></script>
<script src="js/web/iklan.js"></script>
<script src="js/web/index.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, disable: 'mobile' });

    $( document ).ready(function() {
        // Pemanggilan Script Eksternal
        $.getScript('js/web/ckeditor-settings.js');
    });
</script>

<?php if (isset($_SESSION["bypass"])) { ?>
    <script type="text/javascript">
        // ... (Fungsi-fungsi editing) ...
        
        $('.editableLabel2').show();

        // [FUNGSI EDITABLE LABEL]
        $('.editableLabel').click(function () {
            "use strict";
            $(this).hide();
            $('#' + $(this).attr('for'))
            .val($(this).text())
            .toggleClass("form-control")
            .show()
            .focus();
        });

        // [FUNGSI BLUR NON-TEXTAREA/INPUT]
        $('.blur').on('keyup blur', function(e) {
            if (e.keyCode != null) { return; }
            "use strict";
            $(this).hide().toggleClass("form-control");
            var myid = (this).id;
            $('#' + $(this).attr('spanCaptionID')).text($(this).val()).show();
            $('span[for=' + myid + ']').show();
        });

        // [FUNGSI BLUR TEXTAREA/INPUT]
        $('.blur2').on('blur keyup', function(e) {
            if (e.keyCode != null) { return; }
            "use strict";
            $(this).hide().toggleClass("form-control");
            var myid = (this).id;
            $('label[for=' + myid + ']').text($(this).val()).show();
        });

        $('.editableLabel2').click(function () {
            $('#' + $(this).attr('forLabel')).hide();
            $('#' + $(this).attr('for'))
            .val($('#' + $(this).attr('forLabel')).text())
            .toggleClass("form-control")
            .show()
            .focus();
        });

        // [FUNGSI BACKEND UPDATE]
        function changeLabelCaption(id, value)
        {
            $body = $("body");
            $body.addClass("loading");

            var content_id = id;
            var content_name = value;

            $.post("function/content/updateContentDetails.php", 
            {
                content_id: content_id,
                content_name: content_name,
            },
            function (data, status) {
                if (data == "success") {  
                    alert("Success ubah data " + content_name);
                } else if(data =="failed") {
                    alert("Gagal ubah data " + content_name);
                }
                $body.removeClass("loading");
            });
        }
    </script>
<?php } ?>
</body>
</html>