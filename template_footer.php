<?php  
	
	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }
    
    // Ads
	$query_ads = "SELECT ads_image, link, ads_title FROM advertisement";
	$ads = query($query_ads);
	
	// Announcement
    $query_announcement = "SELECT announcement_image, link, announcement_title FROM announcement";
    $announcement = query($query_announcement);

	// Footer
	$side_menu_category = 'footer';

	$query_content_footer = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $side_menu_category);
	$content_footer = queryReadAll($query_content_footer,$params);
?>

<?php if (isset($menu) && $menu == 'navbar'): ?>

<div class="loader" style="background: rgba( 255, 255, 255, .8 ) 
                            url('<?= $loading_link ?>loader.gif') 
                            50% 50% 
                            no-repeat;">
    <div class="container h-100">
        <div class="row align-items-center h-100">
            <div class="col">
                <div class="text-center" id="progressBar"></div>
            </div>
        </div>
    </div>                                  
</div>
            			   
<?php if ($ads[0]["ads_image"] != '' || $ads[1]["ads_image"] != '' || $ads[2]["ads_image"] != ''): ?>
<div class="iklan">
	<!-- <button onclick="removeClassAds()"; class="btn btn-danger" style="margin: 25px; z-index: 20001"><i class="fa fa-window-close"></i> close</button> -->
	<button id="iklan_close" onclick="removeClassAds()"; class="btn btn-outline-danger btn-circle" style="margin: 25px; z-index: 20001">&#10006;</button>
	<div id="iklan-imec" class="carousel slide" data-ride="carousel">
		
		<ol class="carousel-indicators">
		    <li data-target="#iklan-imec" data-slide-to="0" class="active"></li>
		    <li data-target="#iklan-imec" data-slide-to="1"></li>
		    <li data-target="#iklan-imec" data-slide-to="2"></li>
		</ol>

		<div class="carousel-inner">
			<?php if ($ads[0]["ads_image"] != ''): ?>
	    	<div class="carousel-item active">
			    <a href="<?=$ads[0]["link"] ?>" target="_blank" title="<?=$ads[0]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[0]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
			<?php if ($ads[1]["ads_image"] != ''): ?>
	    	<div class="carousel-item">
			    <a href="<?=$ads[1]["link"] ?>" target="_blank" title="<?=$ads[1]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[1]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
			<?php if ($ads[2]["ads_image"] != ''): ?>
	    	<div class="carousel-item">
			    <a href="<?=$ads[2]["link"] ?>" target="_blank" title="<?=$ads[2]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[2]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
	  	</div>
	  	
	  	<a class="carousel-control-prev" href="#iklan-imec" role="button" data-slide="prev">
	    	<span class="carousel-control-prev-icon" aria-hidden="true"></span>
	    	<span class="sr-only">Previous</span>
	  	</a>
	  	<a class="carousel-control-next" href="#iklan-imec" role="button" data-slide="next">
	    	<span class="carousel-control-next-icon" aria-hidden="true"></span>
	    	<span class="sr-only">Next</span>
	  	</a>
	</div>
</div>	    	
<?php endif ?>	
<footer class="page-footer">
    <div class="footer-section container-fluid">
    	<div class="row">
    		 <div data-aos="zoom-out" 
				  data-aos-duration="2400"
				  data-aos-offset="-2500" class="col-sm  order-sm-1">
    		 	<ul class="navbar-nav support">
					<?php 
						for ($i=0; $i < count($data_feature); $i++) :
					?>
						<?php if ($data_feature[$i]["footer_category"] == "support"): ?>
							<?php if (strpos($data_feature[$i]["footer_url"], 'content') === false): ?>
					      	<li class="nav-item nav-bs">
								<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>"><?= $data_feature[$i]["footer_name"] ?></a>
					      	</li>
					      	<?php else: ?>
					        <li class="nav-item">
								<form action="<?= $data_feature[$i]["footer_url"] ?>" method="get" style="cursor: pointer;">
									<input type="hidden" name="fid" value="<?= password_hash($data_feature[$i]["footer_id"], PASSWORD_DEFAULT) ?>">
									<a class="nav-link" onclick="$(this).closest('form').submit(); return false;" ><?= $data_feature[$i]["footer_name"] ?></a>
								</form>
					        </li>	
							<?php endif ?>
						<?php endif ?>
					<?php 
						endfor;
					?>
			    </ul>
    		</div>
    		<div data-aos="zoom-out" 
				 data-aos-duration="2450" 
				 data-aos-offset="-2500" class="col-sm  order-sm-2">
				<ul class="navbar-nav social">
					<li class="nav-item">
						<label  
						   class="editableLabel h6"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_footer[3]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_footer[3]["content_name"] ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

						<?php $content_index++; ?>
					</li>
    		 		<li class="nav-item">
						<?php 
							for ($i=0; $i < count($data_feature); $i++) :
						?>
							<?php if ($data_feature[$i]["footer_category"] == "social"): ?>
								<?php if ($data_feature[$i]["footer_image"] != ""): ?>
									<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>" target="_blank">
						        		<img src="<?= $footer_image_social_link . $data_feature[$i]["footer_image"] ?>">
						        	</a>
								<?php endif ?>
							<?php endif ?>
						<?php 
							endfor;
						?>
			     	</li>
			     </ul>
    		 </div>

    		 <div data-aos="zoom-out" 
				  data-aos-duration="2500" 
				  data-aos-offset="-2500" class="col-sm  order-sm-3">
    		 	<ul class="navbar-nav download">
    		 		<li class="nav-item">

					<label  
					   class="editableLabel h6"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[0]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 1]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>

					<label  
					   class="editableLabel h6 d-inline"
					   style="font-weight: bold;"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[1]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 2]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>

					<label  
					   class="editableLabel h6"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[2]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[2]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 3]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>
			     	</li>
			     	<li class="nav-item">
			     		<?php 
							for ($i=0; $i < count($data_feature); $i++) :
						?>
							<?php if ($data_feature[$i]["footer_category"] == "app"): ?>
								<?php if ($data_feature[$i]["footer_image"] != ""): ?>
									<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>" target="_blank">
						        		<img src="<?= $footer_image_app_link . $data_feature[$i]["footer_image"] ?>">
						        	</a>
								<?php endif ?>
							<?php endif ?>
						<?php 
							endfor;
						?>
			     	</li>
    		 	</ul>
    		 </div>
    		 <div class="col-sm-12 col-md-12 col-lg-12 order-sm-4 mb-3">
    		 	<ul class="navbar-nav">
    		 		<li class="nav-item">
			      		<a style="font-size: 80%;" href="https://www.freepik.com/" target="_blank">Music image created by Rawpixel.com - Freepik.com</a>
			      	</li>
    		 	</ul>
    		 </div>
    	</div>
    </div>
</footer>

<?php elseif (isset($menu) && $menu == 'index') : ?>

<div id="buttonSideMenuOrder"></div>

<div class="loader" style="background: rgba( 255, 255, 255, .8 ) 
                            url('<?= $loading_link ?>loader.gif') 
                            50% 50% 
                            no-repeat;">
    <div class="container h-100">
        <div class="row align-items-center h-100">
            <div class="col">
                <div class="text-center" id="progressBar"></div>
            </div>
        </div>
    </div>                                  
</div>
            			   
<?php if ($ads[0]["ads_image"] != '' || $ads[1]["ads_image"] != '' || $ads[2]["ads_image"] != ''): ?>
<div class="iklan">
	<!-- <button onclick="removeClassAds()"; class="btn btn-danger" style="margin: 25px; z-index: 20001"><i class="fa fa-window-close"></i> close</button> -->
	<button id="iklan_close" onclick="removeClassAds()"; class="btn btn-outline-danger btn-circle" style="margin: 25px; z-index: 20001">&#10006;</button>
	<div id="iklan-imec" class="carousel slide" data-ride="carousel">
		
		<ol class="carousel-indicators">
		    <li data-target="#iklan-imec" data-slide-to="0" class="active"></li>
		    <li data-target="#iklan-imec" data-slide-to="1"></li>
		    <li data-target="#iklan-imec" data-slide-to="2"></li>
		</ol>

		<div class="carousel-inner">
			<?php if ($ads[0]["ads_image"] != ''): ?>
	    	<div class="carousel-item active">
			    <a href="<?=$ads[0]["link"] ?>" target="_blank" title="<?=$ads[0]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[0]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
			<?php if ($ads[1]["ads_image"] != ''): ?>
	    	<div class="carousel-item">
			    <a href="<?=$ads[1]["link"] ?>" target="_blank" title="<?=$ads[1]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[1]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
			<?php if ($ads[2]["ads_image"] != ''): ?>
	    	<div class="carousel-item">
			    <a href="<?=$ads[2]["link"] ?>" target="_blank" title="<?=$ads[2]["ads_title"] ?>">
			    	<img src="<?= $ads_link.$ads[2]["ads_image"] ?>">
			    </a>
	    	</div>
			<?php endif ?>
	  	</div>
	  	
	  	<a class="carousel-control-prev" href="#iklan-imec" role="button" data-slide="prev">
	    	<span class="carousel-control-prev-icon" aria-hidden="true"></span>
	    	<span class="sr-only">Previous</span>
	  	</a>
	  	<a class="carousel-control-next" href="#iklan-imec" role="button" data-slide="next">
	    	<span class="carousel-control-next-icon" aria-hidden="true"></span>
	    	<span class="sr-only">Next</span>
	  	</a>
	</div>
</div>	    	
<?php endif ?>

<?php if ($announcement[0]["announcement_image"] != '' || $announcement[1]["announcement_image"] != '' || $announcement[2]["announcement_image"] != '') : ?>
			<div class="announcement">
				<button id="announcement_close" onclick="removeClassAnnouncement()" ; class="btn btn-outline-danger btn-circle" style="margin: 25px; z-index: 20001">&#10006;</button>
				<div id="announcement-imec" class="carousel slide" data-ride="carousel">

					<ol class="carousel-indicators">
						<li data-target="#announcement-imec" data-slide-to="0" class="active"></li>
						<li data-target="#announcement-imec" data-slide-to="1"></li>
						<li data-target="#announcement-imec" data-slide-to="2"></li>
					</ol>

					<div class="carousel-inner">
						<?php if ($announcement[0]["announcement_image"] != '') : ?>
							<div class="carousel-item active">
								<a href="<?= $announcement[0]["link"] ?>" target="_blank" title="<?= $announcement[0]["announcement_title"] ?>">
									<img src="<?= $announcement_link . $announcement[0]["announcement_image"] ?>">
								</a>
							</div>
						<?php endif ?>
						<?php if ($announcement[1]["announcement_image"] != '') : ?>
							<div class="carousel-item">
								<a href="<?= $announcement[1]["link"] ?>" target="_blank" title="<?= $announcement[1]["announcement_title"] ?>">
									<img src="<?= $announcement_link . $announcement[1]["announcement_image"] ?>">
								</a>
							</div>
						<?php endif ?>
						<?php if ($announcement[2]["announcement_image"] != '') : ?>
							<div class="carousel-item">
								<a href="<?= $announcement[2]["link"] ?>" target="_blank" title="<?= $announcement[2]["announcement_title"] ?>">
									<img src="<?= $announcement_link . $announcement[2]["announcement_image"] ?>">
								</a>
							</div>
						<?php endif ?>
					</div>

					<a class="carousel-control-prev" href="#announcement-imec" role="button" data-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next" href="#announcement-imec" role="button" data-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>
				</div>
			</div>
	<?php endif ?>


<footer class="page-footer">
    <div class="footer-section container-fluid">
    	<div class="row">
    		 <div data-aos="zoom-out" 
				  data-aos-duration="2400"
				  data-aos-offset="-2500" class="col-sm  order-sm-1">
    		 	<ul class="navbar-nav support">
					<?php 
						for ($i=0; $i < count($data_feature); $i++) :
					?>
						<?php if ($data_feature[$i]["footer_category"] == "support"): ?>
							<?php if (strpos($data_feature[$i]["footer_url"], 'content') === false): ?>
							<li class="nav-item nav-bs">
								<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>"><?= $data_feature[$i]["footer_name"] ?></a>
					      	</li>	
					      	<?php else: ?>
					        <li class="nav-item">
								<form action="<?= $data_feature[$i]["footer_url"] ?>" method="get" style="cursor: pointer;">
									<input type="hidden" name="fid" value="<?= password_hash($data_feature[$i]["footer_id"], PASSWORD_DEFAULT) ?>">
									<a class="nav-link" onclick="$(this).closest('form').submit(); return false;" ><?= $data_feature[$i]["footer_name"] ?></a>
								</form>
					        </li>
							<?php endif ?>
						<?php endif ?>
					<?php 
						endfor;
					?>
			    </ul>
    		</div>
    		<div data-aos="zoom-out" 
				 data-aos-duration="2450" 
				 data-aos-offset="-2500" class="col-sm  order-sm-2">
				<ul class="navbar-nav social">
					<li class="nav-item">
						<label  
						   class="editableLabel h6"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_footer[3]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_footer[3]["content_name"] ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

						<?php $content_index++; ?>
					</li>
    		 		<li class="nav-item">
						<?php 
							for ($i=0; $i < count($data_feature); $i++) :
						?>
							<?php if ($data_feature[$i]["footer_category"] == "social"): ?>
								<?php if ($data_feature[$i]["footer_image"] != ""): ?>
									<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>" target="_blank">
						        		<img src="<?= $footer_image_social_link . $data_feature[$i]["footer_image"] ?>">
						        	</a>
								<?php endif ?>
							<?php endif ?>
						<?php 
							endfor;
						?>
			     	</li>
			     </ul>
    		 </div>

    		 <div data-aos="zoom-out" 
				  data-aos-duration="2500" 
				  data-aos-offset="-2500" class="col-sm  order-sm-3">
    		 	<ul class="navbar-nav download">
    		 		<li class="nav-item">

					<label  
					   class="editableLabel h6"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[0]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 1]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>

					<label  
					   class="editableLabel h6 d-inline"
					   style="font-weight: bold;"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[1]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 2]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>

					<label  
					   class="editableLabel h6"
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_footer[2]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_footer[2]["content_name"] ?></label>
						<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: white; display: none"><u class="float-right" style="cursor: pointer;">[Edit 3]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					<?php $content_index++; ?>
			     	</li>
			     	<li class="nav-item">
			     		<?php 
							for ($i=0; $i < count($data_feature); $i++) :
						?>
							<?php if ($data_feature[$i]["footer_category"] == "app"): ?>
								<?php if ($data_feature[$i]["footer_image"] != ""): ?>
									<a class="nav-link" href="<?= $data_feature[$i]["footer_url"] ?>" target="_blank">
						        		<img src="<?= $footer_image_app_link . $data_feature[$i]["footer_image"] ?>">
						        	</a>
								<?php endif ?>
							<?php endif ?>
						<?php 
							endfor;
						?>
			     	</li>
    		 	</ul>
    		 </div>
    		 <div class="col-sm-12 col-md-12 col-lg-12 order-sm-4 mb-3">
    		 	<ul class="navbar-nav">
    		 		<li class="nav-item">
			      		<a style="font-size: 80%;" href="https://www.freepik.com/" target="_blank">Music image created by Rawpixel.com - Freepik.com</a>
			      	</li>
    		 	</ul>
    		 </div>
    	</div>
    </div>
</footer>
<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>

<?php endif ?>
