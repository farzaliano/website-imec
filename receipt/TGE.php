<?php
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	$encrypt_id = 0;

	if (isset($_GET['id'])) {
		if ($_GET['id'] == '0') 
		{
			echo "<script>alert('Terjadi kesalahan dalam pengambilan data, silahkan hubungi admin untuk proses lebih lanjut.')</script>";
			return false;
		}
		else
		{
			$id = $_GET['id'];

			$query_data_id = "SELECT form_theory_id FROM form_theory;";
			$data_id = query($query_data_id);

			foreach ($data_id as $row) {
				if (password_verify($row['form_theory_id'], $id)) {
					$encrypt_id = $row["form_theory_id"];
					break;
				}
			}
		}
	}

    $query_data_form_solo = "SELECT * FROM form_theory WHERE form_theory_id = '$encrypt_id';";
    $data_form_solo = query($query_data_form_solo);

    $query_data_form_solo_candidate = "SELECT * FROM form_theory_candidate WHERE form_theory_id = '$encrypt_id';";

    if (check_rows($query_data_form_solo) < 1) 
    {
		echo "<script>alert('Terjadi kesalahan dalam pengambilan data, silahkan hubungi admin untuk proses lebih lanjut.')</script>";
		return false;
    }

    $total = 0;

    if (check_rows($query_data_form_solo_candidate) > 0) 
    {
    	$data_form_solo_candidate = query($query_data_form_solo_candidate);

    	foreach ($data_form_solo_candidate as $row) {
    		$total += $row['candidate_price'] + $data_form_solo[0]['administration_fee'];
    	}
    }

	$query_navigasi_logo = "SELECT navigasi_logo_title, navigasi_logo_image FROM navigasi_logo WHERE status = '1' ORDER BY position";
	$data_navigasi_logo = query($query_navigasi_logo);

    $navigasi_logo = "../img/";
?>

<!DOCTYPE html>
<html>
<head>
	<title><?= $data_form_solo[0]['form_theory_id'] ?></title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css" media="print, screen">
    <link rel="stylesheet" href="../css/web/index.css">
</head>
<style>

    * 
    {
    	margin:0;
    	padding:0
    }

	body 
	{

		margin: 0px;
		page-break-after: always;
		background-color: #e5e5e5;
	}

	@media print {

		table.unite,
		table.unite tr,
		table.unite tr {
			page-break-inside: avoid;
		}

		.print_button {
		   display: none;
		}

		#footer {
		   display: block; 
		   position: fixed; 
		   bottom: 0;
		} 

        @page 
        {
        	size: A4 portrait;
        	margin:0mm;
        }

        html, body 
        {
        	height: 100%;
        }

		  #spacer {height: 2em;} /* height of footer + a little extra */
		  #footer {
		    position: fixed;
		    bottom: 0;
		  }
	}
</style>
<body>
	<table>
		<thead style="background-color: white;">
			<tr align="center">
				<td class="pt-3 pb-5"> 
				<?php foreach ($data_navigasi_logo as $row): ?>
					<img class="w-25" title="<?= $row['navigasi_logo_title'] ?>" src="<?= $navigasi_logo.$row['navigasi_logo_image'] ?>">
				<?php endforeach ?>
				</td>
			</tr>
			<tr align="center">
				<td>
					<h1 class="text-center" style="font-weight: bold;">I-MEC</h1>
					<h3 class="text-center mb-5">Entry forms for theory grades exams in music</h3>
					<h3 class="text-center mb-5" style="font-weight: bold; text-transform: uppercase;">Thank You For your registration</h3>
				</td>
			</tr>
		</thead>
		<tbody class="mt-5" >
			<tr>
				<td>
					<div class="print_button clearfix">
						<button type="button" class="btn btn-primary px-5 m-5 float-right" onClick="window.print()"><i class="fa fa-print mr-3"></i> Print</button>
					</div>
				</td>
			</tr>
			<tr>
				<td class="pt-3" style="padding: 0 15%">
					<h3 style="font-weight: bold;">Receipt</h3>
					<h4 class="mt-4" style="font-weight: bold;">Transaction Details</h4>
					<label class="d-block">Number: <?= $data_form_solo[0]["form_theory_id"] ?></label>	
					<label class="d-block">Date: <?= date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]))  ?></label>
				</td>
			</tr>
			<tr>
				<td class="py-5" style="padding: 0 15%">
					<table class="unite table table-borderless table-dark" style="border: 5px solid white;">
						<thead>
						    <tr>
						      <th scope="col" class="text-left" style="font-weight: bold; text-transform: uppercase;"><h3>Description</h3></th>
						      <th scope="col"  style="font-weight: bold; text-transform: uppercase;"><h3 class="text-right">Price</h3></th>
						    </tr>
						  </thead>
						  <tbody>
						    <tr style="background-color: #e5e5e5; color: black;">
						      <th scope="row"><h3>Total</h3></th>
						      <td style="font-weight: bold;"><h3 class="text-right"><?= rupiah($total) ?></h3></td>
						    </tr>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td class="pb-5" style="padding: 0 15%">
					<h3 style="font-weight: bold;">Entry Details</h3>
				</td>
			</tr>
			<tr>
				<td style="padding: 0 15%">
					<table class="unite" style="background-color: white;  width: 100%;">
					   	<tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">Name Of Applicant</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['applicant_name'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">Address</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['applicant_address'].", ".$data_form_solo[0]['applicant_city'].", ".$data_form_solo[0]['applicant_region']." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">Mobile phonne / whatsapp</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['applicant_phone'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">Email</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['applicant_email'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">School Name</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['exam_centre_name'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">School On Certificate</th>
					      <td class="p-3 text-left"><?= $data_form_solo[0]['show_exam_centre_name_status'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-3" scope="row" style="text-transform: uppercase; font-weight: bold;">File Candidate (more than 5 person)</th>
					      <td class="p-3 text-left"><?php if ($data_form_solo[0]['uploaded_form'] == ""): ?>
					      	-
					      <?php else: ?>
					      	<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/daftar_kandidat/".$data_form_solo[0]['uploaded_form'] ?>"><?= $data_form_solo[0]['uploaded_form'] ?></a>
					      <?php endif ?>
					      </td>	
					    </tr>
					    <?php if (check_rows($query_data_form_solo_candidate) > 0): ?>
					     <tr>
					      <th class="px-3 pt-5 pb-2" scope="row"><h2>Candidates Details</h2></th>
					    </tr>
				    	<?php $i = 1; ?>
					    <?php foreach ($data_form_solo_candidate as $row): ?>
					    <tr>
					      <th class="px-3 pt-5" scope="row" style="text-transform: uppercase; font-weight: bold;"><h2>Candidate <?= $i ?></h2></th>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Candidate Name</th>
					      <td class="p-3 text-left"><?= $row['candidate_first_name']." ".$row['candidate_middle_name']." ".$row['candidate_last_name']?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Date of Birth</th>
					      <td class="p-3 text-left"><?= $row['candidate_birthdate'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Gender</th>
					      <td class="p-3 text-left"><?= $row['candidate_gender'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Candidate Email</th>
					      <td class="p-3 text-left"><?= $row['candidate_email'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Candidate Subject</th>
					      <td class="p-3 text-left"><?= $row['candidate_subject'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Grade</th>
					      <td class="p-3 text-left"><?= $row['candidate_grade'] ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Fee</th>
					      <td class="p-3 text-left"><?= rupiah($row['candidate_price']) ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" scope="row" style="text-transform: uppercase; font-weight: bold;">Administration Fee</th>
					      <td class="p-3 text-left"><?= rupiah($data_form_solo[0]['administration_fee']) ?></td>
					    </tr>
					    <tr>
					      <th class="px-5 text-right" class="pb-5" scope="row" style="text-transform: uppercase; font-weight: bold;">Fee + Administration Fee</th>
					      <td class="p-3 text-left"><?= rupiah($row['candidate_price']+$data_form_solo[0]['administration_fee']) ?></td>
					    </tr>
					    <?php $i++; ?>
					    <?php endforeach ?>
				    <?php endif ?>
					</table>
				</td>
			</tr>
		</tbody>
		<tfoot>
			<tr>
				<td id="spacer" class="p-3 pt-5"> 

				</td>
			</tr>
		</tfoot>
	</table>

	<div id="footer" class="p-3">
		<?php foreach ($data_navigasi_logo as $row): ?>
			<img width=150 title="<?= $row['navigasi_logo_title'] ?>" src="<?= $navigasi_logo.$row['navigasi_logo_image'] ?>">
		<?php endforeach ?>
	</div>
</body>
</html>