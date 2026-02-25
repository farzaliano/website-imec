var base_url_gradeMap = "../function/admin/grade-map/";
var base_url_gradeMap_img = "../img/'grade map'-baru/";

function SetGradeMapImagePreview(gradeSelect)
{

  var id = gradeSelect.value;
  $.post(base_url_genre + "readGenreDetails.php",
  {
    id:id
  },
  function (data, status) {
   var genre = JSON.parse(data);
   $('#grade_map_genre_id_img').attr('src', '../img/grade/'+genre.genre_grade_image);
 })
}





// Read records
function readRecordsGradeMap() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  $.get(base_url_gradeMap + "readGradeMapRecords.php", {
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


function AddRecordGradeMap(){
	
	var form = $('#modalFormAddGradeMap')[0]; 
	var formData = new FormData(form);

  $body = $("body");
  $body.addClass("loading");

  $.ajax({
    url: base_url_gradeMap + "addGradeMapRecord.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassGradeMap(status_data_value);
            ErrorEmptyFieldGradeMap(status_data_value);
            $body.removeClass("loading");
          }
          else if(response == "GRADE_MAP_EXIST")
          {
            // Remove CSS Class
            RemoveClassGradeMap(status_data_value);
            ErrorGradeMapExist(status_data_value);
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses tambah 'grade map'");

            // close the pop up
            $("#add_modal_gradeMap").modal("hide");
            
            // Remove CSS Class
            RemoveClassGradeMap(status_data_value);

            // read records again;
            readRecordsGradeMap();

            // clear fields from the popup
            clearRecordsGradeMap();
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

     });
}

function clearRecordsGradeMap()
{
	document.getElementById("modalFormViewGradeMap").reset();
	document.getElementById("modalFormUpdateGradeMap").reset();
	document.getElementById("modalFormAddGradeMap").reset();

  $('#view_grade_map_genre_id_img').attr('src', "");
  $('#update_grade_map_genre_id_img').attr('src', "");
  $('#grade_map_genre_id_img').attr('src', "");


}

function RemoveClassGradeMap(status_data) {

	if (status_data == "add") 
	{
		$("#grade_map_genre_id").removeClass('errorValidation');
		$("#grade_map_exam_id").removeClass('errorValidation');
		$("#grade_map_coords").removeClass('errorValidation');
	}
	else
	{
		$("#update_grade_map_genre_id").removeClass('errorValidation');
		$("#update_grade_map_exam_id").removeClass('errorValidation');
		$("#update_grade_map_coords").removeClass('errorValidation');
	}
}

  //ERROR VALIDATION
  function ErrorEmptyFieldGradeMap(status_data)
  {
  	if(status_data == 'add')
  	{
  		if ($("#grade_map_genre_id").val() == "") 
  		{
  			$("#grade_map_genre_id").addClass('errorValidation');
  			$("#grade_map_genre_id").focus();
  		}
  		if ($("#grade_map_exam_id").val() == "") 
  		{
  			$("#grade_map_exam_id").addClass('errorValidation');
  			$("#grade_map_exam_id").focus();
  		}
  		if ($("#grade_map_coords").val() == "") 
  		{
  			$("#grade_map_coords").addClass('errorValidation');
  			$("#grade_map_coords").focus();
  		}

  		
  	}
  	else
  	{
  		if ($("#update_grade_map_genre_id").val() == "") 
  		{
  			$("#update_grade_map_genre_id").addClass('errorValidation');
  			$("#update_grade_map_genre_id").focus();
  		}
  		if ($("#update_grade_map_exam_id").val() == "") 
  		{
  			$("#update_grade_map_exam_id").addClass('errorValidation');
  			$("#update_grade_map_exam_id").focus();
  		}
  		if ($("#update_grade_map_coords").val() == "") 
  		{
  			$("#update_grade_map_coords").addClass('errorValidation');
  			$("#update_grade_map_coords").focus();
  		}

  	}


  	alert("Harap isi field yang ditandai !");
  }


  //ERROR VALIDATION
  function ErrorGradeMapExist(status_data) 
  {

    $("#grade_map_genre_id").addClass('errorValidation');
    $("#grade_map_exam_id").addClass('errorValidation');
    $("#grade_map_genre_id").focus();

    alert("Grade Map sudah ada, harap update yang sudah ada atau memilih genre dan grade yang belum ada.")

  }


// View data by id
function ViewDataGradeMap(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_gradeMap + "readGradeMapDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var gradeMap = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (gradeMap.genre_id) ? $("#view_grade_map_genre_id").text(gradeMap.genre_name)  :  $("#view_grade_map_genre_id").text("-");
         (gradeMap.exam_id) ? $("#view_grade_map_exam_id").text(gradeMap.exam_name)  :  $("#view_grade_map_exam_id").text("-");
         (gradeMap.coords) ? $("#view_grade_map_coords").text(gradeMap.coords)  :  $("#view_grade_map_coords").text("-");

         $('#view_grade_map_genre_id_img').attr('src', base_url_grade_img+gradeMap.genre_grade_image);


         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  }); 

   //  Open modal popup
   $("#view_modal_gradeMap").modal("show");
 }


 function DeleteGradeMap(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus 'grade map' ini?");
   if (conf == true) {


    $.post(base_url_gradeMap + "deleteGradeMap.php", {
     id: id
   },
   function (data, status) {
      alert("Sukses menghapus 'grade map'!");
            readRecordsGradeMap();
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
function GetGradeMapDetails(id) {

	// Add user id to the hidden field for future usage
	$("#update_grade_map_id").val(id);
  $body = $("body");
  $body.addClass("loading");

  $.post(base_url_gradeMap + "readGradeMapDetails.php",
  {
    id:id
  },
  function (data, status) {

        // Parse json data
        var gradeMap = JSON.parse(data);
        // Adding existing values to the modal popup fields
        $("#update_grade_map_genre_id").val(gradeMap.genre_name);
        $("#update_grade_map_exam_id").val(gradeMap.exam_id);
        $("#update_grade_map_coords").val(gradeMap.coords);
        $('#update_grade_map_genre_id_img').attr('src', base_url_grade_img+gradeMap.genre_grade_image);
        $body.removeClass("loading");

      })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

	//  Open modal popup
	$("#update_modal_gradeMap").modal("show");
}


function UpdateGradeMapDetails() {
	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormUpdateGradeMap')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_gradeMap + "updateGradeMapDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
      if(response == "ERROR_FIELD_NULL")
      {
            // Remove CSS Class
            RemoveClassGradeMap('');
            ErrorEmptyFieldGradeMap('');
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses ubah data 'grade map'");

            // close the pop up
            $("#update_modal_gradeMap").modal("hide");
            
            // Remove CSS Class
            RemoveClassGradeMap('');

            // read records again;
            readRecordsGradeMap();

            // clear fields from the popup
            clearRecordsGradeMap();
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

     });

}
