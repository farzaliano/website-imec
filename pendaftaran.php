<?php 
    session_start();

    // Pastikan file-file ini ada
    require 'function/dbc.php';
    require 'function/query.php';

    // --- LOGIKA MAINTENANCE ---
    $query_data_maintenance = "SELECT status FROM maintenance";
    $data_maintenance = query($query_data_maintenance);

    if ($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }

    // --- LOGIKA OTENTIKASI ---
    // Check if user is logged in
    if (!isset($_SESSION['bypassm']) || $_SESSION['bypassm'] !== true || empty($_SESSION['idm'])) {
        // User is not logged in, echo a flag for JavaScript to trigger SweetAlert
        echo "<script>
            window.onload = function() {
                window.triggerAlert = true;
                loginFirst(); // Call the loginFirst function if the user is not logged in
            }
        </script>";
    }

    // --- VARIABEL KONSTANTA & PATH ---
    $revenue = 1;
    $footer_image_social_link = "img/footer/social/";
    $footer_image_app_link = "img/footer/app/";
    $syllabus_link          = "img/syllabus/";
    $loading_link           = "img/loading/";
    $ads_link               = "img/iklan/";
    $navigasi_logo          = "img/";
    $logo_link              = "";
    $dataPendaftaran        = "pendaftaran";
    $default_fee            = 100000;
    $content_category       = 'form';
    $paragraph_color        = 'white'; // Asumsi warna paragraf untuk label

    // --- DATA CONTENT UTAMA ---
    $query_content_title    = "SELECT content_id, content_name FROM content WHERE category = ?";
    $params                 = array("s", $content_category);
    $content_title          = queryReadAll($query_content_title, $params);
    $content_index          = 0;

    if (empty($content_title)) {
        header("Location: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/error");
        exit;
    }

    // --- VERIFIKASI BUTTON (ID 246) ---
    $verify_pendaftaran             = 'button';
    $query_verify_pendaftaran       = "SELECT content_id, content_name FROM content WHERE category = ? AND content_id = ?";
    $params                         = array("si", $verify_pendaftaran, 246);
    $verify                         = queryReadAll($query_verify_pendaftaran, $params);

    // Check button on menu Sertifikasi "Daftar Sekarang!" null maka tidak ditampilkan
    if ($verify[0]["content_name"] == "") {
        header("Location: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/error");
        exit;
    }
    
   $genres = [
        // Icon untuk Musik Klasik (Not Balok/Melodi)
        ["value" => "CL", "name" => "Classical", "desc" => "Digital/Live Exam", "icon" => "fa-music"], 
        
        // Icon untuk Rock and Pop (Gitar Listrik)
        ["value" => "RP", "name" => "Rock and Pop", "desc" => "Digital/Live Exam", "icon" => "fa-microphone-alt"], 
        
        // Icon untuk Teori (Buku)
        ["value" => "TH", "name" => "Theory", "desc" => "Theory / Written grade exam", "icon" => "fa-book"], 
        
        // Icon untuk Diploma (Sertifikat/Piala)
        ["value" => "DP", "name" => "Diploma", "desc" => "Digital/Live Exam", "icon" => "fa-graduation-cap"], 
        
        // Icon untuk Drama (Topeng/Teater)
        ["value" => "DR", "name" => "Drama", "desc" => "Live Exam", "icon" => "fa-video"], 
    ];
?>

<?php include 'template_header.php' ?>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/web/navigation.css">
    <link rel="stylesheet" href="css/web/footer.css">
    <link rel="stylesheet" href="css/web/index.css">
    <link rel="stylesheet" href="css/web/overlay-image.css">
    <link rel="stylesheet" href="css/web/loading.css">
    <link rel="stylesheet" href="css/web/iklan.css">
    <link rel="stylesheet" href="css/web/registrasi.css">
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
        background:
            radial-gradient(1000px 400px at 20% 10%, rgba(150, 0, 255, 0.9), rgba(60, 0, 80, 0.1) 70%, transparent 100%),
            radial-gradient(900px 450px at 85% 10%, rgba(170, 0, 255, 0.9), rgba(60, 0, 80, 0.1) 70%, transparent 100%),
            linear-gradient(155deg, rgba(200, 0, 255, 0.9) 0%, rgba(200, 0, 255, 0.35) 5%, rgba(0, 0, 0, 0) 15%),
            linear-gradient(180deg, transparent 40%, black 90%);
        filter: blur(35px);
        animation: auroraMove 12s ease-in-out infinite alternate; 
    }

    /* --- Card Style --- */
    .genre-card {
        background-color: #1a1a1a;
        border: 1px solid #333;
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        position: relative;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .genre-card h4 {
        color: #fff;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }

    .genre-card p {
        color: #aaa;
    }

    .genre-card:hover {
        border-color: #9600ff;
        box-shadow: 0 0 15px rgba(150, 0, 255, 0.6);
        transform: translateY(-3px);
    }

    .genre-card.selected {
        background: linear-gradient(135deg, rgba(150, 0, 255, 0.2), rgba(60, 0, 80, 0.4));
        border-color: #9600ff;
        box-shadow: 0 0 20px rgba(150, 0, 255, 0.8);
        transform: scale(1.03);
    }

    /* Ikon Centang */
    .selection-check {
        position: absolute;
        top: 5px;
        right: 5px;
        color: #9600ff;
        font-size: 20px;
        display: none;
        background-color: #1a1a1a;
        border-radius: 50%;
    }

    .genre-card.selected .selection-check {
        display: block;
    }

    .content-lv2 label {
        color: white !important; 
    }

.genre-card .genre-icon {
    font-size: 2.5rem; /* Ukuran ikon besar */
    color: #9600ff; /* Warna ungu/aurora */
    margin-bottom: 20px; /* Jarak antara ikon dan judul */
    transition: color 0.3s ease;
}

/* Sedikit penyesuaian untuk tata letak card */
.genre-card {
    /* ... properti yang sudah ada ... */
    min-height: 175px; /* Tingkatkan sedikit tinggi card untuk mengakomodasi ikon */
}

/* Jika card terpilih, ubah warna ikonnya menjadi lebih terang/putih */
.genre-card.selected .genre-icon {
    color: #fff; 
}

#genre_card_container {
    display: flex; /* Aktifkan Flexbox pada container row */
    flex-wrap: wrap; /* Izinkan wrapping jika tidak muat */
    justify-content: space-between; /* Untuk meratakan card */
	gap: 15px;
    margin-left: 0; /* Hapus margin default row */
    margin-right: 0;
}

/* Aturan untuk kolom Card agar lebarnya merata (sekitar 20% per card) */
#genre_card_container > div {
    /* col-6 col-md-4 col-lg-2 mb-3 */
    width: calc(20% - 10px); /* 20% dari lebar container, dikurangi sedikit untuk spacing */
    margin-bottom: 15px;
    padding-left: 5px; /* Sesuaikan padding */
    padding-right: 5px;
}

/* Pastikan input select Tipe Formulir tampil rapi */
.select-wrapper {
    margin-bottom: 20px;
}
.select-wrapper select {
    width: 100%;
    /* Tambahkan gaya lain sesuai tema gelap Anda */
    background-color: #1a1a1a; 
    border: 1px solid #333;
    color: white;
    padding: 10px;
    border-radius: 8px;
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

<div class="container-fluid content-lv2">
    <center>
    <label id="main-title-label" class="editableLabel h1 pt-4" 
            style="color: White; text-transform: uppercase; font-weight: bold;" 
            id="content<?= $content_index ?>" 
            contentID="<?= $content_title[$content_index]["content_id"] ?>" 
            for="content<?= $content_index ?>_input">
            <?= $content_title[$content_index]["content_name"] ?>
    </label>
    </center>
    
    <span class="editableLabel2" 
          forLabel="content<?= $content_index ?>" 
          for="content<?= $content_index ?>_input" 
          style="color: blue; display: none">
          <u class="float-right pt-4" style="cursor: pointer;">[Edit]</u>
    </span>
    <input value="" type="text" 
            id="content<?= $content_index ?>_input" 
            name="content<?= $content_index ?>_input" 
            class="blur2" maxlength="100" 
            onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'), $('#content<?= $content_index ?>').text())" 
            style="display: none">
    <?php $content_index++; ?>

    <div id="selection-container">
        <div class="row mt-4">
            <div class="col-sm-12"> 
                <label class="editableLabel" 
                        style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
                        id="content<?= $content_index ?>" 
                        contentID="<?= $content_title[$content_index]["content_id"] ?>" 
                        for="content<?= $content_index ?>_input">
                        <?= $content_title[$content_index]["content_name"] ?>
                </label>
                <span class="editableLabel2" 
                        forLabel="content<?= $content_index ?>" 
                        for="content<?= $content_index ?>_input" 
                        style="color: blue; display: none">
                        <u class="float-right" style="cursor: pointer;">[Edit]</u>
                </span>
                <input value="" type="text" 
                        id="content<?= $content_index ?>_input" 
                        name="content<?= $content_index ?>_input" 
                        class="blur2" maxlength="100" 
                        onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'), $('#content<?= $content_index ?>').text())" 
                        style="display: none">
                <?php $content_index++; ?>

                <input type="hidden" name="genre_form" id="genre_form" value="">

                <div id="genre_card_container" class="row mt-2">
                    <?php foreach ($genres as $genre): ?>
                        <div class="col-6 col-md-4 col-lg-2 mb-3"> 
                            <div class="genre-card" data-value="<?= $genre['value'] ?>" data-name="<?= $genre['name'] ?>">
                                <i class="fas <?= $genre['icon'] ?> genre-icon"></i> 
                                <h4><?= $genre['name'] ?></h4>
                                <p class="text-muted small"><?= $genre['desc'] ?></p>
                                <i class="fas fa-check-circle selection-check"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div> 

        <div class="row my-4">
            <div id="tipe_formulir_form" class="col-sm-12"></div>
        </div>

        <div class="row my-3">
            <div class="col-sm-12 col-md-3 col-lg-3 ">
                <?php if (isset($_SESSION["bypass"])): ?>
                    <button class="btn btn-primary btn-block" style="text-transform: uppercase;" onclick="handleShowForm(); return;">
                        <label class="editableLabel btn-primary"
                                style="margin-bottom: 0; cursor: pointer;"
                                id="content<?= $content_index ?>" 
                                contentID="<?= $content_title[4]["content_id"] ?>" 
                                for="content<?= $content_index ?>_input">
                                <?= $content_title[4]["content_name"] ?>
                        </label>
                    </button>
                    <span class="editableLabel2" 
                          forLabel="content<?= $content_index ?>" 
                          for="content<?= $content_index ?>_input" 
                          style="color: blue; display: none">
                          <u class="float-right mt-2" style="cursor: pointer;">[Edit]</u>
                    </span>
                    <input value="" type="text" 
                            id="content<?= $content_index ?>_input" 
                            name="content<?= $content_index ?>_input" 
                            class="blur2" maxlength="100" 
                            onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'), $('#content<?= $content_index ?>').text())" 
                            style="display: none">
                    <?php $content_index++; ?>
                <?php else: ?>
                    <button class="btn btn-primary btn-block" style="text-transform: uppercase;" onclick="handleShowForm(); return;">Lihat Form Registrasi</button>
                <?php endif; ?>
            </div>
        </div>
    </div> 
    <div id="registration-focus-container" style="display: none;"></div>

    <div id="form-type" class="row justify-content-center my-5"></div>
</div>

<?php include 'template_footer.php' ?>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script src="js/web/navigation.js"></script>
<script src="js/web/close-overlay.js"></script>
<script src="js/web/iklan.js"></script>
<script src="js/web/index.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/web/pendaftaran.js"></script>

<script>
    
    function handleShowForm() {
    var selectedGenreValue = $('#genre_form').val();
    var selectedGenreName = $('.genre-card.selected').data('name');

    if (!selectedGenreValue) {
        alert("Silahkan pilih Genre terlebih dahulu!");
        return;
    }

    // LOCK: Sembunyikan container pemilihan genre
    $('#selection-container').fadeOut(300, function() {
        // Ganti judul utama sesuai genre yang dipilih
        $('#main-title-label').text("ENTRY FORM UNTUK " + selectedGenreName + " GRADE EXAM");
        
        // Munculkan container form pendaftaran
        $('#registration-focus-container').fadeIn(300);
        
        // Panggil fungsi asli Anda untuk memuat form
        if (typeof ShowForm === 'function') {
            ShowForm(); 
        }
    });
}
    AOS.init({ once: true, disable: 'mobile' });

    $(document).ready(function() {
        $.getScript('js/web/ckeditor-settings.js');
        
        // --- LOGIKA CARD SELECTION ---
        $('#genre_card_container').on('click', '.genre-card', function() {
            var selectedValue = $(this).data('value');

            // Hapus kelas 'selected' dari semua card
            $('.genre-card').removeClass('selected');
            
            // Tambahkan kelas 'selected' ke card yang diklik
            $(this).addClass('selected');
            
            // Simpan nilai yang dipilih ke input hidden 'genre_form' dan trigger 'change'
            $('#genre_form').val(selectedValue).trigger('change');
            
            // Panggil fungsi untuk memuat formulir tipe
            if (typeof updateTipeFormulir === 'function') {
                updateTipeFormulir(selectedValue);
            } else {
                 loadTipeFormulir(selectedValue); 
            }
        });

        // Placeholder: Anda HARUS mengganti fungsi ini dengan logika AJAX yang ada di pendaftaran.js
        function loadTipeFormulir(genre_value) {
            if (genre_value) {
                $("#tipe_formulir_form").html('<small class="text-white-50">Memuat formulir tipe untuk Genre ' + genre_value + '...</small>');
                /*
                // Contoh AJAX yang mungkin digunakan sebelumnya:
                $.post("function/load_tipe_form.php", { genre: genre_value }, function(data) {
                    $("#tipe_formulir_form").html(data);
                });
                */
            } else {
                $("#tipe_formulir_form").empty();
            }
        }
        
        // Inisialisasi: Tandai card jika ada nilai tersimpan
        var initialGenre = $('#genre_form').val();
        if (initialGenre) {
            $('.genre-card[data-value="' + initialGenre + '"]').addClass('selected');
            loadTipeFormulir(initialGenre);
        }
    });

    // --- LOGIKA EDITABLE LABEL (BYPASS/ADMIN) ---
    <?php if (isset($_SESSION["bypass"])): ?>
        $('.editableLabel2').show();

        $('.editableLabel').click(function () {
            "use strict";
            $(this).hide();
            $('#' + $(this).attr('for'))
            .val($(this).text())
            .toggleClass("form-control")
            .show()
            .focus();
        });

        $('.blur').on('keyup blur', function(e) {
            if (e.keyCode != 13 && e.keyCode != null) {
                return;
            }
            "use strict";
            $(this)
            .hide()
            .toggleClass("form-control");
            var myid = (this).id;
            $('#' + $(this).attr('spanCaptionID'))
            .text($(this).val())
            .show();
            $('span[for=' + myid + ']')
            .show();
        });

        $('.blur2').on('blur keyup ', function(e) {
            if (e.keyCode != 13 && e.keyCode != null) {
                return;
            }
            "use strict";
            $(this)
            .hide()
            .toggleClass("form-control");
            var myid = (this).id;
            $('label[for=' + myid + ']')
            .text($(this).val())
            .show();
        });

        $('.editableLabel2').click(function () {
            $('#' + $(this).attr('forLabel')).hide();
            $('#' + $(this).attr('for'))
            .val($('#' + $(this).attr('forLabel')).text())
            .toggleClass("form-control")
            .show()
            .focus();
        });

        function changeLabelCaption(id, value) {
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
        
        // Fungsi lain yang terkait dengan admin/bypass
        function changeSideMenuCaption(id, value) {
            // ... (logika AJAX updateSideMenuDetails.php)
        }

        $('#btn_side_menu_order').show();

        function GetSideMenuOrder(id) {
            var revenue_id = id;
            $.post("function/side_menu/readSideMenuOrder.php", 
            {
                revenue_id: revenue_id,
            },function(data){
                $("#buttonSideMenuOrder").html(data);
                $("#sort_modal_sideMenu ").modal("show");
            });
        }
    <?php endif; ?>
</script>
</body>
</html>