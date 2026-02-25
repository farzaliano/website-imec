var base_url_syllabusCertificate = "../function/admin/syllabus-certificate/";
var base_url_syllabus_img = "../img/syllabus/";
var base_url_file = "../files/";

$('#syllabusCertificate_genre_name').change(function()
{
	$body = $("body");
	$body.addClass("loading");

	var id = $('#syllabusCertificate_genre_name').val();
	var column_id = "instrument_id";
	var column_name = "instrument_name";
	var table_name = "instrument";

	$.post(base_url_instrument + "readInstrumentSelect.php", 
	{
		id: id,
		column_id: column_id,
		column_name: column_name,
		table_name: table_name
	},
	function (data, status) {   
		$("#syllabusCertificate_instrument_name").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
});

$('#update_modal_syllabusCertificate').on('hidden.bs.modal', function () {
	clearRecordsSyllabusCertificate();
	RemoveClassSyllabusCertificate();
})

$('#view_modal_syllabusCertificate').on('hidden.bs.modal', function () {
	clearRecordsSyllabusCertificate();
	RemoveClassSyllabusCertificate();
})

$('#sort_modal_syllabusCertificate').on('hidden.bs.modal', function () {
	readRecordsSyllabusCertificate();
	RemoveClassSyllabusCertificate();
})

function readRecordsSyllabusCertificate() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_syllabusCertificate + "readSyllabusCertificateRecords.php", {
		revenueId: revenueId,
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function readRecordsSyllabusCertificate2() {
	$body = $("body");
	$body.addClass("loading");

	$.get("../modal/admin/modalSyllabusCertificate.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		
	$.get(base_url_syllabusCertificate + "readSyllabusCertificateRecords.php", {
		revenueId: revenueId,
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function AddRecordSyllabusCertificate(){

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormAddSyllabusCertificate')[0]; 
	var formData = new FormData(form);

	var exam_id = $("#syllabusCertificate_level_certificate").val();
	var syllabus_genre_id = $("#syllabusCertificate_genre_name").val();
	var syllabus_instrument_id = $("#syllabusCertificate_instrument_name").val();
	var syllabus_file = $("#syllabusCertificate_file").val();

	$('#progressBar').text('0%');
	$.ajax({
		xhr: function() {
			var xhr = new window.XMLHttpRequest();

			xhr.upload.addEventListener('progress', function(e){
				if(e.lengthComputable) {
					var percent = Math.round((e.loaded / e.total)*100);     
					$('#progressBar').text(percent + '%');
				}
			});
			return xhr;
		},
		url: base_url_syllabusCertificate + "addSyllabusCertificateRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');

			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				RemoveClassSyllabusCertificate(status_data_value);
				$("#syllabusCertificate_level_certificate").addClass('errorValidation');
				$("#syllabusCertificate_genre_name").addClass('errorValidation');
				$("#syllabusCertificate_syllabusCertificate_name").addClass('errorValidation');
				$("#syllabusCertificate_genre_name").focus();
				alert("Silabus sudah ada");
				$body.removeClass("loading");
			}	
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				RemoveClassSyllabusCertificate(status_data_value);
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_NULL") 
			{
				RemoveClassSyllabusCertificate(status_data_value);
				ErrorEmptyImageSyllabusCertificate();
				$body.removeClass("loading");
			}

			else if(response == "ERROR_FIELD_NULL")	
			{
				RemoveClassSyllabusCertificate(status_data_value);
				ErrorEmptyFieldSyllabusCertificate(status_data_value, exam_id, syllabus_genre_id, syllabus_instrument_id, syllabus_file);
				$body.removeClass("loading");

			}
			else if (response == "success") 
			{	
				alert("Sukses tambah data silabus");
				$('#add_modal_syllabusCertificate').modal("hide");

        // Remove CSS Class
        RemoveClassSyllabusCertificate(status_data_value);

        // read records again;
        readRecordsSyllabusCertificate();

        // clear fields from the popup
        clearRecordsSyllabusCertificate();

        $body.removeClass("loading");
        
    }
    else
    {
    	alert("Gagal tambah data silabus");
    	$body.removeClass("loading");
    }

},fail: function(xhr, status, error){
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}

});
}

function ErrorEmptyImageSyllabusCertificate() 
{
	if (!$('#syllabusCertificate_grade_exam_image')[0].files.length)
	{
		$("#syllabusCertificate_grade_exam_image_box").addClass('errorValidation');
	}
	alert("Harap pilih file gambar silabus");
}

function ErrorEmptyFieldSyllabusCertificate(status_data, exam_id, syllabus_genre_id, syllabus_instrument_id, file_id) {
	// if (file_id == "") 
	// {
	// 	if(status_data == "add")
	// 	{
	// 		$("#syllabusCertificate_file").addClass('errorValidation');
	// 		$("#syllabusCertificate_file").focus();
	// 	}
	// 	else
	// 	{
	// 		$("#update_syllabusCertificate_file").addClass('errorValidation');
	// 		$("#update_syllabusCertificate_file").focus();
	// 	}  
	// }
	if (syllabus_instrument_id == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusCertificate_instrument_name").addClass('errorValidation');
			$("#syllabusCertificate_instrument_name").focus();
		}
		else
		{
			$("#update_syllabusCertificate_instrument_name").addClass('errorValidation');
			$("#update_syllabusCertificate_instrument_name").focus();
		}  
	}
	if (syllabus_genre_id == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusCertificate_genre_name").addClass('errorValidation');
			$("#syllabusCertificate_genre_name").focus();
		}
		else
		{
			$("#update_syllabusCertificate_genre_name").addClass('errorValidation');
			$("#update_syllabusCertificate_genre_name").focus();
		}  
	}
	if (exam_id == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusCertificate_level_certificate").addClass('errorValidation');
			$("#syllabusCertificate_level_certificate").focus();
		}
		else
		{
			$("#update_syllabusCertificate_level_certificate").addClass('errorValidation');
			$("#update_syllabusCertificate_level_certificate").focus();
		}  
	}

	
	alert("Harap isi field yang ditandai!")
}

// !!
function clearRecordsSyllabusCertificate()
{
	document.getElementById("modalFormViewSyllabusCertificate").reset();
	document.getElementById("modalFormUpdateSyllabusCertificate").reset();
	document.getElementById("modalFormAddSyllabusCertificate").reset();

	$('#imgSyllabusCertificate').attr('src', "");
	$('#imgSyllabusCertificateUpdate').attr('src', "");
	$('#imgSyllabusCertificateView').attr('src', "");

	$('#imgCertificateExamSyllabusCertificate').attr('src', "");
	$('#imgCertificateExamSyllabusCertificateUpdate').attr('src', "");
	$('#imgCertificateExamSyllabusCertificateView').attr('src', "");

}

function RemoveClassSyllabusCertificate(status_data) {
	
	$('#syllabusCertificate_image_box').removeClass('errorValidation');
	$('#syllabusCertificate_grade_exam_image_box').removeClass('errorValidation');
	$("#syllabusCertificate_level_certificate").removeClass('errorValidation');
	$("#syllabusCertificate_genre_name").removeClass('errorValidation');
	$("#syllabusCertificate_instrument_name").removeClass('errorValidation');
	$("#syllabusCertificate_file").removeClass('errorValidation');
	$("#syllabusCertificate_syllabusCertificate_name").removeClass('errorValidation');

	$("#update_syllabusCertificate_level_certificate").removeClass('errorValidation');
	$("#update_syllabusCertificate_genre_name").removeClass('errorValidation');
	$("#update_syllabusCertificate_syllabusCertificate_name").removeClass('errorValidation');

	
}

function ExpireDateNotValid(status_data, data) {

	if (data == "ERROR_EXPIRE_DATE") 
	{
		if (status_data == "add") 
		{
			$("#syllabusCertificate_expire_date").addClass('errorValidation');
			$("#syllabusCertificate_expire_date").focus();
		}
		else
		{
			$("#update_syllabusCertificate_expire_date").addClass('errorValidation');
			$("#update_syllabusCertificate_expire_date").focus();
		}
		alert("Harap masukkan tanggal yang valid !!");
	}
}

// View data by id
function ViewDataSyllabusCertificate(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_syllabusCertificate + "readSyllabusCertificateDetails.php",
	{
		id:id
	},
	function (data, status) {
			var syllabusCertificate = JSON.parse(data);

			(syllabusCertificate.exam_name) ? $("#view_syllabusCertificate_level_certificate").text(syllabusCertificate.exam_name)  :  $("#view_syllabusCertificate_level_certificate").text("-");
			(syllabusCertificate.genre_name) ? $("#view_syllabusCertificate_genre_name").text(syllabusCertificate.genre_name)  :  $("#view_syllabusCertificate_genre_name").text("-");
			(syllabusCertificate.instrument_name) ? $("#view_syllabusCertificate_instrument_name").text(syllabusCertificate.instrument_name)  :  $("#view_syllabusCertificate_instrument_name").text("-");
			(syllabusCertificate.syllabusCertificate_name) ? $("#view_syllabusCertificate_syllabusCertificate_name").text(syllabusCertificate.syllabusCertificate_name)  :  $("#view_syllabusCertificate_syllabusCertificate_name").text("-");

			(syllabusCertificate.syllabus_image) ? $("#view_syllabusCertificate_image").text(syllabusCertificate.syllabus_image)  :  $("#view_syllabusCertificate_image").text("-");
			(syllabusCertificate.grade_exam_image) ? $("#view_syllabusCertificate_grade_exam_image").text(syllabusCertificate.grade_exam_image)  :  $("#view_syllabusCertificate_grade_exam_image").text("-");
			(syllabusCertificate.file_id) ? $("#view_syllabusCertificate_file").text(syllabusCertificate.file_name)  :  $("#view_syllabusCertificate_file").text("-");
			(syllabusCertificate.user_create) ? $("#view_syllabusCertificate_user_create").text(syllabusCertificate.user_create)  :  $("#view_syllabusCertificate_user_create").text("-");
			(syllabusCertificate.user_create_date) ? $("#view_syllabusCertificate_user_create_date").text(syllabusCertificate.user_create_date)  :  $("#view_syllabusCertificate_user_create_date").text("-");
			(syllabusCertificate.user_update) ? $("#view_syllabusCertificate_user_update").text(syllabusCertificate.user_update)  :  $("#view_syllabusCertificate_user_update").text("-");
			(syllabusCertificate.user_update_date) ? $("#view_syllabusCertificate_user_update_date").text(syllabusCertificate.user_update_date)  : $("#view_syllabusCertificate_user_update_date").text("-");

			if(syllabusCertificate.syllabus_image)
				$('#imgSyllabusCertificateView').attr('src', base_url_syllabus_img+syllabusCertificate.syllabus_image);
			if(syllabusCertificate.grade_exam_image)
				$('#imgCertificateExamSyllabusCertificateView').attr('src', base_url_syllabus_img+syllabusCertificate.grade_exam_image);
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
	//  Open modal popup
	$("#view_modal_syllabusCertificate").modal("show");
}

function DeleteSyllabusCertificate(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus silabus ini?");
	if (conf == true) {

		DeleteImage(id, base_url_syllabus_img, "syllabus_image", "syllabus", "syllabus_id");
		DeleteImage(id, base_url_syllabus_img, "grade_exam_image", "syllabus", "syllabus_id");

		$.post(base_url_syllabusCertificate + "deleteSyllabusCertificate.php", {
			id: id
		},
		function (data, status) {
				alert("Sukses menghapus silabus!");
                  readRecordsSyllabusCertificate();
			  $body.removeClass("loading");
			})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	}
	else
	{
		$body.removeClass("loading");
	}
}

// Read record by id
function GetSyllabusCertificateDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_syllabusCertificate_id").val(id);

	$.post(base_url_syllabusCertificate + "readSyllabusCertificateDetails.php",
	{
		id:id
	},
	function (data, status) {
			var syllabusCertificate = JSON.parse(data);
			$("#update_syllabusCertificate_level_certificate").val(syllabusCertificate.exam_id);
			$("#update_syllabusCertificate_genre_name").val(syllabusCertificate.genre_id);
			$("#update_syllabusCertificate_instrument_name").val(syllabusCertificate.instrument_id);
			$("#update_syllabusCertificate_syllabusCertificate_name").val(syllabusCertificate.syllabusCertificate_id);
			$("#current_syllabusCertificate_image").text(syllabusCertificate.syllabus_image);
			$("#current_syllabusCertificate_grade_exam_image").val(syllabusCertificate.grade_exam_image);
			$("#current_syllabusCertificate_image2").text(syllabusCertificate.syllabus_image);
			$("#current_syllabusCertificate_grade_exam_image2").val(syllabusCertificate.grade_exam_image);
			$("#update_syllabusCertificate_file").val(syllabusCertificate.file_id);
			if(syllabusCertificate.syllabus_image)
				$('#imgSyllabusCertificateUpdate').attr('src', base_url_syllabus_img+syllabusCertificate.syllabus_image);
			if(syllabusCertificate.grade_exam_image)
				$('#imgCertificateExamSyllabusCertificateUpdate').attr('src', base_url_syllabus_img+syllabusCertificate.grade_exam_image);
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});   

	//  Open modal popup
	$("#update_modal_syllabusCertificate").modal("show");
}

function UpdateSyllabusCertificateDetails() {
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateSyllabusCertificate')[0]; 
	var formData = new FormData(form);

	var syllabus_id = $("#update_syllabusCertificate_id").val();
	var exam_id = $("#update_syllabusCertificate_level_certificate").val();
	var genre_id = $("#update_syllabusCertificate_genre_name").val();
	var syllabusCertificate_id = $("#update_syllabusCertificate_syllabusCertificate_name").val();

	var syllabus_image = $("#current_syllabusCertificate_image").text();
	var grade_exam_image = $("#current_syllabusCertificate_grade_exam_image").text();
	var	syllabus_file = $("#update_syllabusCertificate_file").val();

	$('#progressBar').text('0%');
	$.ajax({
		xhr: function() {
			var xhr = new window.XMLHttpRequest();

			xhr.upload.addEventListener('progress', function(e){
				if(e.lengthComputable) {
					var percent = Math.round((e.loaded / e.total)*100);     
					$('#progressBar').text(percent + '%');
				}
			});
			return xhr;
		},
		url: base_url_syllabusCertificate + "updateSyllabusCertificateDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');	

			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				// Remove CSS Class
				RemoveClassSyllabusCertificate('');
				$("#update_syllabusCertificate_genre_name").addClass('errorValidation');
				$("#update_syllabusCertificate_syllabusCertificate_name").addClass('errorValidation');
				$("#update_syllabusCertificate_genre_name").focus();
				alert("Silabus sudah ada");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "success")
			{	

				alert("Sukses ubah data silabus " );
				// Validation Success
				// close the pop up
				$("#update_modal_syllabusCertificate").modal("hide");
				
				// Remove CSS Class
				RemoveClassSyllabusCertificate('');

				// read records again;
				readRecordsSyllabusCertificate();

				// clear fields from the popup
				clearRecordsSyllabusCertificate();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data silabus " );
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}
