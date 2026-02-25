var base_url_formSeminarDanKonser = "../function/admin/pendaftaran/seminar-dan-konser/";

var btnIdxAdd = 0;
var btnIdxUpdate = 0;


function readRecordsFormSeminarDanKonser() {
   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_formSeminarDanKonser + "readFormSeminarDanKonserRecords.php", {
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


function ChangeFormSeminarStatus(id, stat)
{
   var status = stat.value;
   var keyword = $('#formSeminarDanKonserSearch').val();
   var selectedClm = $('#formSeminarDanKonserFilter').val();
   var dataCount = $('#formSeminarDanKonserDataCount').val();
   var color = $('option:selected', $(stat)).attr('formSeminar_status_color');
   var conf = confirm("Anda yakin ingin mengubah status Form Seminar dan Konser ini?");
   revenueId = revenue_id_global;

    $body = $("body");
    $body.addClass("loading");

   if (conf == true) 
   {
      $.post(base_url_formSeminarDanKonser + "updateFormSeminarDanKonserStatus.php", {
         id: id,
         status: status
      },
      function (data, status) {
         readRecordsFormSeminarDanKonser();
         alert("Sukses mengubah data status Form Seminar dan Konser!");
   

            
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
function ViewDataFormSeminarDanKonser(id) {
   $.post("../modal/admin/pendaftaran/modalFormSeminar.php", {
      id:id

   },
   function (data, status) {
      $("#active_modals").html(data);

      $body = $("body");
      $body.addClass("loading");

      $.post(base_url_formSeminarDanKonser + "readFormSeminarDanKonserDetails.php",
      {
         id:id
      },
      function (data, status) {
         // Parse json data
         var formSeminar = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formSeminar.form_seminar_id) ? $("#view_formSeminar_id").text(formSeminar.form_seminar_id)  :  $("#view_formSeminar_name").text("-");
         (formSeminar.tanggal_registrasi) ? $("#view_formSeminar_date").text(formSeminar.tanggal_registrasi)  :  $("#view_formSeminar_date").text("-");
         (formSeminar.payment_status) ? $("#view_formSeminar_status").text(formSeminar.payment_status)  :  $("#view_formSeminar_status").text("-");

         (formSeminar.form_seminar_category) ? $("#view_formSeminar_category").text(formSeminar.side_menu_name)  :  $("#view_formSeminar_category").text("-");
         (formSeminar.form_seminar_category_seminar) ? $("#view_formSeminar_category_seminar").text(formSeminar.seminar_dan_konser_title)  :  $("#view_formSeminar_category_seminar").text("-");

         (formSeminar.nama) ? $("#view_formSeminar_name").text(formSeminar.nama)  :  $("#view_formSeminar_name").text("-");
         (formSeminar.email) ? $("#view_formSeminar_email").text(formSeminar.email)  :  $("#view_formSeminar_email").text("-");
         (formSeminar.no_telp) ? $("#view_formSeminar_phone").text(formSeminar.no_telp)  :  $("#view_formSeminar_phone").text("-");
         $body.removeClass("loading");
      });   
      
   //  Open modal popup
   $("#view_modal_formSeminar").modal("show");

})
.fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function DeleteFormSeminarDanKonser(id) {

  $body = $("body");
  $body.addClass("loading");

  var conf = confirm("Anda yakin ingin menghapus record data form ini?");
  if (conf == true) {
    $.post(base_url_formSeminarDanKonser + "deleteFormSeminarDanKonser.php", {
     id: id
   },
   function (data, status) {
         // if(data == "success")
         // {
          $body.removeClass("loading");
          alert("Sukses menghapus data!");
                  readRecordsFormSeminarDanKonser();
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