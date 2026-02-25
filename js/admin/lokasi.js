var base_url_lokasi = "../function/admin/lokasi/";
var base_url_lokasi_img = "../img/lokasi/";


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#lokasiSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#lokasiSearch').bind("enterKey",function(e){
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#lokasiSearch').val();
   	var selectedClm = $('#lokasiFilter').val();
   	var dataCount = $('#lokasiDataCount').val();

   	$.get(base_url_lokasi + "readLokasiRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#lokasiFilter').val(selectedClm);
   		$('#lokasiDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});

   });

   $('#lokasiFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#lokasiSearch').val();
   	var selectedClm = $('#lokasiFilter').val();
   	var dataCount = $('#lokasiDataCount').val();

   	$.get(base_url_lokasi + "readLokasiRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#lokasiFilter').val(selectedClm);
   		$('#lokasiDataCount').val(dataCount); 
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});

   });

   $('#lokasiDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#lokasiSearch').val();
   	var selectedClm = $('#lokasiFilter').val();
   	var dataCount = $('#lokasiDataCount').val();

   	$.get(base_url_lokasi + "readLokasiRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount
   	},function(data){
   		$('.records_content').html(data);
   		$('#lokasiFilter').val(selectedClm);
   		$('#lokasiDataCount').val(dataCount);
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


// Read records
function readRecordsLokasi(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#lokasiDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_lokasi + "readLokasiRecords.php", {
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
		$('#lokasiDataCount').val(dataCount); 
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function readRecordsLokasi2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/modalLokasi.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#lokasiDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_lokasi + "readLokasiRecords.php", {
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
			$('#lokasiDataCount').val(dataCount); 
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}

function ReloadRecordsLokasi()
{
	$body = $("body");
	$body.addClass("loading");
	revenueId = revenue_id_global;
	var keyword = $('#lokasiSearch').val();
	var selectedClm = $('#lokasiFilter').val();
	var dataCount = $('#lokasiDataCount').val();

	$.get(base_url_lokasi + "readLokasiRecords.php",{
		keyword: keyword,
		selectedClm: selectedClm,
		revenueId: revenueId,
		dataCount: dataCount
	},function(data){
		$('.records_content').html(data);
		$('#lokasiFilter').val(selectedClm);
		$('#lokasiDataCount').val(dataCount); 
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function AddRecordLokasi(){
	
	$body = $("body");
	$body.addClass("loading");

	var lokasi_name = $("#lokasi_name").val();
	var form = $('#modalFormAddLokasi')[0]; 
	var formData = new FormData(form);

	var owner = $("#lokasi_owner").val();
	var province = $("#lokasi_province").val();
	var city = $("#lokasi_city").val();
	var address = $("#lokasi_address").val();
	var phone = $("#lokasi_phone").val();
	var member_since =  $("#member_since").val();
	var status = $("#lokasi_status").val();
	var active_date = $("#lokasi_active_date").val();
	var expire_date = $("#lokasi_expire_date").val();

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
		url: base_url_lokasi + "addLokasiRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{

						// Remove CSS Class
						RemoveClassLokasi(status_data_value);
						// lokasi_owner, lokasi_name, lokasi_city, lokasi_address, lokasi_phon
						ErrorEmptyFieldLokasi(status_data_value, owner,lokasi_name,city,address,phone, response);
						$body.removeClass("loading");
					}

					else if (response == "ERROR_IMAGE_SIZE") 
					{
						alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
						$body.removeClass("loading");
					}

					else if (response == "ERROR_EXPIRE_DATE") 
					{

						// Remove CSS Class
						RemoveClassLokasi(status_data_value);
						ExpireDateNotValid(status_data_value, response);
						$body.removeClass("loading");
					}


					else if (response == "success") 
					{	
						alert("Sukses tambah data lokasi " + lokasi_name);
						$('#add_modal_lokasi').modal("hide");
						
						// Remove CSS Class
						RemoveClassLokasi(status_data_value);

						// read records again;
						// readRecordsLokasi();
						readRecordsLokasi()

						// clear fields from the popup
						clearRecordsLokasi();
						$body.removeClass("loading");
					}
					else
					{
						alert("Gagal tambah data lokasi " + lokasi_name);
						$body.removeClass("loading");
					}
				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}

			});
}

function AddRecordLokasi2(){
	
	$body = $("body");
	$body.addClass("loading");

	var owner = $("#lokasi_owner").val();
	var school_name = $("#lokasi_name").val();
	var province = $("#lokasi_province").val();
	var city = $("#lokasi_city").val();
	var address = $("#lokasi_address").val();
	var phone = $("#lokasi_phone").val();
	var member_since =  $("#member_since").val();
	var status = $("#lokasi_status").val();
	var active_date = $("#lokasi_active_date").val();
	var expire_date = $("#lokasi_expire_date").val();

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var lokasi_image = null;
	if ($('#lokasi_image')[0].files.length){
		
		var lokasi_img_file = $('#lokasi_image')[0].files[0];
		arrFiles.push(lokasi_img_file);
		arrUrls.push(base_url_lokasi_img);
		arrFields.push("lokasi_image");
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

			if(response == "no_image")
			{
				alert("Please select image file");
				$body.removeClass("loading");
				return;
			}
			else if(response == "format_failed")
			{
				alert("Unknown format image");
				$body.removeClass("loading");
				return;
			}
			if(response == "big_size")
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
				return;
			}
			else
			{	

				if(arrFiles.length>0){
					var lokasi = JSON.parse(response);
					lokasi_image = lokasi.lokasi_image;
				}

				$.post(base_url_lokasi + "addLokasiRecord.php",  {
					owner: owner,
					school_name: school_name,
					lokasi_image: lokasi_image,
					province: province,
					city: city,
					address: address,
					phone: phone,
					member_since: member_since,
					status: status,
					active_date: active_date,
					expire_date: expire_date,


				}, function(data, status){

					if(data == "ERROR_FIELD_NULL")
					{

						// Remove CSS Class
						RemoveClassLokasi(status_data_value);
						// lokasi_owner, lokasi_name, lokasi_city, lokasi_address, lokasi_phon
						ErrorEmptyFieldLokasi(status_data_value, owner,school_name,city,address,phone, data);
						$body.removeClass("loading");
					}

					else if (data == "ERROR_EXPIRE_DATE") 
					{

						// Remove CSS Class
						RemoveClassLokasi(status_data_value);
						ExpireDateNotValid(status_data_value, data);
						$body.removeClass("loading");
					}


					else if (data == "success") 
					{	
						alert("Sukses tambah data lokasi " + school_name);
						$('#add_modal_lokasi').modal("hide");
						
						// Remove CSS Class
						RemoveClassLokasi(status_data_value);

						// read records again;
						// readRecordsLokasi();
						readRecordsLokasi()

						// clear fields from the popup
						clearRecordsLokasi();
						$body.removeClass("loading");
					}
					else
					{
						alert("Gagal tambah data lokasi " + school_name);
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
	// }
	// else
	// {
	// 	alert("Please select image file");
	// }
}


function clearRecordsLokasi()
{
	document.getElementById("modalFormViewLokasi").reset();
	document.getElementById("modalFormUpdateLokasi").reset();
	document.getElementById("modalFormAddLokasi").reset();

	$('#imgPreviewLokasiAdd').attr('src', "");
	$('#imgPreviewLokasiUpdate').attr('src', "");
	$('#imgPreviewLokasiView').attr('src', "");
}

function RemoveClassLokasi(status_data) {
	
	if (status_data == "add") 
	{
		$("#lokasi_owner").removeClass('errorValidation');
		$("#lokasi_name").removeClass('errorValidation');
		$("#lokasi_city").removeClass('errorValidation');
		$("#lokasi_address").removeClass('errorValidation');
		$("#lokasi_phone").removeClass('errorValidation');
		$("#member_since").removeClass('errorValidation');
		$("#lokasi_active_date").removeClass('errorValidation');
		$("#lokasi_expire_date").removeClass('errorValidation');
	}
	else
	{
		$("#update_lokasi_owner").removeClass('errorValidation');
		$("#update_lokasi_name").removeClass('errorValidation');
		$("#update_lokasi_city").removeClass('errorValidation');
		$("#update_lokasi_address").removeClass('errorValidation');
		$("#update_lokasi_phone").removeClass('errorValidation');
		$("#update_member_since").removeClass('errorValidation');
		$("#update_lokasi_active_date").removeClass('errorValidation');
		$("#update_lokasi_expire_date").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldLokasi(status_data, lokasi_owner, lokasi_name, lokasi_city, lokasi_address, lokasi_phone) {

 	if (lokasi_phone == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#lokasi_phone").addClass('errorValidation');
 			$("#lokasi_phone").focus();
 		}
 		else
 		{
 			$("#update_lokasi_phone").addClass('errorValidation');
 			$("#update_lokasi_phone").focus();
 		}	
 	}

 	if (lokasi_address == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#lokasi_address").addClass('errorValidation');
 			$("#lokasi_address").focus();
 		}
 		else
 		{
 			$("#update_lokasi_address").addClass('errorValidation');
 			$("#update_lokasi_address").focus();
 		}	
 	}

 	if (lokasi_city == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#lokasi_city").addClass('errorValidation');
 			$("#lokasi_city").focus();
 		}
 		else
 		{
 			$("#update_lokasi_city").addClass('errorValidation');
 			$("#update_lokasi_city").focus();
 		}	
 	}



 	if (lokasi_name == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#lokasi_name").addClass('errorValidation');
 			$("#lokasi_name").focus();
 		}
 		else
 		{
 			$("#update_lokasi_name").addClass('errorValidation');
 			$("#update_lokasi_name").focus();
 		}	
 	}

 	if (lokasi_owner == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#lokasi_owner").addClass('errorValidation');
 			$("#lokasi_owner").focus();
 		}
 		else
 		{
 			$("#update_lokasi_owner").addClass('errorValidation');
 			$("#update_lokasi_owner").focus();
 		}	
 	}

 	alert("Harap isi field yang ditandai!");

 }


 

 function ExpireDateNotValid(status_data, data) {

 	if (data == "ERROR_EXPIRE_DATE") 
 	{
 		if (status_data == "add") 
 		{
 			$("#lokasi_expire_date").addClass('errorValidation');
 			$("#lokasi_expire_date").focus();
 		}
 		else
 		{
 			$("#update_lokasi_expire_date").addClass('errorValidation');
 			$("#update_lokasi_expire_date").focus();
 		}
 		alert("Harap masukkan tanggal yang valid!");
 	}
 }

// View data by id
function ViewDataLokasi(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_lokasi + "readLokasiDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var lokasi = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(lokasi.owner) ? $("#view_lokasi_owner").text(lokasi.owner)  :  $("#view_lokasi_owner").text("-");
			(lokasi.school_name) ? $("#view_lokasi_name").text(lokasi.school_name)  :  $("#view_lokasi_name").text("-");
			(lokasi.lokasi_image) ? $("#view_lokasi_image").val(lokasi.lokasi_image)  :  $("#view_lokasi_image").val("-");
			(lokasi.province) ? $("#view_lokasi_province").text(lokasi.province)  :  $("#view_lokasi_province").text("-");
			(lokasi.city) ? $("#view_lokasi_city").text(lokasi.city)  :  $("#view_lokasi_city").text("-");

			(lokasi.address) ? $("#view_lokasi_address").text(lokasi.address)  :  $("#view_lokasi_address").text("-");
			(lokasi.phone) ? $("#view_lokasi_phone").text(lokasi.phone)  :  $("#view_lokasi_phone").text("-");
			(lokasi.member_since) ? $("#view_member_since").text(lokasi.member_since)  :  $("#view_member_since").text("-");

			// $("#view_lokasi_address").text(lokasi.address);
			// $("#view_lokasi_phone").text(lokasi.phone);
			// $("#view_member_since").text(lokasi.member_since);
			if(lokasi.lokasi_image)
			{
				$('#imgPreviewLokasiView').attr('src', base_url_lokasi_img+lokasi.lokasi_image);
			}
			
			if (lokasi.status == 0) 
			{
				var lokasistatus = "Tidak Aktif";
			}
			else if (lokasi.status == 1) 
			{
				var lokasistatus = "Aktif";
			}
			else
			{
				var lokasistatus = "-";
			}
			$("#view_lokasi_status").text(lokasistatus);

			(lokasi.active_date) ? $("#view_lokasi_active_date").text(lokasi.active_date)  :  $("#view_lokasi_active_date").text("-");
			(lokasi.expire_date) ? $("#view_lokasi_expire_date").text(lokasi.expire_date)  :  $("#view_lokasi_expire_date").text("-");

			(lokasi.user_create) ? $("#view_lokasi_user_create").text(lokasi.user_create)  :  $("#view_lokasi_user_create").text("-");
			(lokasi.user_create_date) ? $("#view_lokasi_user_create_date").text(lokasi.user_create_date)  :  $("#view_lokasi_user_create_date").text("-");
			(lokasi.user_update) ? $("#view_lokasi_user_update").text(lokasi.user_update)  :  $("#view_lokasi_user_update").text("-");
			(lokasi.user_update_date) ? $("#view_lokasi_user_update_date").text(lokasi.user_update_date)  :  $("#view_lokasi_user_update_date").text("-");


			
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_lokasi").modal("show");
}

function DeleteImage(id, base_url_img, column_name, table_name, id_name) {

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

}




function DeleteLokasi(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Lokasi ini?");
	if (conf == true) {

		DeleteImage(id, base_url_lokasi_img, "lokasi_image", "lokasi", "lokasi_id");
		// DeleteImage(id, img_url, "lokasi_image", "lokasi", "lokasi_id");
		

		$.post(base_url_lokasi + "deleteLokasi.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus data!");
                  // reload lokasi by using readRecords();
                //   readRecordsLokasi();
                readRecordsLokasi()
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
function GetLokasiDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_lokasi_id").val(id);
	$('#update_buttons_lokasi').remove();

	$.post(base_url_lokasi + "readLokasiDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var lokasi = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_lokasi_owner").val(lokasi.owner);
			$("#update_lokasi_name").val(lokasi.school_name);
			$("#current_lokasi_image").val(lokasi.lokasi_image);
			$("#current_lokasi_image2").val(lokasi.lokasi_image);
			$("#update_lokasi_province").val(lokasi.province);
			$("#update_lokasi_city").val(lokasi.city);
			$("#update_lokasi_address").val(lokasi.address);
			$("#update_lokasi_phone").val(lokasi.phone);
			$("#update_member_since").val(lokasi.member_since);
			if(lokasi.lokasi_image)
			{
				$('#imgPreviewLokasiUpdate').attr('src', base_url_lokasi_img+lokasi.lokasi_image);
			}
			
			$("#update_lokasi_status").val(lokasi.status);
			$("#update_lokasi_active_date").val(lokasi.active_date);
			$("#update_lokasi_expire_date").val(lokasi.expire_date);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_lokasi").modal("show");
}

function UpdateLokasiDetails() {
	$body = $("body");
	$body.addClass("loading");

	var lokasi_name = $("#update_lokasi_name").val();
	var form = $('#modalFormUpdateLokasi')[0]; 
	var formData = new FormData(form);

	var lokasi_id = $("#update_lokasi_id").val();
	var owner = $("#update_lokasi_owner").val();
	var province = $("#update_lokasi_province").val();
	var city = $("#update_lokasi_city").val();
	var address = $("#update_lokasi_address").val();
	var phone = $("#update_lokasi_phone").val();
	var member_since =  $("#update_member_since").val();
	var status = $("#update_lokasi_status").val();
	var active_date = $("#update_lokasi_active_date").val();
	var expire_date = $("#update_lokasi_expire_date").val();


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
		url: base_url_lokasi + "updateLokasiDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClassLokasi('');

				ErrorEmptyFieldLokasi('', owner,lokasi_name,city,address,phone, response);
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassLokasi('');
				ExpireDateNotValid('', response);
				$body.removeClass("loading");
			}

			
			else if (response == "success")
			{	
				alert("Sukses ubah data " + lokasi_name);
				// Validation Sukses
				// close the pop up
				$("#update_modal_lokasi").modal("hide");
				
				// Remove CSS Class
				RemoveClassLokasi('');

				// read records again;
				// readRecordsLokasi();
				readRecordsLokasi()



				// clear fields from the popup
				clearRecordsLokasi();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + lokasi_name);
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}


function UpdateLokasiDetails2() {
	
	$body = $("body");
	$body.addClass("loading");

	var lokasi_id = $("#update_lokasi_id").val();
	var owner = $("#update_lokasi_owner").val();
	var school_name = $("#update_lokasi_name").val();
	var province = $("#update_lokasi_province").val();
	var city = $("#update_lokasi_city").val();
	var address = $("#update_lokasi_address").val();
	var phone = $("#update_lokasi_phone").val();
	var member_since =  $("#update_member_since").val();
	var status = $("#update_lokasi_status").val();
	var active_date = $("#update_lokasi_active_date").val();
	var expire_date = $("#update_lokasi_expire_date").val();

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var lokasi_image = $("#current_lokasi_image").text();

	if (document.getElementById("update_lokasi_image").files.length) 
	{
		DeleteImage(lokasi_id, base_url_lokasi_img, "lokasi_image", "lokasi", "lokasi_id");
		update_lokasi_image_file = $('#update_lokasi_image')[0].files[0];
		arrFiles.push(update_lokasi_image_file);
		arrUrls.push(base_url_lokasi_img);
		arrFields.push("update_lokasi_image");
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
			if(arrFiles.length>0){
				var lokasi = JSON.parse(response);
				if(lokasi.update_lokasi_image)
				{
					lokasi_image = lokasi.update_lokasi_image;
				}

			}
				// Update details by requesting to the server using AJAX
				$.post(base_url_lokasi + "updateLokasiDetails.php", 
				{
					lokasi_id:lokasi_id,
					owner: owner,
					school_name: school_name,
					lokasi_image: lokasi_image,
					province: province,
					city: city,
					address: address,
					phone: phone,
					member_since: member_since,
					status: status,
					active_date: active_date,
					expire_date: expire_date,

				},
				function (data, status) {
					if(data == "ERROR_FIELD_NULL")
					{
				// Remove CSS Class
				RemoveClassLokasi('');

				ErrorEmptyFieldLokasi('', owner,school_name,city,address,phone, data);
				$body.removeClass("loading");
			}

			else if (data == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassLokasi('');
				ExpireDateNotValid('', data);
				$body.removeClass("loading");
			}

			
			else if (data == "success")
			{	
				alert("Sukses ubah data " + school_name);
				// Validation Sukses
				// close the pop up
				$("#update_modal_lokasi").modal("hide");
				
				// Remove CSS Class
				RemoveClassLokasi('');

				// read records again;
				// readRecordsLokasi();
				readRecordsLokasi()



				// clear fields from the popup
				clearRecordsLokasi();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + school_name);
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

function sortLokasi(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("lokasiTable");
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

