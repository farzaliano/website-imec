<!-- MODAL - ADD -->
<div class="modal fade" id="add_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Registration</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalForm">
				<div class="modal-body">
					<!-- SETUP ID -->
					<h2 class="modal-title"> Your ID setup</h2>
					<br>
					<div class="form-group">
						<label for="username">username :</label>
						<input type="text" name="username" id="username" placeholder="Enter your username" maxlength="15" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="password">password :</label>
						<input type="password" name="password" id="password" placeholder="Enter your password" minlength = "8" maxlength="15" required class="form-control" autocomplete pattern = "^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.*\s).*$" >
						<!-- Validation Password Box -->
						<div class="message">
							<label for="password" class="warning invalid"></label>
							<label for="password" class="warning1 invalid"></label>
							<label for="password" class="warning2 invalid"></label>
							<label for="password" class="warning3 invalid"></label>
						</div>
					</div>
					<div class="form-group">
						<label for="password2">confirm password :</label>
						<input type="password" name="password2" id="password2" placeholder="confirm password" minlength = "8" maxlength="25" required class="form-control" autocomplete pattern = "^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.*\s).*$">
					</div>
					<div class="form-group">
						<label for="level_admin">Tipe Admin</label>
						<select class="form-control" name="level_admin" id="level_admin">
							<?php if (strtolower($username) == strtolower($master_key_user)): ?>
							<option value = "0">Root</option>
						<?php endif ?>
						<option value = "1">Admin</option>
					</select>
				</div>
				<!-- SETUP INFORMATION -->
				<h2 class="modal-title"> Your Information setup</h2>
				<br>
				<div class="form-group">
					<label for="first_name">first Name :</label>
					<input type="text" name="first_name" id="first_name" placeholder="Enter your first name" maxlength="25" required class="form-control">
				</div>
				<div class="form-group">
					<label for="last_name">last name :</label>
					<input type="text" name="last_name" id="last_name" placeholder="Enter your last name" maxlength="25" class="form-control">
				</div>
				<div class="form-group">
					<label for="email">email :</label>
					<input type="text" name="email" id="email" placeholder="Enter your email address" maxlength="100" required class="form-control">
				</div>
				<div class="form-group">

					<label for="gender">Gender </label>
					<select class="form-control" name="gender" id="gender">
						<option value = "Male">Male</option>
						<option value = "Female">Female</option>
					</select>
				</div>
				<div class="form-group">
					<label for="birthplace">birthplace :</label>
					<input type="text" name="birthplace" id="birthplace" placeholder="Enter your birthplace" maxlength="35" required class="form-control">
				</div>			
				<div class="form-group">
					<label for="birthdate">birthdate :</label>
					<input type="date" name="birthdate" id="birthdate" value="<?php echo date("Y-m-d"); ?>" required class="form-control">
				</div>
				<div class="form-group">
					<input type="hidden" name="status_id" id="status_id" value="0">
					<input type="hidden" name="user_create_date" id="user_create_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
					<input type="hidden" name="user_update_date" id="user_update_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
				</div>
				<div class="form-group">
					<label for="address">address :</label>
					<textarea name="address" id="address" maxlength="50" required class="form-control" rows="5" style="resize: none;"></textarea>
				</div>
				<div class="form-group">
					<label for="phone_number">phone number :</label>
					<input type="text" name="phone_number" id="phone_number" placeholder="Enter your phone number" maxlength="15" onkeypress="return isNumberKey(event)" required class="form-control">			
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<!-- Kalau pake type="submit" jadi refresh sendiri -->
				<button type="button" class="btn btn-primary" onclick="AddRecord()">Submit</button>
			</div>
		</form>
	</div>
</div>
</div>


<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalForm1">
				<div class="modal-body">
					<!-- SETUP ID -->
					<h2 class="modal-title"> Your ID setup</h2>
					<br>
					<div class="form-group">
						<label>username :</label>
						<label name="update_label_username" id="update_label_username"></label>
						<input type="hidden" name="update_username" id="update_username" placeholder="Enter your username" maxlength="15" required class="form-control">
					</div>
					<div class="form-group">
						<label for="update_password" id="lbl_update_password">change password :</label>
						<input type="password" name="update_password" id="update_password" placeholder="Enter your password" minlength = "8" maxlength="15" required class="form-control" autocomplete pattern = "^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.*\s).*$" >
						<!-- Validation Password Box -->
						<div style="display: none" id="password_validation_message" class="message">
							<label for="update_password" class="warning invalid"></label>
							<label for="update_password" class="warning1 invalid"></label>
							<label for="update_password" class="warning2 invalid"></label>
							<label for="update_password" class="warning3 invalid"></label>
						</div>
					</div>
					<div class="form-group">
						<label for="update_password2" id="lbl_update_password2">confirm password :</label>
						<input type="password" name="update_password2" id="update_password2" placeholder="confirm password" minlength = "8" maxlength="15" required class="form-control"  autocomplete pattern = "^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.*\s).*$">
					</div>
					<div class="form-group">
						<?php 
						$id = mysqli_real_escape_string($dbconn, $_SESSION['id']);
						$query = "SELECT level_admin from admin a join detail_admin d on a.username = d.username WHERE a.username = '$id'";
						$result = mysqli_query($dbconn, $query1);
						$row = mysqli_fetch_assoc($result);
						$level_admin = $row['level_admin'];
						if($level_admin == 0) {?>
							<div id="update_level_admin_box">
								<label for="update_level_admin">Tipe Admin</label>
							<?php } ?>
							<select 
							<?php if($level_admin != 0)
							{ echo("hidden");}
							?> class="form-control" name="update_level_admin" id="update_level_admin">
							<option value = "0">Root</option>
							<option value = "1">Admin</option>
						</select>
						<?php if($level_admin == 0) {  ?>
						</div>
					<?php } ?>
				</div>
							<!-- <?php
							?> -->
							<!-- SETUP INFORMATION -->
							<h2 class="modal-title"> Your Information setup</h2>
							<br>
							<div class="form-group">
								<label for="update_first_name">first Name :</label>
								<input type="text" name="update_first_name" id="update_first_name" placeholder="Enter your first name" maxlength="25" required class="form-control">
							</div>
							<div class="form-group">
								<label for="update_last_name">last name :</label>
								<input type="text" name="update_last_name" id="update_last_name" placeholder="Enter your last name" maxlength="25" class="form-control">
							</div>
							<div class="form-group">
								<label for="update_email">email :</label>
								<input type="email" name="update_email" id="update_email" placeholder="Enter your email address" maxlength="100" required class="form-control">
							</div>
							<div class="form-group">
								<label for="update_gender">Gender </label>
								<select class="form-control" name="update_gender" id="update_gender">
									<option value = "Male">Male</option>
									<option value = "Female">Female</option>
								</select>
							</div>
							<div class="form-group">
								<label for="update_birthplace">birthplace :</label>
								<input type="text" name="update_birthplace" id="update_birthplace" placeholder="Enter your birthplace" maxlength="35" required class="form-control">
							</div>			
							<div class="form-group">
								<label for="update_birthdate">birthdate :</label>
								<input type="date" name="update_birthdate" id="update_birthdate" required class="form-control">
							</div>
							<div class="form-group">
								<input type="hidden" name="update_status_id" id="update_status_id" class="form-control">
								<!-- change to update function? -->
								<input type="hidden" name="update_user_update" id="update_user_update" value="<?= $username ?>" class="form-control">
								<input type="hidden" name="update_user_update_date" id="update_user_update_date" value="<?= date("Y-m-d"); ?>" class="form-control">
							</div>
							<div class="form-group">
								<label for="update_address">address :</label>
								<textarea name="update_address" id="update_address" maxlength="50" required class="form-control" rows="5" style="resize: none;"></textarea>
							</div>
							<div class="form-group">
								<label for="update_phone_number">phone number :</label>
								<input type="text" name="update_phone_number" id="update_phone_number" placeholder="Enter your phone number" maxlength="15" onkeypress="return isNumberKey(event)" required class="form-control">			
							</div>
                            <!-- TWOFA -->
                            <?php if($username == $master_key_user || $row["username"] == $username || $row["level_admin"]=="1") : ?> 
							<?php if ($username == $master_key_user): ?>
								<?php if ($row["username"] != $master_key_user): ?>
									<button class="btn btn-danger" onclick="ViewTwofa('<?= $row["username"]?>')">Disable 2FA</button>
								<?php endif ?>
							<?php else: ?>
								<?php if ($row["twofa_status"] == 1): ?>
									<button class="btn btn-danger" onclick="ViewTwofa('<?= $row["username"]?>')">Disable 2FA</button>
								<?php else: ?>
									<button class="btn btn-primary" onclick="ViewTwofa('<?= $row["username"]?>')">Activate 2FA</button>
								<?php endif ?>
							<?php endif ?>
						<?php endif; ?>
						</div>
						<input type="hidden" name="update_adm_id" id="update_adm_id"required class="form-control">
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="UpdateUserDetails()">Save Changes</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		
		<!-- MODAL - VIEW -->
		<div class="modal fade" id="view_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">View detail data</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form action="" method="" id="modalForm2">
						<div class="modal-body">
							<!-- SETUP ID -->
							<h2 class="modal-title"> Detail ID</h2>
							<br>
							<div class="form-group">
								<label>Username :</label>
								<label name="view_username" id="view_username" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_level_admin">Tipe Admin</label>
								<label name="view_level_admin" id="view_level_admin" class="form-control"></label>
							</div>
							<!-- VIEW INFORMATION -->
							<h2 class="modal-title"> Detail Information</h2>
							<br>
							<div class="form-group">
								<label for="view_first_name">First Name :</label>
								<label name="view_first_name" id="view_first_name" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_last_name">Last name : </label>
								<label name="view_last_name" id="view_last_name" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_email">Email : </label>
								<label name="view_email" id="view_email" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_gender">Gender : </label>
								<label name="view_gender" id="view_gender" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_birthplace">Birthplace : </label>
								<label name="view_birthplace" id="view_birthplace" class="form-control"></label>
							</div>			
							<div class="form-group">
								<label for="view_birthdate">Birthdate :</label>
								<label name="view_birthdate" id="view_birthdate" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_status_id">Status ID : </label>
								<label name="view_status_id" id="view_status_id" class="form-control"></label>
								<label for="view_user_create">User Create : </label>
								<label name="view_user_create" id="view_user_create" class="form-control"></label>
								<label for="view_user_create_date">User Create Date : </label>
								<label name="view_user_create_date" id="view_user_create_date" class="form-control"></label>
								<label for="view_user_update">User Update : </label>
								<label name="view_user_update" id="view_user_update" class="form-control"></label>
								<label for="view_user_update_date">User Update Date : </label>
								<label name="view_user_update_date" id="view_user_update_date" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_address">Address :</label>
								<label name="view_address" id="view_address" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_phone_number">Phone number :</label>
								<label name="view_phone_number" id="view_phone_number" class="form-control"></label>		
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- MODAL - 2FA -->
		<div class="modal fade" id="twofa_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<?php if ($twofa_status == 1): ?>
							<h4 class="modal-title" id="myModalLabel">Disable Two Factor Authentication</h4>
						<?php else: ?>
							<h4 class="modal-title" id="myModalLabel">Activate Two Factor Authentication</h4>
						<?php endif ?>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button> 
					</div>
					<!-- MODAL BODY -->
					<div class="modal-body">

						<?php if ($twofa_status == 1): ?>
							<small>
								Dengan mendisable 2FA maka proses security pada akun akan berkurang. Harap untuk tetap mengaktifkan 2FA dengan segera.
							</small>
						<?php else: ?>
							<h5 class="modal-title">Scan QRCode For Activate </h5>
							<br>
							<?php echo '<img src="'.$gauth->getURL($username, 'I-MEC', $gsecret).'" />'; ?>
							<br>
							<br>
							<label>Instruksi Aktivasi 2FA:</label>
							<br>
							<small>
								1. Download aplikasi Google Authenticator pada handphone.
							</small>
							<br>
							<small>
								2. Klik tombol + di kanan bawah.
							</small>
							<br>
							<small>
								3. Pilih menu "Scan a QR Code"
							</small>
							<br>
							<small>
								4. Lalu arahkan kamera ke QR Code yang ada pada layar CMS.
							</small>
							<br>
							<small>
								5. Pendaftaran Google Authenticator berhasil.
							</small>

						<?php endif ?>

						<input type="hidden" name="update_user_update_twofa" id="update_user_update_twofa" class="form-control">
						<input type="hidden" name="update_user_update_date_twofa" id="update_user_update_date_twofa" value="<?= date("Y-m-d"); ?>" class="form-control">
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
						<?php if ($twofa_status == 1): ?>
							<button type="button" onclick="deleteToken()" class="btn btn-danger" data-dismiss="modal">Disable</button>
						<?php else: ?>
							<button type="button" onclick="saveToken('<?= $gsecret ?>')" class="btn btn-primary" data-dismiss="modal">Activate</button>
						<?php endif ?>
					</div>
				</div>
			</div>
		</div>
		</div>