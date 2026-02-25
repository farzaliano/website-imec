<?php  
	session_start();
	require '../../dbc.php';
	require '../../query.php';


	$revenue = 5;
	$query_data_homepage = "SELECT * FROM revenue WHERE revenue_id = $revenue";


	$data_homepage = query($query_data_homepage);

	$background_image_link = "../img/revenue/membership/";
	$syllabus_link = "../syllabus";

	$navbar_link = array("../index", "", "");

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	$main_background = $data_homepage[0]["revenue_image_bg_side"];
	$sidebar_background =  $data_homepage[0]["revenue_image_bg_main"];
	$main_backgroun_member = "black-disk.jpg";

	$main_button = $data_homepage[0]["revenue_button_background_color"];
	$font_button =  $data_homepage[0]["revenue_button_font_color"];

	if (isset($_POST["email"])) {
		$email = $_POST["email"];
	}
	$tipe = $_POST["tipe"];
	$formulir = $_POST["formulir"];

	$query_data_solo = "SELECT * FROM form_solo WHERE applicant_email = '$email'";
	$data_solo = query($query_data_solo);

	$query_data_solo_candidate = "SELECT * FROM form_solo_candidate WHERE applicant_email = '$email'";
	$data_solo_candidate = query($query_data_solo_candidate);

	$query_data_group = "SELECT * FROM form_group WHERE applicant_email = '$email'";
	$data_group = query($query_data_group);

	$query_data_diploma = "SELECT * FROM form_diploma WHERE applicant_email = '$email'";
	$data_diploma = query($query_data_diploma);





?>
<div class="row justify-content-left">
	<label for="nama" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Nama</label>
	<div class="col-sm-10 col-md-12 col-lg-8">
		<select class="form-control" name="nama" id="nama">
			<option value = "no data">Pilih Nama</option>
			<?php if ($tipe == 0 && $formulir == 0): ?>
				<?php foreach ($data_solo as $row): ?>
					<option value = "<?= $row["applicant_name"]?>"><?= $row["applicant_name"]?></option>
				<?php endforeach ?>
			<?php elseif($tipe == 1 && $formulir == 0): ?>
				<?php foreach ($data_solo_candidate as $row): ?>
					<option value = "<?= $row["candidate_first_name"] . ' ' . $row["candidate_middle_name"] . ' ' . $row["candidate_last_name"]?>"><?= $row["candidate_first_name"] . ' ' . $row["candidate_middle_name"] . ' ' . $row["candidate_last_name"]?></option>
				<?php endforeach ?>
			<?php elseif($tipe == 0 && $formulir == 1): ?>
				<?php foreach ($data_group as $row): ?>
					<option value = "<?= $row["applicant_name"]?>"><?= $row["applicant_name"]?></option>
				<?php endforeach ?>
			<?php elseif($tipe == 0 && $formulir == 2): ?>
				<?php foreach ($data_diploma as $row): ?>
					<option value = "<?= $row["applicant_name"]?>"><?= $row["applicant_name"]?></option>
				<?php endforeach ?>
			<?php endif ?>
		</select>
	</div>
</div>