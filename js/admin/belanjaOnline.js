var base_url_belanjaOnline = "../function/admin/belanja-online/";
var base_url_function = "../function/";
var base_url_belanjaOnline_img = "../img/belanja-online/";
var item_category_buku_ujian = '38';
var item_category_buku_suplemen_ujian = '39';
var item_category_buku_lainnya = '40';
var item_category_video = '48';



// $(document).ready(function()
// { 

 $('#update_modal_belanjaOnline').on('hidden.bs.modal', function () {
  clearRecordsBelanjaOnline();
  RemoveClassBelanjaOnline('');
})

 $('#view_modal_belanjaOnline').on('hidden.bs.modal', function () {
  clearRecordsBelanjaOnline();
})

 $('#sort_modal_belanjaOnline').on('shown.bs.modal', function () {
  var category = $('#categoryBelanjaOnline').val();
  $.get("../function/admin/belanja-online/readBelanjaOnlineOrder.php", {
   category:category,
 },
 function (data, status) {
   $("#table_belanjaOnline_order").html(data);
 }
 )
});

 $('#sort_modal_belanjaOnline').on('hidden.bs.modal', function () {
  var category = $('#categoryBelanjaOnline').val();
  readRecordsBelanjaOnline(category);



})


   // Press Enter
   $('#belanjaOnlineSearch').keyup(function(e){
    if(e.keyCode == 13)
    {
     $(this).trigger("enterKey");
   }
 });

   // SEARCH
   $('#belanjaOnlineSearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading"); 

    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineSearch').val();
    var selectedClm = $('#belanjaOnlineFilter').val();
    var dataCount = $('#belanjaOnlineDataCount').val();
    var category = $('#categoryBelanjaOnline').val();

    $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineFilter').val(selectedClm);
     $('#belanjaOnlineDataCount').val(dataCount);
     $('#categoryBelanjaOnline').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  
  });

   // COLUMN FILTER
   $('#belanjaOnlineFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");  
    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineSearch').val();
    var selectedClm = $('#belanjaOnlineFilter').val();
    var dataCount = $('#belanjaOnlineDataCount').val();
    var category = $('#categoryBelanjaOnline').val();

    $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineFilter').val(selectedClm);
     $('#belanjaOnlineDataCount').val(dataCount);
     $('#categoryBelanjaOnline').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  
  });

   // DATA COUNT
   $('#belanjaOnlineDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#belanjaOnlineSearch').val();
    var selectedClm = $('#belanjaOnlineFilter').val();
    var dataCount = $('#belanjaOnlineDataCount').val();
    var category = $('#categoryBelanjaOnline').val();

    $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#belanjaOnlineFilter').val(selectedClm);
     $('#belanjaOnlineDataCount').val(dataCount);
     $('#categoryBelanjaOnline').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });   

  });


   /*GET INSTRUMENT LIST BASED ON GENRE*/
   $('#belanjaOnline_genre').change(function()
   {
    var id = $('#belanjaOnline_genre').val();

    $body = $("body");
    $body.addClass("loading");

    $.post(base_url_instrument + "readInstrumentSelect.php", 
    {
     id: id,
   },
   function (data, status) {  
         $("#belanjaOnline_instrument").html(data);
         $body.removeClass("loading");
       })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 
  });

   $('#update_belanjaOnline_genre').change(function()
   {
    $body = $("body");
    $body.addClass("loading");  
    var id = $('#update_belanjaOnline_genre').val();

    $.post(base_url_instrument + "readInstrumentSelect.php", 
    {
     id: id,
   },
   function (data, status) {
         $("#update_belanjaOnline_instrument").html(data);
         $body.removeClass("loading");
       })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  

  });
// });

// Read records
// function readRecordsBelanjaOnline2(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {

//  revenueId = revenue_id_global;
//  $body = $("body");
//  $body.addClass("loading");
//  if(dataCount)
//   var dataCount = $('#belanjaOnlineDataCount').val();
// else
//   var dataCount = 5;
// $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php", {
//   halaman: halaman,
//   keyword: keyword,
//   selectedClm: selectedClm,
//   sort: sort,
//   columnName: columnName,
//   revenueId: revenueId,
//   dataCount:dataCount,
//   category:category,
// },
// function (data, status) {
//   $(".records_content").html(data);
//   $('#belanjaOnlineDataCount').val(dataCount);
//   $body.removeClass("loading");
// })
// .fail(function(xhr, status, error) {
//   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// });


// }

// Read records
function readRecordsBelanjaOnline2(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {

  $body = $("body");
  $body.addClass("loading");

  $.get("../modal/admin/modalBelanjaOnline.php", {
    category:category,
  },
  function (data, status) {
    $("#active_modals").html(data);
      // $('#belanjaOnlineDataCount').val(dataCount);
      // $body.removeClass("loading");
      revenueId = revenue_id_global;

      if(dataCount)
       var dataCount = $('#belanjaOnlineDataCount').val();
     else
       var dataCount = 5;
     $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php", {
       halaman: halaman,
       keyword: keyword,
       selectedClm: selectedClm,
       sort: sort,
       columnName: columnName,
       revenueId: revenueId,
       dataCount:dataCount,
       category:category,
     },
     function (data, status) {
       $(".records_content").html(data);
       $('#belanjaOnlineDataCount').val(dataCount);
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

function readRecordsBelanjaOnline(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {

  $body = $("body");
  $body.addClass("loading");

  revenueId = revenue_id_global;

  if(dataCount)
   var dataCount = $('#belanjaOnlineDataCount').val();
 else
   var dataCount = 5;
 $.get(base_url_belanjaOnline + "readBelanjaOnlineRecords.php", {
   halaman: halaman,
   keyword: keyword,
   selectedClm: selectedClm,
   sort: sort,
   columnName: columnName,
   revenueId: revenueId,
   dataCount:dataCount,
   category:category,
 },
 function (data, status) {
   $(".records_content").html(data);
   $('#belanjaOnlineDataCount').val(dataCount);
   $body.removeClass("loading");
 })
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}

function AddRecordBelanjaOnline()
{
 $body = $("body");
 $body.addClass("loading");


 var item_name = $("#belanjaOnline_name").val();
 var item_category = $("#belanjaOnline_category").val();
 var form = $('#modalFormAddBelanjaOnline')[0]; 
 var formData = new FormData(form);

 var belanjaOnline_info = CKEDITOR.instances.belanjaOnline_info.getData();
 formData.append("belanjaOnline_info", belanjaOnline_info);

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

  url: base_url_belanjaOnline + "addBelanjaOnlineRecord.php",
  method: 'POST',
  data: formData,
  contentType: false,
  processData: false,
  success: function(response){
    $('#progressBar').text('');
    if(response == "ERROR_FIELD_NULL")
    {
            // Remove CSS Class
            RemoveClassBelanjaOnline(status_data_value);
            ErrorEmptyFieldBelanjaOnline(status_data_value, item_category);
            $body.removeClass("loading");

          }
          else if (response == "ERROR_IMAGE_NULL") 
          {

            $("#belanjaOnline_image_box").addClass('errorValidation');
            $("#belanjaOnline_image").focus();
            alert("Harap pilih gambar terlebih dahulu.");
            $body.removeClass("loading");
          }
          else if(response == "ERROR_FILE_NULL")
          {
            // Remove CSS Class
            RemoveClassBelanjaOnline(status_data_value);
            $("#belanjaOnline_image_box").addClass('errorValidation');
            $("#belanjaOnline_image").focus();
            alert("Harap pilih dahulu gambar utama item.")
            $body.removeClass("loading");
          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else if(response == "ERROR_EXPIRE_DATE")
          {
            // Remove CSS Class
            RemoveClassBelanjaOnline(status_data_value);
            ErrorDateBelanjaOnline(status_data_value);
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses tambah data item "+item_name);

            // close the pop up
            $("#add_modal_belanjaOnline").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnline(status_data_value);

            // read records again;
            readRecordsBelanjaOnline(item_category);

            // clear fields from the popup
            clearRecordsBelanjaOnline();
            $body.removeClass("loading");
          }
          else
          {
           alert("Gagal tambah data item "+item_name);  
           $body.removeClass("loading");
         }
       },fail: function(xhr, status, error){
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
      }
    })

}


function clearRecordsBelanjaOnline()
{
 document.getElementById("modalFormViewBelanjaOnline").reset();
 document.getElementById("modalFormUpdateBelanjaOnline").reset();
 document.getElementById("modalFormAddBelanjaOnline").reset();

 CKEDITOR.instances['view_belanjaOnline_info'].setData('');
 CKEDITOR.instances['update_belanjaOnline_info'].setData('');
 CKEDITOR.instances['belanjaOnline_info'].setData('');

 $('#belanjaOnline_image_img').attr('src', "");
 $('#belanjaOnline_image_thumbnail1_img').attr('src', "");
 $('#belanjaOnline_image_thumbnail2_img').attr('src', "");
 $('#belanjaOnline_image_thumbnail3_img').attr('src', "");

 $('#update_belanjaOnline_image_img').attr('src', "");
 $('#update_belanjaOnline_image_img_new').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail1_img').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail1_img_new').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail2_img').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail2_img_new').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail3_img').attr('src', "");
 $('#update_belanjaOnline_image_thumbnail3_img_new').attr('src', "");

 $('#view_belanjaOnline_image_img').attr('src', "");
 $('#view_belanjaOnline_image_thumbnail1_img').attr('src', "");
 $('#view_belanjaOnline_image_thumbnail2_img').attr('src', "");
 $('#view_belanjaOnline_image_thumbnail3_img').attr('src', "");

}

function RemoveClassBelanjaOnline(status_data) {

 if (status_data == "add") 
 {
  $("#belanjaOnline_name").removeClass('errorValidation');
  $("#belanjaOnline_genre").removeClass('errorValidation');
  $("#belanjaOnline_instrument").removeClass('errorValidation');
  $("#belanjaOnline_instrument_2").removeClass('errorValidation');
  $("#belanjaOnline_category_2").removeClass('errorValidation');
  $("#belanjaOnline_price").removeClass('errorValidation');
  $("#belanjaOnline_info_box").removeClass('errorValidation');
  $("#belanjaOnline_image_box").removeClass('errorValidation');
  // belanjaOnline_image_box
      // $("#belanjaOnline_active_date").removeClass('errorValidation');
      $("#belanjaOnline_expire_date").removeClass('errorValidation');
    }
    else
    {
      $("#update_belanjaOnline_name").removeClass('errorValidation');
      $("#update_belanjaOnline_genre").removeClass('errorValidation');
      $("#update_belanjaOnline_instrument").removeClass('errorValidation');
      $("#update_belanjaOnline_instrument_2").removeClass('errorValidation');
      $("#update_belanjaOnline_category_2").removeClass('errorValidation');
      $("#update_belanjaOnline_price").removeClass('errorValidation');
      $("#update_belanjaOnline_info_box").removeClass('errorValidation');
      // $("#update_belanjaOnline_active_date").removeClass('errorValidation');
      $("#update_belanjaOnline_expire_date").removeClass('errorValidation');
    }
  }

 //ERROR VALIDATION
 function ErrorEmptyFieldBelanjaOnline(status_data, item_category) {


   if(status_data == "add")
   {




    if(item_category == item_category_buku_ujian)
    {
     if($("#belanjaOnline_instrument").val() == "")
     {
      $("#belanjaOnline_instrument").addClass('errorValidation');
      $("#belanjaOnline_instrument").focus();
    }
  }

  if(item_category == item_category_buku_lainnya)
  {
   if($("#belanjaOnline_instrument_2").val() == "")
   {
    $("#belanjaOnline_instrument_2").addClass('errorValidation');
    $("#belanjaOnline_instrument_2").focus();
  }
}

  if(item_category == item_category_video)
    {
     if($("#belanjaOnline_category_2").val() == "")
     {
      $("#belanjaOnline_category_2").addClass('errorValidation');
      $("#belanjaOnline_category_2").focus();
    }
  }

if(item_category == item_category_buku_ujian || item_category == item_category_buku_suplemen_ujian)
{
 if($("#belanjaOnline_genre").val() == "")
 {
  $("#belanjaOnline_genre").addClass('errorValidation');
  $("#belanjaOnline_genre").focus();
}
}

if($("#belanjaOnline_price").val() == "")
{
 $("#belanjaOnline_price").addClass('errorValidation');
 $("#belanjaOnline_price").focus();
}

if (CKEDITOR.instances.belanjaOnline_info.getData() == "") 
{
 $("#belanjaOnline_info_box").addClass('errorValidation');
 $("#belanjaOnline_info_box").focus();
}

if($("#belanjaOnline_name").val() == "")
{
 $("#belanjaOnline_name").addClass('errorValidation');
 $("#belanjaOnline_name").focus();
}

}
else
{
  if($("#update_belanjaOnline_price").val() == "")
  {
   $("#update_belanjaOnline_price").addClass('errorValidation');
   $("#update_belanjaOnline_price").focus();
 }
 if (CKEDITOR.instances.update_belanjaOnline_info.getData() == "") 
 {
   $("#update_belanjaOnline_info_box").addClass('errorValidation');
   $("#update_belanjaOnline_info_box").focus();
 }
 if($("#update_belanjaOnline_name").val() == "")
 {
   $("#update_belanjaOnline_name").addClass('errorValidation');
   $("#update_belanjaOnline_name").focus();
 }
}  




alert("Harap isi field yang ditandai");

}

function ErrorDateBelanjaOnline(status_data)
{
 if(status_data == "add")
 {
  $("#belanjaOnline_expire_date").addClass('errorValidation');
  $("#belanjaOnline_expire_date").focus();
}
else
{
  $("#update_belanjaOnline_expire_date").addClass('errorValidation');
  $("#update_belanjaOnline_expire_date").focus();
}
alert("Harap masukkan tanggal yang valid !");
}

function ConvertToRupiah(angka)
{
   // angka = parseInt(angka.slice(0, -3));
   angka = Math.floor(angka);
   var rupiah = '';     
   var angkarev = angka.toString().split('').reverse().join('');
   for(var i = 0; i < angkarev.length; i++) if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.';
     return 'IDR '+rupiah.split('',rupiah.length-1).reverse().join('')+',00';
 }

// View data by id
function ViewDataBelanjaOnline(id) {
 $body = $("body");
 $body.addClass("loading");

 $.post(base_url_belanjaOnline + "readBelanjaOnlineDetails.php",
 {
  id:id
},
function (data, status) {
         // Parse json data
         var belanjaOnline = JSON.parse(data);
         
         // Adding existing values to the modal popup fields
         (belanjaOnline.item_category) ? $("#view_belanjaOnline_category").text(belanjaOnline.side_menu_name)  :  $("#view_belanjaOnline_category").text("-");
         (belanjaOnline.item_name) ? $("#view_belanjaOnline_name").text(belanjaOnline.item_name)  :  $("#view_belanjaOnline_name").text("-");
         (belanjaOnline.item_price) ? $("#view_belanjaOnline_price").text(ConvertToRupiah(belanjaOnline.item_price))  :  $("#view_belanjaOnline_price").text("-");
         (belanjaOnline.item_discount) ? $("#view_belanjaOnline_discount").text(belanjaOnline.item_discount)  :  $("#view_belanjaOnline_discount").text("-");
         (belanjaOnline.item_info) ? CKEDITOR.instances['view_belanjaOnline_info'].setData(belanjaOnline.item_info)  :  CKEDITOR.instances['view_belanjaOnline_info'].setData('-');
         // (belanjaOnline.item_info) ? $("#view_belanjaOnline_info").val(belanjaOnline.item_info)  :  $("#view_belanjaOnline_info").val("-");
         (belanjaOnline.genre_id) ? $("#view_belanjaOnline_genre").text(belanjaOnline.genre_name)  :  $("#view_belanjaOnline_genre").text("-");
         (belanjaOnline.instrument_id) ? $("#view_belanjaOnline_instrument").text(belanjaOnline.instrument_name)  :  $("#view_belanjaOnline_instrument").text("-");
         (belanjaOnline.instrument_belanja_online_id) ? $("#view_belanjaOnline_instrument_2").text(belanjaOnline.instrument_belanja_online_name)  :  $("#view_belanjaOnline_instrument_2").text("-");
         (belanjaOnline.category_belanja_online_id) ? $("#view_belanjaOnline_category_2").text(belanjaOnline.category_belanja_online_name)  :  $("#view_belanjaOnline_category_2").text("-");



         (belanjaOnline.item_image) ? $("#view_belanjaOnline_image").text(belanjaOnline.item_image) && $('#view_belanjaOnline_image_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image) :  $("#view_belanjaOnline_image").text("-");
         (belanjaOnline.item_image_thumbnail1) ? $("#view_belanjaOnline_image_thumbnail1").text(belanjaOnline.item_image_thumbnail1) && $('#view_belanjaOnline_image_thumbnail1_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail1) :  $("#view_belanjaOnline_image_thumbnail1").text("-");
         (belanjaOnline.item_image_thumbnail2) ? $("#view_belanjaOnline_image_thumbnail2").text(belanjaOnline.item_image_thumbnail2) && $('#view_belanjaOnline_image_thumbnail2_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail2) :  $("#view_belanjaOnline_image_thumbnail2").text("-");
         (belanjaOnline.item_image_thumbnail3) ? $("#view_belanjaOnline_image_thumbnail3").text(belanjaOnline.item_image_thumbnail3) && $('#view_belanjaOnline_image_thumbnail3_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail3) :  $("#view_belanjaOnline_image_thumbnail3").text("-");


         if (belanjaOnline.status == 0) 
         {
          var belanjaOnlinestatus = "Tidak Aktif";
        }
        else if (belanjaOnline.status == 1) 
        {
          var belanjaOnlinestatus = "Aktif";
        }
        else
        {
          var belanjaOnlinestatus = "-";
        }

        $("#view_belanjaOnline_status").text(belanjaOnlinestatus);
        (belanjaOnline.active_date) ? $("#view_belanjaOnline_active_date").text(belanjaOnline.active_date)  :  $("#view_belanjaOnline_active_date").text("-");
        (belanjaOnline.expire_date) ? $("#view_belanjaOnline_expire_date").text(belanjaOnline.expire_date)  :  $("#view_belanjaOnline_expire_date").text("-");         
        (belanjaOnline.user_create) ? $("#view_belanjaOnline_user_create").text(belanjaOnline.user_create)  :  $("#view_belanjaOnline_user_create").text("-");
        (belanjaOnline.user_create_date) ? $("#view_belanjaOnline_user_create_date").text(belanjaOnline.user_create_date)  :  $("#view_belanjaOnline_user_create_date").text("-");
        (belanjaOnline.user_update) ? $("#view_belanjaOnline_user_update").text(belanjaOnline.user_update)  :  $("#view_belanjaOnline_user_update").text("-");
        (belanjaOnline.user_update_date) ? $("#view_belanjaOnline_user_update_date").text(belanjaOnline.user_update_date)  :  $("#view_belanjaOnline_user_update_date").text("-");

         // if(belanjaOnline.item_image)
         //    $('#view_belanjaOnline_image_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image);
         $body.removeClass("loading");   
       })
.fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

   //  Open modal popup
   $("#view_modal_belanjaOnline").modal("show");
 }


 function DeleteBelanjaOnline(id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_belanjaOnline + "checkBelanjaOnlineFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {
      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Penjualan > Cart > Daftar Item). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus data item ini?");

    if (conf == true) {
      var category = $('#categoryBelanjaOnline').val();
      DeleteImage(id, base_url_belanjaOnline_img, "item_image", "item", "item_id");
      DeleteImage(id, base_url_belanjaOnline_img, "item_image_thumbnail1", "item", "item_id");
      DeleteImage(id, base_url_belanjaOnline_img, "item_image_thumbnail2", "item", "item_id");
      DeleteImage(id, base_url_belanjaOnline_img, "item_image_thumbnail3", "item", "item_id");
      $.post(base_url_belanjaOnline + "deleteBelanjaOnline.php", {
       id: id
     },
     function (data, status) {
         // reload belanjaOnline by using readRecords();
         readRecordsBelanjaOnline(category);
         // $body.removeClass("loading");
         alert("Sukses menghapus data item !"); 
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
function GetBelanjaOnlineDetails(id) {

  $body = $("body");
  $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_belanjaOnline_id").val(id);

   $.post(base_url_belanjaOnline + "readBelanjaOnlineDetails.php",
   {
    id:id
  },
  function (data, status) {

      // Parse json data
      var belanjaOnline = JSON.parse(data);

      var id = belanjaOnline.genre_id;

      $.post(base_url_instrument + "readInstrumentSelect.php", 
      {
       id: id,
     },
     function (data, status) {
         $("#update_belanjaOnline_instrument").html(data);

         // Adding existing values to the modal popup fields
         $("#update_belanjaOnline_category").val(belanjaOnline.item_category);
         $("#update_belanjaOnline_name").val(belanjaOnline.item_name);
         $("#update_belanjaOnline_genre").val(belanjaOnline.genre_id);
         $("#update_belanjaOnline_instrument").val(belanjaOnline.instrument_id);
         $("#update_belanjaOnline_instrument_2").val(belanjaOnline.instrument_belanja_online_id);
         $("#update_belanjaOnline_category_2").val(belanjaOnline.category_belanja_online_id);
         $("#update_belanjaOnline_price").val(belanjaOnline.item_price);
         $("#update_belanjaOnline_discount").val(belanjaOnline.item_discount);
         // $("#update_belanjaOnline_info").val(belanjaOnline.item_info);
         CKEDITOR.instances['update_belanjaOnline_info'].setData(belanjaOnline.item_info);
         $("#update_belanjaOnline_status").val(belanjaOnline.status);
         $("#update_belanjaOnline_active_date").val(belanjaOnline.active_date);
         $("#update_belanjaOnline_expire_date").val(belanjaOnline.expire_date);

         $("#current_belanjaOnline_image").val(belanjaOnline.item_image);
         $("#current_belanjaOnline_image2").val(belanjaOnline.item_image);
         $("#current_belanjaOnline_image_thumbnail1").val(belanjaOnline.item_image_thumbnail1);
         $("#current_belanjaOnline_image_thumbnail12").val(belanjaOnline.item_image_thumbnail1);
         $("#current_belanjaOnline_image_thumbnail2").val(belanjaOnline.item_image_thumbnail2);
         $("#current_belanjaOnline_image_thumbnail22").val(belanjaOnline.item_image_thumbnail2);
         $("#current_belanjaOnline_image_thumbnail3").val(belanjaOnline.item_image_thumbnail3);
         $("#current_belanjaOnline_image_thumbnail32").val(belanjaOnline.item_image_thumbnail3);

         if(belanjaOnline.item_image)
          $('#update_belanjaOnline_image_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image);
        if(belanjaOnline.item_image_thumbnail1)
          $('#update_belanjaOnline_image_thumbnail1_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail1);
        if(belanjaOnline.item_image_thumbnail2)
          $('#update_belanjaOnline_image_thumbnail2_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail2);
        if(belanjaOnline.item_image_thumbnail3)
          $('#update_belanjaOnline_image_thumbnail3_img').attr('src', base_url_belanjaOnline_img+belanjaOnline.item_image_thumbnail3);
        $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
      });

      $body.removeClass("loading");

    })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });  

   //  Open modal popup
   $("#update_modal_belanjaOnline").modal("show");
 }


 function UpdateBelanjaOnlineDetails() {

   $body = $("body");
   $body.addClass("loading");

   var item_name = $("#update_belanjaOnline_name").val();
   var item_category = $("#update_belanjaOnline_category").val();
   var form = $('#modalFormUpdateBelanjaOnline')[0]; 
   var formData = new FormData(form);

   var update_belanjaOnline_info = CKEDITOR.instances.update_belanjaOnline_info.getData();
   formData.append("update_belanjaOnline_info", update_belanjaOnline_info);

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
    url: base_url_belanjaOnline + "updateBelanjaOnlineDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     $('#progressBar').text('');
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassBelanjaOnline('');
            ErrorEmptyFieldBelanjaOnline('',item_category);
            $body.removeClass("loading");
          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else if(response == "ERROR_EXPIRE_DATE")
          {
            // Remove CSS Class
            RemoveClassBelanjaOnline('');
            ErrorDateBelanjaOnline('');
            $body.removeClass("loading");
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data item "+item_name);

            // close the pop up
            $("#update_modal_belanjaOnline").modal("hide");
            
            // Remove CSS Class
            RemoveClassBelanjaOnline('');

            // read records again;
            readRecordsBelanjaOnline(item_category);

            // clear fields from the popup
            clearRecordsBelanjaOnline();  
            $body.removeClass("loading");
          }
          else if (response == "upload failed")
          {
           alert("Gagal upload file, silahkan coba kembali");
           $body.removeClass("loading");
         }
         else if (response == "same name")
         {
           alert("Gagal upload file karena nama file sama, silahkan coba kembali dengan nama file berbeda");
           $body.removeClass("loading");
         }
         else
         {
          alert("Gagal ubah data item "+item_name);
          $body.removeClass("loading");
        }
      },fail: function(xhr, status, error){
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
      }
    });
   $('#progressBar').text('');
 }

 function sortBelanjaOnline(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("belanjaOnlineTable");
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

