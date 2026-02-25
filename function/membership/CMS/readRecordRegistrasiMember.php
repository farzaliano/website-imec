<?php 

session_start();
include '../../query.php';
include '../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}
?>

<div class="container">
	<div class="row mb-5">
		<h1 for="category" class="col">Registrasi Member</h1>
	</div>
	<div class="row">
			<div class="col-sm-12 col-md-3 col-lg-3 my-3">
				<h2 for="category" class="col">Kategori</h2>
		    </div> 
		    <div class="col-sm-12 col-md-6 col-lg-6 my-3">
				<select class="form-control" name="formulir_form" id="formulir_form">
					<option value = "">Pilih Form</option>
					<option value = "0">Solo Grade Exams</option>
					<option value = "1">Solo Performance Certificate</option>
					<option value = "2">Duet & Choral Certificate</option>
					<option value = "3">Band Exam/Group Certificate</option>
					<option value = "4">Music Diploma</option>
					<option value = "5">Theory/Written Grade Exam</option>
				</select>
		    </div> 
			<div class="col-sm-12 col-md-3 col-lg-3 btn-block my-3">
				<button style="text-transform: uppercase; font-weight:bold;" type="button" class="btn btn-primary btn-block" onclick="ShowData();">Pilih Email</button>
			</div>
	</div>
	<div class="row form_pendaftaran my-4">
	</div>
</div>

<script>$.getScript("../js/admin/registrasiMember.js")</script>

<script type="text/javascript">
	/*RESET TIMER*/
	clearInterval(checkChangesTimer);
	var checkChangesTimer = setInterval(ReloadRecordsChange,10000);

	function ReloadRecordsChange()
	{
		/*STATIC DATA, NO CHANGE CHECKS*/
		return false;
	}
</script>

