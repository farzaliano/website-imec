var base_url_announcement = "../function/admin/announcement/";
var base_url_announcement_img = "../img/announcement/";


// Read records
function readRecordsAnnouncement() {
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_announcement + "readAnnouncementRecords.php", {
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function clearRecordsAnnouncement()
{
	document.getElementById("modalFormViewAnnouncement").reset();
	document.getElementById("modalFormUpdateAnnouncement").reset();
	document.getElementById("modalFormAddAnnouncement").reset();

	$('#imgPreviewAnnouncementAdd').attr('src', "");
	$('#imgPreviewAnnouncementUpdate').attr('src', "");
	$('#imgPreviewAnnouncementView').attr('src', "");
}

function RemoveClassAnnouncement(status_data) {
	
	if (status_data == "add") 
	{
		$("#announcement_title").removeClass('errorValidation');
		$("#announcement_link").removeClass('errorValidation');
	}
	else
	{
		$("#update_announcement_title").removeClass('errorValidation');
		$("#update_announcement_link").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAnnouncement(status_data) {


 	if(status_data == "add")
 	{
 		/*(temp - tidak ada 'add')*/
 	}
 	else
 	{
 		if($("#update_announcement_link").val() == "")
 		{
 			$("#update_announcement_link").addClass('errorValidation');
 			$("#update_announcement_link").focus();
 		}
 		if($("#update_announcement_title").val() == "")
 		{
 			$("#update_announcement_title").addClass('errorValidation');
 			$("#update_announcement_title").focus();
 		}
 	}

 	alert("Harap isi field yang ditandai !");
 	
 }


// View data by id
function ViewDataAnnouncement(id) {
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_announcement').remove();

	$.post(base_url_announcement + "readAnnouncementDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var announcement = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(announcement.announcement_title) ? $("#view_announcement_title").text(announcement.announcement_title)  :  $("#view_announcement_title").text("-");
			(announcement.announcement_image) ? $("#view_announcement_image").text(announcement.announcement_image)  :  $("#view_announcement_image").text("-");
			(announcement.link) ? $("#view_announcement_link").text(announcement.link)  :  $("#view_announcement_link").text("-");

			if(announcement.announcement_image)
				$('#imgPreviewAnnouncementView').attr('src', base_url_announcement_img+announcement.announcement_image);	

			(announcement.user_update) ? $("#view_announcement_user_update").text(announcement.user_update)  :  $("#view_announcement_user_update").text("-");
			(announcement.user_update_date) ? $("#view_announcement_user_update_date").text(announcement.user_update_date)  :  $("#view_announcement_user_update_date").text("-");

			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_announcement").modal("show");
}


// Read record by id
function GetAnnouncementDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_announcement_id").val(id);
	$('#update_buttons_announcement').remove();

	$.post(base_url_announcement + "readAnnouncementDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var announcement = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#current_announcement_image_box").show();
			$("#update_announcement_title").val(announcement.announcement_title);
			$("#current_announcement_image").text(announcement.announcement_image);
			$("#current_announcement_image2").val(announcement.announcement_image);
			$("#update_announcement_link").val(announcement.link);

			if(announcement.announcement_image)
				$('#update_announcement_image_img').attr('src', base_url_announcement_img+announcement.announcement_image);
			
			$body.removeClass("loading");

		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_announcement").modal("show");
}


function UpdateAnnouncementDetails() {
	$body = $("body");
	$body.addClass("loading");


	var form = $('#modalFormUpdateAnnouncement')[0]; 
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
		url: base_url_announcement + "updateAnnouncementDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClassAnnouncement('');
				ErrorEmptyFieldAnnouncement('');
				$body.removeClass("loading");
			}
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			
			else if (response == "success")
			{	
				alert("Sukses ubah data Announcement");
				// Validation Sukses
				// close the pop up
				$("#update_modal_announcement").modal("hide");
				
				// Remove CSS Class
				RemoveClassAnnouncement('');

				// read records again;
				readRecordsAnnouncement();

				// clear fields from the popup
				clearRecordsAnnouncement();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + update_announcement_title);
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}
