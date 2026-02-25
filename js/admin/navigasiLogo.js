var base_url_navigasiLogo = "../function/admin/navigasi-logo/";
var base_url_function = "../function/";
var base_url_navigasiLogo_img = "../img/";



// $(document).ready(function()
// { 

   $('#update_modal_navigasiLogo').on('hidden.bs.modal', function () {
      clearRecordsNavigasiLogo();
      RemoveClassNavigasiLogo();
   })

   $('#view_modal_navigasiLogo').on('hidden.bs.modal', function () {
      clearRecordsNavigasiLogo();
      RemoveClassNavigasiLogo();
   })

   $('#sort_modal_navigasiLogo').on('shown.bs.modal', function () {
      $("#table_navigasiLogo_order").load(base_url_navigasiLogo + "readNavigasiLogoOrder.php");
   })

   $('#sort_modal_navigasiLogo').on('hidden.bs.modal', function () {
      readRecordsNavigasiLogo();

   })

   // Press Enter
   $('#navigasiLogoSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#navigasiLogoSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#navigasiLogoSearch').val();
      var selectedClm = $('#navigasiLogoFilter').val();
      var dataCount = $('#navigasiLogoDataCount').val();

      $.get(base_url_navigasiLogo + "readNavigasiLogoRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#navigasiLogoFilter').val(selectedClm);
         $('#navigasiLogoDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
   });

   // COLUMN FILTER
   $('#navigasiLogoFilter').change(function()
   {
     $body = $("body");
     $body.addClass("loading");

     revenueId = revenue_id_global;
     var keyword = $('#navigasiLogoSearch').val();
     var selectedClm = $('#navigasiLogoFilter').val();
     var dataCount = $('#navigasiLogoDataCount').val();

     $.get(base_url_navigasiLogo + "readNavigasiLogoRecords.php",{
      keyword: keyword,
      selectedClm: selectedClm,
      revenueId: revenueId,
      dataCount: dataCount
   },function(data){
      $('.records_content').html(data);
      $('#navigasiLogoFilter').val(selectedClm);
      $('#navigasiLogoDataCount').val(dataCount);
      $body.removeClass("loading");
   })
     .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
  });

   // DATA COUNT
   $('#navigasiLogoDataCount').change(function()
   {
     $body = $("body");
     $body.addClass("loading");
     revenueId = revenue_id_global;
     var keyword = $('#navigasiLogoSearch').val();
     var selectedClm = $('#navigasiLogoFilter').val();
     var dataCount = $('#navigasiLogoDataCount').val();

     $.get(base_url_navigasiLogo + "readNavigasiLogoRecords.php",{
      keyword: keyword,
      selectedClm: selectedClm,
      revenueId: revenueId,
      dataCount: dataCount
   },function(data){
      $('.records_content').html(data);
      $('#navigasiLogoFilter').val(selectedClm);
      $('#navigasiLogoDataCount').val(dataCount);
      $body.removeClass("loading");
   })
     .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
  });
// });



function readRecordsNavigasiLogo(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#navigasiLogoDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_navigasiLogo + "readNavigasiLogoRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#navigasiLogoDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

}


function clearRecordsNavigasiLogo()
{
   document.getElementById("modalFormViewNavigasiLogo").reset();
   document.getElementById("modalFormUpdateNavigasiLogo").reset();

   $('#view_navigasi_logo_image_img').attr('src', "");

   $('#update_navigasi_logo_image_img').attr('src', "");

   $('#update_navigasi_logo_image_img_new').attr('src', "");


}

function RemoveClassNavigasiLogo() {


   $("#update_navigasi_logo_title").removeClass('errorValidation');
   $("#update_navigasi_logo_url").removeClass('errorValidation');
   $("#update_navigasi_logo_site_url").removeClass('errorValidation');

   
}

 //ERROR VALIDATION
 function ErrorEmptyFieldNavigasiLogo() 
 {
   if ($("#update_navigasi_logo_site_url").val() == "") 
   {
      $("#update_navigasi_logo_site_url").addClass('errorValidation');
      $("#update_navigasi_logo_site_url").focus();
   }
   if ($("#update_navigasi_logo_url").val() == "") 
   {
      $("#update_navigasi_logo_url").addClass('errorValidation');
      $("#update_navigasi_logo_url").focus();
   }

   if ($("#update_navigasi_logo_title").val() == "") 
   {
      $("#update_navigasi_logo_title").addClass('errorValidation');
      $("#update_navigasi_logo_title").focus();
   }


   alert("Harap isi field yang ditandai");
}



// View data by id
function ViewDataNavigasiLogo(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_navigasiLogo + "readNavigasiLogoDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var navigasiLogo = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (navigasiLogo.navigasi_logo_title) ? $("#view_navigasi_logo_title").text(navigasiLogo.navigasi_logo_title)  :  $("#view_navigasi_logo_title").text("-");
         (navigasiLogo.navigasi_logo_image) ? $("#view_navigasi_logo_image").text(navigasiLogo.navigasi_logo_image)  :  $("#view_navigasi_logo_image").text("-");
         (navigasiLogo.navigasi_logo_url) ? $("#view_navigasi_logo_url").text(navigasiLogo.navigasi_logo_url)  :  $("#view_navigasi_logo_url").text("-");


         if (navigasiLogo.navigasi_site_url == "inside") 
         {
            var navigasi_logo_site_url = "Di Dalam Website I-MEC";
         }
         else if (navigasiLogo.navigasi_site_url == "outside") 
         {
            var navigasi_logo_site_url = "Di Luar Website I-MEC";
         }
         else
         {
            var navigasi_logo_site_url = "-";
         }

         $("#view_navigasi_logo_site_url").text(navigasi_logo_site_url);

         if (navigasiLogo.status == 0) 
         {
            var navigasi_logo_status = "Tidak Aktif";
         }
         else if (navigasiLogo.status == 1) 
         {
            var navigasi_logo_status = "Aktif";
         }
         else
         {
            var navigasi_logo_status = "-";
         }

         $("#view_navigasi_logo_status").text(navigasi_logo_status);
         
         if(navigasiLogo.navigasi_logo_image)
            $('#view_navigasi_logo_image_img').attr('src', base_url_navigasiLogo_img+navigasiLogo.navigasi_logo_image);


         $body.removeClass("loading");
      })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });  

   //  Open modal popup
   $("#view_modal_navigasiLogo").modal("show");
}



// Read record by id
function GetNavigasiLogoDetails(id) {

  $body = $("body");
  $body.addClass("loading");
   // Add id to the hidden field for future usage
   $("#update_navigasi_logo_id").val(id);

   $.post(base_url_navigasiLogo + "readNavigasiLogoDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var navigasiLogo = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_navigasi_logo_title").val(navigasiLogo.navigasi_logo_title);
      // $("#update_navigasi_logo_image").val(navigasiLogo.navigasi_logo_image);
      $("#current_navigasi_logo_image").val(navigasiLogo.navigasi_logo_image);
      $("#current_navigasi_logo_image2").val(navigasiLogo.navigasi_logo_image);
      $("#update_navigasi_logo_url").val(navigasiLogo.navigasi_logo_url);
      $("#update_navigasi_logo_site_url").val(navigasiLogo.navigasi_site_url);
      $("#update_navigasi_logo_status").val(navigasiLogo.status);


      if(navigasiLogo.navigasi_logo_image)
         $('#update_navigasi_logo_image_img').attr('src', base_url_navigasiLogo_img+navigasiLogo.navigasi_logo_image);

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 }); 

   //  Open modal popup
   $("#update_modal_navigasiLogo").modal("show");
}


function UpdateNavigasiLogoDetails() {

  $body = $("body");
  $body.addClass("loading");

  var navigasi_logo_name = $("#update_navigasi_logo_title").val();
  var form = $('#modalFormUpdateNavigasiLogo')[0]; 
  var formData = new FormData(form);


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
    url: base_url_navigasiLogo + "updateNavigasiLogoDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
      $('#progressBar').text('');
      if(response == "ERROR_FIELD_NULL")
      {
            // Remove CSS Class
            RemoveClassNavigasiLogo();
            ErrorEmptyFieldNavigasiLogo();
            $body.removeClass("loading");
         }
         else if (response == "ERROR_IMAGE_SIZE") 
      {
        alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
        $body.removeClass("loading");
      }
         else if(response == "ERROR_COLOR_FORMAT")
         {
           // Remove CSS Class
           RemoveClassNavigasiLogo(); 
           ErrorColorFormatNavigasiLogo();
           $body.removeClass("loading");
        }
        else if (response == "success")
        {  

         alert("Sukses ubah data navigasi '"+navigasi_logo_name+"'");

            // close the pop up
            $("#update_modal_navigasiLogo").modal("hide");
            
            // Remove CSS Class
            RemoveClassNavigasiLogo('');

            // read records again;
            readRecordsNavigasiLogo();

            // clear fields from the popup
            clearRecordsNavigasiLogo('');
            $body.removeClass("loading");

         }
         else
         {
           alert("Gagal ubah data navigasi '"+navigasi_logo_name+"'");
           $body.removeClass("loading");
        }
     },fail: function(xhr, status, error){
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     }
     
  })
}

function sortNavigasiLogo(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("navigasiLogoTable");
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

