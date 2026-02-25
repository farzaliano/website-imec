<?php 
    session_start();
    require '../function/dbc.php';
    require '../function/query.php';

    // Maintenance
    $query_data_maintenance = "SELECT status FROM maintenance";
    $data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: ../maintenance_page");
        exit;
    }
    
    $revenue = 1;

    // Link
    $footer_image_social_link = "../img/footer/social/";
    $footer_image_app_link = "../img/footer/app/";
    // $background_image_link = "../img/revenue/background-lv2/";
    $ads_link = "../img/iklan/";
    $loading_link = "../img/loading/";
    $registrasi_link = "../pendaftaran";
    $navigasi_logo = "../img/";
    $logo_link = "../";

    // Program Pelatihan Link
    $revenue1 = 2;

    $query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = ? ORDER BY position";

    $params = array("i" , $revenue1);

    $data_menu_order1 = queryReadAll($query_side_menu_order1,$params);

    $pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];
  
    // Content
    $side_menu_id = 7;

    $query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

    $params = array("i" , $side_menu_id);

    $content_title = queryReadAll($query_content_title,$params);

    if (empty($content_title)) {
        header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
        exit;
    }

    $content_index = 0;

    // Side menu order Judul + position
    $query_side_menu_order = "SELECT side_menu_name, position FROM side_menu WHERE revenue_id = ? AND side_menu_id = ?  ORDER BY position";

    $params = array("ii" ,$revenue ,$side_menu_id);

    $data_menu_order = queryReadAll($query_side_menu_order,$params);

    if (empty($data_menu_order)) {
        header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
        exit;
    }

    $side_menu_order = $data_menu_order[0]["position"];

    // Jadwal
    $query_data_jadwal = "SELECT MONTHNAME(CURRENT_DATE()) as cur_month, session, title, event_info,
                            start_event, end_event
                            FROM event_calendar 
                            WHERE end_event >= now()
                            ORDER BY title,start_event";

    $data_jadwal = query($query_data_jadwal);
    $check_rows = check_rows($query_data_jadwal);

    $query_data_jadwal_cmb = "SELECT DISTINCT title FROM event_calendar ORDER BY title";
    $data_jadwal_cmb = query($query_data_jadwal_cmb);
?>

<?php include '../template_header.php' ?>

    <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/web/sidebar.css">
    <link rel="stylesheet" href="../css/web/navigation.css">
    <link rel="stylesheet" href="../css/web/footer.css">
    <link rel="stylesheet" href="../css/web/index.css">
    <link rel="stylesheet" href="../css/fullcalendar.css">
    <link rel="stylesheet" href="../css/web/loading.css">
    <link rel="stylesheet" href="../css/web/iklan.css">
    <link rel="stylesheet" href="../css/animate.min.css">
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
        /* Glow kiri memanjang */
        radial-gradient(
            1000px 400px at 20% 10%,
            rgba(61, 0, 104, 0.9),
            rgba(60, 0, 80, 0.1) 70%,
            transparent 100%
        ),

        /* Glow kanan memanjang */
        radial-gradient(
            900px 450px at 85% 10%,
           rgba(61, 0, 104, 0.9),
            rgba(60, 0, 80, 0.1) 70%,
            transparent 100%
        ),

        /* Garis diagonal tajam */
        linear-gradient(
            155deg,
           rgba(61, 0, 104, 0.9),
            rgba(200, 0, 255, 0.35) 5%,
            rgba(0, 0, 0, 0) 15%
        ),

        /* Fade hitam bawah */
        linear-gradient(
            180deg,
            transparent 40%,
            black 90%
        );

    filter: blur(35px);
    animation: auroraMove 12s ease-in-out infinite alternate;
}
</style>
</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>
  <div class="content-lv2">
    
  <?php include '../template_sidebar_sertifikasi.php' ?>

		<div class="column content">
          <div class="container ml-2 mt-5">
            <div class="row">
                <label data-aos="fade-down" 
                       data-aos-duration="2500" 
                       class="editableLabel h2 col-md-11 mb-4 ml-0 p-0" 
                       style="color: white; text-transform: uppercase; font-weight: bold;" 
                       id="content<?= $content_index ?>" 
                       contentID=<?= $content_title[0]["content_id"] ?> 
                       for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                       
                    <?php $content_index++; ?>    
                <div data-aos="fade-up" 
                     data-aos-duration="2500" id="calendar" class="col-md-12 p-4 rounded mb-5" style="background-color: white;"></div>

                <div  class="col-md-12 mb-5">
                     <div class="row">
                        <div class="col-md-12 mb-3 ">
                            <label data-aos="fade-down" 
                                 data-aos-duration="2500" 
                                 data-aos-offset="500"
                                 class="editableLabel h3 title-content pb-3" 
                                 style="color: <?= $title_color ?>" 
                                 id="content<?= $content_index ?>" 
                                 contentID=<?= $content_title[1]["content_id"] ?> 
                                 for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                              <?php $content_index++; ?>
                            <select data-aos="fade-up" 
                                    data-aos-duration="2500"
                                    data-aos-offset="500" id="cmbCategory" name="cmbCategory" class="form-control">
                                   <option class="dropdown-item" value="">ALL</option> 
                                <?php foreach ($data_jadwal_cmb as $row): ?>
                                   <option class="dropdown-item" value="<?= $row["title"] ?>"><?= $row["title"] ?></option> 
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <label data-aos="fade-left" 
                           data-aos-duration="2500"
                           data-aos-offset="-500"
                           class="editableLabel h3 my-4" 
                           style="color: <?= $paragraph_color ?>; text-transform: uppercase; font-weight: bold;" 
                           id="content<?= $content_index ?>" 
                           contentID=<?= $content_title[2]["content_id"] ?> 
                           for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                      <?php $content_index++; ?>
                         <div data-aos="fade-right" 
                         data-aos-duration="2500"
                         data-aos-offset="600" id="description-calendar" class="container-fluid">

                        <?php if ($check_rows > 0): ?>
                        <?php foreach ($data_jadwal as $row): ?>
                              <div class="mb-5">
                                  <?php if ($row["session"] != ""): ?>
                                      <div class="h2 mb-3" style="color: <?= $title_color ?>"><?= $row["title"]." - ".$row["session"] ?></div>
                                  <?php else: ?>
                                      <div class="h2 mb-3" style="color: <?= $title_color ?>"><?= $row["title"]?></div>
                                  <?php endif ?>
                                      <ul class="list-group">
                                         
                                          <li class="list-group-item">
                                              <label class="editableLabel h4 d-block" 
                                                     style="display:block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[4]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                  <?php $content_index++; ?>
                                                  <p class="text-left p" style="text-transform: capitalize; overflow-y: auto;"><?= $row["session"] ?></p>   

                                          </li>
                                          <li class="list-group-item">
                                              <label class="editableLabel h4 d-block" 
                                                     style="display:block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[6]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                  <?php $content_index++; ?>

                                              <label class="editableLabel h6" 
                                                    style="display:inline-block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[7]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Date]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                     <span style="display:inline-block; text-transform: capitalize;"> <?= date("d F Y H:i", strtotime($row["start_event"])) ?></span>
                                                     <?php $content_index++; ?>
                                          </li>
                                          <li class="list-group-item">
                                              <label class="editableLabel h4 d-block" 
                                                     style="display:block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[9]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[9]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                  <?php $content_index++; ?>

                                              <label class="editableLabel h6" 
                                                    style="display:inline-block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[10]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[10]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Date]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                     <span style="display:inline-block; text-transform: capitalize;"> <?= date("d F Y H:i", strtotime($row["end_event"]))  ?></span>
                                                     <?php $content_index++; ?>
                                          </li>
                                          <li class="list-group-item">
                                              <label class="editableLabel h4 d-block" 
                                                     style="display:block; text-transform: capitalize;" 
                                                     id="content<?= $content_index ?>" 
                                                     contentID=<?= $content_title[12]["content_id"] ?> 
                                                     for="content<?= $content_index ?>_input"><?= $content_title[12]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                                  <?php $content_index++; ?>

                                              <p class="text-left p" style="text-transform: capitalize; overflow-y: auto;"><?= $row["event_info"] ?></p>   
                                          </li>
                                      </ul>
                              </div>
                          <?php endforeach ?>
                      <?php else: ?>
                              <div class="mb-5">
                                <label class="editableLabel h2 mb-3" 
                                       style="color: <?= $title_color ?>; text-transform: uppercase;" 
                                       id="content<?= $content_index ?>" 
                                       contentID=<?= $content_title[13]["content_id"] ?> 
                                       for="content<?= $content_index ?>_input"><?= $content_title[13]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                    <?php $content_index++; ?>
                            </div>
                      <?php endif ?>

                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>

  <?php include '../template_footer.php'; ?>

    <div class="modal fade" id="view_modal_jadwal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="z-index: 10005">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                    <div class="row justify-content-end">
                      <div class="col-8 text-left">
                        <label class="editableLabel h4 mt-3 px-0" 
                               style="color: <?= $title_color ?>; text-transform: uppercase; font-weight: bold;" 
                               id="content<?= $content_index ?>" 
                               contentID=<?= $content_title[14]["content_id"] ?> 
                               for="content<?= $content_index ?>_input"><?= $content_title[14]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-3 px-0" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                            <?php $content_index++; ?>       
                      </div>            
                      <div class="col-3 text-right p-3 mr-3">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;"><i class="fa fa-window-close"></i></span></button>                      
                      </div> 
                    </div>

                    <div class="modal-body" style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
           background-size: cover;
           -webkit-background-size: cover;
             -moz-background-size: cover;
             -o-background-size: cover;
              background-size: cover; color: <?= $paragraph_color ?>">
                            <div class="mb-5 pt-2 mx-0 px-0 text-center">
                                <label name="view_event_title" id="view_event_title" class="h2 mb-1 d-block text-center" style="text-transform: uppercase; font-weight: bold;"></label>
                                <label name="view_event_session" id="view_event_session" class="h4 d-block text-center" style="text-transform: uppercase; font-weight: bold;"></label>
                            </div>


                            <div class="container-fluid">
                                <div class="row my-4 text-center">
                                    <div class="col-sm-6 col-md-6 col-lg-6 my-3">
                                          <label  class="editableLabel h4" 
                                               style="color: <?= $title_color ?>; text-transform: uppercase; font-weight: bold;" 
                                               id="content<?= $content_index ?>" 
                                               contentID=<?= $content_title[15]["content_id"] ?> 
                                               for="content<?= $content_index ?>_input"><?= $content_title[15]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                            <?php $content_index++; ?>
                                        <label name="view_event_start_date" id="view_event_start_date" class="h5 ml-2 mb-3 d-block text-center"></label>  
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 my-3">
                                          <label  class="editableLabel h4" 
                                               style="color: <?= $title_color ?>; text-transform: uppercase; font-weight: bold;" 
                                               id="content<?= $content_index ?>" 
                                               contentID=<?= $content_title[17]["content_id"] ?> 
                                               for="content<?= $content_index ?>_input"><?= $content_title[17]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                            <?php $content_index++; ?>
                                        <label name="view_event_end_date" id="view_event_end_date" class="h5 ml-2 mb-3 d-block text-center"></label>
                                    </div>
                                </div>
                            </div>
                            <label   class="editableLabel h4" 
                                     style="color: <?= $title_color ?>; text-transform: uppercase; font-weight: bold;" 
                                     id="content<?= $content_index ?>" 
                                     contentID=<?= $content_title[19]["content_id"] ?> 
                                     for="content<?= $content_index ?>_input"><?= $content_title[19]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                                  <?php $content_index++; ?>
                            <textarea name="view_event_description" id="view_event_description" class="form-control text-justify" rows="10" readonly style="resize:none; background-color: transparent; color: <?= $paragraph_color ?>; border: none;"></textarea>
                    </div>
                    <div class="modal-footer">
                            <label name="view_event_last" id="view_event_last" class="p my-2 d-block" style="color: red; text-transform: uppercase; font-weight: bold;"></label>
                    </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap/bootstrap.min.js"></script>
    <script src="../js/web/navigation.js"></script>
    <script src="../js/web/sidebar.js"></script>
    <script src="../js/moment.js"></script>
    <script src="../js/fullcalendar.js"></script>
    <script src="../js/web/sertifikasi/jadwal.js"></script>
    <script src="../js/web/iklan.js"></script>
    <script src="../js/web/index.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>

    <script>
	   AOS.init({ once: true, disable: 'mobile' });
	 </script>
  
  <?php if( isset($_SESSION["bypass"]))
{ ?>
  <script type="text/javascript">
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
      if (e.keyCode != 13 && e.keyCode != null) 
      {
        return;
      }
      "use strict";
      $(this)
      .hide()
      .toggleClass("form-control");
      var myid = (this).id;
      // $('span[class=span-caption]')
      $('#' + $(this).attr('spanCaptionID'))
      .text($(this).val())
      .show();
      $('span[for=' + myid + ']')
      .show();
    });

    $('.blur2').on('blur keyup ', function(e) {
      if (e.keyCode != 13 && e.keyCode != null) 
      {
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
      "use strict";

      $('#' + $(this).attr('forLabel')).hide();
      $('#' + $(this).attr('for'))
      .val($('#' + $(this).attr('forLabel')).text())
      .toggleClass("form-control")
      .show()
      .focus();
    });


    

    function changeSideMenuCaption(id, value)
    {
      $body = $("body");
      $body.addClass("loading");

      var side_menu_id = id;
      var side_menu_name = value;

      $.post("../function/side_menu/updateSideMenuDetails.php", 
      {
        side_menu_id: side_menu_id,
        side_menu_name: side_menu_name,

      },
      function (data, status) { 
        if (data == "success")
        { 
          alert("Success ubah data " + side_menu_name);
        }
        else if(data =="failed")
        {
          alert("Gagal ubah data " + side_menu_name);
        }
        $body.removeClass("loading");
      
      });
    }

    function changeLabelCaption(id, value)
    {
      $body = $("body");
      $body.addClass("loading");

      var content_id = id;
      var content_name = value;

      $.post("../function/content/updateContentDetails.php", 
      {
        content_id: content_id,
        content_name: content_name,

      },
      function (data, status) {

        if (data == "success")
        { 
          alert("Success ubah data " + content_name);

        }
        else if(data =="failed")
        {
          alert("Gagal ubah data " + content_name);
        }
        $body.removeClass("loading");
      
      });
    }

    $('#btn_side_menu_order').show();

    function GetSideMenuOrder(id)
    {

      var revenue_id = id;
      $.post("../function/side_menu/readSideMenuOrder.php", 
      {
        revenue_id: revenue_id,
      },function(data){
        $("#buttonSideMenuOrder").html(data);
        $("#sort_modal_sideMenu ").modal("show");
      });
    } 
    </script>
  <?php } ?>
</body>
</html>

