<div class="modal fade p-0" id="cartVideo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="z-index: 1060;">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<div class="modal-body" style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
			   background-size: cover;
			   -webkit-background-size: cover;
	  		   -moz-background-size: cover;
	  		   -o-background-size: cover;
	  		    background-size: cover; color: <?= $paragraph_color ?>">
				<div class="container-fluid">
					<div class="row mb-4">
						<div class="col">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;"><i class="fa fa-window-close"></i></span></button>
						</div>
					</div>
					<div class="row mt-4">
						<div class="col">
						<span class="h1 mr-3" style="color: <?= $title_color ?>; text-transform: capitalize;" ><i class="fa fa-shopping-cart"></i></span>
						<label class="editableLabel h1" 
							   style="color: <?= $title_color ?>; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title1[0]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title1[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

							   <?php $content_index++; ?>
						</div>
					</div>
					<div class="row my-5">
						<div class="col">
							<form action="" method="POST" id="modalForm">
							<label class="modal-title editableLabel h3" 
								   style="text-transform: capitalize; color: <?= $title_color ?>" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title1[1]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title1[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								   <?php $content_index++; ?>
								<br>
								<input type="hidden" name="register_date" id="register_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
								<?php if (isset($_SESSION['bypassm']) && !empty($data_member)): ?>
									<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[2]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
										<input type="text" name="name" id="name" placeholder="Masukkan nama" maxlength="255" required class="form-control" value="<?= $data_member[0]["nama"] ?>">
									</div>

									<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[3]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
										<input type="email" name="email" id="email" placeholder="Masukkan email" maxlength="255" required class="form-control" value="<?= $data_member[0]["email"] ?>">
									</div>
								<?php else: ?>
									<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[2]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
										<input type="text" name="name" id="name" placeholder="Masukkan nama" maxlength="255" required class="form-control">
									</div>

									<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[3]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
										<input type="email" name="email" id="email" placeholder="Masukkan email" maxlength="255" required class="form-control">
									</div>
								<?php endif ?>

								<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[4]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
									<input type="text" name="phone_number" id="phone_number" placeholder="Masukkan nomor telepon" maxlength="150" onkeypress="return isNumberKey(event)" required class="form-control">			
								</div>
								<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[5]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
									<textarea name="address" id="address" placeholder="Masukkan alamat" maxlength="500" required class="form-control" rows="6" style="resize: none;"></textarea>
								</div>
								<div class="form-group my-4">
									<label class="editableLabel" 
										   style="text-transform: capitalize;" 
										   id="content<?= $content_index ?>" 
										   contentID=<?= $content_title1[6]["content_id"] ?> 
										   for="content<?= $content_index ?>_input"><?= $content_title1[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
										   <?php $content_index++; ?>
									<input type="text" name="postcode" id="postcode" placeholder="Masukkan Kode Pos" maxlength="10" onkeypress="return isNumberKey(event)" required class="form-control">			
								</div>
							</form>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<label class="modal-title editableLabel h3" 
								   style="text-transform: capitalize; color: <?= $title_color ?>" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title1[7]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title1[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								   <?php $content_index++; ?>
						</div>
					</div>
					<div id="cart-record" class="row mb-3">
					</div>
			  		<div class="row  my-3 justify-content-end">
						<div class="col-sm-4 col-md-4 col-lg-3 mt-3">
							<button onclick="InsertCartVideo(); return false;" type="button" class="btn btn-primary btn-block pt-2" 
									style="border: 2px solid <?= $button_color ?>; background-color: <?= $button_color ?>; color: <?= $font_color ?>;">
									pesan sekarang!
							</button>
		  				</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>