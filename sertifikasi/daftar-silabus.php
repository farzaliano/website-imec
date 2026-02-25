<?php  

session_start();

require '../function/dbc.php';

require '../function/query.php';



	// Maintenance

	$query_data_maintenance = "SELECT status FROM maintenance";

	$data_maintenance = query($query_data_maintenance);



    if($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"]))

    {

        header("Location: ../maintenance_page");

        exit;

    }

   

    // Silabus

	$query_data_result = "SELECT file_name, file_info, file_url, user_update_date FROM file where file_category = ? ORDER BY user_update_date DESC";



	$params = array("s", "syllabus");



	$data_result = queryReadAll($query_data_result,$params);



	// Silabus Digital

	$query_data_result_digital = "SELECT file_name, file_info, file_url, user_update_date FROM file where file_category = ? ORDER BY user_update_date DESC";



	$params_digital = array("s", "digital syllabus");



	$data_result_digital = queryReadAll($query_data_result_digital,$params_digital);





	$revenue = 1;



	// Link

	$footer_image_social_link = "../img/footer/social/";

	$footer_image_app_link = "../img/footer/app/";

	$background_image_link = "../img/revenue/background-lv2/";

	$syllabus_link	= "../img/syllabus/";

	$loading_link = "../img/loading/";

	$ads_link = "../img/iklan/";

	$registrasi_link = "../pendaftaran";

	$navigasi_logo = "../img/";

	$logo_link = "../";



	// Program Pelatihan Link

	$revenue1 = 2;

	$query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = $revenue1  ORDER BY position";

	$data_menu_order1 = query($query_side_menu_order1);

	$pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];



	// Content

	$side_menu_id = 1;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = $side_menu_id";

	$content_title = query($query_content_title);



	$side_menu_category1 = 'syllabus';

	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = '$side_menu_category1'";

	$content_title = query($query_content_title);



	$content_index = 0;



	// Side menu order Judul + position

	$side_menu_order = -1;

?>



<?php include '../template_header.php' ?>



	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">

    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

	<link rel="stylesheet" href="../css/web/sidebar.css">

	<link rel="stylesheet" href="../css/web/navigation.css">

	<link rel="stylesheet" href="../css/web/syllabus.css">

	<link rel="stylesheet" href="../css/web/footer.css">

	<link rel="stylesheet" href="../css/web/index.css">

	<link rel="stylesheet" href="../css/web/loading.css">

	<link rel="stylesheet" href="../css/web/iklan.css">

	<link rel="stylesheet" href="../css/web/overlay-image.css">

	<link rel="stylesheet" href="../css/animate.min.css">

	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<link rel="stylesheet" type="text/css" href="../css/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css"/>

</head>



<?php include '../template_navbar.php' ?>



	<div class="content-lv2">



		<?php include '../template_sidebar_sertifikasi.php' ?>



		<div class="column content">

			<h3 data-aos="fade-down" 

					   data-aos-duration="2500"  

					   class="editableLabel h3 title-content mb-4 " 

					   style="color:<?=$title_color;?>; font-weight: 

					   bold; text-transform: uppercase;">Daftar Silabus</h3>



				<!-- Syllabus -->

				<div class="table-responsive-sm table-responsive-md table-responsive-lg table-responsive-xl py-4" style="color: <?= $font_color ?>">

					<h4 data-aos="fade-down" 

					   data-aos-duration="2500"  

					   class="editableLabel h4 title-content mb-4 " 

					   style="color:<?=$title_color;?>; font-weight: 

					   bold; text-transform: uppercase;">Silabus</h4>



					<table id="syllabus" class="table table-striped mt-5 text-center">

					    <thead>

					      <tr>

					        <th>								

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">No.</label>

							</th>

					        <th>											

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Nama Silabus</label>

							</th>

					        <th>								

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Deskripsi</label>

							</th>

							<th>								        	

								<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Tanggal</label>

							</th>

							<th>								        	

								<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;"> Download</label>

							</th>

					      </tr>

					    </thead>

						    <tbody style="background-color: <?= $main_button ?>">

						    <?php if (!empty($data_result)): ?>

						    	<?php $no = 1; ?>

							     <?php foreach ($data_result as $row): ?>

								      <tr style="cursor: pointer; color: <?= $font_color ?>;">

								        <td align="center"><?= $no ?></td>

								        <td align="center"><?= $row["file_name"] ?></td>

								        <td><?= $row["file_info"] ?></td>

								        <td><?= date("d F Y", strtotime($row["user_update_date"]))?></td>

								        <td><a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary btn-block mt-3" style="text-transform: uppercase;"><i class="fa fa-download" style="color: <?= $main_button ?>;"></i></a></td>

								      </tr> 

								  <?php $no++; ?>

							     <?php endforeach ?>

							 <?php else: ?>

							      	<tr style="color: <?= $font_color ?>">

							      		<td align="center" class="text-center" colspan=5>

											<label class="editableLabel p title-content" 

								  					style="text-transform: uppercase; color: <?= $title_color ?>;"> Maaf, daftar silabus tidak tersedia.</label>

							      		</td>	

							        </tr>	    

						    <?php endif ?>

							</tbody>

					</table>

				</div>	



				<!-- Syllabus Digital -->

				<div class="table-responsive-sm table-responsive-md table-responsive-lg table-responsive-xl py-4" style="color: <?= $font_color ?>">

					<h4 class="editableLabel h4 title-content mb-4 " 

					    style="color:<?=$title_color;?>; font-weight: 

					    bold; text-transform: uppercase;">Digital Silabus</h4>



					<table id="digital_syllabus" class="table table-striped mt-5 text-center">

					    <thead>

					      <tr>

					        <th>								

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">No.</label>

							</th>

					        <th>											

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Nama Silabus</label>

							</th>

					        <th>								

					        	<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Deskripsi</label>

							</th>

							<th>								        	

								<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;">Tanggal</label>

							</th>

							<th>								        	

								<label class="editableLabel p title-content" 

								  style="text-transform: uppercase; color: <?= $title_color ?>;"> Download</label>

							</th>

					      </tr>

					    </thead>

						    <tbody style="background-color: <?= $main_button ?>">

						    <?php if (!empty($data_result_digital)): ?>

						    	<?php $no = 1; ?>

							     <?php foreach ($data_result_digital as $row): ?>

								      <tr style="cursor: pointer; color: <?= $font_color ?>;">

								        <td align="center"><?= $no ?></td>

								        <td align="center"><?= $row["file_name"] ?></td>

								        <td><?= $row["file_info"] ?></td>

								        <td><?= date("d F Y", strtotime($row["user_update_date"]))?></td>

								        <td><a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary btn-block mt-3" style="text-transform: uppercase;"><i class="fa fa-download" style="color: <?= $main_button ?>;"></i></a></td>

								      </tr> 

								  <?php $no++; ?>

							     <?php endforeach ?>

							 <?php else: ?>

							      	<tr style="color: <?= $font_color ?>">

							      		<td align="center" class="text-center" colspan=5>

											<label class="editableLabel p title-content" 

								  					style="text-transform: uppercase; color: <?= $title_color ?>;"> Maaf, daftar silabus tidak tersedia.</label>

							      		</td>	

							        </tr>	    

						    <?php endif ?>

							</tbody>

					</table>

				</div>	

		</div>

	</div>



	<?php include '../template_footer.php'; ?>



<script src="../js/jquery-3.3.1.min.js"></script>

<script src="../js/bootstrap/bootstrap.min.js"></script>

<script src="../js/rwdImage/jquery.rwdImageMaps.min.js"></script>

<script src="../js/web/navigation.js"></script>

<script src="../js/web/sidebar.js"></script>

<script src="../js/web/close-overlay.js"></script>

<script src="../js/web/iklan.js"></script>

<script src="../js/web/index.js"></script>

<script src="../js/DataTables/jquery.dataTables.min.js"></script>

<script src="../js/DataTables/dataTables.bootstrap4.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>

<script>

    AOS.init({ once: true, disable: 'mobile' });



    $( document ).ready(function() {

        $.getScript('../js/web/ckeditor-settings.js');

    });



	$(document).ready(function () {

	  $('#syllabus').DataTable({

			"pageLength": 10,

			"bStateSave": true

		});



	  $('#digital_syllabus').DataTable({

			"pageLength": 10,

			"bStateSave": true

		});

	  $('#dataTables_paginate').addClass("");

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

					console.log("hasil: " + data);

					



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

					console.log("hasil: " + data);

					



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



            

		/*----------------------*/

		/* EDIT SIDE MENU ORDER */

		/*----------------------*/



		$('#btn_side_menu_order').show();



		function GetSideMenuOrder(id)

		{



			var revenue_id = id;

		// $.POST("../function/side_menu/readSideMenuOrder.php",{

			$.post("../function/side_menu/readSideMenuOrder.php", 

			{

				revenue_id: revenue_id,

			},function(data){

				// console.log(data);



				$("#buttonSideMenuOrder").html(data);

				$("#sort_modal_sideMenu	").modal("show");

			});

		}	

		</script>

	<?php } ?>

	

</body>

</html>



