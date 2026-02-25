<?php  

	session_start();
	require '../../dbc.php';
	require '../../query.php';


	$revenue = 5;
	$query_data_homepage = "SELECT * FROM revenue WHERE revenue_id = $revenue";

	$data_homepage = query($query_data_homepage);

	$background_image_link = "../img/revenue/background-lv2/";

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	$main_background = $data_homepage[0]["revenue_image_bg_side"];
	$sidebar_background =  $data_homepage[0]["revenue_image_bg_main"];
	$main_backgroun_member = "black-disk.jpg";

	$main_button = $data_homepage[0]["revenue_button_background_color"];
	$font_button =  $data_homepage[0]["revenue_button_font_color"];
	
?>

<!-- Pendaftaran -->
	<div 	id="pendaftaran"
			data-aos="fade-up"
			data-aos-duration="3000" 
			class="p-5 col-sm-12 col-md-12 col-lg-12" 
			style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
				   background-size: cover;
				   -webkit-background-size: cover;
		  		   -moz-background-size: cover;
		  		   -o-background-size: cover;
		  		   background-size: cover;">

		<h1 style="color: <?= $title_color ?>; text-transform: capitalize; text-decoration: underline;">Create New Membership ID</h1>

		<form id="pendaftaran_form" class="py-4" action="" method="POST">

		  <div class="form-group row">
		    <label for="category" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Kategori</label>
		    <div class="col-sm-10 col-md-12 col-lg-8">
				<select class="form-control" name="formulir_form" id="formulir_form">
					<option value = "">Pilih Form</option>
					<option value = "0">Solo Grade Exams</option>
					<option value = "1">Group & Ensemble</option>
					<option value = "2">Music Diploma</option>
				</select>
		    </div> 
		  </div>

		  <div class="form-group row tipe_email"></div>

		  <div class="container">
		  		<div class="row justify-content-end">
		  				<div class="col-sm-12 col-md-12 col-lg-4 mt-3 btn-block">
		  					<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: <?= $font_button ?>;" type="button" class="btn btn-primary btn-block" onclick="CekEmail()">Pilih Email</button>
		  				</div>
				</div>
		   </div>
		   <div class="form_pendaftaran my-4"></div>
		</div>
		</form>
	</div>		

	<script>
		var base_url = "../function/membership/CMS/";

		$('#formulir_form').change(function(){
		    if ($(this).val() == 0) 
		    {
		    	$(".tipe_email").html('<label for="tipe" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Tipe</label><div class="col-sm-10 col-md-12 col-lg-8"><select class="form-control" name="tipe" id="tipe"><option value = "">Pilih Tipe</option><option value = "0">Email Pemohon</option><option value = "1">Email Kandidat</option></select></div>');
		    }
		    else if($(this).val() == 1)
		    {
		    	$(".tipe_email").html('<label for="tipe" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Tipe</label><div class="col-sm-10 col-md-12 col-lg-8"><select class="form-control" name="tipe" id="tipe"><option value = "">Pilih Tipe</option><option value = "0">Email Pemohon</option></select></div>');
		    }
		    else if($(this).val() == 2)
		    {
		    	$(".tipe_email").html('<label for="tipe" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Tipe</label><div class="col-sm-10 col-md-12 col-lg-8"><select class="form-control" name="tipe" id="tipe"><option value = "">Pilih Tipe</option><option value = "0">Email Pemohon</option></select></div>');
		    }
		});

		function CekEmail() {
			$body = $("body");
			$body.addClass("loading"); 

			var tipe = $('#tipe').val();
			var formulir = 	$('#formulir_form').val();
			
			if (tipe == "") 
			{
				alert("Harap isi field yang kosong.");
				$body.removeClass("loading"); 
			}
			else if(formulir == "")
			{
				alert("Harap isi field yang kosong.");
				$body.removeClass("loading"); 	
			}
			else
			{
				$.post(base_url + "form_member.php", {
					formulir:formulir,
					tipe:tipe
				}, function(data, status){
					$(".form_pendaftaran").html(data);
					$body.removeClass("loading"); 
				});
			}

		}

	</script>