var base_url_registrasi_member = "../function/membership/CMS/";

 function isNumberKey(evt){
	var charCode = (evt.which) ? evt.which : event.keyCode
	if (charCode > 31 && (charCode < 48 || charCode > 57))
		return false;
	return true;
 }

function showMember() 
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "readRecordRegistrasiMember.php", {

		}, function(data, status){
			
			$(".records_content").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function showMember1() 
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "readRecordRegistrasiMember1.php", {

		}, function(data, status){
			
			$(".records_content").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

// Form
function ShowData() 
{
	$body = $("body");
	$body.addClass("loading"); 

	var id = $('#formulir_form').val();

	$.post(base_url_registrasi_member + "readRecordRegistrasiMemberTable.php", {
			id: id
		}, function(data, status){
			$(".form_pendaftaran").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function ShowData1() 
{
	$body = $("body");
	$body.addClass("loading"); 

	var id = $('#formulir_form').val();

	$.post(base_url_registrasi_member + "readRecordRegistrasiMemberTable1.php", {
			id: id
		}, function(data, status){
			$(".form_pendaftaran").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Pemohon
function ShowData2() 
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "viewFormInput.php", {

		}, function(data, status){
			$(".records_content").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Kandidat
function ShowData3() 
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "viewFormInput1.php", {

		}, function(data, status){
			$(".records_content").html(data);
			$body.removeClass("loading"); 
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function addMember(email, nama, kategori)
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "addMemberAdmin.php", {
			email: email,
			nama: nama,
			kategori: kategori
		}, function(data, status){
			
			if (data == "success") 
			{
				alert("Success melakukan registrasi, email telah terkirim");
				ShowData();
				$body.removeClass("loading"); 
			}
			else if(data =="ERROR_EMAIL_EXIST")
			{
				alert("Gagal melakukan registrasi, Email sudah terdaftar");
				$body.removeClass("loading"); 				
			}
			else
			{
				alert("Gagal melakukan registrasi");
				$body.removeClass("loading"); 
			}
			
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function addMember1(email, nama, kategori)
{
	$body = $("body");
	$body.addClass("loading"); 

	$.post(base_url_registrasi_member + "addMemberAdmin1.php", {
			email: email,
			nama: nama,
			kategori: kategori
		}, function(data, status){
			
			if (data == "success") 
			{
				alert("Success melakukan registrasi, email telah terkirim");
				ShowData1();
				$body.removeClass("loading"); 
			}
			else if(data =="ERROR_EMAIL_EXIST")
			{
				alert("Gagal melakukan registrasi, Email sudah terdaftar");
				$body.removeClass("loading"); 				
			}
			else
			{
				alert("Gagal melakukan registrasi");
				$body.removeClass("loading"); 
			}
			
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}


function addMemberInput1()
{
	$body = $("body");
	$body.addClass("loading"); 

	var nama = $('#nama').val();
	var email = $('#email').val();
	var telp = $('#telp').val();
	var kategori = $('input[name=kategori_member]:checked').val();

	$.post(base_url_registrasi_member + "addMemberInput1.php", {
			email: email,
			nama: nama,
			phone: telp,
			kategori: kategori
		}, function(data, status){
			if (data == "success") 
			{
				alert("Success melakukan registrasi, email telah terkirim");
				document.getElementById('pendaftaran_form').reset();
				$body.removeClass("loading"); 
			}
			else if(data == "ERROR_FIELD_NULL")
			{
				alert("Gagal melakukan registrasi, Harap isi field yang kosong");
				$body.removeClass("loading"); 
			}
			else if(data == "ERROR_EMAIL_EXIST") 
			{
				alert("Gagal melakukan registrasi, Email sudah terdaftar");
				$body.removeClass("loading"); 
			}
			else
			{
				alert("Gagal melakukan registrasi");
				$body.removeClass("loading"); 
			}
			
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function addMemberInput2()
{
	$body = $("body");
	$body.addClass("loading"); 

	var nama1 = $('#nama1').val();
	var email1 = $('#email1').val();
	var telp1 = $('#telp1').val();

	$.post(base_url_registrasi_member + "addMemberInput2.php", {
			email: email1,
			nama: nama1,
			phone: telp1
		}, function(data, status){

			if (data == "success") 
			{
				alert("Success melakukan registrasi, email telah terkirim");
				document.getElementById('pendaftaran_form').reset();
				$body.removeClass("loading"); 
			}
			else if(data == "ERROR_FIELD_NULL")
			{
				alert("Gagal melakukan registrasi, Harap isi field yang kosong");
				$body.removeClass("loading"); 
			}
			else if(data == "ERROR_EMAIL_EXIST") 
			{
				alert("Gagal melakukan registrasi, Email sudah terdaftar");
				$body.removeClass("loading"); 
			}
			else
			{
				alert("Gagal melakukan registrasi");
				$body.removeClass("loading"); 
			}
			
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}