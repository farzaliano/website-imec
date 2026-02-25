var base_url_member_exam_schedule = "../function/admin/member-exam-schedule/";
var base_url_member_exam_schedule_img = "../img/pricing/";



// SEARCH - FILTER
$(document).ready(function()
{ 

   // Press Enter
   $('#member_exam_scheduleSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#member_exam_scheduleSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_scheduleSearch').val();
   	var selectedClm = $('#member_exam_scheduleFilter').val();
   	var dataCount = $('#member_exam_scheduleDataCount').val();

   	$.get(base_url_member_exam_schedule + "readMemberExamScheduleRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_scheduleFilter').val(selectedClm);
   		$('#member_exam_scheduleDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#member_exam_scheduleFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_scheduleSearch').val();
   	var selectedClm = $('#member_exam_scheduleFilter').val();
   	var dataCount = $('#member_exam_scheduleDataCount').val();

   	$.get(base_url_member_exam_schedule + "readMemberExamScheduleRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_scheduleFilter').val(selectedClm);
   		$('#member_exam_scheduleDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#member_exam_scheduleDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_scheduleSearch').val();
   	var selectedClm = $('#member_exam_scheduleFilter').val();
   	var dataCount = $('#member_exam_scheduleDataCount').val();

   	$.get(base_url_member_exam_schedule + "readMemberExamScheduleRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_scheduleFilter').val(selectedClm);
   		$('#member_exam_scheduleDataCount').val(dataCount);
   		$body.removeClass("loading"); 
   	});

   });

});


// Read records
function readRecordsMemberExamSchedule() {
	
	$body = $("body");
	$body.addClass("loading");

		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");

		$.get(base_url_member_exam_schedule + "readMemberExamScheduleRecords.php", {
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


function AddRecordMemberExamSchedule()
{
	$body = $("body");
	$body.addClass("loading");


	// var item_name = $("#member_exam_schedule_name").val();
	// var item_category = $("#member_exam_schedule_date").val();
	var form = $('#modalFormAddMemberExamSchedule')[0]; 
	var formData = new FormData(form);

   // var member_exam_schedule_info = CKEDITOR.instances.member_exam_schedule_info.getData();
   // formData.append("member_exam_schedule_info", member_exam_schedule_info);


   $.ajax({
   	url: base_url_member_exam_schedule + "addMemberExamScheduleRecord.php",
   	method: 'POST',
   	data: formData,
   	contentType: false,
   	processData: false,
   	success: function(response){
   	    console.log(response);
   		if(response == "ERROR_FIELD_NULL")
   		{
            // Remove CSS Class
            RemoveClassMemberExamSchedule(status_data_value);
            ErrorEmptyFieldMemberExamSchedule(status_data_value);
            $body.removeClass("loading");
        }
        else if (response == "success")
        {  

        	alert("Sukses tambah data Exam Timetable");

            // close the pop up
            $("#add_modal_member_exam_schedule").modal("hide");
            
            // Remove CSS Class
            RemoveClassMemberExamSchedule(status_data_value);

            // read records again;
            readRecordsMemberExamSchedule();

            // clear fields from the popup
            clearRecordsMemberExamSchedule();
            $body.removeClass("loading");
        }
        else
        {
        	alert("Gagal tambah data Exam Timetable");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}



function clearRecordsMemberExamSchedule()
{
	document.getElementById("modalFormViewMemberExamSchedule").reset();
	document.getElementById("modalFormUpdateMemberExamSchedule").reset();
	document.getElementById("modalFormAddMemberExamSchedule").reset();

	$('#member_exam_schedule_image_img').attr('src', "");
	$('#member_exam_schedule_cover_img').attr('src', "");

	$('#update_member_exam_schedule_image_img').attr('src', "");
	$('#update_member_exam_schedule_image_img_new').attr('src', "");
	$('#update_member_exam_schedule_cover_img').attr('src', "");
	$('#update_member_exam_schedule_cover_img_new').attr('src', "");


	$('#view_member_exam_schedule_image_img').attr('src', "");
	$('#view_member_exam_schedule_cover_img').attr('src', "");



}

function RemoveClassMemberExamSchedule(status_data) {
	
	if (status_data == "add") 
	{
		$("#member_exam_schedule_file").removeClass('errorValidation');
        $("#member_exam_schedule_applicant").removeClass('errorValidation');
	}
	else
	{
		$("#member_exam_schedule_file").removeClass('errorValidation');
		$("#member_exam_schedule_applicant").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldMemberExamSchedule(status_data) {
 	if(status_data == "add")
 	{
 		if ($("#member_exam_schedule_file").val() == "") 
 		{
 			$("#member_exam_schedule_file").addClass('errorValidation');
 			$("#member_exam_schedule_file").focus();
 		}
 		
 		if ($("#member_exam_schedule_applicant").val() == "") 
 		{
 			$("#member_exam_schedule_applicant").addClass('errorValidation');
 			$("#member_exam_schedule_applicant").focus();
 		}
 	}
 	else
 	{
 		if ($("#update_member_exam_schedule_file").val() == "") 
 		{
 			$("#update_member_exam_schedule_file").addClass('errorValidation');
 			$("#update_member_exam_schedule_file").focus();
 		}
 		
 		if ($("#update_member_exam_schedule_applicant").val() == "") 
 		{
 			$("#update_member_exam_schedule_applicant").addClass('errorValidation');
 			$("#update_member_exam_schedule_applicant").focus();
 		}
 	}	

 	alert("Harap isi filed yang ditandai");

 }



// View data by id
function ViewDataMemberExamSchedule(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_member_exam_schedule + "readMemberExamScheduleDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var member_exam_schedule = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(member_exam_schedule.member_exam_schedule_date) ? $("#view_member_exam_schedule_date").text(member_exam_schedule.member_exam_schedule_date)  :  $("#view_member_exam_schedule_date").text("-");
			(member_exam_schedule.file_id) ? $("#view_member_exam_schedule_file").text(member_exam_schedule.file_name)  :  $("#view_member_exam_schedule_file").text("-");
			(member_exam_schedule.applicant_id) ? $("#view_member_exam_schedule_applicant").text(member_exam_schedule.nama)  :  $("#view_member_exam_schedule_applicant").text("-");

			(member_exam_schedule.user_create) ? $("#view_member_exam_schedule_user_create").text(member_exam_schedule.user_create)  :  $("#view_member_exam_schedule_user_create").text("-");
			(member_exam_schedule.user_create_date) ? $("#view_member_exam_schedule_user_create_date").text(member_exam_schedule.user_create_date)  :  $("#view_member_exam_schedule_user_create_date").text("-");
			(member_exam_schedule.user_update) ? $("#view_member_exam_schedule_user_update").text(member_exam_schedule.user_update)  :  $("#view_member_exam_schedule_user_update").text("-");
			(member_exam_schedule.user_update_date) ? $("#view_member_exam_schedule_user_update_date").text(member_exam_schedule.user_update_date)  :  $("#view_member_exam_schedule_user_update_date").text("-");


			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_member_exam_schedule").modal("show");
}



function DeleteMemberExamSchedule(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Exam Timetable ini?");
	if (conf == true) {
		$.post(base_url_member_exam_schedule + "deleteMemberExamSchedule.php", {
			id: id
		},
		function (data, status) {
			if(status == "success")
			{

				alert("Sukses menghapus data Exam Timetable!");
                  // reload member_exam_schedule by using readRecords();
                  readRecordsMemberExamSchedule();
              }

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
function GetMemberExamScheduleDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	// $("#update_member_exam_schedule_id").val(id);

	$.post(base_url_member_exam_schedule + "readMemberExamScheduleDetails.php",
	{
		id:id
	},
	function (data, status) {


			// Parse json data
			var member_exam_schedule = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_member_exam_schedule_id").val(member_exam_schedule.member_exam_schedule_id);
			$("#update_member_exam_schedule_date").val(member_exam_schedule.member_exam_schedule_date);
			$("#update_member_exam_schedule_file").val(member_exam_schedule.file_id);
			$("#update_member_exam_schedule_applicant").val(member_exam_schedule.applicant_id);
			$("#current_member_exam_schedule_image").text(member_exam_schedule.member_exam_schedule_image);
			$("#current_member_exam_schedule_cover").text(member_exam_schedule.member_exam_schedule_cover);
			$("#update_member_exam_schedule_status").val(member_exam_schedule.status);
			$("#update_member_exam_schedule_active_date").val(member_exam_schedule.active_date);
			$("#update_member_exam_schedule_expire_date").val(member_exam_schedule.expire_date);

			if(member_exam_schedule.member_exam_schedule_image)
				$('#update_member_exam_schedule_image_img').attr('src', base_url_member_exam_schedule_img+member_exam_schedule.member_exam_schedule_image);

			if(member_exam_schedule.member_exam_schedule_cover)
				$('#update_member_exam_schedule_cover_img').attr('src', base_url_member_exam_schedule_img+member_exam_schedule.member_exam_schedule_cover);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_member_exam_schedule").modal("show");
}


function UpdateMemberExamScheduleDetails() {

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateMemberExamSchedule')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_member_exam_schedule + "updateMemberExamScheduleDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
		    
		if(response == "ERROR_FIELD_NULL")
		{
            // Remove CSS Class
            RemoveClassMemberExamSchedule('');
            ErrorEmptyFieldMemberExamSchedule('');
            $body.removeClass("loading");
        }

        else if (response == "success")
        {  

        	alert("Sukses ubah data Exam Timetable");

            // close the pop up
            $("#update_modal_member_exam_schedule").modal("hide");
            
            // Remove CSS Class
            RemoveClassMemberExamSchedule('');

            // read records again;
            readRecordsMemberExamSchedule();

            // clear fields from the popup
            clearRecordsMemberExamSchedule();
            $body.removeClass("loading");

        }
        else
        {
        	alert("Gagal ubah data Exam Timetable");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}
