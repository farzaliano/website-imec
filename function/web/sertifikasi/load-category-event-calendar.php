<?php  
session_start();
require '../../dbc.php';
require '../../query.php';

if (isset($_GET["filter"])) {

    $filter = mysqli_escape_string($dbconn, $_GET["filter"]);

  if ($filter != "") {
      $query_data_jadwal = "SELECT MONTHNAME(CURRENT_DATE()) as cur_month, session, title, event_info,
                          start_event, end_event
                          FROM event_calendar 
                          WHERE end_event >= now() AND title like ?
                          ORDER BY title,start_event";

      $params = array("s" , $filter);

      $data_jadwal = queryReadAll($query_data_jadwal,$params);
  }
  else {
    $query_data_jadwal = "SELECT MONTHNAME(CURRENT_DATE()) as cur_month, session, title, event_info,
                            start_event, end_event 
                            FROM event_calendar 
                            WHERE end_event >= now()
                            ORDER BY title,start_event";

    $data_jadwal = query($query_data_jadwal);            
  }

}
else
{
  $query_data_jadwal = "SELECT MONTHNAME(CURRENT_DATE()) as cur_month, session, title, event_info,
                          start_event, end_event
                          FROM event_calendar 
                          WHERE end_event >= now()
                          ORDER BY title,start_event";

   $data_jadwal = query($query_data_jadwal);               

}
    $revenue = 1;

    $query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color FROM revenue WHERE revenue_id = ?";

    $params = array("i" , $revenue);

    $data_homepage = queryReadAll($query_data_homepage,$params);

    $title_color = $data_homepage[0]["revenue_title_color"];
    $paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

    $check_rows = count($data_jadwal);

    // Content
    $side_menu_id = 7;

    $query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

    $params = array("i" , $side_menu_id);

    $content_title = queryReadAll($query_content_title,$params);

    $content_index = 100;

    if (empty($content_title)) {
        header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
        exit;
    }

?>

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

        // Update details by requesting to the server using AJAX
        $.post("../function/side_menu/updateSideMenuDetails.php", 
        {
          side_menu_id: side_menu_id,
          side_menu_name: side_menu_name,

        },
        function (data, status) {

          if (data == "success")
          { 

            alert("Success ubah data " + side_menu_name);
        // Validation Success
        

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
      // alert("id is : "+ id);


      $body = $("body");
      $body.addClass("loading");

      var content_id = id;
      var content_name = value;

        // Update details by requesting to the server using AJAX
        $.post("../function/content/updateContentDetails.php", 
        {
          content_id: content_id,
          content_name: content_name,

        },
        function (data, status) {

          if (data == "success")
          { 

            alert("Success ubah data " + content_name);
        // Validation Success
        

        }
        else if(data =="failed")
        {
          alert("Gagal ubah data " + content_name);
        }
        $body.removeClass("loading");
      
    });
      }
    </script>
  <?php } ?>