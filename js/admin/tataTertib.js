var base_url_tataTertib = "../function/admin/tata-tertib/";


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#tataTertibSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#tataTertibSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#tataTertibSearch').val();
   	var selectedClm = $('#tataTertibFilter').val();
   	var dataCount = $('#tataTertibDataCount').val();

   	$.get(base_url_tataTertib + "readTataTertibRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#tataTertibFilter').val(selectedClm);
   		$('#tataTertibDataCount').val(dataCount); 
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   $('#tataTertibFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#tataTertibSearch').val();
   	var selectedClm = $('#tataTertibFilter').val();
   	var dataCount = $('#tataTertibDataCount').val();

   	$.get(base_url_tataTertib + "readTataTertibRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#tataTertibFilter').val(selectedClm);
   		$('#tataTertibDataCount').val(dataCount); 
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });

   $('#tataTertibDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#tataTertibSearch').val();
   	var selectedClm = $('#tataTertibFilter').val();
   	var dataCount = $('#tataTertibDataCount').val();

   	$.get(base_url_tataTertib + "readTataTertibRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#tataTertibFilter').val(selectedClm);
   		$('#tataTertibDataCount').val(dataCount); 
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });



});


$('#sort_modal_tataTertib').on('shown.bs.modal', function () {
	$("#table_tataTertib_order").load(base_url_tataTertib + "readTataTertibOrder.php");
})

// function readURL(input,id){
// 	if(input.files && input.files[0]){
// 		var reader = new FileReader();

// 		reader.onload = function(e){
// 			$('#'+id).attr('src', e.target.result);
// 		}
// 		reader.readAsDataURL(input.files[0]);
// 	}
// }


// Read records
function readRecordsTataTertib(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#tataTertibDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_tataTertib + "readTataTertibRecords.php", {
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
		$('#tataTertibDataCount').val(dataCount);
		$body.removeClass("loading");
	}
	)
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}

function readRecordsTataTertib2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/modalTataTertib.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#tataTertibDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_tataTertib + "readTataTertibRecords.php", {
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
			$('#tataTertibDataCount').val(dataCount);
			$body.removeClass("loading");
		}
		)
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}

function AddRecordTataTertib(){

	$body = $("body");
	$body.addClass("loading");

	var tata_tertib_title = $("#tataTertib_title").val();
	var tata_tertib_info = CKEDITOR.instances.tataTertib_info.getData();
	var tata_tertib_file = $("#tataTertib_file").val();
	// var status = $("#tataTertib_status").val();
	// var active_date = $("#tataTertib_active_date").val();
	// var expire_date = $("#tataTertib_expire_date").val();

	$.post(base_url_tataTertib + "addTataTertibRecord.php",  {
		tata_tertib_title: tata_tertib_title,
		tata_tertib_info: tata_tertib_info,
		tata_tertib_file:tata_tertib_file,
		// status: status,
		// active_date: active_date,
		// expire_date: expire_date,


	}, function(data, status){

		if(data == "ERROR_FIELD_NULL")
		{
			// Remove CSS Class
			RemoveClassTataTertib(status_data_value);

			ErrorEmptyFieldTataTertib(status_data_value, tata_tertib_title, tata_tertib_info, data);
            $body.removeClass("loading");
		}

		// else if (data == "ERROR_EXPIRE_DATE") 
		// {
		// 	// Remove CSS Class
		// 	RemoveClassTataTertib(status_data_value);
		// 	ExpireDateNotValid(status_data_value, data);
		// }
		else if (data == "success") 
		{	
			alert("Sukses tambah data " + tata_tertib_title);
			$('#add_modal_tataTertib').modal("hide");

				// Remove CSS Class
				RemoveClassTataTertib(status_data_value);

				// read records again;
				readRecordsTataTertib();

				// clear fields from the popup
				clearRecordsTataTertib();
                $body.removeClass("loading");



			}
            else
            {
                alert("Gagal tambah data " + tata_tertib_title);
                $body.removeClass("loading");
            }
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}


function clearRecordsTataTertib()
{
	$('#buttons_tataTertib').remove();

	document.getElementById("modalFormViewTataTertib").reset();
	document.getElementById("modalFormUpdateTataTertib").reset();
	document.getElementById("modalFormAddTataTertib").reset();

	$('#imgPreviewTataTertibAdd').attr('src', "");
	$('#imgPreviewTataTertibUpdate').attr('src', "");
	$('#imgPreviewTataTertibView').attr('src', "");


	CKEDITOR.instances['tataTertib_info'].setData('');
	CKEDITOR.instances['update_tataTertib_info'].setData('');
	CKEDITOR.instances['view_tataTertib_info'].setData('');

	btnIdxAdd = 0;
	btnIdxUpdate = 0;

}

function RemoveClassTataTertib(status_data) {
	
	if (status_data == "add") 
	{
		$("#tataTertib_title").removeClass('errorValidation');
		$("#tataTertib_info_box").removeClass('errorValidation');
		$("#tataTertib_active_date").removeClass('errorValidation');
		$("#tataTertib_expire_date").removeClass('errorValidation');
	}
	else
	{
		$("#update_tataTertib_title").removeClass('errorValidation');
		$("#update_tataTertib_info_box").removeClass('errorValidation');
		$("#update_tataTertib_active_date").removeClass('errorValidation');
		$("#update_tataTertib_expire_date").removeClass('errorValidation');

	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldTataTertib(status_data, tataTertib_title, tataTertib_info, data) {

 	if (tataTertib_title == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#tataTertib_title").addClass('errorValidation');
 			$("#tataTertib_title").focus();
 		}
 		else
 		{
 			$("#update_tataTertib_title").addClass('errorValidation');
 			$("#update_tataTertib_title").focus();
 		}	
 	}

 	if (tataTertib_info == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#tataTertib_info_box").addClass('errorValidation');
 			$("#tataTertib_info_box").focus();
 		}
 		else
 		{
 			$("#update_tataTertib_info_box").addClass('errorValidation');
 			$("#update_tataTertib_info_box").focus();
 		}	
 	}
 	alert("Harap isi field yang ditandai");

 }

 // function ExpireDateNotValid(status_data, data) {

 // 	if (data == "ERROR_EXPIRE_DATE") 
 // 	{
 // 		if (status_data == "add") 
 // 		{
 // 			$("#tataTertib_expire_date").addClass('errorValidation');
 // 			$("#tataTertib_expire_date").focus();
 // 		}
 // 		else
 // 		{
 // 			$("#update_tataTertib_expire_date").addClass('errorValidation');
 // 			$("#update_tataTertib_expire_date").focus();
 // 		}
 // 		alert("Please input correct expire date!");
 // 	}
 // }

// View data by id
function ViewDataTataTertib(id) {
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_tataTertib').remove();
	$.post(base_url_tataTertib + "readTataTertibDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var tataTertib = JSON.parse(data);

			(tataTertib.tata_tertib_title) ? $("#view_tataTertib_title").text(tataTertib.tata_tertib_title)  :  $("#view_tataTertib_title").text("-");
			(tataTertib.tata_tertib_info) ? CKEDITOR.instances['view_tataTertib_info'].setData(tataTertib.tata_tertib_info)  :  CKEDITOR.instances['view_tataTertib_info'].setData("-");
			(tataTertib.file_id) ? $("#view_tataTertib_file").text(tataTertib.file_name)  :  $("#view_tataTertib_file").text("-");
			(tataTertib.user_create) ? $("#view_tataTertib_user_create").text(tataTertib.user_create)  :  $("#view_tataTertib_user_create").text("-");
			(tataTertib.user_create_date) ? $("#view_tataTertib_user_create_date").text(tataTertib.user_create_date)  :  $("#view_tataTertib_user_create_date").text("-");
			(tataTertib.user_update) ? $("#view_tataTertib_user_update").text(tataTertib.user_update)  :  $("#view_tataTertib_user_update").text("-");
			(tataTertib.user_update_date) ? $("#view_tataTertib_user_update_date").text(tataTertib.user_update_date)  :  $("#view_tataTertib_user_update_date").text("-");
			
			$body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
	//  Open modal popup
	$("#view_modal_tataTertib").modal("show");
}

function DeleteTataTertib(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yaking ingin menghapus data Tata Tertib?");
	if (conf == true) {

		$.post(base_url_tataTertib + "deleteTataTertib.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				$body.removeClass("loading");
				alert("Sukses menghapus data Tata Tertib!");
                  // reload tataTertib by using readRecords();
                  readRecordsTataTertib();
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
}

// Read record by id
function GetTataTertibDetails(id) {

    $body = $("body");
    $body.addClass("loading");

	$("#update_tataTertib_id").val(id);
	$('#update_buttons_tataTertib').remove();

	$.post(base_url_tataTertib + "readTataTertibDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var tataTertib = JSON.parse(data);
			
			$("#update_tataTertib_title").val(tataTertib.tata_tertib_title);
			CKEDITOR.instances['update_tataTertib_info'].setData(tataTertib.tata_tertib_info);
			$("#update_tataTertib_file").val(tataTertib.file_id);
            $body.removeClass("loading");
		}
		)
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

	//  Open modal popup
	$("#update_modal_tataTertib").modal("show");
}


function UpdateTataTertibDetails() {
	
	$body = $("body");
	$body.addClass("loading");

	var tata_tertib_id = $("#update_tataTertib_id").val();
	var tata_tertib_title = $("#update_tataTertib_title").val();
	var tata_tertib_info = CKEDITOR.instances.update_tataTertib_info.getData();
	var tata_tertib_file = $("#update_tataTertib_file").val();
	// var status = $("#update_tataTertib_status").val();
	// var active_date = $("#update_tataTertib_active_date").val();
	// var expire_date = $("#update_tataTertib_expire_date").val();

	$.post(base_url_tataTertib + "updateTataTertibDetails.php", 
	{
		tata_tertib_id: tata_tertib_id,
		tata_tertib_title: tata_tertib_title,
		tata_tertib_info: tata_tertib_info,
		tata_tertib_file:tata_tertib_file,
		// status:status,
		// active_date: active_date,
		// expire_date: expire_date,

	},
	function (data, status) {
		if(data == "ERROR_FIELD_NULL")
		{
				// Remove CSS Class
				RemoveClassTataTertib('');

				ErrorEmptyFieldTataTertib('', tata_tertib_title, tata_tertib_info, data);
                $body.removeClass("loading");
			}

			// else if (data == "ERROR_EXPIRE_DATE") 
			// {
			// 	// Remove CSS Class
			// 	RemoveClassTataTertib('');
			// 	ExpireDateNotValid('', data);	
			// }

			else if (data == "success")
			{	

				alert("Sukses ubah data " + tata_tertib_title);
				// Validation Sukses
				// close the pop up
				$("#update_modal_tataTertib").modal("hide");
				
				// Remove CSS Class
				RemoveClassTataTertib('');

				// read records again;
				readRecordsTataTertib();



				// clear fields from the popup
				clearRecordsTataTertib();
                $body.removeClass("loading");
			}
            else
            {
                alert("Gagal ubah data " + tata_tertib_title);
                $body.removeClass("loading");
            }
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function sortTataTertib(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("tataTertibTable");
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

