<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$revenue = 2;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	// Content
	$side_menu_id = 30;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id =  ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 200;

	// Genre
	$genre_id = $_POST['id'];

	$query_data_genre = "SELECT genre_id FROM genre WHERE genre_name = ?";

	$params = array("s" , $genre_id);

	$data_genre = queryReadAll($query_data_genre,$params);

	// Level
	$query_data_level = "SELECT * FROM grade_map g JOIN exam e ON g.exam_id = e.exam_id WHERE genre_id = ? AND exam_category != ?";

	$params = array("is" , $data_genre[0]['genre_id'], 'certificate');

	$data_level = queryReadAll($query_data_level,$params);
?>

<label  class="editableLabel h3 title-content my-4" 
	    style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;" 
	    id="content<?= $content_index ?>" 
	    contentID=<?= $content_title[2]["content_id"] ?> 
	   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
	<?php $content_index++; ?>

	<select class="form-control"
	        id="cmbGrade" 
	        name="cmbGrade" >
	   <option value="">Pilih Level</option>
	   <?php foreach ($data_level as $row): ?>
	   		<option value="<?= $row["exam_name"] ?>"><?= $row["exam_name"] ?></option>
	   <?php endforeach ?>
	</select>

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
		</script>
	<?php } ?>