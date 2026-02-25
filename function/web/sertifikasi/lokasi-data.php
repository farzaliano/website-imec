<?php  
	session_start();
	require '../../../function/dbc.php';
	require '../../../function/query.php';

	$province = $_POST["province"];
	$revenue = 1;
	$status = '1';

	// Lokasi
	$query_data_lokasi = "SELECT * FROM lokasi WHERE province = ? AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?)";

	$params = array("ss" , $province, $status);

	$data_lokasi = queryReadAll($query_data_lokasi,$params);

	$count_lokasi = count($data_lokasi);

	$url_image = '../img/lokasi/';

	// Revenue
	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	// Content
	$side_menu_id = 6;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	$content_index = 10;
?>
<style>
    h3.school_name {
      padding-bottom: 15px;
      border-bottom: 3px solid <?= $paragraph_color ?>;  
    }
    
    ul li.list-group-item {
        background-color: transparent;
		border-top: 0;
		border-bottom: 0;
    }
    
	ul li.list-group-item label{
		color: <?= $title_color ?>;
	}
	
	ul li.list-group-item span{
		color: <?= $paragraph_color ?>;
	}
</style>
<label class="editableLabel h4" 
	   style="color: <?= $paragraph_color ?>" 
	   id="content<?= $content_index ?>" 
	   contentID=<?= $content_title[2]["content_id"] ?> 
	   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
	   <h4 style="display:inline-block; color: <?= $paragraph_color ?>"><span style="color: <?= $title_color ?>"><?= $province ?></span> : <?= $count_lokasi ?></h4>
	<?php $content_index++; ?>

<?php if ($count_lokasi > 0): ?>
<div class="container-fluid">

	<?php foreach ($data_lokasi as $row): ?>

	<h3 class="school_name" style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase; margin-top: 50px; text-align:right;"><?= $row["school_name"] ?></h3>

	<?php if ($row["lokasi_image"] != ""): ?>
	<div class="image-box mb-5">
		<img title="<?= $row["school_name"] ?>" src="<?= $url_image.$row["lokasi_image"]?>">
	</div>
    <?php endif ?>
		<ul class="list-group list-group-flush">
			<li class="list-group-item">
				<label class="editableLabel h4" 
				   style="text-transform: capitalize;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[3]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				   <span style="display:block;"><?= $row["owner"] ?></span>
				<?php $content_index++; ?>
			</li>
			<li class="list-group-item">
				<label class="editableLabel h4" 
				   style="color:text-transform: capitalize;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[4]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				   <span style="display:block;"><?= $row["city"] ?></span>
				<?php $content_index++; ?>
			</li>
			<li class="list-group-item">
				<label class="editableLabel h4" 
				   style="color: text-transform: capitalize;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[5]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				   <span style="display:block;"><?= $row["address"] ?></span>
				<?php $content_index++; ?>
			</li>
			<li class="list-group-item">
				<label class="editableLabel h4" 
				   style="color: text-transform: capitalize;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[6]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				   <span style="display:block;"><?= $row["phone"] ?></span>
				<?php $content_index++; ?>
			</li>
		</ul>
	<?php endforeach ?>
</div>

<?php else: ?>

<div class="container-fluid mx-0 my-4">
	<label class="editableLabel h4" 
		   style="text-transform: uppercase; color:<?=$paragraph_color;?>; font-weight: bold;" 
		   id="content<?= $content_index ?>" 
		   contentID=<?= $content_title[7]["content_id"] ?> 
		   for="content<?= $content_index ?>_input"><?= $content_title[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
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
			// alert("id is : "+ id);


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

	
