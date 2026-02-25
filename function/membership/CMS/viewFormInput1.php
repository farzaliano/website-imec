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


	$revenue = 5;
    $query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";
    $params = array("i", $revenue);

    $data_homepage = null; 
    
    $data_homepage = queryReadAll($query_data_homepage, $params);

    if (is_array($data_homepage) && !empty($data_homepage)) {
        $title_color = $data_homepage[0]["revenue_title_color"];
        $paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
        $main_button = $data_homepage[0]["revenue_button_background_color"];
        $font_button = $data_homepage[0]["revenue_button_font_color"];
    } else {
        $title_color = "#000000";
        $paragraph_color = "#000000";
        $main_button = "#007bff";
        $font_button = "#ffffff";
    }

?>


<div class="container">
	<div class="row mb-5">
		<h1 for="category" class="col">Registrasi Member Kandidat</h1>
	</div>
	<div class="row">
		<div class="col-12">
			<form id="pendaftaran_form" class="py-4" action="" method="POST">
				 <!-- Nama -->
				  <div class="form-group">
				    <label for="nama1" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Nama</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="nama1" maxlength="150" placeholder="Masukkan nama" required>
				    </div>
				  </div>	

				  <!-- Email -->
				  <div class="form-group">
				    <label for="email1" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Email</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="email1" placeholder="Masukkan email" maxlength="150" required>
				    </div>
				  </div>

				  <!-- Telepon -->
				  <div class="form-group">
				    <label for="telp1" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Telepon</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="telp1" placeholder="Masukkan nomor telepon" maxlength="20" required onkeypress="return isNumberKey(event)">
				    </div>
				  </div>

				  <!-- Button -->
				  <div class="container">
				  		<div class="row justify-content-left">
			  				<div class="col-sm-12 col-md-12 col-lg-4 mt-3 btn-block ">
			  					<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: <?= $font_button ?>;" type="button" class="btn btn-primary btn-block" onclick="addMemberInput2()">Daftar</button>
			  				</div>
						</div>
				   </div>
				</div>
			</form>
		</div>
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
