var base_url_revenue = "../function/revenue/";
var base_url_revenue_img = "../img/revenue/";
var revenue_id_global;

// SEARCH - FILTER
$(document).ready(function()
{ 
   $('#revenue_button').change(function()
   {
   	if($('#revenue_button').val() == 0) {
   		$(".toggle-button-status").hide();
   	} else if($('#revenue_button').val() == 1) {       
   		$(".toggle-button-status").show();
   	}
   });

   $('#update_revenue_button').change(function()
   {
   	if($('#update_revenue_button').val() == 0) {
   		$(".toggle-button-status").hide();
   	} else if($('#update_revenue_button').val() == 1){       
   		$(".toggle-button-status").show();
   	}
   });
});

$('#update_modal_revenue').on('hidden.bs.modal', function () {
	clearRecordsRevenue();
	RemoveClassRevenue();
})

$('#view_modal_revenue').on('hidden.bs.modal', function () {
	clearRecordsRevenue();
	RemoveClassRevenue();
})

$('#sort_modal_revenue').on('hidden.bs.modal', function () {
	readRecordsRevenue();
})

$('#sort_modal_revenue').on('shown.bs.modal', function () {
	$("#table_revenue_order").load(base_url_revenue + "readRevenueOrder.php");
})

function ChangeColor(revenue_id)
{
	revenue_id_global = revenue_id;
}

function readColor(input,id){
	var colorHexValue = input.value;
	$('#'+id).val(colorHexValue);
}

function setButtonRevenue(idx){
	if(idx == 0) {
		$(".toggle-button-status").hide();
		$('#revenue_button').val(0);

	} else if(idx == 1){       
		$(".toggle-button-status").show();
		$('#revenue_button').val(1);
	}
}

// Read records
function readRecordsRevenue() {
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_revenue + "readRevenueRecords.php", {
	},
	function (data, status) {
		$(".records_content").html(data);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function readRecordsRevenue2() {
	$.post("../modal/admin/modalRevenue.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		$body = $("body");
		$body.addClass("loading");

		$.get(base_url_revenue + "readRevenueRecords.php", {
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
	)
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function AddRecordRevenue()
{
	$body = $("body");
	$body.addClass("loading");

	var revenue_name = $("#revenue_name").val();
	var form = $('#modalFormAddRevenue')[0]; 
	var formData = new FormData(form);

	var revenue_title_color = $("#revenue_title_color").val();
	var revenue_paragraph_color = $("#revenue_paragraph_color").val();
	var revenue_button_background_color = $("#revenue_button_background_color").val();
	var revenue_button_font_color= $("#revenue_button_font_color").val();
	var revenue_info = CKEDITOR.instances.revenue_info.getData();

	formData.append("revenue_info", revenue_info);
	formData.append("revenue_title_color", revenue_title_color);
	formData.append("revenue_paragraph_color", revenue_paragraph_color);
	formData.append("revenue_button_background_color", revenue_button_background_color);
	formData.append("revenue_button_font_color", revenue_button_font_color);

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
		url: base_url_revenue + "addRevenueRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{

				// Remove CSS Class
				RemoveClassRevenue(status_data_value);
				ErrorEmptyFieldRevenue(status_data_value);
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_NULL") 
			{

				// Remove CSS Class
				RemoveClassRevenue(status_data_value);
				$(".revenue_image_box").addClass('errorValidation');
				alert("Harap pilih gambar untuk field yang ditandai");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_IMAGE_SIZE") 
			{

				// Remove CSS Class
				RemoveClassRevenue(status_data_value);
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "ERROR_EXPIRE_DATE") 
			{

				// Remove CSS Class
				RemoveClassRevenue(status_data_value);
				ExpireDateNotValid(status_data_value);
				$body.removeClass("loading");
			}

			else if(response == "ERROR_COLOR_FORMAT")
			{
				RemoveClassRevenue(status_data_value);
				alert("Format color tidak mendukung");
				ColorFormatNotValid(status_data_value);
				$body.removeClass("loading");
			}

			else if (response == "success") 
			{	
				alert("Sukses tambah data " + revenue_name);
				$('#add_modal_revenue').modal("hide");

				// Remove CSS Class
				RemoveClassRevenue(status_data_value);

				// read records again;
				// readRecordsRevenue();
				readRecordsRevenue();

				// clear fields from the popup
				clearRecordsRevenue();
				$body.removeClass("loading");
			}
			else
			{
				alert("Gagal tambah data " + revenue_name);
				$body.removeClass("loading");
			}
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

	});
}

function clearRecordsRevenue()
{
	document.getElementById("modalFormViewRevenue").reset();
	document.getElementById("modalFormUpdateRevenue").reset();
	document.getElementById("modalFormAddRevenue").reset();

	CKEDITOR.instances['view_revenue_info'].setData('');
	CKEDITOR.instances['update_revenue_info'].setData('');
	CKEDITOR.instances['revenue_info'].setData('');

	$('#imgPreviewRevenueAdd').attr('src', "");
	$('#imgPreviewRevenueUpdate').attr('src', "");
	$('#imgPreviewRevenueView').attr('src', "");

	$('#imgBgPreviewRevenueAdd').attr('src', "");
	$('#imgBgPreviewRevenueUpdate').attr('src', "");
	$('#imgBgPreviewRevenueView').attr('src', "");

	$('#imgBgMainPreviewRevenueAdd').attr('src', "");
	$('#imgBgMainPreviewRevenueUpdate').attr('src', "");
	$('#imgBgMainPreviewRevenueView').attr('src', "");

	$('#imgBgSidePreviewRevenueAdd').attr('src', "");
	$('#imgBgSidePreviewRevenueUpdate').attr('src', "");
	$('#imgBgSidePreviewRevenueView').attr('src', "");

}

function RemoveClassRevenue(status_data) {

	$(".revenue_image_box").removeClass('errorValidation');

	$("#revenue_name").removeClass('errorValidation');
	// $("#revenue_url").removeClass('errorValidation');
	$("#revenue_info_box").removeClass('errorValidation');
	$("#revenue_expire_date").removeClass('errorValidation');
	$("#revenue_title_color_picker").removeClass('errorValidation');
	$("#revenue_title_color").removeClass('errorValidation');
	$("#revenue_paragraph_color_picker").removeClass('errorValidation');
	$("#revenue_paragraph_color").removeClass('errorValidation');
	$("#revenue_button_background_color_picker").removeClass('errorValidation');
	$("#revenue_button_background_color").removeClass('errorValidation');
	$("#revenue_button_font_color_picker").removeClass('errorValidation');
	$("#revenue_button_font_color").removeClass('errorValidation');

	$("#update_revenue_name").removeClass('errorValidation');
	$("#update_revenue_info_box").removeClass('errorValidation');
	$("#update_revenue_expire_date").removeClass('errorValidation');
	$("#update_revenue_title_color_picker").removeClass('errorValidation');
	$("#update_revenue_title_color").removeClass('errorValidation');
	$("#update_revenue_paragraph_color_picker").removeClass('errorValidation');
	$("#update_revenue_paragraph_color").removeClass('errorValidation');
	$("#update_revenue_button_background_color_picker").removeClass('errorValidation');
	$("#update_revenue_button_background_color").removeClass('errorValidation');

	$("#update_revenue_button_font_color_picker").removeClass('errorValidation');
	$("#update_revenue_button_font_color").removeClass('errorValidation');

	
}

 //ERROR VALIDATION
 function ErrorEmptyFieldRevenue(status_data) {

 	if(status_data == "add")
 	{	

 		if($("#revenue_image_bg_side").val() == "")
 		{
 			$("#revenue_image_bg_main_box").addClass('errorValidation');
 			$("#revenue_image_bg_main_box").focus();
 		}
 		if($("#revenue_image_bg_main").val() == "")
 		{
 			$("#revenue_image_bg_main_box").addClass('errorValidation');
 			$("#revenue_image_bg_main_box").focus();
 		}
 		if($("#revenue_background_image").val() == "")
 		{
 			$("#revenue_background_image_box").addClass('errorValidation');
 			$("#revenue_background_image_box").focus();
 		}
 		if($("#revenue_paragraph_color").val() == "")
 		{
 			$("#revenue_paragraph_color").addClass('errorValidation');
 			$("#revenue_paragraph_color").focus();
 		}
 		if($("#revenue_title_color").val() == "")
 		{
 			$("#revenue_title_color").addClass('errorValidation');
 			$("#revenue_title_color").focus();
 		}
 		if($("#revenue_expire_date").val() == "")
 		{
 			$("#revenue_expire_date").addClass('errorValidation');
 			$("#revenue_expire_date").focus();
 		}
 		if (CKEDITOR.instances.revenue_info.getData() == "") 
 		{
 			$("#revenue_info_box").addClass('errorValidation');
 			$("#revenue_info_box").focus();
 		}
 		if($("#revenue_name").val() == "")
 		{
 			$("#revenue_name").addClass('errorValidation');
 			$("#revenue_name").focus();
 		}
 	}
 	else
 	{
 		if($("#update_revenue_paragraph_color").val() == "")
 		{
 			$("#update_revenue_paragraph_color").addClass('errorValidation');
 			$("#update_revenue_paragraph_color").focus();
 		}
 		if($("#update_revenue_title_color").val() == "")
 		{
 			$("#update_revenue_title_color").addClass('errorValidation');
 			$("#update_revenue_title_color").focus();
 		}
 		if($("#update_revenue_expire_date").val() == "")
 		{
 			$("#update_revenue_expire_date").addClass('errorValidation');
 			$("#update_revenue_expire_date").focus();
 		}
 		if($("#update_revenue_info").val() == "")
 		{
 			$("#update_revenue_info").addClass('errorValidation');
 			$("#update_revenue_info").focus();
 		}
 		if($("#update_revenue_name").val() == "")
 		{
 			$("#update_revenue_name").addClass('errorValidation');
 			$("#update_revenue_name").focus();
 		}
 	}

 	alert("Harap isi field yang ditandai");

 }

 function ColorFormatNotValid(status_data, revenue_button, revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, data) {
	if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(revenue_title_color)) {
		if (status_data == "add") 
		{
			$("#revenue_title_color_picker").addClass('errorValidation');
			$("#revenue_title_color").addClass('errorValidation');
			$("#revenue_title_color").focus();
		}
		else
		{
			$("#update_revenue_title_color_picker").addClass('errorValidation');
			$("#update_revenue_title_color").addClass('errorValidation');
			$("#update_revenue_title_color").focus();
		}
	}

	if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(revenue_paragraph_color)) {
		if (status_data == "add") 
		{
			$("#revenue_paragraph_color_picker").addClass('errorValidation');
			$("#revenue_paragraph_color").addClass('errorValidation');
			$("#revenue_paragraph_color").focus();
		}
		else
		{
			$("#update_revenue_paragraph_color_picker").addClass('errorValidation');
			$("#update_revenue_paragraph_color").addClass('errorValidation');
			$("#update_revenue_paragraph_color").focus();
		}
	}

	if(revenue_button != '0'){
		if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(revenue_button_background_color)) {
			if (status_data == "add") 
			{
				$("#revenue_button_background_color_picker").addClass('errorValidation');
				$("#revenue_button_background_color").addClass('errorValidation');
				$("#revenue_button_background_color").focus();
			}
			else
			{
				$("#update_revenue_button_background_color_picker").addClass('errorValidation');
				$("#update_revenue_button_background_color").addClass('errorValidation');
				$("#update_revenue_button_background_color").focus();
			}
		}

		if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(revenue_button_font_color)) {
			if (status_data == "add") 
			{
				$("#revenue_button_font_color_picker").addClass('errorValidation');
				$("#revenue_button_font_color").addClass('errorValidation');
				$("#revenue_button_font_color").focus();
			}
			else
			{
				$("#update_revenue_button_font_color_picker").addClass('errorValidation');
				$("#update_revenue_button_font_color").addClass('errorValidation');
				$("#update_revenue_button_font_color").focus();
			}
		}
	}
	alert("Harap isi field warna yang valid!");
	
}

function ExpireDateNotValid(status_data, data) {

	if (data == "ERROR_EXPIRE_DATE") 
	{
		if (status_data == "add") 
		{
			$("#revenue_expire_date").addClass('errorValidation');
			$("#revenue_expire_date").focus();
		}
		else
		{
			$("#update_revenue_expire_date").addClass('errorValidation');
			$("#update_revenue_expire_date").focus();
		}
		alert("Harap masukkan tanggal yang valid !");
	}
}

// View data by id
function ViewDataRevenue(id) {
	var revenue_id = id;
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_revenue + "readRevenueDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var revenue = JSON.parse(data);

			// Adding existing values to the modal popup fields

			(revenue.revenue_name) ? $("#view_revenue_name").text(revenue.revenue_name)  :  $("#view_revenue_name").text("-");
			(revenue.revenue_image) ? $("#view_revenue_image").text(revenue.revenue_image)  :  $("#view_revenue_image").text("-");
			(revenue.revenue_info) ? CKEDITOR.instances['view_revenue_info'].setData(revenue.revenue_info)  :  CKEDITOR.instances['view_revenue_info'].setData('-');
			(revenue.revenue_url) ? $("#view_revenue_url").text(revenue.revenue_url)  :  $("#view_revenue_url").text("-");
			
			if (revenue.status == 0) 
			{
				var revenuestatus = "Tidak Aktif";
			}
			else if (revenue.status == 1) 
			{
				var revenuestatus = "Aktif";
			}
			else
			{
				var revenuestatus = "-";
			}

			$("#view_revenue_status").text(revenuestatus);

			(revenue.revenue_title_color) ? $("#view_revenue_title_color").text(revenue.revenue_title_color)  :  $("#view_revenue_title_color").text("-");
			(revenue.revenue_paragraph_color) ? $("#view_revenue_paragraph_color").text(revenue.revenue_paragraph_color)  :  $("#view_revenue_paragraph_color").text("-");
			(revenue.revenue_button) ? $("#view_revenue_button").text(revenue.revenue_button)  :  $("#view_revenue_button").text("-");

			if (revenue.revenue_button == 0) 
			{
				$("#view_revenue_button").text("False");
			}
			else if (revenue.revenue_button == 1) 
			{
				$("#view_revenue_button").text("True");
			}
			else 
			{
				$("#view_revenue_button").text("-");
			}

			(revenue.revenue_button_background_color) ? $("#view_revenue_button_background_color").text(revenue.revenue_button_background_color)  :  $("#view_revenue_button_background_color").text("-");
			(revenue.revenue_button_font_color) ? $("#view_revenue_button_font_color").text(revenue.revenue_button_font_color)  :  $("#view_revenue_button_font_color").text("-");
			(revenue.revenue_background_image) ? $("#view_revenue_background_image").text(revenue.revenue_background_image)  :  $("#view_revenue_background_image").text("-");
			(revenue.revenue_image_bg_side) ? $("#view_revenue_bg_side_image").text(revenue.revenue_image_bg_side)  :  $("#view_revenue_bg_side_image").text("-");
			(revenue.revenue_image_bg_main) ? $("#view_revenue_bg_main_image").text(revenue.revenue_image_bg_main)  :  $("#view_revenue_bg_main_image").text("-");

			(revenue.revenue_title_color) ? $("#view_revenue_title_color_picker").val(revenue.revenue_title_color)  :  $("#view_revenue_title_color_picker").val("-");
			(revenue.revenue_paragraph_color) ? $("#view_revenue_paragraph_color_picker").val(revenue.revenue_paragraph_color)  :  $("#view_revenue_paragraph_color_picker").val("-");
			(revenue.revenue_button_background_color) ? $("#view_revenue_button_background_color_picker").val(revenue.revenue_button_background_color)  :  $("#view_revenue_button_background_color_picker").val("-");
			(revenue.revenue_button_font_color) ? $("#view_revenue_button_font_color_picker").val(revenue.revenue_button_font_color)  :  $("#view_revenue_button_font_color_picker").val("-");

			if(revenue.revenue_image)
				$('#imgPreviewRevenueView').attr('src', base_url_revenue_img+revenue.revenue_image);
			if(revenue.revenue_background_image)
				$('#imgBgPreviewRevenueView').attr('src', base_url_revenue_img+'background/'+revenue.revenue_background_image);
			if(revenue.revenue_image_bg_side)
				$('#imgBgSidePreviewRevenueView').attr('src', base_url_revenue_img+'background-lv2/'+revenue.revenue_image_bg_side);
			if(revenue.revenue_image_bg_main)
				$('#imgBgMainPreviewRevenueView').attr('src', base_url_revenue_img+'background-lv2/'+revenue.revenue_image_bg_main);

			(revenue.active_date) ? $("#view_revenue_active_date").text(revenue.active_date)  :  $("#view_revenue_active_date").text("-");
			(revenue.expire_date) ? $("#view_revenue_expire_date").text(revenue.expire_date)  :  $("#view_revenue_expire_date").text("-");
			(revenue.user_create) ? $("#view_revenue_user_create").text(revenue.user_create)  :  $("#view_revenue_user_create").text("-");
			(revenue.user_create_date) ? $("#view_revenue_user_create_date").text(revenue.user_create_date)  :  $("#view_revenue_user_create_date").text("-");
			(revenue.user_update) ? $("#view_revenue_user_update").text(revenue.user_update)  :  $("#view_revenue_user_update").text("-");
			(revenue.user_update_date) ? $("#view_revenue_user_update_date").text(revenue.user_update_date)  :  $("#view_revenue_user_update_date").text("-");
			
			setButtonRevenue(revenue.revenue_button);
			$body.removeClass("loading");
		})
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
	//  Open modal popup
	$("#view_modal_revenue").modal("show");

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
	});

}

function DeleteRevenue(id) {
	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data ini?");
	if (conf == true) 
	{
		var conf2 = confirm("*)CATATAN : Data pada 'Konten website > Halaman Konten Dinamis > Revenue' akan ikut terhapus. Lanjutkan?");
		if (conf2 == true) 
		{
			var keyword = $('#revenueSearch').val();
			var selectedClm = $('#revenueFilter').val();
			var dataCount = $('#revenueDataCount').val();

			DeleteImage(id, base_url_revenue_img, "revenue_image", "revenue", "revenue_id");
			DeleteImage(id, base_url_revenue_img + "background/", "revenue_background_image", "revenue", "revenue_id");
			DeleteImage(id, base_url_revenue_img + "background-lv2/", "revenue_image_bg_side", "revenue", "revenue_id");
			DeleteImage(id, base_url_revenue_img + "background-lv2/", "revenue_image_bg_main", "revenue", "revenue_id");

			$.post(base_url_revenue + "deleteRevenue.php", {
				id: id
			},
			function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus data !");
                  // reload revenue 
                  readRecordsRevenue();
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
	else
	{
		$body.removeClass("loading");
	}
}

// Read record by id
function GetRevenueDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	$("#update_revenue_id").val(id);

	if(id <= 5)
	{
		$('#update_revenue_url').prop('readonly', true);
	}
	else
	{
		$("#update_revenue_url").prop("readonly",false);
	}

	$.post(base_url_revenue + "readRevenueDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var revenue = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_revenue_id").val(revenue.revenue_id);
			$("#update_revenue_name").val(revenue.revenue_name);
			$("#current_revenue_image").val(revenue.revenue_image);
			$("#current_revenue_image2").val(revenue.revenue_image);
			$('#update_revenue_url').val(revenue.revenue_url);
			CKEDITOR.instances['update_revenue_info'].setData(revenue.revenue_info);
			$("#update_revenue_status").val(revenue.status);
			$("#update_revenue_active_date").val(revenue.active_date);
			$("#update_revenue_expire_date").val(revenue.expire_date);

			$("#update_revenue_title_color").val(revenue.revenue_title_color);
			$("#update_revenue_paragraph_color").val(revenue.revenue_paragraph_color);
			$("#update_revenue_button").val(revenue.revenue_button);
			$("#update_revenue_button_background_color").val(revenue.revenue_button_background_color);
			$("#update_revenue_button_font_color").val(revenue.revenue_button_font_color);
			$("#current_revenue_background_image").val(revenue.revenue_background_image);
			$("#current_revenue_image_bg_side").val(revenue.revenue_image_bg_side);
			$("#current_revenue_image_bg_main").val(revenue.revenue_image_bg_main);

			$("#update_revenue_title_color_picker").val(revenue.revenue_title_color);
			$("#update_revenue_paragraph_color_picker").val(revenue.revenue_paragraph_color);
			$("#update_revenue_button_background_color_picker").val(revenue.revenue_button_background_color);
			$("#update_revenue_button_font_color_picker").val(revenue.revenue_button_font_color);

			if(revenue.revenue_image)
				$('#imgPreviewRevenueUpdate	').attr('src', base_url_revenue_img+revenue.revenue_image);

			if(revenue.revenue_background_image)
				$('#imgBgPreviewRevenueUpdate').attr('src', base_url_revenue_img+'background/'+revenue.revenue_background_image);
			
			if(revenue.revenue_image_bg_side)
				$('#imgBgSidePreviewRevenueUpdate').attr('src', base_url_revenue_img+'background-lv2/'+revenue.revenue_image_bg_side);
			
			if(revenue.revenue_image_bg_main)
				$('#imgBgMainPreviewRevenueUpdate').attr('src', base_url_revenue_img+'background-lv2/'+revenue.revenue_image_bg_main);
			setButtonRevenue(revenue.revenue_button);
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});  

	//  Open modal popup
	$("#update_modal_revenue").modal("show");
}

function UpdateRevenueDetails() {

	$body = $("body");
	$body.addClass("loading");

	var revenue_name = $("#update_revenue_name").val();
	var form = $('#modalFormUpdateRevenue')[0]; 
	var formData = new FormData(form);

	var update_revenue_info = CKEDITOR.instances.update_revenue_info.getData();
	formData.append("update_revenue_info", update_revenue_info);

	var update_revenue_title_color = $("#update_revenue_title_color").val();
	var update_revenue_paragraph_color = $("#update_revenue_paragraph_color").val();
	var update_revenue_button_background_color = $("#update_revenue_button_background_color").val();
	var update_revenue_button_font_color = $("#update_revenue_button_font_color").val();

	formData.append("update_revenue_title_color", update_revenue_title_color);
	formData.append("update_revenue_paragraph_color", update_revenue_paragraph_color);
	formData.append("update_revenue_button_background_color", update_revenue_button_background_color);
	formData.append("update_revenue_button_font_color", update_revenue_button_font_color);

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
		url: base_url_revenue + "updateRevenueDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			if(response == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClassRevenue('');

				ErrorEmptyFieldRevenue('');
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
				RemoveClassRevenue('');
				ExpireDateNotValid('', response);
				$body.removeClass("loading");
			}

			else if(response == "ERROR_COLOR_FORMAT")
			{
				// alert("ERROR_COLOR_FORMAT");
				RemoveClassRevenue('');

				ColorFormatNotValid('',);
				$body.removeClass("loading");
			}

			else if (response == "success")
			{	

				alert("Sukses ubah data " + revenue_name);
				// Validation Sukses
				// close the pop up
				$("#update_modal_revenue").modal("hide");
				
				// Remove CSS Class
				RemoveClassRevenue('');

				// read records again;
				// readRecordsRevenue();
				readRecordsRevenue();

				// clear fields from the popup
				clearRecordsRevenue();
				$body.removeClass("loading");
			}
			else
			{
				alert("Gagal ubah data " + revenue_name);
				$body.removeClass("loading");
			}
		// });
	},fail: function(xhr, status, error){
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}

});
}


/**/
/*-----------------------------------------------------------------------*/
/*							 PUBLIC FUNCTION							 */
/*-----------------------------------------------------------------------*/
/**/

/*CHANGE ELEMENT 'IMG' VALUE*/
function readURL(input,id){
	if(input.files && input.files[0]){
		var reader = new FileReader();

		reader.onload = function(e){
			$('#'+id).attr('src', e.target.result);
		}
		reader.readAsDataURL(input.files[0]);
	}
}

function readURLSelect(input,id){
	$('#'+id).attr('src', input.value);

}

/*GET CURRENT DATE HTML FORMAT*/
function getCurrentDate()
{
	var today = new Date();
	var dd = today.getDate();
	var mm = today.getMonth()+1; 
	var yyyy = today.getFullYear();

	if(dd<10) {
		dd = '0'+dd
	} 

	if(mm<10) {
		mm = '0'+mm
	} 

	today = yyyy + '-' + mm + '-' + dd;
	return today;
}

/*SET GENRE LIST TO ELEMENT 'SELECT'*/
function setGenreSelect(){

	$.post(base_url_genre + "readGenreSelect.php", 
	{
	},
	function (data, status) {   
	        $('.genre-select').html(data);
	    })
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

/*SET INSTRUMENT LIST TO ELEMENT 'SELECT'*/
function setInstrumentSelect(id){

	$.post(base_url_instrument + "readInstrumentSelect.php", 
	{
	},
	function (data, status) {   
		$('.instrument-select').html(data);
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

/*SET FILE LIST TO ELEMENT 'SELECT'*/
function setFileSelect(file_category){

	$.post(base_url_fileList + "readFileListSelect.php", 
	{
		file_category:file_category
	},
	function (data, status) {   
		$('.syllabus-select').html(data);
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

/*DELETE FILE/IMAGE ON UPDATE FUNCTION*/
function clearInput(currentFile,currentFileName,inputFile)
{
	if(currentFile)
	{
		$('#'+currentFile).attr('src', '');
	}
	if(currentFileName)
	{
		$('#'+currentFileName).text('');
	}

	if(inputFile)
	{
		$('#'+inputFile).val('');
	}

}

function clearInput2(currentFile,currentFileName,inputFile,newFile)
{
	if(currentFile)
	{
		$('#'+currentFile).attr('src', '');
	}
	if(currentFileName)
	{
		$('#'+currentFileName).val(null);
	}

	if(inputFile)
	{
		$('#'+inputFile).val(null);
	}
	if(newFile)
	{
		$('#'+newFile).attr('src', '');
	}

}

