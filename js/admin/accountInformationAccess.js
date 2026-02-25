var base_url_accountInformationAccess = "../function/admin/account-information-access/";
var base_url_function = "../function/";


// $(document).ready(function()
// { 



   // Press Enter
   $('#accountInformationAccessSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#accountInformationAccessSearch').bind("enterKey",function(e){

     $body = $("body");
     $body.addClass("loading");

     revenueId = revenue_id_global;
     var keyword = $('#accountInformationAccessSearch').val();
     var selectedClm = $('#accountInformationAccessFilter').val();
     var dataCount = $('#accountInformationAccessDataCount').val();

     $.get(base_url_accountInformationAccess + "readAccountInformationAccessRecords.php",{
      keyword: keyword,
      selectedClm: selectedClm,
      revenueId: revenueId,
      dataCount: dataCount
   },function(data){
      $('.records_content').html(data);
      $('#accountInformationAccessFilter').val(selectedClm);
      $('#accountInformationAccessDataCount').val(dataCount);
      $body.removeClass("loading");
   })
     .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
  });

   // COLUMN FILTER
   $('#accountInformationAccessFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#accountInformationAccessSearch').val();
      var selectedClm = $('#accountInformationAccessFilter').val();
      var dataCount = $('#accountInformationAccessDataCount').val();

      $.get(base_url_accountInformationAccess + "readAccountInformationAccessRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#accountInformationAccessFilter').val(selectedClm);
         $('#accountInformationAccessDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
   });

   // DATA COUNT
   $('#accountInformationAccessDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#accountInformationAccessSearch').val();
      var selectedClm = $('#accountInformationAccessFilter').val();
      var dataCount = $('#accountInformationAccessDataCount').val();

      $.get(base_url_accountInformationAccess + "readAccountInformationAccessRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#accountInformationAccessFilter').val(selectedClm);
         $('#accountInformationAccessDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
   });
// });



function readRecordsAccountInformationAccess(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   if(dataCount)
      var dataCount = $('#memberDataCount').val();
   else
      var dataCount = 5;

   $.get(base_url_accountInformationAccess + "readAccountInformationAccessRecords.php", {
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
      $('#memberDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}

function AddRecordAccountInformationAccess()
{
   $body = $("body");
   $body.addClass("loading");


   var page = $("#account_information_access_page option:selected").text();

   var form = $('#modalFormAddAccountInformationAccess')[0]; 
   var formData = new FormData(form);
   
   var account_information_access_content = CKEDITOR.instances.account_information_access_content.getData();
   formData.append("account_information_access_content", account_information_access_content);


   $.ajax({
      url: base_url_accountInformationAccess + "addAccountInformationAccessRecord.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassAccountInformationAccess(status_data_value);
            ErrorEmptyFieldAccountInformationAccess(status_data_value);
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
            // Remove CSS Class
            RemoveClassAccountInformationAccess(status_data_value);
            ErrorDateAccountInformationAccess(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data konten "+page);

            // close the pop up
            $("#add_modal_accountInformationAccess").modal("hide");
            
            // Remove CSS Class
            RemoveClassAccountInformationAccess(status_data_value);

            // read records again;
            readRecordsAccountInformationAccess();

            // clear fields from the popup
            clearRecordsAccountInformationAccess();
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal tambah data "+page);
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
      }
   });
}

function clearRecordsAccountInformationAccess()
{
   document.getElementById("modalFormAddAccountInformationAccess").reset();
   document.getElementById("modalFormViewAccountInformationAccess").reset();
   document.getElementById("modalFormUpdateAccountInformationAccess").reset();

   CKEDITOR.instances['account_information_access_content'].setData('');
   CKEDITOR.instances['update_account_information_access_content'].setData('');
   CKEDITOR.instances['view_account_information_access_content'].setData('');

}

function RemoveClassAccountInformationAccess(status_data) {
   if(status_data == "add")
   {
      $("#account_information_access_page").removeClass('errorValidation');
      $("#account_information_access_title").removeClass('errorValidation');
      $("#account_information_access_content_box").removeClass('errorValidation');
      $("#account_information_access_expire_date").removeClass('errorValidation');

   }
   else
   {

      $("#update_account_information_access_page").removeClass('errorValidation');
      $("#update_account_information_access_title").removeClass('errorValidation');
      $("#update_account_information_access_content_box").removeClass('errorValidation');
      $("#update_account_information_access_expire_date").removeClass('errorValidation');
   }
}

 //ERROR VALIDATION
 function ErrorEmptyFieldAccountInformationAccess(status_data) 
 {
   if(status_data == "add")
   {

      // var update_account_information_access_content = CKEDITOR.instances.update_account_information_access_content.getData();
      if (CKEDITOR.instances.account_information_access_content.getData() == "") 
      {
         $("#account_information_access_content_box").addClass('errorValidation');
         $("#account_information_access_content_box").focus();
      }
      if ($("#account_information_access_title").val() == "") 
      {
         $("#account_information_access_title").addClass('errorValidation');
         $("#account_information_access_title").focus();
      }
      if ($("#account_information_access_page").val() == "") 
      {
         $("#account_information_access_page").addClass('errorValidation');
         $("#account_information_access_page").focus();
      }
   }
   else
   {
      if (CKEDITOR.instances.update_account_information_access_content.getData() == "") 
      {
         $("#update_account_information_access_content_box").addClass('errorValidation');
         $("#update_account_information_access_content_box").focus();
      }
      if ($("#update_account_information_access_title").val() == "") 
      {
         $("#update_account_information_access_title").addClass('errorValidation');
         $("#update_account_information_access_title").focus();
      }
      if ($("#update_account_information_access_page").val() == "") 
      {
         $("#update_account_information_access_page").addClass('errorValidation');
         $("#update_account_information_access_page").focus();
      }
      
      
   }
   alert("Harap isi field yang ditandai");
}

function ErrorDateAccountInformationAccess(status_data)
{
   if(status_data == "add")
   {
      $("#account_information_access_expire_date").addClass('errorValidation');
      $("#account_information_access_expire_date").focus();
   }
   else
   {
      $("#update_account_information_access_expire_date").addClass('errorValidation');
      $("#update_account_information_access_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid !");
}

function DeleteAccountInformationAccess(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data konten ini?");

   if (conf == true) {

      $.post(base_url_accountInformationAccess + "deleteAccountInformationAccess.php", {
         id: id
      },
      function (data, status) {
         // reload belanjaOnline by using readRecords();
         readRecordsAccountInformationAccess();
         // $body.removeClass("loading");
         alert("Sukses menghapus data !"); 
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
function ViewDataAccountInformationAccess(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_accountInformationAccess + "readAccountInformationAccessDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var accountInformationAccess = JSON.parse(data);

         // Adding existing values to the modal popup fields

         (accountInformationAccess.membership_name) ? $("#view_account_information_access_membership_name").text(accountInformationAccess.membership_name)  :  $("#view_account_information_access_membership_name").text("-");

         (accountInformationAccess.daftar_jadwal_ujian == '0') ? $("#view_account_information_access_daftar_jadwal_ujian").prop( "checked", false ) : $("#view_account_information_access_daftar_jadwal_ujian").prop( "checked", true ) ;
         (accountInformationAccess.exam_result == '0') ? $("#view_account_information_access_exam_result").prop( "checked", false ) : $("#view_account_information_access_exam_result").prop( "checked", true ) ;
         (accountInformationAccess.exam_schedule == '0') ? $("#view_account_information_access_exam_schedule").prop( "checked", false ) : $("#view_account_information_access_exam_schedule").prop( "checked", true ) ;
         (accountInformationAccess.exam_reports == '0') ? $("#view_account_information_access_exam_reports").prop( "checked", false ) : $("#view_account_information_access_exam_reports").prop( "checked", true ) ;
         (accountInformationAccess.appointment_detail == '0') ? $("#view_account_information_access_appointment_detail").prop( "checked", false ) : $("#view_account_information_access_appointment_detail").prop( "checked", true ) ;
         (accountInformationAccess.ubah_data_akun == '0') ? $("#view_account_information_access_ubah_data_akun").prop( "checked", false ) : $("#view_account_information_access_ubah_data_akun").prop( "checked", true ) ;
         (accountInformationAccess.reward_points == '0') ? $("#view_account_information_access_reward_points").prop( "checked", false ) : $("#view_account_information_access_reward_points").prop( "checked", true ) ;
         (accountInformationAccess.voucher == '0') ? $("#view_account_information_access_voucher").prop( "checked", false ) : $("#view_account_information_access_voucher").prop( "checked", true ) ;         

         $body.removeClass("loading");

      })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#view_modal_accountInformationAccess").modal("show");
}



// Read record by id
function GetAccountInformationAccessDetails(id) {
 // $("#update_modal_accountInformationAccess").modal("show");
 // return false;
 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_account_information_access_id").val(id);

   $.post(base_url_accountInformationAccess + "readAccountInformationAccessDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var accountInformationAccess = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_account_information_access_membership_name").text(accountInformationAccess.membership_name);

      (accountInformationAccess.daftar_jadwal_ujian == '0') ? $("#update_account_information_access_daftar_jadwal_ujian").prop( "checked", false ) : $("#update_account_information_access_daftar_jadwal_ujian").prop( "checked", true ) ;
      (accountInformationAccess.exam_result == '0') ? $("#update_account_information_access_exam_result").prop( "checked", false ) : $("#update_account_information_access_exam_result").prop( "checked", true ) ;
      (accountInformationAccess.exam_schedule == '0') ? $("#update_account_information_access_exam_schedule").prop( "checked", false ) : $("#update_account_information_access_exam_schedule").prop( "checked", true ) ;
      (accountInformationAccess.exam_reports == '0') ? $("#update_account_information_access_exam_reports").prop( "checked", false ) : $("#update_account_information_access_exam_reports").prop( "checked", true ) ;
      (accountInformationAccess.appointment_detail == '0') ? $("#update_account_information_access_appointment_detail").prop( "checked", false ) : $("#update_account_information_access_appointment_detail").prop( "checked", true ) ;
      (accountInformationAccess.ubah_data_akun == '0') ? $("#update_account_information_access_ubah_data_akun").prop( "checked", false ) : $("#update_account_information_access_ubah_data_akun").prop( "checked", true ) ;
      (accountInformationAccess.reward_points == '0') ? $("#update_account_information_access_reward_points").prop( "checked", false ) : $("#update_account_information_access_reward_points").prop( "checked", true ) ;
      (accountInformationAccess.voucher == '0') ? $("#update_account_information_access_voucher").prop( "checked", false ) : $("#update_account_information_access_voucher").prop( "checked", true ) ;         

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  }); 

   //  Open modal popup
   $("#update_modal_accountInformationAccess").modal("show");
}


function UpdateAccountInformationAccessDetails() {

  $body = $("body");
  $body.addClass("loading");

  var daftar_jadwal_ujian = $('#update_account_information_access_daftar_jadwal_ujian').is(":checked") ? 1 : 0;
  var exam_result = $('#update_account_information_access_exam_result').is(":checked") ? 1 : 0;
  var exam_schedule = $('#update_account_information_access_exam_schedule').is(":checked") ? 1 : 0;
  var exam_reports = $('#update_account_information_access_exam_reports').is(":checked") ? 1 : 0;
  var appointment_detail = $('#update_account_information_access_appointment_detail').is(":checked") ? 1 : 0;
  var ubah_data_akun = $('#update_account_information_access_ubah_data_akun').is(":checked") ? 1 : 0;
  var reward_points = $('#update_account_information_access_reward_points').is(":checked") ? 1 : 0;
  var voucher = $('#update_account_information_access_voucher').is(":checked") ? 1 : 0;


  var membership_id = $("#update_account_information_access_id").val();
  var membership_name = $("#update_account_information_access_membership_name").text();

  var formData = new FormData();
  formData.append("membership_id", membership_id);
  formData.append("daftar_jadwal_ujian", daftar_jadwal_ujian);
  formData.append("exam_result", exam_result);
  formData.append("exam_schedule", exam_schedule);
  formData.append("exam_reports", exam_reports);
  formData.append("appointment_detail", appointment_detail);
  formData.append("ubah_data_akun", ubah_data_akun);
  formData.append("reward_points", reward_points);
  formData.append("voucher", voucher);


  $.ajax({
   url: base_url_accountInformationAccess + "updateAccountInformationAccessDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){

      if (response == "success")
      {  

         alert("Sukses ubah hak akses akun untuk tipe membership : '"+membership_name+"'");

            // close the pop up
            $("#update_modal_accountInformationAccess").modal("hide");
            
            // read records again;
            readRecordsAccountInformationAccess();

            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal ubah data '"+membership_name+"'");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
      }
   });
}

function sortAccountInformationAccess(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("accountInformationAccessTable");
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

