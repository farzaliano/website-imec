var base_url_voucherHistory = "../function/voucher-history/";

// Read records
function readRecordsVoucherHistory() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_voucherHistory + "readVoucherHistoryRecords.php", {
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

function UseVoucher(id)
{
   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin mengubah bahwa voucher ini akan dipakai?");

   if (conf == true) {
      $.post(base_url_voucherHistory + "useVoucher.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         readRecordsVoucherHistory();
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


function clearRecordsVoucherHistory()
{
   document.getElementById("modalFormViewVoucherHistory").reset();

}


// View data by id
function ViewDataVoucherHistory(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_voucherHistory + "readVoucherHistoryDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var voucherHistory = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (voucherHistory.voucherHistory_name) ? $("#view_voucherHistory_name").text(voucherHistory.voucherHistory_name)  :  $("#view_voucherHistory_name").text("-");
         (voucherHistory.voucherHistory_info) ? $("#view_voucherHistory_info").text(voucherHistory.voucherHistory_info)  :  $("#view_voucherHistory_info").text("-");
         (voucherHistory.voucherHistory_image) ? $("#view_voucherHistory_image").text(voucherHistory.voucherHistory_image)  :  $("#view_voucherHistory_image").text("-");
         (voucherHistory.voucherHistory_expire_date) ? $("#view_voucherHistory_expire_date").text(voucherHistory.voucherHistory_expire_date)  :  $("#view_voucherHistory_expire_date").text("-");
         if(voucherHistory.voucherHistory_image)
            $('#view_voucherHistory_image_img').attr('src', base_url_voucherHistory_img+voucherHistory.voucherHistory_image);

         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#view_modal_voucherHistory").modal("show");
}