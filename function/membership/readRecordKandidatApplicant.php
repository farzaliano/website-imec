<?php 
	session_start();
	require '../dbc.php';
	require '../query.php';

	$revenue = 5;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_image_bg_main, revenue_image_bg_side, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$background_image_link = "../img/revenue/membership/";

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	$main_background = $data_homepage[0]["revenue_image_bg_main"];
	$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];

	$main_button = $data_homepage[0]["revenue_button_background_color"];
	$font_button =  $data_homepage[0]["revenue_button_font_color"];

	if (isset($_SESSION['idm'])) {

		$id = $_SESSION['idm'];
	}

	$query_data_result = "SELECT member_id, nama, email from member WHERE applicant_id = ?";

	$params = array("s" , $id);

	$data_result = queryReadAll($query_data_result,$params);

	// Content
	$side_menu_id = "membership";

	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";
	$params = array("s", $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	$content_index = 100;

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}
?>

<div class="table-responsive-sm table-responsive-md table-responsive-lg table-responsive-xl py-4">
	<label class="editableLabel h2 title-content mb-3" 
	  style="text-transform: uppercase; color: <?= $title_color ?>;" 
	   id="content<?= $content_index ?>" 
	   contentID=<?= $content_title[57]["content_id"] ?> 
	   for="content<?= $content_index ?>_input"><?= $content_title[57]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="255" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
	<?php $content_index++; ?>

	 <label class="editableLabel p title-content d-block" 
		   style="color: <?= $paragraph_color ?>" 
		   id="content<?= $content_index ?>" 
		   contentID=<?= $content_title[58]["content_id"] ?> 
		   for="content<?= $content_index ?>_input"><?= $content_title[58]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="255" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
		<?php $content_index++; ?>

	  <table id="kandidat_applicant_table" class="table table-striped mt-5 text-center">
	    <thead>
	      <tr>
	        <th>								
	        	<label class="editableLabel p title-content" 
				  style="text-transform: uppercase; color: <?= $title_color ?>;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[59]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[59]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php $content_index++; ?>
			</th>
	        <th>											
	        	<label class="editableLabel p title-content" 
				  style="text-transform: uppercase; color: <?= $title_color ?>;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[60]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[60]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php $content_index++; ?>
			</th>
	        <th>											
	        	<label class="editableLabel p title-content" 
				  style="text-transform: uppercase; color: <?= $title_color ?>;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[61]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[61]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php $content_index++; ?>
			</th>
	      </tr>
	    </thead>
		    <tbody style="background-color: <?= $main_button ?>">
		    <?php if (!empty($data_result)): ?>
			     <?php foreach ($data_result as $row): ?>
				      <tr style="cursor: pointer; color: <?= $font_button ?>;">
				        <td align="center"><?= $row["member_id"] ?></td>
				        <td align="center"><?= $row["email"] ?></td>
				        <td align="center"><?= $row["nama"] ?></td>
				      </tr> 
			     <?php endforeach ?>
			 <?php else: ?>
			      	<tr style="color: <?= $font_button ?>">
			      		<td align="center" class="text-center" colspan=4>
							<label class="editableLabel h4 title-content" 
								   style="text-transform: uppercase; color: <?= $font_button ?>;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[62]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[62]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
			      		</td>	
			        </tr>	    
		    <?php endif ?>
		    </tbody>
	  </table>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$('#kandidat_applicant_table').DataTable();
	} );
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
			// "use strict";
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