var base_url_prosedur = "../function/admin/prosedur/";
var base_url_prosedur_img = "../img/prosedur/";
var btnIdxAdd = 0;
var btnIdxUpdate = 0;


$('#sort_modal_prosedur').on('shown.bs.modal', function () {
	$("#table_prosedur_order").load(base_url_prosedur + "readProsedurOrder.php");
}) 


function addNewButton(data_status)
{
	if(data_status == 0)
	{
		var validation = validasiProsedurButtonList(status_data_value);

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#buttons_prosedur').children('.button_list').length; 
		var button_nums = btnIdxAdd;
		if(button_nums==0)
		{
			$('#buttons_prosedur small').remove();
			$('#button_list_prosedur') .append("<div id='buttons_prosedur'></div>");
		}
		var no = parseInt(button_nums)+1;
		//append div id = listBtn#
		$('#buttons_prosedur').append("<div id='listBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#listBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#listBtn"+ button_nums +"').remove();>x</button></div>");
		//append inpuy to div listBtn#
		$('#listBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='prosedur_title_button"+ button_nums +"' id='prosedur_title_button"+ button_nums +"' class='form-control'>");
		$('#listBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='prosedur_url"+ button_nums +"' id='prosedur_url"+ button_nums +"' class='form-control'>");
		btnIdxAdd++;
	}
	else if(data_status==1)
	{
		var validation = validasiProsedurButtonList('');

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#update_buttons_prosedur').children('.button_list').length;
		var button_nums = btnIdxUpdate;
		if(button_nums==0)
		{
			$('#update_buttons_prosedur small').remove();
			$('#update_button_list_prosedur') .append("<div id='update_buttons_prosedur'></div>");
		}
		var no = parseInt(button_nums)+1;

		//append div id = listBtn#
		$('#update_buttons_prosedur').append("<div id='updateListBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div>");
		//append input to div listBtn#
		$('#updateListBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='update_prosedur_title_button"+ button_nums +"' id='update_prosedur_title_button"+ button_nums +"' class='form-control'>");
		$('#updateListBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='update_prosedur_url"+ button_nums +"' id='update_prosedur_url"+ button_nums +"' class='form-control'>");
		btnIdxUpdate++;
	}
	else
	{
		alert("Terjadi kesalahan, harap reload halaman")
	}
}

function validasiProsedurButtonList(status_data)
{
	RemoveClassProsedur(status_data);
	if(status_data == "add")
	{
		var status = "success";
		var buttons = document.querySelectorAll("#buttons_prosedur input");
		for(var i = 0; i<buttons.length; i++)
		{
			if(!(i & 1))
			{
			// arrUrlButtons.push(buttons[i].value);
			if(buttons[i].value == '')
			{
				var id = buttons[i].id;
				$("#" + id + "").addClass('errorValidation');
				$("#" + id + "").focus();

				status = "error";
				

			}
		}


	}
	return status;
}
else
{
	var status = "success";
	var buttons = document.querySelectorAll("#update_buttons_prosedur input");
	for(var i = 0; i<buttons.length; i++)
	{
		if((!i & 1))
		{
			if(buttons[i].value == '')
			{
				var id = buttons[i].id;
				$("#" + id + "").addClass('errorValidation');
				$("#" + id + "").focus();

				status = "error";
				

			}
		}
	}
	return status;
}


}



function readRecordsProsedur() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_prosedur + "readProsedurRecords.php", {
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

function readRecordsProsedur2() {
	$body = $("body");
	$body.addClass("loading");
	$.get("../modal/admin/modalProsedur.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;

		$.get(base_url_prosedur + "readProsedurRecords.php", {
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

function AddRecordProsedur(){
	var prosedur_title = $("#prosedur_title").val();
	var prosedur_info = CKEDITOR.instances.prosedur_info.getData();
	var prosedur_file = $("#prosedur_file").val();

	/*FIELD VALIDATION*/
	if(prosedur_title == "" || prosedur_info == "")
	{
		RemoveClassProsedur(status_data_value);
		ErrorEmptyFieldProsedur(status_data_value, prosedur_title,  prosedur_info);
		return;
	}

	/*BUTTON VALIDATION*/
	var validation = validasiProsedurButtonList(status_data_value);
	if(validation == "error")
	{
		RemoveClassProsedur(status_data_value);
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}

	$body = $("body");
	$body.addClass("loading");

	

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var prosedur_image = null;
	if ($('#prosedur_image')[0].files.length){
		
		var prosedur_img_file = $('#prosedur_image')[0].files[0];
		arrFiles.push(prosedur_img_file);
		arrUrls.push(base_url_prosedur_img);
		arrFields.push("prosedur_image");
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
			RemoveClassProsedur(status_data_value);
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
					var prosedur = JSON.parse(response);
					prosedur_image = prosedur.prosedur_image;
				}
				
				var arrButtons = [];
				var arrUrlButtons = [];
				var button_nums = $('#buttons_prosedur').children('.button_list').length;
				var buttons = document.querySelectorAll("#buttons_prosedur input");
				for(var i = 0; i<buttons.length; i++)
				{
					if(i & 1)
					{
						arrUrlButtons.push(buttons[i].value);
					}
					else
					{
						arrButtons.push(buttons[i].value);
					}
					
				}


				// var prosedur_status = $("#prosedur_status").val();
				// var prosedur_active_date = $("#prosedur_active_date").val();
				// var prosedur_expire_date = $("#prosedur_expire_date").val();



				$.post(base_url_prosedur + "addProsedurRecord.php",  {
					prosedur_title: prosedur_title,
					prosedur_image: prosedur_image,
					prosedur_info: prosedur_info,
					arrButtons: arrButtons,
					arrUrlButtons: arrUrlButtons,
					prosedur_file:prosedur_file,
					// prosedur_status: prosedur_status,
					// prosedur_active_date: prosedur_active_date,
					// prosedur_expire_date: prosedur_expire_date,


				}, function(data, status){
					$('#progressBar').text('');
					if(data == "ERROR_FIELD_NULL")
					{

						// Remove CSS Class
						RemoveClassProsedur(status_data_value);

						ErrorEmptyFieldProsedur(status_data_value, prosedur_title,  prosedur_info);
						$body.removeClass("loading");
					}

					else if (data == "ERROR_EXPIRE_DATE") 
					{

						// Remove CSS Class
						RemoveClassProsedur(status_data_value);
						ExpireDateNotValid(status_data_value, data);
						$body.removeClass("loading");
					}

					
					else if (data == "success") 
					{	
						alert("Sukses tambah data " + prosedur_title);
						$('#add_modal_prosedur').modal("hide");
						
						// Remove CSS Class
						RemoveClassProsedur(status_data_value);

						// read records again;
						readRecordsProsedur();

						// clear fields from the popup
						clearRecordsProsedur();

						$body.removeClass("loading");	
					}
					else
					{
						alert("Gagal tambah data " + prosedur_title);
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


function clearRecordsProsedur()
{
	$('#buttons_prosedur').remove();

	document.getElementById("modalFormViewProsedur").reset();
	document.getElementById("modalFormUpdateProsedur").reset();
	document.getElementById("modalFormAddProsedur").reset();

	$('#imgPreviewProsedurAdd').attr('src', "");
	$('#imgPreviewProsedurUpdate').attr('src', "");
	$('#imgPreviewProsedurView').attr('src', "");


	CKEDITOR.instances['prosedur_info'].setData('');
	CKEDITOR.instances['update_prosedur_info'].setData('');
	CKEDITOR.instances['view_prosedur_info'].setData('');

	btnIdxAdd = 0;
	btnIdxUpdate = 0;

}

function RemoveClassProsedur(status_data) {
	
	if (status_data == "add") 
	{
		$("#prosedur_title").removeClass('errorValidation');
		$("#prosedur_info_box").removeClass('errorValidation');
		$("#prosedur_file").removeClass('errorValidation');
		$("#prosedur_active_date").removeClass('errorValidation');
		$("#prosedur_expire_date").removeClass('errorValidation');
		$("#prosedur_title_color_picker").removeClass('errorValidation');
		$("#prosedur_title_color").removeClass('errorValidation');
		$("#prosedur_paragraph_color_picker").removeClass('errorValidation');
		$("#prosedur_paragraph_color").removeClass('errorValidation');
		$("#prosedur_button_background_color_picker").removeClass('errorValidation');
		$("#prosedur_button_background_color").removeClass('errorValidation');
		$("#prosedur_button_font_color_picker").removeClass('errorValidation');
		$("#prosedur_button_font_color").removeClass('errorValidation');

		var buttons = document.querySelectorAll("#buttons_prosedur input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}

	}
	else
	{
		$("#update_prosedur_title").removeClass('errorValidation');
		$("#update_prosedur_info_box").removeClass('errorValidation');
		$("#update_prosedur_file").removeClass('errorValidation');
		$("#update_prosedur_active_date").removeClass('errorValidation');
		$("#update_prosedur_expire_date").removeClass('errorValidation');
		$("#update_prosedur_title_color_picker").removeClass('errorValidation');
		$("#update_prosedur_title_color").removeClass('errorValidation');
		$("#update_prosedur_paragraph_color_picker").removeClass('errorValidation');
		$("#update_prosedur_paragraph_color").removeClass('errorValidation');
		$("#update_prosedur_button_background_color_picker").removeClass('errorValidation');
		$("#update_prosedur_button_background_color").removeClass('errorValidation');
		$("#update_prosedur_button_font_color_picker").removeClass('errorValidation');
		$("#update_prosedur_button_font_color").removeClass('errorValidation');

		var buttons = document.querySelectorAll("#update_buttons_prosedur input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldProsedur(status_data, prosedur_title, prosedur_info) {


 	// if(status_data == "add")
 	// {
 	// 	if ($("#prosedur_file").val() == "") 
 	// 	{
 	// 		$("#prosedur_file").addClass('errorValidation');
 	// 		$("#prosedur_file").focus();
 	// 	}
 	// }
 	// else
 	// {
 	// 	if ($("#update_prosedur_file").val() == "") 
 	// 	{
 	// 		$("#update_prosedur_file").addClass('errorValidation');
 	// 		$("#update_prosedur_file").focus();
 	// 	}
 	// }	
 	

 	if (prosedur_title == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#prosedur_title").addClass('errorValidation');
 			$("#prosedur_title").focus();
 		}
 		else
 		{
 			$("#update_prosedur_title").addClass('errorValidation');
 			$("#update_prosedur_title").focus();
 		}	
 	}



 	if (prosedur_info == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#prosedur_info_box").addClass('errorValidation');
 			$("#prosedur_info_box").focus();
 		}
 		else
 		{
 			$("#update_prosedur_info_box").addClass('errorValidation');
 			$("#update_prosedur_info_box").focus();
 		}	
 	}


 		// add status n button soon

 		alert("Harap isi field yang ditandai !");
 		
 	}


 	
// function ExpireDateNotValid(status_data, data) {

// 	if (data == "ERROR_EXPIRE_DATE") 
// 	{
// 		if (status_data == "add") 
// 		{
// 			$("#prosedur_expire_date").addClass('errorValidation');
// 			$("#prosedur_expire_date").focus();
// 		}
// 		else
// 		{
// 			$("#update_prosedur_expire_date").addClass('errorValidation');
// 			$("#update_prosedur_expire_date").focus();
// 		}
// 		alert("Please input correct expire date!");
// 	}
// }

// View data by id
function ViewDataProsedur(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");
	
	$('#view_buttons_prosedur').remove();


	$.post(base_url_prosedur + "readProsedurDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var prosedur = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(prosedur[0].prosedur_title) ? $("#view_prosedur_title").text(prosedur[0].prosedur_title)  :  $("#view_prosedur_title").text("-");

			(prosedur[0].file_id) ? $("#view_prosedur_file").text(prosedur[0].file_name)  :  $("#view_prosedur_file").text("-");

			(prosedur[0].prosedur_image) ? $("#view_prosedur_image").val(prosedur[0].prosedur_image)  :  $("#view_prosedur_image").val("-");		

			(prosedur[0].prosedur_info) ? CKEDITOR.instances['view_prosedur_info'].setData(prosedur[0].prosedur_info)  :  CKEDITOR.instances['view_prosedur_info'].setData("-");

			CKEDITOR.instances['view_prosedur_info'].setData(prosedur[0].prosedur_info);

			if(prosedur.button_count > 0)
			{					
				$('#view_button_list_prosedur') .append("<div id='view_buttons_prosedur'></div>");

				for(var i = 0; i<prosedur.button_count; i++)
				{
					var no = parseInt(i)+1;
					$('#view_buttons_prosedur').append("<div id='viewListBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
					$('#viewListBtn'+ i +'').append("<small>label:</small><label name='view_prosedur_title_button"+ i +"' id='view_prosedur_title_button"+ i +"' class='form-control'>");
					$('#viewListBtn'+ i +'').append("<small>url:</small><label name='view_prosedur_url"+ i +"' id='view_prosedur_url"+ i +"' class='form-control'>");
					$("#view_prosedur_title_button"+ i +"").text(prosedur[i+1].prosedur_title_button);
					$("#view_prosedur_url"+ i +"").text(prosedur[i+1].prosedur_url);			
				}
			}
			else
			{
				$('#view_button_list_prosedur') .append("<div id='view_buttons_prosedur'><small>(tidak ada tombol)</small></div>");

			}

			if(prosedur[0].prosedur_image)
				$('#imgPreviewProsedurView').attr('src', base_url_prosedur_img+prosedur[0].prosedur_image);
			
			// if (prosedur[0].status == 0) 
			// {
			// 	var prosedurstatus = "Tidak Aktif";
			// }
			// else if (prosedur[0].status == 1) 
			// {
			// 	var prosedurstatus = "Aktif";
			// }
			// else
			// {
			// 	var prosedurstatus = "-";
			// }

			// $("#view_prosedur_status").text(prosedurstatus);

			// (prosedur[0].active_date) ? $("#view_prosedur_active_date").text(prosedur[0].active_date)  :  $("#view_prosedur_active_date").text("-");
			// (prosedur[0].expire_date) ? $("#view_prosedur_expire_date").text(prosedur[0].expire_date)  :  $("#view_prosedur_expire_date").text("-");
			(prosedur[0].user_create) ? $("#view_prosedur_user_create").text(prosedur[0].user_create)  :  $("#view_prosedur_user_create").text("-");
			(prosedur[0].user_create_date) ? $("#view_prosedur_user_create_date").text(prosedur[0].user_create_date)  :  $("#view_prosedur_user_create_date").text("-");
			(prosedur[0].user_update) ? $("#view_prosedur_user_update").text(prosedur[0].user_update)  :  $("#view_prosedur_user_update").text("-");
			(prosedur[0].user_update_date) ? $("#view_prosedur_user_update_date").text(prosedur[0].user_update_date)  :  $("#view_prosedur_user_update_date").text("-");	
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_prosedur").modal("show");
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




function DeleteProsedur(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data Prosedur ini?");
	if (conf == true) {

		DeleteImage(id, base_url_prosedur_img, "prosedur_image", "prosedur", "prosedur_id");
		

		$.post(base_url_prosedur + "deleteProsedur.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				alert("Sukses menghapus data!");
                  // reload prosedur by using readRecords();
                  readRecordsProsedur();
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
function GetProsedurDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_prosedur_id").val(id);
	$('#update_buttons_prosedur').remove();

	$.post(base_url_prosedur + "readProsedurDetails.php",
	{
		id:id
	},
	function (data, status) {
		
			// Parse json data
			var prosedur = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_prosedur_title").val(prosedur[0].prosedur_title);
			$("#update_prosedur_file").val(prosedur[0].file_id);
			$("#current_prosedur_image").val(prosedur[0].prosedur_image);
			if(prosedur[0].prosedur_image)
				$('#imgPreviewProsedurUpdate').attr('src', base_url_prosedur_img+prosedur[0].prosedur_image);
			// $("#view_prosedur_info").text(prosedur.prosedur_info);

			// $("#update_prosedur_info").val(prosedur.prosedur_info);
			CKEDITOR.instances['update_prosedur_info'].setData(prosedur[0].prosedur_info);
			
			$('#update_button_list_prosedur') .append("<div id='update_buttons_prosedur'></div>");
			if(prosedur.button_count > 0)
			{					

				for(var i = 0; i<prosedur.button_count; i++)
				{
					var no = parseInt(i)+1;
					//append div id = listBtn#
					$('#update_buttons_prosedur').append("<div id='updateListBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
					//append button to div listBtn#
					$('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div>");
					//append input to div listBtn#
					$('#updateListBtn'+ i +'').append("<small>label:</small><input type='text' placeholder='masukkan label tombol' name='update_prosedur_title_button"+ i +"' id='update_prosedur_title_button"+ i +"' class='form-control'>");
					$('#updateListBtn'+ i +'').append("<small>url:</small><input type='text' placeholder='masukkan url tombol' name='update_prosedur_url"+ i +"' id='update_prosedur_url"+ i +"' class='form-control'>");
					$("#update_prosedur_title_button"+ i +"").val(prosedur[i+1].prosedur_title_button);
					$("#update_prosedur_url"+ i +"").val(prosedur[i+1].prosedur_url);			
				}
				btnIdxUpdate = prosedur.button_count;
			}
			else
			{
				$('#update_buttons_prosedur') .append("<small>(tidak ada tombol)</small>");

			}

			// $("#update_prosedur_status").val(prosedur[0].status);
			// $("#update_prosedur_active_date").val(prosedur[0].active_date);
			// $("#update_prosedur_expire_date").val(prosedur[0].expire_date);

			$body.removeClass("loading");

		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_prosedur").modal("show");
}


function UpdateProsedurDetails() {

	

	var update_prosedur_id = $("#update_prosedur_id").val();
	var update_prosedur_title = $("#update_prosedur_title").val();
	var update_prosedur_file = $("#update_prosedur_file").val();
	var update_prosedur_info = CKEDITOR.instances.update_prosedur_info.getData();

	/*FIELD VALIDATION*/
	if(update_prosedur_title == "" || update_prosedur_info == "")
	{
		RemoveClassProsedur('');
		ErrorEmptyFieldProsedur('', update_prosedur_title, update_prosedur_info);
		return;
	}

	/*BUTTON VALIDATION*/
	var validation = validasiProsedurButtonList('');
	if(validation == "error")
	{
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}

	$body = $("body");
	$body.addClass("loading");

	var arrButtons = [];
	var arrUrlButtons = [];
	// var button_nums = $('#update_buttons_prosedur').children('.button_list').length;
	var buttons = document.querySelectorAll("#update_buttons_prosedur input");
	for(var i = 0; i<buttons.length; i++)
	{
		if(i & 1)
		{
			arrUrlButtons.push(buttons[i].value);
		}
		else
		{
			arrButtons.push(buttons[i].value);
		}

	}

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];

	var url_img = base_url_prosedur_img;

	/*CHECK IF IMAGE DELETED*/
	var update_prosedur_image = $("#current_prosedur_image").val();
	if(update_prosedur_image == "")
	{
		DeleteImage(update_prosedur_id, base_url_prosedur_img, "prosedur_image", "prosedur", "prosedur_id");
	}



	if (document.getElementById("update_prosedur_image").files.length) 
	{
		// DeleteImage(update_prosedur_id, base_url_prosedur_img, "prosedur_image", "prosedur", "prosedur_id");
		update_prosedur_image_file = $('#update_prosedur_image')[0].files[0];
		arrFiles.push(update_prosedur_image_file);
		arrUrls.push(url_img);
		arrFields.push("update_prosedur_image");
	}

	// 	var fd = new FormData();
	// 	var arrFiles = [prosedur_img, prosedur_img_bg, prosedur_img_bg_side, prosedur_img_bg_main];
	// 	var arrUrls = [url_img, url_img_bg, url_img_bg_side, url_img_bg_main];
	
	// if(arrFiles.length>0){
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
				RemoveClassProsedur('');
				if(response == "big_size")
				{
					alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
					$body.removeClass("loading");
					return;
				}

				/*CHECK IF THERES NEW IMAGE (DELETE PREVIOUSLY FILE) */
				if (document.getElementById("update_prosedur_image").files.length) 
				{
					DeleteImage(update_prosedur_id, base_url_prosedur_img, "prosedur_image", "prosedur", "prosedur_id");
				}

				// var image_file = response.replace(/\s+/g, '');
				// var update_prosedur_image = image_file;
				
				if(arrFiles.length>0){
					var prosedur = JSON.parse(response);
				// var prosedur_title = $("#prosedur_title").val();
				if(prosedur.update_prosedur_image)
				{
					update_prosedur_image = prosedur.update_prosedur_image;
				}

			}
				// Update details by requesting to the server using AJAX
				$.post(base_url_prosedur + "updateProsedurDetails.php", 
				{
					update_prosedur_id: update_prosedur_id,
					update_prosedur_title: update_prosedur_title,
					arrButtons: arrButtons,
					arrUrlButtons:arrUrlButtons,
					// update_prosedur_image: update_prosedur_image,
					update_prosedur_info: update_prosedur_info,
					// update_prosedur_status: update_prosedur_status,
					// update_prosedur_active_date: update_prosedur_active_date,
					// update_prosedur_expire_date: update_prosedur_expire_date,
					update_prosedur_file:update_prosedur_file,
					update_prosedur_image: update_prosedur_image,
					

				},
				function (data, status) {
					$('#progressBar').text('');
					if(data == "ERROR_FIELD_NULL")
					{
                        // Remove CSS Class
                        RemoveClassProsedur('');
                        ErrorEmptyFieldProsedur('', update_prosedur_title, update_prosedur_info);
                        $body.removeClass("loading");
                    }

                    else if (data == "ERROR_EXPIRE_DATE") 
                    {
                        // Remove CSS Class
                        RemoveClassProsedur('');
                        ExpireDateNotValid('', data);
                        $body.removeClass("loading");
                    }
                    else if (data == "success")
                    {	

                    	alert("Sukses ubah data " + update_prosedur_title);
                        // Validation Success
                        // close the pop up
                        $("#update_modal_prosedur").modal("hide");
                        
                        // Remove CSS Class
                        RemoveClassProsedur('');

                        // read records again;
                        readRecordsProsedur();



                        // clear fields from the popup
                        clearRecordsProsedur();
                        $body.removeClass("loading");

                    }
                    else
                    {
                    	alert("Gagal ubah data " + update_prosedur_title);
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

	function sortProsedur(n) {
		var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
		table = document.getElementById("prosedurTable");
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

