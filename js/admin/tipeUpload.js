var base_url_tipeUpload = "../function/admin/tipe-upload/";




// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#tipeUploadSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#tipeUploadSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#tipeUploadSearch').val();
    var selectedClm = $('#tipeUploadFilter').val();
    var dataCount = $('#tipeUploadDataCount').val();

    $.get(base_url_tipeUpload + "readTipeUploadRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#tipeUploadFilter').val(selectedClm);
     $('#tipeUploadDataCount').val(dataCount); 
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

  });

   $('#tipeUploadFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#tipeUploadSearch').val();
    var selectedClm = $('#tipeUploadFilter').val();
    var dataCount = $('#tipeUploadDataCount').val();

    $.get(base_url_tipeUpload + "readTipeUploadRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#tipeUploadFilter').val(selectedClm);
     $('#tipeUploadDataCount').val(dataCount);
     $body.removeClass("loading"); 
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

   $('#tipeUploadDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#tipeUploadSearch').val();
    var selectedClm = $('#tipeUploadFilter').val();
    var dataCount = $('#tipeUploadDataCount').val();

    $.get(base_url_tipeUpload + "readTipeUploadRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#tipeUploadFilter').val(selectedClm);
     $('#tipeUploadDataCount').val(dataCount); 
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

  });



 });

$('#sort_modal_tipeUpload').on('shown.bs.modal', function () {
  $("#table_tipeUpload_order").load(base_url_tipeUpload + "readTipeUploadOrder.php");
})

$('#sort_modal_tipeUpload').on('hidden.bs.modal', function () {
  readRecordsTipeUpload();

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



// Read records
function readRecordsTipeUpload(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#tipeUploadDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_tipeUpload + "readTipeUploadRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount :dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#tipeUploadDataCount').val(dataCount);
		$body.removeClass("loading");
	})
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

}


function AddRecordTipeUpload(){
	
	$body = $("body");
  $body.addClass("loading");
  var tipe_upload_name = $("#tipeUpload_name").val();
  var form = $('#modalFormAddTipeUpload')[0]; 
  var formData = new FormData(form);


  $.ajax({
    url: base_url_tipeUpload + "addTipeUploadRecord.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassTipeUpload(status_data_value);
            ErrorEmptyFieldTipeUpload(status_data_value);
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses tambah tipe upload '"+tipe_upload_name+"'");

            // close the pop up
            $("#add_modal_tipeUpload").modal("hide");
            
            // Remove CSS Class
            RemoveClassTipeUpload(status_data_value);

            // read records again;
            readRecordsTipeUpload();

            // clear fields from the popup
            clearRecordsTipeUpload();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal tambah tipe upload '"+tipe_upload_name+"'");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }


     })
}





function clearRecordsTipeUpload()
{
	document.getElementById("modalFormViewTipeUpload").reset();
	document.getElementById("modalFormUpdateTipeUpload").reset();
	document.getElementById("modalFormAddTipeUpload").reset();

}

function RemoveClassTipeUpload(status_data) {

	if (status_data == "add") 
	{
		$("#tipeUpload_name").removeClass('errorValidation');

	}
	else
	{
		$("#update_tipeUpload_name").removeClass('errorValidation');

	}
}

  //ERROR VALIDATION
  function ErrorEmptyFieldTipeUpload(status_data) 
  {
  	if(status_data == 'add')
  	{
  		if ($("#tipeUpload_name").val() == "") 
  		{
  			$("#tipeUpload_name").addClass('errorValidation');
  			$("#tipeUpload_name").focus();
  		}

  		
  	}
  	else
  	{
  		if ($("#update_tipeUpload_name").val() == "") 
  		{
  			$("#update_tipeUpload_name").addClass('errorValidation');
  			$("#update_tipeUpload_name").focus();
  		}

  	}


  	alert("Harap isi field yang ditandai");
  }



// View data by id
function ViewDataTipeUpload(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_tipeUpload + "readTipeUploadDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var tipeUpload = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (tipeUpload.tipe_upload_name) ? $("#view_tipeUpload_name").text(tipeUpload.tipe_upload_name)  :  $("#view_tipeUpload_name").text("-");

         (tipeUpload.user_create) ? $("#view_tipeUpload_user_create").text(tipeUpload.user_create)  :  $("#view_tipeUpload_user_create").text("-");
         (tipeUpload.user_create_date) ? $("#view_tipeUpload_user_create_date").text(tipeUpload.user_create_date)  :  $("#view_tipeUpload_user_create_date").text("-");
         (tipeUpload.user_update) ? $("#view_tipeUpload_user_update").text(tipeUpload.user_update)  :  $("#view_tipeUpload_user_update").text("-");
         (tipeUpload.user_update_date) ? $("#view_tipeUpload_user_update_date").text(tipeUpload.user_update_date)  :  $("#view_tipeUpload_user_update_date").text("-");

         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });


   //  Open modal popup
   $("#view_modal_tipeUpload").modal("show");
 }


 function DeleteTipeUpload(id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_tipeUpload + "checkTipeUploadFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {

      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: File Upload)");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus tipe upload ini?");
    if (conf == true) {


      $.post(base_url_tipeUpload + "deleteTipeUpload.php", {
       id: id
     },
     function (data, status) {
      alert("Sukses menghapus tipe upload!");
      readRecordsTipeUpload();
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
function GetTipeUploadDetails(id) {
  $body = $("body");
  $body.addClass("loading");
	// Add user id to the hidden field for future usage
	$("#update_tipe_upload_id").val(id);
	// document.getElementById("modalFormUpdateTipeUpload").reset();


	$.post(base_url_tipeUpload + "readTipeUploadDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var tipeUpload = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#update_tipeUpload_name").val(tipeUpload.tipe_upload_name)
      $body.removeClass("loading");
    }
    )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
	//  Open modal popup
	$("#update_modal_tipeUpload").modal("show");
}


function UpdateTipeUploadDetails() {
	$body = $("body");
	$body.addClass("loading");

	var tipe_upload_name = $("#update_tipeUpload_name").val();
	var form = $('#modalFormUpdateTipeUpload')[0]; 
	var formData = new FormData(form);


  $.ajax({
    url: base_url_tipeUpload + "updateTipeUploadDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassTipeUpload('');
            ErrorEmptyFieldTipeUpload('');
            $body.removeClass("loading");
          }

          else if (response == "success")
          {  

            alert("Sukses ubah data tipe upload '"+tipe_upload_name+"'");

            // close the pop up
            $("#update_modal_tipeUpload").modal("hide");
            
            // Remove CSS Class
            RemoveClassTipeUpload('');

            // read records again;
            readRecordsTipeUpload();

            // clear fields from the popup
            clearRecordsTipeUpload();
            $body.removeClass("loading");
          }
          else
          {
           alert("Gagal ubah data tipe upload '"+tipe_upload_name+"'");
           $body.removeClass("loading");
         }
       },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     })
}

function sortTipeUpload(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("tipeUploadTable");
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

