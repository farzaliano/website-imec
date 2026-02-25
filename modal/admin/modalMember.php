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

$query_data_voucher_list = "SELECT * FROM voucher WHERE voucher_status = 1 AND voucher_active_date <= CURDATE() AND voucher_expire_date >= CURDATE()";
$data_voucher_list = query($query_data_voucher_list);

$query_data_exam_schedule_list = "SELECT * FROM exam_schedule";
$data_exam_schedule_list = query($query_data_exam_schedule_list);


if(isset($_POST["member_id"]))
{
	$member_id = $_POST['member_id'];

	/**/
	$query_data_reward = "SELECT member_reward_id, reward_receive_date, reward_point FROM member_reward WHERE member_id = ? ORDER BY reward_receive_date DESC";
	$params = array("s" , $member_id);
	$data_reward = queryReadAll($query_data_reward,$params);
	
	$query_data_voucher = "SELECT member_voucher_id, r.member_id, voucher_name, nama, email, voucher_receive_date, voucher_expire_date, r.status FROM member_voucher r  join voucher m on(r.voucher_id = m.voucher_id) join member a on(r.member_id = a.member_id) WHERE r.member_id = ? AND r.status = 1 AND voucher_expire_date >= CURDATE()";
	$params = array("s" , $member_id);
	$data_voucher = queryReadAll($query_data_voucher,$params);

	$query_data_schedule = "SELECT member_schedule_id, exam_schedule_name, exam_schedule_start_date, exam_schedule_end_date FROM member_schedule m  join exam_schedule e on(m.exam_schedule_id = e.exam_schedule_id) WHERE member_id = ?";
	$params = array("s" , $member_id);
	$data_schedule = queryReadAll($query_data_schedule,$params);

	// $query_data_exam_report = "SELECT member_exam_report_id, member_exam_report_date, member_exam_report_info, member_exam_report_file, user_create, user_create_date, user_update, user_update_date, nama, email FROM member_exam_report r JOIN member a on(r.member_id = a.member_id) WHERE r.member_id = ?";
	$query_data_exam_report = "SELECT * FROM member_exam_report WHERE member_id = ? ORDER BY member_exam_report_date DESC";
	$params = array("s" , $member_id);
	$data_exam_report = queryReadAll($query_data_exam_report,$params);

	$query_data_appointment_detail = "SELECT * FROM member_appointment_detail WHERE member_id = ? ORDER BY member_appointment_detail_id DESC";
	$params = array("s" , $member_id);
	$data_appointment_detail = queryReadAll($query_data_appointment_detail,$params);


}


?>


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_member" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">View Kandidat Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewMember">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<div class="p-2" style="background-color: lightgrey">
							<h5>Data Pendaftar / Penanggung Jawab :</h5>
							<hr>
							<div class="form-group">
								<label for="view_applicant_id">ID Pendaftar / Penanggung Jawab :</label>
								<label name="view_applicant_id" id="view_applicant_id" class="form-control"></label>
							</div>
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
								<label for="view_applicant_email">Email :</label>
								<textarea disabled name="view_applicant_email" id="view_applicant_email" rows="3" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<hr>
						<div class="form-group">
							<h5>Data Kandidat :</h5>
						</div>
						<hr>
						<div class="form-group">
							<label for="view_member_id">ID Kandidat :</label>
							<label name="view_member_id" id="view_member_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_category">Kategori :</label>
							<label name="view_member_category" id="view_member_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_name">Nama :</label>
							<label name="view_member_name" id="view_member_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_phone">No Telp :</label>
							<label name="view_member_phone" id="view_member_phone" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_address">Alamat :</label>
							<textarea disabled name="view_member_address" id="view_member_address" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_member_email">Email :</label>
							<textarea disabled name="view_member_email" id="view_member_email" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_member_membership">Tipe Kandidat : </label>
							<label name="view_member_membership" id="view_member_membership" class="form-control"></label>
						</div>

						<div class="form-group">
							<label for="view_member_active_date">Tanggal Aktif : </label>
							<label name="view_member_active_date" id="view_member_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_expire_date">Tanggal Expire : </label>
							<label name="view_member_expire_date" id="view_member_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_status">Status : </label>
							<label name="view_member_status" id="view_member_status" class="form-control"></label>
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
<div class="modal fade" id="update_modal_member" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Kandidat</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateMember">
				<div class="modal-body">
					<div class="p-2" style="background-color: lightgrey">
						<h5>Data Pendaftar / Penanggung Jawab :</h5>
						<hr>
<!-- 						<div class="form-group">
							<label for="update_applicant_category">Kategori :</label>
							<select class="form-control" name="update_applicant_category" id="update_applicant_category">
								<option hidden value = "">Pilih Kategori</option>
								<option value = "Exam Centre/Sekolah Musik">Exam Centre / Sekolah Musik</option>
								<option value = "Private Studio/Guru Musik">Private Studio / Guru Musik</option>
							</select> 
						</div> -->
						<div class="form-group">
							<label for="update_applicant_id">ID Pendaftar / Penanggung Jawab :</label>
							<label name="update_applicant_id" id="update_applicant_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_applicant_category">Kategori :</label>
							<label name="update_applicant_category" id="update_applicant_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_applicant_name">Nama :</label>
							<label name="update_applicant_name" id="update_applicant_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_applicant_phone">No.Telp :</label>
							<label name="update_applicant_phone" id="update_applicant_phone" class="form-control"></label>
						</div>
				<!-- 		<div class="form-group">
							<label for="update_applicant_email">Email :</label>
							<textarea disabled name="update_applicant_email" id="update_applicant_email" rows="3" style="resize: none;" class="form-control"></textarea>
						</div> -->
					</div>
					<hr>
					<h5>Data Kandidat :</h5>
					<hr>
					<div class="form-group">
						<label for="update_member_id">ID Kandidat :</label>
						<label name="update_member_id" id="update_member_id" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="update_member_name">Nama :</label>
						<input type="text" name="update_member_name" id="update_member_name" placeholder="Masukkan nama" maxlength="100" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_member_phone">No Telp :</label>
						<input type="text" name="update_member_phone" id="update_member_phone" placeholder="Masukkan nomor telepon" maxlength="20" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_member_address">Alamat :</label>
						<textarea name="update_member_address" id="update_member_address" placeholder="Masukkan alamat" rows="3" required style="resize: vertical;" maxlength="150" class="form-control" ></textarea>
					</div>
		<!-- 			<div class="form-group">
						<label for="update_member_email">Email :</label>
						<textarea name="update_member_email" id="update_member_email" placeholder="Masukkan email member" rows="3" required style="resize: none;" maxlength="150" class="form-control" ></textarea>
					</div> -->
					<div class="form-group">
						<label for="update_member_membership">Tipe Kandidat :</label>
						<select class="form-control" name="update_member_membership" id="update_member_membership">
							<option hidden value = "">Pilih Tipe Kandidat</option>
							<?php foreach ($data_membership as $row): ?>
								<option value = "<?= $row['membership_id']?>"><?= $row['membership_name']?></option>
							<?php endforeach ?>
						</select> 
					</div>
					<div class="form-group">
						<label for="update_member_status">Status :</label>
						<select class="form-control" name="update_member_status" id="update_member_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_member_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_member_active_date" id="update_member_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_member_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_member_expire_date" id="update_member_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>

					<div class="form-group">
						<input type="hidden" name="update_member_id" id="update_member_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateMemberDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE REWARD -->
<div class="modal fade" id="update_modal_member_reward" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateMemberReward">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="member_reward_id" id="member_reward_id" class="form-control">
					</div>

					<div class="form-group">
						<label for="member_reward_email">Email :</label>
						<textarea disabled name="member_reward_email" id="member_reward_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="member_reward_name">Nama :</label>
						<label name="member_reward_name" id="member_reward_name" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="total_member_reward_point">Total Point Reward :</label>
						<label name="total_member_reward_point" id="total_member_reward_point" class="form-control"></label>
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
													<button class="btn btn-danger action" onclick="DeleteMemberReward(<?= $row["member_reward_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>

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
					<button class="form-control btn btn-primary my-3" onclick="GetMemberDetailsRewardAdd($('#member_reward_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_member_reward"><i class="fas fa-plus"></i> Reward</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD REWARD -->
<div class="modal fade" id="add_modal_member_reward" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberReward">
				<div class="modal-body">
<!-- 					<div class="form-group">
						<input type="hidden" name="member_reward_id" id="member_reward_id" class="form-control">
					</div> -->
					<div class="form-group">
						<label for="member_reward_point">Reward Point :</label>
						<input type="text" name="member_reward_point" id="member_reward_point" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan jumlah reward point" maxlength="255" required class="form-control" min="1">
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRewardMember()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE VOUCHER -->
<div class="modal fade" id="update_modal_member_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Data Voucher Kandidat</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateMemberVoucher">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="member_voucher_id" id="member_voucher_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="member_voucher_name">Nama :</label>
						<label name="member_voucher_name" id="member_voucher_name" class="form-control"></label>
					</div>

					<div class="form-group">
						<label for="member_voucher_email">Email :</label>
						<textarea disabled name="member_voucher_email" id="member_voucher_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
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
													<button <?= ($row["status"] == 0)?'disabled':'' ?> class="btn btn-success action" onclick="UseVoucher('<?= $row["member_voucher_id"]?>','<?= $row["member_id"]?>');return false;">Use</button>
													<button class="btn btn-danger action" onclick="DeleteMemberVoucher(<?= $row["member_voucher_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>

												</td> 
											</tr>
											<?php 
											$i++;
										}
									}
									else{
										echo $data_voucher;
									}

									?>
								</tbody>
							</table>
						</div>
					</div>

					<button class="form-control btn btn-primary my-3" onclick="GetMemberDetailsVoucherAdd($('#member_voucher_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_member_voucher"><i class="fas fa-plus"></i> Voucher</button>

				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD VOUCHER -->
<div class="modal fade" id="add_modal_member_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberVoucher">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="add_member_voucher_id" id="member_voucher_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="member_voucher_select">Pilih Voucher :</label>
						<select class="form-control" name="member_voucher_select" id="member_voucher_select">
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
				<button type="button" class="btn btn-primary" onclick="AddVoucherMember()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE SCHEDULE -->
<div class="modal fade" id="update_modal_member_schedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Data Jadwal Kandidat</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateMemberSchedule">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="member_schedule_id" id="member_schedule_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="member_schedule_email">Email :</label>
						<textarea disabled name="member_schedule_email" id="member_schedule_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="member_schedule_name">Nama :</label>
						<label name="member_schedule_name" id="member_schedule_name" class="form-control"></label>
					</div>
					<hr>
					<div class="table-responsive">
						<table id="UpdateMemberScheduleHistoryTable" class="table table-bordered table-hover">
							<thead class="thead-dark">
								<tr>
									<th>No.</th>										
									<th>Nama Jadwal</th>
									<th>Tanggal Mulai</th>
									<th>Tanggal Berakhir</th>
									<th style="position: sticky; right: -1px;;">Action</th>
								</tr>
							</thead>

							<tbody id="UpdatetableExamScheduleHistoryBody">
								<?php 

								$i = 1;
								if(is_array($data_schedule))
								{
									foreach ($data_schedule as $row) {
										?>
										<tr>
											<td><?= $i ?></td>
											<td><?= $row["exam_schedule_name"]?></td>
											<td> <?= $row["exam_schedule_start_date"]?></td>	
											<td><?= $row["exam_schedule_end_date"]?></td>
											<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
												<button class="btn btn-danger action" onclick="DeleteMemberSchedule(<?= $row["member_schedule_id"]?>);return false;"><i class="fas fa-trash-alt"> </i> </button>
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
					<button class="form-control btn btn-primary my-3" onclick="GetMemberDetailsScheduleAdd($('#member_schedule_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_member_schedule"><i class="fas fa-plus"></i> Jadwal</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD SCHEDULE -->
<div class="modal fade" id="add_modal_member_schedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Jadwal</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberSchedule">
				<div class="modal-body">
					<div class="form-group">
						<label for="member_schedule_select">Pilih Jadwal Ujian :</label>
						<select class="form-control" name="member_schedule_select" id="member_schedule_select">
							<option value="" hidden>-- PILIH JADWAL UJIAN --</option>
							<?php 
							foreach ($data_exam_schedule_list as $row): ?>
								<option value = "<?=  $row['exam_schedule_id'] ?>"><?=  $row['exam_schedule_name'] ?></option>
							<?php endforeach ?>
						</select>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddScheduleMember()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE EXAM REPORT -->
<div class="modal fade" id="update_modal_member_exam_report"  style="overflow: auto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog custom_modal_large" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Data 'Examiner Materials'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateMemberExamReport">
				<div class="modal-body">
					<div class="form-group">
						<input type="hidden" name="member_exam_report_id" id="member_exam_report_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="member_exam_report_email">Email :</label>
						<textarea disabled name="member_exam_report_email" id="member_exam_report_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="member_exam_report_name">Nama :</label>
						<label name="member_exam_report_name" id="member_exam_report_name" class="form-control"></label>
					</div>
					<hr>
					<div class="table-responsive">
						<table id="UpdateExamReportHistoryTable" class="table table-bordered table-hover">
							<thead class="thead-dark">
								<tr>
									<th>No.</th>										
									<th>File</th>
									<th>Nama</th>
									<th>Tanggal Diberikan</th>
									<th>Notes</th>
									<th style="position: sticky; right: -1px;;">Action</th>
								</tr>
							</thead>

							<tbody id="UpdatetableExamReportHistoryBody">
								<?php 

								$i = 1;
								if(is_array($data_exam_report))
								{
									foreach ($data_exam_report as $row) {
										?>
										<tr>
											<td><?= $i ?></td>
											<td><u><a class="text-primary" target="_blank" href="../files/membership_only_pages/member_appointment_details/<?= $row["member_exam_report_file"] ?>"><?= $row["member_exam_report_file"]?></a></u></td>
											<td> <?= $row["member_exam_report_name"]?></td>
											<td> <?= $row["member_exam_report_date"]?></td>
											<td ><?= substr($row["member_exam_report_info"],0, 50);  if(strlen($row["member_exam_report_info"]) > 50) { echo(' ... <div class="text-muted">(klik update untuk selengkapnya)</div>'); ?>
											
											<?php ;}?></td>
											<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
												<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/membership_only_pages/member_appointment_details/".$row['member_exam_report_file'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
												<button class="btn btn-warning action" data-dismiss="modal" data-toggle="modal" onclick="GetMemberDetailsExamReportUpdate(<?= $row["member_exam_report_id"]?>);return false;"><i class="fas fa-pencil-alt"></i></button>
												<button class="btn btn-danger action" onclick="DeleteMemberExamReport(<?= $row["member_exam_report_id"]?>);return false;"><i class="fas fa-trash-alt"> </i></button>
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
					<button class="form-control btn btn-primary my-3" onclick="GetMemberDetailsExamReportAdd($('#member_exam_report_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_member_exam_report"><i class="fas fa-plus"></i> Exam Report</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD EXAM REPORT -->
<div class="modal fade" id="add_modal_member_exam_report"  style="overflow: auto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah 'Examiner Materials'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberExamReport">
				<div class="modal-body">
					<input type="hidden" name="add_member_exam_report_id" id="add_member_exam_report_id" class="form-control">
					<div class="form-group">
						<label for="member_exam_report_date">Tanggal diberikan :</label>
						<input type="date" name="member_exam_report_date" id="member_exam_report_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="member_exam_report_file_name">Nama :</label>
						<input type="text" name="member_exam_report_file_name" id="member_exam_report_file_name" placeholder="Masukkan nama 'Examiner Materials'" maxlength="100" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="member_exam_report_info">Notes :</label>
						<textarea name="member_exam_report_info" id="member_exam_report_info" rows="5" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="member_exam_report_file">Pilih File :</label>
						<div id="member_exam_report_file_box"><input type="file" style="margin-bottom: 15px" name="member_exam_report_file" id="member_exam_report_file" class="form-control-file add-file"></div><br>
					</div>

				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddExamReportMember()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE EXAM REPORT (DETAIL) -->
<div class="modal fade" id="update_detail_modal_member_exam_report"  style="overflow: auto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog modal-lg" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update 'Examiner Materials'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateDetailMemberExamReport">
				<div class="modal-body">
					<input type="hidden" name="update_detail_member_exam_report_id" id="update_detail_member_exam_report_id" class="form-control">
					<div class="form-group">
						<label for="update_member_exam_report_date">Tanggal diberikan :</label>
						<input type="date" name="update_member_exam_report_date" id="update_member_exam_report_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_member_exam_report_file_name">Nama :</label>
						<input type="text" name="update_member_exam_report_file_name" id="update_member_exam_report_file_name" placeholder="Masukkan nama 'Examiner Materials'" maxlength="100" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_member_exam_report_info">Notes :</label>
						<textarea name="update_member_exam_report_info" id="update_member_exam_report_info" rows="5" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="update_member_exam_report_file">Pilih File :</label>
						<input type="file" style="margin-bottom: 15px" name="update_member_exam_report_file" id="update_member_exam_report_file" class="form-control-file update-file"><br>
						<label for="current_member_exam_report_file">File yang tersimpan saat ini:</label>
						<textarea readonly name="current_member_exam_report_file" id="current_member_exam_report_file" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_member_exam_report_file_2" id="current_member_exam_report_file_2" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="member_exam_report_user_create">User Create : </label>
						<label name="member_exam_report_user_create" id="member_exam_report_user_create" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="member_exam_report_user_create_date">User Create Date : </label>
						<label name="member_exam_report_user_create_date" id="member_exam_report_user_create_date" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="member_exam_report_user_update">User Update : </label>
						<label name="member_exam_report_user_update" id="member_exam_report_user_update" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="member_exam_report_user_update_date">User Update Date : </label>
						<label name="member_exam_report_user_update_date" id="member_exam_report_user_update_date" class="form-control"></label>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateExamReportMember()">Update</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE APPOINTMENT DETAIL -->
<div class="modal fade" id="update_modal_member_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
						<label for="member_appointment_detail_id">ID :</label>
						<input type="text" readonly name="member_appointment_detail_id" id="member_appointment_detail_id" class="form-control">
					</div>
					<div class="form-group">
						<label for="member_appointment_detail_email">Email :</label>
						<textarea disabled name="member_appointment_detail_email" id="member_appointment_detail_email" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="member_appointment_detail_name">Nama :</label>
						<label name="member_appointment_detail_name" id="member_appointment_detail_name" class="form-control"></label>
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
											<td><u><a class="text-primary" target="_blank" href="../files/membership_only_pages/member_appointment_details/<?= $row["member_appointment_file"] ?>"><?= $row["member_appointment_file"]?></a></u></td>
											<td> <?= $row["member_appointment_name"]?></td>
											<td><?= $row["member_appointment_active_date"]?></td>
											<td><?= $row["member_appointment_expire_date"]?></td>
											<td bgcolor="white" style="position: sticky; right: -1px;" align="center">
												<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/membership_only_pages/member_appointment_details/".$row['member_appointment_file'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
												<button class="btn btn-warning action" data-dismiss="modal" data-toggle="modal" onclick="GetMemberDetailsAppointmentDetailUpdate(<?= $row["member_appointment_detail_id"]?>);return false;"><i class="fas fa-pencil-alt"></i></button>
												<button class="btn btn-danger action" onclick="DeleteMemberAppointmentDetail(<?= $row["member_appointment_detail_id"]?>);return false;"><i class="fas fa-trash-alt"> </i></button>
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
					<button class="form-control btn btn-primary my-3" onclick="GetMemberDetailsAppointmentDetailAdd($('#member_appointment_detail_id').val())" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_member_appointment_detail"><i class="fas fa-plus"></i> Appointment Detail</button>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD APPOINTMENT DETAIL -->
<div class="modal fade"  style="overflow: auto"  id="add_modal_member_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberAppointmentDetail">
				<div class="modal-body">
					<input type="hidden" name="add_member_appointment_detail_id" id="add_member_appointment_detail_id" class="form-control">
					<div class="form-group">
						<label for="add_member_appointment_detail_name">Nama :</label>
						<input type="text" name="add_member_appointment_detail_name" id="add_member_appointment_detail_name" placeholder="Nama Appointment Detail" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="add_member_appointment_detail_active_date">Tanggal Aktif :</label>
						<input type="date" name="add_member_appointment_detail_active_date" id="add_member_appointment_detail_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="add_member_appointment_expire_date">Tanggal Expire :</label>
						<input type="date" name="add_member_appointment_detail_expire_date" id="add_member_appointment_detail_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="add_member_appointment_detail_file">Pilih File Appointment Detail :</label>
						<div id="add_member_appointment_detail_file_box"><input type="file" style="margin-bottom: 15px" name="add_member_appointment_detail_file" id="add_member_appointment_detail_file" class="form-control-file add-file"></div><br>
					</div>

				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddAppointmentDetailMember()">Submit</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL UPDATE APPOINTMENT DETAIL (DETAIL) -->
<div class="modal fade" style="overflow: auto" id="update_detail_modal_member_appointment_detail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormUpdateDetailMemberAppointmentDetail">
				<div class="modal-body">
					<input type="hidden" name="update_detail_member_appointment_detail_id" id="update_member_appointment_detail_id" class="form-control">

					<div class="form-group">
						<label for="update_member_appointment_detail_name">Nama File :</label>
						<input type="text" name="update_member_appointment_detail_name" id="update_member_appointment_detail_name" placeholder="Nama Appointment Detail" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_member_appointment_detail_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_member_appointment_detail_active_date" id="update_member_appointment_detail_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_member_appointment_detail_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_member_appointment_detail_expire_date" id="update_member_appointment_detail_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_member_appointment_detail_file">Pilih File Appointment Detail :</label>
						<input type="file" style="margin-bottom: 15px" name="update_member_appointment_detail_file" id="update_member_appointment_detail_file" class="form-control-file update-file"><br>
						<label for="current_member_appointment_detail_file">File yang tersimpan saat ini:</label>
						<textarea readonly name="current_member_appointment_detail_file" id="current_member_appointment_detail_file" rows="2" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_member_appointment_detail_file_2" id="current_member_appointment_detail_file_2" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="member_appointment_detail_user_create">User Create : </label>
						<label name="member_appointment_detail_user_create" id="member_appointment_detail_user_create" class="form-control"></label>
					</div>
					<div class="form-group">
						<label for="member_appointment_detail_user_create_date">User Create Date : </label>
						<label name="member_appointment_detail_user_create_date" id="member_appointment_detail_user_create_date" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="member_appointment_detail_user_update">User Update : </label>
						<label name="member_appointment_detail_user_update" id="member_appointment_detail_user_update" class="form-control"></label>
					</div>
					<div class="form-group">	
						<label for="member_appointment_detail_user_update_date">User Update Date : </label>
						<label name="member_appointment_detail_user_update_date" id="member_appointment_detail_user_update_date" class="form-control"></label>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateAppointmentDetailMember()">Update</button>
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
		$('#ViewMemberScheduleHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#UpdateMemberScheduleHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#ViewExamReportHistoryTable').DataTable({
			"pageLength": 3
		});
		$('#UpdateExamReportHistoryTable').DataTable({
			"pageLength": 3
		});

		$('#UpdateAppointmentDetailHistoryTable').DataTable({
			"pageLength": 3
		});



		$(".update-file").filestyle({text: 'Ubah File'});
		$(".add-file").filestyle({text: 'Unggah File'});

		/*SET POSITIVE NUMBER ONLY*/
		setInputFilter(document.getElementById("member_reward_point"), function(value) {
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

		$("#member_reward_point").keypress(function (e) {
			var inputValueLength = this.value.length + 1;

			if(20 < inputValueLength) {
				return false;
			}
		});
		$("#member_reward_point").change(function (e) {
			var inputValueLength = this.value.length + 1;

			if(20 < inputValueLength) {
				return false;
			}
		});

	} );
</script>





