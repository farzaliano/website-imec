var base_url_adminPhpmailer = "../function/admin/admin-phpmailer/";
var base_url_function = "../function/";
var base_url_adminPhpmailer_img = "../img/adminPhpmailer/";
var base_url_grade_img = "../img/grade/";


// $(document).ready(function()
// { 

   $('#update_modal_adminPhpmailer').on('hidden.bs.modal', function () {
      clearRecordsAdminPhpmailer();
      RemoveClassAdminPhpmailer();
   })

   $('#view_modal_adminPhpmailer').on('hidden.bs.modal', function () {
      clearRecordsAdminPhpmailer();
      RemoveClassAdminPhpmailer();
   })

   $('#sort_modal_adminPhpmailer').on('shown.bs.modal', function () {
      $("#table_adminPhpmailer_order").load(base_url_adminPhpmailer + "readAdminPhpmailerOrder.php");
   })

   $('#sort_modal_adminPhpmailer').on('hidden.bs.modal', function () {
      readRecordsAdminPhpmailer();

   })

   // Press Enter
   $('#adminPhpmailerSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#adminPhpmailerSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading"); 

      revenueId = revenue_id_global;
      var keyword = $('#adminPhpmailerSearch').val();
      var selectedClm = $('#adminPhpmailerFilter').val();
      var dataCount = $('#adminPhpmailerDataCount').val();

      $.get(base_url_adminPhpmailer + "readAdminPhpmailerRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#adminPhpmailerFilter').val(selectedClm);
         $('#adminPhpmailerDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});

   // COLUMN FILTER
   $('#adminPhpmailerFilter').change(function()
   {
       $body = $("body");
       $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#adminPhpmailerSearch').val();
      var selectedClm = $('#adminPhpmailerFilter').val();
      var dataCount = $('#adminPhpmailerDataCount').val();

      $.get(base_url_adminPhpmailer + "readAdminPhpmailerRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#adminPhpmailerFilter').val(selectedClm);
         $('#adminPhpmailerDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});

   // DATA COUNT
   $('#adminPhpmailerDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#adminPhpmailerSearch').val();
      var selectedClm = $('#adminPhpmailerFilter').val();
      var dataCount = $('#adminPhpmailerDataCount').val();

      $.get(base_url_adminPhpmailer + "readAdminPhpmailerRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#adminPhpmailerFilter').val(selectedClm);
         $('#adminPhpmailerDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
});
// });

// Read records
function readRecordsAdminPhpmailer2(halaman, keyword, selectedClm, sort, columnName, dataCount) {

    $body = $("body");
    $body.addClass("loading");

   $.get("../modal/admin/modalAdminPhpmailer.php", {

   },
   function (data, status) {
      $("#active_modals").html(data);
      $body = $("body");
      $body.addClass("loading");
      if(dataCount)
         var dataCount = $('#adminPhpmailerDataCount').val();
      else
         var dataCount = 5;
      $.get(base_url_adminPhpmailer + "readAdminPhpmailerRecords.php", {
         halaman: halaman,
         keyword: keyword,
         selectedClm: selectedClm,
         sort: sort,
         columnName: columnName,
         dataCount :dataCount
      },
      function (data, status) {
         $(".records_content").html(data);
         $('#adminPhpmailerDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
})
.fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}



function readRecordsAdminPhpmailer(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");

   if(dataCount)
      var dataCount = $('#adminPhpmailerDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_adminPhpmailer + "readAdminPhpmailerRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#adminPhpmailerDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

}


function clearRecordsAdminPhpmailer()
{
   document.getElementById("modalFormViewAdminPhpmailer").reset();
   document.getElementById("modalFormUpdateAdminPhpmailer").reset();


}

function RemoveClassAdminPhpmailer() {


   $("#update_adminPhpmailer_email").removeClass('errorValidation');
   $("#update_adminPhpmailer_password").removeClass('errorValidation');
   $("#update_adminPhpmailer_email_receive").removeClass('errorValidation');
   
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAdminPhpmailer() 
 {
   if ($("#update_adminPhpmailer_email_receive").val() == "") 
   {
      $("#update_adminPhpmailer_email_receive").addClass('errorValidation');
      $("#update_adminPhpmailer_email_receive").focus();
   }
   

   if ($("#update_adminPhpmailer_password").val() == "") 
   {
      $("#update_adminPhpmailer_password").addClass('errorValidation');
      $("#update_adminPhpmailer_password").focus();
   }
   if ($("#update_adminPhpmailer_email").val() == "") 
   {
      $("#update_adminPhpmailer_email").addClass('errorValidation');
      $("#update_adminPhpmailer_email").focus();
   }

   

   alert("Harap isi field yang ditandai");
}

function validateEmail(email) {
  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(email);
}

function ErrorEmailFormatAdminPhpmailer() {

   if (!validateEmail($('#update_adminPhpmailer_email_receive').val()))
   {
      $('#update_adminPhpmailer_email_receive').addClass('errorValidation');
      $('#update_adminPhpmailer_email_receive').focus();
   }

   if (!validateEmail($('#update_adminPhpmailer_email').val()))
   {
      $('#update_adminPhpmailer_email').addClass('errorValidation');
      $('#update_adminPhpmailer_email').focus();
   }


   alert("Harap masukkan format email yang valid");
}


// View data by id
function ViewDataAdminPhpmailer(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_adminPhpmailer + "readAdminPhpmailerDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var adminPhpmailer = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (adminPhpmailer.email) ? $("#view_adminPhpmailer_email").text(adminPhpmailer.email)  :  $("#view_adminPhpmailer_email").text("-");
         (adminPhpmailer.receive_email) ? $("#view_adminPhpmailer_email_receive").text(adminPhpmailer.receive_email)  :  $("#view_adminPhpmailer_email_receive").text("-");

         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 
   
   //  Open modal popup
   $("#view_modal_adminPhpmailer").modal("show");
}



// Read record by id
function GetAdminPhpmailerDetails(id) {

    $body = $("body");
    $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_adminPhpmailer_id").val(id);

   $.post(base_url_adminPhpmailer + "readAdminPhpmailerDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var adminPhpmailer = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_adminPhpmailer_email").val(adminPhpmailer.email);
      $("#update_adminPhpmailer_password").val(adminPhpmailer.password);
      $("#update_adminPhpmailer_email_receive").val(adminPhpmailer.receive_email);

      $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   //  Open modal popup
   $("#update_modal_adminPhpmailer").modal("show");
}


function UpdateAdminPhpmailerDetails() {

  $body = $("body");
  $body.addClass("loading");

 // var adminPhpmailer_name = $("#update_adminPhpmailer_name").val();
 var form = $('#modalFormUpdateAdminPhpmailer')[0]; 
 var formData = new FormData(form);


 $.ajax({
   url: base_url_adminPhpmailer + "updateAdminPhpmailerDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
        if(response == "ERROR_FIELD_NULL")
        {
        // Remove CSS Class
        RemoveClassAdminPhpmailer();
        ErrorEmptyFieldAdminPhpmailer();
        }
        else if(response == "ERROR_EMAIL_FORMAT")
        {
        // Remove CSS Class
        RemoveClassAdminPhpmailer();
        ErrorEmailFormatAdminPhpmailer();
        }

        else if (response == "success")
        {  

        alert("Sukses ubah data email admin");

        // close the pop up
        $("#update_modal_adminPhpmailer").modal("hide");
        
        // Remove CSS Class
        RemoveClassAdminPhpmailer('');

        // read records again;
        readRecordsAdminPhpmailer();

        // clear fields from the popup
        clearRecordsAdminPhpmailer('');

        }
        $body.removeClass("loading");
    },fail: function(xhr, status, error){
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
    });

}

function sortAdminPhpmailer(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("adminPhpmailerTable");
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

