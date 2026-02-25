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
		<h1 for="category" class="col">Registrasi Member Penanggung Jawab</h1>
	</div>
	<div class="row">
		<div class="col-12">
			<form id="pendaftaran_form" class="py-4" action="" method="POST">
				 <!-- Nama -->
				  <div class="form-group">
				    <label for="nama" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Nama</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="nama" maxlength="150" placeholder="Masukkan nama" required>
				    </div>
				  </div>	

				  <!-- Email -->
				  <div class="form-group">
				    <label for="email" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Email</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="email" placeholder="Masukkan email" maxlength="150" required>
				    </div>
				  </div>

				  <div class="form-group row ml-3">
				  	<label for="kategori_member" class="col-sm-12 col-md-12 col-lg-4 col-form-label ml-0" style="color: <?= $title_color ?>;">Kategori Member</label>
				  	<div class="form-check form-check-inline">
					  <input class="form-check-input" type="radio" name="kategori_member" id="kategori_member1" value="centre" checked>
					  <label style="color: <?= $title_color ?>;" class="col-form-label" for="kategori_member1">
					    Exam Centre/Sekolah Musik
					  </label>
					</div>
				  </div>
				  <div class="form-group row ml-3">
				  	<label for="kategori_member" class="d-sm-none d-md-block d-lg-block d-xl-block col-sm-2 col-md-12 col-lg-4 col-form-label mr-3" style="color: <?= $title_color ?>; font-weight: bold;"></label>
				  	<div class="form-check form-check-inline">
					  <input class="form-check-input" type="radio" name="kategori_member" id="kategori_member2" value="studio">
					  <label style="color: <?= $title_color ?>;" class="col-form-label" for="kategori_member2">
					    Private Studio/Guru Musik
					  </label>
					</div>
				  </div>

				  <!-- Telepon -->
				  <div class="form-group">
				    <label for="telp" class="col-12 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Telepon</label>
				    <div class="col-12">
				      <input type="text" class="form-control" id="telp" placeholder="Masukkan nomor telepon" maxlength="20" required onkeypress="return isNumberKey(event)">
				    </div>
				  </div>

				  <!-- Button -->
				  <div class="container">
				  		<div class="row justify-content-left">
			  				<div class="col-sm-12 col-md-12 col-lg-4 mt-3 btn-block ">
			  					<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: <?= $font_button ?>;" type="button" class="btn btn-primary btn-block" onclick="addMemberInput1()">Daftar</button>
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