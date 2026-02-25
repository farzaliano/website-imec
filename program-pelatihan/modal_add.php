	<div class="modal fade" id="add_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="z-index: 1059">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<label    class="editableLabel h4 modal-title" 
							  style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title2[0]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title2[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>
					<label class="modal-title h4" id="myModalLabel" style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_menu_order[0]['side_menu_name'] ?></label>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;"><i class="fa fa-window-close"></i></span></button>
				</div>
				<form action="" method="POST" id="modalForm">
					<div class="modal-body" style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
				   background-size: cover;
				   -webkit-background-size: cover;
		  		   -moz-background-size: cover;
		  		   -o-background-size: cover;
		  		    background-size: cover; color: <?= $paragraph_color ?>">
						<input type="hidden" name="register_date" id="register_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
						<div class="form-group">
						<label class="editableLabel"  
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title2[1]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title2[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>
							<input type="text" name="Kategori" id="Kategori" placeholder="Enter your username" maxlength="150" required class="form-control" value="<?= htmlspecialchars($data_menu_order[0]['side_menu_name']) ?>" disabled>
						</div>
						<div class="form-group">
							<input type="hidden" name="Kategori_id" id="Kategori_id" placeholder="Enter your username" maxlength="150" required class="form-control" value="<?= $data_menu_order[0]['side_menu_id'] ?>" disabled>
						</div>

						<label class="editableLabel h3 modal-title my-3" 
							   id="content<?= $content_index ?>" 
							   style="color: <?= $title_color ?>"
							   contentID=<?= $content_title2[12]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title2[12]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right my-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>
						<br>
						<div id="layanan">
							<div class="form-group">
							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[3]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="layanan1" id="layanan1" class="form-control" disabled>
							</div>
						</div>			
						<div id="kelas-khusus">
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[4]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="genre" id="genre" class="form-control" disabled>
							</div>
							<div class="form-group">
							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[5]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="instrument1" id="instrument1" class="form-control" disabled>
							</div>
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[6]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="grade1" id="grade1" class="form-control" disabled>
							</div>
						</div>
						<?php if (isset($_SESSION['bypassm']) && !empty($data_member)): ?>
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[7]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="name" id="name" placeholder="Masukkan nama" maxlength="255" required class="form-control" value="<?= $data_member[0]["nama"] ?>">
							</div>
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[8]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[8]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="email" name="email" id="email" placeholder="Masukkan email" maxlength="255" required class="form-control" value="<?= $data_member[0]["email"] ?>">
							</div>
						<?php else: ?>
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[7]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="name" id="name" placeholder="Masukkan nama" maxlength="255" required class="form-control">
							</div>
							<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[8]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[8]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="email" name="email" id="email" placeholder="Masukkan email" maxlength="255" required class="form-control">
							</div>
						<?php endif ?>

						<div class="form-group">

							<label class="editableLabel" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title2[9]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title2[9]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
								<input type="text" name="phone_number" id="phone_number" placeholder="Masukkan nomor telepon" maxlength="20" onkeypress="return isNumberKey(event)" required class="form-control">			
							</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
							<button id="submit_pelatihan" type="button" class="btn btn-primary" style="background-color: <?= $button_color ?>; color: <?= $font_color ?>" onclick="AddRecord()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>