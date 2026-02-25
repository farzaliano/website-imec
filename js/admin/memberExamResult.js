var base_url_member_exam_result = "../function/admin/member-exam-result/";
var base_url_member_exam_result_img = "../img/pricing/";



// SEARCH - FILTER
$(document).ready(function()
{ 

   // Press Enter
   $('#member_exam_resultSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#member_exam_resultSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_resultSearch').val();
   	var selectedClm = $('#member_exam_resultFilter').val();
   	var dataCount = $('#member_exam_resultDataCount').val();

   	$.get(base_url_member_exam_result + "readMemberExamResultRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_resultFilter').val(selectedClm);
   		$('#member_exam_resultDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#member_exam_resultFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_resultSearch').val();
   	var selectedClm = $('#member_exam_resultFilter').val();
   	var dataCount = $('#member_exam_resultDataCount').val();

   	$.get(base_url_member_exam_result + "readMemberExamResultRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_resultFilter').val(selectedClm);
   		$('#member_exam_resultDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#member_exam_resultDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#member_exam_resultSearch').val();
   	var selectedClm = $('#member_exam_resultFilter').val();
   	var dataCount = $('#member_exam_resultDataCount').val();

   	$.get(base_url_member_exam_result + "readMemberExamResultRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#member_exam_resultFilter').val(selectedClm);
   		$('#member_exam_resultDataCount').val(dataCount);
   		$body.removeClass("loading"); 
   	});

   });

});


// Read records
function readRecordsMemberExamResult() {
	
	$body = $("body");
	$body.addClass("loading");

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	$.get(base_url_member_exam_result + "readMemberExamResultRecords.php", {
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

function AddRecordMemberExamResult()
{
	$body = $("body");
	$body.addClass("loading");


	// var item_name = $("#member_exam_result_name").val();
	// var item_category = $("#member_exam_result_date").val();
	var form = $('#modalFormAddMemberExamResult')[0]; 
	var formData = new FormData(form);

   // var member_exam_result_info = CKEDITOR.instances.member_exam_result_info.getData();
   // formData.append("member_exam_result_info", member_exam_result_info);


   $.ajax({
   	url: base_url_member_exam_result + "addMemberExamResultRecord.php",
   	method: 'POST',
   	data: formData,
   	contentType: false,
   	processData: false,
   	success: function(response){
   		if(response == "ERROR_FIELD_NULL")
   		{
            // Remove CSS Class
            RemoveClassMemberExamResult(status_data_value);
            ErrorEmptyFieldMemberExamResult(status_data_value);
            $body.removeClass("loading");
        }
        else if (response == "success")
        {  

        	alert("Sukses tambah data Exam Result");

            // close the pop up
            $("#add_modal_member_exam_result").modal("hide");
            
            // Remove CSS Class
            RemoveClassMemberExamResult(status_data_value);

            // read records again;
            readRecordsMemberExamResult();

            // clear fields from the popup
            clearRecordsMemberExamResult();
            $body.removeClass("loading");
        }
        else
        {
        	alert("Gagal tambah data Exam Result");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}



function clearRecordsMemberExamResult()
{
	document.getElementById("modalFormViewMemberExamResult").reset();
	document.getElementById("modalFormUpdateMemberExamResult").reset();
	document.getElementById("modalFormAddMemberExamResult").reset();

	$('#member_exam_result_image_img').attr('src', "");
	$('#member_exam_result_cover_img').attr('src', "");

	$('#update_member_exam_result_image_img').attr('src', "");
	$('#update_member_exam_result_image_img_new').attr('src', "");
	$('#update_member_exam_result_cover_img').attr('src', "");
	$('#update_member_exam_result_cover_img_new').attr('src', "");


	$('#view_member_exam_result_image_img').attr('src', "");
	$('#view_member_exam_result_cover_img').attr('src', "");



}

function RemoveClassMemberExamResult(status_data) {
	
	if (status_data == "add") 
	{
		$("#member_exam_result_file").removeClass('errorValidation');

	}
	else
	{
		$("#member_exam_result_file").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldMemberExamResult(status_data) {
 	if(status_data == "add")
 	{
 		if ($("#member_exam_result_file").val() == "") 
 		{
 			$("#member_exam_result_file").addClass('errorValidation');
 			$("#member_exam_result_file").focus();
 		}
 		
 		if ($("#member_exam_result_applicant").val() == "") 
 		{
 			$("#member_exam_result_applicant").addClass('errorValidation');
 			$("#member_exam_result_applicant").focus();
 		}
 	}
 	else
 	{
 		if ($("#update_member_exam_result_file").val() == "") 
 		{
 			$("#update_member_exam_result_file").addClass('errorValidation');
 			$("#update_member_exam_result_file").focus();
 		}
 		
 		if ($("#update_member_exam_result_applicant").val() == "") 
 		{
 			$("#update_member_exam_result_applicant").addClass('errorValidation');
 			$("#update_member_exam_result_applicant").focus();
 		}
 	}	

 	alert("Harap isi filed yang ditandai");

 }



// View data by id
function ViewDataMemberExamResult(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_member_exam_result + "readMemberExamResultDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var member_exam_result = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(member_exam_result.member_exam_result_date) ? $("#view_member_exam_result_date").text(member_exam_result.member_exam_result_date)  :  $("#view_member_exam_result_date").text("-");
			(member_exam_result.file_id) ? $("#view_member_exam_result_file").text(member_exam_result.file_name)  :  $("#view_member_exam_result_file").text("-");
			(member_exam_result.applicant_id) ? $("#view_member_exam_result_applicant").text(member_exam_result.nama)  :  $("#view_member_exam_result_file").text("-");

			(member_exam_result.user_create) ? $("#view_member_exam_result_user_create").text(member_exam_result.user_create)  :  $("#view_member_exam_result_user_create").text("-");
			(member_exam_result.user_create_date) ? $("#view_member_exam_result_user_create_date").text(member_exam_result.user_create_date)  :  $("#view_member_exam_result_user_create_date").text("-");
			(member_exam_result.user_update) ? $("#view_member_exam_result_user_update").text(member_exam_result.user_update)  :  $("#view_member_exam_result_user_update").text("-");
			(member_exam_result.user_update_date) ? $("#view_member_exam_result_user_update_date").text(member_exam_result.user_update_date)  :  $("#view_member_exam_result_user_update_date").text("-");


			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_member_exam_result").modal("show");
}



function DeleteMemberExamResult(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Exam Result ini?");
	if (conf == true) {
		$.post(base_url_member_exam_result + "deleteMemberExamResult.php", {
			id: id
		},
		function (data, status) {
			if(status == "success")
			{

				alert("Sukses menghapus data Exam Result!");
                  // reload member_exam_result by using readRecords();
                  readRecordsMemberExamResult();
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
function GetMemberExamResultDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	// $("#update_member_exam_result_id").val(id);

	$.post(base_url_member_exam_result + "readMemberExamResultDetails.php",
	{
		id:id
	},
	function (data, status) {


			// Parse json data
			var member_exam_result = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_member_exam_result_id").val(member_exam_result.member_exam_result_id);
			$("#update_member_exam_result_date").val(member_exam_result.member_exam_result_date);
			$("#update_member_exam_result_applicant").val(member_exam_result.applicant_id);
			$("#update_member_exam_result_file").val(member_exam_result.file_id);
			$("#current_member_exam_result_image").text(member_exam_result.member_exam_result_image);
			$("#current_member_exam_result_cover").text(member_exam_result.member_exam_result_cover);
			$("#update_member_exam_result_status").val(member_exam_result.status);
			$("#update_member_exam_result_active_date").val(member_exam_result.active_date);
			$("#update_member_exam_result_expire_date").val(member_exam_result.expire_date);

			if(member_exam_result.member_exam_result_image)
				$('#update_member_exam_result_image_img').attr('src', base_url_member_exam_result_img+member_exam_result.member_exam_result_image);

			if(member_exam_result.member_exam_result_cover)
				$('#update_member_exam_result_cover_img').attr('src', base_url_member_exam_result_img+member_exam_result.member_exam_result_cover);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_member_exam_result").modal("show");
}


function UpdateMemberExamResultDetails() {

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateMemberExamResult')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_member_exam_result + "updateMemberExamResultDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassMemberExamResult('');
            ErrorEmptyFieldMemberExamResult('');
            $body.removeClass("loading");
        }

        else if (response == "success")
        {  

        	alert("Sukses ubah data Exam Result");

            // close the pop up
            $("#update_modal_member_exam_result").modal("hide");
            
            // Remove CSS Class
            RemoveClassMemberExamResult('');

            // read records again;
            readRecordsMemberExamResult();

            // clear fields from the popup
            clearRecordsMemberExamResult();
            $body.removeClass("loading");

        }
        else
        {
        	alert("Gagal ubah data Exam Result");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}
