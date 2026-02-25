<?php 

require 'dbc.php';

function queryReadRecords($query)
{
	global $dbconn;
	$result = mysqli_query($dbconn, $query);
	$rows = [];

	while($row = mysqli_fetch_assoc($result))
	{
		$rows[] = $row;
	}
	
	return $rows;
	mysqli_close($dbconn);
}

function queryReadRecord($query)
{
	global $dbconn;
	$result = mysqli_query($dbconn, $query);
	$row = mysqli_fetch_assoc($result);
	return $row;
	mysqli_close($dbconn);
}


// execute query
function queryExecute($query, $params)
{
	global $dbconn;
	$stmt = mysqli_stmt_init($dbconn);
	if(!mysqli_stmt_prepare($stmt,$query)){
		echo "prepare error";
		return false;
	}
	else{
		array_unshift($params, $stmt);
		// echo $params[4];
		// $func = 'mysqli_stmt_bind_param';
		// call_user_func_array($func,$params);
		mysqli_stmt_bind_param(...$params);
		if(!mysqli_stmt_execute($stmt)){
			echo mysqli_error($dbconn);
			return false; 
		}
		else{
			// echo "success";
			return true;
		}
	}
	mysqli_close($dbconn);
}

// return array of record
function queryReadAll($query, $params)
{
	global $dbconn;

	$stmt = mysqli_stmt_init($dbconn);
	if(!mysqli_stmt_prepare($stmt,$query)){
		echo "prepare error";
		return false;
	}
	else{
		array_unshift($params, $stmt);
		mysqli_stmt_bind_param(...$params);
		if(!mysqli_stmt_execute($stmt)){
			echo "failed";
			return false; 
			
		}
		else{
			$rows = [];
			$result = mysqli_stmt_get_result($stmt);

			while($row = mysqli_fetch_assoc($result))
			{
				$rows[] = $row;
				
			}
			
			return $rows;
			
		}
	}
	mysqli_close($dbconn);
}

// return 1 record
function queryRead($query, $params)
{
	global $dbconn;

	$stmt = mysqli_stmt_init($dbconn);
	if(!mysqli_stmt_prepare($stmt,$query)){
		echo "prepare error";
		return false;
	}
	else{
		array_unshift($params, $stmt);
		mysqli_stmt_bind_param(...$params);
		if(!mysqli_stmt_execute($stmt)){
			echo "failed";
			return false; 
			
		}
		else{
			$rows = [];
			$result = mysqli_stmt_get_result($stmt);

			$row = mysqli_fetch_assoc($result);
			return $row;
			
		}
	}
	mysqli_close($dbconn);
}



// web's
function query($query)
{
	global $dbconn;

	$result = mysqli_query($dbconn, $query);
	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		while($row = mysqli_fetch_assoc($result))
		{
			$rows[] = $row;
		}

		return $rows;	
	}
}


function check_rows($query)
{
	global $dbconn;

	$result = mysqli_query($dbconn, $query);

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
	  return  mysqli_num_rows($result);
	}
	
}

function rupiah($angka){
	
	$hasil_rupiah = "IDR " . number_format($angka,2,',','.');
	return $hasil_rupiah;
 
}

function noapplicantbaru()
{
	global $dbconn;

	// Random unique code
	$str = "";
	$characters = array_merge(range('0','9'));
	$max = count($characters) - 1;
	for ($i = 0; $i < 2; $i++) {
		$rand = mt_rand(0, $max);
		$str .= $characters[$rand];
	}
	$new_code = $str;

	$result = mysqli_query($dbconn, "SELECT max(concat(substr(applicant_id,1,6),substr(applicant_id,9,13))) as last_applicant_id FROM applicant WHERE substr(applicant_id,1,6) = concat(year(curdate()),'01')");
	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		while($row = mysqli_fetch_assoc($result))
		{
			$rows[] = $row;
		}
		
		if ($rows[0]['last_applicant_id'] == "") {
			$new_member_id = date("Y").'01'.$new_code.'00001';
		}
		else
		{
			$first_code = substr($rows[0]['last_applicant_id'], 0, 6);
			$last_code = substr($rows[0]['last_applicant_id'], 6, 11);
			$new_member_id = (($first_code.$new_code.$last_code)+1);	
		}
		
		return $new_member_id;
		
	}
}

function nomemberbaru()
{
	global $dbconn;

	// Random unique code
	$str = "";
	$characters = array_merge(range('0','9'));
	$max = count($characters) - 1;
	for ($i = 0; $i < 2; $i++) {
		$rand = mt_rand(0, $max);
		$str .= $characters[$rand];
	}
	$new_code = $str;

	$result = mysqli_query($dbconn, "SELECT max(concat(substr(member_id,1,6),substr(member_id,9,13))) as last_member_id FROM member WHERE substr(member_id,1,6) = concat(year(curdate()),'02')");
	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		while($row = mysqli_fetch_assoc($result))
		{
			$rows[] = $row;
		}
		
		if ($rows[0]['last_member_id'] == "") {
			$new_member_id = date("Y").'02'.$new_code.'00001';
		}
		else
		{
			$first_code = substr($rows[0]['last_member_id'], 0, 6);
			$last_code = substr($rows[0]['last_member_id'], 6, 11);
			$new_member_id = ($first_code.$new_code.$last_code)+1;	
		}

		return $new_member_id;
		
	}
}

function noPendaftaranForm($genre, $formulir)
{
	global $dbconn;

	$kode = $genre.$formulir;

	if ($formulir == "SGE") 
	{
		if ($genre == 'CL') {
			$result = mysqli_query($dbconn, "SELECT max(form_solo_id) as last_id FROM form_solo WHERE substr(form_solo_id,1,9) = concat('$kode',year(curdate()))");
		}
		else if($genre == 'RP') {
			$result = mysqli_query($dbconn, "SELECT max(form_solo_id) as last_id FROM form_solo WHERE substr(form_solo_id,1,9) = concat('$kode',year(curdate()))");
		}
	}
	else if($formulir == 'TGE')
	{
		if($genre == 'TH') {
			$result = mysqli_query($dbconn, "SELECT max(form_theory_id) as last_id FROM form_theory WHERE substr(form_theory_id,1,9) = concat('$kode',year(curdate()))");
		}	
	}
	else if($formulir == 'MDP')
	{
		if($genre == 'DP') {
			$result = mysqli_query($dbconn, "SELECT max(form_diploma_id) as last_id FROM form_diploma WHERE substr(form_diploma_id,1,9) = concat('$kode',year(curdate()))");
		}	
	}
	else if($formulir == 'GRC')
	{
		if($genre == 'CL') {
			$result = mysqli_query($dbconn, "SELECT max(form_group_id) as last_id FROM form_group WHERE substr(form_group_id,1,9) = concat('$kode',year(curdate()))");
		}	
		else if($genre == 'RP') {
			$result = mysqli_query($dbconn, "SELECT max(form_group_id) as last_id FROM form_group WHERE substr(form_group_id,1,9) = concat('$kode',year(curdate()))");
		}
	}
	else if($formulir == 'SPC')
	{
		if($genre == 'CL') {
			$result = mysqli_query($dbconn, "SELECT max(form_certificate_id) as last_id FROM form_certificate WHERE substr(form_certificate_id,1,9) = concat('$kode',year(curdate()))");
		}	
		else if($genre == 'RP') {
			$result = mysqli_query($dbconn, "SELECT max(form_certificate_id) as last_id FROM form_certificate WHERE substr(form_certificate_id,1,9) = concat('$kode',year(curdate()))");
		}
	}
	else if($formulir == 'DCC')
	{
		$result = mysqli_query($dbconn, "SELECT max(form_duetchoral_id) as last_id FROM form_duetchoral WHERE substr(form_duetchoral_id,1,9) = concat('$kode',year(curdate()))");
	}

	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		while($row = mysqli_fetch_assoc($result))
		{
			$rows[] = $row;
		}
		
		if ($rows[0]['last_id'] == "") {
			$new_id = $kode.date("Y").'000001';
		}
		else
		{
			$first_code = substr($rows[0]['last_id'], 0, 5);
			$last_code = substr($rows[0]['last_id'], 5, 15)+1;
			$new_id = $first_code.$last_code;	
		}

		return $new_id;
		
	}
}

// Load Event Calendar
function queryReadAll_load_event($query, $params)
{
	global $dbconn;

	$stmt = mysqli_stmt_init($dbconn);
	if(!mysqli_stmt_prepare($stmt,$query)){
		echo "prepare error";
		return false;
	}
	else{
		array_unshift($params, $stmt);
		mysqli_stmt_bind_param(...$params);
		if(!mysqli_stmt_execute($stmt)){
			echo "failed";
			return false; 
			
		}
		else{
			$result = mysqli_stmt_get_result($stmt);

			return $result;
			
		}
	}
	mysqli_close($dbconn);
}

function query_load_event($query)
{
	global $dbconn;

	$result = mysqli_query($dbconn, $query);
	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		return $result;	
	}
}


?>