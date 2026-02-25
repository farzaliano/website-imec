var base_url_gradeMapTeori = "../function/admin/grade-map-teori/";
var base_url_gradeMap_img = "../img/grade/";


// Read records
function readRecordsGradeMapTeori() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  $.get(base_url_gradeMapTeori + "readGradeMapTeoriRecords.php", {
    revenueId:revenueId
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

}


function AddRecordGradeMapTeori(){
	
	var form = $('#modalFormAddGradeMapTeori')[0]; 
	var formData = new FormData(form);

  $body = $("body");
  $body.addClass("loading");

  $.ajax({
    url: base_url_gradeMapTeori + "addGradeMapTeoriRecord.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassGradeMapTeori(status_data_value);
            ErrorEmptyFieldGradeMapTeori(status_data_value);
            $body.removeClass("loading");
          }
          else if(response == "GRADE_MAP_EXIST")
          {
            // Remove CSS Class
            RemoveClassGradeMapTeori(status_data_value);
            ErrorGradeMapTeoriExist(status_data_value);
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses tambah 'grade map'");

            // close the pop up
            $("#add_modal_gradeMapTeori").modal("hide");
            
            // Remove CSS Class
            RemoveClassGradeMapTeori(status_data_value);

            // read records again;
            readRecordsGradeMapTeori();

            // clear fields from the popup
            clearRecordsGradeMapTeori();
            $body.removeClass("loading");

          }
          else
          {
            alert("Gagal tambah 'grade map'");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     })
}

function clearRecordsGradeMapTeori()
{
	document.getElementById("modalFormViewGradeMapTeori").reset();
	document.getElementById("modalFormUpdateGradeMapTeori").reset();
	document.getElementById("modalFormAddGradeMapTeori").reset();

  $('#update_grade_map_teori_image_img_new_2').attr('src', "");


}

function RemoveClassGradeMapTeori(status_data) {

	if (status_data == "add") 
	{
		// $("#grade_map_teori_genre_id").removeClass('errorValidation');
		$("#grade_map_teori_exam_id").removeClass('errorValidation');
		$("#grade_map_teori_coords").removeClass('errorValidation');
	}
	else
	{
		// $("#update_grade_map_teori_genre_id").removeClass('errorValidation');
		$("#update_grade_map_teori_exam_id").removeClass('errorValidation');
		$("#update_grade_map_teori_coords").removeClass('errorValidation');
	}
}

  //ERROR VALIDATION
  function ErrorEmptyFieldGradeMapTeori(status_data)
  {
  	if(status_data == 'add')
  	{
  		if ($("#grade_map_teori_exam_id").val() == "") 
  		{
  			$("#grade_map_teori_exam_id").addClass('errorValidation');
  			$("#grade_map_teori_exam_id").focus();
  		}
  		if ($("#grade_map_teori_coords").val() == "") 
  		{
  			$("#grade_map_teori_coords").addClass('errorValidation');
  			$("#grade_map_teori_coords").focus();
  		}

  		
  	}
  	else
  	{
  		if ($("#update_grade_map_teori_coords").val() == "") 
  		{
  			$("#update_grade_map_teori_coords").addClass('errorValidation');
  			$("#update_grade_map_teori_coords").focus();
  		}

  	}


  	alert("Harap isi field yang kosong");
  }


  //ERROR VALIDATION
  function ErrorGradeMapTeoriExist(status_data) 
  {

      // $("#grade_map_teori_genre_id").addClass('errorValidation');
      $("#grade_map_teori_exam_id").addClass('errorValidation');
      $("#grade_map_teori_genre_id").focus();

      alert("Grade Map Teori Musik sudah ada, harap update yang sudah ada atau memilih genre dan grade yang belum ada.")

    }


// View data by id
function ViewDataGradeMapTeoriImage(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_gradeMapTeori + "readGradeMapTeoriImageDetails.php",
	{
		id:id,
	},
	function (data, status) {
         // Parse json data
         var gradeMapTeori = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (gradeMapTeori.teori_musik_image) ? $("#view_grade_map_teori_image_2").text(gradeMapTeori.teori_musik_image) && $('#view_grade_map_teori_image_2_img').attr('src', base_url_gradeMap_img+gradeMapTeori.teori_musik_image) :  $("#view_grade_map_teori_image_2").text("-");
         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#view_modal_gradeMapTeoriImage").modal("show");
 }

 function ViewDataGradeMapTeori(id,exam_id) {

  $body = $("body");
  $body.addClass("loading");

  $.post(base_url_gradeMapTeori + "readGradeMapTeoriDetails.php",
  {
    id:id,
    exam_id,exam_id
  },
  function (data, status) {
         // Parse json data
         var gradeMapTeori = JSON.parse(data);
         // Adding existing values to the modal popup fields

         // (gradeMapTeori.genre_id) ? $("#view_grade_map_teori_genre_id").text(gradeMapTeori.genre_name)  :  $("#view_grade_map_teori_genre_id").text("-");
         (gradeMapTeori.exam_id) ? $("#view_grade_map_teori_exam_id").text(gradeMapTeori.exam_name)  :  $("#view_grade_map_teori_exam_id").text("-");
         (gradeMapTeori.coords) ? $("#view_grade_map_teori_coords").text(gradeMapTeori.coords)  :  $("#view_grade_map_teori_coords").text("-");
         (gradeMapTeori.teori_musik_image) ? $("#view_grade_map_teori_image").text(gradeMapTeori.teori_musik_image) && $('#view_grade_map_teori_image_img').attr('src', base_url_gradeMap_img+gradeMapTeori.teori_musik_image) :  $("#view_grade_map_teori_image").text("-");


         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });  

   //  Open modal popup
   $("#view_modal_gradeMapTeori").modal("show");
 }


 function DeleteGradeMapTeori(id, exam_id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus 'grade map' ini?");
   if (conf == true) {


    $.post(base_url_gradeMapTeori + "deleteGradeMapTeori.php", {
     id: id,
     exam_id:exam_id
   },
   function (data, status) {
			// if(data == "success")
			// {
				
				alert("Sukses menghapus 'grade map'!");
                  // reload gradeMapTeori by using readRecords();
                  readRecordsGradeMapTeori();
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
function GetGradeMapTeoriDetails(id, exam_id) {

  $body = $("body");
  $body.addClass("loading");
  $("#update_grade_map_teori_id").val(id);
	// document.getElementById("modalFormUpdateGradeMapTeori").reset();


	$.post(base_url_gradeMapTeori + "readGradeMapTeoriDetails.php",
	{
		id:id,
    exam_id:exam_id
  },
  function (data, status) {

			// Parse json data
			var gradeMapTeori = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_grade_map_teori_exam_id").val(gradeMapTeori.exam_id);
      $("#update_grade_map_teori_exam_name").val(gradeMapTeori.exam_name);
      $("#update_grade_map_teori_coords").val(gradeMapTeori.coords);
      (gradeMapTeori.teori_musik_image) ? $("#update_grade_map_teori_image").text(gradeMapTeori.teori_musik_image) && $('#update_grade_map_teori_image_img').attr('src', base_url_gradeMap_img+gradeMapTeori.teori_musik_image) :  $("update_grade_map_teori_image").text("-");

      $body.removeClass("loading");

    })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });   

	//  Open modal popup
	$("#update_modal_gradeMapTeori").modal("show");
}

function GetGradeMapTeoriImageDetails(id) {

  $body = $("body");
  $body.addClass("loading");

  $("#update_teori_musik_id").val(id);

  $.post(base_url_gradeMapTeori + "readGradeMapTeoriImageDetails.php",
  {
    id:id
  },
  function (data, status) {

      // Parse json data
      var gradeMapTeori = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#current_grade_map_teori_image_2").val(gradeMapTeori.teori_musik_image);
      $("#current_grade_map_teori_image2_2").val(gradeMapTeori.teori_musik_image);

      (gradeMapTeori.teori_musik_image) ?$('#update_grade_map_teori_image_img_2').attr('src', base_url_gradeMap_img+gradeMapTeori.teori_musik_image) :  $("current_grade_map_teori_image_2").text("-");

      $body.removeClass("loading");


    })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

  //  Open modal popup
  $("#update_modal_gradeMapTeoriImage").modal("show");
}


function UpdateGradeMapTeoriDetails() {
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateGradeMapTeori')[0]; 
	var formData = new FormData(form);


	$.ajax({
		url: base_url_gradeMapTeori + "updateGradeMapTeoriDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassGradeMapTeori('');
            ErrorEmptyFieldGradeMapTeori('');
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses ubah data 'grade map'");

            // close the pop up
            $("#update_modal_gradeMapTeori").modal("hide");
            
            // Remove CSS Class
            RemoveClassGradeMapTeori('');

            // read records again;
            readRecordsGradeMapTeori();

            // clear fields from the popup
            clearRecordsGradeMapTeori();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal ubah data 'grade map'");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     })
	

}

function UpdateGradeMapTeoriImageDetails() {
  $body = $("body");
  $body.addClass("loading");

  var form = $('#modalFormUpdateGradeMapTeoriImage')[0]; 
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
   url: base_url_gradeMapTeori + "updateGradeMapTeoriImageDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
    $('#progressBar').text('');

    if (response == "success")
    {  

      alert("Sukses ubah data 'grade map'");

            // close the pop up
            $("#update_modal_gradeMapTeoriImage").modal("hide");
            
            readRecordsGradeMapTeori();

            // clear fields from the popup
            clearRecordsGradeMapTeori();
            $body.removeClass("loading");

          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal ubah data 'grade map'");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     })
}
