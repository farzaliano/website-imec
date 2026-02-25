var base_url_genre = "../function/admin/genre/";
var base_url_function = "../function/";
var base_url_genre_img = "../img/genre/";
var base_url_grade_img = "../img/grade/";

$('#update_modal_genre').on('hidden.bs.modal', function () {
  clearRecordsGenre();
  RemoveClassGenre();
})

$('#view_modal_genre').on('hidden.bs.modal', function () {
  clearRecordsGenre();
  RemoveClassGenre();
})

$('#sort_modal_genre').on('shown.bs.modal', function () {
  $("#table_genre_order").load(base_url_genre + "readGenreOrder.php");
})

$('#sort_modal_genre').on('hidden.bs.modal', function () {
  readRecordsGenre();

})

// Read records
function readRecordsGenre() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_genre + "readGenreRecords.php", {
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

/*READ DATA + LOAD MODAL*/
function readRecordsGenre2() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 $.post("../modal/admin/modalGenre.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $.get(base_url_genre + "readGenreRecords.php", {
   revenueId: revenueId,
 },
 function (data, status) {
   $(".records_content").html(data);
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

function AddRecordGenre(){

  $body = $("body");
  $body.addClass("loading");

  var genre_name = $("#genre_name").val();

  var genre_button_name = $("#genre_button_name").val();
  var genre_info = CKEDITOR.instances.genre_info.getData();
  var genre_image = null;
  var genre_grade_image = null;
  var genre_status = $("#genre_status").val();

  var form = $('#modalFormAddGenre')[0]; 
  var formData = new FormData(form);
  formData.append("genre_info", genre_info);

   // DATA VALIDATION
   if(genre_name == "" || genre_button_name == "" || genre_grade_image == "")
   {
    RemoveClassGenre(status_data_value);
    ErrorEmptyFieldGenre(status_data_value, genre_name, genre_button_name, genre_grade_image);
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
   url: base_url_genre + "addGenreRecord.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
    $('#progressBar').text('');
    if (response == "success") 
    {  
      alert("Sukses tambah data " + genre_name);
      $('#add_modal_genre').modal("hide");
      RemoveClassGenre(status_data_value);
      readRecordsGenre();
      clearRecordsGenre();
      $body.removeClass("loading");
    }
    else if (response == "ERROR_IMAGE_SIZE") 
    {
     RemoveClassGenre(status_data_value);
     alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
     $body.removeClass("loading");
   }
   else if (response == "ERROR_IMAGE_NULL") 
   {
     RemoveClassGenre(status_data_value);
     $("#genre_grade_image_box").addClass('errorValidation');
     $("#genre_grade_image").focus();
     alert("Harap pilih gambar terlebih dahulu.");
     $body.removeClass("loading");
   }
   else
   {
     alert("Gagal menambahkan genre " + genre_name);
     $body.removeClass("loading");
   }
 },fail: function(xhr, status, error){
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}

});
}

function clearRecordsGenre()
{
 document.getElementById("modalFormViewGenre").reset();
 document.getElementById("modalFormUpdateGenre").reset();
 document.getElementById("modalFormAddGenre").reset();

 CKEDITOR.instances['view_genre_info'].setData('');
 CKEDITOR.instances['update_genre_info'].setData('');
 CKEDITOR.instances['genre_info'].setData('');

 $('#genre_image_img').attr('src', "");
 $('#view_genre_image_img').attr('src', "");
 $('#update_genre_image_img').attr('src', "");

 $('#genre_grade_image_img').attr('src', "");
 $('#view_grade_image_img').attr('src', "");
 $('#update_grade_image_img').attr('src', "");

 $('#update_genre_image_img_new').attr('src', "");


}

function RemoveClassGenre(status_data) {


 $("#genre_name").removeClass('errorValidation');
 $("#genre_button_name").removeClass('errorValidation');
 $("#genre_grade_image_box").removeClass('errorValidation');

 $("#update_genre_name").removeClass('errorValidation');
 $("#update_genre_button_name").removeClass('errorValidation');

}

 //ERROR VALIDATION
 function ErrorEmptyFieldGenre(status_data, genre_name, genre_button_name, genre_grade_image) {
  if (genre_grade_image == "") 
  {
    if(status_data == "add")
    {
     $("#genre_grade_image_box").addClass('errorValidation');
     $("#genre_grade_image_box").focus();
   }
 }
 if (genre_button_name == "") 
 {
  if(status_data == "add")
  {
   $("#genre_button_name").addClass('errorValidation');
   $("#genre_button_name").focus();
 }
 else
 {
   $("#update_genre_button_name").addClass('errorValidation');
   $("#update_genre_button_name").focus();
 }  
}
if (genre_name == "") 
{
  if(status_data == "add")
  {
   $("#genre_name").addClass('errorValidation');
   $("#genre_name").focus();
 }
 else
 {
   $("#update_genre_name").addClass('errorValidation');
   $("#update_genre_name").focus();
 }  
}

alert("Harap isi field yang ditandai");

}

function ErrorEmptyFileGenre(status_data, genre_image_file) {


 if(status_data == "add")
 {
  $("#genre_grade_image_box").addClass('errorValidation');
  $("#genre_grade_image_box").focus();
}
else
{
  $("#update_genre_grade_image").addClass('errorValidation');
  $("#update_genre_grade_image").focus();
}  


}


function GenreExpireDateNotValid(status_data) {

 if (status_data == "add") 
 {
  $("#genre_expire_date").addClass('errorValidation');
  $("#genre_expire_date").focus();
}
else
{
  $("#update_genre_expire_date").addClass('errorValidation');
  $("#update_genre_expire_date").focus();
}
alert("Harap masukkan tanggal yang valid !!");

}

// View data by id
function ViewDataGenre(id) {

 $body = $("body");
 $body.addClass("loading");

 $.post(base_url_genre + "readGenreDetails.php",
 {
  id:id
},
function (data, status) {
         // Parse json data
         var genre = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (genre.genre_name) ? $("#view_genre_name").text(genre.genre_name)  :  $("#view_genre_name").text("-");
         (genre.button_name) ? $("#view_genre_button_name").text(genre.button_name)  :  $("#view_genre_button_name").text("-");
         (genre.genre_info) ? CKEDITOR.instances['view_genre_info'].setData(genre.genre_info)  :  CKEDITOR.instances['view_genre_info'].setData('-');
         (genre.genre_image) ? $("#view_genre_image").text(genre.genre_image)  :  $("#view_genre_image").text("-");
         (genre.genre_grade_image) ? $("#view_genre_grade_image").text(genre.genre_grade_image)  :  $("#view_genre_grade_image").text("-");
         
         if (genre.status == 0) 
         {
          var genrestatus = "Tidak Aktif";
        }
        else if (genre.status == 1) 
        {
          var genrestatus = "Aktif";
        }
        else
        {
          var genrestatus = "-";
        }

        $("#view_genre_status").text(genrestatus);
        (genre.user_create) ? $("#view_genre_user_create").text(genre.user_create)  :  $("#view_genre_user_create").text("-");
        (genre.user_create_date) ? $("#view_genre_user_create_date").text(genre.user_create_date)  :  $("#view_genre_user_create_date").text("-");
        (genre.user_update) ? $("#view_genre_user_update").text(genre.user_update)  :  $("#view_genre_user_update").text("-");
        (genre.user_update_date) ? $("#view_genre_user_update_date").text(genre.user_update_date)  :  $("#view_genre_user_update_date").text("-");

        if(genre.genre_image)
          $('#view_genre_image_img').attr('src', base_url_genre_img+genre.genre_image);
        if(genre.genre_grade_image)
          $('#view_genre_grade_image_img').attr('src', base_url_grade_img+genre.genre_grade_image);

        $body.removeClass("loading");
      })
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});    

   //  Open modal popup
   $("#view_modal_genre").modal("show");
 }


 function DeleteGenre(id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_genre + "checkGenreFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {
      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Instrumen, Syllabus, Barang Belanja Online, Form Program Pelatihan). Ubah data menjadi 'Tidak Aktif' atau hapus dahulu data lain yang bergantung pada data ini.");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus data genre ini?");

    if (conf == true) 
    {
      var conf2 = confirm("*)CATATAN : Data yang bersangkutan pada 'Konten website > Sertifikasi > Tipe Sertifikasi > Grade Map' akan ikut terhapus. Lanjutkan?");
      if (conf2 == true) 
      {
        DeleteImage(id, base_url_genre_img, "genre_image", "genre", "genre_id");
        DeleteImage(id, base_url_grade_img, "genre_grade_image", "genre", "genre_id");
        $.post(base_url_genre + "deleteGenre.php", {
         id: id
       },
       function (data, status) {
        $body.removeClass("loading");
        if(data == "success")
        {
          readRecordsGenre();
          alert("Sukses menghapus data genre !"); 
        }
        else
        {
          alert("Gagal menghapus genre.")
        }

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
function GetGenreDetails(id) {

 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_genre_id").val(id);

   $.post(base_url_genre + "readGenreDetails.php",
   {
    id:id
  },
  function (data, status) {

      // Parse json data
      var genre = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_genre_name").val(genre.genre_name);
      $("#update_genre_button_name").val(genre.button_name);
      CKEDITOR.instances['update_genre_info'].setData(genre.genre_info);
      $("#current_genre_grade_image").val(genre.genre_grade_image);
      $("#current_genre_image2").val(genre.genre_image);
      $("#current_genre_image").text(genre.genre_image);
      $("#update_genre_status").val(genre.status);

      if(genre.genre_image)
       $('#update_genre_image_img').attr('src', base_url_genre_img+genre.genre_image);
     if(genre.genre_grade_image)
       $('#update_genre_grade_image_img').attr('src', base_url_grade_img+genre.genre_grade_image);

     $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });

   //  Open modal popup
   $("#update_modal_genre").modal("show");
 }


 function UpdateGenreDetails() {
   $body = $("body");
   $body.addClass("loading");

   var genre_name = $("#update_genre_name").val();
   var genre_button_name = $("#update_genre_button_name").val();
   var update_genre_info = CKEDITOR.instances.update_genre_info.getData();

   var form = $('#modalFormAddGenre')[0]; 
   var formData = new FormData(form);
   formData.append("genre_info", genre_info);

   // DATA VALIDATION
   if(genre_name == "" || genre_button_name == "")
   {
    RemoveClassGenre('');
    ErrorEmptyFieldGenre('', genre_name, genre_button_name, 0);
    $body.removeClass("loading");
    return false;
  }
  var form = $('#modalFormUpdateGenre')[0]; 
  var formData = new FormData(form);
  formData.append("update_genre_info", update_genre_info);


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
   url: base_url_genre + "updateGenreDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
     $('#progressBar').text('');
     if (response == "success")
     {  
      alert("Sukses ubah data " + genre_name);
                  // close the pop up
                  $("#update_modal_genre").modal("hide");
                  // Remove CSS Class
                  RemoveClassGenre('');
                  // read records again;
                  readRecordsGenre();
                  // clear fields from the popup
                  clearRecordsGenre();
                  $body.removeClass("loading");
                }
                else if (response == "ERROR_IMAGE_SIZE") 
                {
                  alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
                  $body.removeClass("loading");
                }
                else
                {
                 alert("Gagal ubah data " + genre_name);
                 $body.removeClass("loading");
               }
             },fail: function(xhr, status, error){
              alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
            }

          })

}
