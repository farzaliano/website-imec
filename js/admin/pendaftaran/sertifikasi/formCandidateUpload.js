var base_url_formCandidateUpload = "../function/admin/pendaftaran/sertifikasi/form-candidate-upload/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_formCandidateUpload').on('hidden.bs.modal', function () {
		clearRecordsFormCandidateUpload();
	})

	$('#view_modal_formCandidateUpload').on('hidden.bs.modal', function () {
		clearRecordsFormCandidateUpload();
	})



// Read records
function readRecordsFormCandidateUpload() {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");

	$.get(base_url_formCandidateUpload + "readFormCandidateUploadRecords.php", {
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

function clearRecordsFormCandidateUpload()
{
	document.getElementById("modalFormUpdateFormCandidateUpload").reset();
}

function RemoveClassFormCandidateUpload(status_data) {
  $("#update_formCandidateUpload_name").removeClass('errorValidation');
  $("#update_formCandidateUpload_file_box").removeClass('errorValidation');
}

 //ERROR VALIDATION
 function ErrorEmptyFieldFormCandidateUpload(status_data) {

  if($("#update_formCandidateUpload_name").val() == "")
  {
   $("#update_formCandidateUpload_name").addClass('errorValidation');
   $("#update_formCandidateUpload_name").focus();
 }

 alert("Harap isi field yang ditandai");

}


// Read record by id
function GetFormCandidateUploadDetails(id) {
  $body = $("body");
  $body.addClass("loading");
   $("#update_formCandidateUpload_id").val(id);

   $.post(base_url_formCandidateUpload + "readFormCandidateUploadDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var formCandidateUpload = JSON.parse(data);

      	// Adding existing values to the modal popup fields
        $('#current_formCandidateUpload_file_box').show();
        $("#update_formCandidateUpload_form").val(formCandidateUpload.file_category);
        $("#current_formCandidateUpload_file").val(formCandidateUpload.file_url);
        $("#current_formCandidateUpload_file2").val(formCandidateUpload.file_url);

        $body.removeClass("loading");
      }
      )
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });  

   //  Open modal popup
   $("#update_modal_formCandidateUpload").modal("show");
 }


 function UpdateFormCandidateUploadDetails() {

   $body = $("body");
   $body.addClass("loading");

   var form = $('#modalFormUpdateFormCandidateUpload')[0]; 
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
    url: base_url_formCandidateUpload + "updateFormCandidateUploadDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     $('#progressBar').text('');
     if (response == "success")
     { 

      alert("Sukses ubah data File!");
            // Validation Success
            // close the pop up
            $("#update_modal_formCandidateUpload").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormCandidateUpload('');

            // read records again;
            readRecordsFormCandidateUpload();



            // clear fields from the popup
            clearRecordsFormCandidateUpload();
            $body.removeClass("loading");
          }
          else if (response == "ERROR_FIELD_NULL") 
          {
            RemoveClassFormCandidateUpload('');
            ErrorEmptyFieldFormCandidateUpload('');
            $body.removeClass("loading");
          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran gambar terlalu besar! Harap pilih gambar dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else if (response == "ERROR_FILE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 6 MB.");
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal ubah data File!");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }
     });
 }

