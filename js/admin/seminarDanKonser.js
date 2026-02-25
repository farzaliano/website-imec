var base_url_seminarDanKonser = "../function/admin/seminar-dan-konser/";
// var base_url_seminarDanKonser_img = "../img/seminarDanKonser/";
var btnSeminarDanKonserIdxAdd = 0;
var btnSeminarDanKonserIdxUpdate = 0;


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#seminarDanKonserSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#seminarDanKonserSearch').bind("enterKey",function(e){

   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#seminarDanKonserSearch').val();
   	var selectedClm = $('#seminarDanKonserFilter').val();
   	var dataCount = $('#seminarDanKonserDataCount').val();
   	var category = $('#categorySeminarDanKonser').val();

   	$.get(base_url_seminarDanKonser + "readSeminarDanKonserRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#seminarDanKonserFilter').val(selectedClm);
   		$('#seminarDanKonserDataCount').val(dataCount);
   		$body.removeClass("loading");
   	});
   });

   $('#seminarDanKonserFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#seminarDanKonserSearch').val();
   	var selectedClm = $('#seminarDanKonserFilter').val();
   	var dataCount = $('#seminarDanKonserDataCount').val();
   	var category = $('#categorySeminarDanKonser').val();

   	$.get(base_url_seminarDanKonser + "readSeminarDanKonserRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#seminarDanKonserFilter').val(selectedClm);
   		$('#seminarDanKonserDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});


   });

   $('#seminarDanKonserDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#seminarDanKonserSearch').val();
   	var selectedClm = $('#seminarDanKonserFilter').val();
   	var dataCount = $('#seminarDanKonserDataCount').val();
   	var category = $('#categorySeminarDanKonser').val();


   	$.get(base_url_seminarDanKonser + "readSeminarDanKonserRecords.php",{
   		keyword: keyword,
   		dataCount: dataCount,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#seminarDanKonserFilter').val(selectedClm);
   		$('#seminarDanKonserDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});


   });


});


function addNewButton(data_status)
{

	
	if(data_status == 0)
	{
		var validation = validasiSeminarKonserButtonList(status_data_value);

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#buttons_seminarDanKonser').children('.button_list').length; 
		var button_nums = btnSeminarDanKonserIdxAdd;
		if(button_nums==0)
		{
			$('#buttons_seminarDanKonser small').remove();
			$('#button_list_seminarDanKonser') .append("<div id='buttons_seminarDanKonser'></div>");
		}
		var no = parseInt(button_nums)+1;
		//append div id = listBtn#
		$('#buttons_seminarDanKonser').append("<div id='AddSeminarlistBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#AddSeminarlistBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#AddSeminarlistBtn"+ button_nums +"').remove();>x</button></div>");
		//append inpuy to div listBtn#
		$('#AddSeminarlistBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='seminar_dan_konser_button_title"+ button_nums +"' id='seminar_dan_konser_button_title"+ button_nums +"' class='form-control'>");
		$('#AddSeminarlistBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='seminarDanKonser_url"+ button_nums +"' id='seminarDanKonser_url"+ button_nums +"' class='form-control'>");
		btnSeminarDanKonserIdxAdd++;
	}
	else if(data_status==1)
	{
		var validation = validasiSeminarKonserButtonList('');

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#update_buttons_seminarDanKonser').children('.button_list').length;
		var button_nums = btnSeminarDanKonserIdxUpdate;
		if(button_nums==0)
		{
			$('#update_buttons_seminarDanKonser small').remove();
			$('#update_button_list_seminarDanKonser') .append("<div id='update_buttons_seminarDanKonser'></div>");
		}
		var no = parseInt(button_nums)+1;

		//append div id = listBtn#
		$('#update_buttons_seminarDanKonser').append("<div id='updateSeminarlistBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#updateSeminarlistBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateSeminarlistBtn"+ button_nums +"').remove();>x</button></div>");
		//append input to div listBtn#
		$('#updateSeminarlistBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='update_seminar_dan_konser_button_title"+ button_nums +"' id='update_seminar_dan_konser_button_title"+ button_nums +"' class='form-control'>");
		$('#updateSeminarlistBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='update_seminarDanKonser_url"+ button_nums +"' id='update_seminarDanKonser_url"+ button_nums +"' class='form-control'>");
		btnSeminarDanKonserIdxUpdate++;
	}
	else
	{
		alert("Terjadi kesalahan, harap reload halaman")
	}
}

function validasiSeminarKonserButtonList(status_data)
{
	RemoveClassSeminarDanKonser(status_data);
	if(status_data == "add")
	{
		var status = "success";
		var buttons = document.querySelectorAll("#buttons_seminarDanKonser input");
		for(var i = 0; i<buttons.length; i++)
		{
			if(!(i & 1))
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
	else
	{
		var status = "success";
		var buttons = document.querySelectorAll("#update_buttons_seminarDanKonser input");
		for(var i = 0; i<buttons.length; i++)
		{
			if(!(i & 1))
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


function readRecordsSeminarDanKonser(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#seminarDanKonserDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_seminarDanKonser + "readSeminarDanKonserRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		revenueId: revenueId,
		dataCount:dataCount,
		category:category,
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#seminarDanKonserDataCount').val(dataCount);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}

function readRecordsSeminarDanKonser2(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/modalSeminarDanKonser.php", {

	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#seminarDanKonserDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_seminarDanKonser + "readSeminarDanKonserRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName,
			revenueId: revenueId,
			dataCount:dataCount,
			category:category,
		},
		function (data, status) {
			$(".records_content").html(data);
			$('#seminarDanKonserDataCount').val(dataCount);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}



function AddRecordSeminarDanKonser(category){
	
	var validation = validasiSeminarKonserButtonList(status_data_value);

	if(validation == "error")
	{
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}

	$body = $("body");
	$body.addClass("loading");

	var seminar_dan_konser_category = category; 
	var seminar_dan_konser_title = $("#seminarDanKonser_title").val();
	var seminar_dan_konser_content = CKEDITOR.instances.seminarDanKonser_info.getData();

	var arrButtons = [];
	var arrUrlButtons = [];
	var button_nums = $('#buttons_seminarDanKonser').children('.button_list').length;
	var buttons = document.querySelectorAll("#buttons_seminarDanKonser input");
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


	var seminarDanKonser_status = $("#seminarDanKonser_status").val();
	var seminarDanKonser_active_date = $("#seminarDanKonser_active_date").val();
	var seminarDanKonser_expire_date = $("#seminarDanKonser_expire_date").val();



	$.post(base_url_seminarDanKonser + "addSeminarDanKonserRecord.php",  {
		seminar_dan_konser_title: seminar_dan_konser_title,
		seminar_dan_konser_content: seminar_dan_konser_content,
		arrButtons: arrButtons,
		arrUrlButtons: arrUrlButtons,
		seminarDanKonser_status: seminarDanKonser_status,
		seminarDanKonser_active_date: seminarDanKonser_active_date,
		seminarDanKonser_expire_date: seminarDanKonser_expire_date,
		seminar_dan_konser_category: seminar_dan_konser_category,


	}, function(data, status){

		if(data == "ERROR_FIELD_NULL")
		{

			// Remove CSS Class
			RemoveClassSeminarDanKonser(status_data_value);
			ErrorEmptyFieldSeminarDanKonser(status_data_value, seminar_dan_konser_title,  seminar_dan_konser_content);
			$body.removeClass("loading");
		}

		else if (data == "ERROR_EXPIRE_DATE") 
		{
			// Remove CSS Class
			RemoveClassSeminarDanKonser(status_data_value);
			ExpireDateSeminarDanKonserNotValid(status_data_value);
			$body.removeClass("loading");
		}


		else if (data == "success") 
		{	
			alert("Sukses tambah data " + seminar_dan_konser_title);
			$('#add_modal_seminarDanKonser').modal("hide");

			// Remove CSS Class
			RemoveClassSeminarDanKonser(status_data_value);

			// read records again;
			readRecordsSeminarDanKonser(seminar_dan_konser_category);

			// clear fields from the popup
			clearRecordsSeminarDanKonser();
			$body.removeClass("loading");

		}
		else
		{
			alert("Gagal tambah data " + seminar_dan_konser_title);
			$body.removeClass("loading");
		}
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}


function clearRecordsSeminarDanKonser()
{
	$('#buttons_seminarDanKonser').remove();

	document.getElementById("modalFormViewSeminarDanKonser").reset();
	document.getElementById("modalFormUpdateSeminarDanKonser").reset();
	document.getElementById("modalFormAddSeminarDanKonser").reset();


	CKEDITOR.instances['seminarDanKonser_info'].setData('');
	CKEDITOR.instances['update_seminarDanKonser_info'].setData('');
	CKEDITOR.instances['view_seminarDanKonser_info'].setData('');

	btnSeminarDanKonserIdxAdd = 0;
	btnSeminarDanKonserIdxUpdate = 0;

}

function RemoveClassSeminarDanKonser(status_data) {
	
	if (status_data == "add") 
	{
		$("#seminarDanKonser_title").removeClass('errorValidation');
		$("#seminarDanKonser_info").removeClass('errorValidation');
		$("#seminarDanKonser_active_date").removeClass('errorValidation');
		$("#seminarDanKonser_expire_date").removeClass('errorValidation');
		

		var buttons = document.querySelectorAll("#buttons_seminarDanKonser input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}

	}
	else
	{
		$("#update_seminarDanKonser_title").removeClass('errorValidation');
		$("#update_seminarDanKonser_info").removeClass('errorValidation');
		$("#update_seminarDanKonser_active_date").removeClass('errorValidation');
		$("#update_seminarDanKonser_expire_date").removeClass('errorValidation');
		

		var buttons = document.querySelectorAll("#update_buttons_seminarDanKonser input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldSeminarDanKonser(status_data, seminar_dan_konser_title, seminar_dan_konser_content) {

 	// if (seminar_dan_konser_title == "") 
 	// {
 	// 	if(status_data == "add")
 	// 	{
 	// 		$("#seminarDanKonser_title").addClass('errorValidation');
 	// 		$("#seminarDanKonser_title").focus();
 	// 	}
 	// 	else
 	// 	{
 	// 		$("#update_seminarDanKonser_title").addClass('errorValidation');
 	// 		$("#update_seminarDanKonser_title").focus();
 	// 	}	
 	// }

 	if (seminar_dan_konser_content == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#seminarDanKonser_info").addClass('errorValidation');
 			$("#seminarDanKonser_info").focus();
 		}
 		else
 		{
 			$("#update_seminarDanKonser_info").addClass('errorValidation');
 			$("#update_seminarDanKonser_info").focus();
 		}	
 	}

 	alert("Please don't leave empty field");

 }


 function ExpireDateSeminarDanKonserNotValid(status_data) {


 	if (status_data == "add") 
 	{
 		$("#seminarDanKonser_expire_date").addClass('errorValidation');
 		$("#seminarDanKonser_expire_date").focus();
 	}
 	else
 	{
 		$("#update_seminarDanKonser_expire_date").addClass('errorValidation');
 		$("#update_seminarDanKonser_expire_date").focus();
 	}
 	alert("Please input correct expire date!");

 }

// View data by id
function ViewDataSeminarDanKonser(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_seminarDanKonser').remove();

	$.post(base_url_seminarDanKonser + "readSeminarDanKonserDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var seminarDanKonser = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(seminarDanKonser[0].seminar_dan_konser_title) ? $("#view_seminarDanKonser_title").text(seminarDanKonser[0].seminar_dan_konser_title)  :  $("#view_seminarDanKonser_title").text("-");

			(seminarDanKonser[0].seminar_dan_konser_content) ? CKEDITOR.instances['view_seminarDanKonser_info'].setData(seminarDanKonser[0].seminar_dan_konser_content)  :  CKEDITOR.instances['view_seminarDanKonser_info'].setData("-");

			// CKEDITOR.instances['view_seminar_dan_konser_content'].setData(seminarDanKonser[0].seminar_dan_konser_content);

			if(seminarDanKonser.button_count > 0)
			{					
				$('#view_button_list_seminarDanKonser') .append("<div id='view_buttons_seminarDanKonser'></div>");

				for(var i = 0; i<seminarDanKonser.button_count; i++)
				{
					var no = parseInt(i)+1;
					$('#view_buttons_seminarDanKonser').append("<div id='viewListBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><br></div>");
					$('#viewListBtn'+ i +'').append("<small>label:</small><label name='view_seminar_dan_konser_button_title"+ i +"' id='view_seminar_dan_konser_button_title"+ i +"' class='form-control'>");
					$('#viewListBtn'+ i +'').append("<small>url:</small><label name='view_seminarDanKonser_url"+ i +"' id='view_seminarDanKonser_url"+ i +"' class='form-control'>");
					$("#view_seminar_dan_konser_button_title"+ i +"").text(seminarDanKonser[i+1].seminar_dan_konser_button_title);
					$("#view_seminarDanKonser_url"+ i +"").text(seminarDanKonser[i+1].seminar_dan_konser_url);			
				}
			}
			else
			{
				$('#view_button_list_seminarDanKonser') .append("<div id='view_buttons_seminarDanKonser'><small>(tidak ada tombol)</small></div>");

			}

			
			if (seminarDanKonser[0].status == 0) 
			{
				var seminarDanKonserstatus = "Tidak Aktif";
			}
			else if (seminarDanKonser[0].status == 1) 
			{
				var seminarDanKonserstatus = "Aktif";
			}
			else
			{
				var seminarDanKonserstatus = "-";
			}

			$("#view_seminarDanKonser_status").text(seminarDanKonserstatus);

			(seminarDanKonser[0].active_date) ? $("#view_seminarDanKonser_active_date").text(seminarDanKonser[0].active_date)  :  $("#view_seminarDanKonser_active_date").text("-");
			(seminarDanKonser[0].expire_date) ? $("#view_seminarDanKonser_expire_date").text(seminarDanKonser[0].expire_date)  :  $("#view_seminarDanKonser_expire_date").text("-");
			(seminarDanKonser[0].user_create) ? $("#view_seminarDanKonser_user_create").text(seminarDanKonser[0].user_create)  :  $("#view_seminarDanKonser_user_create").text("-");
			(seminarDanKonser[0].user_create_date) ? $("#view_seminarDanKonser_user_create_date").text(seminarDanKonser[0].user_create_date)  :  $("#view_seminarDanKonser_user_create_date").text("-");
			(seminarDanKonser[0].user_update) ? $("#view_seminarDanKonser_user_update").text(seminarDanKonser[0].user_update)  :  $("#view_seminarDanKonser_user_update").text("-");
			(seminarDanKonser[0].user_update_date) ? $("#view_seminarDanKonser_user_update_date").text(seminarDanKonser[0].user_update_date)  :  $("#view_seminarDanKonser_user_update_date").text("-");	
			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_seminarDanKonser").modal("show");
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




function DeleteSeminarDanKonser(id) {

	$body = $("body");
	$body.addClass("loading");
	$.post(base_url_seminarDanKonser + "checkSeminarDanKonserFK.php",
	{
		id:id
	},
	function (data, status) {
		if(data > 0)
		{
			alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Form Event). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
			$body.removeClass("loading");
			return false;
		}
		var conf = confirm("Anda yakin ingin menghapus data?");
		if (conf == true) {
			var category = $('#categorySeminarDanKonser').val();

			$.post(base_url_seminarDanKonser + "deleteSeminarDanKonser.php", {
				id: id
			},
			function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus data!");
                  // reload seminarDanKonser by using readRecords();
                  readRecordsSeminarDanKonser(category);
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
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Read record by id
function GetSeminarDanKonserDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_seminarDanKonser_id").val(id);
	$('#update_buttons_seminarDanKonser').remove();

	$.post(base_url_seminarDanKonser + "readSeminarDanKonserDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var seminarDanKonser = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_seminarDanKonser_title").val(seminarDanKonser[0].seminar_dan_konser_title);
			CKEDITOR.instances['update_seminarDanKonser_info'].setData(seminarDanKonser[0].seminar_dan_konser_content);
			
			$('#update_button_list_seminarDanKonser') .append("<div id='update_buttons_seminarDanKonser'></div>");
			if(seminarDanKonser.button_count > 0)
			{					

				for(var i = 0; i<seminarDanKonser.button_count; i++)
				{
					var no = parseInt(i)+1;
					//append div id = listBtn#
					$('#update_buttons_seminarDanKonser').append("<div id='updateSeminarlistBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><br></div><br>");
					//append button to div listBtn#
					$('#updateSeminarlistBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateSeminarlistBtn"+ i +"').remove();>x</button></div>");
					//append input to div listBtn#
					$('#updateSeminarlistBtn'+ i +'').append("<small>label:</small><input type='text' placeholder='masukkan label tombol' name='update_seminar_dan_konser_button_title"+ i +"' id='update_seminar_dan_konser_button_title"+ i +"' class='form-control'>");
					$('#updateSeminarlistBtn'+ i +'').append("<small>url:</small><input type='text' placeholder='masukkan url tombol' name='update_seminarDanKonser_url"+ i +"' id='update_seminarDanKonser_url"+ i +"' class='form-control'><br>");
					// set the value
					$("#update_seminar_dan_konser_button_title"+ i +"").val(seminarDanKonser[i+1].seminar_dan_konser_button_title);
					$("#update_seminarDanKonser_url"+ i +"").val(seminarDanKonser[i+1].seminar_dan_konser_url);			
				}
				btnSeminarDanKonserIdxUpdate = seminarDanKonser.button_count;
			}
			else
			{
				$('#update_buttons_seminarDanKonser') .append("<small>(tidak ada tombol)</small>");

			}

			$("#update_seminarDanKonser_status").val(seminarDanKonser[0].status);
			$("#update_seminarDanKonser_active_date").val(seminarDanKonser[0].active_date);
			$("#update_seminarDanKonser_expire_date").val(seminarDanKonser[0].expire_date);

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});


	//  Open modal popup
	$("#update_modal_seminarDanKonser").modal("show");
}


function UpdateSeminarDanKonserDetails() {
	var validation = validasiSeminarKonserButtonList('');
	if(validation == "error")
	{
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}
	
	$body = $("body");
	$body.addClass("loading");

	var seminar_dan_konser_id = $("#update_seminarDanKonser_id").val();
	var seminar_dan_konser_title = $("#update_seminarDanKonser_title").val();
	var seminar_dan_konser_content = CKEDITOR.instances.update_seminarDanKonser_info.getData();
	var update_seminarDanKonser_status = $("#update_seminarDanKonser_status").val();
	var update_seminarDanKonser_active_date = $("#update_seminarDanKonser_active_date").val();
	var update_seminarDanKonser_expire_date = $("#update_seminarDanKonser_expire_date").val();

	var arrButtons = [];
	var arrUrlButtons = [];
	var buttons = document.querySelectorAll("#update_buttons_seminarDanKonser input");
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

	var category = $('#categorySeminarDanKonser').val();

	// Update details by requesting to the server using AJAX
	$.post(base_url_seminarDanKonser + "updateSeminarDanKonserDetails.php", 
	{
		seminar_dan_konser_id: seminar_dan_konser_id,
		seminar_dan_konser_title: seminar_dan_konser_title,
		seminar_dan_konser_content:seminar_dan_konser_content,
		arrButtons: arrButtons,
		arrUrlButtons:arrUrlButtons,
		update_seminarDanKonser_status: update_seminarDanKonser_status,
		update_seminarDanKonser_active_date: update_seminarDanKonser_active_date,
		update_seminarDanKonser_expire_date: update_seminarDanKonser_expire_date,


	},
	function (data, status) {
		if(data == "ERROR_FIELD_NULL")
		{
				// Remove CSS Class
				RemoveClassSeminarDanKonser('');

				ErrorEmptyFieldSeminarDanKonser('', seminar_dan_konser_title, seminar_dan_konser_content);
				$body.removeClass("loading");
			}

			else if (data == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassSeminarDanKonser('');
				ExpireDateSeminarDanKonserNotValid('');
				$body.removeClass("loading");
			}

			else if (data == "success")
			{	

				alert("Sukses ubah data " + seminar_dan_konser_title);
				// Validation Sukses
				// close the pop up
				$("#update_modal_seminarDanKonser").modal("hide");
				
				// Remove CSS Class
				RemoveClassSeminarDanKonser('');

				// read records again;
				readRecordsSeminarDanKonser(category);



				// clear fields from the popup
				clearRecordsSeminarDanKonser();
				$body.removeClass("loading");

			}
			else
			{
				alert("Gagal ubah data " + seminar_dan_konser_title);
				$body.removeClass("loading");
			}
		});
}

function sortSeminarDanKonser(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("seminarDanKonserTable");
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

