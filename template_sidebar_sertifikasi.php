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
	$query_side_menu = "SELECT * FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("s" , $revenue);
	$side_menu = queryReadAll($query_side_menu,$params);

	if (empty($side_menu)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Content
	$side_menu_id1 = "button";

	$query_content_title1 = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $side_menu_id1);
	$content_title1 = queryReadAll($query_content_title1,$params);

	if (empty($content_title1)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}
?>
<style>
    /* Container Sidebar - Mengikuti gaya Informasi Akun */
    .content-lv2 .sidebar {
        background: rgba(255, 255, 255, 0.05) !important; /* Efek kaca transparan */
        backdrop-filter: blur(10px);
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        padding: 30px 20px;
        min-height: 100vh;
    }

    /* Judul Sidebar (Sama dengan Informasi Akun) */
    .title-content-custom {
        font-size: 1.2rem;
        letter-spacing: 1px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(150, 0, 255, 0.5); /* Garis ungu bawah */
        margin-bottom: 25px !important;
        display: block;
        color: white;
        font-weight: bold;
        text-transform: capitalize;
    }

    /* List Navigasi */
    .sidebar ul {
        padding-left: 0;
        list-style: none;
    }

    .sidebar ul li {
        margin-bottom: 8px;
        display: block;
    }

    .sidebar ul li a {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-decoration: none !important;
        font-weight: 500;
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.7) !important;
    }

    /* Efek Hover & Aktif */
    .sidebar ul li a:hover {
        background: rgba(150, 0, 255, 0.2);
        color: #fff !important;
        transform: translateX(5px);
    }

    /* Gaya Link Aktif sesuai Informasi Akun */
    .sidebar ul li.active_item_custom a {
        background: linear-gradient(45deg, #9600ff, #ae00ff);
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(150, 0, 255, 0.3);
    }

    /* Dot kecil sebelum teks menu */
    .sidebar ul li a::before {
        content: '';
        width: 6px;
        height: 6px;
        background: currentColor;
        border-radius: 50%;
        margin-right: 12px;
        opacity: 0.5;
    }

    /* Tombol Biru di Bawah */
    .btn-custom-action {
        background-color: #3b82f6 !important;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        color: white;
        width: 100%;
        margin-top: 15px;
        display: block;
        text-align: center;
        text-decoration: none !important;
    }
</style>

<div class="column show-sidebar">
	<?php if (isset($sidemenutype) && $sidemenutype == 'static'): ?>
		<button class="navbar-toggler text-right" id="toggle" style="background-color: <?= $button_color ?>; border-radius: 0px;">
		<h4 class="mr-3" style="color:<?= $font_color ?>; display: inline-block;">Silabus</h4><i class="fas fa-chevron-down" style="z-index: 998; color: <?= $font_color ?>;"></i>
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
    <button class="btn btn-info" id="btn_side_menu_order" onclick="GetSideMenuOrder(1)" style="display: none" data-toggle="modal" data-target="#sort_modal_sideMenu">Edit Urutan Side Menu</button>
		<ul class="navbar-nav ml-auto mt-3">
			<?php if (isset($_SESSION["bypass"])): ?>
				<?php $i = 0; ?>
				<?php foreach ($side_menu as $row): ?>
					<?php if ($i == $side_menu_order): ?>
						<li class="nav-item">
							<span class="menu-dot"></span>
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $row["side_menu_url"] ?>" style="text-transform: capitalize; color: <?=$title_color;?>;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
					<?php else: ?>
						<li class="nav-item <?= $activeClass ?>">
							<span class="menu-dot"></span>
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $row["side_menu_url"] ?>" style="text-transform: capitalize;"><?= $row["side_menu_name"] ?></a>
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
						<li class="nav-item">
							<span class="menu-dot"></span>
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $row["side_menu_url"] ?>" style="text-transform: capitalize; color: <?=$title_color;?>;"><?= $row["side_menu_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $i ?>" value="" type="text" id="sidemenucapt<?= $i ?>_input" name="sidemenucapt<?= $i ?>_input" class="blur" maxlength="100" onfocusout="changeSideMenuCaption($('#sidemenucapt<?= $i ?>').attr('contentID'),$('#sidemenucapt<?= $i ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $i ?>" for="sidemenucapt<?= $i ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
						</li>
						<?php endif ?>
					<?php else: ?>
						<?php if ($row["side_menu_name"] != ""): ?>
						<li class="nav-item">
							<span class="menu-dot"></span>
							<a id="sidemenucapt<?= $i ?>" contentID=<?= $row["side_menu_id"] ?>  for="sidemenucapt<?= $i ?>_input" href="<?= $row["side_menu_url"] ?>" style="text-transform: capitalize;"><?= $row["side_menu_name"] ?></a>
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
		<div class="container-fluid">
			<div class="row justify-content-left">
			    <?php if (isset($_SESSION["bypass"])): ?>
					<div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
					<a href="<?= $pelatihan_link ?>" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><label  
					   class="editableLabel btn-primary"
					   style="margin-bottom: 0"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title1[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title1[0]["content_name"] ?></label></a>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

				<?php $content_index++; ?>

			    </div>
			    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
					<a href="<?= $registrasi_link ?>" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><label  
					   class="editableLabel btn-primary"
					   style="margin-bottom: 0"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title1[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title1[1]["content_name"] ?></label></a>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

				<?php $content_index++; ?>
			    </div>
			    <?php else: ?>
			    	<?php if ($content_title1[0]["content_name"] != ""): ?>
					    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
							<a href="<?= $pelatihan_link ?>" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><?= $content_title1[0]["content_name"] ?></a>
					    </div>	
			    	<?php endif ?>
			    	<?php if ($content_title1[1]["content_name"] != ""): ?>
			    		<div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
							<a href="<?= $registrasi_link ?>" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><?= $content_title1[1]["content_name"] ?></a>
					    </div>
			    	<?php endif ?>
				<?php endif; ?>
			</div>
		</div>
</div>
