var base_url_dynamicFooter = "../function/admin/dynamic-footer/";
var base_url_function = "../function/";
var base_url_dynamicFooter_img = "../img/dynamic_footer/";
var base_url_grade_img = "../img/grade/";


// $(document).ready(function()
// { 

   $('#update_modal_dynamicFooter').on('hidden.bs.modal', function () {
      clearRecordsDynamicFooter();
      RemoveClassDynamicFooter('');
   })

   $('#view_modal_dynamicFooter').on('hidden.bs.modal', function () {
      clearRecordsDynamicFooter();

   })

   $('#sort_modal_dynamicFooter').on('shown.bs.modal', function () {
      $("#table_dynamicFooter_order").load(base_url_dynamicFooter + "readDynamicFooterOrder.php");
   })


   $('#sort_modal_dynamicFooter').on('hidden.bs.modal', function () {
      readRecordsDynamicFooter();

   })

   // Press Enter
   $('#dynamicFooterSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#dynamicFooterSearch').bind("enterKey",function(e){

        $body = $("body");
        $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicFooterSearch').val();
      var selectedClm = $('#dynamicFooterFilter').val();
      var dataCount = $('#dynamicFooterDataCount').val();

      $.get(base_url_dynamicFooter + "readDynamicFooterRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicFooterFilter').val(selectedClm);
         $('#dynamicFooterDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   // COLUMN FILTER
   $('#dynamicFooterFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicFooterSearch').val();
      var selectedClm = $('#dynamicFooterFilter').val();
      var dataCount = $('#dynamicFooterDataCount').val();

      $.get(base_url_dynamicFooter + "readDynamicFooterRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicFooterFilter').val(selectedClm);
         $('#dynamicFooterDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});

   // DATA COUNT
   $('#dynamicFooterDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#dynamicFooterSearch').val();
      var selectedClm = $('#dynamicFooterFilter').val();
      var dataCount = $('#dynamicFooterDataCount').val();

      $.get(base_url_dynamicFooter + "readDynamicFooterRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#dynamicFooterFilter').val(selectedClm);
         $('#dynamicFooterDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});
// });



function readRecordsDynamicFooter(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#dynamicFooterDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_dynamicFooter + "readDynamicFooterRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#dynamicFooterDataCount').val(dataCount);
      $body.removeClass("loading");
   })
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function AddRecordDynamicFooter()
{
   $body = $("body");
   $body.addClass("loading");


   var page = $("#dynamic_footer_page option:selected").text();

   var form = $('#modalFormAddDynamicFooter')[0]; 
   var formData = new FormData(form);
   
   var dynamic_footer_content = CKEDITOR.instances.dynamic_footer_content.getData();
   formData.append("dynamic_footer_content", dynamic_footer_content);


   $.ajax({
      url: base_url_dynamicFooter + "addDynamicFooterRecord.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicFooter(status_data_value);
            ErrorEmptyFieldDynamicFooter(status_data_value);
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicFooter(status_data_value);
            ErrorDateDynamicFooter(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data konten "+page);

            // close the pop up
            $("#add_modal_dynamicFooter").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicFooter(status_data_value);

            // read records again;
            readRecordsDynamicFooter();

            // clear fields from the popup
            clearRecordsDynamicFooter();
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

   function clearRecordsDynamicFooter()
   {
      document.getElementById("modalFormAddDynamicFooter").reset();
      document.getElementById("modalFormViewDynamicFooter").reset();
      document.getElementById("modalFormUpdateDynamicFooter").reset();

    CKEDITOR.instances['dynamic_footer_content'].setData('');
   CKEDITOR.instances['update_dynamic_footer_content'].setData('');
   CKEDITOR.instances['view_dynamic_footer_content'].setData('');

   }

   function RemoveClassDynamicFooter(status_data) {
      if(status_data == "add")
      {
         $("#dynamic_footer_page").removeClass('errorValidation');
         $("#dynamic_footer_title").removeClass('errorValidation');
         $("#dynamic_footer_content_box").removeClass('errorValidation');
         $("#dynamic_footer_expire_date").removeClass('errorValidation');

      }
      else
      {

         $("#update_dynamic_footer_page").removeClass('errorValidation');
         $("#update_dynamic_footer_title").removeClass('errorValidation');
         $("#update_dynamic_footer_content_box").removeClass('errorValidation');
         $("#update_dynamic_footer_expire_date").removeClass('errorValidation');
      }
   }

 //ERROR VALIDATION
 function ErrorEmptyFieldDynamicFooter(status_data) 
 {
   if(status_data == "add")
   {
     
      // var update_dynamic_footer_content = CKEDITOR.instances.update_dynamic_footer_content.getData();
      if (CKEDITOR.instances.dynamic_footer_content.getData() == "") 
      {
         $("#dynamic_footer_content_box").addClass('errorValidation');
         $("#dynamic_footer_content_box").focus();
      }
      if ($("#dynamic_footer_title").val() == "") 
      {
         $("#dynamic_footer_title").addClass('errorValidation');
         $("#dynamic_footer_title").focus();
      }
       if ($("#dynamic_footer_page").val() == "") 
      {
         $("#dynamic_footer_page").addClass('errorValidation');
         $("#dynamic_footer_page").focus();
      }
   }
   else
   {
      if (CKEDITOR.instances.update_dynamic_footer_content.getData() == "") 
      {
         $("#update_dynamic_footer_content_box").addClass('errorValidation');
         $("#update_dynamic_footer_content_box").focus();
      }
      if ($("#update_dynamic_footer_title").val() == "") 
      {
         $("#update_dynamic_footer_title").addClass('errorValidation');
         $("#update_dynamic_footer_title").focus();
      }
      if ($("#update_dynamic_footer_page").val() == "") 
      {
         $("#update_dynamic_footer_page").addClass('errorValidation');
         $("#update_dynamic_footer_page").focus();
      }
      
      
   }
   alert("Harap isi field yang ditandai");
}

function ErrorDateDynamicFooter(status_data)
{
   if(status_data == "add")
   {
      $("#dynamic_footer_expire_date").addClass('errorValidation');
      $("#dynamic_footer_expire_date").focus();
   }
   else
   {
      $("#update_dynamic_footer_expire_date").addClass('errorValidation');
      $("#update_dynamic_footer_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid");
}

function DeleteDynamicFooter(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data konten ini?");

   if (conf == true) {

      $.post(base_url_dynamicFooter + "deleteDynamicFooter.php", {
         id: id
      },
      function (data, status) {
         // reload belanjaOnline by using readRecords();
         readRecordsDynamicFooter();
         // $body.removeClass("loading");
         alert("Sukses menghapus data konten !"); 
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

      $body.removeClass("loading");
   }
   else
   {
      $body.removeClass("loading");
   }
   

}


// View data by id
function ViewDataDynamicFooter(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_dynamicFooter + "readDynamicFooterDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var dynamicFooter = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (dynamicFooter.footer_name) ? $("#view_dynamic_footer_page").text(dynamicFooter.footer_name)  :  $("#view_dynamic_footer_page").text("-");
         (dynamicFooter.dynamic_content_title) ? $("#view_dynamic_footer_title").text(dynamicFooter.dynamic_content_title)  :  $("#view_dynamic_footer_title").text("-");
         // (dynamicFooter.dynamic_content_content) ? $("#view_dynamic_footer_content").text(dynamicFooter.dynamic_content_content)  :  $("#view_dynamic_footer_content").text("-");
         (dynamicFooter.dynamic_content_content) ? CKEDITOR.instances['view_dynamic_footer_content'].setData(dynamicFooter.dynamic_content_content)  :  CKEDITOR.instances['view_dynamic_footer_content'].setData('-');

         if (dynamicFooter.status == 0) 
         {
            var dynamic_footerstatus = "Tidak Aktif";
         }
         else if (dynamicFooter.status == 1) 
         {
            var dynamic_footerstatus = "Aktif";
         }
         else
         {
            var dynamic_footerstatus = "-";
         }

         $("#view_dynamic_footer_status").text(dynamic_footerstatus);
         (dynamicFooter.active_date) ? $("#view_dynamic_footer_active_date").text(dynamicFooter.active_date)  :  $("#view_dynamic_footer_active_date").text("-");
         (dynamicFooter.expire_date) ? $("#view_dynamic_footer_expire_date").text(dynamicFooter.expire_date)  :  $("#view_dynamic_footer_expire_date").text("-");         
         (dynamicFooter.user_create) ? $("#view_dynamic_footer_user_create").text(dynamicFooter.user_create)  :  $("#view_dynamic_footer_user_create").text("-");
         (dynamicFooter.user_create_date) ? $("#view_dynamic_footer_user_create_date").text(dynamicFooter.user_create_date)  :  $("#view_dynamic_footer_user_create_date").text("-");
         (dynamicFooter.user_update) ? $("#view_dynamic_footer_user_update").text(dynamicFooter.user_update)  :  $("#view_dynamic_footer_user_update").text("-");
         (dynamicFooter.user_update_date) ? $("#view_dynamic_footer_user_update_date").text(dynamicFooter.user_update_date)  :  $("#view_dynamic_footer_user_update_date").text("-");

         $body.removeClass("loading");

      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   //  Open modal popup
   $("#view_modal_dynamicFooter").modal("show");
}



// Read record by id
function GetDynamicFooterDetails(id) {

    $body = $("body");
    $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_dynamic_footer_id").val(id);

   $.post(base_url_dynamicFooter + "readDynamicFooterDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var dynamicFooter = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_dynamic_footer_page").val(dynamicFooter.id);
      $("#update_dynamic_footer_title").val(dynamicFooter.dynamic_content_title);
         // (dynamicFooter.dynamic_content_content) ? $("#update_dynamic_footer_content").val(dynamicFooter.dynamic_content_content)  :  $("#update_dynamic_footer_content").val("-");
         CKEDITOR.instances['update_dynamic_footer_content'].setData(dynamicFooter.dynamic_content_content);
         

         $("#update_dynamic_footer_status").val(dynamicFooter.status);
         $("#update_dynamic_footer_active_date").val(dynamicFooter.active_date);
         $("#update_dynamic_footer_expire_date").val(dynamicFooter.expire_date);         
         $("#update_dynamic_footer_user_create").val(dynamicFooter.user_create);
         $("#update_dynamic_footer_user_create_date").val(dynamicFooter.user_create_date); 
         $("#update_dynamic_footer_user_update").val(dynamicFooter.user_update);
         $("#update_dynamic_footer_user_update_date").val(dynamicFooter.user_update_date);

        $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 

   //  Open modal popup
   $("#update_modal_dynamicFooter").modal("show");
}


function UpdateDynamicFooterDetails() {

  $body = $("body");
  $body.addClass("loading");

  var page = $("#update_dynamic_footer_page option:selected").text();
  var form = $('#modalFormUpdateDynamicFooter')[0]; 
  var formData = new FormData(form);

  var update_dynamic_footer_content = CKEDITOR.instances.update_dynamic_footer_content.getData();
   formData.append("update_dynamic_footer_content", update_dynamic_footer_content);


  $.ajax({
   url: base_url_dynamicFooter + "updateDynamicFooterDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassDynamicFooter('');
            ErrorEmptyFieldDynamicFooter('');
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassDynamicFooter('');
            ErrorDateDynamicFooter('');
            $body.removeClass("loading");
         }
        else if (response == "success")
        {  

            alert("Sukses ubah data konten '"+page+"'");

            // close the pop up
            $("#update_modal_dynamicFooter").modal("hide");
            
            // Remove CSS Class
            RemoveClassDynamicFooter('');

            // read records again;
            readRecordsDynamicFooter();

            // clear fields from the popup
            clearRecordsDynamicFooter('');
            $body.removeClass("loading");
         }
         else
         {
            alert("Sukses ubah data konten '"+page+"'");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
   });
}

function sortDynamicFooter(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("dynamicFooterTable");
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

