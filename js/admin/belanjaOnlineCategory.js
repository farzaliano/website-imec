var base_url_belanjaOnlineCategory = "../function/admin/belanja-online-category/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_belanjaOnlineCategory').on('hidden.bs.modal', function () {
		clearRecordsBelanjaOnlineCategory();
	})

	$('#view_modal_belanjaOnlineCategory').on('hidden.bs.modal', function () {
		clearRecordsBelanjaOnlineCategory();
	})

	$('#sort_modal_belanjaOnlineCategory').on('shown.bs.modal', function ()   {
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryOrder.php", {
    },
    function (data, status) {
     $("#table_belanjaOnlineCategory_order").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

	$('#sort_modal_belanjaOnlineCategory').on('hidden.bs.modal', function () {
		readRecordsBelanjaOnlineCategory();
	})


   // Press Enter
   $('#belanjaOnlineCategorySearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#belanjaOnlineCategorySearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineCategorySearch').val();
    var selectedClm = $('#belanjaOnlineCategoryFilter').val();
    var dataCount = $('#belanjaOnlineCategoryDataCount').val();

    $.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineCategoryFilter').val(selectedClm);
     $('#belanjaOnlineCategoryDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

   // COLUMN FILTER
   $('#belanjaOnlineCategoryFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");   
    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineCategorySearch').val();
    var selectedClm = $('#belanjaOnlineCategoryFilter').val();
    var dataCount = $('#belanjaOnlineCategoryDataCount').val();

    $.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineCategoryFilter').val(selectedClm);
     $('#belanjaOnlineCategoryDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

   // DATA COUNT
   $('#belanjaOnlineCategoryDataCount').change(function()
   {

    $body = $("body");
    $body.addClass("loading");  

    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineCategorySearch').val();
    var selectedClm = $('#belanjaOnlineCategoryFilter').val();
    var dataCount = $('#belanjaOnlineCategoryDataCount').val();

    $.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineCategoryFilter').val(selectedClm);
     $('#belanjaOnlineCategoryDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 

  });


// Read records
function readRecordsBelanjaOnlineCategory(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#belanjaOnlineCategoryDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryRecords.php", {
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
		$('#belanjaOnlineCategoryDataCount').val(dataCount);
		$body.removeClass("loading");
	})
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}

// Read records
function readRecordsBelanjaOnlineCategory2(halaman, keyword, selectedClm, sort, columnName, dataCount) {

  $body = $("body");
  $body.addClass("loading");

  $.get("../modal/admin/modalBelanjaOnlineCategory.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
		// $('#belanjaOnlineCategoryDataCount').val(dataCount);
		// $body.removeClass("loading");
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#belanjaOnlineCategoryDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryRecords.php", {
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
			$('#belanjaOnlineCategoryDataCount').val(dataCount);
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

function AddRecordBelanjaOnlineCategory()
{
	$body = $("body");
	$body.addClass("loading");

	var category_name = $("#belanjaOnlineCategory_name").val();
	var form = $('#modalFormAddBelanjaOnlineCategory')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_belanjaOnlineCategory + "addBelanjaOnlineCategoryRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
      if(response == "ERROR_FIELD_NULL")
      {
            // Remove CSS Class
            RemoveClassBelanjaOnlineCategory(status_data_value);
            ErrorEmptyFieldBelanjaOnlineCategory(status_data_value);
          }
          else if (response == "success")
          {  

            alert("Sukses tambah data category "+category_name);

            // close the pop up
            $("#add_modal_belanjaOnlineCategory").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnlineCategory(status_data_value);

            // read records again;
            readRecordsBelanjaOnlineCategory();

            // clear fields from the popup
            clearRecordsBelanjaOnlineCategory();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal tambah data category "+category_name);
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });
	
}


function clearRecordsBelanjaOnlineCategory()
{
	document.getElementById("modalFormViewBelanjaOnlineCategory").reset();
	document.getElementById("modalFormUpdateBelanjaOnlineCategory").reset();
	document.getElementById("modalFormAddBelanjaOnlineCategory").reset();

}

function RemoveClassBelanjaOnlineCategory(status_data) {

	if (status_data == "add") 
	{
		$("#belanjaOnlineCategory_name").removeClass('errorValidation');
	}
	else
	{
		$("#update_belanjaOnlineCategory_name").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldBelanjaOnlineCategory(status_data) {

   if(status_data == "add")
   {
    if($("#belanjaOnlineCategory_name").val() == "")
    {
     $("#belanjaOnlineCategory_name").addClass('errorValidation');
     $("#belanjaOnlineCategory_name").focus();
   }
 }
 else
 {
  if($("#update_belanjaOnlineCategory_name").val() == "")
  {
   $("#update_belanjaOnlineCategory_name").addClass('errorValidation');
   $("#update_belanjaOnlineCategory_name").focus();
 }
}  

alert("Harap isi field yang ditandai");

}


// View data by id
function ViewDataBelanjaOnlineCategory(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var belanjaOnlineCategory = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (belanjaOnlineCategory.category_belanja_online_name) ? $("#view_belanjaOnlineCategory_name").text(belanjaOnlineCategory.category_belanja_online_name)  :  $("#view_belanjaOnlineCategory_name").text("-");
         
         if (belanjaOnlineCategory.status == 0) 
         {
         	var belanjaOnlineCategorystatus = "Tidak Aktif";
         }
         else if (belanjaOnlineCategory.status == 1) 
         {
         	var belanjaOnlineCategorystatus = "Aktif";
         }
         else
         {
         	var belanjaOnlineCategorystatus = "-";
         }

         $("#view_belanjaOnlineCategory_status").text(belanjaOnlineCategorystatus);
         (belanjaOnlineCategory.user_create) ? $("#view_belanjaOnlineCategory_user_create").text(belanjaOnlineCategory.user_create)  :  $("#view_belanjaOnlineCategory_user_create").text("-");
         (belanjaOnlineCategory.user_create_date) ? $("#view_belanjaOnlineCategory_user_create_date").text(belanjaOnlineCategory.user_create_date)  :  $("#view_belanjaOnlineCategory_user_create_date").text("-");
         (belanjaOnlineCategory.user_update) ? $("#view_belanjaOnlineCategory_user_update").text(belanjaOnlineCategory.user_update)  :  $("#view_belanjaOnlineCategory_user_update").text("-");
         (belanjaOnlineCategory.user_update_date) ? $("#view_belanjaOnlineCategory_user_update_date").text(belanjaOnlineCategory.user_update_date)  :  $("#view_belanjaOnlineCategory_user_update_date").text("-");

         // if(belanjaOnlineCategory.category_belanja_online_image)
         // 	$('#view_belanjaOnlineCategory_image_img').attr('src', base_url_belanjaOnlineCategory_img+belanjaOnlineCategory.category_belanja_online_image);

         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#view_modal_belanjaOnlineCategory").modal("show");
 }


 function DeleteBelanjaOnlineCategory(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_belanjaOnlineCategory + "checkBelanjaOnlineCategoryFK.php",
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
     $.post(base_url_belanjaOnlineCategory + "deleteBelanjaOnlineCategory.php", {
       id: id
     },
     function (data, status) {
         // reload belanjaOnlineCategory by using readRecords();
         readRecordsBelanjaOnlineCategory();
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
function GetBelanjaOnlineCategoryDetails(id) {

  $body = $("body");
  $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_belanjaOnlineCategory_id").val(id);

   $.post(base_url_belanjaOnlineCategory + "readBelanjaOnlineCategoryDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var belanjaOnlineCategory = JSON.parse(data);

      	// Adding existing values to the modal popup fields
      	$("#update_belanjaOnlineCategory_name").val(belanjaOnlineCategory.category_belanja_online_name);
       $("#update_belanjaOnlineCategory_status").val(belanjaOnlineCategory.status);

       $body.removeClass("loading");

     })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#update_modal_belanjaOnlineCategory").modal("show");
 }


 function UpdateBelanjaOnlineCategoryDetails() {

   $body = $("body");
   $body.addClass("loading");

   var category_belanja_online_name = $("#update_belanjaOnlineCategory_name").val();
   var form = $('#modalFormUpdateBelanjaOnlineCategory')[0]; 
   var formData = new FormData(form);

   $.ajax({
    url: base_url_belanjaOnlineCategory + "updateBelanjaOnlineCategoryDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassBelanjaOnlineCategory('');
            ErrorEmptyFieldBelanjaOnlineCategory('');
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data Category "+category_belanja_online_name);

            // close the pop up
            $("#update_modal_belanjaOnlineCategory").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnlineCategory('');

            // read records again;
            readRecordsBelanjaOnlineCategory();

            // clear fields from the popup
            clearRecordsBelanjaOnlineCategory();
            $body.removeClass("loading");
          }
          else
          {
            alert("Gagal ubah data category "+category_belanja_online_name);
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });
 }

 function sortBelanjaOnlineCategory(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("belanjaOnlineCategoryTable");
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

