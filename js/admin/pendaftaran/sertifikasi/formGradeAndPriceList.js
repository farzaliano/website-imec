var base_url_formGradeAndPriceList = "../function/admin/pendaftaran/sertifikasi/form-grade-and-price-list/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_formGradeAndPriceList').on('hidden.bs.modal', function () {
		clearRecordsFormGradeAndPriceList();
	})

	$('#view_modal_formGradeAndPriceList').on('hidden.bs.modal', function () {
		clearRecordsFormGradeAndPriceList();
	})

	$('#sort_modal_formGradeAndPriceList').on('shown.bs.modal', function () {
    $body = $("body");
    $body.addClass("loading");
    $.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListOrder.php", {
    },
    function (data, status) {
     $("#table_formGradeAndPriceList_order").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

	$('#sort_modal_formGradeAndPriceList').on('hidden.bs.modal', function () {
		readRecordsFormGradeAndPriceList();
	})


   // Press Enter
   $('#formGradeAndPriceListSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#formGradeAndPriceListSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");   
    revenueId = revenue_id_global;
    var keyword = $('#formGradeAndPriceListSearch').val();
    var selectedClm = $('#formGradeAndPriceListFilter').val();
    var dataCount = $('#formGradeAndPriceListDataCount').val();

    $.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#formGradeAndPriceListFilter').val(selectedClm);
     $('#formGradeAndPriceListDataCount').val(dataCount);
     $body.removeClass("loading");

   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

   // COLUMN FILTER
   $('#formGradeAndPriceListFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");   
    revenueId = revenue_id_global;
    var keyword = $('#formGradeAndPriceListSearch').val();
    var selectedClm = $('#formGradeAndPriceListFilter').val();
    var dataCount = $('#formGradeAndPriceListDataCount').val();

    $.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#formGradeAndPriceListFilter').val(selectedClm);
     $('#formGradeAndPriceListDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

   // DATA COUNT
   $('#formGradeAndPriceListDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#formGradeAndPriceListSearch').val();
    var selectedClm = $('#formGradeAndPriceListFilter').val();
    var dataCount = $('#formGradeAndPriceListDataCount').val();

    $.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
   },function(data){
     $('.records_content').html(data);
     $('#formGradeAndPriceListFilter').val(selectedClm);
     $('#formGradeAndPriceListDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

  });


// });

// Read records
function readRecordsFormGradeAndPriceList(genre, form, halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#formGradeAndPriceListDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php", {
    genre:genre,
    form:form,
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
    $('#formGradeAndPriceListDataCount').val(dataCount);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });


}

// Read records
// function readRecordsFormGradeAndPriceList2(halaman, keyword, selectedClm, sort, columnName, dataCount) {
//    revenueId = revenue_id_global;
// 	$.get("../modal/admin/pendaftaran/sertifikasi/modalFormGradeAndPriceList.php", {
// 	},
// 	function (data, status) {
// 		$("#active_modals").html(data);
// 		// $('#formGradeAndPriceListDataCount').val(dataCount);
// 		// $body.removeClass("loading");
// 		revenueId = revenue_id_global;
// 		$body = $("body");
// 		$body.addClass("loading");
// 		if(dataCount)
// 			var dataCount = $('#formGradeAndPriceListDataCount').val();
// 		else
// 			var dataCount = 5;
// 		$.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php", {
// 			halaman: halaman,
// 			keyword: keyword,
// 			selectedClm: selectedClm,
// 			sort: sort,
// 			columnName: columnName,
// 			revenueId: revenueId,
// 			dataCount:dataCount
// 		},
// 		function (data, status) {
// 			$(".records_content").html(data);
// 			$('#formGradeAndPriceListDataCount').val(dataCount);
// 			$body.removeClass("loading");
// 		}
// 		)
//         .fail(function(xhr, status, error) {
// 	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// });
// 	}
// 	)
//     .fail(function(xhr, status, error) {
// 	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// });

// }

function AddRecordFormGradeAndPriceList()
{
	$body = $("body");
	$body.addClass("loading");

	var genre_name = $("#formGradeAndPriceList_genre").val();
  var form_type = $("#formGradeAndPriceList_form").val();

  var form = $('#modalFormAddFormGradeAndPriceList')[0]; 
  var formData = new FormData(form);

  $.ajax({
    url: base_url_formGradeAndPriceList + "addFormGradeAndPriceListRecord.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassFormGradeAndPriceList(status_data_value);
            ErrorEmptyFieldFormGradeAndPriceList(status_data_value);
            $body.removeClass("loading");
          }
          else if (response == "ERROR_VALUE_LENGTH")
          { 
            RemoveClassFormGradeAndPriceList(status_data_value);
            ErrorValueLengthGradeAndPriceList(status_data_value);
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses tambah data grade dan harga");

            // close the pop up
            $("#add_modal_formGradeAndPriceList").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormGradeAndPriceList(status_data_value);

            // read records again;
            readRecordsFormGradeAndPriceList(genre_name,form_type);

            // clear fields from the popup
            clearRecordsFormGradeAndPriceList();
            $body.removeClass("loading");

          }
          else
          {
           alert("Gagal tambah data");
           $body.removeClass("loading");
         }
       },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }
     });
}


function clearRecordsFormGradeAndPriceList()
{
	document.getElementById("modalFormViewFormGradeAndPriceList").reset();
	document.getElementById("modalFormUpdateFormGradeAndPriceList").reset();
	document.getElementById("modalFormAddFormGradeAndPriceList").reset();

}

function RemoveClassFormGradeAndPriceList(status_data) {

	if (status_data == "add") 
	{
		$("#formGradeAndPriceList_price").removeClass('errorValidation');
		$("#formGradeAndPriceList_price_digital").removeClass('errorValidation');
    $("#formGradeAndPriceList_grade").removeClass('errorValidation');
    $("#formGradeAndPriceList_category").removeClass('errorValidation');
  }
  else
  {
    $("#update_formGradeAndPriceList_price").removeClass('errorValidation');
	$("#update_formGradeAndPriceList_price_digital").removeClass('errorValidation');
    $("#update_formGradeAndPriceList_grade").removeClass('errorValidation');
  }
}

 //ERROR VALIDATION
 function ErrorEmptyFieldFormGradeAndPriceList(status_data) {

   if(status_data == "add")
   {
    if($("#formGradeAndPriceList_price").val() == "")
    {
     $("#formGradeAndPriceList_price").addClass('errorValidation');
     $("#formGradeAndPriceList_price").focus();
   }
   if($("#formGradeAndPriceList_price_digital").val() == "")
    {
     $("#formGradeAndPriceList_price_digital").addClass('errorValidation');
     $("#formGradeAndPriceList_price_digital").focus();
   }
   if($("#formGradeAndPriceList_grade").val() == "")
   {
     $("#formGradeAndPriceList_grade").addClass('errorValidation');
     $("#formGradeAndPriceList_grade").focus();
   }
   if($("#formGradeAndPriceList_category").val() == "")
   {
     $("#formGradeAndPriceList_category").addClass('errorValidation');
     $("#formGradeAndPriceList_category").focus();
   }
 }
 else
 {
  if($("#update_formGradeAndPriceList_price").val() == "")
  {
   $("#update_formGradeAndPriceList_price").addClass('errorValidation');
   $("#update_formGradeAndPriceList_price").focus();
 }
 if($("#update_formGradeAndPriceList_price_digital").val() == "")
  {
   $("#update_formGradeAndPriceList_price_digital").addClass('errorValidation');
   $("#update_formGradeAndPriceList_price_digital").focus();
 }
 if($("#update_formGradeAndPriceList_grade").val() == "")
 {
   $("#update_formGradeAndPriceList_grade").addClass('errorValidation');
   $("#update_formGradeAndPriceList_grade").focus();
 }
}  

alert("Harap isi field yang ditandai");

}

function ErrorValueLengthGradeAndPriceList(status_data) {

 if(status_data == "add")
 {
   $("#formGradeAndPriceList_price").addClass('errorValidation');
   $("#formGradeAndPriceList_price_digital").addClass('errorValidation');
   $("#formGradeAndPriceList_price").focus();
 }
 else
 {
   $("#update_formGradeAndPriceList_price").addClass('errorValidation');
   $("#update_formGradeAndPriceList_price_digital").addClass('errorValidation');
   $("#update_formGradeAndPriceList_price").focus();
 }  

 alert("Nilai digit harga tidak boleh melebihi batas (Maksimal 13 karakter)");

}


// View data by id
function ViewDataFormGradeAndPriceList(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_formGradeAndPriceList + "readFormGradeAndPriceListDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var formGradeAndPriceList = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formGradeAndPriceList.kategori) ? $("#view_formGradeAndPriceList_category").text(formGradeAndPriceList.kategori)  :  $("#view_formGradeAndPriceList_category").text("-");
         (formGradeAndPriceList.price_value_round) ? $("#view_formGradeAndPriceList_price").text(RupiahConvert(formGradeAndPriceList.price_value_round))  :  $("#view_formGradeAndPriceList_price").text("-");
		 (formGradeAndPriceList.price_digital_value_round) ? $("#view_formGradeAndPriceList_price_digital").text(RupiahConvert(formGradeAndPriceList.price_digital_value_round))  :  $("#view_formGradeAndPriceList_price_digital").text("-");
         (formGradeAndPriceList.grade) ? $("#view_formGradeAndPriceList_grade").text(formGradeAndPriceList.grade)  :  $("#view_formGradeAndPriceList_grade").text("-");
         
         if (formGradeAndPriceList.status == 0) 
         {
         	var formGradeAndPriceListstatus = "Tidak Aktif";
         }
         else if (formGradeAndPriceList.status == 1) 
         {
         	var formGradeAndPriceListstatus = "Aktif";
         }
         else
         {
         	var formGradeAndPriceListstatus = "-";
         }

         $("#view_formGradeAndPriceList_status").text(formGradeAndPriceListstatus);

         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 }); 

   //  Open modal popup
   $("#view_modal_formGradeAndPriceList").modal("show");
 }

 function RupiahConvert(bilangan)
 {
   var reverse = bilangan.toString().split('').reverse().join(''),
   rupiah   = reverse.match(/\d{1,3}/g);
   rupiah   = rupiah.join('.').split('').reverse().join('');
   rupiah = "IDR " + rupiah + ",00";
   return rupiah;
 }


 function DeleteFormGradeAndPriceList(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data grade dan harga ini?");

   if (conf == true) {
    $.post(base_url_formGradeAndPriceList + "deleteFormGradeAndPriceList.php", {
     id: id
   },
   function (data, status) {
     var genre = $('#grade_and_price_genre').val();
     var form = $('#grade_and_price_form').val();
         // reload formGradeAndPriceList by using readRecords();
         readRecordsFormGradeAndPriceList(genre,form);
         // $body.removeClass("loading");
         alert("Sukses menghapus data !"); 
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
function GetFormGradeAndPriceListDetails(id) {
  $body = $("body");
  $body.addClass("loading");
   // Add id to the hidden field for future usage
   $("#update_formGradeAndPriceList_id").val(id);

   $.post(base_url_formGradeAndPriceList + "readFormGradeAndPriceListDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var formGradeAndPriceList = JSON.parse(data);

      var id = formGradeAndPriceList.genre_id;

      	// Adding existing values to the modal popup fields
        (formGradeAndPriceList.kategori) ? $("#update_formGradeAndPriceList_category").text(formGradeAndPriceList.kategori)  :  $("#update_formGradeAndPriceList_category").text("-");
      	$("#update_formGradeAndPriceList_price").val((formGradeAndPriceList.price_value_round));
		$("#update_formGradeAndPriceList_price_digital").val((formGradeAndPriceList.price_digital_value_round));
       $("#update_formGradeAndPriceList_grade").val(formGradeAndPriceList.grade);
       $("#update_formGradeAndPriceList_form").val(formGradeAndPriceList.kode_form);

       $body.removeClass("loading");
     }
     )
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });  

   //  Open modal popup
   $("#update_modal_formGradeAndPriceList").modal("show");
 }


 function UpdateFormGradeAndPriceListDetails() {

   $body = $("body");
   $body.addClass("loading");

   var genre_name = $('#grade_and_price_genre').val();
   var form_type = $('#grade_and_price_form').val();
   var form = $('#modalFormUpdateFormGradeAndPriceList')[0]; 
   var formData = new FormData(form);

   $.ajax({
    url: base_url_formGradeAndPriceList + "updateFormGradeAndPriceListDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassFormGradeAndPriceList('');
            ErrorEmptyFieldFormGradeAndPriceList('');
            $body.removeClass("loading");
          }
          else if (response == "ERROR_VALUE_LENGTH")
          { 
            RemoveClassFormGradeAndPriceList('');
            ErrorValueLengthGradeAndPriceList('');
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data grade dan harga !");

            // close the pop up
            $("#update_modal_formGradeAndPriceList").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormGradeAndPriceList('');

            // read records again;
            readRecordsFormGradeAndPriceList(genre_name,form_type);

            // clear fields from the popup
            clearRecordsFormGradeAndPriceList();
            $body.removeClass("loading");
          }
          else
          {
           alert("Gagal ubah data grade dan harga !");
           $body.removeClass("loading");
         }
       },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }
     });
 }

 function sortFormGradeAndPriceList(n) {
return false;
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("formGradeAndPriceListTable");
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

