var base_url_layananTambahan = "../function/admin/program-pelatihan/layanan-tambahan/";
var base_url_function = "../function/";
var base_url_layananTambahan_img = "../img/layananTambahan/";
var base_url_grade_img = "../img/grade/";


$(document).ready(function()
{ 


 $('#update_modal_layananTambahan').on('hidden.bs.modal', function () {
  clearRecordsLayananTambahan();
})

 $('#view_modal_layananTambahan').on('hidden.bs.modal', function () {
  clearRecordsLayananTambahan();
})

 $('#sort_modal_layananTambahan').on('shown.bs.modal', function () {
  $("#table_layananTambahan_order").load(base_url_layananTambahan + "readLayananTambahanOrder.php");
})

 $('#sort_modal_layananTambahan').on('hidden.bs.modal', function () {
  readRecordsLayananTambahan();

})

   // Press Enter
   $('#layananTambahanSearch').keyup(function(e){
    if(e.keyCode == 13)
    {
     $(this).trigger("enterKey");
   }
 });

   // SEARCH
   $('#layananTambahanSearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#layananTambahanSearch').val();
    var selectedClm = $('#layananTambahanFilter').val();
    var dataCount = $('#layananTambahanDataCount').val();

    $.get(base_url_layananTambahan + "readLayananTambahanRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#layananTambahanFilter').val(selectedClm);
     $('#layananTambahanDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  
  });

   // COLUMN FILTER
   $('#layananTambahanFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#layananTambahanSearch').val();
    var selectedClm = $('#layananTambahanFilter').val();
    var dataCount = $('#layananTambahanDataCount').val();

    $.get(base_url_layananTambahan + "readLayananTambahanRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#layananTambahanFilter').val(selectedClm);
     $('#layananTambahanDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 
  });

   // DATA COUNT
   $('#layananTambahanDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#layananTambahanSearch').val();
    var selectedClm = $('#layananTambahanFilter').val();
    var dataCount = $('#layananTambahanDataCount').val();

    $.get(base_url_layananTambahan + "readLayananTambahanRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#layananTambahanFilter').val(selectedClm);
     $('#layananTambahanDataCount').val(dataCount);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });
 });

// Read records
function readRecordsLayananTambahan(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 if(dataCount)
  var dataCount = $('#layananTambahanDataCount').val();
else
  var dataCount = 5;

$.get(base_url_layananTambahan + "readLayananTambahanRecords.php", {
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
  $('#layananTambahanDataCount').val(dataCount);

  $body.removeClass("loading");
})
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function readRecordsLayananTambahan2(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
 $.get("../modal/admin/program-pelatihan/modalLayananTambahan.php", {

 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  if(dataCount)
    var dataCount = $('#layananTambahanDataCount').val();
  else
    var dataCount = 5;

  $.get(base_url_layananTambahan + "readLayananTambahanRecords.php", {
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
    $('#layananTambahanDataCount').val(dataCount);

    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}


function AddRecordLayananTambahan(){

 $body = $("body");
 $body.addClass("loading");

   // GET DATA
   var layananTambahan_name = $("#layananTambahan_name").val();
   var layananTambahan_price = $("#layananTambahan_price").val();
   var layananTambahan_status = $("#layananTambahan_status").val();
   var layananTambahan_info = CKEDITOR.instances.layananTambahan_info.getData();


   // DATA VALIDATION
   if(layananTambahan_name == "" || layananTambahan_price == "" || layananTambahan_info == "")
   {
    RemoveClassLayananTambahan(status_data_value);
    ErrorEmptyFieldLayananTambahan(status_data_value, layananTambahan_name, layananTambahan_info, layananTambahan_price);
    $body.removeClass("loading");
    return false;
  }

  $.post(base_url_layananTambahan + "addLayananTambahanRecord.php",  {
    layananTambahan_name: layananTambahan_name,
    layananTambahan_info: layananTambahan_info,
    layananTambahan_price: layananTambahan_price,
    layananTambahan_status: layananTambahan_status,
  }, function(data, status){

    if (data == "success") 
    {  
     alert("Sukses tambah data " + layananTambahan_name);
     $('#add_modal_layananTambahan').modal("hide");

               // Remove CSS Class
               RemoveClassLayananTambahan(status_data_value);

               // RELOAD RECORD CONTENT
               readRecordsLayananTambahan();

               // clear fields from the popup
               clearRecordsLayananTambahan();
               $body.removeClass("loading");
             }
             else
             {
              alert("Gagal menambahkan data " + layananTambahan_name);
              $body.removeClass("loading");
            }
          })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 }); 
}


function clearRecordsLayananTambahan()
{
 document.getElementById("modalFormViewLayananTambahan").reset();
 document.getElementById("modalFormUpdateLayananTambahan").reset();
 document.getElementById("modalFormAddLayananTambahan").reset();

 CKEDITOR.instances['layananTambahan_info'].setData('');
 CKEDITOR.instances['update_layananTambahan_info'].setData('');
 CKEDITOR.instances['view_layananTambahan_info'].setData('');

}

function RemoveClassLayananTambahan(status_data) {

 if (status_data == "add") 
 {
  $("#layananTambahan_name").removeClass('errorValidation');
  $("#layananTambahan_info_box").removeClass('errorValidation');
  $("#layananTambahan_price").removeClass('errorValidation');
}
else
{
  $("#update_layananTambahan_name").removeClass('errorValidation');
  $("#update_layananTambahan_info_box").removeClass('errorValidation');
  $("#update_layananTambahan_price").removeClass('errorValidation');
}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldLayananTambahan(status_data, layananTambahan_name, layananTambahan_info, layananTambahan_price) {

   if (layananTambahan_price == "") 
   {
    if(status_data == "add")
    {
     $("#layananTambahan_price").addClass('errorValidation');
     $("#layananTambahan_price").focus();
   }
   else
   {
     $("#update_layananTambahan_price").addClass('errorValidation');
     $("#update_layananTambahan_price").focus();
   }  
 }
 if (layananTambahan_info == "") 
 {
  if(status_data == "add")
  {
   $("#layananTambahan_info_box").addClass('errorValidation');
   $("#layananTambahan_info").focus();
 }
 else
 {
   $("#update_layananTambahan_info_box").addClass('errorValidation');
   $("#update_layananTambahan_info").focus();
 }  
}


if (layananTambahan_name == "") 
{
  if(status_data == "add")
  {
   $("#layananTambahan_name").addClass('errorValidation');
   $("#layananTambahan_name").focus();
 }
 else
 {
   $("#update_layananTambahan_name").addClass('errorValidation');
   $("#update_layananTambahan_name").focus();
 }  
}



alert("Harap isi field yang ditandai");

}


// View data by id
function ViewDataLayananTambahan(id) {

 $body = $("body");
 $body.addClass("loading");

 $.post(base_url_layananTambahan + "readLayananTambahanDetails.php",
 {
  id:id
},
function (data, status) {
         // Parse json data
         var layananTambahan = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (layananTambahan.nama_layanan) ? $("#view_layananTambahan_name").text(layananTambahan.nama_layanan)  :  $("#view_layananTambahan_name").text("-");
         (layananTambahan.harga_layanan) ? $("#view_layananTambahan_price").text(layananTambahan.harga_layanan)  :  $("#view_layananTambahan_price").text("-");
         (layananTambahan.info_layanan) ? CKEDITOR.instances['view_layananTambahan_info'].setData(layananTambahan.info_layanan)  :  CKEDITOR.instances['view_layananTambahan_info'].setData("-");

         (layananTambahan.user_create) ? $("#view_layananTambahan_user_create").text(layananTambahan.user_create)  :  $("#view_layananTambahan_user_create").text("-");
         (layananTambahan.user_create_date) ? $("#view_layananTambahan_user_create_date").text(layananTambahan.user_create_date)  :  $("#view_layananTambahan_user_create_date").text("-");
         (layananTambahan.user_update) ? $("#view_layananTambahan_user_update").text(layananTambahan.user_update)  :  $("#view_layananTambahan_user_update").text("-");
         (layananTambahan.user_update_date) ? $("#view_layananTambahan_user_update_date").text(layananTambahan.user_update_date)  :  $("#view_layananTambahan_user_update_date").text("-");
         
         if (layananTambahan.status == 0) 
         {
          var status = "Tidak Aktif";
        }
        else if (layananTambahan.status == 1) 
        {
          var status = "Aktif";
        }
        else
        {
          var status = "-";
        }

        (layananTambahan.status) ? $("#view_layananTambahan_status").text(status)  :  $("#view_layananTambahan_status").text("-");

        $body.removeClass("loading");
      })
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   //  Open modal popup
   $("#view_modal_layananTambahan").modal("show");
 }


 function DeleteLayananTambahan(id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_layananTambahan + "checkLayananTambahanFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {

      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Form Program Pelatihan). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus data ini?");

    if (conf == true) {
      $.post(base_url_layananTambahan + "deleteLayananTambahan.php", {
       id: id
     },
     function (data, status) {
         // reload layananTambahan by using readRecords();
         readRecordsLayananTambahan();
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
  })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

 }

// Read record by id
function GetLayananTambahanDetails(id) {

  $body = $("body");
  $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_layananTambahan_id").val(id);

   $.post(base_url_layananTambahan + "readLayananTambahanDetails.php",
   {
    id:id
  },
  function (data, status) {

      // Parse json data
      var layananTambahan = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_layananTambahan_name").val(layananTambahan.nama_layanan);
      $("#update_layananTambahan_price").val(layananTambahan.harga_layanan);
      CKEDITOR.instances['update_layananTambahan_info'].setData(layananTambahan.info_layanan);
      $("#update_layananTambahan_status").val(layananTambahan.status);
      $body.removeClass("loading");
    })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#update_modal_layananTambahan").modal("show");
 }


 function UpdateLayananTambahanDetails() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var layananTambahan_id = $("#update_layananTambahan_id").val();
   var layananTambahan_name = $("#update_layananTambahan_name").val();
   var layananTambahan_price = $("#update_layananTambahan_price").val();
   var layananTambahan_status = $("#update_layananTambahan_status").val();
   var layananTambahan_info = CKEDITOR.instances.update_layananTambahan_info.getData();

   // DATA VALIDATION
   if(layananTambahan_name == "" || layananTambahan_price == "" || layananTambahan_info == "")
   {
    RemoveClassLayananTambahan('');
    ErrorEmptyFieldLayananTambahan('', layananTambahan_name, layananTambahan_info, layananTambahan_price);
    $body.removeClass("loading");
    return false;
  }

   // Update details by requesting to the server using AJAX
   $.post(base_url_layananTambahan + "updateLayananTambahanDetails.php", 
   {
    layananTambahan_id: layananTambahan_id,
    layananTambahan_name: layananTambahan_name,
    layananTambahan_price: layananTambahan_price,
    layananTambahan_info: layananTambahan_info,
    layananTambahan_status: layananTambahan_status

  },
  function (data, status) {


    if (data == "success")
    {  
     alert("Sukses ubah data " + layananTambahan_name);

        // close the pop up
        $("#update_modal_layananTambahan").modal("hide");

        // Remove CSS Class
        RemoveClassLayananTambahan('');

        // read records again;
        readRecordsLayananTambahan();

        // clear fields from the popup
        clearRecordsLayananTambahan();
        $body.removeClass("loading");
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

 function sortLayananTambahan(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("layananTambahanTable");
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

