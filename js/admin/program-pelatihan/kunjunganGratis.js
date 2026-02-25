var base_url_kunjunganGratis = "../function/admin/program-pelatihan/";
// var base_url_kunjunganGratis_img = "../img/kunjunganGratis/";
var btnProgramPelatihanIdxAdd = 0;
var btnProgramPelatihanIdxUpdate = 0;


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#kunjunganGratisSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#kunjunganGratisSearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading");  

   	revenueId = revenue_id_global;
   	var keyword = $('#kunjunganGratisSearch').val();
   	var selectedClm = $('#kunjunganGratisFilter').val();
   	var dataCount = $('#kunjunganGratisDataCount').val();
   	var category = $('#categoryKunjunganGratis').val();

   	$.get(base_url_kunjunganGratis + "readKunjunganGratisRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#kunjunganGratisFilter').val(selectedClm);
   		$('#kunjunganGratisDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   $('#kunjunganGratisFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");

   	revenueId = revenue_id_global;
   	var keyword = $('#kunjunganGratisSearch').val();
   	var selectedClm = $('#kunjunganGratisFilter').val();
   	var dataCount = $('#kunjunganGratisDataCount').val();
   	var category = $('#categoryKunjunganGratis').val();


   	$.get(base_url_kunjunganGratis + "readKunjunganGratisRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#kunjunganGratisFilter').val(selectedClm);
   		$('#kunjunganGratisDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   $('#kunjunganGratisDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");

   	revenueId = revenue_id_global;
    var keyword = $('#kunjunganGratisSearch').val();
   	var selectedClm = $('#kunjunganGratisFilter').val();
   	var dataCount = $('#kunjunganGratisDataCount').val();
   	var category = $('#categoryKunjunganGratis').val();

   	$.get(base_url_kunjunganGratis + "readKunjunganGratisRecords.php",{
   		keyword: keyword,
        dataCount: dataCount,
   		revenueId: revenueId,
   		dataCount:dataCount,
   		category:category,

   	},function(data){
   		$('.records_content').html(data);
   		$('#kunjunganGratisFilter').val(selectedClm);
   		$('#kunjunganGratisDataCount').val(dataCount);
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
		var validation = validasiProgramPelatihanButtonList(status_data_value);

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#buttons_kunjunganGratis').children('.button_list').length; 
		var button_nums = btnProgramPelatihanIdxAdd;
		if(button_nums==0)
		{
			$('#buttons_kunjunganGratis small').remove();
			$('#button_list_kunjunganGratis') .append("<div id='buttons_kunjunganGratis'></div>");
		}
		var no = parseInt(button_nums)+1;
		//append div id = listBtn#
		$('#buttons_kunjunganGratis').append("<div id='listBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#listBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#listBtn"+ button_nums +"').remove();>x</button></div>");
		//append inpuy to div listBtn#
		$('#listBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='program_pelatihan_button_title"+ button_nums +"' id='program_pelatihan_button_title"+ button_nums +"' class='form-control'>");
		$('#listBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='kunjunganGratis_url"+ button_nums +"' id='kunjunganGratis_url"+ button_nums +"' class='form-control'>");
		btnProgramPelatihanIdxAdd++;
	}
	else if(data_status==1)
	{
		var validation = validasiProgramPelatihanButtonList('');

		if(validation == "error")
		{
			alert("Isi semua button field atau hapus yang tidak perlu !");
			return;
		}
		//count element														
		// var button_nums = $('#update_buttons_kunjunganGratis').children('.button_list').length;
		var button_nums = btnProgramPelatihanIdxUpdate;
		if(button_nums==0)
		{
			$('#update_buttons_kunjunganGratis small').remove();
			$('#update_button_list_kunjunganGratis') .append("<div id='update_buttons_kunjunganGratis'></div>");
		}
		var no = parseInt(button_nums)+1;

		//append div id = listBtn#
		$('#update_buttons_kunjunganGratis').append("<div id='updateListBtn"+ button_nums +"' class='form-group button_list'><label>Button "+ no +" :</label><hr></div>");
		//append button to div listBtn#
		$('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div>");
		//append input to div listBtn#
		$('#updateListBtn'+ button_nums +'').append("<small>label:</small><input type='text' maxlength='50' placeholder='masukkan label tombol' name='update_program_pelatihan_button_title"+ button_nums +"' id='update_program_pelatihan_button_title"+ button_nums +"' class='form-control'>");
		$('#updateListBtn'+ button_nums +'').append("<small>url:</small><input type='text' maxlength='100' placeholder='masukkan url tombol' name='update_kunjunganGratis_url"+ button_nums +"' id='update_kunjunganGratis_url"+ button_nums +"' class='form-control'>");
		btnProgramPelatihanIdxUpdate++;
	}
	else
	{
		alert("Terjadi kesalahan, harap reload halaman.")
	}
}

function validasiProgramPelatihanButtonList(status_data)
{
	RemoveClassKunjunganGratis(status_data);
	if(status_data == "add")
	{
		var status = "success";
		var buttons = document.querySelectorAll("#buttons_kunjunganGratis input");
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
		var buttons = document.querySelectorAll("#update_buttons_kunjunganGratis input");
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


function readRecordsProgramPelatihan(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#kunjunganGratisDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_kunjunganGratis + "readKunjunganGratisRecords.php", {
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
		$('#kunjunganGratisDataCount').val(dataCount);
		$body.removeClass("loading");
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

}

function readRecordsProgramPelatihan2(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$.get("../modal/admin/program-pelatihan/modalKunjunganGratis.php", {

   },
   function (data, status) {
      $("#active_modals").html(data);
    revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#kunjunganGratisDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_kunjunganGratis + "readKunjunganGratisRecords.php", {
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
		$('#kunjunganGratisDataCount').val(dataCount);
		$body.removeClass("loading");
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});
}


function AddRecordProgramPelatihan(category){
	
	var validation = validasiProgramPelatihanButtonList(status_data_value);

	if(validation == "error")
	{
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}

	$body = $("body");
	$body.addClass("loading");

	var program_pelatihan_category = category; 
	var program_pelatihan_title = $("#kunjunganGratis_title").val();
	var program_pelatihan_content = CKEDITOR.instances.kunjunganGratis_info.getData();

	var arrButtons = [];
	var arrUrlButtons = [];
	var button_nums = $('#buttons_kunjunganGratis').children('.button_list').length;
	var buttons = document.querySelectorAll("#buttons_kunjunganGratis input");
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


	var kunjunganGratis_status = $("#kunjunganGratis_status").val();
	var kunjunganGratis_active_date = $("#kunjunganGratis_active_date").val();
	var kunjunganGratis_expire_date = $("#kunjunganGratis_expire_date").val();



	$.post(base_url_kunjunganGratis + "addKunjunganGratisRecord.php",  {
		program_pelatihan_title: program_pelatihan_title,
		program_pelatihan_content: program_pelatihan_content,
		arrButtons: arrButtons,
		arrUrlButtons: arrUrlButtons,
		kunjunganGratis_status: kunjunganGratis_status,
		kunjunganGratis_active_date: kunjunganGratis_active_date,
		kunjunganGratis_expire_date: kunjunganGratis_expire_date,
		program_pelatihan_category: program_pelatihan_category,


	}, function(data, status){

		if(data == "ERROR_FIELD_NULL")
		{

			// Remove CSS Class
			RemoveClassKunjunganGratis(status_data_value);
			ErrorEmptyFieldKunjunganGratis(status_data_value, program_pelatihan_title,  program_pelatihan_content);
			$body.removeClass("loading");
		}

		else if (data == "ERROR_EXPIRE_DATE") 
		{
			// Remove CSS Class
			RemoveClassKunjunganGratis(status_data_value);
			ExpireDateKunjunganGratisNotValid(status_data_value);
			$body.removeClass("loading");
		}


		else if (data == "success") 
		{	
			alert("Sukses tambah data " + program_pelatihan_title);
			$('#add_modal_kunjunganGratis').modal("hide");

			// Remove CSS Class
			RemoveClassKunjunganGratis(status_data_value);

			// read records again;
			readRecordsProgramPelatihan(program_pelatihan_category);

			// clear fields from the popup
			clearRecordsKunjunganGratis();

			$body.removeClass("loading");
		}
		else
		{
			alert("Gagal tambah data " + program_pelatihan_title);
			$body.removeClass("loading");
		}
	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}


function clearRecordsKunjunganGratis()
{
	$('#buttons_kunjunganGratis').remove();

	document.getElementById("modalFormViewKunjunganGratis").reset();
	document.getElementById("modalFormUpdateKunjunganGratis").reset();
	document.getElementById("modalFormAddKunjunganGratis").reset();


	CKEDITOR.instances['kunjunganGratis_info'].setData('');
	CKEDITOR.instances['update_kunjunganGratis_info'].setData('');
	CKEDITOR.instances['view_kunjunganGratis_info'].setData('');

	btnProgramPelatihanIdxAdd = 0;
	btnProgramPelatihanIdxUpdate = 0;

}

function RemoveClassKunjunganGratis(status_data) {
	
	if (status_data == "add") 
	{
		$("#kunjunganGratis_title").removeClass('errorValidation');
		$("#kunjunganGratis_info_box").removeClass('errorValidation');
		$("#kunjunganGratis_active_date").removeClass('errorValidation');
		$("#kunjunganGratis_expire_date").removeClass('errorValidation');
		

		var buttons = document.querySelectorAll("#buttons_kunjunganGratis input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}

	}
	else
	{
		$("#update_kunjunganGratis_title").removeClass('errorValidation');
		$("#update_kunjunganGratis_info_box").removeClass('errorValidation');
		$("#update_kunjunganGratis_active_date").removeClass('errorValidation');
		$("#update_kunjunganGratis_expire_date").removeClass('errorValidation');
		

		var buttons = document.querySelectorAll("#update_buttons_kunjunganGratis input");
		for(var i = 0; i<buttons.length; i++)
		{
			var id = buttons[i].id;
			$("#" + id + "").removeClass('errorValidation');	
		}
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldKunjunganGratis(status_data, program_pelatihan_title, program_pelatihan_content) {

 	if (program_pelatihan_title == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#kunjunganGratis_title").addClass('errorValidation');
 			$("#kunjunganGratis_title").focus();
 		}
 		else
 		{
 			$("#update_kunjunganGratis_title").addClass('errorValidation');
 			$("#update_kunjunganGratis_title").focus();
 		}	
 	}

 	if (program_pelatihan_content == "") 
 	{
 		if(status_data == "add")
 		{
 			$("#kunjunganGratis_info_box").addClass('errorValidation');
 			$("#kunjunganGratis_info").focus();
 		}
 		else
 		{
 			$("#update_kunjunganGratis_info_box").addClass('errorValidation');
 			$("#update_kunjunganGratis_info").focus();
 		}	
 	}

 	alert("Harap isi field yang ditandai!");

 }


 function ExpireDateKunjunganGratisNotValid(status_data) {


 	if (status_data == "add") 
 	{
 		$("#kunjunganGratis_expire_date").addClass('errorValidation');
 		$("#kunjunganGratis_expire_date").focus();
 	}
 	else
 	{
 		$("#update_kunjunganGratis_expire_date").addClass('errorValidation');
 		$("#update_kunjunganGratis_expire_date").focus();
 	}
 	alert("Harap isi tanggal yang valid!");

 }

// View data by id
function ViewDataKunjunganGratis(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");
	$('#view_buttons_kunjunganGratis').remove();

	$.post(base_url_kunjunganGratis + "readKunjunganGratisDetails.php",
	{
		id:id
	},
	function (data, status) {
			// Parse json data
			var kunjunganGratis = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(kunjunganGratis[0].program_pelatihan_title) ? $("#view_kunjunganGratis_title").text(kunjunganGratis[0].program_pelatihan_title)  :  $("#view_kunjunganGratis_title").text("-");

			(kunjunganGratis[0].program_pelatihan_content) ? CKEDITOR.instances['view_kunjunganGratis_info'].setData(kunjunganGratis[0].program_pelatihan_content)  :  CKEDITOR.instances['view_kunjunganGratis_info'].setData("-");

			// CKEDITOR.instances['view_program_pelatihan_content'].setData(kunjunganGratis[0].program_pelatihan_content);

			if(kunjunganGratis.button_count > 0)
			{					
				$('#view_button_list_kunjunganGratis') .append("<div id='view_buttons_kunjunganGratis'></div>");

				for(var i = 0; i<kunjunganGratis.button_count; i++)
				{
					var no = parseInt(i)+1;
					$('#view_buttons_kunjunganGratis').append("<div id='viewListBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><br></div>");
					$('#viewListBtn'+ i +'').append("<small>label:</small><label name='view_program_pelatihan_button_title"+ i +"' id='view_program_pelatihan_button_title"+ i +"' class='form-control'>");
					$('#viewListBtn'+ i +'').append("<small>url:</small><label name='view_kunjunganGratis_url"+ i +"' id='view_kunjunganGratis_url"+ i +"' class='form-control'>");
					$("#view_program_pelatihan_button_title"+ i +"").text(kunjunganGratis[i+1].program_pelatihan_button_title);
					$("#view_kunjunganGratis_url"+ i +"").text(kunjunganGratis[i+1].program_pelatihan_url);			
				}
			}
			else
			{
				$('#view_button_list_kunjunganGratis') .append("<div id='view_buttons_kunjunganGratis'><small>(tidak ada tombol)</small></div>");

			}

			
			if (kunjunganGratis[0].status == 0) 
			{
				var kunjunganGratisstatus = "Tidak Aktif";
			}
			else if (kunjunganGratis[0].status == 1) 
			{
				var kunjunganGratisstatus = "Aktif";
			}
			else
			{
				var kunjunganGratisstatus = "-";
			}

			$("#view_kunjunganGratis_status").text(kunjunganGratisstatus);

			(kunjunganGratis[0].active_date) ? $("#view_kunjunganGratis_active_date").text(kunjunganGratis[0].active_date)  :  $("#view_kunjunganGratis_active_date").text("-");
			(kunjunganGratis[0].expire_date) ? $("#view_kunjunganGratis_expire_date").text(kunjunganGratis[0].expire_date)  :  $("#view_kunjunganGratis_expire_date").text("-");
			(kunjunganGratis[0].user_create) ? $("#view_kunjunganGratis_user_create").text(kunjunganGratis[0].user_create)  :  $("#view_kunjunganGratis_user_create").text("-");
			(kunjunganGratis[0].user_create_date) ? $("#view_kunjunganGratis_user_create_date").text(kunjunganGratis[0].user_create_date)  :  $("#view_kunjunganGratis_user_create_date").text("-");
			(kunjunganGratis[0].user_update) ? $("#view_kunjunganGratis_user_update").text(kunjunganGratis[0].user_update)  :  $("#view_kunjunganGratis_user_update").text("-");
			(kunjunganGratis[0].user_update_date) ? $("#view_kunjunganGratis_user_update_date").text(kunjunganGratis[0].user_update_date)  :  $("#view_kunjunganGratis_user_update_date").text("-");	
			
			$body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });    
	//  Open modal popup
	$("#view_modal_kunjunganGratis").modal("show");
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




function DeleteKunjunganGratis(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Apakah Anda yakin ingin menghapus data?");
	if (conf == true) {
		var category = $('#categoryKunjunganGratis').val();

		$.post(base_url_kunjunganGratis + "deleteKunjunganGratis.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus data!");
                  // reload kunjunganGratis by using readRecords();
                  readRecordsProgramPelatihan(category);
                  $body.removeClass("loading");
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
function GetKunjunganGratisDetails(id) {

    $body = $("body");
    $body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_kunjunganGratis_id").val(id);
	$('#update_buttons_kunjunganGratis').remove();

	$.post(base_url_kunjunganGratis + "readKunjunganGratisDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var kunjunganGratis = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_kunjunganGratis_title").val(kunjunganGratis[0].program_pelatihan_title);
			CKEDITOR.instances['update_kunjunganGratis_info'].setData(kunjunganGratis[0].program_pelatihan_content);
			
			$('#update_button_list_kunjunganGratis') .append("<div id='update_buttons_kunjunganGratis'></div>");
			if(kunjunganGratis.button_count > 0)
			{					

				for(var i = 0; i<kunjunganGratis.button_count; i++)
				{
					var no = parseInt(i)+1;
					//append div id = listBtn#
					$('#update_buttons_kunjunganGratis').append("<div id='updateListBtn"+ i +"' class='form-group button_list'><label>Button "+ no +" :</label><br></div><br>");
					//append button to div listBtn#
					$('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div>");
					//append input to div listBtn#
					$('#updateListBtn'+ i +'').append("<small>label:</small><input type='text' placeholder='masukkan label tombol' name='update_program_pelatihan_button_title"+ i +"' id='update_program_pelatihan_button_title"+ i +"' class='form-control'>");
					$('#updateListBtn'+ i +'').append("<small>url:</small><input type='text' placeholder='masukkan url tombol' name='update_kunjunganGratis_url"+ i +"' id='update_kunjunganGratis_url"+ i +"' class='form-control'><br>");
					// set the value
					$("#update_program_pelatihan_button_title"+ i +"").val(kunjunganGratis[i+1].program_pelatihan_button_title);
					$("#update_kunjunganGratis_url"+ i +"").val(kunjunganGratis[i+1].program_pelatihan_url);			
				}
				btnProgramPelatihanIdxUpdate = kunjunganGratis.button_count;
			}
			else
			{
				$('#update_buttons_kunjunganGratis') .append("<small>(tidak ada tombol)</small>");

			}

			$("#update_kunjunganGratis_status").val(kunjunganGratis[0].status);
			$("#update_kunjunganGratis_active_date").val(kunjunganGratis[0].active_date);
			$("#update_kunjunganGratis_expire_date").val(kunjunganGratis[0].expire_date);

            $body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });   

	//  Open modal popup
	$("#update_modal_kunjunganGratis").modal("show");
}


function UpdateKunjunganGratisDetails() {
	var validation = validasiProgramPelatihanButtonList('');
	if(validation == "error")
	{
		alert("Isi semua button field atau hapus yang tidak perlu !");
		return;
	}
	
	$body = $("body");
	$body.addClass("loading");

	var program_pelatihan_id = $("#update_kunjunganGratis_id").val();
	var program_pelatihan_title = $("#update_kunjunganGratis_title").val();
	var program_pelatihan_content = CKEDITOR.instances.update_kunjunganGratis_info.getData();
	var update_kunjunganGratis_status = $("#update_kunjunganGratis_status").val();
	var update_kunjunganGratis_active_date = $("#update_kunjunganGratis_active_date").val();
	var update_kunjunganGratis_expire_date = $("#update_kunjunganGratis_expire_date").val();

	var arrButtons = [];
	var arrUrlButtons = [];
	var buttons = document.querySelectorAll("#update_buttons_kunjunganGratis input");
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

	var category = $('#categoryKunjunganGratis').val();

	// Update details by requesting to the server using AJAX
	$.post(base_url_kunjunganGratis + "updateKunjunganGratisDetails.php", 
	{
		program_pelatihan_id: program_pelatihan_id,
		program_pelatihan_title: program_pelatihan_title,
		program_pelatihan_content:program_pelatihan_content,
		arrButtons: arrButtons,
		arrUrlButtons:arrUrlButtons,
		update_kunjunganGratis_status: update_kunjunganGratis_status,
		update_kunjunganGratis_active_date: update_kunjunganGratis_active_date,
		update_kunjunganGratis_expire_date: update_kunjunganGratis_expire_date,


	},
	function (data, status) {
		if(data == "ERROR_FIELD_NULL")
		{
				// Remove CSS Class
				RemoveClassKunjunganGratis('');

				ErrorEmptyFieldKunjunganGratis('', program_pelatihan_title, program_pelatihan_content);
				$body.removeClass("loading");
			}

			else if (data == "ERROR_EXPIRE_DATE") 
			{
				// Remove CSS Class
				RemoveClassKunjunganGratis('');
				ExpireDateKunjunganGratisNotValid('');
				$body.removeClass("loading");
			}

			else if (data == "success")
			{	

				alert("Sukses ubah data " + program_pelatihan_title);
				// Validation Success
				// close the pop up
				$("#update_modal_kunjunganGratis").modal("hide");
				
				// Remove CSS Class
				RemoveClassKunjunganGratis('');

				// read records again;
				readRecordsProgramPelatihan(category);



				// clear fields from the popup
				clearRecordsKunjunganGratis();
				$body.removeClass("loading");
			}
			else
			{
				alert("Gagal ubah data " + program_pelatihan_title);
				$body.removeClass("loading");
			}
		})
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
}

function sortKunjunganGratis(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("kunjunganGratisTable");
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

