<?php  
session_start();
require '../dbc.php';
require '../query.php';
require '../../PHPMailer/PHPMailerAutoload.php';

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

$url_button = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/admin/login.php";

if (isset($_POST["id"])) {
  $latest_id = $_POST["id"];
  // $link_get = password_hash($latest_id , PASSWORD_DEFAULT);
}
else
{
  $latest_id = 0;
  // $link_get = 0;
}

$genre_id = $_POST["genre_id"];
$nama = $_POST["nama"];
$alamat = $_POST["alamat"];
$kota = $_POST["kota"];
$region = $_POST["region"];
$kodepos = $_POST["kodepos"];
$negara = $_POST["negara"];
$phone = $_POST["phone"];
$email = $_POST["email"];
$form_type = $_POST["form_type"];


if ($form_type == "Solo Grade Exam") {
    
  // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/SGE?id=" . $link_get;


    $query_data_form_solo = "SELECT * FROM form_solo WHERE form_solo_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);


    $query_data_form_solo_candidate = "SELECT * FROM form_solo_candidate WHERE form_solo_id = ?";

    $params = array("s" , $latest_id);

    $data_form_solo_candidate = queryReadAll($query_data_form_solo_candidate,$params);

    $total = 0;

    if (!empty($data_form_solo_candidate)) 
    {
      foreach ($data_form_solo_candidate as $row) {
        $total += $row['candidate_price'] + $data_form_solo[0]['administration_fee'];
      }
    }

    $title_receipt = "Entry forms for Solo Grades Exams in music";
    $number_receipt = $data_form_solo[0]["form_solo_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_receipt = rupiah($total);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];

    if ( $data_form_solo[0]['uploaded_form'] == "") 
    {
        $file_receipt = "-";
    }
    else
    {
        $file_receipt = $data_form_solo[0]['uploaded_form'];
    }
    
    $candidate_name_receipt = "";
    $candidate_name_value_receipt = "";
    $date_birth_receipt = "";
    $date_birht_value_receipt = "";
    $gender_receipt = "";
    $gender_value_receipt = "";
    $email_receipt = "";
    $email_value_receipt = "";
    $subject_receipt = "";
    $subject_value_receipt = "";
    $diploma_receipt = "";
    $diploma_value_receipt = "";
    $grade_receipt = "";
    $grade_value_receipt = "";
    $fee_receipt = "";
    $fee_value_receipt = "";
    $admin_fee_receipt =  "";
    $admin_fee_value_receipt = "";
    $total_fee_receipt =  "";
    $total_fee_value_receipt = "";

    $group_type = "";
    $group_name = "";
    $group_subject = "";
    $group_grade = "";
    $group_conductor = "";
    $group_accompanist = "";
    $group_level = "";
    $group_price= "";
    
    if (!empty($data_form_solo_candidate)) 
    {
      $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

      $i = 1;
      foreach ($data_form_solo_candidate as $row) {
        ${"i_receipt$i"} = '<tr><th colspan="2" style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align:left;"><h2>Candidate '.$i.'</h2></th></tr>';

        ${"candidate_name_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
        ${"candidate_name_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row["candidate_first_name"])).' '.ucwords(strtolower($row["candidate_middle_name"])).' '.ucwords(strtolower($row["candidate_last_name"])).'</td>';

        ${"date_birth_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
        ${"date_birht_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($row['candidate_birthdate'])).'</td>';

        ${"gender_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
        ${"gender_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_gender'].'</td>';

        ${"email_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
        ${"email_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_email'].'</td>';

        ${"subject_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Subject</th>';
        ${"subject_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row['candidate_subject'])).'</td>';

        ${"grade_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Grade</th>';
        ${"grade_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_grade'].'</td>';

        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";

        ${"fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Fee</th>';
        ${"fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']).'</td>';

        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";

        ${"admin_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
        ${"admin_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

        ${"total_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total</th>';
        ${"total_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']+$data_form_solo[0]['administration_fee']).'</td>';
        $i++;
      }

      for($i = $i; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
      
    }
    else
    {
      $candidates_details = "";
      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
    }
}
else if($form_type == "Theory Grade Exam")
{

  // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/TGE?id=" . $link_get;

    $query_data_form_solo = "SELECT * FROM form_theory WHERE form_theory_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);


    $query_data_form_solo_candidate = "SELECT * FROM form_theory_candidate WHERE form_theory_id = ?";

    $params = array("s" , $latest_id);

    $data_form_solo_candidate = queryReadAll($query_data_form_solo_candidate,$params);


    $total = 0;

    if (!empty($data_form_solo_candidate))
    {
      foreach ($data_form_solo_candidate as $row) 
      {
        $total += $row['candidate_price'] + $data_form_solo[0]['administration_fee'];
      }
    }

    $title_receipt = "Entry forms for Theory/Written Grades Exams in music";
    $number_receipt = $data_form_solo[0]["form_theory_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_receipt = rupiah($total);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];


    if ( $data_form_solo[0]['uploaded_form'] == "") 
    {
        $file_receipt = "-";
    }
    else
    {
        $file_receipt = $data_form_solo[0]['uploaded_form'];
    }

    $candidate_name_receipt = "";
    $candidate_name_value_receipt = "";
    $date_birth_receipt = "";
    $date_birht_value_receipt = "";
    $gender_receipt = "";
    $gender_value_receipt = "";
    $email_receipt = "";
    $email_value_receipt = "";
    $subject_receipt = "";
    $subject_value_receipt = "";
    $diploma_receipt = "";
    $diploma_value_receipt = "";
    $grade_receipt = "";
    $grade_value_receipt = "";
    $fee_receipt = "";
    $fee_value_receipt = "";
    $admin_fee_receipt =  "";
    $admin_fee_value_receipt = "";
    $total_fee_receipt =  "";
    $total_fee_value_receipt = "";

    $group_type = "";
    $group_name = "";
    $group_subject = "";
    $group_grade = "";
    $group_conductor = "";
    $group_accompanist = "";
    $group_level = "";
    $group_price= "";

    if (!empty($data_form_solo_candidate))  
    {
      $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

      $i = 1;
      foreach ($data_form_solo_candidate as $row) {
        ${"i_receipt$i"} = '<tr><th colspan="2" style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align:left;"><h2>Candidate '.$i.'</h2></th></tr>';

        ${"candidate_name_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
        ${"candidate_name_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row["candidate_first_name"])).' '.ucwords(strtolower($row["candidate_middle_name"])).' '.ucwords(strtolower($row["candidate_last_name"])).'</td>';

        ${"date_birth_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
        ${"date_birht_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($row['candidate_birthdate'])).'</td>';

        ${"gender_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
        ${"gender_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_gender'].'</td>';

        ${"email_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
        ${"email_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_email'].'</td>';
        
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";

        ${"grade_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Grade</th>';
        ${"grade_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_grade'].'</td>';

        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";

        ${"fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Fee</th>';
        ${"fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']).'</td>';

        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";

        ${"admin_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
        ${"admin_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

        ${"total_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total</th>';
        ${"total_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']+$data_form_solo[0]['administration_fee']).'</td>';
        $i++;
      }

      for($i = $i; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
      
    }
    else
    {
      $candidates_details = "";
      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
    }

}
else if($form_type == "Music Diploma")
{

  // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/TGE?id=" . $link_get;

    $query_data_form_solo = "SELECT * FROM form_diploma WHERE form_diploma_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);

    $total = 0;

    $title_receipt = "Entry forms for Music Diploma in music";
    $number_receipt = $data_form_solo[0]["form_diploma_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_temp = $data_form_solo[0]['candidate_price']+$data_form_solo[0]['administration_fee'];
    $total_receipt = rupiah($total_temp);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];

    $group_type = "";
    $group_name = "";
    $group_subject = "";
    $group_grade = "";
    $group_conductor = "";
    $group_accompanist = "";
    $group_level = "";
    $group_price= "";

    $file_receipt = "-";

    $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

    $candidate_name_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
    $candidate_name_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($data_form_solo[0]["candidate_first_name"])).' '.ucwords(strtolower($data_form_solo[0]["candidate_middle_name"])).' '.ucwords(strtolower($data_form_solo[0]["candidate_last_name"])).'</td>';

    $date_birth_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
    $date_birht_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($data_form_solo[0]['candidate_birthdate'])).'</td>';

    $gender_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
    $gender_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$data_form_solo[0]['candidate_gender'].'</td>';

    $email_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
    $email_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$data_form_solo[0]['candidate_email'].'</td>';

    $subject_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Subject</th>';
    $subject_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($data_form_solo[0]['candidate_subject'])).'</td>';

    $diploma_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Exam Type</th>';
    $diploma_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$data_form_solo[0]['diploma_exam'].'</td>';

    $grade_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Grade</th>';
    $grade_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$data_form_solo[0]['diploma_exam_choose'].'</td>';

    $fee_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Fee</th>';
    $fee_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['candidate_price']).'</td>';

    $admin_fee_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
    $admin_fee_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

    $total_fee_receipt = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total</th>';
    $total_fee_value_receipt = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['candidate_price']+$data_form_solo[0]['administration_fee']).'</td>';

      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
}
else if($form_type == "Group Certificate")
{
    // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/SGE?id=" . $link_get;

    $query_data_form_solo = "SELECT * FROM form_group WHERE form_group_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);


    $query_data_form_solo_candidate = "SELECT * FROM form_group_candidate WHERE form_group_id = ?";

    $params = array("s" , $latest_id);

    $data_form_solo_candidate = queryReadAll($query_data_form_solo_candidate,$params);


    $total = 0;

    if (!empty($data_form_solo_candidate)) 
    {
      foreach ($data_form_solo_candidate as $row) {
        $total += $data_form_solo[0]['member_fee'] + $data_form_solo[0]['administration_fee'];
      }

      $total += $data_form_solo[0]['group_price'];
    }
    else
    {   
        $total = $data_form_solo[0]['group_price'];
    }

    $title_receipt = "Entry forms for Group Certificate Exams in music";
    $number_receipt = $data_form_solo[0]["form_group_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_receipt = rupiah($total);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];

    
    if ($data_form_solo[0]["group_name"] == "") 
    {
        $group_name = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Group Name</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_name = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Group Name</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_name"])).'</td></tr>';
    }               
 
    if ($data_form_solo[0]["group_subject"] == "") 
    {
        $group_subject = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Subject</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_subject = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Subject</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_subject"])).'</td></tr>';
    }   

    if ($data_form_solo[0]["group_grade"] == "") 
    {
        $group_grade = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Grade</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_grade = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Grade</th><td style="text-align: left; padding: 25px;">'.$data_form_solo[0]["group_grade"].'</td></tr>';
    }   

    if ($data_form_solo[0]["group_conductor"] == "") 
    {
        $group_conductor = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Conductor</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_conductor = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Conductor</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_conductor"])).'</td></tr>';
    }   

    if ($data_form_solo[0]["group_accompanist"] == "") 
    {
        $group_accompanist = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Accompanist</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_accompanist = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Accompanist</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_accompanist"])).'</td></tr>';
    }   
    
    if ($data_form_solo[0]["group_level"] == "") 
    {
        $group_level = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Level</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_level = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Level</th><td style="text-align: left; padding: 25px;">'.$data_form_solo[0]["group_level"].'</td></tr>';
    }  

    if ($data_form_solo[0]["group_price"] == "") 
    {
        $group_price = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Fee</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_price = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Fee</th><td style="text-align: left; padding: 25px;">'.rupiah($data_form_solo[0]["group_price"]).'</td></tr>';
    }   


    if ( $data_form_solo[0]['uploaded_form'] == "") {
        $file_receipt = "-";
    }
    else
    {
        $file_receipt = $data_form_solo[0]['uploaded_form'];
    }
    
    $candidate_name_receipt = "";
    $candidate_name_value_receipt = "";
    $date_birth_receipt = "";
    $date_birht_value_receipt = "";
    $gender_receipt = "";
    $gender_value_receipt = "";
    $email_receipt = "";
    $email_value_receipt = "";
    $subject_receipt = "";
    $subject_value_receipt = "";
    $diploma_receipt = "";
    $diploma_value_receipt = "";
    $grade_receipt = "";
    $grade_value_receipt = "";
    $fee_receipt = "";
    $fee_value_receipt = "";
    $admin_fee_receipt =  "";
    $admin_fee_value_receipt = "";
    $total_fee_receipt =  "";
    $total_fee_value_receipt = "";

    $group_type = "";
    $group_name = "";
    $group_subject = "";
    $group_grade = "";
    $group_conductor = "";
    $group_accompanist = "";
    $group_level = "";
    $group_price= "";

    if (!empty($data_form_solo_candidate))  
    {
      $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

      $i = 1;
      foreach ($data_form_solo_candidate as $row) {
        ${"i_receipt$i"} = '<tr><th colspan="2" style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align:left;"><h2>Candidate '.$i.'</h2></th></tr>';

        ${"candidate_name_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
        ${"candidate_name_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row["candidate_first_name"])).' '.ucwords(strtolower($row["candidate_middle_name"])).' '.ucwords(strtolower($row["candidate_last_name"])).'</td>';

        ${"date_birth_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
        ${"date_birht_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($row['candidate_birthdate'])).'</td>';

        ${"gender_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
        ${"gender_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_gender'].'</td>';

        ${"email_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
        ${"email_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_email'].'</td>';

        ${"subject_receipt$i"} ='';
        ${"subject_value_receipt$i"} = '';

        ${"grade_receipt$i"} ='';
        ${"grade_value_receipt$i"} = '';

        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";

        ${"fee_receipt$i"} ='';
        ${"fee_value_receipt$i"} = '';

        ${"member_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Member Fee</th>';
        ${"member_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['member_fee']).'</td>';

        ${"admin_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
        ${"admin_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

        ${"total_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total per Member</th>';
        ${"total_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['member_fee']+$data_form_solo[0]['administration_fee']).'</td>';
        $i++;
      }

      for($i = $i; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
      
    }
    else
    {
      $candidates_details = "";
      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
    } 
}
else if ($form_type == "Solo Performance Certificate") {
    
  // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/SGE?id=" . $link_get;

    $query_data_form_solo = "SELECT * FROM form_certificate WHERE form_certificate_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);


    $query_data_form_solo_candidate = "SELECT * FROM form_certificate_candidate WHERE form_certificate_id = ?";

    $params = array("s" , $latest_id);

    $data_form_solo_candidate = queryReadAll($query_data_form_solo_candidate,$params);


    $total = 0;

    if (!empty($data_form_solo_candidate))  
    {
      foreach ($data_form_solo_candidate as $row) {
        $total += $row['candidate_price'] + $data_form_solo[0]['administration_fee'];
      }
    }

    $title_receipt = "Entry forms for Solo Performance Certificate in music";
    $number_receipt = $data_form_solo[0]["form_certificate_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_receipt = rupiah($total);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];

    if ( $data_form_solo[0]['uploaded_form'] == "") 
    {
        $file_receipt = "-";
    }
    else
    {
        $file_receipt = $data_form_solo[0]['uploaded_form'];
    }
    
    $candidate_name_receipt = "";
    $candidate_name_value_receipt = "";
    $date_birth_receipt = "";
    $date_birht_value_receipt = "";
    $gender_receipt = "";
    $gender_value_receipt = "";
    $email_receipt = "";
    $email_value_receipt = "";
    $subject_receipt = "";
    $subject_value_receipt = "";
    $diploma_receipt = "";
    $diploma_value_receipt = "";
    $grade_receipt = "";
    $grade_value_receipt = "";
    $fee_receipt = "";
    $fee_value_receipt = "";
    $admin_fee_receipt =  "";
    $admin_fee_value_receipt = "";
    $total_fee_receipt =  "";
    $total_fee_value_receipt = "";

    $group_type = "";
    $group_name = "";
    $group_subject = "";
    $group_grade = "";
    $group_conductor = "";
    $group_accompanist = "";
    $group_level = "";
    $group_price= "";
    
    if (!empty($data_form_solo_candidate))  
    {
      $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

      $i = 1;
      foreach ($data_form_solo_candidate as $row) {
        ${"i_receipt$i"} = '<tr><th colspan="2" style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align:left;"><h2>Candidate '.$i.'</h2></th></tr>';

        ${"candidate_name_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
        ${"candidate_name_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row["candidate_first_name"])).' '.ucwords(strtolower($row["candidate_middle_name"])).' '.ucwords(strtolower($row["candidate_last_name"])).'</td>';

        ${"date_birth_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
        ${"date_birht_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($row['candidate_birthdate'])).'</td>';

        ${"gender_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
        ${"gender_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_gender'].'</td>';

        ${"email_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
        ${"email_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_email'].'</td>';

        ${"subject_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Subject</th>';
        ${"subject_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row['candidate_subject'])).'</td>';

        ${"grade_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Grade</th>';
        ${"grade_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_grade'].'</td>';

        ${"level_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Level</th>';
        ${"level_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_level'].'</td>';

        ${"fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Fee</th>';
        ${"fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']).'</td>';

        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";

        ${"admin_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
        ${"admin_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

        ${"total_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total</th>';
        ${"total_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($row['candidate_price']+$data_form_solo[0]['administration_fee']).'</td>';
        $i++;
      }

      for($i = $i; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
      
    }
    else
    {
      $candidates_details = "";
      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
    }
}

else if($form_type == "Duet and Choral Certificate")
{
    // $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/receipt/SGE?id=" . $link_get;

    $query_data_form_solo = "SELECT * FROM form_duetchoral WHERE form_duetchoral_id = ?;";

    $params = array("s" , $latest_id);

    $data_form_solo = queryReadAll($query_data_form_solo,$params);


    $query_data_form_solo_candidate = "SELECT * FROM form_duetchoral_candidate WHERE form_duetchoral_id = ?";

    $params = array("s" , $latest_id);

    $data_form_solo_candidate = queryReadAll($query_data_form_solo_candidate,$params);

    $total = 0;

    if (!empty($data_form_solo_candidate)) 
    {
      foreach ($data_form_solo_candidate as $row) {
        $total += $data_form_solo[0]['administration_fee'];
      }

      $total += $data_form_solo[0]['group_price'];
    }
    else
    {
        $total = $data_form_solo[0]['group_price'];
    }

    $title_receipt = "Entry forms for Duet & Choral Certificate in music";
    $number_receipt = $data_form_solo[0]["form_duetchoral_id"];
    $date_receipt = date("d/m/Y H:i", strtotime($data_form_solo[0]["form_submitted_time"]));
    $total_receipt = rupiah($total);
    $applicant_name_receipt = ucwords(strtolower($data_form_solo[0]['applicant_name']));
    $applicant_address_receipt = ucwords(strtolower($data_form_solo[0]['applicant_address'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_city'])).", ".ucwords(strtolower($data_form_solo[0]['applicant_region']))." ".$data_form_solo[0]['applicant_postal_code'].", ".$data_form_solo[0]['applicant_country'];
    $applicant_phone_receipt = $data_form_solo[0]['applicant_phone'];
    $applicant_email_receipt = $data_form_solo[0]['applicant_email'];
    $school_name_receipt = ucwords(strtolower($data_form_solo[0]['exam_centre_name']));
    $certificate_receipt = $data_form_solo[0]['show_exam_centre_name_status'];

    if ($data_form_solo[0]["group_type"] == "") 
    {
        $group_type = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Type</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_type = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Type</th><td style="text-align: left; padding: 25px;">'.$data_form_solo[0]["group_type"].'</td></tr>';
    }  

    if ($data_form_solo[0]["group_name"] == "") 
    {
        $group_name = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Group Name</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_name = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Group Name</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_name"])).'</td></tr>';
    }               
 
    if ($data_form_solo[0]["group_subject"] == "") 
    {
        $group_subject = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Subject</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_subject = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Subject</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_subject"])).'</td></tr>';
    }   

    $group_grade = "";

    if ($data_form_solo[0]["group_conductor"] == "") 
    {
        $group_conductor = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Conductor</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_conductor = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Conductor</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_conductor"])).'</td></tr>';
    }   

    if ($data_form_solo[0]["group_accompanist"] == "") 
    {
        $group_accompanist = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Accompanist</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_accompanist = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Accompanist</th><td style="text-align: left; padding: 25px;">'.ucwords(strtolower($data_form_solo[0]["group_accompanist"])).'</td></tr>';
    }   
    
    if ($data_form_solo[0]["group_level"] == "") 
    {
        $group_level = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Level</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_level = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Level</th><td style="text-align: left; padding: 25px;">'.$data_form_solo[0]["group_level"].'</td></tr>';
    }  

    if ($data_form_solo[0]["group_price"] == "") 
    {
        $group_price = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Fee</th><td style="text-align: left; padding: 25px;">-</td></tr>';
    }      
    else
    {
        $group_price = '<tr><th style="padding: 0 15px; text-align: left; text-transform: uppercase; font-weight: bold;">Fee</th><td style="text-align: left; padding: 25px;">'.rupiah($data_form_solo[0]["group_price"]).'</td></tr>';
    }   


    if ( $data_form_solo[0]['uploaded_form'] == "") {
        $file_receipt = "-";
    }
    else
    {
        $file_receipt = $data_form_solo[0]['uploaded_form'];
    }
    
    $candidate_name_receipt = "";
    $candidate_name_value_receipt = "";
    $date_birth_receipt = "";
    $date_birht_value_receipt = "";
    $gender_receipt = "";
    $gender_value_receipt = "";
    $email_receipt = "";
    $email_value_receipt = "";
    $subject_receipt = "";
    $subject_value_receipt = "";
    $diploma_receipt = "";
    $diploma_value_receipt = "";
    $grade_receipt = "";
    $grade_value_receipt = "";
    $fee_receipt = "";
    $fee_value_receipt = "";
    $admin_fee_receipt =  "";
    $admin_fee_value_receipt = "";
    $total_fee_receipt =  "";
    $total_fee_value_receipt = "";

    if (!empty($data_form_solo_candidate)) 
    {
      $candidates_details = '<th style="padding: 25px 15px 10px 15px; text-align: left;"><h2>Candidates Details</h2></th>';

      $i = 1;
      foreach ($data_form_solo_candidate as $row) {
        ${"i_receipt$i"} = '<tr><th colspan="2" style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align:left;"><h2>Candidate '.$i.'</h2></th></tr>';

        ${"candidate_name_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Name</th>';
        ${"candidate_name_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row["candidate_first_name"])).' '.ucwords(strtolower($row["candidate_middle_name"])).' '.ucwords(strtolower($row["candidate_last_name"])).'</td>';

        ${"date_birth_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Date of Birth</th>';
        ${"date_birht_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.date("d-m-Y", strtotime($row['candidate_birthdate'])).'</td>';

        ${"gender_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Gender</th>';
        ${"gender_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_gender'].'</td>';

        ${"email_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Email</th>';
        ${"email_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.$row['candidate_email'].'</td>';

        ${"subject_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Candidate Subject</th>';
        ${"subject_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.ucwords(strtolower($row['candidate_subject'])).'</td>';

        ${"grade_receipt$i"} ='';
        ${"grade_value_receipt$i"} = '';

        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";

        ${"fee_receipt$i"} ='';
        ${"fee_value_receipt$i"} = '';

        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";

        ${"admin_fee_receipt$i"} ='<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Administration Fee</th>';
        ${"admin_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';

        ${"total_fee_receipt$i"} = '<th style="text-transform: uppercase; font-weight: bold; padding: 25px 15px 0 15px; text-align: left;">Total per Member</th>';
        ${"total_fee_value_receipt$i"} = '<td style="text-align: left; padding: 25px 15px 0 15px;">'.rupiah($data_form_solo[0]['administration_fee']).'</td>';
        $i++;
      }

      for($i = $i; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
      
    }
    else
    {
      $candidates_details = "";
      for($i = 1; $i < 6; $i++)
      {
        ${"i_receipt$i"} = "";
        ${"candidate_name_receipt$i"} = "";
        ${"candidate_name_value_receipt$i"} = "";
        ${"date_birth_receipt$i"} = "";
        ${"date_birht_value_receipt$i"} = "";
        ${"gender_receipt$i"} = "";
        ${"gender_value_receipt$i"} = "";
        ${"email_receipt$i"} = "";
        ${"email_value_receipt$i"} = "";
        ${"subject_receipt$i"} = "";
        ${"subject_value_receipt$i"} = "";
        ${"grade_receipt$i"} = "";
        ${"grade_value_receipt$i"} = "";
        ${"level_receipt$i"} = "";
        ${"level_value_receipt$i"} = "";
        ${"fee_receipt$i"} = "";
        ${"fee_value_receipt$i"} = "";
        ${"member_fee_receipt$i"} = "";
        ${"member_fee_value_receipt$i"} = "";
        ${"admin_fee_receipt$i"} = "";
        ${"admin_fee_value_receipt$i"} = "";
        ${"total_fee_receipt$i"} = "";
        ${"total_fee_value_receipt$i"} = "";
      }
    } 
}

if (!empty($data_form_solo)) {


    $from = $data_phpmailer[0]['email'];
    $to = $data_phpmailer[0]['receive_email'];

    $mail = new PHPMailer;
    $mail->isSMTP();

    $message = file_get_contents('format_emailregistrasi.html'); 
    $message = str_replace('%latest_id%', $latest_id, $message); 
    $message = str_replace('%genre_id%', $genre_id, $message); 
    $message = str_replace('%nama%', $nama, $message); 
    $message = str_replace('%alamat%', $alamat, $message); 
    $message = str_replace('%kota%', $kota, $message); 
    $message = str_replace('%region%', $region, $message); 
    $message = str_replace('%kodepos%', $kodepos, $message); 
    $message = str_replace('%negara%', $negara, $message); 
    $message = str_replace('%phone%', $phone, $message); 
    $message = str_replace('%email%', $email, $message); 
    $message = str_replace('%form_type%', $form_type, $message); 
    $message = str_replace('%imec_img%', $imec_img, $message); 
    $message = str_replace('%imec_alt%', $imec_alt, $message); 
    $message = str_replace('%trinity_img%', $trinity_img, $message); 
    $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
    $message = str_replace('%imec_url%', $imec_url, $message); 
    $message = str_replace('%url_button%', $url_button, $message); 

    $mail->Host = 'mail.i-mec.id';
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';
    $mail->SMTPAuth = true;
    $mail->Username = $data_phpmailer[0]['email'];
    $mail->Password = $data_phpmailer[0]['password'];

    // Message Configuration
    $mail->setFrom($from, 'I-MEC');
    $mail->addAddress($to, '');
    $mail->Subject = "Notifikasi Registrasi Form $form_type - $genre_id";

    $mail->MsgHTML($message);
    $mail->IsHTML(true); 
    $mail->CharSet="utf-8";

    if ($mail->send()) {


        // Receipt Email
        $from = $data_phpmailer[0]['email'];
        $to = $email;

        $mail = new PHPMailer;
        $mail->isSMTP();

        $message = file_get_contents('format_receipt.html'); 
        $message = str_replace('%genre_id%', $genre_id, $message); 
        $message = str_replace('%nama%', $nama, $message); 
        $message = str_replace('%email%', $email, $message); 
        $message = str_replace('%form_type%', $form_type, $message); 
        // $message = str_replace('%link_get%', $direct, $message); 
        // $message = str_replace('%imec_img%', $imec_img, $message); 
        // $message = str_replace('%imec_alt%', $imec_alt, $message); 
        // $message = str_replace('%trinity_img%', $trinity_img, $message); 
        // $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
        // $message = str_replace('%imec_url%', $imec_url, $message); 
        // $message = str_replace('%url_button%', $direct, $message); 


        $message = str_replace('%imec_img%', $imec_img, $message); 
        $message = str_replace('%imec_alt%', $imec_alt, $message); 
        $message = str_replace('%trinity_img%', $trinity_img, $message); 
        $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
        $message = str_replace('%imec_url%', $imec_url, $message); 
        $message = str_replace('%title_receipt%', $title_receipt, $message); 
        $message = str_replace('%number_receipt%', $number_receipt, $message); 
        $message = str_replace('%date_receipt%', $date_receipt, $message); 
        $message = str_replace('%total_receipt%', $total_receipt, $message); 
        $message = str_replace('%applicant_name_receipt%', $applicant_name_receipt, $message); 
        $message = str_replace('%applicant_address_receipt%', $applicant_address_receipt, $message); 
        $message = str_replace('%applicant_phone_receipt%', $applicant_phone_receipt, $message); 
        $message = str_replace('%applicant_email_receipt%', $applicant_email_receipt, $message); 
        $message = str_replace('%school_name_receipt%', $school_name_receipt, $message); 
        $message = str_replace('%certificate_receipt%', $certificate_receipt, $message); 
        $message = str_replace('%group_type%', $group_type, $message); 
        $message = str_replace('%group_name%', $group_name, $message); 
        $message = str_replace('%group_subject%', $group_subject, $message); 
        $message = str_replace('%group_grade%', $group_grade, $message); 
        $message = str_replace('%group_conductor%', $group_conductor, $message); 
        $message = str_replace('%group_accompanist%', $group_accompanist, $message); 
        $message = str_replace('%group_level%', $group_level, $message); 
        $message = str_replace('%group_price%', $group_price, $message); 


        $message = str_replace('%file_receipt%', $file_receipt, $message);
        $message = str_replace('%candidates_details%', $candidates_details, $message);

        $message = str_replace('%candidate_name_receipt%', $candidate_name_receipt, $message); 
        $message = str_replace('%candidate_name_value_receipt%', $candidate_name_value_receipt, $message); 
        $message = str_replace('%date_birth_receipt%', $date_birth_receipt, $message); 
        $message = str_replace('%date_birht_value_receipt%', $date_birht_value_receipt, $message); 
        $message = str_replace('%gender_receipt%', $gender_receipt, $message); 
        $message = str_replace('%gender_value_receipt%', $gender_value_receipt, $message); 
        $message = str_replace('%email_receipt%', $email_receipt, $message); 
        $message = str_replace('%email_value_receipt%', $email_value_receipt, $message); 
        $message = str_replace('%subject_receipt%', $subject_receipt, $message); 
        $message = str_replace('%subject_value_receipt%', $subject_value_receipt, $message); 
        $message = str_replace('%diploma_receipt%', $diploma_receipt, $message); 
        $message = str_replace('%diploma_value_receipt%', $diploma_value_receipt, $message); 
        $message = str_replace('%grade_receipt%', $grade_receipt, $message); 
        $message = str_replace('%grade_value_receipt%', $grade_value_receipt, $message); 
        $message = str_replace('%fee_receipt%', $fee_receipt, $message); 
        $message = str_replace('%fee_value_receipt%', $fee_value_receipt, $message); 
        $message = str_replace('%admin_fee_receipt%', $admin_fee_receipt, $message); 
        $message = str_replace('%admin_fee_value_receipt%', $admin_fee_value_receipt, $message); 
        $message = str_replace('%total_fee_receipt%', $total_fee_receipt, $message); 
        $message = str_replace('%total_fee_value_receipt%', $total_fee_value_receipt, $message); 

        for($i = 1; $i < 6; $i++)
        {
            $message = str_replace('%i_receipt'.$i.'%', ${"i_receipt$i"}, $message); 
            $message = str_replace('%candidate_name_receipt'.$i.'%', ${"candidate_name_receipt$i"}, $message); 
            $message = str_replace('%candidate_name_value_receipt'.$i.'%', ${"candidate_name_value_receipt$i"}, $message); 
            $message = str_replace('%date_birth_receipt'.$i.'%', ${"date_birth_receipt$i"}, $message); 
            $message = str_replace('%date_birht_value_receipt'.$i.'%', ${"date_birht_value_receipt$i"}, $message); 
            $message = str_replace('%gender_receipt'.$i.'%', ${"gender_receipt$i"}, $message); 
            $message = str_replace('%gender_value_receipt'.$i.'%', ${"gender_value_receipt$i"}, $message); 
            $message = str_replace('%email_receipt'.$i.'%', ${"email_receipt$i"}, $message); 
            $message = str_replace('%email_value_receipt'.$i.'%', ${"email_value_receipt$i"}, $message); 
            $message = str_replace('%subject_receipt'.$i.'%', ${"subject_receipt$i"}, $message); 
            $message = str_replace('%subject_value_receipt'.$i.'%', ${"subject_value_receipt$i"}, $message); 
            $message = str_replace('%grade_receipt'.$i.'%', ${"grade_receipt$i"}, $message); 
            $message = str_replace('%grade_value_receipt'.$i.'%', ${"grade_value_receipt$i"}, $message); 
            $message = str_replace('%level_receipt'.$i.'%', ${"level_receipt$i"}, $message); 
            $message = str_replace('%level_value_receipt'.$i.'%', ${"level_value_receipt$i"}, $message);
            $message = str_replace('%fee_receipt'.$i.'%', ${"fee_receipt$i"}, $message); 
            $message = str_replace('%fee_value_receipt'.$i.'%', ${"fee_value_receipt$i"}, $message); 
            $message = str_replace('%member_fee_receipt'.$i.'%', ${"member_fee_receipt$i"}, $message); 
            $message = str_replace('%member_fee_value_receipt'.$i.'%', ${"member_fee_value_receipt$i"}, $message); 
            $message = str_replace('%admin_fee_receipt'.$i.'%', ${"admin_fee_receipt$i"}, $message); 
            $message = str_replace('%admin_fee_value_receipt'.$i.'%', ${"admin_fee_value_receipt$i"}, $message); 
            $message = str_replace('%total_fee_receipt'.$i.'%', ${"total_fee_receipt$i"}, $message); 
            $message = str_replace('%total_fee_value_receipt'.$i.'%', ${"total_fee_value_receipt$i"}, $message); 
        }

        $mail->Host = 'mail.i-mec.id';
        $mail->Port = 465;
        $mail->SMTPSecure = 'ssl';
        $mail->SMTPAuth = true;
        $mail->Username = $data_phpmailer[0]['email'];
        $mail->Password = $data_phpmailer[0]['password'];

        // Message Configuration
        $mail->setFrom($from, 'I-MEC');
        $mail->addAddress($to, '');
        $mail->Subject = "Receipt Registrasi Form $form_type - $genre_id";

        $mail->MsgHTML($message);
        $mail->IsHTML(true); 
        $mail->CharSet="utf-8";
        
        if($form_type != "Music Diploma") {
            if (empty($data_form_solo_candidate)) 
            {
                $mail->addAttachment("../../upload_file/registrasi/daftar_kandidat/".$data_form_solo[0]['uploaded_form']);
            }
        } 

        if ($mail->send()) {
            echo "success";
            return false;
        } else {
            echo "failed";
            return false;
        }

    } else {
        // echo 'Mailer Error: ' . $mail->ErrorInfo;
        echo "failed";
        return false;
    }
}
else
{
    echo "failed";
    return false;
}

?>			