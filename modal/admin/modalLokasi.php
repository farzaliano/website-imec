<?php 

/*LIST OF PROVINCE*/
$regions = array("Aceh", "Kalimantan Timur", "Jawa Barat", "Jawa Tengah", "Bengkulu", "Banten", "Jakarta Raya", "Kalimantan Barat", "Lampung", "Sumatera Selatan", "Bangka-Belitung", "Bali", "Jawa Timur", "Kalimantan Selatan", "Nusa Tenggara Timur", "Sulawesi Selatan", "Sulawesi Barat", "Kepulauan Riau", "Gorontalo", "Jambi", "Kalimantan Tengah", "Papua Barat", "Sumatera Utara", "Riau", "Sulawesi Utara"," Maluku Utara", "Sumatera Barat", "Yogyakarta", "Maluku", "Nusa Tenggara Barat", "Sulawesi Tenggara"," Sulawesi Tengah", "Papua"); 

?>
<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_lokasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Lokasi</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewLokasi">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label for="view_lokasi_owner">Koordinator Setempat :</label>
							<label name="view_lokasi_owner" id="view_lokasi_owner" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_name">Nama sekolah :</label>
							<textarea disabled name="view_lokasi_name" id="view_lokasi_name" rows="2" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_lokasi_image">Gambar :</label><br>
							<center><img id="imgPreviewLokasiView" src="" height:auto;width:auto;"></center>
							<textarea readonly name="view_lokasi_image" id="view_lokasi_image" rows="2" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_lokasi_province">Provinsi :</label>
							<label name="view_lokasi_province" id="view_lokasi_province" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_city">Kota :</label>
							<label name="view_lokasi_city" id="view_lokasi_city" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_address">Alamat :</label>
							<textarea disabled name="view_lokasi_address" id="view_lokasi_address" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_lokasi_phone">No.Telepon :</label>
							<label name="view_lokasi_phone" id="view_lokasi_phone" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_since">Menjadi anggota sejak :</label>
							<label name="view_member_since" id="view_member_since" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_active_date">Active Date : </label>
							<label name="view_lokasi_active_date" id="view_lokasi_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_expire_date">Expire Date : </label>
							<label name="view_lokasi_expire_date" id="view_lokasi_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_status">Status : </label>
							<label name="view_lokasi_status" id="view_lokasi_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_user_create">User Create : </label>
							<label name="view_lokasi_user_create" id="view_lokasi_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_lokasi_user_create_date">User Create Date : </label>
							<label name="view_lokasi_user_create_date" id="view_lokasi_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_lokasi_user_update">User Update : </label>
							<label name="view_lokasi_user_update" id="view_lokasi_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_lokasi_user_update_date">User Update Date : </label>
							<label name="view_lokasi_user_update_date" id="view_lokasi_user_update_date" class="form-control"></label>
						</div>

					</div></form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_lokasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Lokasi</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateLokasi">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_lokasi_owner">Koordinator Setempat :</label>
							<input type="text" name="update_lokasi_owner" id="update_lokasi_owner" placeholder="Masukkan nama pemilik" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_lokasi_name">Nama sekolah :</label>
							<textarea name="update_lokasi_name" id="update_lokasi_name" placeholder="Masukkan nama sekolah" rows="2" cols="50" maxlength="50" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group">
							<label for="update_lokasi_image">Gambar :</label>
							<input type="file" name="update_lokasi_image" id="update_lokasi_image" class="form-control-file update-image" onchange="readURL(this,'imgPreviewLokasiUpdate');"><br>
							<textarea readonly name="current_lokasi_image" id="current_lokasi_image" rows="2" style="resize: none;" class="form-control"></textarea>
							<textarea readonly hidden name="current_lokasi_image2" id="current_lokasi_image2" rows="2" class="form-control"></textarea>
							<center><img id="imgPreviewLokasiUpdate" src="" ></center>
							<div class="text-right mt-1"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgPreviewLokasiUpdate','current_lokasi_image','update_lokasi_image');return false;">Hapus gambar</button> 
							 </div> 
						</div>
						<div class="form-group">
							<label for="update_lokasi_province">Provinsi :</label>
							<select class="form-control" name="update_lokasi_province" id="update_lokasi_province">
								<?php 
								foreach($regions as $region) { ?>
									<option value="<?= $region?>"><?= $region ?></option>
								<?php  } ?>
							</select>
						</div>
						<div class="form-group">
							<label for="update_lokasi_city">Kota :</label>
							<input type="text" name="update_lokasi_city" id="update_lokasi_city" placeholder="Masukkan nama kota" maxlength="30" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_lokasi_address">Alamat :</label>
							<textarea name="update_lokasi_address" id="update_lokasi_address" placeholder="Masukkan alamat sekolah" rows="4" cols="50" maxlength="100" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group">
							<label for="update_lokasi_phone">No.Telepon :</label>
							<input type="text" name="update_lokasi_phone" id="update_lokasi_phone" placeholder="Masukkan nomor telepon" maxlength="20" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_member_since">Menjadi anggota sejak :</label>
							<input type="date" name="update_member_since" id="update_member_since" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="update_lokasi_status">Status :</label>
							<select class="form-control" name="update_lokasi_status" id="update_lokasi_status">
								<option value = "0">Tidak Aktif</option>
								<option value = "1">Aktif</option>
							</select>
						</div>
						<div class="form-group">
							<label for="update_lokasi_active_date">Active Date :</label>
							<input type="date" name="update_lokasi_active_date" id="update_lokasi_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="update_lokasi_expire_date">Expire Date :</label>
							<input type="date" name="update_lokasi_expire_date" id="update_lokasi_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<input type="hidden" name="update_lokasi_id" id="update_lokasi_id" class="form-control">
						</div>
					</div>	
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="UpdateLokasiDetails(id)">Save Changes</button>
				</div>

			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_lokasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Lokasi</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddLokasi">
					<div class="modal-body" id="bodyModal">
						<div class="form-group">
							<label for="lokasi_owner">Koordinator Setempat :</label>
							<input type="text" name="lokasi_owner" id="lokasi_owner" placeholder="Masukkan nama pemilik" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="lokasi_name">Nama Sekolah :</label>
							<textarea name="lokasi_name" id="lokasi_name" placeholder="Masukkan nama sekolah" rows="2" cols="50" maxlength="50" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group">
							<label for="lokasi_image">Gambar :</label>
							<input type="file" style="margin-bottom: 15px" name="lokasi_image" class="form-control-file add-image" id="lokasi_image" onchange="readURL(this,'imgPreviewLokasiAdd');"><br>
							<center><img id="imgPreviewLokasiAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
						</div>
						<div class="form-group">
							<label for="lokasi_province">Provinsi :</label>
							<select class="form-control" name="lokasi_province" id="lokasi_province">
								<?php foreach($regions as $region) { ?>
									<option value="<?= $region?>"><?= $region ?></option>
								<?php  } ?>
							</select>
						</div>
						<div class="form-group">
							<label for="lokasi_city">Kota :</label>
							<input type="text" name="lokasi_city" id="lokasi_city" placeholder="Masukkan nama kota" maxlength="30" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="lokasi_address">Alamat :</label>
							<textarea name="lokasi_address" id="lokasi_address" placeholder="Masukkan alamat sekolah" rows="4" cols="50" maxlength="100" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group">
							<label for="lokasi_phone">No.Telepon :</label>
							<input type="text" name="lokasi_phone" id="lokasi_phone" placeholder="Masukkan nomor telepon" maxlength="20" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="member_since">Menjadi anggota sejak :</label>
							<input type="date" name="member_since" id="member_since" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="lokasi_status">Status :</label>
							<select class="form-control" name="lokasi_status" id="lokasi_status">
								<option value = "0">Tidak Aktif</option>
								<option value = "1">Aktif</option>
							</select>
						</div>
						<div class="form-group">
							<label for="lokasi_active_date">Active Date :</label>
							<input type="date" name="lokasi_active_date" id="lokasi_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="lokasi_expire_date">Expire Date :</label>
							<input type="date" name="lokasi_expire_date" id="lokasi_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>	
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordLokasi()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		$(document).ready(function(){
			$(".add-image").filestyle({text: 'Unggah Gambar'});
			$(".update-image").filestyle({text: 'Ubah Gambar'});
		}); 
	</script>
