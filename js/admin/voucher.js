var base_url_voucher = "../function/voucher/";
var base_url_function = "../function/";
var base_url_voucher_img = "../img/membership/voucher/";

$('#update_modal_voucher').on('hidden.bs.modal', function () {
  clearRecordsVoucher();
  RemoveClassVoucher();
})

$('#view_modal_voucher').on('hidden.bs.modal', function () {
  clearRecordsVoucher();
  RemoveClassVoucher();
})

$('#add_modal_voucher').on('hidden.bs.modal', function () {

  RemoveClassVoucher(status_data_value);
})

// Read records
function readRecordsVoucher() {

 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_voucher + "readVoucherRecords.php", {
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

function AddRecordVoucher()
{
  $body = $("body");
  $body.addClass("loading");

  var form = $('#modalFormAddVoucher')[0]; 
  var formData = new FormData(form);

 // GET DATA
 var voucher_name = $("#voucher_name").val();
 var voucher_info = $("#voucher_info").val();
 var voucher_active_date = $("#voucher_active_date").val();
 var voucher_expire_date = $("#voucher_expire_date").val();

   // DATA VALIDATION
   if(voucher_name == "" ||  voucher_info == "")
   {
    RemoveClassVoucher(status_data_value);
    ErrorEmptyFieldVoucher(status_data_value, voucher_name, voucher_info);
    $body.removeClass("loading");
    return false;
  }
     // EXPIRE DATE VALIDATION
     if(getCurrentDate() > voucher_expire_date)
     {
      RemoveClassVoucher(status_data_value);
      VoucherExpireDateNotValid(status_data_value);
      $body.removeClass("loading");
      return false;
    }

   // EXPIRE DATE VALIDATION
   if(voucher_active_date > voucher_expire_date)
   {
    RemoveClassVoucher(status_data_value);
    VoucherExpireDateNotValid(status_data_value);
    $body.removeClass("loading");
    return false;
  }
  
      // GET IMAGE
      if ($('#voucher_image')[0].files.length)
      { 
        var voucher_image_file = $('#voucher_image')[0].files[0];

      }

   // IMAGE VALIDATION
   if(voucher_image_file == null)
   {
    RemoveClassVoucher(status_data_value);
    ErrorEmptyFileVoucher(status_data_value, voucher_image_file);
    alert("Pilih gambar terlebih dahulu !");
    $body.removeClass("loading");
    return false;
  }

  $('#progressBar').text('0%');
  $.ajax({
    xhr: function() {
     var xhr = new window.XMLHttpRequest();

     xhr.upload.addEventListener('progress', function(e){
       if(e.lengthComputable) {
         var percent = Math.round((e.loaded / e.total)*100);     
         $('#progressBar').text(percent + '%');
       }
     });
     return xhr;
   },
   url: base_url_voucher + "addVoucherRecord.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
     $('#progressBar').text('');
     if (response == "ERROR_IMAGE_SIZE") 
     {
      alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
      $body.removeClass("loading");
    }
    else if (response == "success")
    {  

      alert("Sukses tambah data " + voucher_name);
      $('#add_modal_voucher').modal("hide");

               // Remove CSS Class
               RemoveClassVoucher(status_data_value);

               // RELOAD RECORD CONTENT
               readRecordsVoucher();

               // clear fields from the popup
               clearRecordsVoucher();
               $body.removeClass("loading");
             }
             else
             {
               alert("Gagal menambahkan voucher " + voucher_name);
               $body.removeClass("loading");
             }

           },fail: function(xhr, status, error){
             alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
           }

         });
}

function clearRecordsVoucher()
{
 document.getElementById("modalFormViewVoucher").reset();
 document.getElementById("modalFormUpdateVoucher").reset();
 document.getElementById("modalFormAddVoucher").reset();

 $('#voucher_image_img').attr('src', "");
 $('#voucher_grade_image_img').attr('src', "");
 $('#current_voucher_image_img').attr('src', "");
 $('#update_voucher_image_img').attr('src', "");
 $('#view_voucher_image_img').attr('src', "");

 RemoveClassVoucher(status_data_value);
 RemoveClassVoucher('');

}

function RemoveClassVoucher(status_data) {

 if (status_data == "add") 
 {
  $("#voucher_name").removeClass('errorValidation');
  $("#voucher_info").removeClass('errorValidation');
  $("#voucher_image_box").removeClass('errorValidation');
  $("#voucher_expire_date").removeClass('errorValidation');
}
else
{
  $("#update_voucher_name").removeClass('errorValidation');
  $("#update_voucher_info").removeClass('errorValidation');
      // $("#update_voucher_image").removeClass('errorValidation');
      $("#update_voucher_expire_date").removeClass('errorValidation');
    }
  }

 //ERROR VALIDATION
 function ErrorEmptyFieldVoucher(status_data, voucher_name, voucher_info) {

   if (voucher_info == "") 
   {
    if(status_data == "add")
    {
     $("#voucher_info").addClass('errorValidation');
     $("#voucher_info").focus();
   }
   else
   {
     $("#update_voucher_info").addClass('errorValidation');
     $("#update_voucher_info").focus();
   }  
 }
 if (voucher_name == "") 
 {
  if(status_data == "add")
  {
   $("#voucher_name").addClass('errorValidation');
   $("#voucher_name").focus();
 }
 else
 {
   $("#update_voucher_name").addClass('errorValidation');
   $("#update_voucher_name").focus();
 }  
}
alert("Harap isi field yang ditandai !");

}

function ErrorEmptyFileVoucher(status_data, voucher_image_file) {

 if (voucher_image_file == null) 
 {
  if(status_data == "add")
  {
   $("#voucher_image_box").addClass('errorValidation');
   $("#voucher_image").focus();
 }
 else
 {
   $("#update_voucher_image").addClass('errorValidation');
   $("#update_voucher_image").focus();
 }  
}

}

function VoucherExpireDateNotValid(status_data) {

 if (status_data == "add") 
 {
  $("#voucher_expire_date").addClass('errorValidation');
  $("#voucher_expire_date").focus();
}
else
{
  $("#update_voucher_expire_date").addClass('errorValidation');
  $("#update_voucher_expire_date").focus();
}
alert("Harap masukkan tanggal yang valid !!");

}

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

// View data by id
function ViewDataVoucher(id) {

 $body = $("body");
 $body.addClass("loading");

 $.post(base_url_voucher + "readVoucherDetails.php",
 {
  id:id
},
function (data, status) {
         // Parse json data
         var voucher = JSON.parse(data);
         (voucher.voucher_category) ? $("#view_voucher_category").text(capitalizeFirstLetter(voucher.voucher_category))  :  $("#view_voucher_category").text("-");
         (voucher.voucher_name) ? $("#view_voucher_name").text(voucher.voucher_name)  :  $("#view_voucher_name").text("-");
         (voucher.voucher_info) ? $("#view_voucher_info").text(voucher.voucher_info)  :  $("#view_voucher_info").text("-");
         (voucher.voucher_image) ? $("#view_voucher_image").text(voucher.voucher_image)  :  $("#view_voucher_image").text("-");
         (voucher.voucher_active_date) ? $("#view_voucher_active_date").text(voucher.voucher_active_date)  :  $("#view_voucher_active_date").text("-");
         (voucher.voucher_expire_date) ? $("#view_voucher_expire_date").text(voucher.voucher_expire_date)  :  $("#view_voucher_expire_date").text("-");
         if (voucher.voucher_status == 0) 
         {
           var voucher_status = "Tidak Aktif";
         }
         else if (voucher.voucher_status == 1) 
         {
           var voucher_status = "Aktif";
         }
         else
         {
           var voucher_status = "-";
         }
         $("#view_voucher_status").text(voucher_status);

         if(voucher.voucher_image)
           $('#view_voucher_image_img').attr('src', base_url_voucher_img+voucher.voucher_image);

         $body.removeClass("loading");
       })
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
 

   //  Open modal popup
   $("#view_modal_voucher").modal("show");
 }

 function DeleteVoucher(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data voucher ini?");

   if (conf == true) {
    DeleteImage(id, base_url_voucher_img, "voucher_image", "voucher", "voucher_id");
    $.post(base_url_voucher + "deleteVoucher.php", {
     id: id
   },
   function (data, status) {
         readRecordsVoucher();
         alert("Sukses menghapus data voucher !"); 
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
function GetVoucherDetails(id) {
  $body = $("body");
  $body.addClass("loading");
   $("#update_voucher_id").val(id);

   $.post(base_url_voucher + "readVoucherDetails.php",
   {
    id:id
  },
  function (data, status) {
      var voucher = JSON.parse(data);
      $("#current_voucher_image_box").show();
      $("#update_voucher_category").val(voucher.voucher_category);
      $("#update_voucher_name").val(voucher.voucher_name);
      $("#update_voucher_info").val(voucher.voucher_info);
      $("#current_voucher_image").text(voucher.voucher_image);
      $("#current_voucher_image2").val(voucher.voucher_image);
      $("#update_voucher_active_date").val(voucher.voucher_active_date);
      $("#update_voucher_expire_date").val(voucher.voucher_expire_date);
      $("#update_voucher_status").val(voucher.voucher_status);

      if(voucher.voucher_image)
       $('#current_voucher_image_img').attr('src', base_url_voucher_img+voucher.voucher_image);

     $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

   //  Open modal popup
   $("#update_modal_voucher").modal("show");
 }

 function UpdateVoucherDetails() {
  $body = $("body");
  $body.addClass("loading");

  
  var form = $('#modalFormUpdateVoucher')[0]; 
  var formData = new FormData(form);

    // GET DATA
    var update_voucher_id = $("#update_voucher_id").val();
    var update_voucher_name = $("#update_voucher_name").val();
    var update_voucher_info = $("#update_voucher_info").val();
    var update_voucher_image = $("#current_voucher_image").text();
    var update_voucher_active_date = $("#update_voucher_active_date").val();
    var update_voucher_expire_date = $("#update_voucher_expire_date").val();
    var update_voucher_status = $("#update_voucher_status").val();

    update_voucher_image_file = null;

   // DATA VALIDATION
   if(update_voucher_name == "" ||  update_voucher_info == "")
   {
    RemoveClassVoucher('');
    ErrorEmptyFieldVoucher('', update_voucher_name, update_voucher_info);
    $body.removeClass("loading");
    return false;
  }

   // EXPIRE DATE VALIDATION
   if(getCurrentDate() > update_voucher_expire_date)
   {
    RemoveClassVoucher('');
    VoucherExpireDateNotValid('');
    $body.removeClass("loading");
    return false;
  }

   // EXPIRE DATE VALIDATION
   if(update_voucher_active_date > update_voucher_expire_date)
   {
    RemoveClassVoucher('');
    VoucherExpireDateNotValid('');
    $body.removeClass("loading");
    return false;
  }

  $('#progressBar').text('0%');
  $.ajax({
    xhr: function() {
     var xhr = new window.XMLHttpRequest();

     xhr.upload.addEventListener('progress', function(e){
       if(e.lengthComputable) {
         var percent = Math.round((e.loaded / e.total)*100);     
         $('#progressBar').text(percent + '%');
       }
     });
     return xhr;
   },
   url: base_url_voucher + "updateVoucherDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
    $('#progressBar').text('');
    if (response == "ERROR_IMAGE_SIZE") 
    {
      alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
      $body.removeClass("loading");
    }
    else if (response == "success")
    {  
      alert("Sukses ubah data " + update_voucher_name);

      // close the pop up
      $("#update_modal_voucher").modal("hide");

      // Remove CSS Class
      RemoveClassVoucher('');

      // read records again;
      readRecordsVoucher();

      // clear fields from the popup
      clearRecordsVoucher();
      $body.removeClass("loading");
    }
    else
    {
      alert("Gagal ubah data " + update_voucher_name);
      $body.removeClass("loading");
    }
  },fail: function(xhr, status, error){
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 }

})

}
