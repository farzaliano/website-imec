<?php  
session_start();
require '../../dbc.php';
require '../../query.php';

if (isset($_POST['genre'])) 
{
	$genre = $_POST['genre'];
}
else
{
	echo "error";
}
	// Revenue
	$revenue = 1;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, revenue_image_bg_main, revenue_image_bg_side, revenue_name FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
	$button_color = $data_homepage[0]["revenue_button_background_color"];
	$font_color = $data_homepage[0]["revenue_button_font_color"];
	$main_background = $data_homepage[0]["revenue_image_bg_main"];
	$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];
	

	// Content
	$category_content = 'form';

	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $category_content);

	$content_title = queryReadAll($query_content_title,$params);

	$content_index = 10000;

?>


<?php if ($genre == 'CL'): ?>
	
	<label 	class="editableLabel" 
			 style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
			   id="content<?= $content_index ?>" 
			   contentID=<?= $content_title[2]["content_id"] ?> 
			   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
			<?php $content_index++; ?>
	<select class="form-control" name="formulir_form" id="formulir_form">
		<option value = "">Pilih Form</option>
		<option value = "SGE">Solo Grade Exams (Digital Exam Only)</option>
		<!-- <option value = "SPC">Solo Performance Certificate (Live Exam Only)</option> -->
		<!-- <option value = "DCC">Duet & Choral Certificate (Live Exam Only)</option> -->
		<!-- <option value = "GRC">Group Certificate (Live Exam Only)</option> -->
	</select>

<?php elseif($genre == 'RP'): ?>

	<label 	class="editableLabel" 
			 style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
			   id="content<?= $content_index ?>" 
			   contentID=<?= $content_title[2]["content_id"] ?> 
			   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
			<?php $content_index++; ?>
	<select class="form-control" name="formulir_form" id="formulir_form">
		<option value = "">Pilih Form</option>
		<option value = "SGE">Solo Grade Exams (Digital Exam Only)</option>
		<!-- <option value = "SPC">Solo Performance Certificate (Live Exam Only)</option> -->
		<!-- <option value = "GRC">Band Exam / Group Certificate (Live Exam Only)</option> -->
	</select>

<?php elseif($genre == 'TH'): ?>

	<label 	class="editableLabel" 
			 style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
			   id="content<?= $content_index ?>" 
			   contentID=<?= $content_title[2]["content_id"] ?> 
			   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
			<?php $content_index++; ?>
	<select class="form-control" name="formulir_form" id="formulir_form">
		<option value = "">Pilih Form</option>
		<option value = "TGE">Theory / Written Grade Exam</option>
	</select>

	<?php elseif($genre == 'DR'): ?>

    <label class="editableLabel" 
         style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
           id="content<?= $content_index ?>" 
           contentID=<?= $content_title[2]["content_id"] ?> 
           for="content<?= $content_index ?>_input">
           <?= $content_title[2]["content_name"] ?>
    </label>
    <span class="editableLabel2" forLabel="content<?= $content_index ?>" 
          for="content<?= $content_index ?>_input" 
          style="color: blue; display: none">
          <u class="float-right" style="cursor: pointer;">[Edit]</u>
    </span>

    <input value="" type="text" id="content<?= $content_index ?>_input" 
           name="content<?= $content_index ?>_input" 
           class="blur2" maxlength="100" 
           onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" 
           style="display: none">

    <?php $content_index++; ?>

    <select class="form-control" name="formulir_form" id="formulir_form">
        <option value="">Pilih Form</option>
        <option value="DRM">Drama Exam (Live Exam Only)</option>
    </select>

<?php else: ?>

<label 	class="editableLabel" 
			 style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
			   id="content<?= $content_index ?>" 
			   contentID=<?= $content_title[2]["content_id"] ?> 
			   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
			<?php $content_index++; ?>
	<select class="form-control" name="formulir_form" id="formulir_form">
		<option value = "">Pilih Form</option>
		<option value = "MDP">Music Diploma</option>
	</select>

<?php endif ?>

<script type="text/javascript">
	
	$("#formulir_form").change(function () {
	  if ( $('#form-type').children().length > 0 ) {
	      Swal.fire({
	        type: "warning",

	        title: "Form Belum Diganti",

	        text: "Silahkan pilih button 'LIHAT FORM REGISTRASI' untuk mengganti Form Pendaftaran",
	      });  
	  }
	});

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

			$.post("function/side_menu/updateSideMenuDetails.php", 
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

			$.post("function/content/updateContentDetails.php", 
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
			$.post("function/side_menu/readSideMenuOrder.php", 
			{
				revenue_id: revenue_id,
			},function(data){
				$("#buttonSideMenuOrder").html(data);
				$("#sort_modal_sideMenu	").modal("show");
			});
		}
		</script>
	<?php } ?>