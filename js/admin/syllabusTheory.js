var base_url_syllabusTheory = "../function/admin/syllabus-theory/";
var base_url_syllabus_img = "../img/syllabus/";
var base_url_file = "../files/";


$('#update_modal_syllabusTheory').on('hidden.bs.modal', function () {
	clearRecordsSyllabusTheory();
	RemoveClassSyllabusTheory();
})

$('#view_modal_syllabusTheory').on('hidden.bs.modal', function () {
	clearRecordsSyllabusTheory();
	RemoveClassSyllabusTheory();

})


// Read records
function readRecordsSyllabusTheory() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_syllabusTheory + "readSyllabusTheoryRecords.php", {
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

function AddRecordSyllabusTheory(){

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormAddSyllabusTheory')[0]; 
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
		url: base_url_syllabusTheory + "addSyllabusTheoryRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				RemoveClassSyllabusTheory(status_data_value);
				$("#syllabusTheory_level_theory").addClass('errorValidation');
				$("#syllabusTheory_level_theory").focus();
				alert("Silabus sudah ada");
				$body.removeClass("loading");
			}	
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				RemoveClassSyllabusTheory(status_data_value);
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_NULL") 
			{
				RemoveClassSyllabusTheory(status_data_value);
				$("#syllabusTheory_theory_exam_image_box").addClass('errorValidation');
				$("#syllabusTheory_theory_exam_image").focus();
				alert("Harap pilih gambar terlebih dahulu.");
				$body.removeClass("loading");
			}
			else if(response == "ERROR_FIELD_NULL")	
			{
				RemoveClassSyllabusTheory(status_data_value);
				ErrorEmptyFieldSyllabusTheory();
				$body.removeClass("loading");

			}
			else if (response == "success") 
			{	
				alert("Sukses tambah data silabus");
				$('#add_modal_syllabusTheory').modal("hide");

						// Remove CSS Class
						RemoveClassSyllabusTheory(status_data_value);

						// read records again;
						readRecordsSyllabusTheory();

						// clear fields from the popup
						clearRecordsSyllabusTheory();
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


function ErrorEmptyImageSyllabusTheory() 
{
	if (!$('#syllabusTheory_image')[0].files.length)
	{
		$("#syllabusTheory_image_box").addClass('errorValidation');
	}
	if (!$('#syllabusTheory_theory_exam_image')[0].files.length)
	{
		$("#syllabusTheory_theory_exam_image_box").addClass('errorValidation');
	}
	alert("Harap pilih file gambar silabus");
}


function clearRecordsSyllabusTheory()
{
	document.getElementById("modalFormViewSyllabusTheory").reset();
	document.getElementById("modalFormUpdateSyllabusTheory").reset();
	document.getElementById("modalFormAddSyllabusTheory").reset();

	$('#imgSyllabusTheoryView').attr('src', "");
	$('#imgSyllabusTheoryUpdate').attr('src', "");
	$('#imgSyllabusTheory').attr('src', "");

	$('#imgTheoryExamSyllabusTheoryView').attr('src', "");
	$('#imgTheoryExamSyllabusTheoryUpdate').attr('src', "");
	$('#imgTheoryExamSyllabusTheory').attr('src', "");

}

function RemoveClassSyllabusTheory(status_data) {
	

	$("#syllabusTheory_image_box").removeClass('errorValidation');
	$("#syllabusTheory_theory_exam_image_box").removeClass('errorValidation');
	$('#syllabusTheory_file').removeClass('errorValidation');
	$('#syllabusTheory_level_theory').removeClass('errorValidation');


}

function ErrorEmptyFieldSyllabusTheory() 
{
	// if ($("#syllabusTheory_file").val() == "") 
	// {
	// 	$("#syllabusTheory_file").addClass('errorValidation');
	// 	$("#syllabusTheory_file").focus();
	// }
	if ($("#syllabusTheory_level_theory").val() == "") 
	{
		$("#syllabusTheory_level_theory").addClass('errorValidation');
		$("#syllabusTheory_level_theory").focus();
	}



	alert("Harap isi field yang ditandai");
}


// // View data by id
function ViewDataSyllabusTheory(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_syllabusTheory + "readSyllabusTheoryDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var syllabusTheory = JSON.parse(data);

			(syllabusTheory.level_theory) ? $("#view_syllabusTheory_level_theory").text(syllabusTheory.level_theory)  :  $("#view_syllabusTheory_level_theory").text("-");
			(syllabusTheory.syllabus_image) ? $("#view_syllabusTheory_image").text(syllabusTheory.syllabus_image)  :  $("#view_syllabusTheory_image").text("-");
			(syllabusTheory.teori_img) ? $("#view_syllabusTheory_theory_exam_image").text(syllabusTheory.teori_img)  :  $("#view_syllabusTheory_theory_exam_image").text("-");
			(syllabusTheory.file_id) ? $("#view_syllabusTheory_file").text(syllabusTheory.file_name)  :  $("#view_syllabusTheory_file").text("-");
			(syllabusTheory.user_create) ? $("#view_syllabusTheory_user_create").text(syllabusTheory.user_create)  :  $("#view_syllabusTheory_user_create").text("-");
			(syllabusTheory.user_create_date) ? $("#view_syllabusTheory_user_create_date").text(syllabusTheory.user_create_date)  :  $("#view_syllabusTheory_user_create_date").text("-");
			(syllabusTheory.user_update) ? $("#view_syllabusTheory_user_update").text(syllabusTheory.user_update)  :  $("#view_syllabusTheory_user_update").text("-");
			(syllabusTheory.user_update_date) ? $("#view_syllabusTheory_user_update_date").text(syllabusTheory.user_update_date)  :  $("#view_syllabusTheory_user_update_date").text("-");


			if(syllabusTheory.syllabus_image)
				$('#imgSyllabusTheoryView').attr('src', base_url_syllabus_img+syllabusTheory.syllabus_image);
			if(syllabusTheory.teori_img)
				$('#imgTheoryExamSyllabusTheoryView').attr('src', base_url_syllabus_img+syllabusTheory.teori_img);
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
	//  Open modal popup
	$("#view_modal_syllabusTheory").modal("show");
}


function DeleteSyllabusTheory(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus silabus ini?");
	if (conf == true) {

		DeleteImage(id, base_url_syllabus_img, "syllabus_image", "teori_musik", "id");
		DeleteImage(id, base_url_syllabus_img, "teori_img", "teori_musik", "id");

		$.post(base_url_syllabusTheory + "deleteSyllabusTheory.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus Silabus!");
                  // reload syllabusTheory by using readRecords();
                  readRecordsSyllabusTheory();
			  // }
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
function GetSyllabusTheoryDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_syllabusTheory_id").val(id);

	$.post(base_url_syllabusTheory + "readSyllabusTheoryDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var syllabusTheory = JSON.parse(data);
			// Adding existing values to the modal popup fields
			$("#update_syllabusTheory_level_theory").val(syllabusTheory.id_level);
			$("#update_syllabusTheory_instrument_name").val(syllabusTheory.instrument_id);
			$("#current_syllabusTheory_image").text(syllabusTheory.syllabus_image);
			$("#current_syllabusTheory_theory_exam_image").text(syllabusTheory.teori_img);
			$("#current_syllabusTheory_image2").text(syllabusTheory.syllabus_image);
			if(syllabusTheory.file_id)
			{
				$("#update_syllabusTheory_file").val(syllabusTheory.file_id);
			}

			if(syllabusTheory.syllabus_image)
				$('#imgSyllabusTheoryUpdate').attr('src', base_url_syllabus_img+syllabusTheory.syllabus_image);
			if(syllabusTheory.teori_img)
				$('#imgTheoryExamSyllabusTheoryUpdate').attr('src', base_url_syllabus_img+syllabusTheory.teori_img);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});   

	//  Open modal popup
	$("#update_modal_syllabusTheory").modal("show");
}

function UpdateSyllabusTheoryDetails() {
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateSyllabusTheory')[0]; 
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
		url: base_url_syllabusTheory + "updateSyllabusTheoryDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if (response == "ERROR_SYLLABUS_EXIST") 
			{
				// Remove CSS Class
				RemoveClassSyllabusTheory('');
				$("#update_syllabusTheory_level_theory").addClass('errorValidation');
				$("#update_syllabusTheory_level_theory").focus();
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

				alert("Sukses ubah data silabus" );
				// Validation Success
				// close the pop up
				$("#update_modal_syllabusTheory").modal("hide");
				
				// Remove CSS Class
				RemoveClassSyllabusTheory('');

				// read records again;
				readRecordsSyllabusTheory();



				// clear fields from the popup
				clearRecordsSyllabusTheory();
				$body.removeClass("loading");
				
			}
			else
			{
				alert("Gagal ubah data silabus" ); 
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}