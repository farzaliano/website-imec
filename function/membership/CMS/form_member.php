<?php  
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$revenue = 5;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_image_bg_main, revenue_image_bg_side, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$background_image_link = "../img/revenue/membership/";
	$syllabus_link = "../syllabus";

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	$main_background = $data_homepage[0]["revenue_image_bg_side"];
	$sidebar_background =  $data_homepage[0]["revenue_image_bg_main"];
	$main_backgroun_member = "black-disk.jpg";

	$main_button = $data_homepage[0]["revenue_button_background_color"];
	$font_button =  $data_homepage[0]["revenue_button_font_color"];

	$tipe = $_POST["tipe"];
	$formulir = $_POST["formulir"];

	if (isset($_POST["email"])) {
		$email = $_POST["email"];
	}
	

	$query_data_solo = "SELECT DISTINCT(applicant_email) FROM form_solo";
	$data_solo = query($query_data_solo);

	$query_data_solo_candidate = "SELECT DISTINCT(applicant_email) FROM form_solo_candidate";
	$data_solo_candidate = query($query_data_solo_candidate);

	$query_data_group = "SELECT DISTINCT(applicant_email) FROM form_group";
	$data_group = query($query_data_group);

	$query_data_diploma = "SELECT DISTINCT(applicant_email) FROM form_diploma";
	$data_diploma = query($query_data_diploma);

	$query_data_member = "SELECT * FROM member";
	$data_member = query($query_data_member);

	$solo = array();

	for ($i=0; $i < count($data_solo) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_solo[$i]["applicant_email"] == $data_member[$j]["email"]) {
				array_push($solo,$i);
				// unset($data_solo[$i]);
				// $data_solo = array_values($data_solo);
			}
		}	
	}
	for ($i=0; $i < count($solo) ; $i++) { 
		unset($data_solo[$solo[$i]]);		

	}
	$data_solo = array_values($data_solo);


	

	$solo_candidate = array();

	for ($i=0; $i < count($data_solo_candidate) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_solo_candidate[$i]["applicant_email"] == $data_member[$j]["email"]) {
				array_push($solo_candidate,$i);
				// unset($data_solo_candidate[$i]);
				// $data_member = array_values($data_member);
			}
		}	
	}
	for ($i=0; $i < count($solo_candidate) ; $i++) { 
		unset($data_solo_candidate[$solo_candidate[$i]]);		

	}
	$data_solo_candidate = array_values($data_solo_candidate);



	$group = array();

	for ($i=0; $i < count($data_group) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_group[$i]["applicant_email"] == $data_member[$j]["email"]) {
				array_push($group,$i);
				// unset($data_group[$i]);
				// $data_group = array_values($data_group);
			}
		}	
	}
	for ($i=0; $i < count($group) ; $i++) { 
		unset($data_group[$group[$i]]);		

	}
	$data_group = array_values($data_group);


	$diploma = array();

	for ($i=0; $i < count($data_diploma) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_diploma[$i]["applicant_email"] == $data_member[$j]["email"]) {
  				array_push($diploma,$i);
				// unset($data_diploma[$i]);
				// $data_diploma = array_values($data_diploma);
			}
		}	

	}
	for ($i=0; $i < count($diploma) ; $i++) { 
		unset($data_diploma[$diploma[$i]]);		

	}
	$data_diploma = array_values($data_diploma);


// var_dump($data_diploma);
 // var_dump($solo);
//  echo "<br>";
  // echo "<br>";
 // var_dump($data_solo);
 //  echo "<br>";
 //  echo "<br>";
   // var_dump($key);
  //   echo "<br>";
  // echo "<br>";
 // var_dump($solo_candidate);
 // echo "<br>";
 // echo "<br>";
 // var_dump($group);
 //  echo "<br>";
 //  echo "<br>";
 // var_dump($diploma);

?>
						
<div class="form-group row">
<label for="email" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Email</label>
<div class="col-sm-10 col-md-12 col-lg-8">
	<input type="hidden" id="tipe1" value="<?= $tipe ?>">
	<input type="hidden" id="formulir1" value="<?= $formulir ?>">
	<select class="form-control" name="email" id="email">
		<option value = "no data">Pilih Email</option>
		<?php if ($tipe == 0 && $formulir == 0): ?>
			<?php foreach ($data_solo as $row): ?>
				<option value = "<?= $row["applicant_email"]?>"><?= $row["applicant_email"]?></option>
			<?php endforeach ?>
		<?php elseif($tipe == 1 && $formulir == 0): ?>
			<?php foreach ($data_solo_candidate as $row): ?>
				<option value = "<?= $row["applicant_email"]?>"><?= $row["applicant_email"]?></option>
			<?php endforeach ?>
		<?php elseif($tipe == 0 && $formulir == 1): ?>
			<?php foreach ($data_group as $row): ?>
				<option value = "<?= $row["applicant_email"]?>"><?= $row["applicant_email"]?></option>
			<?php endforeach ?>
		<?php elseif($tipe == 0 && $formulir == 2): ?>
			<?php foreach ($data_diploma as $row): ?>
				<option value = "<?= $row["applicant_email"]?>"><?= $row["applicant_email"]?></option>
			<?php endforeach ?>
		<?php endif ?>
	</select>

</div>

<div class="form-group container my-4 input_name"></div>	
</div>

<div class="container">
	<div class="row justify-content-left">
		<div class="col-sm-12 col-md-12 col-lg-12 mt-3 btn-block ">
			<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: <?= $font_button ?>;" type="button" class="btn btn-primary btn-block" onclick="AddRecord()">Daftar</button>
		</div>
	</div>
</div>

<script>
	var base_url = "../function/membership/CMS/";

	$('#email').change(function(){
		$body = $("body");
		$body.addClass("loading"); 

		var email = $('#email').val();
		var tipe = $('#tipe1').val();
		var formulir = $('#formulir1').val();

		$.post(base_url + "form_member_nama.php", {
			email:email,
			tipe:tipe,
			formulir:formulir
			}, function(data, status){
				$(".input_name").html(data);
				$body.removeClass("loading"); 
			});
		// console.log($('#email').val());
		// $('#nama').val($('#email').val());
	});

	// function AddRecord() {

	// 	var email = $('#email').val();
	// 	var nama = $('#nama').val();

	// 	if ($('#email').val() == "no data") 
	// 	{
	// 		alert("Harap pilih email yang ingin didaftarkan")
	// 	}
	// 	else if ($('#nama').val() == "no data") 
	// 	{
	// 		alert("Harap pilih nama yang ingin didaftarkan")
	// 	}
	// 	else
	// 	{
	// 		$.post(base_url + "addMemberAdmin.php", {
	// 			email:email,
	// 			nama:nama
	// 		}, function(data, status){
	// 			
	// 			$body.removeClass("loading"); 
	// 		});
	// 	}
	// }
	

function AddRecord() {
	$body = $("body");
	$body.addClass("loading"); 

	//get values
	//id
	var email = $('#email').val();
	var nama = $('#nama').val();

	if ($('#email').val() == "no data") 
	{
		alert("Harap pilih email yang ingin didaftarkan");
		$body.removeClass("loading");
	}
	else if ($('#nama').val() == "no data") 
	{
		alert("Harap pilih nama yang ingin didaftarkan");
		$body.removeClass("loading");
	}
	else
	{
	// Add record
	$.post(base_url + "addMemberAdmin.php", {
		nama: nama,
		email:email
	}, function(data, status){
		

			// Validation
			if(data == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClass();

				ErrorEmptyField(nama, email, data);
				$body.removeClass("loading");
			}
			else if (data == "ERROR_EMAIL_EXIST") 
			{
				// Remove CSS Class
				RemoveClass();

				ErrorEmailExist(data);
				$body.removeClass("loading");
			}
			else if (data == "success")
			{	
				alert("Success melakukan registrasi, email telah terkirim");
				
				// Remove CSS Class
				RemoveClass();

				// SendEmail();
				$body.removeClass("loading");
				// clear fields from the popup
				document.getElementById("pendaftaran_form").reset();
				location.reload();
			}
		});
	}
	
}

	// ERROR VALIDATION
	function ErrorEmptyField(nama, password, email, data) {
			
			if(data == "ERROR_FIELD_NULL")
			{
				if (nama == "") 
				{
					$("#nama").addClass('errorValidation');
					$("#nama").focus();
				}

				if(email == "")
				{
					$("#email").addClass('errorValidation');
					$("#email").focus();

				}

				alert("Harap isi field yang kosong");
			}
	}

	function ErrorEmailExist(data) {
			
			if (data == "ERROR_EMAIL_EXIST") 
			{
				$("#email").addClass('errorValidation');
				$("#email").focus();
				alert("Email sudah terdaftar");	
			}
	}

	function RemoveClass() {
		
			$("#nama").removeClass('errorValidation');
			$("#email").removeClass('errorValidation');

	}


</script>