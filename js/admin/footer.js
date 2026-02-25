var base_url_footer = "../function/admin/footer/";
var base_url_footer_img_app = "../img/footer/app/";
var base_url_footer_img_social = "../img/footer/social/";


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#footerSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#footerSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");

   	var keyword = $('#footerSearch').val();
   	var selectedClm = $('#footerFilter').val();
   	var dataCount = $('#footerDataCount').val();

   	$.get(base_url_footer + "readFooterRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,

   	},function(data){
   		$('.records_content').html(data);
   		$('#footerFilter').val(selectedClm);
   		$('#footerDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#footerFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");  
   	var keyword = $('#footerSearch').val();
   	var selectedClm = $('#footerFilter').val();
   	var dataCount = $('#footerDataCount').val();

   	$.get(base_url_footer + "readFooterRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,

   	},function(data){
   		$('.records_content').html(data);
   		$('#footerFilter').val(selectedClm);
   		$('#footerDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	}); 

   });

   $('#footerDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");

   	var keyword = $('#footerSearch').val();
   	var selectedClm = $('#footerFilter').val();
   	var dataCount = $('#footerDataCount').val();

   	$.get(base_url_footer + "readFooterRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,

   	},function(data){
   		$('.records_content').html(data);
   		$('#footerFilter').val(selectedClm);
   		$('#footerDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});
   });

});

$('#sort_modal_footer').on('shown.bs.modal', function () {
	$("#table_footer_order").load(base_url_footer + "readFooterOrder.php");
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

$('#footer_category').change(function()
{
	if($('#footer_category').val() == 'support')
	{
		$("#footer_image_box").hide();
	}
	else
	{
		$("#footer_image_box").show();
	}
});

$('#update_footer_category').change(function()
{
	if($('#update_footer_category').val() == 'support')
	{
		$("#update_footer_image_box").hide();
	}
	else
	{
		$("#update_footer_image_box").show();
	}
});



// Read records
function readRecordsFooter(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#footerDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_footer + "readFooterRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount :dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#footerDataCount').val(dataCount);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}



function AddRecordFooter(){
	
	$body = $("body");
	$body.addClass("loading");

	var footer_name = $("#footer_name").val();
	var form = $('#modalFormAddFooter')[0]; 
	var formData = new FormData(form);


	if(footer_category == "app")
	{
		var url_img = base_url_footer_img_app;
	}
	else if(footer_category == "social")
	{
		var url_img = base_url_footer_img_social;
	}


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
		url: base_url_footer + "addFooterRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			$body.removeClass("loading");

			if(response == "ERROR_FIELD_NULL")
			{

				RemoveClassFooter(status_data_value);

				ErrorEmptyFieldFooter(status_data_value, footer_name, footer_url);
			}

			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}



			else if (response == "success") 
			{	
				alert("Sukses tambah data " + footer_name);
				$('#add_modal_footer').modal("hide");

				// Remove CSS Class
				RemoveClassFooter(status_data_value);

				// read records again;
				readRecordsFooter();

				// clear fields from the popup
				clearRecordsFooter();

			}


			else
			{
				alert("Gagal tambah berita '"+footer_name+"'");
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	});
}

function AddRecordFooter2(){
	
	$body = $("body");
	$body.addClass("loading");

	var footer_name = $("#footer_name").val();
	var footer_category = $("#footer_category").val();
	var footer_url =  $("#footer_url").val();
	var footer_status = $("#footer_status").val();
	// var footer_active_date = $("#footer_active_date").val();
	// var footer_expire_date = $("#footer_expire_date").val();

	if(footer_category == "app")
	{
		var url_img = base_url_footer_img_app;
	}
	else if(footer_category == "social")
	{
		var url_img = base_url_footer_img_social;
	}

	

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var footer_image = null;	// ? not null footer img?
	if ($('#footer_image')[0].files.length){
		
		var footer_img_file = $('#footer_image')[0].files[0];
		arrFiles.push(footer_img_file);
		arrUrls.push(url_img);
		arrFields.push("footer_image");
	}

	var fd = new FormData();
	for (var i = 0; i < arrFiles.length; i++) {
		fd.append('arrFiles[]', arrFiles[i]);
		fd.append('arrUrls[]', arrUrls[i]);
		fd.append('arrFields[]', arrFields[i]);
	}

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
			else if(response == "big_size")
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");	
				$body.removeClass("loading");
				return;
			}
			else
			{	

				if(arrFiles.length>0){
					var footer = JSON.parse(response);
					footer_image = footer.footer_image;
				}
				
				$.post(base_url_footer + "addFooterRecord.php",  {
					footer_name: footer_name,
					footer_category: footer_category,
					footer_image: footer_image,
					footer_url: footer_url,
					footer_status: footer_status,
					// footer_active_date: footer_active_date,
					// footer_expire_date: footer_expire_date,


				}, function(data, status){
					$('#progressBar').text('');
					if(data == "ERROR_FIELD_NULL")
					{

						// Remove CSS Class
						RemoveClassFooter(status_data_value);

						ErrorEmptyFieldFooter(status_data_value, footer_name, footer_url);
					}

					// else if (data == "ERROR_EXPIRE_DATE") 
					// {

					// 	// Remove CSS Class
					// 	RemoveClassFooter(status_data_value);
					// 	ExpireDateNotValid(status_data_value, data);
					// }


					else if (data == "success") 
					{	
						alert("Sukses tambah data " + footer_name);
						$('#add_modal_footer').modal("hide");
						
						// Remove CSS Class
						RemoveClassFooter(status_data_value);

						// read records again;
						readRecordsFooter();

						// clear fields from the popup
						clearRecordsFooter();
						
					}
					$body.removeClass("loading");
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


function clearRecordsFooter()
{
	document.getElementById("modalFormViewFooter").reset();
	document.getElementById("modalFormUpdateFooter").reset();
	document.getElementById("modalFormAddFooter").reset();

	$('#imgPreviewFooterAdd').attr('src', "");
	$('#imgPreviewFooterUpdate').attr('src', "");
	$('#imgPreviewFooterView').attr('src', "");

	$("#footer_image_box").show();
}

function RemoveClassFooter(status_data) {
	
	if (status_data == "add") 
	{
		$("#footer_name").removeClass('errorValidation');
		$("#footer_url").removeClass('errorValidation');
		// $("#footer_active_date").removeClass('errorValidation');
		// $("#footer_expire_date").removeClass('errorValidation');
	}
	else
	{
		$("#update_footer_name").removeClass('errorValidation');
		$("#update_footer_url").removeClass('errorValidation');
		// $("#update_footer_active_date").removeClass('errorValidation');
		// $("#update_footer_expire_date").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldFooter(status_data, footer_name, footer_url) {

 	if (footer_name == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#footer_name").addClass('errorValidation');
 			$("#footer_name").focus();
 		}
 		else
 		{
 			$("#update_footer_name").addClass('errorValidation');
 			$("#update_footer_name").focus();
 		}	
 	}

 	if (footer_url == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#footer_url").addClass('errorValidation');
 			$("#footer_url").focus();
 		}
 		else
 		{
 			$("#update_footer_url").addClass('errorValidation');
 			$("#update_footer_url").focus();
 		}	
 	}

 	alert("Harap isi field yang ditandai !");

 }


 

 // function ExpireDateNotValid(status_data, data) {

 // 	if (data == "ERROR_EXPIRE_DATE") 
 // 	{
 // 		if (status_data == "add") 
 // 		{
 // 			$("#footer_expire_date").addClass('errorValidation');
 // 			$("#footer_expire_date").focus();
 // 		}
 // 		else
 // 		{
 // 			$("#update_footer_expire_date").addClass('errorValidation');
 // 			$("#update_footer_expire_date").focus();
 // 		}
 // 		alert("Please input correct expire date!");
 // 	}
 // }

// View data by id
function ViewDataFooter(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_footer').remove();


	$.post(base_url_footer + "readFooterDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var footer = JSON.parse(data);

			// Adding existing values to the modal popup fields

			(footer.footer_name) ? $("#view_footer_name").text(footer.footer_name)  :  $("#view_footer_name").text("-");

			(footer.footer_category) ? $("#view_footer_category").text(footer.footer_category)  :  $("#view_footer_category").text("-");
			(footer.footer_image) ? $("#view_footer_image").text(footer.footer_image)  :  $("#view_footer_image").text("-");
			(footer.footer_url) ? $("#view_footer_url").text(footer.footer_url)  :  $("#view_footer_url").text("-");
			$("#view_footer_image_box").show();

			if(footer.footer_image)
			{
				if(footer.footer_category == "app")
				{
					var img_url = base_url_footer_img_app;
				}
				else if(footer.footer_category == "social")
				{
					var img_url = base_url_footer_img_social;
				}
				$('#imgPreviewFooterView').attr('src', img_url+footer.footer_image);
			}
			
			if(footer.footer_category == "support")
			{
				$("#view_footer_image_box").hide();
			}
			if (footer.status == 0) 
			{
				var footerstatus = "Tidak Aktif";
			}
			else if (footer.status == 1) 
			{
				var footerstatus = "Aktif";
			}
			else
			{
				var footerstatus = "-";
			}
			$("#view_footer_status").text(footerstatus);

			// (footer.active_date) ? $("#view_footer_active_date").text(footer.active_date)  :  $("#view_footer_active_date").text("-");
			// (footer.expire_date) ? $("#view_footer_expire_date").text(footer.expire_date)  :  $("#view_footer_expire_date").text("-");

			(footer.user_create) ? $("#view_footer_user_create").text(footer.user_create)  :  $("#view_footer_user_create").text("-");
			(footer.user_create_date) ? $("#view_footer_user_create_date").text(footer.user_create_date)  :  $("#view_footer_user_create_date").text("-");
			(footer.user_update) ? $("#view_footer_user_update").text(footer.user_update)  :  $("#view_footer_user_update").text("-");
			(footer.user_update_date) ? $("#view_footer_user_update_date").text(footer.user_update_date)  :  $("#view_footer_user_update_date").text("-");

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_footer").modal("show");
}

// function DeleteImage(id, base_url_img, column_name, table_name, id_name) {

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




function DeleteFooter(id, category) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data footer ini?");
	if (conf == true) 
	{
		var conf2 = confirm("*)CATATAN : Data pada 'Konten website > Halaman Konten Dinamis > Footer' akan ikut terhapus. Lanjutkan?");
		if (conf2 == true) 
		{
			if(category == "app")
			{
				var img_url = base_url_footer_img_app;
				DeleteImage(id, img_url, "footer_image", "footer_feature", "footer_id");
			}
			else if(category == "social")
			{
				var img_url = base_url_footer_img_social;
				DeleteImage(id, img_url, "footer_image", "footer_feature", "footer_id");
			}



			$.post(base_url_footer + "deleteFooter.php", {
				id: id
			},
			function (data, status) {
			// if(data == "success")
			// {
				$body.removeClass("loading");
				alert("Sukses menghapus data !");
                  // reload footer by using readRecords();
                  readRecordsFooter();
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
	else
	{
		$body.removeClass("loading");
	}
}

// Read record by id
function GetFooterDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_footer_id").val(id);
	$('#update_buttons_footer').remove();

	$.post(base_url_footer + "readFooterDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var footer = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_footer_name").val(footer.footer_name);
			$("#update_footer_category").val(footer.footer_category);
			$("#current_footer_category").text(footer.footer_category);
			$("#current_footer_image").val(footer.footer_image);
			$("#update_footer_url").val(footer.footer_url);

			if(footer.footer_image)
			{
				if(footer.footer_category == "app")
				{
					var img_url = base_url_footer_img_app;
					$('#imgPreviewFooterUpdate').attr('src', img_url+footer.footer_image);
				}
				else if(footer.footer_category == "social")
				{
					var img_url = base_url_footer_img_social;
					$('#imgPreviewFooterUpdate').attr('src', img_url+footer.footer_image);
				}
				else
				{
					$("#update_footer_image_box").hide();
				}
				// $('#imgPreviewFooterUpdate').attr('src', img_url+footer.footer_image);
			}
			if(footer.footer_category == "support")
			{
				
				$("#update_footer_image_box").hide();
			}
			else
			{
				$("#update_footer_image_box").show();
			}
			
			$("#update_footer_status").val(footer.status);
			$("#update_footer_active_date").val(footer.active_date);
			$("#update_footer_expire_date").val(footer.expire_date);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});


	//  Open modal popup
	$("#update_modal_footer").modal("show");
}

function UpdateFooterDetails() {
	$body = $("body");
	$body.addClass("loading");

	var footer_name = $("#update_footer_name").val();
	var form = $('#modalFormUpdateFooter')[0]; 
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
		url: base_url_footer + "updateFooterDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			$body.removeClass("loading");
			if(response == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClassFooter('');

				ErrorEmptyFieldFooter('', update_footer_name, update_footer_url);
			}

			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassFooter('');
				ExpireDateNotValid('', response);
			}

			
			else if (response == "success")
			{	
				alert("Sukses ubah data " + footer_name);
				// Validation Success
				// close the pop up
				$("#update_modal_footer").modal("hide");
				
				// Remove CSS Class
				RemoveClassFooter('');

				// read records again;
				readRecordsFooter();



				// clear fields from the popup
				clearRecordsFooter();

			}
			
			else
			{
				alert("Gagal ubah data berita '"+footer_name+"'");
				$body.removeClass("loading");  
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	})

}

function UpdateFooterDetails2() {
	
	$body = $("body");
	$body.addClass("loading");

	var update_footer_id = $("#update_footer_id").val();
	var update_footer_name = $("#update_footer_name").val();
	var update_footer_category = $("#update_footer_category").val();
	var current_footer_category = $("#current_footer_category").text();
	var update_footer_url = $("#update_footer_url").val();
	var update_footer_status = $("#update_footer_status").val();
	// var update_footer_active_date = $("#update_footer_active_date").val();
	// var update_footer_expire_date = $("#update_footer_expire_date").val();

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	// var url_img = base_url_footer_img;


	var update_footer_image = $("#current_footer_image").text();


	if(current_footer_category == "app")
	{
		var current_url_img = base_url_footer_img_app;
	}
	else if(current_footer_category == "social")
	{
		var current_url_img = base_url_footer_img_social;
	}

	if(update_footer_category == "app")
	{
		var url_img = base_url_footer_img_app;
	}
	else if(update_footer_category == "social")
	{
		var url_img = base_url_footer_img_social;
	}



	if (document.getElementById("update_footer_image").files.length) 
	{
		DeleteImage(update_footer_id, current_url_img, "footer_image", "footer_feature", "footer_id");
		update_footer_image_file = $('#update_footer_image')[0].files[0];
		arrFiles.push(update_footer_image_file);
		arrUrls.push(url_img);
		arrFields.push("update_footer_image");
	}

	var fd = new FormData();
	for (var i = 0; i < arrFiles.length; i++) {
		fd.append('arrFiles[]', arrFiles[i]);
		fd.append('arrUrls[]', arrUrls[i]);
		fd.append('arrFields[]', arrFields[i]);
	}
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
				var footer = JSON.parse(response);
				if(footer.update_footer_image)
				{
					update_footer_image = footer.update_footer_image;
				}

			}
				// Update details by requesting to the server using AJAX
				$.post(base_url_footer + "updateFooterDetails.php", 
				{
					update_footer_id: update_footer_id,
					update_footer_name: update_footer_name,
					update_footer_category: update_footer_category,
					update_footer_image: update_footer_image,
					update_footer_url: update_footer_url,
					update_footer_status: update_footer_status,
					// update_footer_active_date: update_footer_active_date,
					// update_footer_expire_date: update_footer_expire_date,
					
					

				},
				function (data, status) {
					$('#progressBar').text('');
					if(data == "ERROR_FIELD_NULL")
					{
				// Remove CSS Class
				RemoveClassFooter('');

				ErrorEmptyFieldFooter('', update_footer_name, update_footer_url);
			}

			else if (data == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassFooter('');
				ExpireDateNotValid('', data);
			}

			
			else if (data == "success")
			{	
				alert("Sukses ubah data " + update_footer_name);
				// Validation Success
				// close the pop up
				$("#update_modal_footer").modal("hide");
				
				// Remove CSS Class
				RemoveClassFooter('');

				// read records again;
				readRecordsFooter();



				// clear fields from the popup
				clearRecordsFooter();

			}
			$body.removeClass("loading");
		})
				.fail(function(xhr, status, error) {
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				});
			},fail: function(xhr, status, error){
				alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
			}
		});
}

function sortFooter(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("footerTable");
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

