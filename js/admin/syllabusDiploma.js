var base_url_syllabusDiploma = "../function/admin/syllabus-diploma/";
var base_url_syllabus_img = "../img/syllabus/";
var base_url_file = "../files/";


// SEARCH - FILTER
$(document).ready(function()
{ 

   $('#syllabusDiploma_genre_name').change(function()
   {

   	$body = $("body");
   	$body.addClass("loading");

   	var id = $('#syllabusDiploma_genre_name').val();

   	$.post(base_url_instrument + "readInstrumentSelect.php", 
   	{
   		id: id,

   	},
   	function (data, status) {   
   		$("#syllabusDiploma_instrument_name").html(data);
   		$body.removeClass("loading");
   	}
   	)
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});

   });

   $('#update_modal_syllabusDiploma').on('hidden.bs.modal', function () {
   	clearRecordsSyllabusDiploma();
   	RemoveClassSyllabusDiploma();
   })

   $('#view_modal_syllabusDiploma').on('hidden.bs.modal', function () {
   	clearRecordsSyllabusDiploma();
   	RemoveClassSyllabusDiploma();

   })

   function setFileSelect(file_category){

   	$body = $("body");
   	$body.addClass("loading");

   	$.post(base_url_file + "readFileListSelect.php", 
   	{
   		file_category:file_category
   	},
   	function (data, status) {   
   		$('.syllabus-select').html(data);
   		$body.removeClass("loading");
   	}
   	)
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});

   }


});

$('#syllabusDiploma_detail_1_button').change(function()
{
	if($('#syllabusDiploma_detail_1_button').val() == 0) {
		$("#syllabusDiploma_detail_1_button_toggle").hide();

	} else if($('#syllabusDiploma_detail_1_button').val() == 1) {       
		$("#syllabusDiploma_detail_1_button_toggle").show();
	}
});

// DIGITAL SYLLABUS UPDATE
$('#syllabusDiploma_digital_detail_1_button').change(function()
{
	if($('#syllabusDiploma_digital_detail_1_button').val() == 0) {
		$("#syllabusDiploma_digital_detail_1_button_toggle").hide();

	} else if($('#syllabusDiploma_digital_detail_1_button').val() == 1) {       
		$("#syllabusDiploma_digital_detail_1_button_toggle").show();
	}
});

$('#syllabusDiploma_detail_2_button').change(function()
{

	if($('#syllabusDiploma_detail_2_button').val() == 0) {
		$("#syllabusDiploma_detail_2_button_toggle").hide();
	} else if($('#syllabusDiploma_detail_2_button').val() == 1) {       
		$("#syllabusDiploma_detail_2_button_toggle").show();
	}
});

$('#syllabusDiploma_detail_3_button').change(function()
{
	if($('#syllabusDiploma_detail_3_button').val() == 0) {
		$("#syllabusDiploma_detail_3_button_toggle").hide();
	} else if($('#syllabusDiploma_detail_3_button').val() == 1) {       
		$("#syllabusDiploma_detail_3_button_toggle").show();
	}
});

$('#update_syllabusDiploma_detail_1_button').change(function()
{
	if($('#update_syllabusDiploma_detail_1_button').val() == 0) {
		$("#update_syllabusDiploma_detail_1_button_toggle").hide();
	} else if($('#update_syllabusDiploma_detail_1_button').val() == 1) {       
		$("#update_syllabusDiploma_detail_1_button_toggle").show();
	}
});

// DIGITAL SYLLABUS UPDATE
$('#update_syllabusDiploma_digital_detail_1_button').change(function()
{
	if($('#update_syllabusDiploma_digital_detail_1_button').val() == 0) {
		$("#update_syllabusDiploma_digital_detail_1_button_toggle").hide();
	} else if($('#update_syllabusDiploma_digital_detail_1_button').val() == 1) {       
		$("#update_syllabusDiploma_digital_detail_1_button_toggle").show();
	}
});

$('#update_syllabusDiploma_detail_2_button').change(function()
{
	if($('#update_syllabusDiploma_detail_2_button').val() == 0) {
		$("#update_syllabusDiploma_detail_2_button_toggle").hide();
	} else if($('#update_syllabusDiploma_detail_2_button').val() == 1) {       
		$("#update_syllabusDiploma_detail_2_button_toggle").show();
	}
});

$('#update_syllabusDiploma_detail_3_button').change(function()
{
	if($('update_syllabusDiploma_detail_3_button').val() == 0) {
		$("#update_syllabusDiploma_detail_3_button_toggle").hide();
	} else if($('#update_syllabusDiploma_detail_3_button').val() == 1) {       
		$("#update_syllabusDiploma_detail_3_button_toggle").show();
	}
});



function readRecordsSyllabusDiploma() {
	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	$.get(base_url_syllabusDiploma + "readSyllabusDiplomaRecords.php", {
		revenueId: revenueId,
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


function AddRecordSyllabusDiploma(){
	
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormAddSyllabusDiploma')[0]; 
	var formData = new FormData(form);

	var exam_id = $("#syllabusDiploma_level_diploma").val();
	var genre_id = $("#syllabusDiploma_genre_name").val();
	var instrument_id = $("#syllabusDiploma_instrument_name").val();
	var syllabus_diploma_title = $("#syllabusDiploma_title").val();
	var syllabus_diploma_sub_title = $("#syllabusDiploma_sub_title").val();
	var syllabus_image = null;
	var grade_exam_image = null;

	// PERFORM
	var detail_title_1 = $("#syllabusDiploma_detail_1_title").text();
	var detail_paragraph_1 = $("#syllabusDiploma_detail_1_info").val();
	
  //Normal Syllabus PERFORM
    var	syllabus_file_1 = $("#syllabusDiploma_detail_1_file").val();
	var button_1 = $("#syllabusDiploma_detail_1_button").val();
	var button_title_1 = $("#syllabusDiploma_detail_1_button_title").val();
	var button_color_1 = $("#syllabusDiploma_detail_1_button_background_color").val();
	var font_button_color_1 = $("#syllabusDiploma_detail_1_button_font_color").val();
  
  //Digital Syllabus PERFORM
    var	syllabus_digital_file_1 = $("#syllabusDiploma_digital_detail_1_file").val();
	var button_digital_1 = $("#syllabusDiploma_digital_detail_1_button").val();
	var button_title_digital_1 = $("#syllabusDiploma_digital_detail_1_button_title").val();
	var button_color_digital_1 = $("#syllabusDiploma_digital_detail_1_button_background_color").val();
	var font_button_color_digital_1 = $("#syllabusDiploma_digital_detail_1_button_font_color").val();

	// TEACHING
	var detail_title_2 = $("#syllabusDiploma_detail_2_title").text();
	var detail_paragraph_2 = $("#syllabusDiploma_detail_2_info").val();
	var	syllabus_file_2 = $("#syllabusDiploma_detail_2_file").val();
	var button_2 = $("#syllabusDiploma_detail_2_button").val();
	var button_title_2 = $("#syllabusDiploma_detail_2_button_title").val();
	var button_color_2 = $("#syllabusDiploma_detail_2_button_background_color").val();
	var font_button_color_2 = $("#syllabusDiploma_detail_2_button_font_color").val();

	// THEORY
	var detail_title_3 = $("#syllabusDiploma_detail_3_title").text();
	var detail_paragraph_3 = $("#syllabusDiploma_detail_3_info").val();
	var	syllabus_file_3 = $("#syllabusDiploma_detail_3_file").val();
	var button_3 = $("#syllabusDiploma_detail_3_button").val();
	var button_title_3 = $("#syllabusDiploma_detail_3_button_title").val();
	var button_color_3 = $("#syllabusDiploma_detail_3_button_background_color").val();
	var font_button_color_3 = $("#syllabusDiploma_detail_3_button_font_color").val();	

	// DATA VALIDATION
	if(genre_id == "" || instrument_id == "" || syllabus_diploma_title == "" || syllabus_diploma_sub_title == "")
	{
		RemoveClassSyllabusDiploma(status_data_value);
		ErrorEmptyFieldSyllabusDiploma(status_data_value, genre_id, instrument_id, syllabus_diploma_title,syllabus_diploma_sub_title);
		$body.removeClass("loading");
		return false;
	}
	
	if(button_1 == '1')
	{
	    if(button_title_1 == "" || button_color_1 == "" || font_button_color_1 == "" || syllabus_file_1 == "")
	    {
	        RemoveClassSyllabusDiploma(status_data_value);
		    ErrorEmptyFieldSyllabusDiplomaButton(status_data_value, "detail_1");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_digital_1 == '1')
	{
	    if(button_title_digital_1 == "" || button_color_digital_1 == "" || font_button_color_digital_1 == "" || syllabus_digital_file_1 == "")
	    {
	        RemoveClassSyllabusDiploma(status_data_value);
		    ErrorEmptyFieldSyllabusDiplomaButton(status_data_value, "digital_detail_1");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_2 == '1')
	{
	    if(button_title_2 == "" || button_color_2 == "" || font_button_color_2 == "" || syllabus_file_2 == "")
	    {
	        RemoveClassSyllabusDiploma(status_data_value);
		    ErrorEmptyFieldSyllabusDiplomaButton(status_data_value, "detail_2");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_3 == '1')
	{
	    if(button_title_3 == "" || button_color_3 == "" || font_button_color_3 == "" || syllabus_file_3 == "")
	    {
	        RemoveClassSyllabusDiploma(status_data_value);
		    ErrorEmptyFieldSyllabusDiplomaButton(status_data_value, "detail_3");
		    $body.removeClass("loading");
		    return false;
	    }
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
		url: base_url_syllabusDiploma + "addSyllabusDiplomaRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			$('#progressBar').text('');
			RemoveClassSyllabusDiploma(status_data_value);
			if(response == "ERROR_SYLLABUS_EXIST")
			{
				$("#syllabusDiploma_genre_name").addClass('errorValidation');
				$("#syllabusDiploma_instrument_name").addClass('errorValidation');
				$("#syllabusDiploma_genre_name").focus();
				alert("Silabus sudah ada");
				$body.removeClass("loading");
			}
			else if (response == "ERROR_IMAGE_SIZE") 
			{
				alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
				$body.removeClass("loading");
			}

			else if (response == "success")
			{	

				alert("Sukses tambah data silabus " );
                        // Validation Sukses
                        // close the pop up
                        $("#add_modal_syllabusDiploma").modal("hide");
                        
                        // Remove CSS Class
                        RemoveClassSyllabusDiploma(status_data_value);

                        // read records again;
                        readRecordsSyllabusDiploma();

                        // clear fields from the popup
                        clearRecordsSyllabusDiploma();
                        $body.removeClass("loading");
                    }
                    else
                    {
                    	alert("Gagal tambah data silabus " );
                    	$body.removeClass("loading");
                    }
                },fail: function(xhr, status, error){
                	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
                }

            });
}

function ErrorEmptyFieldSyllabusDiploma(status_data, genre_id, instrument_id, syllabus_diploma_title,syllabus_diploma_sub_title) {
	if (genre_id == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusDiploma_genre_name").addClass('errorValidation');
			$("#syllabusDiploma_genre_name").focus();
		}
		else
		{
			$("#update_syllabusDiploma_genre_name").addClass('errorValidation');
			$("#update_syllabusDiploma_genre_name").focus();
		}  
	}

	if (instrument_id == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusDiploma_instrument_name").addClass('errorValidation');
			$("#syllabusDiploma_instrument_name").focus();
		}
		else
		{
			$("#update_syllabusDiploma_instrument_name").addClass('errorValidation');
			$("#update_syllabusDiploma_instrument_name").focus();
		}  
	}


	if (syllabus_diploma_title == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusDiploma_title").addClass('errorValidation');
			$("#syllabusDiploma_title").focus();
		}
		else
		{
			$("#update_syllabusDiploma_title").addClass('errorValidation');
			$("#update_syllabusDiploma_title").focus();
		}  
	}

	if (syllabus_diploma_sub_title == "") 
	{
		if(status_data == "add")
		{
			$("#syllabusDiploma_sub_title").addClass('errorValidation');
			$("#syllabusDiploma_sub_title").focus();
		}
		else
		{
			$("#update_syllabusDiploma_sub_title").addClass('errorValidation');
			$("#update_syllabusDiploma_sub_title").focus();
		}  
	}

	alert("Harap untuk mengisi field yang ditandai")
}

function ErrorEmptyFieldSyllabusDiplomaButton(status_data, button_id) {
// 	if (button_id == "1") 
// 	{
		if(status_data == "add")
		{
			$("#syllabusDiploma_" + button_id + "_button_box").addClass('errorValidation');
			$("#syllabusDiploma_" + button_id + "_button").focus();
		}
		else
		{
			$("#update_syllabusDiploma_" + button_id + "_button_box").addClass('errorValidation');
			$("#update_syllabusDiploma_" + button_id + "_button").focus();
		}  
// 	}
	
// 	if (button_id == "button_digital_1") 
// 	{
// 		if(status_data == "add")
// 		{
// 			$("#syllabusDiploma_digital_detail_1_button_box").addClass('errorValidation');
// 			$("#syllabusDiploma_digital_detail_1_button_title").focus();
// 		}
// 		else
// 		{
// 			$("#update_syllabusDiploma_digital_detail_1_button_box").addClass('errorValidation');
// 			$("#update_syllabusDiploma_digital_detail_1_button_title").focus();
// 		}  
// 	}
	

	alert("Harap untuk mengisi field yang masih kosong")
}

function ErrorEmptyImageSyllabusDiploma() 
{

	$("#syllabusDiploma_grade_exam_image_box").addClass('errorValidation');
	$("#syllabusDiploma_grade_exam_image").focus();
	
	alert("Harap pilih file gambar silabus");
}

function clearRecordsSyllabusDiploma()
{
	document.getElementById("modalFormViewSyllabusDiploma").reset();
	document.getElementById("modalFormUpdateSyllabusDiploma").reset();
	document.getElementById("modalFormAddSyllabusDiploma").reset();

	$('#update_syllabusDiploma_image_img').attr('src', "");
	$('#update_syllabusDiploma_grade_exam_image_img').attr('src', "");

	$('#view_syllabusDiploma_image_img').attr('src', "");
	$('#view_syllabusDiploma_grade_exam_image_img').attr('src', "");

	$('#syllabusDiploma_image_img').attr('src', "");
	$('#syllabusDiploma_grade_exam_image_img').attr('src', "");
	
	$("#syllabusDiploma_detail_1_button_toggle").hide();
	$("#syllabusDiploma_digital_detail_1_button_toggle").hide();
	
	$("#syllabusDiploma_detail_2_button_toggle").hide();
	$("#syllabusDiploma_detail_3_button_toggle").hide();




}

function RemoveClassSyllabusDiploma(status_data) {
	
	// if (status_data == "add") 
	// {
		$('#syllabusDiploma_grade_exam_image_box').removeClass('errorValidation');
		$("#syllabusDiploma_genre_name").removeClass('errorValidation');
		$("#syllabusDiploma_instrument_name").removeClass('errorValidation');
		$("#syllabusDiploma_title").removeClass('errorValidation');
		$("#syllabusDiploma_sub_title").removeClass('errorValidation');
		$("#syllabusDiploma_detail_1_info").removeClass('errorValidation');
		$("#syllabusDiploma_detail_2_info").removeClass('errorValidation');
		$("#syllabusDiploma_detail_3_info").removeClass('errorValidation');
		
		$("#syllabusDiploma_detail_1_button_box").removeClass('errorValidation');
		$("#syllabusDiploma_digital_detail_1_button_box").removeClass('errorValidation');
		$("#syllabusDiploma_detail_2_button_box").removeClass('errorValidation');
		$("#syllabusDiploma_detail_3_button_box").removeClass('errorValidation');
		// $("#syllabusDiploma_expire_date").removeClass('errorValidation');
	// }
	// else
	// {
		$("#update_syllabusDiploma_genre_name").removeClass('errorValidation');
		$("#update_syllabusDiploma_instrument_name").removeClass('errorValidation');
		$("#update_syllabusDiploma_title").removeClass('errorValidation');
		$("#update_syllabusDiploma_sub_title").removeClass('errorValidation');
		$("#update_syllabusDiploma_detail_1_info").removeClass('errorValidation');
		$("#update_syllabusDiploma_detail_2_info").removeClass('errorValidation');
		$("#update_syllabusDiploma_detail_3_info").removeClass('errorValidation');
		
		$("#update_syllabusDiploma_detail_1_button_box").removeClass('errorValidation');
		$("#update_syllabusDiploma_digital_detail_1_button_box").removeClass('errorValidation');
		$("#update_syllabusDiploma_detail_2_button_box").removeClass('errorValidation');
		$("#update_syllabusDiploma_detail_3_button_box").removeClass('errorValidation');
		// $("#update_syllabusDiploma_expire_date").removeClass('errorValidation');
// 
	// }
}

// View data by id
function ViewDataSyllabusDiploma(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.ajax(
	{

		type: "POST",
		dataType: "json",
		url: base_url_syllabusDiploma + "readSyllabusDiplomaDetails.php",
		data: { id:id },
		success: function( data ) 
		{ 
   
			var syllabusDiploma = data;
          // var syllabusDiploma = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(syllabusDiploma[0].exam_name) ? $("#view_syllabusDiploma_level_diploma").text(syllabusDiploma[0].exam_name)  :  $("#view_syllabusDiploma_level_diploma").text("-");
			(syllabusDiploma[0].instrument_name) ? $("#view_syllabusDiploma_instrument_name").text(syllabusDiploma[0].instrument_name)  :  $("#view_syllabusDiploma_instrument_name").text("-");
			(syllabusDiploma[0].genre_name) ? $("#view_syllabusDiploma_genre_name").text(syllabusDiploma[0].genre_name)  :  $("#view_syllabusDiploma_genre_name").text("-");
			
			(syllabusDiploma[0].syllabus_diploma_title) ? $("#view_syllabusDiploma_title").text(syllabusDiploma[0].syllabus_diploma_title)  :  $("#view_syllabusDiploma_title").text("-");
			(syllabusDiploma[0].syllabus_diploma_subtitle) ? $("#view_syllabusDiploma_sub_title").text(syllabusDiploma[0].syllabus_diploma_subtitle)  :  $("#view_syllabusDiploma_sub_title").text("-");

			//From table detail
			(syllabusDiploma[1].detail_paragraph) ? $("#view_syllabusDiploma_detail_1_info").text(syllabusDiploma[1].detail_paragraph)  :  $("#view_syllabusDiploma_detail_1_info").text("-");
			(syllabusDiploma[2].detail_paragraph) ? $("#view_syllabusDiploma_detail_2_info").text(syllabusDiploma[2].detail_paragraph)  :  $("#view_syllabusDiploma_detail_2_info").text("-");
			(syllabusDiploma[3].detail_paragraph) ? $("#view_syllabusDiploma_detail_3_info").text(syllabusDiploma[3].detail_paragraph)  :  $("#view_syllabusDiploma_detail_3_info").text("-");

			//(syllabusDiploma[1].file_id) ? $("#view_syllabusDiploma_detail_1_file").text(syllabusDiploma[1].file_url)  :  $("#view_syllabusDiploma_detail_1_file").text("-");
      //(syllabusDiploma[1].file_id_digital) ? $("#view_syllabusDiploma_digital_detail_1_file").text(syllabusDiploma[1].file_url_digital)  :  $("#view_syllabusDiploma_digital_detail_1_file").text("-");
			//(syllabusDiploma[2].file_id) ? $("#view_syllabusDiploma_detail_2_file").text(syllabusDiploma[2].file_url)  :  $("#view_syllabusDiploma_detail_2_file").text("-");
			//(syllabusDiploma[3].file_id) ? $("#view_syllabusDiploma_detail_3_file").text(syllabusDiploma[3].file_url)  :  $("#view_syllabusDiploma_detail_3_file").text("-");
      
      (syllabusDiploma[1].file_id) ? $("#view_syllabusDiploma_detail_1_file").text(syllabusDiploma[1].file_name)  :  $("#view_syllabusDiploma_detail_1_file").text("-");
      (syllabusDiploma[1].file_id_digital) ? $("#view_syllabusDiploma_digital_detail_1_file").text(syllabusDiploma[1].file_name_digital)  :  $("#view_syllabusDiploma_digital_detail_1_file").text("-");
			(syllabusDiploma[2].file_id) ? $("#view_syllabusDiploma_detail_2_file").text(syllabusDiploma[2].file_name)  :  $("#view_syllabusDiploma_detail_2_file").text("-");
			(syllabusDiploma[3].file_id) ? $("#view_syllabusDiploma_detail_3_file").text(syllabusDiploma[3].file_name)  :  $("#view_syllabusDiploma_detail_3_file").text("-");
      

			(syllabusDiploma[1].button) ? ((syllabusDiploma[1].button) == '1' ? $("#view_syllabusDiploma_detail_1_button").text('True') && $("#view_syllabusDiploma_detail_1_button_toggle").show() : $("#view_syllabusDiploma_detail_1_button").text('False') && $("#view_syllabusDiploma_detail_1_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_1_button").val("");
			
			(syllabusDiploma[1].button_digital) ? ((syllabusDiploma[1].button_digital) == '1' ? $("#view_syllabusDiploma_digital_detail_1_button").text('True') && $("#view_syllabusDiploma_digital_detail_1_button_toggle").show() : $("#view_syllabusDiploma_digital_detail_1_button").text('False') && $("#view_syllabusDiploma_digital_detail_1_button_toggle").hide())  :  $("#view_syllabusDiploma_digital_detail_1_button").val("");

			(syllabusDiploma[2].button) ? ((syllabusDiploma[2].button) == '1' ? $("#view_syllabusDiploma_detail_2_button").text('True') && $("#view_syllabusDiploma_detail_2_button_toggle").show() : $("#view_syllabusDiploma_detail_2_button").text('False') && $("#view_syllabusDiploma_detail_2_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_1_button").val("");
			
			(syllabusDiploma[3].button) ? ((syllabusDiploma[3].button) == '1' ? $("#view_syllabusDiploma_detail_3_button").text('True') && $("#view_syllabusDiploma_detail_3_button_toggle").show() : $("#view_syllabusDiploma_detail_3_button").text('False') && $("#view_syllabusDiploma_detail_3_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_1_button").val("");

			(syllabusDiploma[1].button_title) ? $("#view_syllabusDiploma_detail_1_button_title").text(syllabusDiploma[1].button_title) :  $("#view_syllabusDiploma_detail_1_button_title").text("-");
			(syllabusDiploma[1].button_title_digital) ? $("#view_syllabusDiploma_digital_detail_1_button_title").text(syllabusDiploma[1].button_title_digital) :  $("#view_syllabusDiploma_digital_detail_1_button_title").text("-");
			(syllabusDiploma[2].button_title) ? $("#view_syllabusDiploma_detail_2_button_title").text(syllabusDiploma[2].button_title) :  $("#view_syllabusDiploma_detail_2_button_title").text("-");
			(syllabusDiploma[3].button_title) ? $("#view_syllabusDiploma_detail_3_button_title").text(syllabusDiploma[3].button_title) :  $("#view_syllabusDiploma_detail_3_button_title").text("-");

			(syllabusDiploma[1].button_color) ? $("#view_syllabusDiploma_detail_1_button_background_color").text(syllabusDiploma[1].button_color) && $("#view_syllabusDiploma_detail_1_button_background_color_picker").val(syllabusDiploma[1].button_color) :  $("#view_syllabusDiploma_detail_1_button_background_color").text("-");
			(syllabusDiploma[1].button_color_digital) ? $("#view_syllabusDiploma_digital_detail_1_button_background_color").text(syllabusDiploma[1].button_color_digital) && $("#view_syllabusDiploma_digital_detail_1_button_background_color_picker").val(syllabusDiploma[1].button_color_digital) :  $("#view_syllabusDiploma_digital_detail_1_button_background_color").text("-");
			(syllabusDiploma[2].button_color) ? $("#view_syllabusDiploma_detail_2_button_background_color").text(syllabusDiploma[2].button_color) && $("#view_syllabusDiploma_detail_2_button_background_color_picker").val(syllabusDiploma[1].button_color) :  $("#view_syllabusDiploma_detail_2_button_background_color").text("-");
			(syllabusDiploma[3].button_color) ? $("#view_syllabusDiploma_detail_3_button_background_color").text(syllabusDiploma[3].button_color) && $("#view_syllabusDiploma_detail_3_button_background_color_picker").val(syllabusDiploma[1].button_color) :  $("#view_syllabusDiploma_detail_3_button_background_color").text("-");

			(syllabusDiploma[1].font_button_color) ? $("#view_syllabusDiploma_detail_1_button_font_color").text(syllabusDiploma[1].font_button_color) && $("#view_syllabusDiploma_detail_1_button_font_color_picker").val(syllabusDiploma[1].font_button_color) :  $("#view_syllabusDiploma_detail_1_button_font_color").text("-");
			(syllabusDiploma[1].font_button_color_digital) ? $("#view_syllabusDiploma_digital_detail_1_button_font_color").text(syllabusDiploma[1].font_button_color_digital) && $("#view_syllabusDiploma_digital_detail_1_button_font_color_picker").val(syllabusDiploma[1].font_button_color_digital) :  $("#view_syllabusDiploma_digital_detail_1_button_font_color").text("-");
			(syllabusDiploma[2].font_button_color) ? $("#view_syllabusDiploma_detail_2_button_font_color").text(syllabusDiploma[2].font_button_color) && $("#view_syllabusDiploma_detail_2_button_font_color_picker").val(syllabusDiploma[1].font_button_color) :  $("#view_syllabusDiploma_detail_2_button_font_color").text("-");
			(syllabusDiploma[3].font_button_color) ? $("#view_syllabusDiploma_detail_3_button_font_color").text(syllabusDiploma[3].font_button_color) && $("#view_syllabusDiploma_detail_3_button_font_color_picker").val(syllabusDiploma[1].font_button_color) :  $("#view_syllabusDiploma_detail_3_button_font_color").text("-");

			(syllabusDiploma[1].detail_title) ? $("#view_syllabusDiploma_detail_1_title").text(syllabusDiploma[1].detail_title)  :  $("#view_syllabusDiploma_detail_1_title").text("-");
			(syllabusDiploma[2].detail_title) ? $("#view_syllabusDiploma_detail_2_title").text(syllabusDiploma[2].detail_title)  :  $("#view_syllabusDiploma_detail_2_title").text("-");
			(syllabusDiploma[3].detail_title) ? $("#view_syllabusDiploma_detail_3_title").text(syllabusDiploma[3].detail_title)  :  $("#view_syllabusDiploma_detail_3_title").text("-");


			(syllabusDiploma[0].syllabus_image) ? $("#view_syllabusDiploma_image").text(syllabusDiploma[0].syllabus_image)  :  $("#view_syllabusDiploma_image").text("-");
			(syllabusDiploma[0].grade_exam_image) ? $("#view_syllabusDiploma_grade_exam_image").text(syllabusDiploma[0].grade_exam_image)  :  $("#view_syllabusDiploma_grade_exam_image").text("-");
			if(syllabusDiploma[0].syllabus_image)
				$('#view_syllabusDiploma_image_img').attr('src', base_url_syllabus_img+syllabusDiploma[0].syllabus_image);
			if(syllabusDiploma[0].grade_exam_image)
				$('#view_syllabusDiploma_grade_exam_image_img').attr('src', base_url_syllabus_img+syllabusDiploma[0].grade_exam_image);


			(syllabusDiploma[0].user_create) ? $("#view_syllabusDiploma_user_create").text(syllabusDiploma[0].user_create)  :  $("#view_syllabusDiploma_user_create").text("-");
			(syllabusDiploma[0].user_create_date) ? $("#view_syllabusDiploma_user_create_date").text(syllabusDiploma[0].user_create_date)  :  $("#view_syllabusDiploma_user_create_date").text("-");
			(syllabusDiploma[0].user_update) ? $("#view_syllabusDiploma_user_update").text(syllabusDiploma[0].user_update)  :  $("#view_syllabusDiploma_user_update").text("-");
			(syllabusDiploma[0].user_update_date) ? $("#view_syllabusDiploma_user_update_date").text(syllabusDiploma[0].user_update_date)  : $("#view_syllabusDiploma_user_update_date").text("-");
			
			
			$body.removeClass("loading");
		},fail: function(xhr, status, error){
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		}

		
	} );

	//  Open modal popup
	
	$("#view_modal_syllabusDiploma").modal("show");
}


function DeleteSyllabusDiploma(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus silabus ini?");
	if (conf == true) {

		DeleteImage(id, base_url_syllabus_img, "syllabus_image", "syllabus_diploma", "syllabus_diploma_id");
		DeleteImage(id, base_url_syllabus_img, "grade_exam_image", "syllabus_diploma", "syllabus_diploma_id");
		// DeleteImage(id, base_url_file, "syllabus_file", "syllabus", "syllabus_id");

		$.post(base_url_syllabusDiploma + "deleteSyllabusDiploma.php", {
			id: id
		},
		function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus Silabus!");
                  // reload syllabusDiploma by using readRecords();
                  readRecordsSyllabusDiploma();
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
function GetSyllabusDiplomaDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_syllabusDiploma_id").val(id);

	$.post(base_url_syllabusDiploma + "readSyllabusDiplomaDetails.php",
	{
		id:id
	},
	function (data, status) {
		

			// Parse json data
			var syllabusDiploma = JSON.parse(data);
			// Adding existing values to the modal popup fields
			$("#update_syllabusDiploma_level_diploma").val(syllabusDiploma[0].exam_name);
			$("#update_syllabusDiploma_genre_name").val(syllabusDiploma[0].genre_name);
			$("#update_syllabusDiploma_instrument_name").val(syllabusDiploma[0].instrument_name);

			$("#update_syllabusDiploma_title").val(syllabusDiploma[0].syllabus_diploma_title);
			$("#update_syllabusDiploma_sub_title").val(syllabusDiploma[0].syllabus_diploma_subtitle);

			// PERFORMANCE
			$("#update_syllabusDiploma_detail_1_title").text(syllabusDiploma[1].detail_title);
			$("#update_syllabusDiploma_detail_1_info").val(syllabusDiploma[1].detail_paragraph);
			$("#update_syllabusDiploma_detail_1_file").val(syllabusDiploma[1].file_id);
			(syllabusDiploma[1].button) ? ((syllabusDiploma[1].button) == '1' ? $("#update_syllabusDiploma_detail_1_button").val(1) && $("#update_syllabusDiploma_detail_1_button_toggle").show() : $("#update_syllabusDiploma_detail_1_button").val(0) && $("#update_syllabusDiploma_detail_1_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_1_button").val(0);
			$("#update_syllabusDiploma_detail_1_button_title").val(syllabusDiploma[1].button_title);			
			$("#update_syllabusDiploma_detail_1_button_background_color").val(syllabusDiploma[1].button_color);
			$("#update_syllabusDiploma_detail_1_button_background_color_picker").val(syllabusDiploma[1].button_color);
			$("#update_syllabusDiploma_detail_1_button_font_color").val(syllabusDiploma[1].font_button_color);
			$("#update_syllabusDiploma_detail_1_button_font_color_picker").val(syllabusDiploma[1].font_button_color);
			//PERFORMANCE DIGITAL
			$("#update_syllabusDiploma_digital_detail_1_file").val(syllabusDiploma[1].file_id_digital);
			(syllabusDiploma[1].button_digital) ? ((syllabusDiploma[1].button_digital) == '1' ? $("#update_syllabusDiploma_digital_detail_1_button").val(1) && $("#update_syllabusDiploma_digital_detail_1_button_toggle").show() : $("#update_syllabusDiploma_digital_detail_1_button").val(0) && $("#update_syllabusDiploma_digital_detail_1_button_toggle").hide())  :  $("#view_syllabusDiploma_digital_detail_1_button").val(0);
			$("#update_syllabusDiploma_digital_detail_1_button_title").val(syllabusDiploma[1].button_title_digital);			
			$("#update_syllabusDiploma_digital_detail_1_button_background_color").val(syllabusDiploma[1].button_color_digital);
			$("#update_syllabusDiploma_digital_detail_1_button_background_color_picker").val(syllabusDiploma[1].button_color_digital);
			$("#update_syllabusDiploma_digital_detail_1_button_font_color").val(syllabusDiploma[1].font_button_color_digital);
			$("#update_syllabusDiploma_digital_detail_1_button_font_color_picker").val(syllabusDiploma[1].font_button_color_digital);

			// TEACHING
			$("#update_syllabusDiploma_detail_2_title").text(syllabusDiploma[2].detail_title);
			$("#update_syllabusDiploma_detail_2_info").val(syllabusDiploma[2].detail_paragraph);
			$("#update_syllabusDiploma_detail_2_file").val(syllabusDiploma[2].file_id);
			(syllabusDiploma[2].button) ? ((syllabusDiploma[2].button) == '1' ? $("#update_syllabusDiploma_detail_2_button").val(1) && $("#update_syllabusDiploma_detail_2_button_toggle").show() : $("#update_syllabusDiploma_detail_2_button").val(0) && $("#update_syllabusDiploma_detail_2_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_2_button").val(0);			
			$("#update_syllabusDiploma_detail_2_button_title").val(syllabusDiploma[2].button_title);		
			$("#update_syllabusDiploma_detail_2_button_background_color").val(syllabusDiploma[2].button_color);
			$("#update_syllabusDiploma_detail_2_button_background_color_picker").val(syllabusDiploma[2].button_color);
			$("#update_syllabusDiploma_detail_2_button_font_color").val(syllabusDiploma[2].font_button_color);
			$("#update_syllabusDiploma_detail_2_button_font_color_picker").val(syllabusDiploma[2].font_button_color);

			// THEORY
			$("#update_syllabusDiploma_detail_3_title").text(syllabusDiploma[3].detail_title);
			$("#update_syllabusDiploma_detail_3_info").val(syllabusDiploma[3].detail_paragraph);
			$("#update_syllabusDiploma_detail_3_file").val(syllabusDiploma[3].file_id);
			(syllabusDiploma[3].button) ? ((syllabusDiploma[3].button) == '1' ? $("#update_syllabusDiploma_detail_3_button").val(1) && $("#update_syllabusDiploma_detail_3_button_toggle").show() : $("#update_syllabusDiploma_detail_3_button").val(0) && $("#update_syllabusDiploma_detail_3_button_toggle").hide())  :  $("#view_syllabusDiploma_detail_3_button").val(0);						
			$("#update_syllabusDiploma_detail_3_button_title").val(syllabusDiploma[3].button_title);
			$("#update_syllabusDiploma_detail_3_button_background_color").val(syllabusDiploma[3].button_color);
			$("#update_syllabusDiploma_detail_3_button_background_color_picker").val(syllabusDiploma[3].button_color);
			$("#update_syllabusDiploma_detail_3_button_font_color").val(syllabusDiploma[3].font_button_color);
			$("#update_syllabusDiploma_detail_3_button_font_color_picker").val(syllabusDiploma[3].font_button_color);

			$("#current_syllabusDiploma_image").val(syllabusDiploma[0].syllabus_image);
			$("#current_syllabusDiploma_grade_exam_image").val(syllabusDiploma[0].grade_exam_image);
			$("#current_syllabusDiploma_image2").val(syllabusDiploma[0].syllabus_image);
			$("#current_syllabusDiploma_grade_exam_image2").val(syllabusDiploma[0].grade_exam_image);
			if(syllabusDiploma[0].syllabus_image)
				$('#update_syllabusDiploma_image_img').attr('src', base_url_syllabus_img+syllabusDiploma[0].syllabus_image);
			if(syllabusDiploma[0].grade_exam_image)
				$('#update_syllabusDiploma_grade_exam_image_img').attr('src', base_url_syllabus_img+syllabusDiploma[0].grade_exam_image);
			
			$body.removeClass("loading");

		}
		)
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

	//  Open modal popup
	$("#update_modal_syllabusDiploma").modal("show");
}

function UpdateSyllabusDiplomaDetails() {
	$body = $("body");
	$body.addClass("loading");

	var syllabusDiploma_name = $("#update_syllabusDiploma_title").val();
	var form = $('#modalFormUpdateSyllabusDiploma')[0]; 
	var formData = new FormData(form);

	var syllabus_diploma_id = $("#update_syllabusDiploma_id").val();

	var exam_id = $("#update_syllabusDiploma_level_diploma").val();
	var genre_id = $("#update_syllabusDiploma_genre_name").val();
	var instrument_id = $("#update_syllabusDiploma_instrument_name").val();
	var syllabus_diploma_title = $("#update_syllabusDiploma_title").val();
	var syllabus_diploma_sub_title = $("#update_syllabusDiploma_sub_title").val();
	var syllabus_image = $("#current_syllabusDiploma_image").val();
	var grade_exam_image = $("#current_syllabusDiploma_grade_exam_image").val();


	// PERFORM
	var detail_title_1 = $("#update_syllabusDiploma_detail_1_title").text();
	var detail_paragraph_1 = $("#update_syllabusDiploma_detail_1_info").val();
	var	syllabus_file_1 = $("#update_syllabusDiploma_detail_1_file").val();
	var button_1 = $("#update_syllabusDiploma_detail_1_button").val();
	var button_title_1 = $("#update_syllabusDiploma_detail_1_button_title").val();
	var button_color_1 = $("#update_syllabusDiploma_detail_1_button_background_color").val();
	var font_button_color_1 = $("#update_syllabusDiploma_detail_1_button_font_color").val();
	
	// PERFORM DIGITAL
// 	var	syllabus_file_digital_1 = $("#update_syllabusDiploma_detail_1_file").val();
// 	var button_1 = $("#update_syllabusDiploma_detail_1_button").val();
// 	var button_title_1 = $("#update_syllabusDiploma_detail_1_button_title").val();
// 	var button_color_1 = $("#update_syllabusDiploma_detail_1_button_background_color").val();
// 	var font_button_color_1 = $("#update_syllabusDiploma_detail_1_button_font_color").val();
	
	var	syllabus_digital_file_1 = $("#update_syllabusDiploma_digital_detail_1_file").val();
	var button_digital_1 = $("#update_syllabusDiploma_digital_detail_1_button").val();
	var button_title_digital_1 = $("#update_syllabusDiploma_digital_detail_1_button_title").val();
	var button_color_digital_1 = $("#update_syllabusDiploma_digital_detail_1_button_background_color").val();
	var font_button_color_digital_1 = $("#update_syllabusDiploma_digital_detail_1_button_font_color").val();

	// TEACHING
	var detail_title_2 = $("#update_syllabusDiploma_detail_2_title").text();
	var detail_paragraph_2 = $("#update_syllabusDiploma_detail_2_info").val();
	var	syllabus_file_2 = $("#update_syllabusDiploma_detail_2_file").val();
	var button_2 = $("#update_syllabusDiploma_detail_2_button").val();
	var button_title_2 = $("#update_syllabusDiploma_detail_2_button_title").val();
	var button_color_2 = $("#update_syllabusDiploma_detail_2_button_background_color").val();
	var font_button_color_2 = $("#update_syllabusDiploma_detail_2_button_font_color").val();

	// THEORY
	var detail_title_3 = $("#update_syllabusDiploma_detail_3_title").text();
	var detail_paragraph_3 = $("#update_syllabusDiploma_detail_3_info").val();
	var	syllabus_file_3 = $("#update_syllabusDiploma_detail_3_file").val();
	var button_3 = $("#update_syllabusDiploma_detail_3_button").val();
	var button_title_3 = $("#update_syllabusDiploma_detail_3_button_title").val();
	var button_color_3 = $("#update_syllabusDiploma_detail_3_button_background_color").val();
	var font_button_color_3 = $("#update_syllabusDiploma_detail_3_button_font_color").val();	


	 // DATA VALIDATION
	 if(genre_id == "" || instrument_id == "" || syllabus_diploma_title == "" || syllabus_diploma_sub_title == "")
	 {
	 	RemoveClassSyllabusDiploma('');
	 	ErrorEmptyFieldSyllabusDiploma('', genre_id, instrument_id, syllabus_diploma_title,syllabus_diploma_sub_title);
	 	$body.removeClass("loading");
	 	return false;
	 }
	 
	 	if(button_1 == '1')
	{
	    if(button_title_1 == "" || button_color_1 == "" || font_button_color_1 == "" || syllabus_file_1 == "")
	    {
	        RemoveClassSyllabusDiploma('');
		    ErrorEmptyFieldSyllabusDiplomaButton('', "detail_1");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_digital_1 == '1')
	{
	    if(button_title_digital_1 == "" || button_color_digital_1 == "" || font_button_color_digital_1 == "" || syllabus_digital_file_1 == "")
	    {
	        RemoveClassSyllabusDiploma('');
		    ErrorEmptyFieldSyllabusDiplomaButton('', "digital_detail_1");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_2 == '1')
	{
	    if(button_title_2 == "" || button_color_2 == "" || font_button_color_2 == "" || syllabus_file_2 == "")
	    {
	        RemoveClassSyllabusDiploma('');
		    ErrorEmptyFieldSyllabusDiplomaButton('', "detail_2");
		    $body.removeClass("loading");
		    return false;
	    }
	}
	
	if(button_3 == '1')
	{
	    if(button_title_3 == "" || button_color_3 == "" || font_button_color_3 == "" || syllabus_file_3 == "")
	    {
	        RemoveClassSyllabusDiploma('');
		    ErrorEmptyFieldSyllabusDiplomaButton('', "detail_3");
		    $body.removeClass("loading");
		    return false;
	    }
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
	 	url: base_url_syllabusDiploma + "updateSyllabusDiplomaDetails.php",
	 	method: 'POST',
	 	data: formData,
	 	contentType: false,
	 	processData: false,
	 	success: function(response){
	 		$('#progressBar').text('');
	 		RemoveClassSyllabusDiploma('');
	 		if (response == "success")
	 		{	

	 			alert("Sukses ubah data silabus " );
                        // Validation Sukses
                        // close the pop up
                        $("#update_modal_syllabusDiploma").modal("hide");
                        
                        // Remove CSS Class
                        

                        // read records again;
                        readRecordsSyllabusDiploma();



                        // clear fields from the popup
                        clearRecordsSyllabusDiploma();
                        $body.removeClass("loading");
                        
                    }
                    else if (response == "ERROR_IMAGE_SIZE") 
                    {
                    	alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
                    	$body.removeClass("loading");
                    }
                    else
                    {
                    	alert("Gagal ubah data silabus " );
                    	$body.removeClass("loading");
                    }


                },fail: function(xhr, status, error){
                	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
                }

            })

	}
