var base_url_akreditasi = "../function/admin/akreditasi/";

$('#sort_modal_akreditasi').on('shown.bs.modal', function () {
	$("#table_akreditasi_order").load(base_url_akreditasi + "readAkreditasiOrder.php");
})


// Read records
function readRecordsAkreditasi() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_akreditasi + "readAkreditasiRecords.php", {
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

function readRecordsAkreditasi2() {
	$.get("../modal/admin/modalAkreditasi.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");

		$.get(base_url_akreditasi + "readAkreditasiRecords.php", {
			revenueId: revenueId,
		},
		function (data, status) {
			$(".records_content").html(data);
			$body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}



function AddRecordAkreditasi(){

	$body = $("body");
	$body.addClass("loading");

	var akreditasi_title = $("#akreditasi_title").val();
	var akreditasi_info = CKEDITOR.instances.akreditasi_info.getData();

	$.post(base_url_akreditasi + "addAkreditasiRecord.php",  {
		akreditasi_title: akreditasi_title,
		akreditasi_info: akreditasi_info,

	}, function(data, status){

            if(data == "ERROR_FIELD_NULL")
            {
                // Remove CSS Class
                RemoveClassAkreditasi(status_data_value);

                ErrorEmptyFieldAkreditasi(status_data_value, akreditasi_title, akreditasi_info, data);
            }

            else if (data == "success") 
            {	
                alert("Sukses tambah data " + akreditasi_title);
                $('#add_modal_akreditasi').modal("hide");

                    // Remove CSS Class
                    RemoveClassAkreditasi(status_data_value);

                    // read records again;
                    readRecordsAkreditasi();

                    // clear fields from the popup
                    clearRecordsAkreditasi();
			}
            else
            {
                alert("Gagal tambah data " + akreditasi_title);
            }
            $body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
}


function clearRecordsAkreditasi()
{
	$('#buttons_akreditasi').remove();

	document.getElementById("modalFormViewAkreditasi").reset();
	document.getElementById("modalFormUpdateAkreditasi").reset();
	document.getElementById("modalFormAddAkreditasi").reset();

	$('#imgPreviewAkreditasiAdd').attr('src', "");
	$('#imgPreviewAkreditasiUpdate').attr('src', "");
	$('#imgPreviewAkreditasiView').attr('src', "");


	CKEDITOR.instances['akreditasi_info'].setData('');
	CKEDITOR.instances['update_akreditasi_info'].setData('');
	CKEDITOR.instances['view_akreditasi_info'].setData('');

	btnIdxAdd = 0;
	btnIdxUpdate = 0;

}

function RemoveClassAkreditasi(status_data) {
	
	if (status_data == "add") 
	{
		$("#akreditasi_title").removeClass('errorValidation');
		$("#akreditasi_info_box").removeClass('errorValidation');
		$("#akreditasi_active_date").removeClass('errorValidation');
		$("#akreditasi_expire_date").removeClass('errorValidation');
	}
	else
	{
		$("#update_akreditasi_title").removeClass('errorValidation');
		$("#update_akreditasi_info_box").removeClass('errorValidation');
		$("#update_akreditasi_active_date").removeClass('errorValidation');
		$("#update_akreditasi_expire_date").removeClass('errorValidation');

	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAkreditasi(status_data, akreditasi_title, akreditasi_info, data) {

 	if (akreditasi_title == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#akreditasi_title").addClass('errorValidation');
 			$("#akreditasi_title").focus();
 		}
 		else
 		{
 			$("#update_akreditasi_title").addClass('errorValidation');
 			$("#update_akreditasi_title").focus();
 		}	
 	}

 	if (akreditasi_info == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#akreditasi_info_box").addClass('errorValidation');
 			$("#akreditasi_info").focus();
 		}
 		else
 		{
 			$("#update_akreditasi_info_box").addClass('errorValidation');
 			$("#update_akreditasi_info").focus();
 		}	
 	}
 	alert("Harap isi field yang ditandai !");

 }

 function ExpireDateNotValid(status_data, data) {

 	if (data == "ERROR_EXPIRE_DATE") 
 	{
 		if (status_data == "add") 
 		{
 			$("#akreditasi_expire_date").addClass('errorValidation');
 			$("#akreditasi_expire_date").focus();
 		}
 		else
 		{
 			$("#update_akreditasi_expire_date").addClass('errorValidation');
 			$("#update_akreditasi_expire_date").focus();
 		}
 		alert("Harap masukkan tanggal yang valid !");
 	}
 }

// View data by id
function ViewDataAkreditasi(id) {

	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_akreditasi').remove();


	$.post(base_url_akreditasi + "readAkreditasiDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var akreditasi = JSON.parse(data);

			(akreditasi.akreditasi_title) ? $("#view_akreditasi_title").text(akreditasi.akreditasi_title)  :  $("#view_akreditasi_title").text("-");
			(akreditasi.akreditasi_info) ? CKEDITOR.instances['view_akreditasi_info'].setData(akreditasi.akreditasi_info)  :  CKEDITOR.instances['view_akreditasi_info'].setData("-");
			(akreditasi.user_create) ? $("#view_akreditasi_user_create").text(akreditasi.user_create)  :  $("#view_akreditasi_user_create").text("-");
			(akreditasi.user_create_date) ? $("#view_akreditasi_user_create_date").text(akreditasi.user_create_date)  :  $("#view_akreditasi_user_create_date").text("-");
			(akreditasi.user_update) ? $("#view_akreditasi_user_update").text(akreditasi.user_update)  :  $("#view_akreditasi_user_update").text("-");
			(akreditasi.user_update_date) ? $("#view_akreditasi_user_update_date").text(akreditasi.user_update_date)  :  $("#view_akreditasi_user_update_date").text("-");
			
			$body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
   
	//  Open modal popup
	$("#view_modal_akreditasi").modal("show");
}

function DeleteAkreditasi(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data ini?");
	if (conf == true) {

		$.post(base_url_akreditasi + "deleteAkreditasi.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				alert("Sukses menghapus data !");
                  // reload akreditasi by using readRecords();
                readRecordsAkreditasi();
                $body.removeClass("loading");
			  // }
			  
			});
	}
	else
	{
		$body.removeClass("loading");
	}
}

// Read record by id
function GetAkreditasiDetails(id) {

    $body = $("body");
    $body.addClass("loading");

	$("#update_akreditasi_id").val(id);
	$('#update_buttons_akreditasi').remove();

	$.post(base_url_akreditasi + "readAkreditasiDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var akreditasi = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_akreditasi_title").val(akreditasi.akreditasi_title);
			CKEDITOR.instances['update_akreditasi_info'].setData(akreditasi.akreditasi_info);
            $body.removeClass("loading");
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

	//  Open modal popup
	$("#update_modal_akreditasi").modal("show");
}


function UpdateAkreditasiDetails() {
	
	$body = $("body");
	$body.addClass("loading");

	var akreditasi_id = $("#update_akreditasi_id").val();
	var akreditasi_title = $("#update_akreditasi_title").val();
	var akreditasi_info = CKEDITOR.instances.update_akreditasi_info.getData();

	$.post(base_url_akreditasi + "updateAkreditasiDetails.php", 
	{
		akreditasi_id: akreditasi_id,
		akreditasi_title: akreditasi_title,
		akreditasi_info: akreditasi_info,

	},
	function (data, status) {
        if(data == "ERROR_FIELD_NULL")
        {
            // Remove CSS Class
            RemoveClassAkreditasi('');

            ErrorEmptyFieldAkreditasi('', akreditasi_title, akreditasi_info, data);
        }

        else if (data == "success")
        {	

            alert("Sukses ubah data " + akreditasi_title);
            // Validation Success
            // close the pop up
            $("#update_modal_akreditasi").modal("hide");
            
            // Remove CSS Class
            RemoveClassAkreditasi('');

            // read records again;
            readRecordsAkreditasi();



            // clear fields from the popup
            clearRecordsAkreditasi();

        }
        $body.removeClass("loading");
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}
