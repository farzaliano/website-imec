<?php  

	session_start();
	include '../../query.php';
	include '../../dbc.php';

	if(isset($_POST['id']))
	{
		$id = $_POST['id'];
	}

	$query_data_solo = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_solo_candidate ORDER BY candidate_email";
	$data_solo = query($query_data_solo);

	$query_data_certificate = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_certificate_candidate ORDER BY candidate_email";
	$data_certificate = query($query_data_certificate);

	$query_data_duetchoral = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_duetchoral_candidate ORDER BY candidate_email";
	$data_duetchoral = query($query_data_duetchoral);

	$query_data_group = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_group_candidate ORDER BY candidate_email";
	$data_group = query($query_data_group);

	$query_data_diploma = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_diploma ORDER BY candidate_email";
	$data_diploma = query($query_data_diploma);

	$query_data_theory = "SELECT DISTINCT candidate_email, candidate_first_name, candidate_middle_name, candidate_last_name FROM form_theory_candidate ORDER BY candidate_email";
	$data_theory = query($query_data_theory);

	$query_data_member = "SELECT * FROM member";
	$data_member = query($query_data_member);

	// Solo
	$solo = array();

	for ($i=0; $i < count($data_solo) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_solo[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($solo,$i);
				// unset($data_solo[$i]);
				// $data_solo = array_values($data_solo);
			}
		}	
	}
	for ($i=0; $i < count($solo) ; $i++) { 
		unset($data_solo[$solo[$i]]);		
	}
	$data_solo = array_values($data_solo);


	// Performance Certificate
	$certificate = array();

	for ($i=0; $i < count($data_certificate) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_certificate[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($certificate,$i);
				// unset($data_certificate[$i]);
				// $data_certificate = array_values($data_certificate);
			}
		}	
	}
	for ($i=0; $i < count($certificate) ; $i++) { 
		unset($data_certificate[$certificate[$i]]);		
	}
	$data_certificate = array_values($data_certificate);

	// Duet Choral
	$duetchoral = array();

	for ($i=0; $i < count($data_duetchoral) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_duetchoral[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($duetchoral,$i);
				// unset($data_solo[$i]);
				// $data_solo = array_values($data_solo);
			}
		}	
	}
	for ($i=0; $i < count($duetchoral) ; $i++) { 
		unset($data_duetchoral[$duetchoral[$i]]);		
	}
	$data_duetchoral = array_values($data_duetchoral);

	// Group
	$group = array();

	for ($i=0; $i < count($data_group) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_group[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($group,$i);
				// unset($data_group[$i]);
				// $data_group = array_values($data_group);
			}
		}	
	}
	for ($i=0; $i < count($group) ; $i++) { 
		unset($data_group[$group[$i]]);		

	}
	$data_group = array_values($data_group);
	// Diploma
	$diploma = array();

	for ($i=0; $i < count($data_diploma) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_diploma[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($diploma,$i);
				// unset($data_diploma[$i]);
				// $data_diploma = array_values($data_diploma);
			}
		}	
	}
	for ($i=0; $i < count($diploma) ; $i++) { 
		unset($data_diploma[$diploma[$i]]);		

	}
	$data_diploma = array_values($data_diploma);

	// Theory
	$theory = array();

	for ($i=0; $i < count($data_theory) ; $i++) { 
		for ($j=0; $j < count($data_member) ; $j++) { 
			if ($data_theory[$i]["candidate_email"] == $data_member[$j]["email"]) {
				array_push($theory,$i);
				// unset($data_theory[$i]);
				// $data_theory = array_values($data_theory);
			}
		}	
	}
	for ($i=0; $i < count($theory) ; $i++) { 
		unset($data_theory[$theory[$i]]);		
	}
	$data_theory = array_values($data_theory);
?>


<div class="col">
	<div class="table-responsive">
		<table id="memberTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort">No.</th>
					<th class="sort">Email</th>
					<th class="sort">Nama Penanggung Jawab</th>
					<th class="sort">Kategori Member</th>
					<th style="position: sticky; right: -1px;;">Action</th>
				</tr>
			</thead>

			<tbody id="tableMemberBody">
				<?php 

				$i = 1;
				if ($id == '0') {

					//  Solo
					if(is_array($data_solo))
					{
					if (count($data_solo) != 0) 
					{
						foreach ($data_solo as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					elseif (count($data_solo) == 0) 
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_solo;
					}
			
				}
				elseif ($id == '1') {

					//  Group
					if(is_array($data_certificate))
					{
					if (count($data_certificate) != 0) 
					{
						foreach ($data_certificate as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					else
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_certificate;
					}

				}	
				elseif ($id == '2') {

					//  Group
					if(is_array($data_duetchoral))
					{
					if (count($data_duetchoral) != 0) 
					{
						foreach ($data_duetchoral as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					else
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_duetchoral;
					}

				}	
				elseif ($id == '3') {

					//  Group
					if(is_array($data_group))
					{
					if (count($data_group) != 0) 
					{
						foreach ($data_group as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					else
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_group;
					}

				}
				elseif ($id == '4')
				{
					// Diploma
					if(is_array($data_diploma))
					{
					if (count($data_diploma) != 0) 
					{
						foreach ($data_diploma as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					else
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_diploma;
					}

				}
				elseif ($id == '5')
				{
					// Diploma
					if(is_array($data_theory))
					{
					if (count($data_theory) != 0) 
					{
						foreach ($data_theory as $row) {
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row["candidate_email"]?></td>
								<td><?= $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?></td>

								<?php $candidate_full_name = $row["candidate_first_name"] .' '. $row['candidate_middle_name'] .' '. $row['candidate_last_name'] ?>
								<td>
									<select id="kategori_member" name="kategori_member" class="form-control">
										<option value="Kandidat Peserta Individual">Kandidat Peserta Individual</option>
									</select>
								</td>
								<td style="position: sticky; right: -1px;" align="center">
									<button class="btn btn-dark action" onclick="addMember1('<?= $row["candidate_email"]?>', '<?= $candidate_full_name?>', $('#kategori_member').val())"><i class="fas fa-paper-plane"></i></button>
								</td> 
							</tr>
							<?php 
							$i++;
						}
					}
					else
					{
						?>
							<tr>
								<td colspan="5"><h4 class="text-center">No Data</h4></td>
							</tr>
						<?php
					}

					}					
					else{
						echo $data_theory;
					}

				}
				?>
			</tbody>
		</table>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$('#memberTable').DataTable();
	} );
</script>