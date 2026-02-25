var base_url_advertisement = "../function/admin/iklan/";
var base_url_advertisement_img = "../img/iklan/";


// Read records
function readRecordsAdvertisement() {
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_advertisement + "readAdvertisementRecords.php", {
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function clearRecordsAdvertisement()
{
	document.getElementById("modalFormViewAdvertisement").reset();
	document.getElementById("modalFormUpdateAdvertisement").reset();
	document.getElementById("modalFormAddAdvertisement").reset();

	$('#imgPreviewAdvertisementAdd').attr('src', "");
	$('#imgPreviewAdvertisementUpdate').attr('src', "");
	$('#imgPreviewAdvertisementView').attr('src', "");
}

function RemoveClassAdvertisement(status_data) {
	
	if (status_data == "add") 
	{
		$("#ads_title").removeClass('errorValidation');
		$("#ads_link").removeClass('errorValidation');
	}
	else
	{
		$("#update_ads_title").removeClass('errorValidation');
		$("#update_ads_link").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAdvertisement(status_data) {


 	if(status_data == "add")
 	{
 		/*(temp - tidak ada 'add')*/
 	}
 	else
 	{
 		if($("#update_ads_link").val() == "")
 		{
 			$("#update_ads_link").addClass('errorValidation');
 			$("#update_ads_link").focus();
 		}
 		if($("#update_ads_title").val() == "")
 		{
 			$("#update_ads_title").addClass('errorValidation');
 			$("#update_ads_title").focus();
 		}
 	}

 	alert("Harap isi field yang ditandai !");
 	
 }


// View data by id
function ViewDataAdvertisement(id) {
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_advertisement').remove();

	$.post(base_url_advertisement + "readAdvertisementDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var advertisement = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(advertisement.ads_title) ? $("#view_ads_title").text(advertisement.ads_title)  :  $("#view_ads_title").text("-");
			(advertisement.ads_image) ? $("#view_ads_image").text(advertisement.ads_image)  :  $("#view_ads_image").text("-");
			(advertisement.link) ? $("#view_ads_link").text(advertisement.link)  :  $("#view_ads_link").text("-");

			if(advertisement.ads_image)
				$('#imgPreviewAdvertisementView').attr('src', base_url_advertisement_img+advertisement.ads_image);	

			(advertisement.user_update) ? $("#view_advertisement_user_update").text(advertisement.user_update)  :  $("#view_advertisement_user_update").text("-");
			(advertisement.user_update_date) ? $("#view_advertisement_user_update_date").text(advertisement.user_update_date)  :  $("#view_advertisement_user_update_date").text("-");

			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_advertisement").modal("show");
}


// Read record by id
function GetAdvertisementDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_ads_id").val(id);
	$('#update_buttons_advertisement').remove();

	$.post(base_url_advertisement + "readAdvertisementDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var advertisement = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#current_ads_image_box").show();
			$("#update_ads_title").val(advertisement.ads_title);
			$("#current_ads_image").text(advertisement.ads_image);
			$("#current_ads_image2").val(advertisement.ads_image);
			$("#update_ads_link").val(advertisement.link);

			if(advertisement.ads_image)
				$('#update_ads_image_img').attr('src', base_url_advertisement_img+advertisement.ads_image);
			
			$body.removeClass("loading");

		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_advertisement").modal("show");
}


function UpdateAdvertisementDetails() {
	$body = $("body");
	$body.addClass("loading");


	var form = $('#modalFormUpdateAdvertisement')[0]; 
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
		url: base_url_advertisement + "updateAdvertisementDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClassAdvertisement('');
				ErrorEmptyFieldAdvertisement('');
				$body.removeClass("loading");
			}
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			
			else if (response == "success")
			{	
				alert("Sukses ubah data iklan I-MEC");
				// Validation Sukses
				// close the pop up
				$("#update_modal_advertisement").modal("hide");
				
				// Remove CSS Class
				RemoveClassAdvertisement('');

				// read records again;
				readRecordsAdvertisement();

				// clear fields from the popup
				clearRecordsAdvertisement();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + update_ads_title);
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}
