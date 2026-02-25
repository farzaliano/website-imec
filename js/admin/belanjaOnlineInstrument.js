var base_url_belanjaOnlineInstrument = "../function/admin/belanja-online-instrument/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_belanjaOnlineInstrument').on('hidden.bs.modal', function () {
		clearRecordsBelanjaOnlineInstrument();
	})

	$('#view_modal_belanjaOnlineInstrument').on('hidden.bs.modal', function () {
		clearRecordsBelanjaOnlineInstrument();
	})

	$('#sort_modal_belanjaOnlineInstrument').on('shown.bs.modal', function ()   {
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentOrder.php", {
    },
    function (data, status) {
     $("#table_belanjaOnlineInstrument_order").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

	$('#sort_modal_belanjaOnlineInstrument').on('hidden.bs.modal', function () {
		readRecordsBelanjaOnlineInstrument();
	})


   // Press Enter
   $('#belanjaOnlineInstrumentSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#belanjaOnlineInstrumentSearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineInstrumentSearch').val();
    var selectedClm = $('#belanjaOnlineInstrumentFilter').val();
    var dataCount = $('#belanjaOnlineInstrumentDataCount').val();

    $.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineInstrumentFilter').val(selectedClm);
     $('#belanjaOnlineInstrumentDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

   // COLUMN FILTER
   $('#belanjaOnlineInstrumentFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");   
    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineInstrumentSearch').val();
    var selectedClm = $('#belanjaOnlineInstrumentFilter').val();
    var dataCount = $('#belanjaOnlineInstrumentDataCount').val();

    $.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineInstrumentFilter').val(selectedClm);
     $('#belanjaOnlineInstrumentDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

   // DATA COUNT
   $('#belanjaOnlineInstrumentDataCount').change(function()
   {

    $body = $("body");
    $body.addClass("loading");  

    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineInstrumentSearch').val();
    var selectedClm = $('#belanjaOnlineInstrumentFilter').val();
    var dataCount = $('#belanjaOnlineInstrumentDataCount').val();

    $.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineInstrumentFilter').val(selectedClm);
     $('#belanjaOnlineInstrumentDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 

  });



// });

// Read records
function readRecordsBelanjaOnlineInstrument(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#belanjaOnlineInstrumentDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		revenueId: revenueId,
		dataCount:dataCount,
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#belanjaOnlineInstrumentDataCount').val(dataCount);
		$body.removeClass("loading");
	})
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}

// Read records
function readRecordsBelanjaOnlineInstrument2(halaman, keyword, selectedClm, sort, columnName, dataCount) {

  $body = $("body");
  $body.addClass("loading");

  $.get("../modal/admin/modalBelanjaOnlineInstrument.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
		// $('#belanjaOnlineInstrumentDataCount').val(dataCount);
		// $body.removeClass("loading");
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#belanjaOnlineInstrumentDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName,
			revenueId: revenueId,
			dataCount:dataCount
		},
		function (data, status) {
			$(".records_content").html(data);
			$('#belanjaOnlineInstrumentDataCount').val(dataCount);
			$body.removeClass("loading");
		})
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });


}

function AddRecordBelanjaOnlineInstrument()
{
	$body = $("body");
	$body.addClass("loading");

	var instrument_name = $("#belanjaOnlineInstrument_name").val();
	var form = $('#modalFormAddBelanjaOnlineInstrument')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_belanjaOnlineInstrument + "addBelanjaOnlineInstrumentRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
      if(response == "ERROR_FIELD_NULL")
      {
            // Remove CSS Class
            RemoveClassBelanjaOnlineInstrument(status_data_value);
            ErrorEmptyFieldBelanjaOnlineInstrument(status_data_value);
          }
          else if (response == "success")
          {  

            alert("Sukses tambah data instrumen "+instrument_name);

            // close the pop up
            $("#add_modal_belanjaOnlineInstrument").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnlineInstrument(status_data_value);

            // read records again;
            readRecordsBelanjaOnlineInstrument();

            // clear fields from the popup
            clearRecordsBelanjaOnlineInstrument();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal tambah data instrumen "+instrument_name);
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });
	
}


function clearRecordsBelanjaOnlineInstrument()
{
	document.getElementById("modalFormViewBelanjaOnlineInstrument").reset();
	document.getElementById("modalFormUpdateBelanjaOnlineInstrument").reset();
	document.getElementById("modalFormAddBelanjaOnlineInstrument").reset();

}

function RemoveClassBelanjaOnlineInstrument(status_data) {

	if (status_data == "add") 
	{
		$("#belanjaOnlineInstrument_name").removeClass('errorValidation');
	}
	else
	{
		$("#update_belanjaOnlineInstrument_name").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldBelanjaOnlineInstrument(status_data) {

   if(status_data == "add")
   {
    if($("#belanjaOnlineInstrument_name").val() == "")
    {
     $("#belanjaOnlineInstrument_name").addClass('errorValidation');
     $("#belanjaOnlineInstrument_name").focus();
   }
 }
 else
 {
  if($("#update_belanjaOnlineInstrument_name").val() == "")
  {
   $("#update_belanjaOnlineInstrument_name").addClass('errorValidation');
   $("#update_belanjaOnlineInstrument_name").focus();
 }
}  

alert("Harap isi field yang ditandai");

}


// View data by id
function ViewDataBelanjaOnlineInstrument(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var belanjaOnlineInstrument = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (belanjaOnlineInstrument.instrument_belanja_online_name) ? $("#view_belanjaOnlineInstrument_name").text(belanjaOnlineInstrument.instrument_belanja_online_name)  :  $("#view_belanjaOnlineInstrument_name").text("-");
         
         if (belanjaOnlineInstrument.status == 0) 
         {
         	var belanjaOnlineInstrumentstatus = "Tidak Aktif";
         }
         else if (belanjaOnlineInstrument.status == 1) 
         {
         	var belanjaOnlineInstrumentstatus = "Aktif";
         }
         else
         {
         	var belanjaOnlineInstrumentstatus = "-";
         }

         $("#view_belanjaOnlineInstrument_status").text(belanjaOnlineInstrumentstatus);
         (belanjaOnlineInstrument.user_create) ? $("#view_belanjaOnlineInstrument_user_create").text(belanjaOnlineInstrument.user_create)  :  $("#view_belanjaOnlineInstrument_user_create").text("-");
         (belanjaOnlineInstrument.user_create_date) ? $("#view_belanjaOnlineInstrument_user_create_date").text(belanjaOnlineInstrument.user_create_date)  :  $("#view_belanjaOnlineInstrument_user_create_date").text("-");
         (belanjaOnlineInstrument.user_update) ? $("#view_belanjaOnlineInstrument_user_update").text(belanjaOnlineInstrument.user_update)  :  $("#view_belanjaOnlineInstrument_user_update").text("-");
         (belanjaOnlineInstrument.user_update_date) ? $("#view_belanjaOnlineInstrument_user_update_date").text(belanjaOnlineInstrument.user_update_date)  :  $("#view_belanjaOnlineInstrument_user_update_date").text("-");

         // if(belanjaOnlineInstrument.instrument_belanja_online_image)
         // 	$('#view_belanjaOnlineInstrument_image_img').attr('src', base_url_belanjaOnlineInstrument_img+belanjaOnlineInstrument.instrument_belanja_online_image);

         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#view_modal_belanjaOnlineInstrument").modal("show");
 }


 function DeleteBelanjaOnlineInstrument(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_belanjaOnlineInstrument + "checkBelanjaOnlineInstrumentFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {
      // alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Barang Belanja Online). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Barang Belanja Online > Buku Lainnya). Harap hapus dahulu data lain yang bergantung pada data ini.");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus data ini?");

    if (conf == true) {
     $.post(base_url_belanjaOnlineInstrument + "deleteBelanjaOnlineInstrument.php", {
       id: id
     },
     function (data, status) {
         // reload belanjaOnlineInstrument by using readRecords();
         readRecordsBelanjaOnlineInstrument();
         // $body.removeClass("loading");
         alert("Sukses menghapus data !"); 
         $body.removeClass("loading");
       })
     .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.statusText + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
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
function GetBelanjaOnlineInstrumentDetails(id) {

  $body = $("body");
  $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_belanjaOnlineInstrument_id").val(id);

   $.post(base_url_belanjaOnlineInstrument + "readBelanjaOnlineInstrumentDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var belanjaOnlineInstrument = JSON.parse(data);

      	// Adding existing values to the modal popup fields
      	$("#update_belanjaOnlineInstrument_name").val(belanjaOnlineInstrument.instrument_belanja_online_name);
       $("#update_belanjaOnlineInstrument_status").val(belanjaOnlineInstrument.status);

       $body.removeClass("loading");

     })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#update_modal_belanjaOnlineInstrument").modal("show");
 }


 function UpdateBelanjaOnlineInstrumentDetails() {

   $body = $("body");
   $body.addClass("loading");

   var instrument_belanja_online_name = $("#update_belanjaOnlineInstrument_name").val();
   var form = $('#modalFormUpdateBelanjaOnlineInstrument')[0]; 
   var formData = new FormData(form);

   $.ajax({
    url: base_url_belanjaOnlineInstrument + "updateBelanjaOnlineInstrumentDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassBelanjaOnlineInstrument('');
            ErrorEmptyFieldBelanjaOnlineInstrument('');
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data instrumen "+instrument_belanja_online_name);

            // close the pop up
            $("#update_modal_belanjaOnlineInstrument").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnlineInstrument('');

            // read records again;
            readRecordsBelanjaOnlineInstrument();

            // clear fields from the popup
            clearRecordsBelanjaOnlineInstrument();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal ubah data instrumen "+instrument_belanja_online_name);
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });
 }

 function sortBelanjaOnlineInstrument(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("belanjaOnlineInstrumentTable");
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

