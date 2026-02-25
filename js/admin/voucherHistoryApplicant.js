var base_url_voucherHistory = "../function/voucher-history/";

// Read records
function readRecordsVoucherApplicantHistory() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_voucherHistory + "readVoucherHistoryApplicantRecords.php", {
      revenueId: revenueId,
   },
   function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}

function UseVoucherApplicant(id)
{
   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin mengubah bahwa voucher ini akan dipakai?");

   if (conf == true) {
      $.post(base_url_voucherHistory + "useVoucherApplicant.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         readRecordsVoucherApplicantHistory();
         // $body.removeClass("loading");
         alert("Sukses mengubah data voucher !"); 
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


function clearRecordsVoucherApplicantHistory()
{
   document.getElementById("modalFormViewVoucherApplicantHistory").reset();

}


// View data by id
function ViewDataVoucherApplicantHistory(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_voucherHistory + "readVoucherApplicantHistoryDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var voucherApplicantHistory = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (voucherApplicantHistory.voucherApplicantHistory_name) ? $("#view_voucherApplicantHistory_name").text(voucherApplicantHistory.voucherApplicantHistory_name)  :  $("#view_voucherApplicantHistory_name").text("-");
         (voucherApplicantHistory.voucherApplicantHistory_info) ? $("#view_voucherApplicantHistory_info").text(voucherApplicantHistory.voucherApplicantHistory_info)  :  $("#view_voucherApplicantHistory_info").text("-");
         (voucherApplicantHistory.voucherApplicantHistory_image) ? $("#view_voucherApplicantHistory_image").text(voucherApplicantHistory.voucherApplicantHistory_image)  :  $("#view_voucherApplicantHistory_image").text("-");
         (voucherApplicantHistory.voucherApplicantHistory_expire_date) ? $("#view_voucherApplicantHistory_expire_date").text(voucherApplicantHistory.voucherApplicantHistory_expire_date)  :  $("#view_voucherApplicantHistory_expire_date").text("-");
         if(voucherApplicantHistory.voucherApplicantHistory_image)
            $('#view_voucherApplicantHistory_image_img').attr('src', base_url_voucherHistory_img+voucherApplicantHistory.voucherApplicantHistory_image);

         $body.removeClass("loading");
      })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  }); 

   //  Open modal popup
   $("#view_modal_voucherApplicantHistory").modal("show");
}

