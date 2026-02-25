<?php
	session_start();
	require 'function/dbc.php';
	require 'function/query.php';


    $query_data_form_solo = "SELECT * FROM FORM_SOLO WHERE form_solo_id = 'CLSGE2019000002';";
    $data_form_solo = query($query_data_form_solo);

    $query_data_form_solo_candidate = "SELECT * FROM form_solo_candidate f JOIN grade_and_price p on f.candidate_grade_and_price = p.grade_and_price_id WHERE form_solo_id = 'CLSGE2019000002';";
    $total = 0;

    if (check_rows($query_data_form_solo_candidate) > 0) 
    {
    	$data_form_solo_candidate = query($query_data_form_solo_candidate);

    	foreach ($data_form_solo_candidate as $row) {
    		$total += $row['price'] + $data_form_solo[0]['administration_fee'];
    	}
    }

	$query_navigasi_logo = "SELECT navigasi_logo_title, navigasi_logo_image FROM navigasi_logo WHERE status = '1' ORDER BY position";
	$data_navigasi_logo = query($query_navigasi_logo);

    $navigasi_logo = "img/";
?>

<!DOCTYPE html>
<html>
<head>
	<title><?= $data_form_solo[0]['form_solo_id'] ?></title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/bootstrap/bootstrap.min.css" media="print, screen">
    <link rel="stylesheet" href="css/web/index.css">
</head>
<style>
	body {
		margin: 0px;
		page-break-after: always;
		background-color: #e5e5e5;
	}

	@media print {
		body {
			margin: 0px;
			background-color: white;
		}
		  .print_button {
		    display: none;
		  }

		  #footer {
		    display: block; 
		    position: fixed; 
		    bottom: 0;
		  } 

/*		table,
		table tr td,
		table tr th {
			page-break-inside: avoid;
		}*/
		
		.row 
		{
			display: block !important;
		}

        * {margin:0;padding:0}
        @page {size: A4 portrait; margin:0mm;}
        html, body {height: 100%;}
        html {background-color:red}
        body {background-color:green}
	}
</style>
<body class="m-0">
	<table>
		<thead>
			<tr>
				<td>
					<div class="container-fluid m-0 p-0">
						<div class="row mx-0 px-0" style="background-color: white; width: 100%;">
							<div class="my-3 col-12 text-center">
							<?php foreach ($data_navigasi_logo as $row): ?>
									<img class="w-25" title="<?= $row['navigasi_logo_title'] ?>" src="<?= $navigasi_logo.$row['navigasi_logo_image'] ?>">
							<?php endforeach ?>
							</div>
							<div class="col-12">
								<h1 class="text-center" style="font-weight: bold;">I-MEC</h1>
								<h3 class="text-center mb-5">Entry forms for solo grades exams in music</h3>
								<h3 class="text-center mb-5" style="font-weight: bold; text-transform: uppercase;">Thank You For your registration</h3>
							</div>		
						</div>
					</div>
				</td>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>
					<div class="print_button clearfix">
						<button type="button" class="btn btn-primary px-5 m-5 float-right" onClick="window.print()"><i class="fa fa-print mr-3"></i> Print</button>
					</div>
					<div class="container-fluid m-0 p-0">
						<div class="row mt-5 mx-0">
							<div class="container">
								<div class="row mx-5">
									<div class="col-12">
										<h3 style="font-weight: bold;">Receipt</h3>
										<h4 class="mt-4" style="font-weight: bold;">Transaction Details</h4>
										<label class="d-block">Number: <?= $data_form_solo[0]["form_solo_id"] ?></label>	
										<label class="d-block">Date: <?= date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]))  ?></label>
									</div>
								</div>
								<div class="row mx-5 mb-5 mt-3">
									<table class="table table-borderless table-dark" style="border: 10px solid white;">
									  <thead>
									    <tr>
									      <th scope="col" class="text-left" style="font-weight: bold; text-transform: uppercase;"><h2>Description</h2></th>
									      <th scope="col"  style="font-weight: bold; text-transform: uppercase;"><h2 class="text-right">Price</h2></th>
									    </tr>
									  </thead>
									  <tbody>
									    <tr style="background-color: #e5e5e5; color: black;">
									      <th scope="row"><h2>Total</h2></th>
									      <td style="font-weight: bold;"><h2 class="text-right"><?= rupiah($total) ?></h2></td>
									    </tr>
									  </tbody>
									</table>
								</div>
								<div class="row mx-5">
									<div class="col-12 mb-4">
										<h3 style="font-weight: bold;">Entry Details</h3>
									</div>
									<table class="table table-borderless table-dark" style="border: 10px solid white; background-color: white; color: black;">
										<thead>
											<tr>
												<td>
													
												</td>
											</tr>
										</thead>
									  <tbody>
										   	<tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Name Of Applicant</th>
										      <td class="text-left" ><?= $data_form_solo[0]['applicant_name'] ?></td>
										    </tr>
										    <tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Address</th>
										      <td class="text-left"><?= $data_form_solo[0]['applicant_address'].", ".$data_form_solo[0]['applicant_city'].", ".$data_form_solo[0]['applicant_region']." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'] ?></td>
										    </tr>
										    <tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Mobile phonne / whatsapp</th>
										      <td class="text-left"><?= $data_form_solo[0]['applicant_phone'] ?></td>
										    </tr>
										    <tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Email</th>
										      <td class="text-left"><?= $data_form_solo[0]['applicant_email'] ?></td>
										    </tr>
										    <tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">School Name</th>
										      <td class="text-left"><?= $data_form_solo[0]['exam_centre_name'] ?></td>
										    </tr>
										    <tr>
										      <th scope="row" style="text-transform: uppercase; font-weight: normal;">School On Certificate</th>
										      <td class="text-left"><?= $data_form_solo[0]['show_exam_centre_name_status'] ?></td>
										    </tr>

										    <?php if (check_rows($query_data_form_solo_candidate) > 0): ?>
										     <tr>
										      <th class="pt-5 pb-4" scope="row"><h2>Candidates Details</h2></th>
										    </tr>
										    	<?php $i = 1; ?>
											    <?php foreach ($data_form_solo_candidate as $row): ?>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;"><h2>Candidate <?= $i ?></h2></th>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Candidate Name</th>
											      <td class="text-left"><?= $row['candidate_first_name']." ".$row['candidate_middle_name']." ".$row['candidate_last_name']?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Date of Birth</th>
											      <td class="text-left"><?= $row['candidate_birthdate'] ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Gender</th>
											      <td class="text-left"><?= $row['candidate_gender'] ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Candidate Email</th>
											      <td class="text-left"><?= $row['candidate_email'] ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Candidate Subject</th>
											      <td class="text-left"><?= $row['candidate_subject'] ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Grade</th>
											      <td class="text-left"><?= $row['grade'] ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Fee</th>
											      <td class="text-left"><?= rupiah($row['price']) ?></td>
											    </tr>
											    <tr>
											      <th scope="row" style="text-transform: uppercase; font-weight: normal;">Administration Fee</th>
											      <td class="text-left"><?= rupiah($data_form_solo[0]['administration_fee']) ?></td>
											    </tr>
											    <tr>
											      <th class="pb-5" scope="row" style="text-transform: uppercase; font-weight: normal;">Fee + Administration Fee</th>
											      <td class="text-left"><?= rupiah($row['price']+$data_form_solo[0]['administration_fee']) ?></td>
											    </tr>
											    <?php $i++; ?>
											    <?php endforeach ?>
										    <?php endif ?>
									  </tbody>
									  <tfoot>
									  	<tr>
									  		<td>
									  		</td>
									  	</tr>
									  </tfoot>
									</table>
								</div>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
</body>
</html>