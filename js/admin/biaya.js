var base_url_biaya = "../function/admin/biaya/";
var base_url_biaya_img = "../img/pricing/";



// SEARCH - FILTER
$(document).ready(function()
{ 

   // Press Enter
   $('#biayaSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#biayaSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#biayaSearch').val();
   	var selectedClm = $('#biayaFilter').val();
   	var dataCount = $('#biayaDataCount').val();

   	$.get(base_url_biaya + "readBiayaRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#biayaFilter').val(selectedClm);
   		$('#biayaDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#biayaFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#biayaSearch').val();
   	var selectedClm = $('#biayaFilter').val();
   	var dataCount = $('#biayaDataCount').val();

   	$.get(base_url_biaya + "readBiayaRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#biayaFilter').val(selectedClm);
   		$('#biayaDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

   $('#biayaDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#biayaSearch').val();
   	var selectedClm = $('#biayaFilter').val();
   	var dataCount = $('#biayaDataCount').val();

   	$.get(base_url_biaya + "readBiayaRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#biayaFilter').val(selectedClm);
   		$('#biayaDataCount').val(dataCount);
   		$body.removeClass("loading"); 
   	});

   });

});


$('#sort_modal_biaya').on('shown.bs.modal', function () {
	$("#table_biaya_order").load(base_url_biaya + "readBiayaOrder.php");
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
function readRecordsBiaya(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	
	$body = $("body");
	$body.addClass("loading");


	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#biayaDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_biaya + "readBiayaRecords.php", {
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
		$('#biayaDataCount').val(dataCount); 
		$body.removeClass("loading");
	}
	)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});


}

function readRecordsBiaya2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	
	$body = $("body");
	$body.addClass("loading");

	$.get("../modal/admin/modalBiaya.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#biayaDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_biaya + "readBiayaRecords.php", {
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
			$('#biayaDataCount').val(dataCount); 
			$body.removeClass("loading");
		}
		)
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}


function AddRecordBiaya()
{
	$body = $("body");
	$body.addClass("loading");


	// var item_name = $("#biaya_name").val();
	// var item_category = $("#biaya_category").val();
	var form = $('#modalFormAddBiaya')[0]; 
	var formData = new FormData(form);

   // var biaya_info = CKEDITOR.instances.biaya_info.getData();
   // formData.append("biaya_info", biaya_info);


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
   	url: base_url_biaya + "addBiayaRecord.php",
   	method: 'POST',
   	data: formData,
   	contentType: false,
   	processData: false,
   	success: function(response){
   		$('#progressBar').text('');
   		if(response == "ERROR_FIELD_NULL")
   		{
            // Remove CSS Class
            RemoveClassBiaya(status_data_value);
            ErrorEmptyFieldBiaya(status_data_value);
            $body.removeClass("loading");
        }
        else if (response == "ERROR_IMAGE_SIZE") 
        {
        	alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
        	$body.removeClass("loading");
        }
        else if(response == "ERROR_EXPIRE_DATE")
        {
            // Remove CSS Class
            RemoveClassBiaya(status_data_value);
            BiayaExpireDateNotValid(status_data_value);
            $body.removeClass("loading");
        }
        else if (response == "success")
        {  

        	alert("Sukses tambah data biaya");

            // close the pop up
            $("#add_modal_biaya").modal("hide");
            
            // Remove CSS Class
            RemoveClassBiaya(status_data_value);

            // read records again;
            readRecordsBiaya();

            // clear fields from the popup
            clearRecordsBiaya();
            $body.removeClass("loading");
        }
        else
        {
        	alert("Gagal tambah data biaya");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}

function AddRecordBiaya2(){
	
	
	$body = $("body");
	$body.addClass("loading");


	// (validation later)
	if ($('#biaya_image')[0].files.length) 
	{
		var biaya_category = $("#biaya_category").val();
		var biaya_img = $('#biaya_image')[0].files[0];

		var url_img = base_url_biaya_img;


		var fd = new FormData();
		var arrFiles = [biaya_img];
		var arrUrls = [url_img];
		var arrFields = ["biaya_image"];
		for (var i = 0; i < arrFiles.length; i++) {
			fd.append('arrFiles[]', arrFiles[i]);
			fd.append('arrUrls[]', arrUrls[i]);
			fd.append('arrFields[]', arrFields[i]);
		}

		$.ajax({
			url: base_url_function + "imgUpload.php",
			type: 'post',
			data: fd,
			contentType: false,
			processData: false,
			success: function(response){
				if(response == "no_image")
				{
					alert("Please select image file");r
					return;
				}
				else if(response == "format_failed")
				{
					alert("Unknown format image");
					return;
				}
				else if(response == "big_size")
				{
					alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
					$body.removeClass("loading");
					return;
				}
				else
				{

					var biaya = JSON.parse(response);
					
					var biaya_image = biaya.biaya_image;
					var biaya_status = $("#biaya_status").val();
					var biaya_active_date = $("#biaya_active_date").val();
					var biaya_expire_date = $("#biaya_expire_date").val();


					$.post(base_url_biaya + "addBiayaRecord.php",  {
						biaya_category: biaya_category,
						biaya_image: biaya_image,
						biaya_status: biaya_status,
						biaya_active_date: biaya_active_date,
						biaya_expire_date: biaya_expire_date,


					}, function(data, status){
						if(data == "ERROR_FIELD_NULL")
						{
                            // Remove CSS Class
                            RemoveClassBiaya(status_data_value);

                            ErrorEmptyFieldBiaya(status_data_value);
                            $body.removeClass("loading");
                        }

                        else if (data == "ERROR_EXPIRE_DATE") 
                        {

                            // Remove CSS Class
                            RemoveClassBiaya(status_data_value);
                            BiayaExpireDateNotValid(status_data_value);
                            $body.removeClass("loading");
                        }

                        
                        else if (data == "success") 
                        {	
                        	alert("Sukses tambah data " + biaya_category);
                        	$('#add_modal_biaya').modal("hide");

                            // Remove CSS Class
                            RemoveClassBiaya(status_data_value);

                            // read records again;
                            readRecordsBiaya();

                            // clear fields from the popup
                            clearRecordsBiaya();
                            $body.removeClass("loading");
                        }
                        else
                        {
                        	alert("Gagal tambah data " + biaya_category);
                        	$body.removeClass("loading"); 
                        }
                    })
					.fail(function(xhr, status, error) {
						alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
					});
				}
			// 	$('#modals').load('index.php #modals');
   // $('.modal-backdrop').remove();
				// arrFiles = [];
				// arrUrls = [];
			},fail: function(xhr, status, error){
				alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
			}
		});
		
	}
	else
	{
		alert("Please select image file");
	}
}


function clearRecordsBiaya()
{
	document.getElementById("modalFormViewBiaya").reset();
	document.getElementById("modalFormUpdateBiaya").reset();
	document.getElementById("modalFormAddBiaya").reset();

	$('#biaya_image_img').attr('src', "");
	$('#biaya_cover_img').attr('src', "");

	$('#update_biaya_image_img').attr('src', "");
	$('#update_biaya_image_img_new').attr('src', "");
	$('#update_biaya_cover_img').attr('src', "");
	$('#update_biaya_cover_img_new').attr('src', "");


	$('#view_biaya_image_img').attr('src', "");
	$('#view_biaya_cover_img').attr('src', "");



}

function RemoveClassBiaya(status_data) {
	
	if (status_data == "add") 
	{
		$("#biaya_category").removeClass('errorValidation');
		// $("#biaya_file").removeClass('errorValidation');
		$("#biaya_active_date").removeClass('errorValidation');
		$("#biaya_expire_date").removeClass('errorValidation');
		$("#biaya_image_box").removeClass('errorValidation');
		$("#biaya_cover_box").removeClass('errorValidation');
	}
	else
	{
		$("#update_biaya_category").removeClass('errorValidation');
		// $("#update_biaya_file").removeClass('errorValidation');
		$("#update_biaya_active_date").removeClass('errorValidation');
		$("#update_biaya_expire_date").removeClass('errorValidation');
		$("#update_biaya_image_box").removeClass('errorValidation');
		$("#update_biaya_cover_box").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldBiaya(status_data) {
 	// if(status_data == "add")
 	// {
 	// 	if ($("#biaya_file").val() == "") 
 	// 	{
 	// 		$("#biaya_file").addClass('errorValidation');
 	// 		$("#biaya_file").focus();
 	// 	}
 	// }
 	// else
 	// {
 	// 	if ($("#update_biaya_file").val() == "") 
 	// 	{
 	// 		$("#update_biaya_file").addClass('errorValidation');
 	// 		$("#update_biaya_file").focus();
 	// 	}
 	// }	

 	if(status_data == "add")
 	{
 		if ($("#biaya_category").val() == "") 
 		{
 			$("#biaya_category").addClass('errorValidation');
 			$("#biaya_category").focus();
 		}
 		if( document.getElementById("biaya_image").files.length == 0 )
 		{
 			$("#biaya_image_box").addClass('errorValidation');
 			$("#biaya_image_box").focus();
 		}
 		if( document.getElementById("biaya_cover").files.length == 0 )
 		{
 			$("#biaya_cover_box").addClass('errorValidation');
 			$("#biaya_cover_box").focus();
 		}
 		$("#biaya_image").addClass('errorValidation');
 	}
 	else
 	{
 		if ($("#biaya_category").val() == "") 
 		{
 			$("#update_biaya_category").addClass('errorValidation');
 			$("#update_biaya_category").focus();
 		}
 		// if( document.getElementById("update_biaya_image").files.length == 0 )
 		// {
 		// 	$("#update_biaya_image_box").addClass('errorValidation');
 		// 	$("#update_biaya_image_box").focus();
 		// }
 		// if( document.getElementById("update_biaya_cover").files.length == 0 )
 		// {
 		// 	$("#update_biaya_cover_box").addClass('errorValidation');
 		// 	$("#update_biaya_cover_box").focus();
 		// }
 	}

 	alert("Harap isi field yang ditandai!");

 }




 function BiayaExpireDateNotValid(status_data) {

 	if (status_data == "add") 
 	{
 		$("#biaya_expire_date").addClass('errorValidation');
 		$("#biaya_expire_date").focus();
 	}
 	else
 	{
 		$("#update_biaya_expire_date").addClass('errorValidation');
 		$("#update_biaya_expire_date").focus();
 	}
 	alert("Harap masukkan tanggal yang valid!");
 	
 }

// View data by id
function ViewDataBiaya(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_biaya + "readBiayaDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var biaya = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(biaya.biaya_category) ? $("#view_biaya_category").text(biaya.biaya_category)  :  $("#view_biaya_category").text("-");
			(biaya.file_id) ? $("#view_biaya_file").text(biaya.file_name)  :  $("#view_biaya_file").text("-");
			// (biaya.biaya_image) ? $("#view_biaya_category").text(biaya.biaya_image)  :  $("#view_biaya_image").text("-");
			
			if (biaya.status == 0) 
			{
				var biayastatus = "Tidak Aktif";
			}
			else if (biaya.status == 1) 
			{
				var biayastatus = "Aktif";
			}
			else
			{
				var biayastatus = "-";
			}
			$("#view_biaya_status").text(biayastatus);

			(biaya.active_date) ? $("#view_biaya_active_date").text(biaya.active_date)  :  $("#view_biaya_active_date").text("-");
			(biaya.expire_date) ? $("#view_biaya_expire_date").text(biaya.expire_date)  :  $("#view_biaya_expire_date").text("-");

			(biaya.user_create) ? $("#view_biaya_user_create").text(biaya.user_create)  :  $("#view_biaya_user_create").text("-");
			(biaya.user_create_date) ? $("#view_biaya_user_create_date").text(biaya.user_create_date)  :  $("#view_biaya_user_create_date").text("-");
			(biaya.user_update) ? $("#view_biaya_user_update").text(biaya.user_update)  :  $("#view_biaya_user_update").text("-");
			(biaya.user_update_date) ? $("#view_biaya_user_update_date").text(biaya.user_update_date)  :  $("#view_biaya_user_update_date").text("-");


			if(biaya.biaya_image)
			{
				 $("#view_biaya_image").val(biaya.biaya_image);
				$('#view_biaya_image_img').attr('src', base_url_biaya_img+biaya.biaya_image);
			}
			else
			{
				$("#view_biaya_image").val("-");
			}

			if(biaya.biaya_cover)
			{
				$('#view_biaya_cover_img').attr('src', base_url_biaya_img+biaya.biaya_cover);
				$("#view_biaya_cover").val(biaya.biaya_cover);
			}
			else
			{
				$("#view_biaya_cover").val("-");
			}
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_biaya").modal("show");
}

// function DeleteImageBiaya(id, base_url_img, column_name, table_name, id_name) {

// 	$.post(base_url_function + "imgUnlink.php", {
// 		id: id,
// 		base_url_img: base_url_img,
// 		column_name: column_name,
// 		table_name: table_name,
// 		id_name: id_name
// 	},
// 	function (data) {
// 	}
// 	);

// }

function DeleteImageBiaya(id, base_url_img, column_name, table_name, id_name) {

	$.post(base_url_function + "imgUnlink.php", {
		id: id,
		base_url_img: base_url_img,
		column_name: column_name,
		table_name: table_name,
		id_name: id_name
	},
	function (data) {
	}
	);
	return true;
}


function DeleteBiaya(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Biaya ini?");
	if (conf == true) {
		DeleteImageBiaya(id, base_url_biaya_img, "biaya_image", "biaya", "biaya_id");
		DeleteImageBiaya(id, base_url_biaya_img, "biaya_cover", "biaya", "biaya_id");
		$.post(base_url_biaya + "deleteBiaya.php", {
			id: id
		},
		function (data, status) {
			if(status == "success")
			{

				alert("Sukses menghapus data biaya!");
                  // reload biaya by using readRecords();
                  readRecordsBiaya();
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
function GetBiayaDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	// $("#update_biaya_id").val(id);

	$.post(base_url_biaya + "readBiayaDetails.php",
	{
		id:id
	},
	function (data, status) {


			// Parse json data
			var biaya = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_biaya_id").val(biaya.biaya_id);
			$("#update_biaya_category").val(biaya.biaya_category);
			$("#update_biaya_file").val(biaya.file_id);
			$("#current_biaya_image").text(biaya.biaya_image);
			$("#current_biaya_cover").text(biaya.biaya_cover);
			$("#update_biaya_status").val(biaya.status);
			$("#update_biaya_active_date").val(biaya.active_date);
			$("#update_biaya_expire_date").val(biaya.expire_date);

			if(biaya.biaya_image)
				$('#update_biaya_image_img').attr('src', base_url_biaya_img+biaya.biaya_image);

			if(biaya.biaya_cover)
				$('#update_biaya_cover_img').attr('src', base_url_biaya_img+biaya.biaya_cover);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_biaya").modal("show");
}


function UpdateBiayaDetails() {

	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateBiaya')[0]; 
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
		url: base_url_biaya + "updateBiayaDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassBiaya('');
            ErrorEmptyFieldBiaya('');
            $body.removeClass("loading");
        }
        else if (response == "ERROR_IMAGE_SIZE") 
        {
        	alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
        	$body.removeClass("loading");
        }
        else if(response == "ERROR_EXPIRE_DATE")
        {
            // Remove CSS Class
            RemoveClassBiaya('');
            ErrorDateBiaya('');
            $body.removeClass("loading");
        }
        else if (response == "success")
        {  

        	alert("Sukses ubah data biaya");

            // close the pop up
            $("#update_modal_biaya").modal("hide");
            
            // Remove CSS Class
            RemoveClassBiaya('');

            // read records again;
            readRecordsBiaya();

            // clear fields from the popup
            clearRecordsBiaya();
            $body.removeClass("loading");

        }
        else
        {
        	alert("Gagal ubah data biaya");
        	$body.removeClass("loading");
        }
    },fail: function(xhr, status, error){
    	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
});
}

function UpdateBiayaDetails2() {
	
	$body = $("body");
	$body.addClass("loading");

	var update_biaya_id = $("#update_biaya_id").val();
	var update_biaya_category = $("#update_biaya_category").val();
	var update_biaya_file = $("#update_biaya_file").val();
	var update_biaya_status = $("#update_biaya_status").val();
	var update_biaya_active_date = $("#update_biaya_active_date").val();
	var update_biaya_expire_date = $("#update_biaya_expire_date").val();


	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var url_img = base_url_biaya_img;

	var update_biaya_image = $("#current_biaya_image").text();


	if (document.getElementById("update_biaya_image").files.length) 
	{
		DeleteImageBiaya(update_biaya_id, base_url_biaya_img, "biaya_image", "biaya", "biaya_id");
		update_biaya_image_file = $('#update_biaya_image')[0].files[0];
		arrFiles.push(update_biaya_image_file);
		arrUrls.push(url_img);
		arrFields.push("update_biaya_image");
	}

	var fd = new FormData();
	for (var i = 0; i < arrFiles.length; i++) {
		fd.append('arrFiles[]', arrFiles[i]);
		fd.append('arrUrls[]', arrUrls[i]);
		fd.append('arrFields[]', arrFields[i]);
	}
	$.ajax({
		url: base_url_function + "imgUpload.php",
		type: 'post',
		data: fd,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "big_size")
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
				return;
			}
				// var image_file = response.replace(/\s+/g, '');
				// var update_biaya_image = image_file;
				
				if(arrFiles.length>0){
					var biaya = JSON.parse(response);
				// var biaya_category = $("#biaya_category").val();
				if(biaya.update_biaya_image != null)
				{
					update_biaya_image = biaya.update_biaya_image;
				}
				
			}
				// Update details by requesting to the server using AJAX
				$.post(base_url_biaya + "updateBiayaDetails.php", 
				{
					update_biaya_id: update_biaya_id,
					update_biaya_category: update_biaya_category,
					update_biaya_file:update_biaya_file,
					update_biaya_status: update_biaya_status,
					update_biaya_active_date: update_biaya_active_date,
					update_biaya_expire_date: update_biaya_expire_date,

					update_biaya_image: update_biaya_image,

				},
				function (data, status) {
					if(data == "ERROR_FIELD_NULL")
					{
                        // Remove CSS Class
                        RemoveClassBiaya('');

                        ErrorEmptyFieldBiaya('', update_biaya_category, data);
                        $body.removeClass("loading");
                    }

                    else if (data == "ERROR_EXPIRE_DATE") 
                    {
                        // Remove CSS Class
                        RemoveClassBiaya('');
                        BiayaExpireDateNotValid('', data);
                        $body.removeClass("loading");
                    }

                    else if (data == "success")
                    {	

                    	alert("Sukses ubah data " + update_biaya_category);
                        // Validation Success
                        // close the pop up
                        $("#update_modal_biaya").modal("hide");
                        
                        // Remove CSS Class
                        RemoveClassBiaya('');

                        // read records again;
                        readRecordsBiaya();



                        // clear fields from the popup
                        clearRecordsBiaya();
                        $body.removeClass("loading");
                    }
                    else
                    {
                    	alert("Gagal ubah data " + update_biaya_category);
                    	$body.removeClass("loading");
                    }
                })
				.fail(function(xhr, status, error) {
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				});
			},fail: function(xhr, status, error){
				alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
			}
		});
}

function sortBiaya(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("biayaTable");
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

