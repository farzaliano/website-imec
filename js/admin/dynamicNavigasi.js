var base_url_dynamicNavigasi = "../function/admin/dynamic-navigasi/";
var base_url_function = "../function/";
var base_url_dynamicNavigasi_img = "../img/dynamic_navigasi/";
var base_url_grade_img = "../img/grade/";


// $(document).ready(function()
// { 

   $('#update_modal_dynamicNavigasi').on('hidden.bs.modal', function () {
      clearRecordsDynamicNavigasi();
      RemoveClassDynamicNavigasi('');
   })

   $('#view_modal_dynamicNavigasi').on('hidden.bs.modal', function () {
      clearRecordsDynamicNavigasi();

   })

   $('#sort_modal_dynamicNavigasi').on('shown.bs.modal', function () {
      $("#table_dynamicNavigasi_order").load(base_url_dynamicNavigasi + "readDynamicNavigasiOrder.php");
   })


   $('#sort_modal_dynamicNavigasi').on('hidden.bs.modal', function () {
      readRecordsDynamicNavigasi();

   })

   // Press Enter
   $('#dynamicNavigasiSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#dynamicNavigasiSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading"); 

      revenueId = revenue_id_global;
      var keyword = $('#dynamicNavigasiSearch').val();
      var selectedClm = $('#dynamicNavigasiFilter').val();
      var dataCount = $('#dynamicNavigasiDataCount').val();

      $.get(base_url_dynamicNavigasi + "readDynamicNavigasiRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicNavigasiFilter').val(selectedClm);
         $('#dynamicNavigasiDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});

   // COLUMN FILTER
   $('#dynamicNavigasiFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading"); 
      revenueId = revenue_id_global;
      var keyword = $('#dynamicNavigasiSearch').val();
      var selectedClm = $('#dynamicNavigasiFilter').val();
      var dataCount = $('#dynamicNavigasiDataCount').val();

      $.get(base_url_dynamicNavigasi + "readDynamicNavigasiRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicNavigasiFilter').val(selectedClm);
         $('#dynamicNavigasiDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});

   // DATA COUNT
   $('#dynamicNavigasiDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicNavigasiSearch').val();
      var selectedClm = $('#dynamicNavigasiFilter').val();
      var dataCount = $('#dynamicNavigasiDataCount').val();

      $.get(base_url_dynamicNavigasi + "readDynamicNavigasiRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicNavigasiFilter').val(selectedClm);
         $('#dynamicNavigasiDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

});
// });



function readRecordsDynamicNavigasi(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#dynamicNavigasiDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_dynamicNavigasi + "readDynamicNavigasiRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#dynamicNavigasiDataCount').val(dataCount);
      $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

}

function AddRecordDynamicNavigasi()
{
   $body = $("body");
   $body.addClass("loading");


   var page = $("#dynamic_navigasi_page option:selected").text();

   var form = $('#modalFormAddDynamicNavigasi')[0]; 
   var formData = new FormData(form);
   
   var dynamic_navigasi_content = CKEDITOR.instances.dynamic_navigasi_content.getData();
   formData.append("dynamic_navigasi_content", dynamic_navigasi_content);


   $.ajax({
      url: base_url_dynamicNavigasi + "addDynamicNavigasiRecord.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicNavigasi(status_data_value);
            ErrorEmptyFieldDynamicNavigasi(status_data_value);
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicNavigasi(status_data_value);
            ErrorDateDynamicNavigasi(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data konten "+page);

            // close the pop up
            $("#add_modal_dynamicNavigasi").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicNavigasi(status_data_value);

            // read records again;
            readRecordsDynamicNavigasi();

            // clear fields from the popup
            clearRecordsDynamicNavigasi();
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal tambah data konten "+page);
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
   });
}

   function clearRecordsDynamicNavigasi()
   {
      document.getElementById("modalFormAddDynamicNavigasi").reset();
      document.getElementById("modalFormViewDynamicNavigasi").reset();
      document.getElementById("modalFormUpdateDynamicNavigasi").reset();

        CKEDITOR.instances['dynamic_navigasi_content'].setData('');
   CKEDITOR.instances['update_dynamic_navigasi_content'].setData('');
   CKEDITOR.instances['view_dynamic_navigasi_content'].setData('');
   }

   function RemoveClassDynamicNavigasi(status_data) {
      if(status_data == "add")
      {
         $("#dynamic_navigasi_page").removeClass('errorValidation');
         $("#dynamic_navigasi_title").removeClass('errorValidation');
         $("#dynamic_navigasi_content_box").removeClass('errorValidation');
         $("#dynamic_navigasi_expire_date").removeClass('errorValidation');

      }
      else
      {

         $("#update_dynamic_navigasi_page").removeClass('errorValidation');
         $("#update_dynamic_navigasi_title").removeClass('errorValidation');
         $("#update_dynamic_navigasi_content_box").removeClass('errorValidation');
         $("#update_dynamic_navigasi_expire_date").removeClass('errorValidation');
      }
   }

 //ERROR VALIDATION
 function ErrorEmptyFieldDynamicNavigasi(status_data) 
 {
   if(status_data == "add")
   {
     
      // var update_dynamic_navigasi_content = CKEDITOR.instances.update_dynamic_navigasi_content.getData();
      if (CKEDITOR.instances.dynamic_navigasi_content.getData() == "") 
      {
         $("#dynamic_navigasi_content_box").addClass('errorValidation');
         $("#dynamic_navigasi_content_box").focus();
      }
      if ($("#dynamic_navigasi_title").val() == "") 
      {
         $("#dynamic_navigasi_title").addClass('errorValidation');
         $("#dynamic_navigasi_title").focus();
      }
       if ($("#dynamic_navigasi_page").val() == "") 
      {
         $("#dynamic_navigasi_page").addClass('errorValidation');
         $("#dynamic_navigasi_page").focus();
      }
   }
   else
   {
      if (CKEDITOR.instances.update_dynamic_navigasi_content.getData() == "") 
      {
         $("#update_dynamic_navigasi_content_box").addClass('errorValidation');
         $("#update_dynamic_navigasi_content_box").focus();
      }
      if ($("#update_dynamic_navigasi_title").val() == "") 
      {
         $("#update_dynamic_navigasi_title").addClass('errorValidation');
         $("#update_dynamic_navigasi_title").focus();
      }
      if ($("#update_dynamic_navigasi_page").val() == "") 
      {
         $("#update_dynamic_navigasi_page").addClass('errorValidation');
         $("#update_dynamic_navigasi_page").focus();
      }
      
      
   }


   alert("Harap isi field yang ditandai");
}

function ErrorDateDynamicNavigasi(status_data)
{
   if(status_data == "add")
   {
      $("#dynamic_navigasi_expire_date").addClass('errorValidation');
      $("#dynamic_navigasi_expire_date").focus();
   }
   else
   {
      $("#update_dynamic_navigasi_expire_date").addClass('errorValidation');
      $("#update_dynamic_navigasi_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid");
}

function DeleteDynamicNavigasi(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data konten ini?");

   if (conf == true) {

      $.post(base_url_dynamicNavigasi + "deleteDynamicNavigasi.php", {
         id: id
      },
      function (data, status) {
         // reload belanjaOnline by using readRecords();
         readRecordsDynamicNavigasi();
         // $body.removeClass("loading");
         alert("Sukses menghapus data konten!"); 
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


// View data by id
function ViewDataDynamicNavigasi(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_dynamicNavigasi + "readDynamicNavigasiDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var dynamicNavigasi = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (dynamicNavigasi.navigasi_menu_name) ? $("#view_dynamic_navigasi_page").text(dynamicNavigasi.navigasi_menu_name)  :  $("#view_dynamic_navigasi_page").text("-");
         (dynamicNavigasi.dynamic_content_title) ? $("#view_dynamic_navigasi_title").text(dynamicNavigasi.dynamic_content_title)  :  $("#view_dynamic_navigasi_title").text("-");
         // (dynamicNavigasi.dynamic_content_content) ? $("#view_dynamic_navigasi_content").text(dynamicNavigasi.dynamic_content_content)  :  $("#view_dynamic_navigasi_content").text("-");
         (dynamicNavigasi.dynamic_content_content) ? CKEDITOR.instances['view_dynamic_navigasi_content'].setData(dynamicNavigasi.dynamic_content_content)  :  CKEDITOR.instances['view_dynamic_navigasi_content'].setData('-');

         if (dynamicNavigasi.status == 0) 
         {
            var dynamic_navigasistatus = "Tidak Aktif";
         }
         else if (dynamicNavigasi.status == 1) 
         {
            var dynamic_navigasistatus = "Aktif";
         }
         else
         {
            var dynamic_navigasistatus = "-";
         }

         $("#view_dynamic_navigasi_status").text(dynamic_navigasistatus);
         (dynamicNavigasi.active_date) ? $("#view_dynamic_navigasi_active_date").text(dynamicNavigasi.active_date)  :  $("#view_dynamic_navigasi_active_date").text("-");
         (dynamicNavigasi.expire_date) ? $("#view_dynamic_navigasi_expire_date").text(dynamicNavigasi.expire_date)  :  $("#view_dynamic_navigasi_expire_date").text("-");         
         (dynamicNavigasi.user_create) ? $("#view_dynamic_navigasi_user_create").text(dynamicNavigasi.user_create)  :  $("#view_dynamic_navigasi_user_create").text("-");
         (dynamicNavigasi.user_create_date) ? $("#view_dynamic_navigasi_user_create_date").text(dynamicNavigasi.user_create_date)  :  $("#view_dynamic_navigasi_user_create_date").text("-");
         (dynamicNavigasi.user_update) ? $("#view_dynamic_navigasi_user_update").text(dynamicNavigasi.user_update)  :  $("#view_dynamic_navigasi_user_update").text("-");
         (dynamicNavigasi.user_update_date) ? $("#view_dynamic_navigasi_user_update_date").text(dynamicNavigasi.user_update_date)  :  $("#view_dynamic_navigasi_user_update_date").text("-");

         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   //  Open modal popup
   $("#view_modal_dynamicNavigasi").modal("show");
}



// Read record by id
function GetDynamicNavigasiDetails(id) {

   // Add id to the hidden field for future usage
   $("#update_dynamic_navigasi_id").val(id);

   $.post(base_url_dynamicNavigasi + "readDynamicNavigasiDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var dynamicNavigasi = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_dynamic_navigasi_page").val(dynamicNavigasi.id);
      $("#update_dynamic_navigasi_title").val(dynamicNavigasi.dynamic_content_title);
         // (dynamicNavigasi.dynamic_content_content) ? $("#update_dynamic_navigasi_content").val(dynamicNavigasi.dynamic_content_content)  :  $("#update_dynamic_navigasi_content").val("-");
         CKEDITOR.instances['update_dynamic_navigasi_content'].setData(dynamicNavigasi.dynamic_content_content);
         

         $("#update_dynamic_navigasi_status").val(dynamicNavigasi.status);
         $("#update_dynamic_navigasi_active_date").val(dynamicNavigasi.active_date);
         $("#update_dynamic_navigasi_expire_date").val(dynamicNavigasi.expire_date);         
         $("#update_dynamic_navigasi_user_create").val(dynamicNavigasi.user_create);
         $("#update_dynamic_navigasi_user_create_date").val(dynamicNavigasi.user_create_date); 
         $("#update_dynamic_navigasi_user_update").val(dynamicNavigasi.user_update);
         $("#update_dynamic_navigasi_user_update_date").val(dynamicNavigasi.user_update_date);


      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   //  Open modal popup
   $("#update_modal_dynamicNavigasi").modal("show");
}


function UpdateDynamicNavigasiDetails() {

  $body = $("body");
  $body.addClass("loading");

  var page = $("#update_dynamic_navigasi_page option:selected").text();
  var form = $('#modalFormUpdateDynamicNavigasi')[0]; 
  var formData = new FormData(form);

  var update_dynamic_navigasi_content = CKEDITOR.instances.update_dynamic_navigasi_content.getData();
   formData.append("update_dynamic_navigasi_content", update_dynamic_navigasi_content);


  $.ajax({
   url: base_url_dynamicNavigasi + "updateDynamicNavigasiDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicNavigasi('');
            ErrorEmptyFieldDynamicNavigasi('');
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicNavigasi('');
            ErrorDateDynamicNavigasi('');
            $body.removeClass("loading");
         }

        else if (response == "success")
        {  

            alert("Sukses ubah data konten '"+page+"'");

            // close the pop up
            $("#update_modal_dynamicNavigasi").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicNavigasi('');

            // read records again;
            readRecordsDynamicNavigasi();

            // clear fields from the popup
            clearRecordsDynamicNavigasi('');
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal ubah data konten '"+page+"'");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      
   });
}

function sortDynamicNavigasi(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("dynamicNavigasiTable");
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

