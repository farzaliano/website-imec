<?php

session_start();
require '../function/query.php';
require '../function/dbc.php';
require '../vendor/autoload.php';

if( !isset($_SESSION["bypass"]))
{
    header("Location: ../i-mec-org/signin.php");
    exit;
}

$id = mysqli_real_escape_string($dbconn, $_SESSION['id']);
$query1 = "SELECT a.username, twofa_status, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE id = $id";
$result = mysqli_query($dbconn, $query1);
$row = mysqli_fetch_assoc($result);
$username = $row['username'];
$level_admin = $row['level_admin'];
$twofa_status = $row['twofa_status'];

// Two FA
$gauth = new \Google\Authenticator\GoogleAuthenticator();
$gsecret = $gauth->generateSecret();

// REVENUES
$query_revenue = "SELECT * FROM revenue WHERE revenue_id BETWEEN 1 AND 5";
$revenue = query($query_revenue);

// REVENUE 1 SIDE MENU 
$query_side_menu_1 = "SELECT * FROM side_menu WHERE revenue_id = '1'";
$side_menu_1 = query($query_side_menu_1);

// REVENUE 2 SIDE MENU 
$query_side_menu_2 = "SELECT * FROM side_menu WHERE revenue_id = '2'";
$side_menu_2 = query($query_side_menu_2);

// REVENUE 3 SIDE MENU 
$query_side_menu_3 = "SELECT * FROM side_menu WHERE revenue_id = '3'";
$side_menu_3 = query($query_side_menu_3);

// REVENUE 4 SIDE MENU 
$query_side_menu_4 = "SELECT * FROM side_menu WHERE revenue_id = '4'";
$side_menu_4 = query($query_side_menu_4);

$query_logo = "SELECT * FROM navigasi_logo WHERE navigasi_logo_image <> '' ORDER BY position ";
$logo = query($query_logo);

$query_maintenance = "SELECT * FROM maintenance";
$maintenance = query($query_maintenance);

$master_key_user = "root";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Content Management System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="../js/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../css/jquery-ui/jquery-ui.min.css">   
    <link rel="stylesheet" type="text/css" href="../css/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css"/>
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.4.0/css/bootstrap4-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin/index.css">
    <script src="../js/DataTables/jquery.dataTables.min.js"></script>
    <script src="../js/DataTables/dataTables.bootstrap4.min.js"></script>
    <script src="../ckeditor/ckeditor.js"></script> 
    <script src="../js/fontawesome/all.min.js"></script>

    <div class="loader" style="z-index: 25000;"></div>

    <script type="text/javascript">
        $body = $("body");
        $body.addClass("loading");
    </script>

</head>
<body style="color: #000000;background-color:#f4f8ff;
background-size: cover;background-attachment: fixed;">

<!-- Sidebar  -->
<nav onmousedown="return false" id="sidebar" class="active">
    <div class="sidebar-header" >
        <ul class="list-unstyled components pb-3">
            <li>
                <div class="row align-items-end" style="background-color:#f3f3f3; max-width: 265px">
                    <?php if(isset($logo[0]["navigasi_logo_image"])) : ?>
                        <div class="col pr-0">
                           <a style="margin:0; padding: 0" href="<?= $logo[0]["navigasi_logo_url"] ?>"><img <?php if($logo[1]["navigasi_logo_image"]) : ?>style="max-height: 40px"<?php endif; ?> src="<?= '../img/'.$logo[0]["navigasi_logo_image"] ?>" title="<?= $logo[0]["navigasi_logo_title"] ?>">
                           </a>
                       </div>
                   <?php endif; ?>
                   <?php if(isset($logo[1]["navigasi_logo_image"])) : ?>
                       <div class="col pl-0 pr-0">
                        <a style="margin:0; padding: 0" href="<?= $logo[1]["navigasi_logo_url"] ?>"><img style="max-height: 40px" src="<?= '../img/'.$logo[1]["navigasi_logo_image"] ?>" title="<?= $logo[1]["navigasi_logo_title"] ?>">
                        </a>
                    </div>
                <?php endif; ?>
                <!--<?php if(isset($logo[2]["navigasi_logo_image"])) : ?>-->
                <!--    <div class="col pr-0 pl-0">-->
                <!--        <a style="margin:0; padding: 0" href="<?= $logo[2]["navigasi_logo_url"] ?>"><img style="max-height: 40px" src="<?= '../img/'.$logo[2]["navigasi_logo_image"] ?>" title="<?= $logo[2]["navigasi_logo_title"] ?>">-->
                <!--        </a>-->
                <!--    </div>-->
                <!--<?php endif; ?>-->
            </div>
            <a style="text-align: center"  href="" onclick="window.location.reload();
            return false;"><h2 class="mt-3">Admin Panel</h2></a>

        </li>  
        <li class="mt-5 text-center">
            <h5 class="mr-2 d-inline">Maintenance : </h5>
            <?php if ($maintenance[0]['status'] == '1'): ?>
                <input id="maintenance" type="checkbox" checked data-toggle="toggle" onchange="change_maintenance(); return false;">
                <?php else: ?>
                    <input id="maintenance" type="checkbox" data-toggle="toggle" onchange="change_maintenance(); return false;">
                <?php endif ?>
                
            </li>        
        </ul>
    </div>

    <div id="accordion">
        <div class="card bg-dark">
            <a class="card-header card-panel-custom collapsed" id="headingFive" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              <h5 class="mb-0">
                  ADMIN
              </h5>
          </a>
          <div id="collapseFive" class="collapse card-panel-custom" aria-labelledby="headingFive" data-parent="#accordion">
              <div class="card-body">
                <ul class="list-unstyled components">
                    <li>
                        <?php if ($level_admin == 0 ): ?>
                            <a class="nav-link" onclick="SetTheme(0);ResetActivePage(this);readRecords(); return false;">Daftar Admin</a>
                            <?php else: ?>
                               <a class="nav-link" onclick="SetTheme(0);ResetActivePage(this);GetUserDetails('<?= $username ?>','own_profile'); return false;">Edit Profil</a> 
                           <?php endif; ?>
                       </li>
                       <li>
                        <?php if ($level_admin == 0 ): ?>
                            <a class="nav-link" onclick="SetTheme(0);ResetActivePage(this);readRecordsAdminPhpmailer2(); return false;">Email</a>

                        <?php endif; ?>
                    </li>
                    <li>
                        <a onclick="SetTheme(0);ResetActivePage(this);readRecordsAuditTrail2();return false;">Admin Log</a>
                    </li> 
                </ul>
            </div>
        </div>
    </div>

    <div class="card bg-dark">
        <a class="card-header card-panel-custom collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
          <h5 class="mb-0">
              KONTEN WEBSITE
          </h5>
      </a>

      <div id="collapseOne" class="card-panel-custom collapse" aria-labelledby="headingOne" data-parent="#accordion">
          <div class="card-body">
            <ul class="list-unstyled components">
                <li>
                    <a onclick="SetTheme(0);ResetActivePage(this);readRecordsRevenue2();return false;">Revenue</a>
                </li> 

                <div class="dropdown-divider"></div>

                <!-- SERTIFIKASI -->
                <li>
                    <a href="#revenue_sertifikasi_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $revenue[0]['revenue_name'] ?></a>
                    <ul class="collapse list-unstyled" id="revenue_sertifikasi_submenu">

                        <!-- TIPE SERTIFIKASI -->
                        <li>
                            <a href="#tipe_sertifikasi_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $side_menu_1[0]['side_menu_name'] ?></a>
                            <ul class="collapse list-unstyled" id="tipe_sertifikasi_submenu">
                                <li>
                                    <a onclick="SetTheme(1);ResetActivePage(this);readRecordsGenre2(); return false;">Genre</a>
                                </li>
                                <li>
                                    <a onclick="SetTheme(1);ResetActivePage(this);readRecordsInstrument2();  return false;">Instrumen</a>
                                </li>
                                <li>
                                    <a onclick="SetTheme(1);ResetActivePage(this);readRecordsGradeMap2(1);return false;">Grade Map</a>
                                </li>
                                <li>
                                    <a href="#tipe_sertifikasi_syllabus_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Silabus</a>
                                    <ul class="collapse list-unstyled" id="tipe_sertifikasi_syllabus_submenu">
                                        <li> 
                                            <a onclick="SetTheme(1);ResetActivePage(this);readRecordsSyllabusGrade2(1); return false;">Silabus Grade</a>
                                        </li>
                                        <li>
                                            <a onclick="SetTheme(1);ResetActivePage(this);readRecordsSyllabusCertificate2(1); return false;">Silabus Sertifikat</a>
                                        </li>
                                        <li>
                                            <a onclick="SetTheme(1);ResetActivePage(this);readRecordsSyllabusDiploma2(1);return false;">Silabus Diploma</a>
                                        </li>
                                    </ul>
                                </li>
                                  <!--  <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsGradeMapTeori2(1);return false;">Grade Map Teori</a>
                                    </li>-->

                                </ul>
                            </li>

                            <!-- TEORI MUSIK -->
                           <!-- <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsSyllabusTheory2(1); return false;"><?= $side_menu_1[1]['side_menu_name'] ?></a>
                            </li>-->

                            <!-- TEORI MUSIK -->
                            <li>
                                <a href="#teori_musik_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $side_menu_1[1]['side_menu_name'] ?></a>
                                <ul class="collapse list-unstyled" id="teori_musik_submenu">
                                    <!-- TEORI MUSIK SYLLABUS -->
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsGradeMapTeori2(1);return false;">Grade Map <?= $side_menu_1[1]['side_menu_name'] ?></a>
                                    </li>
                                    <!-- TEORI MUSIK -->
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsSyllabusTheory2(1); return false;">Silabus <?= $side_menu_1[1]['side_menu_name'] ?></a>
                                    </li>
                                    
                                </ul>
                            </li>

                            <!-- BENTUK SERTIFIKAT / AKREDITASI -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsAkreditasi2(1);return false;"><?= $side_menu_1[2]['side_menu_name'] ?></a>
                            </li>

                            <!-- PROSEDUR -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsProsedur2(1); return false;"><?= $side_menu_1[3]['side_menu_name'] ?></a>
                            </li>

                            <!-- TATA TERTIB -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsTataTertib2(1);return false;"><?= $side_menu_1[4]['side_menu_name'] ?></a>
                            </li>

                            <!-- LOKASI -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsLokasi2(1);return false;"><?= $side_menu_1[5]['side_menu_name'] ?></a>
                            </li>

                            <!-- JADWAL -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsEvent2(1);return false;"><?= $side_menu_1[6]['side_menu_name'] ?></a>
                            </li>

                            <!-- BIAYA -->
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsBiaya2(1);return false;"><?= $side_menu_1[7]['side_menu_name'] ?></a>
                            </li>
                        </ul>
                    </li>

                    <!-- PROGRAM PELATIHAN -->
                    <li>
                        <a href="#revenue_edukasi_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $revenue[1]['revenue_name'] ?></a>
                        <ul class="collapse list-unstyled" id="revenue_edukasi_submenu">
                            <!-- <li> -->
                                <!-- KUNJUNGAN GRATIS -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(23);return false;"><?= $side_menu_2[0]['side_menu_name'] ?></a>
                                </li>

                                <!-- KONSULTASI GRATIS -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(24);return false;"><?= $side_menu_2[1]['side_menu_name'] ?></a>
                                </li>

                                <!-- AUDISI GRATIS -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(25);return false;"><?= $side_menu_2[2]['side_menu_name'] ?></a>
                                </li>

                                <!-- SEMINAR KHUSUS -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(26);return false;"><?= $side_menu_2[3]['side_menu_name'] ?></a>
                                </li>

                                <!-- PEDAGOGY TRAINING -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(27);return false;"><?= $side_menu_2[4]['side_menu_name'] ?></a>
                                </li>

                                <!-- SYLLABUS TRAINING -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(28);return false;"><?= $side_menu_2[5]['side_menu_name'] ?></a>
                                </li>

                                <!-- AURAL TRAINING -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(29);return false;"><?= $side_menu_2[6]['side_menu_name'] ?></a>
                                </li>

                                <!-- KELAS KHUSUS -->
                                <li>
                                    <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(30);return false;"><?= $side_menu_2[7]['side_menu_name'] ?></a>
                                </li>

                                <!-- LAYANAN TAMBAHAN -->
                                <li>
                                    <a href="#layanan_tambahan_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $side_menu_2[8]['side_menu_name'] ?></a>
                                    <ul class="collapse list-unstyled" id="layanan_tambahan_submenu">
                                        <li>
                                            <a onclick="SetTheme(2);ResetActivePage(this);readRecordsProgramPelatihan2(31);return false;">Data <?= $side_menu_2[8]['side_menu_name'] ?></a>
                                        </li>
                                        <li>
                                            <a onclick="SetTheme(2);ResetActivePage(this);readRecordsLayananTambahan2(2); return false;">Daftar Layanan [<?= $side_menu_2[8]['side_menu_name'] ?>]</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <!-- SEMINAR DAN KONSER -->
                        <li>
                            <a href="#revenue_seminar_dan_konser_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $revenue[2]['revenue_name'] ?></a>
                            <ul class="collapse list-unstyled" id="revenue_seminar_dan_konser_submenu">
                                <!-- Workshop & Seminar -->
                                <li>
                                    <a onclick="SetTheme(3);ResetActivePage(this);readRecordsSeminarDanKonser2(34);return false;"><?= $side_menu_3[0]['side_menu_name'] ?></a>
                                </li>

                                <!-- SEGERA HADIR -->
                                <li>
                                    <a onclick="SetTheme(3);ResetActivePage(this);readRecordsSeminarDanKonser2(35);return false;"><?= $side_menu_3[1]['side_menu_name'] ?></a>
                                </li>

                                <!-- Konser Tahunan -->
                                <li>
                                    <a onclick="SetTheme(3);ResetActivePage(this);readRecordsSeminarDanKonser2(36);return false;"><?= $side_menu_3[2]['side_menu_name'] ?></a>
                                </li>

                                <!-- Biografi Pembicara Tamu -->
                                <li>
                                    <a onclick="SetTheme(3);ResetActivePage(this);readRecordsSeminarDanKonser2(37);return false;"><?= $side_menu_3[3]['side_menu_name'] ?></a>
                                </li> 
                                
                                <!-- HKYPAF -->
                                <li>
                                    <a onclick="SetTheme(3);ResetActivePage(this);readRecordsSeminarDanKonser2(47);return false;"><?= $side_menu_3[4]['side_menu_name'] ?></a>
                                </li> 
                            </ul>
                        </li>

                        <!-- BELANJA ONLINE -->
                        <li>
                            <a href="#revenue_belanja_online_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $revenue[3]['revenue_name'] ?></a>
                            <ul class="collapse list-unstyled" id="revenue_belanja_online_submenu">
                                <!-- Buku Ujian -->
                                <li>
                                    <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(38);return false;"><?= $side_menu_4[0]['side_menu_name'] ?></a>
                                </li>

                                <!-- Buku Suplemen Ujian -->
                                <li>
                                    <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(39);return false;"><?= $side_menu_4[1]['side_menu_name'] ?></a>
                                </li>

                                <!-- Buku Lainnya -->
                                <li>

                                    <a href="#revenue_belanja_online_buku_lainnya_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $side_menu_4[2]['side_menu_name'] ?></a>
                                    <ul class="collapse list-unstyled" id="revenue_belanja_online_buku_lainnya_submenu">
                                        <li>
                                            <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(40);return false;">Data <?= $side_menu_4[2]['side_menu_name'] ?></a>
                                        </li>
                                        <li>
                                            <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnlineInstrument2();return false;">Instrumen [<?= $side_menu_4[2]['side_menu_name'] ?>]</a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Suvenir dan Gifts -->
                                <li>
                                    <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(41);return false;"><?= $side_menu_4[3]['side_menu_name'] ?></a>
                                </li>

                                <!-- Alat Musik -->
                                <li>
                                    <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(42);return false;"><?= $side_menu_4[4]['side_menu_name'] ?></a>
                                </li>

                                <!-- Books Sale -->
                                <li>
                                    <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(43);return false;"><?= $side_menu_4[5]['side_menu_name'] ?></a>
                                </li>

                                <!-- Video -->
                                <li>
                                    <a href="#revenue_belanja_online_video_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $side_menu_4[6]['side_menu_name'] ?></a>
                                    <ul class="collapse list-unstyled" id="revenue_belanja_online_video_submenu">
                                        <li>
                                            <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnline2(48);return false;">Data <?= $side_menu_4[6]['side_menu_name'] ?></a>
                                        </li>
                                        <li>
                                            <a onclick="SetTheme(4);ResetActivePage(this);readRecordsBelanjaOnlineCategory2();return false;">Kategori [<?= $side_menu_4[6]['side_menu_name'] ?>]</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <!-- YUK JADI MEMBER -->
                        <li>
                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMembershipType2(5);return false;"><?= $revenue[4]['revenue_name'] ?></a>
                        </li>

                        <!-- OTHER CONTENT -->
                        <div class="dropdown-divider"></div>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsFileList2();return false;">Daftar Gambar & File</a>
                        </li>

                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsPageLinkList();return false;">Daftar URL Halaman</a>
                        </li>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsLatestNews2();return false;">Berita Baru</a>
                        </li>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsNavigasiMenu2();return false;">Navigasi Menu</a>
                        </li>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsNavigasiLogo2();return false;">Navigasi Logo</a>
                        </li>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);$('.records_content').html('<h4>Silahkan masuk ke halaman website <u><a class=text-primary href=../index.php target=_blank>IMEC</a></u> untuk memulai edit :<br> - judul side menu <br>- judul konten <br>- keterangan konten lainnya </h4>');;return false;">Side menu & Konten</a>
                        </li>

                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsFooter2();return false;">Footer</a>
                        </li>
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsAdvertisement2();return false;">Iklan I-MEC</a>
                        </li>
                        <!-- Add Announcement Tools -->
                        <li>
                            <a onclick="SetTheme(0);ResetActivePage(this);readRecordsAnnouncement2();return false;">Announcement</a>
                        </li>
                        
                        <li>

                            <a href="#dynamic_content_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Halaman Konten Dinamis</a>
                            <ul class="collapse list-unstyled" id="dynamic_content_submenu">
                                <li>
                                    <a onclick="SetTheme(0);ResetActivePage(this);readRecordsDynamicRevenue2();return false;">Revenue</a>
                                </li>  
                                <li>
                                    <a onclick="SetTheme(0);ResetActivePage(this);readRecordsDynamicNavigasi2();return false;">Navigasi</a>
                                </li>  
                                <li>
                                    <a onclick="SetTheme(0);ResetActivePage(this);readRecordsDynamicFooter2();return false;">Footer</a>
                                </li>  
                            </ul>
                        </li>

                    </ul>
                </div>
            </div>
            <?php if ($level_admin == 0 ): ?> 
                <div class="card bg-dark">
                    <a class="card-header card-panel-custom collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                      <h5 class="mb-0">
                         MEMBERSHIP
                     </h5>
                 </a>
                 <div id="collapseTwo" class="collapse card-panel-custom" aria-labelledby="headingTwo" data-parent="#accordion">
                  <div class="card-body">
                    <ul class="list-unstyled components">
                        <li>
                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsAccountInformationAccess2(5);return false;">Hak Akses Membership</a>
                        </li> 
                        <li>
                            <a href="#membership_registrasi_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Registrasi Membership</a>
                            <ul class="collapse list-unstyled" id="membership_registrasi_submenu">
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);showMember();return false;">Pendaftar / Penanggung Jawab Form</a>
                                </li>  
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);showMember1();return false;">Kandidat Form</a>
                                </li>  
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);ShowData2();return false;">Exam Centre/School Manual</a>
                                </li> 
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);ShowData3();return false;">Kandidat Manual</a>
                                </li> 
                            </ul>
                        </li>  
                        <li>
                            <a href="#membership_member_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Daftar Member</a>
                            <ul class="collapse list-unstyled" id="membership_member_submenu">
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsApplicant(5);return false;">Pendaftar / Penanggung Jawab</a>
                                </li>  
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMember(5);return false;">Kandidat</a>
                                </li>  
                            </ul>
                        </li>  
                        <li>
                            <a href="#membership_master_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Data Master</a>
                            <ul class="collapse list-unstyled" id="membership_master_submenu">
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsVoucher2(5);return false;">Voucher</a>
                                </li>  
                                <li>
                                    <!-- EXAM SCHEDULE -> INDIVIDUAL TIMETABLE | EXAM TIMETABLE-->
                                    <!-- <a onclick="SetTheme(5);ResetActivePage(this);readRecordsExamSchedule2(5);return false;">Jadwal Ujian <small class="text-muted">(Trinity)</small></a> -->
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsExamSchedule2(5);return false;">Individual Timetable</a>
                                </li> 
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMemberExamSchedule2(5);return false;">Exam Timetable <small class="text-muted">(PDF)</small></a>
                                </li> 
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMemberExamResult2(5);return false;">Exam Result <small class="text-muted">(PDF)</small></a>
                                </li> 
                            </ul>
                        </li>   
                        <li>
                            <a href="#membership_history_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Riwayat / History</a>
                            <ul class="collapse list-unstyled" id="membership_history_submenu">
                                <li>
                                    <a href="#membership_history_applicant_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Pendaftar / Penanggung Jawab</a>
                                    <ul class="collapse list-unstyled" id="membership_history_applicant_submenu">
                                        <li>
                                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsRewardApplicant(5);return false;">Reward</a>
                                        </li> 
                                        <li>
                                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsVoucherApplicantHistory(5);return false;">Voucher</a>
                                        </li>

                                    </ul>
                                </li> 
                            </ul>
                            <ul class="collapse list-unstyled" id="membership_history_submenu">
                                <li>
                                    <a href="#membership_history_candidate_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Kandidat</a>
                                    <ul class="collapse list-unstyled" id="membership_history_candidate_submenu">
                                        <li>
                                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsReward(5);return false;">Reward</a>
                                        </li> 
                                        <li>
                                            <a onclick="SetTheme(5);ResetActivePage(this);readRecordsVoucherHistory(5);return false;">Voucher</a>
                                        </li>
                                        <!-- TEMP DISABLE  -->
<!--                                     <li>
                                        <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMemberScheduleHistory(5);return false;">Member Schedule</a>
                                    </li>
                                --><!-- TEMP DISABLE  -->
                                <li>
                                    <a onclick="SetTheme(5);ResetActivePage(this);readRecordsMemberExamReportHistory(5);return false;">Examiner Materials</a>
                                </li>
                            </ul>
                        </li> 
                    </ul>

                </li>  
            </ul>
        </div>
    </div>
</div>

<div class="card bg-dark">
    <a class="card-header card-panel-custom collapsed" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
      <h5 class="mb-0">
          PENDAFTARAN
      </h5>
  </a>
  <div id="collapseThree" class="collapse card-panel-custom" aria-labelledby="headingThree" data-parent="#accordion">
      <div class="card-body">
        <ul class="list-unstyled components">
            <li>
                <a href="#pendaftaran_sertifikasi_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><?= $revenue[0]['revenue_name'] ?></a>
                <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_submenu">
                    <li>
                        <a href="#pendaftaran_sertifikasi_form_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Submitted Form</a>
                        <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_submenu">
                            <li>
                                <a href="#pendaftaran_sertifikasi_form_classical_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Classical</a>
                                <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_classical_submenu">
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormSolo('CL','SGE'); return false;">Solo Grade Exam</a>
                                    </li>
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormCertificate('CL','SPC'); return false;">Solo Performance Certificate</a>
                                    </li>
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormDuetChoral('CL','DCC'); return false;">Duet & Choral Certificate</a>
                                    </li>
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGroup('CL','GRC'); return false;">Group Certificate</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="#pendaftaran_sertifikasi_form_rock_and_pop_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Rock & Pop</a>
                                <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_rock_and_pop_submenu">
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormSolo('RP','SGE'); return false;">Solo Grade Exam</a>
                                    </li>
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormCertificate('RP','SPC'); return false;">Solo Performance Certificate</a>
                                    </li>
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGroup('RP','GRC'); return false;">Band Exam / Group Certificate</a>
                                    </li>
                                </ul>
                            </li>
                            <li> 
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormDiploma(1); return false;">Diploma</a>
                            </li>
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormTheory(1);  return false;">Theory</a>
                            </li>
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormDrama(1); return false;">Drama</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#pendaftaran_sertifikasi_form_data_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Data Form Sertifikasi</a>
                        <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_data_submenu">
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormAdminFee2();return false;">Admin Fee</a>
                            </li>  
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormMemberFee2();return false;">Member Fee</a>
                            </li>  
                            <li>
                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormCandidateUpload2();return false;">Formulir Upload Kandidat</a>
                            </li>  
                            <li>
                                <a href="#pendaftaran_sertifikasi_form_data_grade_and_price_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Daftar Grade dan Harga</a>
                                <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_data_grade_and_price_submenu">

                                    <li>
                                        <a href="#pendaftaran_sertifikasi_form_data_grade_and_price_classical_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Classical</a>
                                        <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_data_grade_and_price_classical_submenu">
                                            <!-- <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('CL','GAE');return false;">Group</a>
                                            </li>  -->
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('CL','SGE');return false;">Solo Grade Exam</a>
                                            </li>
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('CL','SPC');return false;">Solo Performance Certificate</a>
                                            </li>
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('CL','DCC');return false;">Duet & Choral Certificate</a>
                                            </li>
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('CL','GRC');return false;">Group Performance Certificate</a>
                                            </li> 
                                        </ul>

                                    </li> 
                                    <li>
                                        <a href="#pendaftaran_sertifikasi_form_data_grade_and_price_rock_and_pop_submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Rock & Pop</a>
                                        <ul class="collapse list-unstyled" id="pendaftaran_sertifikasi_form_data_grade_and_price_rock_and_pop_submenu">
                                            <!--   <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('RP','GAE');return false;">Group</a>
                                            </li>  -->
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('RP','SGE');return false;">Solo Grade Exam</a>
                                            </li>
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('RP','SPC');return false;">Solo Performance Certificate</a>
                                            </li>
                                            <li>
                                                <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('RP','GRC');return false;">Band Exam / Group Performance Certificate</a>
                                            </li> 
                                        </ul>
                                    </li> 
                                    
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('DP','MDP');return false;">Diploma</a>
                                    </li> 
                                    <li>
                                        <a onclick="SetTheme(1);ResetActivePage(this);readRecordsFormGradeAndPriceList2('TH','TGE');return false;">Theory</a>
                                    </li> 
                                </ul>

                            </li> 

                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <a onclick="SetTheme(2);ResetActivePage(this);readRecordsFormProgramPelatihan(2);  return false;"><?= $revenue[1]['revenue_name'] ?></a>
            </li>
            <li>
                <a onclick="SetTheme(3);ResetActivePage(this);readRecordsFormSeminarDanKonser(3);  return false;"><?= $revenue[2]['revenue_name'] ?></a>
            </li>

            <li>
                <a onclick="SetTheme(0);ResetActivePage(this);readRecordsTipeUpload2();return false;">Tipe Upload</a>
            </li>  
            <li>
                <a onclick="SetTheme(0);ResetActivePage(this);readRecordsUploadFile2();return false;">File Upload</a>
            </li>   
        </ul>
    </div>
</div>

<!-- PENJUALAN -->
<div class="card bg-dark">
    <a class="card-header card-panel-custom collapsed" id="headingFour" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
      <h5 class="mb-0">
          PENJUALAN
      </h5>
  </a>
  <div id="collapseFour" class="collapse card-panel-custom" aria-labelledby="headingFour" data-parent="#accordion">
      <div class="card-body">
        <ul class="list-unstyled components">
            <li>
               <a onclick="SetTheme(4);ResetActivePage(this);readRecordsCart();return false;">Penjualan</a>
           </li>   
       </ul>
   </div>
</div>
<?php endif; ?>

</nav>

<!-- Page Content  -->
<div id="content" class="active">

    <nav id="navbar_content" class="navbar navbar-expand-lg navbar-light bg-light">

        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="btn btn-info">
                <i class="fas fa-align-left" style="font-size: 1.5em;"></i>
            </button>
            <div class="text-right">
                <div class="btn-group">
                    <div class="btn"  style="font-size: 1.5em;"><span class="welcome">Welcome, <span class="username"><?= $username ?></span></div>
                    <button  type="button" id="navbar_user_dropdown" class="btn btn-secondary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                       <i class="fas fa-user" style="font-size: 1.5em;"></i><i class="fas fa-caret-down"></i> 
                   </button>
                   <div class="dropdown-menu">
                    <a class="dropdown-item edit_profile" onclick="GetUserOwnDetails('<?= $username ?>');" href="#">Edit Profil <i class="fas fa-user-edit float-right" style="font-size: 1.5em;"></i></a>
                    <div class="dropdown-divider"></div>
                    <!-- <a class="dropdown-item" href="#">Separated link</a> -->
                    <a class="dropdown-item logout" href="../i-mec-org/signout.php">
                        Logout<i class="fas fa-power-off float-right" style="font-size: 1.5em;"></i>
                        
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<div id="content-records" >
    <!-- HEADER -->       
    <div>
        <h2 class="title_content">Content Management System</h2>
        <hr style="background-color: #ffffff; height: 3px;">
    </div>

    <!-- Show header + content -->
    <div class="records">
        <div class="records_content mt-5"></div>
    </div>
</div>

<div id="active_modals"></div>

<div id="modals">
    <?php  
    include '../modal/admin/modalAdmin.php';
    ?> 
</div>

</div>
<div id="overlay" class="overlay active" style="cursor: pointer;">
    <button class="btn btn-danger float-right m-5 rounded" onclick="$(this).closest('.overlay').hide();$('#sidebar, #content').toggleClass('');$('.overlay').addClass('active');"><i class="fa fa-window-close mr-2" style="font-size: 1.5em"></i> <span class="mb-2">Close Sidebar</span></button> 
</div> 

<div class="loader" style="z-index: 25000;">
    <div class="container h-100">
        <div class="row align-items-center h-100">
            <div class="col">
                <div class="text-center" id="progressBar"></div>
            </div>
        </div>
    </div> 
</div>

<script type="text/javascript">

   $.getScript("../js/admin/readRecords.js");

   $(document).ready(function () {
    

    $body.removeClass("loading");

    /*PREVENT SUBMIT BY 'ENTER KEY'*/
    $(window).keydown(function(event){
        if(event.keyCode == 13) {
          event.preventDefault();
          return false;
      }

  });

    // SIDE MENU
    $('#sidebarCollapse').on('click', function () {
        $('#sidebar, #content').toggleClass('active');
    });

    $('#dismiss, .overlay').on('click', function () {
        $('#sidebar, #content').toggleClass('active');
        $('.overlay').removeClass('active');
    });

    $('#sidebarCollapse').on('click', function () {
        $('.overlay').addClass('active');    
        $('#overlay').show();             
        $('.collapse.in').toggleClass('in');
        $('a[aria-expanded=true]').attr('aria-expanded', 'false');
    });

    // MODAL ENFORCEFOCUS
    $.fn.modal.Constructor.prototype._enforceFocus = function() {
      modal_this = this
      $(document).on('focusin.modal', function (e) 
      {
        try{
            if (modal_this.$element[0] !== e.target 
                && !modal_this.$element.has(e.target).length 
                && !$(e.target.parentNode).hasClass('cke_dialog_ui_input_select') 
                && !$(e.target.parentNode).hasClass('cke_dialog_ui_input_text') 
                && $(e.target.parentNode).hasClass('cke_contents cke_reset')) 
            {
              modal_this.$element.focus()
          }
      }
      catch (e) { }

  })
  };
});

   function change_maintenance()
   {
    $body = $("body");
    $body.addClass("loading");

    var isChecked = $('#maintenance').is(':checked');

    if(isChecked)
    {
        var check_status = '1';
    }
    else
    {
        var check_status = '0';
    }

    $.post("maintenance.php", {
        id: check_status
    },
    function (data, status) {
        alert("Sukses melakukan maintenance, sekarang web tidak dapat/dapat kembali diakses oleh pengunjung"); 
        $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}

// CHANGE THEME BASED ON REVENUE
function SetTheme(id) {

    $('.records_content').html('');
    if(id==0)
    {   
        $('body')[0].style.backgroundImage = '';
        $('body')[0].style.backgroundColor= '#f4f8ff';
        $('body')[0].style.color = '#000000';
    }
    else
    {
        $.post("../function/revenue/readRevenueDetails.php",
        {
            id:id
        },
        function (data, status) {
        // Parse json data
        var revenue = JSON.parse(data);
        $('body')[0].style.backgroundImage = 'url(../img/revenue/background-lv2/'+revenue.revenue_image_bg_side+')';
        $('body')[0].style.color = revenue.revenue_paragraph_color;
    }
    );   
    }
    ChangeColor(id);
}

function ResetActivePage(ele){
    $( ".active-page" ).removeClass('active-page');
    $(ele).addClass('active-page');
}

</script>

<script src="../js/bootstrap/bootstrap.min.js"></script>
<script src="../js/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.4.0/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="../js/bootstrap/bootstrap-filestyle.min.js"> </script>
<script type="text/javascript">
    $(".add-image").filestyle({text: 'Unggah Gambar'});
    $(".update-image").filestyle({text: 'Ubah Gambar'});
    $(".add-file").filestyle({text: 'Unggah File'});
    $(".update-file").filestyle({text: 'Ubah File'});
</script>
</body>
</html>