var base_url_cart = "../function/admin/cart/";
var base_url_function = "../function/";
var base_url_cart_img = "../img/cart/";


// $(document).ready(function()
// { 

   $('#update_modal_cart').on('hidden.bs.modal', function () {
      clearRecordsCart();
   })

   $('#view_modal_cart').on('hidden.bs.modal', function () {
      clearRecordsCart();
   })

   $('#sort_modal_cart').on('shown.bs.modal', function () {
      $("#table_cart_order").load(base_url_cart + "readCartOrder.php");
   })

   $('#sort_modal_cart').on('hidden.bs.modal', function () {
      readRecordsCart();

   })


   // Press Enter
   $('#cartSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#cartSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#cartSearch').val();
      var selectedClm = $('#cartFilter').val();
      var dataCount = $('#cartDataCount').val();

      $.get(base_url_cart + "readCartRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#cartFilter').val(selectedClm);
         $('#cartDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   // COLUMN FILTER
   $('#cartFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#cartSearch').val();
      var selectedClm = $('#cartFilter').val();
      var dataCount = $('#cartDataCount').val();

      $.get(base_url_cart + "readCartRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#cartFilter').val(selectedClm);
         $('#cartDataCount').val(dataCount);
         $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   // DATA COUNT
   $('#cartDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#cartSearch').val();
      var selectedClm = $('#cartFilter').val();
      var dataCount = $('#cartDataCount').val();

      $.get(base_url_cart + "readCartRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#cartFilter').val(selectedClm);
         $('#cartDataCount').val(dataCount);
         $body.removeClass("loading");
      })
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
   });

   function ShowItemInfo(item_id)
   {
     $body = $("body");
     $body.addClass("loading");
       var id = $('#update_cart_id').val();
      $('#add_modal_cart_item')
      .modal('hide')
      .on('hidden.bs.modal', function (e) {
         $.post("../modal/admin/modalCartAddItem.php", {
            item_id:item_id
         },
         function (data, status) {
            $("#active_modals").html(data);
            $('#update_cart_id_add').val(id);
            $('#add_modal_cart_item_add').modal('show');
            $body.removeClass("loading");
                //$(this).off('hidden.bs.modal'); // Remove the 'on' event binding
        })
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });

    });

         
   }


   function ShowListItem(id)
   {
        $body = $("body");
        $body.addClass("loading");
            // alert('Pilih barang dan masukkan jumlah barang yang dibeli');
            // $('#update_modal_cart')
            // .modal('hide')
            // .on('hidden.bs.modal', function (e) {
            //    $('#add_modal_cart_item').modal('show');

            //     $(this).off('hidden.bs.modal');
            // alert("www");

      $('#update_modal_cart')
      .modal('hide')
      .on('hidden.bs.modal', function (e) {
         $.post("../modal/admin/modalCartAddItem.php", {
         },
         function (data, status) {
            $("#active_modals").html(data);
            $('#add_modal_cart_item').modal('show');
            $('#update_cart_id').val(id);
            $body.removeClass("loading");
                //$(this).off('hidden.bs.modal'); // Remove the 'on' event binding
             })
            .fail(function(xhr, status, error) {
                alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
            });

         });

         
   }

   function AddRecordCart()
   {
   $body = $("body");
   $body.addClass("loading");


   var cart_id = $("#update_cart_id_add").val();
   var form = $('#modalFormAddCartItem')[0]; 
   var formData = new FormData(form);
      
   $.ajax({
      url: base_url_cart + "addCartRecord.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            alert("Harap masukkan jumlah barang yang akan ditambah");
            $body.removeClass("loading");
         }
       
         else if (response == "SUCCESS")
         {  

            alert("Sukses tambah barang baru ke keranjang belanja");

            // close the pop up
            $("#add_modal_cart_item_add").modal("hide");
            
            // Remove CSS Class
            // RemoveClassCart(status_data_value);

            // read records again;
            $('.modal-backdrop').remove();
             readRecordsCart();
            GetCartDetails(cart_id);

            // clear fields from the popup
            // clearRecordsCart();
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal tambah barang baru ke keranjang belanja");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
   });
}

function AddRecordCartVideo()
   {
   $body = $("body");
   $body.addClass("loading");


   var cart_id = $("#update_cart_id_add").val();
   var form = $('#modalFormAddCartItem')[0]; 
   var formData = new FormData(form);
      
   $.ajax({
      url: base_url_cart + "addCartRecordVideo.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
          console.log(response);
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            alert("Harap masukkan jumlah barang yang akan ditambah");
            $body.removeClass("loading");
         }
       
         else if (response == "SUCCESS")
         {  

            alert("Sukses tambah barang baru ke keranjang belanja");

            // close the pop up
            $("#add_modal_cart_item_add").modal("hide");
            
            // Remove CSS Class
            // RemoveClassCart(status_data_value);

            // read records again;
            $('.modal-backdrop').remove();
             readRecordsCart();
            GetCartDetails(cart_id);

            // clear fields from the popup
            // clearRecordsCart();
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal tambah barang baru ke keranjang belanja");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
   });
}

function ChangeCartStatus(id, stat)
{
   $body = $("body");
   $body.addClass("loading");

   var status = stat.value;
   var keyword = $('#cartSearch').val();
   var selectedClm = $('#cartFilter').val();
   var dataCount = $('#cartDataCount').val(); 
   var color = $('option:selected', $(stat)).attr('cart_status_color');
   var conf = confirm("Anda yakin ingin mengubah status data keranjang belanja ini?");

   if (conf == true) 
   {
      $.post(base_url_cart + "updateCartStatus.php", {
         id: id,
         status: status
      },
      function (data, status) {
         // readRecordsCart();
         readRecordsCart();
         // $(stat).css('background-color', color);
         // $(stat).css('background-color', $('option:selected', this).attr('cart_status_color'));
         alert("Sukses mengubah data keranjang belanja !");
        $body.removeClass("loading");
      })
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   }
   else
   {
      readRecordsCart();  
      $body.removeClass("loading");
   }
   $('#cartFilter').val(selectedClm);
   $('#cartDataCount').val(dataCount);
}



function readRecordsCart(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#cartDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_cart + "readCartRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#cartDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
}


function clearRecordsCart()
{
   document.getElementById("modalFormViewCart").reset();
   document.getElementById("modalFormUpdateCart").reset();

}

function RemoveClassCart() {


   $("#update_cart_post_code").removeClass('errorValidation');
   $("#update_cart_address").removeClass('errorValidation');
   $("#update_cart_phone").removeClass('errorValidation');
   $("#update_cart_email").removeClass('errorValidation');
   $("#update_cart_name").removeClass('errorValidation');

   var item_count = $("#update_cart_item_count").val();
   for (var i = item_count; i >= 1; i--) 
   {
    $('#update_cart_quantity_'+i).removeClass('errorValidation');
 }

}

 //ERROR VALIDATION
 function ErrorEmptyFieldCart() 
 {
   if ($("#update_cart_post_code").val() == "") 
   {
      $("#update_cart_post_code").addClass('errorValidation');
      $("#update_cart_post_code").focus();
   }

   if ($("#update_cart_address").val() == "") 
   {
      $("#update_cart_address").addClass('errorValidation');
      $("#update_cart_address").focus();
   }

   if ($("#update_cart_phone").val() == "") 
   {
      $("#update_cart_phone").addClass('errorValidation');
      $("#update_cart_phone").focus();
   }

   if ($("#update_cart_email").val() == "") 
   {
      $("#update_cart_email").addClass('errorValidation');
      $("#update_cart_email").focus();
   }

   if ($("#update_cart_name").val() == "") 
   {
      $("#update_cart_name").addClass('errorValidation');
      $("#update_cart_name").focus();
   }

   alert("Harap isi field yang ditandai !");
}


function ErrorEmailFormatCart() {

   // if (!validateEmail($('#update_cart_email').val()))
   // {
      $('#update_cart_email').addClass('errorValidation');
      $('#update_cart_email').focus();
   // }

   alert("Harap masukkan format email yang valid");
}

function ErrorQuantityCart() {
  var item_count = $("#update_cart_item_count").val();
for (var i = item_count; i >= 1; i--) 
{
   if($("#update_cart_quantity_"+i).val() > $("#current_cart_quantity_"+i).val())
   {
    $('#update_cart_quantity_'+i).addClass('errorValidation');
    $('#update_cart_quantity_'+i).focus();
 }
}



   // if (!validateEmail($('#update_cart_email').val()))
   // {
      // $('#update_cart_email').addClass('errorValidation');
      // $('#update_cart_email').focus();
   // }

   alert("Harap masukkan jumlah barang yang tidak lebih dari jumlah awal.\nPilih tombol 'Tambah Barang' di bawah apabila ingin menambah jumlah barang.");
}

function ErrorNullQuantityCart() {
  var item_count = $("#update_cart_item_count").val();
for (var i = item_count; i >= 1; i--) 
{
   if($("#update_cart_quantity_"+i).val() <= 0)
   {
    $('#update_cart_quantity_'+i).addClass('errorValidation');
    $('#update_cart_quantity_'+i).focus();
 }
}
 alert("Harap masukkan jumlah barang lebih dari 0 atau hapus barang dari kerangjang belanja jika tidak diinginkan");
}

/*SET SELECT COLOR ON CHANGE*/
function ChangeColorStatusCart()
{
   var status = $('option:selected', $('#update_cart_status')).attr('cart_status_color'); 
   $('#update_cart_status').css('background-color', status);
}


function DeleteCart(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data keranjang belanja ini?");

   if (conf == true) {
      $.post(base_url_cart + "deleteCart.php", {
         id: id
      },
      function (data, status) {
         // reload cart by using readRecords();
         readRecordsCart();
         // $body.removeClass("loading");
         alert("Sukses menghapus data keranjang belanja !"); 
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

function DeleteCartDetail(id) {

   var cart_id = $('#update_cart_id').val();
   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data barang ini dari keranjang belanja?");

   if (conf == true) {
      $.post(base_url_cart + "deleteCartDetail.php", {
         id: id
      },
      function (data, status) {
         // reload cart by using readRecords();
         
         // $body.removeClass("loading");
         alert("Sukses menghapus data barang !"); 
         // readRecordsCart();
         $('.modal-backdrop').remove();
         GetCartDetails(cart_id);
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
function ViewDataCart(id) {

   $.post("../modal/admin/modalCart.php", {
      id:id

   },
   function (data, status) {
      $("#active_modals").html(data);

      $body = $("body");
      $body.addClass("loading");

      $.post(base_url_cart + "readCartDetails.php",
      {
         id:id
      },
      function (data, status) {
         // Parse json data
         var cart = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (cart[0].cart_id) ? $("#view_cart_id").text(cart[0].cart_id)  :  $("#view_cart_name").text("-");
         (cart[0].tanggal_pesanan) ? $("#view_cart_date").text(cart[0].tanggal_pesanan)  :  $("#view_cart_date").text("-");
         (cart[0].status) ? $("#view_cart_status").text(cart[0].status)  :  $("#view_cart_status").text("-");

         (cart[0].nama_pemesan) ? $("#view_cart_name").text(cart[0].nama_pemesan)  :  $("#view_cart_name").text("-");
         (cart[0].email) ? $("#view_cart_email").text(cart[0].email)  :  $("#view_cart_email").text("-");
         (cart[0].no_telp) ? $("#view_cart_phone").text(cart[0].no_telp)  :  $("#view_cart_phone").text("-");
         (cart[0].alamat) ? $("#view_cart_address").text(cart[0].alamat)  :  $("#view_cart_address").text("-");
         (cart[0].kodepos) ? $("#view_cart_post_code").text(cart[0].kodepos)  :  $("#view_cart_post_code").text("-");
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });   
      
   //  Open modal popup
   $("#view_modal_cart").modal("show");

})
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}



// Read record by id
function GetCartDetails(id) {
    
    $body = $("body");
    $body.addClass("loading");

   $("#update_cart_id").val(id);
   $.post("../modal/admin/modalCart.php", {
      id:id

   },
   function (data, status) {
      $("#active_modals").html(data);

      // Add id to the hidden field for future usage


      $.post(base_url_cart + "readCartDetails.php",
      {
         id:id
      },
      function (data, status) {

      // Parse json data
      var cart = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_cart_id").val(cart[0].cart_id);
      $("#update_cart_date").text(cart[0].tanggal_pesanan);
      $("#update_cart_status").val(cart[0].status);
      $("#update_cart_name").val(cart[0].nama_pemesan);
      $("#update_cart_email").val(cart[0].email);
      $("#update_cart_phone").val(cart[0].no_telp);
      $("#update_cart_address").val(cart[0].alamat);
      $("#update_cart_post_code").val(cart[0].kodepos);


      ChangeColorStatusCart();
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   //  Open modal popup
   $("#update_modal_cart").modal("show");

})
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   
}

function UpdateCartDetails() {

  $body = $("body");
  $body.addClass("loading");

  var cart_name = $("#update_cart_name").val();
  var form = $('#modalFormUpdateCart')[0]; 
  var formData = new FormData(form);
// alert(cart_name);

$.ajax({
   url: base_url_cart + "updateCartDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassCart();
            ErrorEmptyFieldCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EMAIL_FORMAT")
         {
            // Remove CSS Class
            RemoveClassCart();
            ErrorEmailFormatCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_ITEM_QUANTITY")
         {
            RemoveClassCart();
            ErrorQuantityCart();
            // ErrorEmailFormatCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_NULL_ITEM_QUANTITY")
         {
            RemoveClassCart();
            ErrorNullQuantityCart();
            // ErrorEmailFormatCart();
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses ubah data keranjang belanja milik pemesan : '"+cart_name+"'");

            // close the pop up
            $("#update_modal_cart").modal("hide");
            
            // Remove CSS Class
            RemoveClassCart('');

            // read records again;
            readRecordsCart();

            // clear fields from the popup
            clearRecordsCart('');
            $body.removeClass("loading");
         }
         else
         {
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      
   })
}

function UpdateCartDetails2() 
{
  $body = $("body");
  $body.addClass("loading");

  var form = $('#modalFormUpdateCart')[0]; 
  var formData = new FormData(form);


  formData.append("update_cart_payment_status", $("#update_cart_payment_status").val());
  formData.append("update_cart_cart_form", $("#update_cart_cart_form").val());
  formData.append("update_cart_first_time_status", $('input[name=update_cart_first_time_status]:checked').val());
  formData.append("update_cart_exam_type", $('input[name=update_cart_exam_type]:checked').val());
  formData.append("update_cart_braille_certificate", $('input[name=update_cart_braille_certificate]:checked').val());

  var buttons = document.querySelectorAll("#update_candidates_cart .candidate_list");

  var form_solo_candidate_id = [];
  var candidate_first_name = [];
  var candidate_middle_name = [];
  var candidate_last_name = [];
  var candidate_date_of_birth = [];
  var candidate_gender = [];
  var exam_location = [];
  var examination = [];
  var price = [];
  var administration_fee = [];
  var teacher_name = [];
  var show_teacher_name_status = [];
  var school_name = [];
  var show_school_name_status = [];
  var applicant_name = [];
  var applicant_email = [];


  for(var i = 0; i<btnIdxUpdate;i++)
  {
   if($('#update_cart_candidate_id'+ i +'').length)
   {
      form_solo_candidate_id.push($('#update_cart_candidate_id'+ i +'').val());
      candidate_first_name.push($('#update_cart_candidate_first_name'+ i +'').val());
      candidate_middle_name.push($('#update_cart_candidate_middle_name'+ i +'').val());
      candidate_last_name.push($('#update_cart_candidate_last_name'+ i +'').val());
      candidate_date_of_birth.push($('#update_cart_candidate_date_of_birth'+ i +'').val());
      candidate_gender.push($('input[name=update_cart_candidate_gender'+ i +']:checked').val());

      exam_location.push($('#update_cart_candidate_exam_location'+ i +'').val());
      examination.push($('#update_cart_candidate_examination'+ i +'').val());
      price.push($('#update_cart_candidate_price'+ i +'').val());
      administration_fee.push($('#update_cart_candidate_administration_fee'+ i +'').val());

      teacher_name.push($('#update_cart_candidate_teacher_name'+ i +'').val());
      show_teacher_name_status.push($('input[name=update_cart_candidate_show_teacher_name_status'+ i +']:checked').val());
      school_name.push($('#update_cart_candidate_school_name'+ i +'').val());
      show_school_name_status.push($('input[name=update_cart_candidate_show_school_name_status'+ i +']:checked').val());
      applicant_name.push($('#update_cart_candidate_applicant_name'+ i +'').val());
      applicant_email.push($('#update_cart_candidate_applicant_email'+ i +'').val());
   }
}

for (var i = 0; i < form_solo_candidate_id.length; i++) {

   formData.append("update_cart_candidate_id[]", form_solo_candidate_id[i]);
   formData.append("update_cart_candidate_first_name[]", candidate_first_name[i]);
   formData.append("update_cart_candidate_middle_name[]", candidate_middle_name[i]);
   formData.append("update_cart_candidate_last_name[]", candidate_last_name[i]);
   formData.append("update_cart_candidate_date_of_birth[]", candidate_date_of_birth[i]);
   formData.append("update_cart_candidate_gender[]", candidate_gender[i]);

   formData.append("update_cart_candidate_exam_location[]", exam_location[i]);
   formData.append("update_cart_candidate_examination[]", examination[i]);
   formData.append("update_cart_candidate_price[]", price[i]);
   formData.append("update_cart_candidate_administration_fee[]", administration_fee[i]);

   formData.append("update_cart_candidate_teacher_name[]", teacher_name[i]);
   formData.append("update_cart_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);
   formData.append("update_cart_candidate_school_name[]", school_name[i]);
   formData.append("update_cart_candidate_show_school_name_status[]", show_school_name_status[i]);
   formData.append("update_cart_candidate_applicant_name[]", applicant_name[i]);
   formData.append("update_cart_candidate_applicant_email[]", applicant_email[i]);
}

if (document.getElementById("update_cart_uploaded_form_file").files.length) 
{
   formData.append("update_cart_uploaded_form_file", $("#update_cart_uploaded_form_file").val());
}
else
{
   formData.append("update_cart_uploaded_form_file", $("#update_cart_uploaded_form").val());
}

$.ajax({
   url: base_url_cart + "updateCartDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            RemoveClassCart();
            ErrorEmptyFieldCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_DATE_FORMAT")
         {
            RemoveClassCart();
            ErrorDateFormatCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_EMAIL_FORMAT")
         {
            RemoveClassCart();
            ErrorEmailFormatCart();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_ITEM_QUANTITY")
         {
            RemoveClassCart();
            alert("ERROR_ITEM_QUANTITY");
            // ErrorEmailFormatCart();
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses ubah data form");

            // close the pop up
            $("#update_modal_cart").modal("hide");
            
            // Remove CSS Class
            RemoveClassCart();

            // read records again;
            readRecordsCart();

            // clear fields from the popup
            clearRecordsCart();
            $body.removeClass("loading");
         }
         else
         {
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
            alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
   });
}

function sortCart(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("cartTable");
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

