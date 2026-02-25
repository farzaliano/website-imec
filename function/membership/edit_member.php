<?php 
	session_start();
	require '../dbc.php';
	require '../query.php';

	$revenue = 5;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_image_bg_main, revenue_image_bg_side, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$background_image_link = "../img/revenue/membership/";

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	$main_background = $data_homepage[0]["revenue_image_bg_main"];
	$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];

	$main_button = $data_homepage[0]["revenue_button_background_color"];
	$font_button =  $data_homepage[0]["revenue_button_font_color"];

if (isset($_SESSION['idm'])) {

	$id = $_SESSION['idm'];
	$kode = substr($id, 4, 2);

	if ($kode == '02') {
		$query_data_member = "SELECT * FROM member WHERE member_id = ?";

		$params = array("s" , $id);

		$data_member = queryReadAll($query_data_member,$params);
	}
	else
	{
		$query_data_member = "SELECT * FROM applicant WHERE applicant_id = ?";

		$params = array("s" , $id);

		$data_member = queryReadAll($query_data_member,$params);
	}
}

	// Content
	$side_menu_id = "membership";
	
	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";
	$params = array("s", $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	$content_index = 200;

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}
?>


<form id="pendaftaran_form" class="py-4" action="" method="POST">

	<label class="editableLabel h2 title-content" 
	   style="text-transform: uppercase; color: <?= $title_color ?>;" 
	   id="content<?= $content_index ?>" 
	   contentID=<?= $content_title[20]["content_id"] ?> 
	   for="content<?= $content_index ?>_input"><?= $content_title[20]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
	<?php $content_index++; ?>

	  <div class="mt-2 mb-5">
	  	<label class="editableLabel title-content" 
		   style="color: <?= $title_color ?>;" 
		   id="content<?= $content_index ?>" 
		   contentID=<?= $content_title[22]["content_id"] ?> 
		   for="content<?= $content_index ?>_input"><?= $content_title[22]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
		<?php $content_index++; ?>

		<label style="color: <?= $title_color ?>;"><?= date("d F Y", strtotime($data_member[0]["expire_date"])); ?></label>

	  	<label class="editableLabel p title-content" 
		   style="color: <?= $title_color ?>;" 
		   id="content<?= $content_index ?>" 
		   contentID=<?= $content_title[21]["content_id"] ?> 
		   for="content<?= $content_index ?>_input"><?= $content_title[21]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="mb-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
		<?php $content_index++; ?>
	  </div>
	  <div class="container">

	  	<div class="row justify-content-start">
	  		<div class="col-sm-12 col-md-10 col-lg-10">
			  <div class="row floating_label">
			     <input type="text" id="nama" maxlength="150" value="<?= $data_member[0]['nama'] ?>" required>
			     <label for="nama">Nama</label>
			      <input type="hidden" class="form-control" id="kode" value="<?= $kode ?>">
			      <input type="hidden" class="form-control" id="oldemail" value="<?= $data_member[0]['email'] ?>">
			      <input type="hidden" class="form-control" id="hiddenoldpassword" value="<?= $data_member[0]['password'] ?>">
			  </div>

			  <div class="row floating_label my-5">
			     <input type="email" id="email" maxlength="150" value="<?= $data_member[0]['email'] ?>" required >
			     <label for="email">Email</label>
			  </div>	

			  <div class="row floating_label my-5">
			     <textarea name="address" id="address" maxlength="500" class="form-control" style="resize: none;"required> <?= $data_member[0]['alamat'] ?></textarea>

			     <?php if ($kode == '02'): ?>
			     	<label class="py-4" for="address">Alamat Rumah</label>
			     <?php else: ?>
			     	<label class="py-4" for="address">Alamat Sekolah</label>
			     <?php endif ?>
			     
			  </div>

			  <div class="row floating_label my-5">
			  	<?php if ($data_member[0]['telepon'] == ""): ?>
			  		<input type="text" id="telp" maxlength="20" value="-" required onkeypress="return isNumberKey(event)">
			  	<?php else: ?>
			  		<input type="text" id="telp" maxlength="20" value="<?= $data_member[0]['telepon'] ?>" required onkeypress="return isNumberKey(event)">
			  	<?php endif ?>
			     <label for="telp">Telepon</label>
			  </div>	
			  				
			  <div class="row floating_label my-5">
			     <input type="password" id="password" minlength = "8" maxlength="15" required autocomplete>
			     <label for="password">Password</label>
			  </div>
			  <div class="message">
				 <label for="password" class="warning3 invalid"></label>
			  </div>

			  <div class="row floating_label my-5">
			     <input type="password" id="confirm_password" required autocomplete >
			     <label for="confirm_password">Konfirmasi Password</label>
			  </div>

			  <div class="row floating_label my-5">
			     <input type="password" id="oldpassword" required autocomplete>
			     <label for="oldpassword">Konfirmasi Password Sekarang</label>
			  </div>
	  		</div>
	  	</div>
	  </div>

	  <div class="container">
	  		<div class="row justify-content-start">
	  				<div class="col-sm-12 col-md-3 col-lg-3 mt-3 btn-block ">
	  					<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: <?= $font_button ?>;" type="button" class="btn btn-primary btn-block" onclick="UpdateMember()">Simpan</button>
	  				</div>
			</div>
	   </div>
	</div>
</form>

<script>
		$("#password").keyup(function()
		{
			validatePassword();
		});

		 function isNumberKey(evt){
			var charCode = (evt.which) ? evt.which : event.keyCode
			if (charCode > 31 && (charCode < 48 || charCode > 57))
				return false;
			return true;
		 }

		function validatePassword() {

			var upperCaseLetters = /[A-Z]/g;
			var lowerCaseLetters = /[a-z]/g;
			var numbers = /[0-9]/g;

			if($("#password").val() !== "")
			{
				$("#password").addClass("active_float");
				$(".warning3").text("Password minimal terdiri dari 8 angka/huruf");

				$(".message").show();
				$(".warning3").show();

				if($("#password").val().length > 7)
				{	
					$(".warning3").removeClass('invalid');
					$(".warning3").addClass('valid');	
				}
				else
				{
					$("#password").addClass("invalid_active_float");
					$(".warning3").removeClass('valid');
					$(".warning3").addClass('invalid');
				}

				if($("#password").val().length > 7)
				{
					$("#password").removeClass("invalid_active_float");
					$(".warning3").text("correct password format");
				}
			}
			else if($("#password").val() == "")
			{
				$("#password").removeClass("invalid_active_float");
				$("#password").removeClass("active_float");
				$(".message").hide();
				$(".warning3").removeClass('invalid');
			}
		}

		function UpdateMember() {

			$body = $("body");
			$body.addClass("loading"); 

			//get values
			//id
			var nama = $("#nama").val();
			var hiddenoldpassword = $("#hiddenoldpassword").val();
			var oldemail = $("#oldemail").val();
			var email = $("#email").val();
			var address = $("#address").val();
			var telp = $("#telp").val();
			var kode = $("#kode").val();
			var oldpassword = $("#oldpassword").val();
			var password = $("#password").val();
			var password2 = $("#confirm_password").val();

			// Add record
			$.post(base_url + "updateMember.php", {

				nama: nama,
				oldemail: oldemail,
				email:email,
				address: address,
				telp: telp,
				kode: kode,
				hiddenoldpassword: hiddenoldpassword,
				oldpassword: oldpassword,
				password: password,
				password2: password2
			}, function(data, status){
					if(data == "ERROR_PASSWORD_FORMAT")
					{
						// Remove CSS Class
						RemoveClass();

						PasswordNotValid(data);
						$body.removeClass("loading");
					} 
					else if (data == "ERROR_PASSWORD_NOT_MATCHING")
					{
						// Remove CSS Class
						RemoveClass();

						PasswordNotMatch(data);
						$body.removeClass("loading");
					}
					else if (data == "ERROR_FIELD_NULL")
					{
						// Remove CSS Class
						RemoveClass();

						ErrorEmptyField(nama, oldpassword, email, data);
						$body.removeClass("loading");
					}
					else if(data == "ERROR_EMAIL_FORMAT")
					{
						// Remove CSS Class
						RemoveClass();

						EmailNotValid(data);
						$body.removeClass("loading");
					}
					else if (data == "ERROR_EMAIL_EXIST") 
					{
						// Remove CSS Class
						RemoveClass();

						ErrorEmailExist(data);
						$body.removeClass("loading");
					}
					else if(data == "WRONG_PASSWORD")
					{
						// Remove CSS Class
						RemoveClass();

						Swal.fire({
						  type: 'error',
						  title: 'Password Sekarang Tidak Cocok',
						  text: 'Konfirmasi password kamu yang sekarang tidak cocok dengan password yang kamu masukkan, silahkan coba lagi'
						});

						$body.removeClass("loading");
					}
					else if (data == "success")
					{	
						$body.removeClass("loading");

						Swal.fire({
						  type: 'success',
						  title: 'Sukses update data akun',
						  showConfirmButton: false,
						  timer: 2000
						}).then((result) => {
							// Remove CSS Class
							RemoveClass();
							// clear fields from the popup
							document.getElementById("pendaftaran_form").reset();
							location.reload();
						})

					}
					else
					{
						Swal.fire({
						  type: 'error',
						  title: 'Gagal update data akun',
						  showConfirmButton: false,
						  timer: 2000
						})

						$body.removeClass("loading");
					}
				});
		}


		// ERROR VALIDATION
		function EmailNotValid(data) {
		
			if (data == "ERROR_EMAIL_FORMAT") 
			{
				$("#email").addClass('invalid_active_float');
				$("#email").focus();

				Swal.fire({
				  type: 'error',
				  title: 'Format Email Tidak Cocok',
				  text: 'Gunakan format email yang benar seperti berikut example@example.com'
				});

			}
		}	

		function ErrorEmailExist(data) {
				
				if (data == "ERROR_EMAIL_EXIST") 
				{
					$("#email").addClass('invalid_active_float');
					$("#email").focus();

					Swal.fire({
					  type: 'warning',
					  title: 'Email Terdaftar',
					  text: 'Email yang kamu pakai sudah terdaftar, silahkan gunakan email lain'
					});
				}
		}

		function ErrorEmptyField(nama, oldpassword, email, data) {
				
				if(data == "ERROR_FIELD_NULL")
				{

					if (nama == "") 
					{
						$("#nama").addClass('invalid_active_float');
						$("#nama").focus();
					}

					if (oldpassword == "") 
					{
						$("#oldpassword").addClass('invalid_active_float');
						$("#oldpassword").focus();
					}

					if (email == "") 
					{
						$("#email").addClass('invalid_active_float');
						$("#email").focus();
					}

					Swal.fire({
					  type: 'error',
					  title: 'Field Kosong',
					  text: 'Harap isi field yang kosong'
					});
				}
		}

		function PasswordNotMatch(data) {
				
			if (data == "ERROR_PASSWORD_NOT_MATCHING") 
			{
					$("#confirm_password").addClass('invalid_active_float');
					$("#confirm_password").focus();
					$("#confirm_password").val("");

					Swal.fire({
					  type: 'error',
					  title: 'Password Tidak Cocok',
					  text: 'Confirm password kamu tidak cocok dengan password yang kamu masukkan, silahkan coba lagi'
					});
			}
		}

		function PasswordNotValid(data) {
				
				if (data == "ERROR_PASSWORD_FORMAT") 
				{

					$("#password").addClass('invalid_active_float');
					$("#password").focus();
					$("#confirm_password").val("");

					Swal.fire({
					  type: 'error',
					  title: 'Format Password Tidak Cocok',
					  text: 'Gunakan atau ikuti format password yang ada'
					});
				}
		}

		function RemoveClass() {
			
				$("#nama").removeClass('invalid_active_float');
				$("#password").removeClass('invalid_active_float');
				$("#confirm_password").removeClass('invalid_active_float');
				$("#email").removeClass('invalid_active_float');
				$("#address").removeClass('invalid_active_float');
				$("#oldpassword").removeClass('invalid_active_float');
		}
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
		</script>
	<?php } ?>