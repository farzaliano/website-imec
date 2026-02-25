<?php  

	session_start();

	require '../dbc.php';

	require '../query.php';



	$revenue = 5;

	$query_data_homepage = "SELECT * FROM revenue WHERE revenue_id = $revenue";



	$data_homepage = query($query_data_homepage);



	$background_image_link = "../img/revenue/background-lv2/";



	$title_color = $data_homepage[0]["revenue_title_color"];

	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];



	$main_background = $data_homepage[0]["revenue_image_bg_main"];

	$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];



	$main_button = $data_homepage[0]["revenue_button_background_color"];

	$font_button =  $data_homepage[0]["revenue_button_font_color"];
    
    $count_voucher = 0;


	if (isset($_SESSION['idm'])) {



		$id = $_SESSION['idm'];

		$kode = substr($id, 4, 2);

		$status = '1';



		if ($kode == "02") {



			$query_data_voucher = "SELECT * FROM voucher m join member_voucher d on m.voucher_id = d.voucher_id  WHERE (member_id = ? AND status = ?) AND ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) ORDER BY voucher_receive_date";



			$params = array("sss" , $id, $status, $status);



			$data_voucher = queryReadAll($query_data_voucher,$params);

			$count_voucher = count($data_voucher);

		}

		else

		{

			$query_data_voucher = "SELECT * FROM voucher m join applicant_voucher d on m.voucher_id = d.voucher_id  WHERE (applicant_id = ? AND status = ?) AND ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) ORDER BY voucher_receive_date";



			$params = array("sss" , $id, $status, $status);



			$data_voucher = queryReadAll($query_data_voucher,$params);

			$count_voucher = count($data_voucher);

		}

	}



	$voucher_image_link = "../img/membership/voucher/";



	// Content

	$side_menu_id = "membership";



	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s", $side_menu_id);



	$content_title = queryReadAll($query_content_title,$params);



	$content_index = 300;



	if (empty($content_title)) {

    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;

    	exit;

	}	

?>



<?php if ($count_voucher > 0): ?>

<div class="py-4">



	<label class="editableLabel h2 title-content mb-3" 

	   style="text-transform: uppercase; color: <?= $title_color ?>;" 

	   id="content<?= $content_index ?>" 

	   contentID=<?= $content_title[17]["content_id"] ?> 

	   for="content<?= $content_index ?>_input"><?= $content_title[17]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

	<?php $content_index++; ?>



	<!-- <h1 class="mb-3" style="text-transform: uppercase; color: <?= $title_color ?>;">Voucher</h1> -->

</div>

<div class="mt-3 row">

<?php foreach ($data_voucher as $row): ?>

	<div class="mb-5 col-sm-12 col-md-6 col-lg-6">

		<h2 style="text-transform: uppercase; color: <?= $title_color ?>;"><?= $row["voucher_name"] ?></h2>

		<?php if ($row["voucher_image"] != ""): ?>

			<div class="box my-4">

				<div class="image-box mb-5">	

					<img src="<?=$voucher_image_link.$row["voucher_image"]?>">

				</div>

			</div>

			<?php endif ?>	

            <ul class="px-0">

                <li class="mb-4" style="color:<?= $title_color ?>;">

                    <h5 style="color: <?= $title_color ?>;">Diterima pada tanggal : </h5><span style="color:<?= $paragraph_color ?>;"><?= date("d F Y", strtotime($row["voucher_receive_date"])) ?></span>

                </li>

                <li class="mb-4" style="color:<?= $title_color ?>;">

		            <h5 style="color: <?= $title_color ?>;">Berlaku hingga tanggal : </h5><span style="color:<?= $paragraph_color ?>;"><?= date("d F Y", strtotime($row["voucher_expire_date"])) ?></span>

                </li>

                <li class="mb-4 text-justify" style="color:<?= $title_color ?>;">

                    <h5 style="color: <?= $title_color ?>;">Informasi voucher : </h5><span style="color:<?= $paragraph_color ?>;"><?= $row["voucher_info"] ?></span>

                    <hr>

                <label class="editableLabel p title-content mb-3" 

                    style="color: <?= $title_color ?>;" 

                id="content<?= $content_index ?>" 

                contentID=<?= $content_title[18]["content_id"] ?> 

                for="content<?= $content_index ?>_input"><?= $content_title[18]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

                <?php $content_index++; ?>

                </li>

            </ul>

	</div>

<?php endforeach ?>

<?php else: ?>

<div class="mt-5">

	<label class="editableLabel h2 title-content mb-3" 

	   style="text-transform: uppercase; color: <?= $title_color ?>;" 

	   id="content<?= $content_index ?>" 

	   contentID=<?= $content_title[17]["content_id"] ?> 

	   for="content<?= $content_index ?>_input"><?= $content_title[17]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

	<?php $content_index++; ?>

</div>

<div class="mt-5">

	<label class="editableLabel h3 title-content" 

	   style="text-transform: uppercase; color: <?= $title_color ?>;" 

	   id="content<?= $content_index ?>" 

	   contentID=<?= $content_title[19]["content_id"] ?> 

	   for="content<?= $content_index ?>_input"><?= $content_title[19]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

	<?php $content_index++; ?>

</div>

<?php endif ?>

</div>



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