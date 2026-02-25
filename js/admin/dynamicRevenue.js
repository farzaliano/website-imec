var base_url_dynamicRevenue = "../function/admin/dynamic-revenue/";
var base_url_function = "../function/";
var base_url_dynamicRevenue_img = "../img/dynamic_revenue/";
var base_url_grade_img = "../img/grade/";


// $(document).ready(function()
// { 

   $('#update_modal_dynamicRevenue').on('hidden.bs.modal', function () {
      clearRecordsDynamicRevenue();
      RemoveClassDynamicRevenue('');
   })

   $('#view_modal_dynamicRevenue').on('hidden.bs.modal', function () {
      clearRecordsDynamicRevenue();

   })

   $('#sort_modal_dynamicRevenue').on('shown.bs.modal', function () {
      $("#table_dynamicRevenue_order").load(base_url_dynamicRevenue + "readDynamicRevenueOrder.php");
   })


   $('#sort_modal_dynamicRevenue').on('hidden.bs.modal', function () {
      readRecordsDynamicRevenue();

   })

   // Press Enter
   $('#dynamicRevenueSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#dynamicRevenueSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicRevenueSearch').val();
      var selectedClm = $('#dynamicRevenueFilter').val();
      var dataCount = $('#dynamicRevenueDataCount').val();

      $.get(base_url_dynamicRevenue + "readDynamicRevenueRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicRevenueFilter').val(selectedClm);
         $('#dynamicRevenueDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   // COLUMN FILTER
   $('#dynamicRevenueFilter').change(function()
   {

      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicRevenueSearch').val();
      var selectedClm = $('#dynamicRevenueFilter').val();
      var dataCount = $('#dynamicRevenueDataCount').val();

      $.get(base_url_dynamicRevenue + "readDynamicRevenueRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicRevenueFilter').val(selectedClm);
         $('#dynamicRevenueDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   // DATA COUNT
   $('#dynamicRevenueDataCount').change(function()
   {

      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicRevenueSearch').val();
      var selectedClm = $('#dynamicRevenueFilter').val();
      var dataCount = $('#dynamicRevenueDataCount').val();

      $.get(base_url_dynamicRevenue + "readDynamicRevenueRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicRevenueFilter').val(selectedClm);
         $('#dynamicRevenueDataCount').val(dataCount);
         $body.removeClass("loading");
      })
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
   });
// });



function readRecordsDynamicRevenue(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#dynamicRevenueDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_dynamicRevenue + "readDynamicRevenueRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#dynamicRevenueDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}

function AddRecordDynamicRevenue()
{
   $body = $("body");
   $body.addClass("loading");


   var page = $("#dynamic_revenue_page option:selected").text();

   var form = $('#modalFormAddDynamicRevenue')[0]; 
   var formData = new FormData(form);
   
   var dynamic_revenue_content = CKEDITOR.instances.dynamic_revenue_content.getData();
   formData.append("dynamic_revenue_content", dynamic_revenue_content);


   $.ajax({
      url: base_url_dynamicRevenue + "addDynamicRevenueRecord.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicRevenue(status_data_value);
            ErrorEmptyFieldDynamicRevenue(status_data_value);
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicRevenue(status_data_value);
            ErrorDateDynamicRevenue(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data konten "+page);

            // close the pop up
            $("#add_modal_dynamicRevenue").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicRevenue(status_data_value);

            // read records again;
            readRecordsDynamicRevenue();

            // clear fields from the popup
            clearRecordsDynamicRevenue();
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

   function clearRecordsDynamicRevenue()
   {
      document.getElementById("modalFormAddDynamicRevenue").reset();
      document.getElementById("modalFormViewDynamicRevenue").reset();
      document.getElementById("modalFormUpdateDynamicRevenue").reset();

    CKEDITOR.instances['dynamic_revenue_content'].setData('');
   CKEDITOR.instances['update_dynamic_revenue_content'].setData('');
   CKEDITOR.instances['view_dynamic_revenue_content'].setData('');
   }

   function RemoveClassDynamicRevenue(status_data) {
      if(status_data == "add")
      {
         $("#dynamic_revenue_page").removeClass('errorValidation');
         $("#dynamic_revenue_title").removeClass('errorValidation');
         $("#dynamic_revenue_content_box").removeClass('errorValidation');
         $("#dynamic_revenue_expire_date").removeClass('errorValidation');

      }
      else
      {

         $("#update_dynamic_revenue_page").removeClass('errorValidation');
         $("#update_dynamic_revenue_title").removeClass('errorValidation');
         $("#update_dynamic_revenue_content_box").removeClass('errorValidation');
         $("#update_dynamic_revenue_expire_date").removeClass('errorValidation');
      }
   }

 //ERROR VALIDATION
 function ErrorEmptyFieldDynamicRevenue(status_data) 
 {
   if(status_data == "add")
   {
     
      // var update_dynamic_revenue_content = CKEDITOR.instances.update_dynamic_revenue_content.getData();
      if (CKEDITOR.instances.dynamic_revenue_content.getData() == "") 
      {
         $("#dynamic_revenue_content_box").addClass('errorValidation');
         $("#dynamic_revenue_content_box").focus();
      }
      if ($("#dynamic_revenue_title").val() == "") 
      {
         $("#dynamic_revenue_title").addClass('errorValidation');
         $("#dynamic_revenue_title").focus();
      }
       if ($("#dynamic_revenue_page").val() == "") 
      {
         $("#dynamic_revenue_page").addClass('errorValidation');
         $("#dynamic_revenue_page").focus();
      }
   }
   else
   {
      if (CKEDITOR.instances.update_dynamic_revenue_content.getData() == "") 
      {
         $("#update_dynamic_revenue_content_box").addClass('errorValidation');
         $("#update_dynamic_revenue_content_box").focus();
      }
      if ($("#update_dynamic_revenue_title").val() == "") 
      {
         $("#update_dynamic_revenue_title").addClass('errorValidation');
         $("#update_dynamic_revenue_title").focus();
      }
      if ($("#update_dynamic_revenue_page").val() == "") 
      {
         $("#update_dynamic_revenue_page").addClass('errorValidation');
         $("#update_dynamic_revenue_page").focus();
      }
      
      
   }


   alert("Harap isi field yang ditandai");
}

function ErrorDateDynamicRevenue(status_data)
{
   if(status_data == "add")
   {
      $("#dynamic_revenue_expire_date").addClass('errorValidation');
      $("#dynamic_revenue_expire_date").focus();
   }
   else
   {
      $("#update_dynamic_revenue_expire_date").addClass('errorValidation');
      $("#update_dynamic_revenue_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid");
}

function DeleteDynamicRevenue(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data konten ini?");

   if (conf == true) {

      $.post(base_url_dynamicRevenue + "deleteDynamicRevenue.php", {
         id: id
      },
      function (data, status) {
         // reload belanjaOnline by using readRecords();
         readRecordsDynamicRevenue();
         // $body.removeClass("loading");
         alert("Sukses menghapus data konten !"); 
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
function ViewDataDynamicRevenue(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_dynamicRevenue + "readDynamicRevenueDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var dynamicRevenue = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (dynamicRevenue.revenue_name) ? $("#view_dynamic_revenue_page").text(dynamicRevenue.revenue_name)  :  $("#view_dynamic_revenue_page").text("-");
         (dynamicRevenue.dynamic_content_title) ? $("#view_dynamic_revenue_title").text(dynamicRevenue.dynamic_content_title)  :  $("#view_dynamic_revenue_title").text("-");
         // (dynamicRevenue.dynamic_content_content) ? $("#view_dynamic_revenue_content").text(dynamicRevenue.dynamic_content_content)  :  $("#view_dynamic_revenue_content").text("-");
         (dynamicRevenue.dynamic_content_content) ? CKEDITOR.instances['view_dynamic_revenue_content'].setData(dynamicRevenue.dynamic_content_content)  :  CKEDITOR.instances['view_dynamic_revenue_content'].setData('-');

         if (dynamicRevenue.status == 0) 
         {
            var dynamic_revenuestatus = "Tidak Aktif";
         }
         else if (dynamicRevenue.status == 1) 
         {
            var dynamic_revenuestatus = "Aktif";
         }
         else
         {
            var dynamic_revenuestatus = "-";
         }

         $("#view_dynamic_revenue_status").text(dynamic_revenuestatus);
         (dynamicRevenue.active_date) ? $("#view_dynamic_revenue_active_date").text(dynamicRevenue.active_date)  :  $("#view_dynamic_revenue_active_date").text("-");
         (dynamicRevenue.expire_date) ? $("#view_dynamic_revenue_expire_date").text(dynamicRevenue.expire_date)  :  $("#view_dynamic_revenue_expire_date").text("-");         
         (dynamicRevenue.user_create) ? $("#view_dynamic_revenue_user_create").text(dynamicRevenue.user_create)  :  $("#view_dynamic_revenue_user_create").text("-");
         (dynamicRevenue.user_create_date) ? $("#view_dynamic_revenue_user_create_date").text(dynamicRevenue.user_create_date)  :  $("#view_dynamic_revenue_user_create_date").text("-");
         (dynamicRevenue.user_update) ? $("#view_dynamic_revenue_user_update").text(dynamicRevenue.user_update)  :  $("#view_dynamic_revenue_user_update").text("-");
         (dynamicRevenue.user_update_date) ? $("#view_dynamic_revenue_user_update_date").text(dynamicRevenue.user_update_date)  :  $("#view_dynamic_revenue_user_update_date").text("-");

         $body.removeClass("loading");
      })
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
      //  Open modal popup
      $("#view_modal_dynamicRevenue").modal("show");
}



// Read record by id
function GetDynamicRevenueDetails(id) {

    $body = $("body");
    $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_dynamic_revenue_id").val(id);

   $.post(base_url_dynamicRevenue + "readDynamicRevenueDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var dynamicRevenue = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_dynamic_revenue_page").val(dynamicRevenue.id);
      $("#update_dynamic_revenue_title").val(dynamicRevenue.dynamic_content_title);
         // (dynamicRevenue.dynamic_content_content) ? $("#update_dynamic_revenue_content").val(dynamicRevenue.dynamic_content_content)  :  $("#update_dynamic_revenue_content").val("-");
         CKEDITOR.instances['update_dynamic_revenue_content'].setData(dynamicRevenue.dynamic_content_content);
         

         $("#update_dynamic_revenue_status").val(dynamicRevenue.status);
         $("#update_dynamic_revenue_active_date").val(dynamicRevenue.active_date);
         $("#update_dynamic_revenue_expire_date").val(dynamicRevenue.expire_date);         
         $("#update_dynamic_revenue_user_create").val(dynamicRevenue.user_create);
         $("#update_dynamic_revenue_user_create_date").val(dynamicRevenue.user_create_date); 
         $("#update_dynamic_revenue_user_update").val(dynamicRevenue.user_update);
         $("#update_dynamic_revenue_user_update_date").val(dynamicRevenue.user_update_date);
        $body.removeClass("loading");

      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 

   //  Open modal popup
   $("#update_modal_dynamicRevenue").modal("show");
}


function UpdateDynamicRevenueDetails() {

  $body = $("body");
  $body.addClass("loading");

  var page = $("#update_dynamic_revenue_page option:selected").text();
  var form = $('#modalFormUpdateDynamicRevenue')[0]; 
  var formData = new FormData(form);

  var update_dynamic_revenue_content = CKEDITOR.instances.update_dynamic_revenue_content.getData();
   formData.append("update_dynamic_revenue_content", update_dynamic_revenue_content);


  $.ajax({
   url: base_url_dynamicRevenue + "updateDynamicRevenueDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicRevenue('');
            ErrorEmptyFieldDynamicRevenue('');
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicRevenue('');
            ErrorDateDynamicRevenue('');
            $body.removeClass("loading");
         }

        else if (response == "success")
        {  

            alert("Sukses ubah data konten '"+page+"'");

            // close the pop up
            $("#update_modal_dynamicRevenue").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicRevenue('');

            // read records again;
            readRecordsDynamicRevenue();

            // clear fields from the popup
            clearRecordsDynamicRevenue('');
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
   })
}

function sortDynamicRevenue(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("dynamicRevenueTable");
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

