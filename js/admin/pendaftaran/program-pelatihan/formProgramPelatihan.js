var base_url_formProgramPelatihan = "../function/admin/pendaftaran/program-pelatihan/";

var btnIdxAdd = 0;
var btnIdxUpdate = 0;


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#formProgramPelatihanSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });
   $('#formProgramPelatihanSearch').bind("enterKey",function(e){
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#formProgramPelatihanSearch').val();
      var selectedClm = $('#formProgramPelatihanFilter').val();
      var dataCount = $('#formProgramPelatihanDataCount').val();

      $.get(base_url_formProgramPelatihan + "readFormProgramPelatihanRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount:dataCount

      },function(data){
         $('.records_content').html(data);
         $('#formProgramPelatihanFilter').val(selectedClm);
         $('#formProgramPelatihanDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   $('#formProgramPelatihanFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#formProgramPelatihanSearch').val();
      var selectedClm = $('#formProgramPelatihanFilter').val();
      var dataCount = $('#formProgramPelatihanDataCount').val();

      $.get(base_url_formProgramPelatihan + "readFormProgramPelatihanRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount:dataCount

      },function(data){
         $('.records_content').html(data);
         $('#formProgramPelatihanFilter').val(selectedClm);
         $('#formProgramPelatihanDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });

   $('#formProgramPelatihanDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#formProgramPelatihanSearch').val();
      var selectedClm = $('#formProgramPelatihanFilter').val();
      var dataCount = $('#formProgramPelatihanDataCount').val();

      $.get(base_url_formProgramPelatihan + "readFormProgramPelatihanRecords.php",{
          keyword: keyword,
         dataCount: dataCount,
         revenueId: revenueId,
         dataCount:dataCount

      },function(data){
         $('.records_content').html(data);
         $('#formProgramPelatihanFilter').val(selectedClm);
         $('#formProgramPelatihanDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });
});


function readRecordsFormProgramPelatihan(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");
   if(dataCount)
      var dataCount = $('#formProgramPelatihanDataCount').val();
   else
      var dataCount = 5;
   $.get(base_url_formProgramPelatihan + "readFormProgramPelatihanRecords.php", {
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
      $('#formProgramPelatihanDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}


function ChangeFormProgramPelatihanStatus(id, stat)
{
   var status = stat.value;
   var keyword = $('#formProgramPelatihanSearch').val();
   var selectedClm = $('#formProgramPelatihanFilter').val();
   var dataCount = $('#formProgramPelatihanDataCount').val();
   var color = $('option:selected', $(stat)).attr('formProgramPelatihan_status_color');
   var conf = confirm("Anda yakin ingin mengubah status Form Program Pelatihan ini?");
   revenueId = revenue_id_global;
   
    $body = $("body");
    $body.addClass("loading");

   if (conf == true) 
   {
      $.post(base_url_formProgramPelatihan + "updateFormProgramPelatihanStatus.php", {
         id: id,
         status: status
      },
      function (data, status) {
         readRecordsFormProgramPelatihan();
         alert("Sukses mengubah data status Form Program Pelatihan!");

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

   // else
   // {
   //    readRecordsFormProgramPelatihan();
   // }
   // $('#formProgramPelatihanFilter').val(selectedClm);
   // $('#formProgramPelatihanDataCount').val(dataCount);
}

// View data by id``
function ViewDataFormProgramPelatihan(id, category) {

   $.post("../modal/admin/pendaftaran/modalFormProgramPelatihan.php", {
      category:category

   },
   function (data, status) {
      $("#active_modals").html(data);

      $body = $("body");
      $body.addClass("loading");

      $.post(base_url_formProgramPelatihan + "readFormProgramPelatihanDetails.php",
      {
         id:id
      },
      function (data, status) {
         // Parse json data
         var formProgramPelatihan = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (formProgramPelatihan.form_pelatihan_id) ? $("#view_formProgramPelatihan_id").text(formProgramPelatihan.form_pelatihan_id)  :  $("#view_formProgramPelatihan_name").text("-");
         (formProgramPelatihan.tanggal_registrasi) ? $("#view_formProgramPelatihan_date").text(formProgramPelatihan.tanggal_registrasi)  :  $("#view_formProgramPelatihan_date").text("-");
         (formProgramPelatihan.payment_status) ? $("#view_formProgramPelatihan_status").text(formProgramPelatihan.payment_status)  :  $("#view_formProgramPelatihan_status").text("-");

         (formProgramPelatihan.layanan) ? $("#view_formProgramPelatihan_layanan").text(formProgramPelatihan.nama_layanan)  :  $("#view_formProgramPelatihan_layanan").text("-");
         (formProgramPelatihan.genre) ? $("#view_formProgramPelatihan_genre").text(formProgramPelatihan.genre_name)  :  $("#view_formProgramPelatihan_genre").text("-");
         (formProgramPelatihan.instrument) ? $("#view_formProgramPelatihan_instrument").text(formProgramPelatihan.instrument_name)  :  $("#view_formProgramPelatihan_instrument").text("-");
         (formProgramPelatihan.grade) ? $("#view_formProgramPelatihan_grade").text(formProgramPelatihan.exam_name)  :  $("#view_formProgramPelatihan_grade").text("-");

         (formProgramPelatihan.form_pelatihan_category) ? $("#view_formProgramPelatihan_category").text(formProgramPelatihan.side_menu_name)  :  $("#view_formProgramPelatihan_category").text("-");

         (formProgramPelatihan.nama) ? $("#view_formProgramPelatihan_name").text(formProgramPelatihan.nama)  :  $("#view_formProgramPelatihan_name").text("-");
         (formProgramPelatihan.email) ? $("#view_formProgramPelatihan_email").text(formProgramPelatihan.email)  :  $("#view_formProgramPelatihan_email").text("-");
         (formProgramPelatihan.no_telp) ? $("#view_formProgramPelatihan_phone").text(formProgramPelatihan.no_telp)  :  $("#view_formProgramPelatihan_phone").text("-");
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
      
   //  Open modal popup
   $("#view_modal_formProgramPelatihan").modal("show");

})
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function DeleteFormProgramPelatihan(id) {

  $body = $("body");
  $body.addClass("loading");

  var conf = confirm("Anda yakin ingin menghapus record data form ini?");
  if (conf == true) {
    $.post(base_url_formProgramPelatihan + "deleteFormProgramPelatihan.php", {
     id: id
   },
   function (data, status) {
         // if(data == "success")
         // {
          $body.removeClass("loading");
          alert("Sukses menghapus data!");
                  readRecordsFormProgramPelatihan();
           // }
           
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


function sortFormProgramPelatihan(n) {
  var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
  table = document.getElementById("formProgramPelatihanTable");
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

