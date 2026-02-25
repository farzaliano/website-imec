var base_url_navigasiMenu = "../function/admin/navigasi-menu/";
var base_url_function = "../function/";
var base_url_navigasiMenu_img = "../img/navigasi_menu/";
var base_url_grade_img = "../img/grade/";


// $(document).ready(function()
// { 

   $('#update_modal_navigasiMenu').on('hidden.bs.modal', function () {
      clearRecordsNavigasiMenu();
   })

   $('#view_modal_navigasiMenu').on('hidden.bs.modal', function () {
      clearRecordsNavigasiMenu();
   })

   $('#sort_modal_navigasiMenu').on('shown.bs.modal', function () {
      $("#table_navigasiMenu_order").load(base_url_navigasiMenu + "readNavigasiMenuOrder.php");
   })

   $('#sort_modal_navigasiMenu').on('hidden.bs.modal', function () {
      readRecordsNavigasiMenu();

   })

   // Press Enter
   $('#navigasiMenuSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#navigasiMenuSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#navigasiMenuSearch').val();
      var selectedClm = $('#navigasiMenuFilter').val();
      var dataCount = $('#navigasiMenuDataCount').val();

      $.get(base_url_navigasiMenu + "readNavigasiMenuRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#navigasiMenuFilter').val(selectedClm);
         $('#navigasiMenuDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
   });

   // COLUMN FILTER
   $('#navigasiMenuFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#navigasiMenuSearch').val();
      var selectedClm = $('#navigasiMenuFilter').val();
      var dataCount = $('#navigasiMenuDataCount').val();

      $.get(base_url_navigasiMenu + "readNavigasiMenuRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#navigasiMenuFilter').val(selectedClm);
         $('#navigasiMenuDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });
   });

   // DATA COUNT
   $('#navigasiMenuDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#navigasiMenuSearch').val();
      var selectedClm = $('#navigasiMenuFilter').val();
      var dataCount = $('#navigasiMenuDataCount').val();

      $.get(base_url_navigasiMenu + "readNavigasiMenuRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#navigasiMenuFilter').val(selectedClm);
         $('#navigasiMenuDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     });


   });
// });


function readRecordsNavigasiMenu(halaman, keyword, selectedClm, sort, columnName, dataCount) {

   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#navigasiMenuDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_navigasiMenu + "readNavigasiMenuRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      dataCount :dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#navigasiMenuDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });


}


function clearRecordsNavigasiMenu()
{
   document.getElementById("modalFormViewNavigasiMenu").reset();
   document.getElementById("modalFormUpdateNavigasiMenu").reset();

   $('#view_navigasi_menu_background_img').attr('src', "");
   $('#view_navigasi_menu_side_background_img').attr('src', "");

   $('#update_navigasi_menu_background_img').attr('src', "");
   $('#update_navigasi_menu_side_background_img').attr('src', "");

   $('#update_navigasi_menu_background_img_new').attr('src', "");
   $('#update_navigasi_menu_side_background_img_new').attr('src', "");

}

function RemoveClassNavigasiMenu() {


   $("#update_navigasi_menu_name").removeClass('errorValidation');
   $("#update_navigasi_menu_title_color").removeClass('errorValidation');
   $("#update_navigasi_menu_paragraph_color").removeClass('errorValidation');
   $("#update_navigasi_menu_button_font_color").removeClass('errorValidation');
   $("#update_navigasi_menu_button_background_color").removeClass('errorValidation');
   
}

 //ERROR VALIDATION
 function ErrorEmptyFieldNavigasiMenu() 
 {
   if ($("#update_navigasi_menu_button_background_color").val() == "") 
   {
      $("#update_navigasi_menu_button_background_color").addClass('errorValidation');
      $("#update_navigasi_menu_button_background_color").focus();
   }

   if ($("#update_navigasi_menu_button_font_color").val() == "") 
   {
      $("#update_navigasi_menu_button_font_color").addClass('errorValidation');
      $("#update_navigasi_menu_button_font_color").focus();
   }

   if ($("#update_navigasi_menu_paragraph_color").val() == "") 
   {
      $("#update_navigasi_menu_paragraph_color").addClass('errorValidation');
      $("#update_navigasi_menu_paragraph_color").focus();
   }

   if ($("#update_navigasi_menu_title_color").val() == "") 
   {
      $("#update_navigasi_menu_title_color").addClass('errorValidation');
      $("#update_navigasi_menu_title_color").focus();
   }

   if ($("#update_navigasi_menu_name").val() == "") 
   {
      $("#update_navigasi_menu_name").addClass('errorValidation');
      $("#update_navigasi_menu_name").focus();
   }

   alert("Harap isi field yang ditandai !");
}

function ErrorColorFormatNavigasiMenu()
{
   if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test($("#update_navigasi_menu_button_background_color").val())) {

      $("#update_navigasi_menu_button_background_color").addClass('errorValidation');
      $("#update_navigasi_menu_button_background_color").focus();
      
   }
   if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test($("#update_navigasi_menu_button_font_color").val())) {

      $("#update_navigasi_menu_button_font_color").addClass('errorValidation');
      $("#update_navigasi_menu_button_font_color").focus();
      
   }
   if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test($("#update_navigasi_menu_paragraph_color").val())) {

      $("#update_navigasi_menu_paragraph_color").addClass('errorValidation');
      $("#update_navigasi_menu_paragraph_color").focus();
      
   }
   if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test($("#update_navigasi_menu_title_color").val())) {

      $("#update_navigasi_menu_title_color").addClass('errorValidation');
      $("#update_navigasi_menu_title_color").focus();
      
   }
   alert("Harap isi field warna dengan format yang benar");
}


// View data by id
function ViewDataNavigasiMenu(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_navigasiMenu + "readNavigasiMenuDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var navigasiMenu = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (navigasiMenu.navigasi_menu_name) ? $("#view_navigasi_menu_name").text(navigasiMenu.navigasi_menu_name)  :  $("#view_navigasi_menu_name").text("-");
         (navigasiMenu.navigasi_menu_background) ? $("#view_navigasi_menu_background").text(navigasiMenu.navigasi_menu_background)  :  $("#view_navigasi_menu_background").text("-");
         (navigasiMenu.navigasi_menu_side_background) ? $("#view_navigasi_menu_side_background").text(navigasiMenu.navigasi_menu_side_background)  :  $("#view_navigasi_menu_side_background").text("-");
         
         (navigasiMenu.url) ? $("#view_navigasi_menu_url").text(navigasiMenu.url) && $("#view_navigasi_menu_url").val(navigasiMenu.url) :  $("#view_navigasi_menu_url").text("-");
         (navigasiMenu.navigasi_menu_title_color) ? $("#view_navigasi_menu_title_color").text(navigasiMenu.navigasi_menu_title_color) && $("#view_navigasi_menu_title_color_picker").val(navigasiMenu.navigasi_menu_title_color) :  $("#view_navigasi_menu_title_color").text("-");
         (navigasiMenu.navigasi_menu_paragraph_color) ? $("#view_navigasi_menu_paragraph_color").text(navigasiMenu.navigasi_menu_paragraph_color)  && $("#view_navigasi_menu_paragraph_color_picker").val(navigasiMenu.navigasi_menu_paragraph_color) :  $("#view_navigasi_menu_paragraph_color").text("-");
         
         (navigasiMenu.navigasi_menu_button_font_color) ? $("#view_navigasi_menu_button_font_color").text(navigasiMenu.navigasi_menu_button_font_color) && $("#view_navigasi_menu_button_font_color_picker").val(navigasiMenu.navigasi_menu_button_font_color) :  $("#view_navigasi_menu_button_font_color").text("-");
         (navigasiMenu.navigasi_menu_button_background_color) ? $("#view_navigasi_menu_button_background_color").text(navigasiMenu.navigasi_menu_button_background_color) && $("#view_navigasi_menu_button_background_color_picker").val(navigasiMenu.navigasi_menu_button_background_color) :  $("#view_navigasi_menu_button_background_color").text("-");
         
         if(navigasiMenu.navigasi_menu_background)
            $('#view_navigasi_menu_background_img').attr('src', base_url_navigasiMenu_img+navigasiMenu.navigasi_menu_background);
         if(navigasiMenu.navigasi_menu_side_background)
            $('#view_navigasi_menu_side_background_img').attr('src', base_url_navigasiMenu_img+navigasiMenu.navigasi_menu_side_background);

         $body.removeClass("loading");
      })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
   

   //  Open modal popup
   $("#view_modal_navigasiMenu").modal("show");
}



// Read record by id
function GetNavigasiMenuDetails(id) {
  $body = $("body");
  $body.addClass("loading");
   // Add id to the hidden field for future usage
   $("#update_navigasi_menu_id").val(id);

   $.post(base_url_navigasiMenu + "readNavigasiMenuDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var navigasiMenu = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_navigasi_menu_name").val(navigasiMenu.navigasi_menu_name);

      $("#current_navigasi_menu_background").val(navigasiMenu.navigasi_menu_background);
      $("#current_navigasi_menu_side_background").val(navigasiMenu.navigasi_menu_side_background);
      $("#current_navigasi_menu_background2").val(navigasiMenu.navigasi_menu_background);
      $("#current_navigasi_menu_side_background2").val(navigasiMenu.navigasi_menu_side_background);
      
      $("#update_navigasi_menu_url").val(navigasiMenu.url);
      $("#update_navigasi_menu_title_color").val(navigasiMenu.navigasi_menu_title_color);
      $("#update_navigasi_menu_title_color_picker").val(navigasiMenu.navigasi_menu_title_color)
      $("#update_navigasi_menu_paragraph_color").val(navigasiMenu.navigasi_menu_paragraph_color)
      $("#update_navigasi_menu_paragraph_color_picker").val(navigasiMenu.navigasi_menu_paragraph_color);
      $("#update_navigasi_menu_button_font_color").val(navigasiMenu.navigasi_menu_button_font_color)
      $("#update_navigasi_menu_button_font_color_picker").val(navigasiMenu.navigasi_menu_button_font_color);
      $("#update_navigasi_menu_button_background_color").val(navigasiMenu.navigasi_menu_button_background_color);
      $("#update_navigasi_menu_button_background_color_picker").val(navigasiMenu.navigasi_menu_button_background_color);



      if(navigasiMenu.navigasi_menu_background)
         $('#update_navigasi_menu_background_img').attr('src', base_url_navigasiMenu_img+navigasiMenu.navigasi_menu_background);

      if(navigasiMenu.navigasi_menu_side_background)
         $('#update_navigasi_menu_side_background_img').attr('src', base_url_navigasiMenu_img+navigasiMenu.navigasi_menu_side_background);

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#update_modal_navigasiMenu").modal("show");
}


function UpdateNavigasiMenuDetails() {

 $body = $("body");
 $body.addClass("loading");

 var navigasi_menu_name = $("#update_navigasi_menu_name").val();
 var form = $('#modalFormUpdateNavigasiMenu')[0]; 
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
 url: base_url_navigasiMenu + "updateNavigasiMenuDetails.php",
 method: 'POST',
 data: formData,
 contentType: false,
 processData: false,
 success: function(response){
   $('#progressBar').text('');
   if(response == "ERROR_FIELD_NULL")
   {
            // Remove CSS Class
            RemoveClassNavigasiMenu();
            ErrorEmptyFieldNavigasiMenu();
            $body.removeClass("loading");
         }
         else if(response == "ERROR_COLOR_FORMAT")
         {
           // Remove CSS Class
           RemoveClassNavigasiMenu(); 
           ErrorColorFormatNavigasiMenu();
           $body.removeClass("loading");
        }
        else if (response == "success")
        {  

         alert("Sukses ubah data navigasi '"+navigasi_menu_name+"'");

            // close the pop up
            $("#update_modal_navigasiMenu").modal("hide");
            
            // Remove CSS Class
            RemoveClassNavigasiMenu('');

            // read records again;
            readRecordsNavigasiMenu();

            // clear fields from the popup
            clearRecordsNavigasiMenu('');
            $body.removeClass("loading");
         }
         else
         {
            alert("Gagal ubah data navigasi '"+navigasi_menu_name+"'");
            $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
     }
     
  });
}

function sortNavigasiMenu(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("navigasiMenuTable");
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

