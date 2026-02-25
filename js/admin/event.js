var base_url_event = "../function/admin/event/";
var base_url_event_img = "../img/event/";



// SEARCH - FILTER
$(document).ready(function()
{ 
	
   // Press Enter
   $('#eventSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#eventSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#eventSearch').val();
   	var selectedClm = $('#eventFilter').val();
   	var dataCount = $('#eventDataCount').val();

   	$.get(base_url_event + "readEventRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#eventFilter').val(selectedClm);
   		$('#eventDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#eventFilter').change(function()
   {

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#eventSearch').val();
   	var selectedClm = $('#eventFilter').val();
   	var dataCount = $('#eventDataCount').val();

   	$.get(base_url_event + "readEventRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#eventFilter').val(selectedClm);
   		$('#eventDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#eventDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#eventSearch').val();
   	var selectedClm = $('#eventFilter').val();
   	var dataCount = $('#eventDataCount').val();

   	$.get(base_url_event + "readEventRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#eventFilter').val(selectedClm);
   		$('#eventDataCount').val(dataCount);
   		$body.removeClass("loading"); 
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	}); 
   });



});

// function readURL(input,id){
// 	if(input.files && input.files[0]){
// 		var reader = new FileReader();

// 		reader.onload = function(e){
// 			$('#'+id).attr('src', e.target.result);
// 		}
// 		reader.readAsDataURL(input.files[0]);
// 	}
// }

function setDateTime()
{
	var currentdate = new Date(); 
	var datetime = currentdate.getDate()
	$("#start_event").val(moment(datetime).format("YYYY-MM-DDTkk:mm"));
}


// Read records
function readRecordsEvent(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	if(dataCount)
		var dataCount = $('#eventDataCount').val();
	else
		var dataCount = 5;

	$.get(base_url_event + "readEventRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		revenueId: revenueId,
		dataCount:dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#eventDataCount').val(dataCount);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}


function readRecordsEvent2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/modalEvent.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");

		if(dataCount)
			var dataCount = $('#eventDataCount').val();
		else
			var dataCount = 5;

		$.get(base_url_event + "readEventRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName,
			revenueId: revenueId,
			dataCount:dataCount
		},
		function (data, status) {
			$(".records_content").html(data);
			$('#eventDataCount').val(dataCount);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}



function AddRecordEvent(){
	
	
	$body = $("body");
	$body.addClass("loading");

	
	var title = $("#title").val();
	var session = $("#session").val();
	var event_info = $("#event_info").val();
	var start_event = $("#start_event").val();
	var end_event = $("#end_event").val();


	$.post(base_url_event + "addEventRecord.php",  {
		title: title,
		session: session,
		event_info: event_info,
		start_event: start_event,
		end_event: end_event,


	}, function(data, status){
		if(data == "ERROR_FIELD_NULL")
		{
						// Remove CSS Class
						RemoveClassEvent(status_data_value);

						ErrorEmptyFieldEvent(status_data_value, event_info, data);	
					}

					else if (data == "ERROR_EXPIRE_DATE") 
					{

						// Remove CSS Class
						RemoveClassEvent(status_data_value);
						ExpireDateEventNotValid(status_data_value, data);
					}

					
					else if (data == "success") 
					{	
						alert("Sukses tambah data " + title);
						$('#add_modal_event').modal("hide");
						
						// Remove CSS Class
						RemoveClassEvent(status_data_value);

						// read records again;
						readRecordsEvent();

						// clear fields from the popup
						clearRecordsEvent();
					}
					$body.removeClass("loading");
				})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

				// arrFiles = [];
				// arrUrls = [];

				function clearRecordsEvent()
				{
					document.getElementById("modalFormViewEvent").reset();
					document.getElementById("modalFormUpdateEvent").reset();
					document.getElementById("modalFormAddEvent").reset();

					$('#imgPreviewEventAdd').attr('src', "");
					$('#imgPreviewEventUpdate').attr('src', "");
					$('#imgPreviewEventView').attr('src', "");


				}

				function RemoveClassEvent(status_data) {

					if (status_data == "add") 
					{
						$("#session").removeClass('errorValidation');
						$("#event_info").removeClass('errorValidation');
						// $("#event_active_date").removeClass('errorValidation');
						$("#end_event").removeClass('errorValidation');
					}
					else
					{
						$("#update_session").removeClass('errorValidation');
						$("#update_event_info").removeClass('errorValidation');
						// $("#update_event_active_date").removeClass('errorValidation');
						$("#update_end_event").removeClass('errorValidation');
					}
				}

 //ERROR VALIDATION
 function ErrorEmptyFieldEvent(status_data, event_info, data) {

 	if (event_info == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#event_info").addClass('errorValidation');
 			$("#event_info").focus();
 		}
 		else
 		{
 			$("#update_event_info").addClass('errorValidation');
 			$("#update_event_info").focus();
 		}	
 	}

 	alert("Harap isi field yang ditandai!");

 }




 function ExpireDateEventNotValid(status_data, data) {

 	if (data == "ERROR_EXPIRE_DATE") 
 	{
 		if (status_data == "add") 
 		{
 			$("#end_event").addClass('errorValidation');
 			$("#end_event").focus();
 		}
 		else
 		{
 			$("#update_end_event").addClass('errorValidation');
 			$("#update_end_event").focus();
 		}
 		alert("Harap masukkan tanggal yang valid!");
 	}
 }

// View data by id
function ViewDataEvent(id) {
	document.getElementById("modalFormViewEvent").reset();

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_event + "readEventDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var event = JSON.parse(data);

			// Adding existing values to the modal popup fields

			(event.title) ? $("#view_title").text(event.title)  :  $("#view_title").text("-");
			(event.session) ? $("#view_session").text(event.session)  :  $("#view_session").text("-");
			(event.event_info) ? $("#view_event_info").text(event.event_info)  :  $("#view_event_info").text("-");
			(event.start_event) ? $("#view_start_event").text(event.start_event)  :  $("#view_start_event").text("-");
			(event.end_event) ? $("#view_end_event").text(event.end_event)  :  $("#view_end_event").text("-");

			(event.user_create) ? $("#view_event_user_create").text(event.user_create)  :  $("#view_event_user_create").text("-");
			(event.user_create_date) ? $("#view_event_user_create_date").text(event.user_create_date)  :  $("#view_event_user_create_date").text("-");
			(event.user_update) ? $("#view_event_user_update").text(event.user_update)  :  $("#view_event_user_update").text("-");
			(event.user_update_date) ? $("#view_event_user_update_date").text(event.user_update_date)  :  $("#view_event_user_update_date").text("-");
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_event").modal("show");
}


function DeleteEvent(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yaking ingin menghapus data Jadwal ini?");
	if (conf == true) {


		$.post(base_url_event + "deleteEvent.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus data!");
                  // reload event by using readRecords();
                  readRecordsEvent();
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
function GetEventDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	// $("#update_title").val(id);
	document.getElementById("modalFormUpdateEvent").reset();


	$.post(base_url_event + "readEventDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var event = JSON.parse(data);

			// Adding existing values to the modal popup fields

			$("#update_title").val(event.title);
			$("#update_session").val(event.session);
			$("#update_event_info").val(event.event_info);
			$("#update_start_event").val(moment(event.start_event).format("YYYY-MM-DDTkk:mm"));
			$("#update_end_event").val(moment(event.end_event).format("YYYY-MM-DDTkk:mm"));
			$("#update_event_id").val(event.id);
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_event").modal("show");
}


function UpdateEventDetails() {
	
	$body = $("body");
	$body.addClass("loading");
	var update_id = $("#update_event_id").val();
	var update_title = $("#update_title").val();
	var update_session = $("#update_session").val();
	var update_event_info = $("#update_event_info").val();
	var update_start_event = $("#update_start_event").val();
	var update_end_event = $("#update_end_event").val();


				// Update details by requesting to the server using AJAX
				$.post(base_url_event + "updateEventDetails.php", 
				{
					update_id:update_id,
					update_title: update_title,
					update_session: update_session,
					update_event_info: update_event_info,
					update_start_event: update_start_event,
					update_end_event: update_end_event,

				},
				function (data, status) {
					if(data == "ERROR_FIELD_NULL")
					{
				// Remove CSS Class
				RemoveClassEvent('');

				ErrorEmptyFieldEvent('', update_event_info, data);
			}

			else if (data == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassEvent('');
				ExpireDateEventNotValid('', data);
			}


			
			else if (data == "success")
			{	
				
				alert("Sukses ubah data " + update_title);
				// Validation Success
				// close the pop up
				$("#update_modal_event").modal("hide");
				
				// Remove CSS Class
				RemoveClassEvent('');

				// read records again;
				readRecordsEvent();



				// clear fields from the popup
				clearRecordsEvent();

			}
			$body.removeClass("loading");
		})
				.fail(function(xhr, status, error) {
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				});
				

			}

			function sortEvent(n) {
				var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
				table = document.getElementById("eventTable");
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

