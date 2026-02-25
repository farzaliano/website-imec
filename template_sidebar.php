<?php  

	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }

	// Side menu
	$query_side_menu = "SELECT side_menu_name, side_menu_id, side_menu_url FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("s" , $revenue);
	$side_menu = queryReadAll($query_side_menu,$params);
	
	// Membership - Yuk Jadi Member
	$status = '1';
	
	$query_data_membership1 = "SELECT * FROM membership WHERE status = ?";

	$params = array("s", $status);
	$data_membership1 = queryReadAll($query_data_membership1,$params);
?>

<?php if (isset($sidebar_tipe) && $sidebar_tipe == 'yuk-jadi-member'): ?>
<div class="column show-sidebar">

	<?php if (isset($sidemenutype) && $sidemenutype == 'static'): ?>
		<button class="navbar-toggler text-right" id="toggle" style="background-color: <?= $button_color ?>; border-radius: 0px;">
			<h4 class="mr-3" style="color:<?= $font_color ?>; display: inline-block;"><?=$sidemenuname ?></h4><i class="fas fa-chevron-down" style="z-index: 998; color: <?= $font_color ?>;"></i>
	<?php else: ?>
		<?php $i = 0; ?>
		<?php foreach ($side_menu as $row): ?>
			<?php if ($i == $side_menu_order): ?>
				<button class="navbar-toggler text-right" id="toggle" style="background-color: <?= $button_color ?>; border-radius: 0px;">
				<h4 class="mr-3" style="color:<?= $font_color ?>; display: inline-block;"><?= $row["side_menu_name"] ?></h4><i class="fas fa-chevron-down" style="z-index: 998; color: <?= $font_color ?>;"></i>
			<?php endif ?>
		<?php $i++; ?>
		<?php endforeach ?>	
	<?php endif ?>
</div>
<div class="column sidebar">
	<h5 style="color: <?=$paragraph_color;?>;" class="mt-4">Home > <?= $data_homepage[0]["revenue_name"]; ?></h5>
	<h3 style="color: <?=$title_color;?>; font-weight: bold; text-transform: capitalize;"><?= $data_homepage[0]["revenue_name"]; ?></h3>
	<?php if (!isset($sidemenuorder)): ?>
		<button class="btn btn-info" id="btn_side_menu_order" onclick="GetSideMenuOrder(<?= $revenue ?>)" style="display: none" data-toggle="modal" data-target="#sort_modal_sideMenu">Edit Urutan Side Menu</button>
	<?php endif ?>
		<ul class="navbar-nav ml-auto mt-3">
			<?php $i = 0; ?>
			<?php foreach ($side_menu as $row): ?>
				<?php foreach ($data_membership1 as $row1): ?>
					<?php if ($row["side_menu_name"] == $row1["membership_name"] && $row1["status"] == '1'): ?>
					<li class="nav-item my-2">
						<?php if ($row["side_menu_name"] != ""): ?>
							<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
						<?php endif ?>
						<a class="menu" id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="#" onclick="membership_choose('<?= $row["side_menu_name"] ?>')" style="text-transform: capitalize;"><?= $row["side_menu_name"] ?></a>
					</li>
					<?php endif ?>
				<?php $i++; ?>
				<?php endforeach ?>
			<?php endforeach ?>
		</ul>
		<div class="my-5"></div>
</div>

<?php else: ?>

<div class="column show-sidebar">
	<?php if (isset($sidemenutype) && $sidemenutype == 'static'): ?>
		<button class="navbar-toggler text-right" id="toggle" style="background-color: <?= $button_color ?>; border-radius: 0px;">
			<h4 class="mr-3" style="color:<?= $font_color ?>; display: inline-block;"><?=$sidemenuname ?></h4><i class="fas fa-chevron-down" style="color: <?= $font_color ?>;"></i>
	<?php else: ?>
		<?php $i = 0; ?>
		<?php foreach ($side_menu as $row): ?>
			<?php if ($i == $side_menu_order): ?>
				<button class="navbar-toggler text-right" id="toggle" style="background-color: <?= $button_color ?>; border-radius: 0px;">
				<h4 class="mr-3" style="color:<?= $font_color ?>; display: inline-block;"><?= $row["side_menu_name"] ?></h4><i class="fas fa-chevron-down" style="color: <?= $font_color ?>;"></i>
			<?php endif ?>
		<?php $i++; ?>
		<?php endforeach ?>
	<?php endif ?>
</div>

<div class="column sidebar">
	<h5 style="color: <?=$paragraph_color;?>;" class="mt-4">Home > <?= $data_homepage[0]["revenue_name"]; ?></h5>
	<h3 style="color: <?=$title_color;?>; font-weight: bold; text-transform: capitalize;"><?= $data_homepage[0]["revenue_name"]; ?></h3>
	<?php if (!isset($sidemenuorder)): ?>
		<button class="btn btn-info" id="btn_side_menu_order" onclick="GetSideMenuOrder(<?= $revenue ?>)" style="display: none" data-toggle="modal" data-target="#sort_modal_sideMenu">Edit Urutan Side Menu</button>
	<?php endif ?>

		<ul class="navbar-nav ml-auto mt-3">
			<?php if (isset($_SESSION["bypass"])): ?>
				<?php $i = 0; ?>
				<?php foreach ($side_menu as $row): ?>
					<?php if ($i == $side_menu_order): ?>
						<li class="nav-item my-2">
							<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $sidebar.$row["side_menu_url"] ?>" style="text-transform: capitalize; color: <?=$title_color;?>;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
					<?php else: ?>
						<li class="nav-item my-2">
							<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $sidebar.$row["side_menu_url"] ?>" style="text-transform: capitalize;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
					<?php endif ?>
				<?php $i++; ?>
				<?php endforeach ?>

			<?php else: ?>
				
				<?php $i = 0; ?>
				<?php foreach ($side_menu as $row): ?>
					<?php if ($i == $side_menu_order): ?>
						<?php if ($row["side_menu_name"] != ""): ?>
						<li class="nav-item my-2">
							<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $sidebar.$row["side_menu_url"] ?>" style="text-transform: capitalize; color: <?=$title_color;?>;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
						<?php endif ?>
					<?php else: ?>
						<?php if ($row["side_menu_name"] != ""): ?>
						<li class="nav-item my-2">
							<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $sidebar.$row["side_menu_url"] ?>" style="text-transform: capitalize;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
						<?php endif ?>
					<?php endif ?>
				<?php $i++; ?>
				<?php endforeach ?>
			<?php endif ?>
		</ul>
</div>
<?php endif ?>
