var base_url_syllabusGrade = "../function/admin/syllabus-grade/";
var base_url_syllabus_img = "../img/syllabus/";
var base_url_file = "../files/";

$('#syllabusGrade_genre_name').change(function()
{
	$body = $("body");
	$body.addClass("loading");

	var id = $('#syllabusGrade_genre_name').val();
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
		$("#syllabusGrade_instrument_name").html(data);
		$body.removeClass("loading");
	}
	)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

});

// Read records
function readRecordsSyllabusGrade() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	$.get(base_url_syllabusGrade + "readSyllabusGradeRecords.php", {
		revenueId: revenueId,
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	}
	)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function readRecordsSyllabusGrade2() {
	revenueId = revenue_id_global;
	$body = $("body");
	$.get("../modal/admin/modalSyllabusGrade.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		$body.addClass("loading");

		$.get(base_url_syllabusGrade + "readSyllabusGradeRecords.php", {
			revenueId: revenueId,
		},
		function (data, status) {
			$(".records_content").html(data);
			$body.removeClass("loading");
		}
		)
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	}
	)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function AddRecordSyllabusGrade(){

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormAddSyllabusGrade')[0]; 
	var formData = new FormData(form);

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
		url: base_url_syllabusGrade + "addSyllabusGradeRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');

			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				RemoveClassSyllabusGrade(status_data_value);
				$("#syllabusGrade_genre_name").addClass('errorValidation');
				$("#syllabusGrade_instrument_name").addClass('errorValidation');
				$("#syllabusGrade_genre_name").focus();
				alert("Silabus sudah ada");
				$body.removeClass("loading");
			}	
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_NULL") 
			{
				RemoveClassSyllabusGrade(status_data_value);
				ErrorEmptyImageSyllabusGrade();
				$body.removeClass("loading");
			}
			else if(response == "ERROR_FIELD_NULL")	
			{
				RemoveClassSyllabusGrade(status_data_value);
				if($("#syllabusGrade_instrument_name").val() == "")
				{
					$("#syllabusGrade_instrument_name").addClass('errorValidation');
					$("#syllabusGrade_instrument_name").focus();
				}
				if($("#syllabusGrade_genre_name").val() == "")
				{
					$("#syllabusGrade_genre_name").addClass('errorValidation');
					$("#syllabusGrade_genre_name").focus();
				}
				
				alert("Harap isi yang ditandai");
				$body.removeClass("loading");
			}
			else if (response == "success") 
			{	
				alert("Sukses tambah data silabus");
				$('#add_modal_syllabusGrade').modal("hide");

						// Remove CSS Class
						RemoveClassSyllabusGrade(status_data_value);

						// read records again;
						readRecordsSyllabusGrade();

						// clear fields from the popup
						clearRecordsSyllabusGrade();

						$body.removeClass("loading");
					}
					else
					{
						$body.removeClass("loading");
					}

				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}

			});
}

function clearRecordsSyllabusGrade()
{
	document.getElementById("modalFormViewSyllabusGrade").reset();
	document.getElementById("modalFormUpdateSyllabusGrade").reset();
	document.getElementById("modalFormAddSyllabusGrade").reset();

	$('#imgSyllabusGrade').attr('src', "");
	$('#imgSyllabusGradeUpdate').attr('src', "");
	$('#imgSyllabusGradeView').attr('src', "");

	$('#imgGradeExamSyllabusGrade').attr('src', "");
	$('#imgGradeExamSyllabusGradeUpdate').attr('src', "");
	$('#imgGradeExamSyllabusGradeView').attr('src', "");

}

function RemoveClassSyllabusGrade(status_data) {
	$('#syllabusGrade_grade_exam_image_box').removeClass('errorValidation');
	$("#syllabusGrade_genre_name").removeClass('errorValidation');
	$("#syllabusGrade_instrument_name").removeClass('errorValidation');
	$("#syllabusGrade_file").removeClass('errorValidation');
	$("#syllabusGradeDigital_file").removeClass('errorValidation');
	$("#update_syllabusGrade_genre_name").removeClass('errorValidation');
	$("#update_syllabusGrade_instrument_name").removeClass('errorValidation');
}

function ErrorEmptyImageSyllabusGrade() 
{
	if (!$('#syllabusGrade_grade_exam_image')[0].files.length)
	{
		$("#syllabusGrade_grade_exam_image_box").addClass('errorValidation');
	}
	alert("Harap pilih file gambar silabus");
}

// View data by id
function ViewDataSyllabusGrade(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_syllabusGrade + "readSyllabusGradeDetails.php",
	{
		id:id
	},
	function (data, status) {
		var syllabusGrade = JSON.parse(data);
		(syllabusGrade.genre_name) ? $("#view_syllabusGrade_genre_name").text(syllabusGrade.genre_name)  :  $("#view_syllabusGrade_genre_name").text("-");
		(syllabusGrade.instrument_name) ? $("#view_syllabusGrade_instrument_name").text(syllabusGrade.instrument_name)  :  $("#view_syllabusGrade_instrument_name").text("-");
		(syllabusGrade.syllabus_image) ? $("#view_syllabusGrade_image").text(syllabusGrade.syllabus_image)  :  $("#view_syllabusGrade_image").text("-");
		(syllabusGrade.grade_exam_image) ? $("#view_syllabusGrade_grade_exam_image").text(syllabusGrade.grade_exam_image)  :  $("#view_syllabusGrade_grade_exam_image").text("-");
		(syllabusGrade.file_id) ? $("#view_syllabusGrade_file").text(syllabusGrade.file_name)  :  $("#view_syllabusGrade_file").text("-");
		(syllabusGrade.file_id) ? $("#view_syllabusGradeDigital_file").text(syllabusGrade.file_name_digital)  :  $("#view_syllabusGradeDigital_file").text("-");
		(syllabusGrade.user_create) ? $("#view_syllabusGrade_user_create").text(syllabusGrade.user_create)  :  $("#view_syllabusGrade_user_create").text("-");
		(syllabusGrade.user_create_date) ? $("#view_syllabusGrade_user_create_date").text(syllabusGrade.user_create_date)  :  $("#view_syllabusGrade_user_create_date").text("-");
		(syllabusGrade.user_update) ? $("#view_syllabusGrade_user_update").text(syllabusGrade.user_update)  :  $("#view_syllabusGrade_user_update").text("-");
		(syllabusGrade.user_update_date) ? $("#view_syllabusGrade_user_update_date").text(syllabusGrade.user_update_date)  :  $("#view_syllabusGrade_user_update_date").text("-");
		if(syllabusGrade.syllabus_image)
			$('#imgSyllabusGradeView').attr('src', base_url_syllabus_img+syllabusGrade.syllabus_image);
		if(syllabusGrade.grade_exam_image)
			$('#imgGradeExamSyllabusGradeView').attr('src', base_url_syllabus_img+syllabusGrade.grade_exam_image);
		
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});   
	//  Open modal popup
	$("#view_modal_syllabusGrade").modal("show");
}

function DeleteSyllabusGrade(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus silabus ini?");
	if (conf == true) {

		DeleteImage(id, base_url_syllabus_img, "syllabus_image", "syllabus", "syllabus_id");
		DeleteImage(id, base_url_syllabus_img, "grade_exam_image", "syllabus", "syllabus_id");

		$.post(base_url_syllabusGrade + "deleteSyllabusGrade.php", {
			id: id
		},
		function (data, status) {
			$body.removeClass("loading");
			alert("Sukses menghapus Silabus!");
			readRecordsSyllabusGrade();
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
function GetSyllabusGradeDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_syllabusGrade_id").val(id);

	$.post(base_url_syllabusGrade + "readSyllabusGradeDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var syllabusGrade = JSON.parse(data);

			$("#update_syllabusGrade_genre_name").val(syllabusGrade.genre_id);
			$("#update_syllabusGrade_instrument_name").val(syllabusGrade.instrument_id);
			$("#current_syllabusGrade_image").val(syllabusGrade.syllabus_image);
			$("#current_syllabusGrade_grade_exam_image").val(syllabusGrade.grade_exam_image);
			$("#current_syllabusGrade_image2").val(syllabusGrade.syllabus_image);
			$("#current_syllabusGrade_grade_exam_image2").val(syllabusGrade.grade_exam_image);
			$("#update_syllabusGrade_file").val(syllabusGrade.file_id);
			$("#update_syllabusGradeDigital_file").val(syllabusGrade.file_id_digital);
			if(syllabusGrade.syllabus_image)
				$('#imgSyllabusGradeUpdate').attr('src', base_url_syllabus_img+syllabusGrade.syllabus_image);
			if(syllabusGrade.grade_exam_image)
				$('#imgGradeExamSyllabusGradeUpdate').attr('src', base_url_syllabus_img+syllabusGrade.grade_exam_image);
			
			$body.removeClass("loading");
		}
		)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 

	//  Open modal popup
	$("#update_modal_syllabusGrade").modal("show");
}

function UpdateSyllabusGradeDetails() {
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateSyllabusGrade')[0]; 
	var formData = new FormData(form);

	var syllabus_id = $("#update_syllabusGrade_id").val();
	var exam_id = $("#update_syllabusGrade_level_grade").val();
	var genre_id = $("#update_syllabusGrade_genre_name").val();
	var syllabusGrade_id = $("#update_syllabusGrade_syllabusGrade_name").val();

	var syllabus_image = $("#current_syllabusGrade_image").val();
	var grade_exam_image = $("#current_syllabusGrade_grade_exam_image").val();
	var	syllabus_file = $("#update_syllabusGrade_file").val();
	var	digital_syllabus_file = $("#update_syllabusGradeDigital_file").val();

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
		url: base_url_syllabusGrade + "updateSyllabusGradeDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');

			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				// Remove CSS Class
				RemoveClassSyllabusGrade('');
				$("#update_syllabusGrade_genre_name").addClass('errorValidation');
				$("#update_syllabusGrade_instrument_name").addClass('errorValidation');
				$("#update_syllabusGrade_genre_name").focus();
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
				// Validation Sukses
				// close the pop up
				$("#update_modal_syllabusGrade").modal("hide");
				
				// Remove CSS Class
				RemoveClassSyllabusGrade('');

				// read records again;
				readRecordsSyllabusGrade();

				// clear fields from the popup
				clearRecordsSyllabusGrade();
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
