var base_url_audit_trail = "../function/admin/audit-trail/";
var base_url_audit_trail_img = "../img/pricing/";



// SEARCH - FILTER
$(document).ready(function()
{ 

   // Press Enter
   $('#audit_trailSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#audit_trailSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#audit_trailSearch').val();
   	var selectedClm = $('#audit_trailFilter').val();
   	var dataCount = $('#audit_trailDataCount').val();

   	$.get(base_url_audit_trail + "readAuditTrailRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#audit_trailFilter').val(selectedClm);
   		$('#audit_trailDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#audit_trailFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#audit_trailSearch').val();
   	var selectedClm = $('#audit_trailFilter').val();
   	var dataCount = $('#audit_trailDataCount').val();

   	$.get(base_url_audit_trail + "readAuditTrailRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#audit_trailFilter').val(selectedClm);
   		$('#audit_trailDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#audit_trailDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#audit_trailSearch').val();
   	var selectedClm = $('#audit_trailFilter').val();
   	var dataCount = $('#audit_trailDataCount').val();

   	$.get(base_url_audit_trail + "readAuditTrailRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#audit_trailFilter').val(selectedClm);
   		$('#audit_trailDataCount').val(dataCount);
   		$body.removeClass("loading"); 
   	});

   });

});


// Read records
function readRecordsAuditTrail(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	$body = $("body");
	$body.addClass("loading");

	if(dataCount)
		var dataCount = $('#audit_trailDataCount').val();
	else
		var dataCount = 10;
	$.get(base_url_audit_trail + "readAuditTrailRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount :dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#audit_trailDataCount').val(dataCount);
		$('#audit_trailFilter').val(selectedClm);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function readRecordsAuditTrail2(halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/modalAuditTrail.php", {

	},
	function (data, status) {
		$("#active_modals").html(data);
		$body = $("body");
		$body.addClass("loading");

		if(dataCount)
			var dataCount = $('#audit_trailDataCount').val();
		else
			var dataCount = 10;
		$.get(base_url_audit_trail + "readAuditTrailRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName,
			dataCount :dataCount
		},
		function (data, status) {
			$(".records_content").html(data);
			$('#audit_trailDataCount').val(dataCount);
			$('#audit_trailFilter').val(selectedClm);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}

function readRecordsAuditTrailTimer(halaman, keyword, selectedClm, sort, columnName, dataCount) {
	if(dataCount)
		var dataCount = $('#audit_trailDataCount').val();
	else
		var dataCount = 10;
	$.get(base_url_audit_trail + "readAuditTrailRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount :dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#audit_trailDataCount').val(dataCount);
		$('#audit_trailFilter').val(selectedClm);
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

// function readRecordsAuditTrail2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	
// 	$body = $("body");
// 	$body.addClass("loading");

// 	$.get("../modal/admin/modalAuditTrail.php", {
// 	},
// 	function (data, status) {
// 		$("#active_modals").html(data);
// 		revenueId = revenue_id_global;
// 		$body = $("body");
// 		$body.addClass("loading");
// 		if(dataCount)
// 			var dataCount = $('#audit_trailDataCount').val();
// 		else
// 			var dataCount = 5;
// 		$.get(base_url_audit_trail + "readAuditTrailRecords.php", {
// 			halaman: halaman,
// 			keyword: keyword,
// 			selectedClm: selectedClm,
// 			sort: sort,
// 			columnName: columnName,
// 			revenueId: revenueId,
// 			dataCount:dataCount
// 		},
// 		function (data, status) {
// 			$(".records_content").html(data);
// 			$('#audit_trailDataCount').val(dataCount); 
// 			$body.removeClass("loading");
// 		}
// 		)
// 		.fail(function(xhr, status, error) {
// 			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// 		});
// 	})
// 	.fail(function(xhr, status, error) {
// 		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// 	});
// }


function AddRecordAuditTrail()
{
	$body = $("body");
	$body.addClass("loading");


	// var item_name = $("#audit_trail_name").val();
	// var item_category = $("#audit_trail_date").val();
	var form = $('#modalFormAddAuditTrail')[0]; 
	var formData = new FormData(form);

   // var audit_trail_info = CKEDITOR.instances.audit_trail_info.getData();
   // formData.append("audit_trail_info", audit_trail_info);


   $.ajax({
   	url: base_url_audit_trail + "addAuditTrailRecord.php",
   	method: 'POST',
   	data: formData,
   	contentType: false,
   	processData: false,
   	success: function(response){
   		if(response == "ERROR_FIELD_NULL")
   		{
            // Remove CSS Class
            RemoveClassAuditTrail(status_data_value);
            ErrorEmptyFieldAuditTrail(status_data_value);
            $body.removeClass("loading");
        }
        else if (response == "success")
        {  

        	alert("Sukses tambah data !");

            // close the pop up
            $("#add_modal_audit_trail").modal("hide");
            
            // Remove CSS Class
            RemoveClassAuditTrail(status_data_value);

            // read records again;
            readRecordsAuditTrail();

            // clear fields from the popup
            clearRecordsAuditTrail();
            $body.removeClass("loading");
        }
        else
        {
        	alert("Gagal tambah data");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}



function clearRecordsAuditTrail()
{
	document.getElementById("modalFormViewAuditTrail").reset();
	document.getElementById("modalFormUpdateAuditTrail").reset();
	document.getElementById("modalFormAddAuditTrail").reset();

	$('#audit_trail_image_img').attr('src', "");
	$('#audit_trail_cover_img').attr('src', "");

	$('#update_audit_trail_image_img').attr('src', "");
	$('#update_audit_trail_image_img_new').attr('src', "");
	$('#update_audit_trail_cover_img').attr('src', "");
	$('#update_audit_trail_cover_img_new').attr('src', "");


	$('#view_audit_trail_image_img').attr('src', "");
	$('#view_audit_trail_cover_img').attr('src', "");



}

function RemoveClassAuditTrail(status_data) {
	
	if (status_data == "add") 
	{
		$("#audit_trail_file").removeClass('errorValidation');

	}
	else
	{
		$("#audit_trail_file").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAuditTrail(status_data) {
 	if(status_data == "add")
 	{
 		if ($("#audit_trail_file").val() == "") 
 		{
 			$("#audit_trail_file").addClass('errorValidation');
 			$("#audit_trail_file").focus();
 		}
 	}
 	else
 	{
 		if ($("#update_audit_trail_file").val() == "") 
 		{
 			$("#update_audit_trail_file").addClass('errorValidation');
 			$("#update_audit_trail_file").focus();
 		}
 	}	

 	alert("Harap isi filed yang ditandai");

 }



// View data by id
function ViewDataAuditTrail(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_audit_trail + "readAuditTrailDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var audit_trail = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(audit_trail.audit_trail_date) ? $("#view_audit_trail_date").text(audit_trail.audit_trail_date)  :  $("#view_audit_trail_date").text("-");
			(audit_trail.file_id) ? $("#view_audit_trail_file").text(audit_trail.file_name)  :  $("#view_audit_trail_file").text("-");
			

			(audit_trail.user_create) ? $("#view_audit_trail_user_create").text(audit_trail.user_create)  :  $("#view_audit_trail_user_create").text("-");
			(audit_trail.user_create_date) ? $("#view_audit_trail_user_create_date").text(audit_trail.user_create_date)  :  $("#view_audit_trail_user_create_date").text("-");
			(audit_trail.user_update) ? $("#view_audit_trail_user_update").text(audit_trail.user_update)  :  $("#view_audit_trail_user_update").text("-");
			(audit_trail.user_update_date) ? $("#view_audit_trail_user_update_date").text(audit_trail.user_update_date)  :  $("#view_audit_trail_user_update_date").text("-");


			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_audit_trail").modal("show");
}



function DeleteAuditTrail(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Exam Result ini?");
	if (conf == true) {
		$.post(base_url_audit_trail + "deleteAuditTrail.php", {
			id: id
		},
		function (data, status) {
			if(status == "success")
			{

				alert("Sukses menghapus data!");
                  // reload audit_trail by using readRecords();
                  readRecordsAuditTrail();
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

function ResetAuditTrail() {

	$body = $("body");
	$body.addClass("loading");
	var id = true;

	var conf = confirm("Anda yakin?");
	if (conf == true) {
		$.post(base_url_audit_trail + "resetAuditTrail.php", {
			id: id
		},
		function (data, status) {
			if(data == "success")
			{
				
				$("#add_modal_audit_trail").modal("hide");
				readRecordsAuditTrail();
				alert("Sukses menghapus data!");
			}
			else
			{
				alert("Terjadi kesalahan, harap reload halaman.")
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
function GetAuditTrailDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	// $("#update_audit_trail_id").val(id);

	$.post(base_url_audit_trail + "readAuditTrailDetails.php",
	{
		id:id
	},
	function (data, status) {


			// Parse json data
			var audit_trail = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_audit_trail_id").val(audit_trail.audit_trail_id);
			$("#update_audit_trail_date").val(audit_trail.audit_trail_date);
			$("#update_audit_trail_file").val(audit_trail.file_id);
			$("#current_audit_trail_image").text(audit_trail.audit_trail_image);
			$("#current_audit_trail_cover").text(audit_trail.audit_trail_cover);
			$("#update_audit_trail_status").val(audit_trail.status);
			$("#update_audit_trail_active_date").val(audit_trail.active_date);
			$("#update_audit_trail_expire_date").val(audit_trail.expire_date);

			if(audit_trail.audit_trail_image)
				$('#update_audit_trail_image_img').attr('src', base_url_audit_trail_img+audit_trail.audit_trail_image);

			if(audit_trail.audit_trail_cover)
				$('#update_audit_trail_cover_img').attr('src', base_url_audit_trail_img+audit_trail.audit_trail_cover);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_audit_trail").modal("show");
}


function UpdateAuditTrailDetails() {

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateAuditTrail')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_audit_trail + "updateAuditTrailDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassAuditTrail('');
            ErrorEmptyFieldAuditTrail('');
            $body.removeClass("loading");
        }

        else if (response == "success")
        {  

        	alert("Sukses ubah data");

            // close the pop up
            $("#update_modal_audit_trail").modal("hide");
            
            // Remove CSS Class
            RemoveClassAuditTrail('');

            // read records again;
            readRecordsAuditTrail();

            // clear fields from the popup
            clearRecordsAuditTrail();
            $body.removeClass("loading");

        }
        else
        {
        	alert("Gagal ubah data");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}


function sortAuditTrail(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("audit_trailTable");
	switching = true;

	sort = "asc"; 

	while (switching) {

		switching = false;
		rows = table.rows;

		for (i = 1; i < (rows.length - 1); i++) {

			shouldSwitch = false;

			x = rows[i].getElementsByTagName("TD")[n];
			y = rows[i + 1].getElementsByTagName("TD")[n];

			if (sort == "asc") {
				if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {

					shouldSwitch= true;
					break;
				}
			} else if (sort == "desc") {
				if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {

					shouldSwitch = true;
					break;
				}
			}
		}
		if (shouldSwitch) {
			rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
			switching = true;
			switchcount ++;    
		} else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && sort == "asc") {
      	sort = "desc";
      	switching = true;
      }
  }
}
}

