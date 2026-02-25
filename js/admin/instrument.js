var base_url_instrument = "../function/admin/instrument/";
var base_url_instrument_img = "../img/instrument/";

// Read records
function readRecordsInstrument() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_instrument + "readInstrumentRecords.php", {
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

function readRecordsInstrument2() {
	$.get("../modal/admin/modalInstrument.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
	
		$.get(base_url_instrument + "readInstrumentRecords.php", {
			revenueId: revenueId,
		},
		function (data, status) {
			$(".records_content").html(data);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}

function AddRecordInstrument(){

	$body = $("body");
	$body.addClass("loading");

	var instrument_name = $("#instrument_name").val();
	var form = $('#modalFormAddInstrument')[0]; 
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
		url: base_url_instrument + "addInstrumentRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{

						// Remove CSS Class
						RemoveClassInstrument(status_data_value);

						ErrorEmptyFieldInstrument(status_data_value, instrument_name, instrument_info, response);
						$body.removeClass("loading");
					}
					else if (response == "ERROR_IMAGE_SIZE") 
					{
						alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
						$body.removeClass("loading");
					}



					
					else if (response == "success") 
					{	
						alert("Sukses tambah data " + instrument_name);
						$('#add_modal_instrument').modal("hide");
						
						// Remove CSS Class
						RemoveClassInstrument(status_data_value);

						// read records again;
						readRecordsInstrument();

						// clear fields from the popup
						clearRecordsInstrument();
						$body.removeClass("loading");
					}
					else
					{
						alert("Gagal tambah data " + instrument_name);
						$body.removeClass("loading");
					}
				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}

			});
}

function clearRecordsInstrument()
{
	document.getElementById("modalFormViewInstrument").reset();
	document.getElementById("modalFormUpdateInstrument").reset();
	document.getElementById("modalFormAddInstrument").reset();

	$('#imgPreviewInstrumentAdd').attr('src', "");
	$('#imgPreviewInstrumentUpdate').attr('src', "");
	$('#imgPreviewInstrumentView').attr('src', "");


}

function RemoveClassInstrument(status_data) {
	
	if (status_data == "add") 
	{
		$("#instrument_name").removeClass('errorValidation');
		$("#instrument_info").removeClass('errorValidation');
	}
	else
	{
		$("#update_instrument_name").removeClass('errorValidation');
		$("#update_instrument_info").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldInstrument(status_data, instrument_name, instrument_info, data) {

 	if (instrument_name == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#instrument_name").addClass('errorValidation');
 			$("#instrument_name").focus();
 		}
 		else
 		{
 			$("#update_instrument_name").addClass('errorValidation');
 			$("#update_instrument_name").focus();
 		}	
 	}
 		alert("Harap isi field yang ditandai !");
 		
 	}


// View data by id
function ViewDataInstrument(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_instrument + "readInstrumentDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var instrument = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(instrument.genre_name) ? $("#view_instrument_genre").text(instrument.genre_name)  :  $("#view_instrument_genre").text("-");

			(instrument.instrument_name) ? $("#view_instrument_name").text(instrument.instrument_name)  :  $("#view_instrument_name").text("-");
			(instrument.instrument_image) ? $("#view_instrument_image").text(instrument.instrument_image)  :  $("#view_instrument_image").text("-");
			(instrument.instrument_info) ? $("#view_instrument_info").text(instrument.instrument_info)  :  $("#view_instrument_info").text("-");
			
			if (instrument.status == 0) 
			{
				var instrumentstatus = "Tidak Aktif";
			}
			else if (instrument.status == 1) 
			{
				var instrumentstatus = "Aktif";
			}
			else
			{
				var instrumentstatus = "-";
			}
			$("#view_instrument_status").text(instrumentstatus);
			(instrument.user_create) ? $("#view_instrument_user_create").text(instrument.user_create)  :  $("#view_instrument_user_create").text("-");
			(instrument.user_create_date) ? $("#view_instrument_user_create_date").text(instrument.user_create_date)  :  $("#view_instrument_user_create_date").text("-");
			(instrument.user_update) ? $("#view_instrument_user_update").text(instrument.user_update)  :  $("#view_instrument_user_update").text("-");
			(instrument.user_update_date) ? $("#view_instrument_user_update_date").text(instrument.user_update_date)  :  $("#view_instrument_user_update_date").text("-");


			if(instrument.instrument_image)
				$('#imgPreviewInstrumentView').attr('src', base_url_instrument_img+instrument.instrument_image);
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
	//  Open modal popup
	$("#view_modal_instrument").modal("show");
}

function DeleteInstrument(id) {

	$body = $("body");
	$body.addClass("loading");
	$.post(base_url_instrument + "checkInstrumentFK.php",
	{
		id:id
	},
	function (data, status) {
		if(data > 0)
		{
			alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Syllabus, Barang Belanja Online, Form Program Pelatihan). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
			$body.removeClass("loading");
			return false;
		}
		var conf = confirm("Anda yakin ingin menghapus data ini ?");
		if (conf == true) {

			DeleteImage(id, base_url_instrument_img, "instrument_image", "instrument", "instrument_id");


			$.post(base_url_instrument + "deleteInstrument.php", {
				id: id
			},
			function (data, status) {
			// if(data == "success")
			// {
				$body.removeClass("loading");
				alert("Sukses menghapus data !");
                  // reload instrument by using readRecords();
                  readRecordsInstrument();
			  // }
			  
			})
			.fail(function(xhr, status, error) {
				alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
			});
		}
		else
		{
			$body.removeClass("loading");
		}
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Read record by id
function GetInstrumentDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_instrument + "readInstrumentDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var instrument = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_instrument_genre").val(instrument.genre_id);
			$("#update_instrument_id").val(instrument.instrument_id);
			$("#update_instrument_name").val(instrument.instrument_name);
			$("#current_instrument_image").text(instrument.instrument_image);
			$("#update_instrument_info").val(instrument.instrument_info);
			$("#update_instrument_status").val(instrument.status);
			if(instrument.instrument_image)
				$('#imgPreviewInstrumentUpdate	').attr('src', base_url_instrument_img+instrument.instrument_image);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});   

	//  Open modal popup
	$("#update_modal_instrument").modal("show");
}

function UpdateInstrumentDetails() {
	$body = $("body");
	$body.addClass("loading");

	var update_instrument_name = $("#update_instrument_name").val();
	var form = $('#modalFormUpdateInstrument')[0]; 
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
		url: base_url_instrument + "updateInstrumentDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{

				// Remove CSS Class
				RemoveClassInstrument('');

				ErrorEmptyFieldInstrument('', update_instrument_name, update_instrument_info, response);
				$body.removeClass("loading");
			}
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "success")
			{	

				alert("Sukses ubah data " + update_instrument_name);
				// Validation Sukses
				// close the pop up
				$("#update_modal_instrument").modal("hide");
				
				// Remove CSS Class
				RemoveClassInstrument('');

				// read records again;
				readRecordsInstrument();



				// clear fields from the popup
				clearRecordsInstrument();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + update_instrument_name);
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}


