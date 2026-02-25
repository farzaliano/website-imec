<?php 
	require '../../dbc.php';
	require '../../query.php';

	if (isset($_GET["Category"])) {
		$Category = $_GET["Category"];
	}
	
	if ($Category != "") {

		$query_data_biaya = "SELECT biaya_image, biaya_id FROM biaya WHERE biaya_category = ?";

		$params = array("s" , $Category);

		$data_biaya = queryReadAll($query_data_biaya,$params);

		$check_rows = count($data_biaya);
	}
	else
	{
		$check_rows = 0;
	}
	
	$biaya_link = "../img/pricing/";

	$revenue = 1;

	// Revenue
	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color FROM revenue WHERE revenue_id = ?";

	$params = array("isss" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

    $title_color = $data_homepage[0]["revenue_title_color"];
    $paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
?>
	<?php if ($check_rows > 0): ?>
		<div class="h2 mb-5" style="color: <?= $paragraph_color ?>; text-transform: uppercase;">Price for <?= $Category ?></div>
	<?php endif ?>


	<div class="text-center">
		<?php if ($check_rows > 0 && $data_biaya[0]["biaya_image"] != ""): ?>
			<a href="#<?=$data_biaya[0]["biaya_id"] ?>">
				<img src="<?= $biaya_link.$data_biaya[0]["biaya_image"]?>" class="img-fluid">
			</a>
			<div id="<?=$data_biaya[0]["biaya_id"] ?>" class="overlay-image">
				<a href="#" class="btn btn-outline-danger">x close</a>
				<img id="image-target" alt="price for <?= $biaya_link.$data_biaya[0]["biaya_image"]?>" src="<?= $biaya_link.$data_biaya[0]["biaya_image"]?>">
			</div>
		<?php elseif($check_rows > 0 &&  $data_biaya[0]["biaya_image"] == ""): ?>
			<div class="mb-5">
				<h3  data-aos="fade-down" 
					 data-aos-duration="2500"
					 class="text-center mt-5" style="color: <?= $paragraph_color ?>; font-weight: bold; text-transform: uppercase;">Maaf, menu ini kosong. </h3>
				<p data-aos="fade-up" 
				   data-aos-duration="2500"
				   class="text-center" style="color: <?= $paragraph_color ?>;">Silahkan hubungi admin untuk keterangan lebih lanjut</p>
	      	</div>
		<?php elseif($Category == ""): ?>
			<div class="h2 mb-3" style="color: <?= $title_color ?>; text-transform: uppercase;"></div>
		<?php else: ?>
			<div class="mb-5">
				<h3  data-aos="fade-down" 
					 data-aos-duration="2500"
					 class="text-center mt-5" style="color: <?= $paragraph_color ?>; font-weight: bold; text-transform: uppercase;">Maaf, menu ini kosong. </h3>
				<p data-aos="fade-up" 
				   data-aos-duration="2500"
				   class="text-center" style="color: <?= $paragraph_color ?>;">Silahkan hubungi admin untuk keterangan lebih lanjut</p>
	      	</div>
		<?php endif ?>
	</div>



