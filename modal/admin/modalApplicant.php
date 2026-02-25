<?php 
session_start();
include '../../function/query.php';
include '../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../admin/login.php");
	exit;
}

$data_voucher = null;

$query_data_membership = "SELECT * FROM membership";
$data_membership = query($query_data_membership);

$query_data_voucher_list = "SELECT * FROM voucher WHERE voucher_status = 1 AND voucher_expire_date >= CURDATE()";
$data_voucher_list = query($query_data_voucher_list);



if(isset($_POST["applicant_id"]))
{
	$applicant_id = $_POST['applicant_id'];

	/**/
	$query_data_reward = "SELECT applicant_reward_id, reward_receive_date, reward_point FROM applicant_reward WHERE applicant_id = ? ORDER BY reward_receive_date DESC";
	$params = array("s" , $applicant_id);
	$data_reward = queryReadAll($query_data_reward,$params);
	
	$query_data_voucher = "SELECT applicant_voucher_id, r.applicant_id, voucher_name, voucher_receive_date, voucher_expire_date, r.status FROM applicant_voucher r join voucher m on(r.voucher_id = m.voucher_id) WHERE r.applicant_id = ? AND r.status = 1 AND voucher_expire_date >= CURDATE()";
	$params = array("s" , $applicant_id);
	$data_voucher = queryReadAll($query_data_voucher,$params);

	$query_data_member = "SELECT member_id, nama, email, telepon, active_date, expire_date, member_status, membership_name FROM member m LEFT JOIN membership s ON(m.member_membership = s.membership_id) WHERE applicant_id = ?";
	$params = array("s" , $applicant_id);
	$data_member = queryReadAll($query_data_member,$params);

	$query_data_member_available = "SELECT member_id, nama, email, telepon, active_date, expire_date, member_status, membership_name FROM member m LEFT JOIN membership s ON(m.member_membership = s.membership_id) WHERE applicant_id IS NULL";
	$data_member_available = query($query_data_member_available);
	
	$query_data_appointment_detail = "SELECT * FROM applicant_appointment_detail WHERE applicant_id = ? ORDER BY applicant_appointment_detail_id DESC";
	$params = array("s" , $applicant_id);
	$data_appointment_detail = queryReadAll($query_data_appointment_detail,$params);


}

?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_applicant" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Pendaftar / Penanggung Jawab</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewApplicant">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<div class="form-group">
							<label for="view_applicant_category">Kategori :</label>
							<label name="view_applicant_category" id="view_applicant_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_applicant_name">Nama :</label>
							<label name="view_applicant_name" id="view_applicant_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_applicant_phone">No.Telp :</label>
							<label name="view_applicant_phone" id="view_applicant_phone" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_applicant_address">Alamat :</label>
							<textarea disabled name="view_applicant_address" id="view_applicant_address" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_applicant_email">Email :</label>
							<textarea disabled name="view_applicant_email" id="view_applicant_email" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_applicant_membership">Tipe Member : </label>
							<label name="view_applicant_membership" id="view_applicant_membership" class="form-control"></label>
						</div>

						<div class="form-group">
							<label for="view_applicant_active_date">Tanggal Aktif : </label>
							<label name="view_applicant_active_date" id="view_applicant_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_applicant_expire_date">Tanggal Expire : </label>
							<label name="view_applicant_expire_date" id="view_applicant_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_applicant_status">Status : </label>
							<label name="view_applicant_status" id="view_applicant_status" class="form-control"></label>
						</div>
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal_applicant" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Pendaftar / Penanggung Jawab</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateApplicant">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_applicant_category">Kategori :</label>
						<select class="form-control" name="update_applicant_category" id="update_applicant_category">
							<option hidden value = "">Pilih Kategori</option>
							<option value = "Exam Centre/Sekolah Musik">Exam Centre / Sekolah Musik</option>
							<option value = "Private Studio/Guru Musik">Private Studio / Guru Musik</option>
						</select> 
					</div>
					<div class="form-group">
						<label for="update_applicant_name">Nama :</label>
						<input type="text" name="update_applicant_name" id="update_applicant_name" placeholder="Masukkan nama" maxlength="100" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_applicant_phone">No Telp :</label>
						<input type="text" name="update_applicant_phone" id="update_applicant_phone" placeholder="Masukkan nomor telepon" maxlength="20" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_applicant_address">Alamat :</label>
						<textarea name="update_applicant_address" id="update_applicant_address" placeholder="Masukkan alamat" rows="3" required style="resize: vertical;" class="form-control" ></textarea>
					</div>
					<!-- <div class="form-group">
						<label for="update_applicant_email">Email :</label>
						<textarea name="update_applicant_email" id="update_applicant_email" placeholder="Masukkan email applicant" rows="3" required style="resize: none;" maxlength="150" class="form-control" ></textarea>
					</div> -->
					<div class="form-group">
						<label for="update_applicant_membership">Tipe Member :</label>
						<select class="form-control" name="update_applicant_membership" id="update_applicant_membership">
							<option hidden value = "">Pilih Tipe Pendaftar / Penanggung Jawab</option>
							<?php foreach ($data_membership as $row): ?>
								<option value = "<?= $row['membership_id']?>"><?= $row['membership_name']?></option>
							<?php endforeach ?>
						</select> 
					</div>
					<div class="form-group">
						<label for="update_applicant_status">Status :</label>
						<select class="form-control" name="update_applicant_status" id="update_applicant_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_applicant_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_applicant_active_date" id="update_applicant_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_applicant_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_applicant_expire_date" id="update_applicant_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>

					<div class="form-group">
						<input type="hidden" name="update_applicant_id" id="update_applicant_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateApplicantDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE REWARD -->
<div class="modal fade" id="update_modal_applicant_reward" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Reward</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateApplicantReward">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="applicant_reward_id" id="applicant_reward_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="applicant_reward_email">Email :</label>
						<textarea disabled name="applicant_reward_email" id="applicant_reward_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="applicant_reward_name">Nama :</label>
						<label name="applicant_reward_name" id="applicant_reward_name" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="total_applicant_reward_point">Total Point Reward :</label>
						<label name="total_applicant_reward_point" id="total_applicant_reward_point" class="form-control"></label>
					</div>

					<hr>
					<div class="form-group">
						<div class="table-responsive">
							<table id="UpdaterewardHistoryTable" class="table table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>No.</th>										
										<th>Tanggal Diberikan</th>
										<th>Jumlah</th>
										<th style="position: sticky; right: -1px;">Action</th>
									</tr>
								</thead>

								<tbody id="UpdatetableRewardHistoryBody">
									<?php 

									$i = 1;
									if(is_array($data_reward))
									{
										foreach ($data_reward as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td> <?= $row["reward_receive_date"]?></td>	
												<td><?= $row["reward_point"]?></td>
												<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
													<button class="btn btn-danger action" onclick="DeleteApplicantReward(<?= $row["applicant_reward_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>

												</td> 
											</tr>
											<?php 
											$i++;
										}
									}

									?>
								</tbody>
							</table>
						</div>
					</div>
					<button class="form-control btn btn-primary my-3" onclick="GetApplicantDetailsRewardAdd($('#applicant_reward_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_applicant_reward"><i class="fas fa-plus"></i> Reward</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD REWARD -->
<div class="modal fade" id="add_modal_applicant_reward" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Reward</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddApplicantReward">
				<div class="modal-body">
<!-- 					<div class="form-group">
						<input type="hidden" name="applicant_reward_id" id="applicant_reward_id" class="form-control">
					</div> -->
					<div class="form-group">
						<label for="applicant_reward_point">Reward Point :</label>
						<input type="text" name="applicant_reward_point" id="applicant_reward_point" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan jumlah reward point" maxlength="255" required class="form-control" min="1">
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRewardApplicant()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE VOUCHER -->
<div class="modal fade" id="update_modal_applicant_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Data Voucher Pendaftar / Penanggung Jawab</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateApplicantVoucher">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="applicant_voucher_id" id="applicant_voucher_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="applicant_voucher_name">Nama :</label>
						<label name="applicant_voucher_name" id="applicant_voucher_name" class="form-control"></label>
					</div>

					<div class="form-group">
						<label for="applicant_voucher_email">Email :</label>
						<textarea disabled name="applicant_voucher_email" id="applicant_voucher_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>

					<hr>
					<div class="form-group">
						<div class="table-responsive">
							<table id="UpdatevoucherHistoryTable" class="table table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>No.</th>										
										<th>Nama Voucher</th>
										<th>Tanggal Diberikan</th>
										<th>Tanggal Expire</th>
										<th style="position: sticky; right: -1px;;">Action</th>
									</tr>
								</thead>

								<tbody id="UpdatetableVoucherHistoryBody">
									<?php 

									$i = 1;
									if(is_array($data_voucher))
									{
										foreach ($data_voucher as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td><?= $row["voucher_name"]?></td>
												<td> <?= $row["voucher_receive_date"]?></td>	
												<td><?= $row["voucher_expire_date"]?></td>
												<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
													<button <?= ($row["status"] == 0)?'disabled':'' ?> class="btn btn-success action" onclick="UseVoucherApplicant('<?= $row["applicant_voucher_id"]?>','<?= $row["applicant_id"]?>');return false;">Use</button>
													<button class="btn btn-danger action" onclick="DeleteApplicantVoucher(<?= $row["applicant_voucher_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>

												</td> 
											</tr>
											<?php 
											$i++;
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>

					<button class="form-control btn btn-primary my-3" onclick="GetApplicantDetailsVoucherAdd($('#applicant_voucher_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_applicant_voucher"><i class="fas fa-plus"></i> Voucher</button>

				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD VOUCHER -->
<div class="modal fade" id="add_modal_applicant_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Voucher</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddApplicantVoucher">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="add_applicant_voucher_id" id="add_applicant_voucher_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="add_applicant_voucher_select">Pilih Voucher :</label>
						<select class="form-control" name="add_applicant_voucher_select" id="add_applicant_voucher_select">
							<option value="" hidden>-- PILIH VOUCHER --</option>
							<?php 
							foreach ($data_voucher_list as $row): ?>
								<option value = "<?=  $row['voucher_id'] ?>"><?=  $row['voucher_name'] ?></option>
							<?php endforeach ?>
						</select>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddVoucherApplicant()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE MEMBER LIST -->
<div class="modal fade" id="update_modal_applicant_member" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog custom_modal_large" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Daftar Kandidat dari Pendaftar / Penanggung Jawab</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateApplicantMember">
				<div class="modal-body">
					<div class="p-2" style="background-color: lightgrey">
						<h5>Data Pendaftar / Penanggung Jawab :</h5>
						<hr>
						<div class="form-group">
							<input type="hidden" name="applicant_member_id" id="applicant_member_id" class="form-control">
						</div>
						<div class="form-group">
							<label for="applicant_member_category">Kategori :</label>
							<label name="applicant_member_category" id="applicant_member_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="applicant_member_name">Nama:</label>
							<label name="applicant_member_name" id="applicant_member_name" class="form-control"></label>
						</div>

						<div class="form-group">
							<label for="applicant_member_email">Email:</label>
							<textarea disabled name="applicant_member_email" id="applicant_member_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
						</div>
					</div>
					<hr class="my-5">
					<h5>Daftar Kandidat :</h5>
					<hr>
					<div class="form-group">
							<label for="applicant_member_count" class="form-control bg-light font-weight-bold">Total Kandidat : <span><?= count($data_member) ?></span></label>
							
						</div>
					<div class="form-group">
						<div class="table-responsive">
							<table id="UpdatememberHistoryTable" class="table table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>No.</th>
										<th>ID Kandidat</th>
										<th>Tipe Member</th>									
										<th>Nama</th>
										<th>Email</th>
										
										<th style="position: sticky; right: -1px;;">Action</th>
									</tr>
								</thead>

								<tbody id="UpdatetableMemberHistoryBody">
									<?php 

									$i = 1;
									if(is_array($data_member))
									{
										foreach ($data_member as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td><?= $row["member_id"]?></td>
												<td><?= $row["membership_name"]?></td>
												<td> <?= $row["nama"]?></td>	
												<td><?= $row["email"]?></td>
												
												<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
													<button class="btn btn-danger action" onclick="DeleteApplicantMember(<?= $row["member_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>
												</td> 
											</tr>
											<?php 
											$i++;
										}
									}

									?>
								</tbody>
							</table>
						</div>
					</div>
					<div class="row justify-content-center align-self-center px-3">
<!-- 						<div class="col col-lg-2">
							1 of 3
						</div>
						<div class="col-md-auto">
							Variable width content
						</div>
						<div class="col col-lg-2">
							3 of 3
						</div> -->
						<button class="col col-xl-5 col-lg-5 col-md-5 col-sm-11 col-11 my-1 mx-1 form-control btn btn-success" onclick="GetApplicantDetailsMemberNewAdd($('#applicant_member_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_applicant_member_new"><i class="fas fa-plus"></i> Kandidat Baru [Email]</button>
						<button class="col col-xl-5 col-lg-5 col-md-5 col-sm-11 col-11 my-1 mx-1 form-control btn btn-warning" onclick="GetApplicantDetailsMemberAdd($('#applicant_member_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_applicant_member"><i class="fas fa-plus"></i> Kandidat yang sudah terdaftar</button>
					</div>


				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD MEMBER -->
<div class="modal fade" id="add_modal_applicant_member" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Kandidat</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddApplicantMember">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="add_applicant_member_id" id="add_applicant_member_id" class="form-control">
					</div>
					<div class="form-group">
						<div class="table-responsive">
							<table id="AddMemberTable" class="table table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>No.</th>
										<th>ID Kandidat</th>									
										<th>Nama Kandidat</th>
										<th>Email Kandidat</th>
										<th style="position: sticky; right: -1px;;">Action</th>
									</tr>
								</thead>

								<tbody id="UpdatetableMemberHistoryBody">
									<?php 
									$i = 1;
									if(is_array($data_member_available))
									{
										foreach ($data_member_available as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td><?= $row["member_id"]?></td>
												<td> <?= $row["nama"]?></td>	
												<td><?= $row["email"]?></td>
												<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
													<!-- <button class="btn btn-danger action" onclick="AddMemberApplicant(<?= $row["member_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button> -->
													<div class="checkbox">
														<label><input type="checkbox" value="<?= $row["member_id"]?>" class="member_available_id custom_checkbox_large"></label>
													</div>
												</td> 
											</tr>
											<?php 
											$i++;
										}
									}

									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddMemberApplicant()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD MEMBER NEW -->
<div class="modal fade" id="add_modal_applicant_member_new" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Kandidat Baru</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddApplicantMemberNew">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="add_applicant_member_new_id" id="add_applicant_member_new_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="add_applicant_member_new_name">Nama :</label>
						<input type="text" name="add_applicant_member_new_name" id="add_applicant_member_new_name" placeholder="Masukkan nama kandidat baru" maxlength="100" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="add_applicant_member_new_email">Email :</label>
						<textarea name="add_applicant_member_new_email" id="add_applicant_member_new_email" placeholder="Masukkan alamat email kandidat baru" rows="3" required style="resize: none;" maxlength="150" class="form-control" ></textarea>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddMemberNewApplicant()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE APPOINTMENT DETAIL -->
<div class="modal fade" id="update_modal_applicant_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog custom_modal_large" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Data 'Appointment Detail'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateMemberAppointmentDetail">
				<div class="modal-body">
					<div class="form-group">
						<label for="applicant_appointment_detail_id">ID :</label>
						<input type="text" readonly name="applicant_appointment_detail_id" id="applicant_appointment_detail_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="applicant_appointment_detail_email">Email :</label>
						<textarea disabled name="applicant_appointment_detail_email" id="applicant_appointment_detail_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="applicant_appointment_detail_name">Nama :</label>
						<label name="applicant_appointment_detail_name" id="applicant_appointment_detail_name" class="form-control"></label>
					</div>
					<hr>
					<div class="table-responsive">
						<table id="UpdateAppointmentDetailHistoryTable" class="table table-bordered table-hover">
							<thead class="thead-dark">
								<tr>
									<th>No.</th>
									<th>File</th>										
									<th>Nama Appointment</th>
									<th>Tanggal Aktif</th>
									<th>Tanggal Expire</th>
									<th style="position: sticky; right: -1px;;">Action</th>
								</tr>
							</thead>

							<tbody id="UpdatetableAppointmentDetailHistoryBody">
								<?php 

								$i = 1;
								if(is_array($data_appointment_detail))
								{
									foreach ($data_appointment_detail as $row) {
										?>
										<tr>
											<td><?= $i ?></td>
											<td><u><a class="text-primary" target="_blank" href="../files/membership_only_pages/applicant_appointment_details/<?= $row["applicant_appointment_file"] ?>"><?= $row["applicant_appointment_file"]?></a></u></td>
											<td> <?= $row["applicant_appointment_name"]?></td>
											<td><?= $row["applicant_appointment_active_date"]?></td>
											<td><?= $row["applicant_appointment_expire_date"]?></td>
											<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
												<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/membership_only_pages/applicant_appointment_details/".$row['applicant_appointment_file'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
												<button class="btn btn-warning action" data-dismiss="modal" data-toggle="modal" onclick="GetApplicantDetailsAppointmentDetailUpdate(<?= $row["applicant_appointment_detail_id"]?>);return false;"><i class="fas fa-pencil-alt"></i></button>
												<button class="btn btn-danger action" onclick="DeleteApplicantAppointmentDetail(<?= $row["applicant_appointment_detail_id"]?>);return false;"><i class="fas fa-trash-alt"> </i></button>
											</td> 
										</tr>
										<?php 
										$i++;
									}
								}
								?>
							</tbody>
						</table>
					</div>
					<button class="form-control btn btn-primary my-3" onclick="GetApplicantDetailsAppointmentDetailAdd($('#applicant_appointment_detail_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_applicant_appointment_detail"><i class="fas fa-plus"></i> Appointment Detail</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD APPOINTMENT DETAIL -->
<div class="modal fade"  style="overflow: auto"  id="add_modal_applicant_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah 'Appointment Detail'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddApplicantAppointmentDetail">
				<div class="modal-body">
					<input type="hidden" name="add_applicant_appointment_detail_id" id="add_applicant_appointment_detail_id" class="form-control">
					<div class="form-group">
						<label for="add_applicant_appointment_detail_name">Nama :</label>
						<input type="text" name="add_applicant_appointment_detail_name" id="add_applicant_appointment_detail_name" placeholder="Nama Appointment Detail" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="add_applicant_appointment_detail_active_date">Tanggal Aktif :</label>
						<input type="date" name="add_applicant_appointment_detail_active_date" id="add_applicant_appointment_detail_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="add_applicant_appointment_expire_date">Tanggal Expire :</label>
						<input type="date" name="add_applicant_appointment_detail_expire_date" id="add_applicant_appointment_detail_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="add_applicant_appointment_detail_file">Pilih File Appointment Detail :</label>
						<div id="add_applicant_appointment_detail_file_box"><input type="file" style="margin-bottom: 15px" name="add_applicant_appointment_detail_file" id="add_applicant_appointment_detail_file" class="form-control-file add-file"></div><br>
					</div>

				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddAppointmentDetailApplicant()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE APPOINTMENT DETAIL (DETAIL) -->
<div class="modal fade" style="overflow: auto" id="update_detail_modal_applicant_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update 'Appointment Detail'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateDetailApplicantAppointmentDetail">
				<div class="modal-body">
					<input type="hidden" name="update_detail_applicant_appointment_detail_id" id="update_applicant_appointment_detail_id" class="form-control">

					<div class="form-group">
						<label for="update_applicant_appointment_detail_name">Nama File :</label>
						<input type="text" name="update_applicant_appointment_detail_name" id="update_applicant_appointment_detail_name" placeholder="Nama Appointment Detail" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_applicant_appointment_detail_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_applicant_appointment_detail_active_date" id="update_applicant_appointment_detail_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_applicant_appointment_detail_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_applicant_appointment_detail_expire_date" id="update_applicant_appointment_detail_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_applicant_appointment_detail_file">Pilih File Appointment Detail :</label>
						<input type="file" style="margin-bottom: 15px" name="update_applicant_appointment_detail_file" id="update_applicant_appointment_detail_file" class="form-control-file update-file"><br>
						<label for="current_applicant_appointment_detail_file">File yang tersimpan saat ini:</label>
						<textarea readonly name="current_applicant_appointment_detail_file" id="current_applicant_appointment_detail_file" rows="2" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_applicant_appointment_detail_file_2" id="current_applicant_appointment_detail_file_2" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="applicant_appointment_detail_user_create">User Create : </label>
						<label name="applicant_appointment_detail_user_create" id="applicant_appointment_detail_user_create" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="applicant_appointment_detail_user_create_date">User Create Date : </label>
						<label name="applicant_appointment_detail_user_create_date" id="applicant_appointment_detail_user_create_date" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="applicant_appointment_detail_user_update">User Update : </label>
						<label name="applicant_appointment_detail_user_update" id="applicant_appointment_detail_user_update" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="applicant_appointment_detail_user_update_date">User Update Date : </label>
						<label name="applicant_appointment_detail_user_update_date" id="applicant_appointment_detail_user_update_date" class="form-control"></label>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateAppointmentDetailApplicant()">Update</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$('#UpdaterewardHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#ViewvoucherHistoryTable').dataTable({
			"pageLength": 3
		});
		$('#UpdatevoucherHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#ViewApplicantScheduleHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#UpdateApplicantScheduleHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#ViewExamReportHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#UpdateExamReportHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#UpdatememberHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#AddMemberTable').DataTable({
			"pageLength": 3
		});

		$(".update-file").filestyle({text: 'Ubah File'});
		$(".add-file").filestyle({text: 'Unggah File'});

		/*SET POSITIVE NUMBER ONLY*/
		setInputFilter(document.getElementById("applicant_reward_point"), function(value) {
			return /^\d*$/.test(value);
		});


		// FUNCTION POSITIVE NUMBER INPUT VALIDATION
		function setInputFilter(textbox, inputFilter) {
			["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
				textbox.addEventListener(event, function() {
					if (inputFilter(this.value)) {
						this.oldValue = this.value;
						this.oldSelectionStart = this.selectionStart;
						this.oldSelectionEnd = this.selectionEnd;
					} else if (this.hasOwnProperty("oldValue")) {
						this.value = this.oldValue;
						this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
					}
				});
			});
		}

		$("#applicant_reward_point").keypress(function (e) {
			var inputValueLength = this.value.length + 1;

			if(20 < inputValueLength) {
				return false;
			}
		});
		$("#applicant_reward_point").change(function (e) {
			var inputValueLength = this.value.length + 1;

			if(20 < inputValueLength) {
				return false;
			}
		});

	} );
</script>





