var base_url_formDiploma = "../function/admin/pendaftaran/sertifikasi/form-diploma/";

var btnIdxAdd = 0;
var btnIdxUpdate = 0;


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#formDiplomaSearch').keyup(function(e){
    if(e.keyCode == 13)
    {
     $(this).trigger("enterKey");
   }
 });
   $('#formDiplomaSearch').bind("enterKey",function(e){
    revenueId = revenue_id_global;
    var keyword = $('#formDiplomaSearch').val();
    var selectedClm = $('#formDiplomaFilter').val();
    var dataCount = $('#formDiplomaDataCount').val();

    $.get(base_url_formDiploma + "readFormDiplomaRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount:dataCount

   },function(data){
     $('.records_content').html(data);
     $('#formDiplomaFilter').val(selectedClm);
     $('#formDiplomaDataCount').val(dataCount);
   });
  });

   $('#formDiplomaFilter').change(function()
   {
    revenueId = revenue_id_global;
    var keyword = $('#formDiplomaSearch').val();
    var selectedClm = $('#formDiplomaFilter').val();
    var dataCount = $('#formDiplomaDataCount').val();

    $.get(base_url_formDiploma + "readFormDiplomaRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount:dataCount

   },function(data){
     $('.records_content').html(data);
     $('#formDiplomaFilter').val(selectedClm);
     $('#formDiplomaDataCount').val(dataCount);
   });

  });

   $('#formDiplomaDataCount').change(function()
   {
    revenueId = revenue_id_global;
    var keyword = $('#formDiplomaSearch').val();
    var selectedClm = $('#formDiplomaFilter').val();
    var dataCount = $('#formDiplomaDataCount').val();

    $.get(base_url_formDiploma + "readFormDiplomaRecords.php",{
     keyword: keyword,
     dataCount: dataCount,
     revenueId: revenueId,
     dataCount:dataCount

   },function(data){
    $('.records_content').html(data);
    $('#formDiplomaFilter').val(selectedClm);
    $('#formDiplomaDataCount').val(dataCount);
  });

  });

   

 });

function RupiahConvert(bilangan)
{
  var reverse = bilangan.toString().split('').reverse().join(''),
  rupiah   = reverse.match(/\d{1,3}/g);
  rupiah   = rupiah.join('.').split('').reverse().join('');
  rupiah = "IDR " + rupiah + ",00";
  return rupiah;
}

function ChangeFormDiplomaStatus(id, stat)
{

 var status = stat.value;
 var keyword = $('#formDiplomaSearch').val();
 var selectedClm = $('#formDiplomaFilter').val();
 var dataCount = $('#formDiplomaDataCount').val();
 var color = $('option:selected', $(stat)).attr('formDiploma_status_color');
 var conf = confirm("Anda yakin ingin mengubah status Form Diploma ini?");
 revenueId = revenue_id_global;

 if (conf == true) 
 {
  $.post(base_url_formDiploma + "updateFormDiplomaStatus.php", {
   id: id,
   status: status
 },
 function (data, status) {
   alert("Sukses mengubah data status Form Diploma!");
   $.get(base_url_formDiploma + "readFormDiplomaRecords.php",{
    keyword: keyword,
    selectedClm: selectedClm,
    revenueId: revenueId,
    dataCount:dataCount

  },function(data){
    $('.records_content').html(data);
    $('#formDiplomaFilter').val(selectedClm);
    $('#formDiplomaDataCount').val(dataCount);
  });
 });
}
}


function readRecordsFormDiploma(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 if(dataCount)
  var dataCount = $('#formDiplomaDataCount').val();
else
  var dataCount = 5;
$.get(base_url_formDiploma + "readFormDiplomaRecords.php", {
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
  $('#formDiplomaDataCount').val(dataCount);
  $body.removeClass("loading");
}
);

}



// View data by id
function ViewDataFormDiploma(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDiploma.php", {
   },
   function (data, status) {
    $("#active_modals").html(data);
    $('#view_candidates_formDiploma').remove();

    $("#view_formDiploma_id").text(id);

    $.post(base_url_formDiploma + "readFormDiplomaDetails.php",
    {
     id:id
   },
   function (data, status) {
         // Parse json data
         var formDiploma = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formDiploma[0].exam_type) ? $("#view_formDiploma_exam_type").text(formDiploma[0].exam_type)  :  $("#view_formDiploma_exam_type").text("-");
         (formDiploma[0].form_submitted_time) ? $("#view_formDiploma_submitted_time").text(formDiploma[0].form_submitted_time)  :  $("#view_formDiploma_submitted_time").text("-");
         (formDiploma[0].genre_name) ? $("#view_formDiploma_genre_form").text(formDiploma[0].genre_name)  :  $("#view_formDiploma_genre_form").text("-");
         (formDiploma[0].payment_status) ? $("#view_formDiploma_payment_status").text(formDiploma[0].payment_status)  :  $("#view_formDiploma_payment_status").text("-");

         // APPLICANT DETAIL
         (formDiploma[0].applicant_name) ? $("#view_formDiploma_applicant_name").text(formDiploma[0].applicant_name)  :  $("#view_formDiploma_applicant_name").text("-");
         (formDiploma[0].applicant_address) ? $("#view_formDiploma_applicant_address").text(formDiploma[0].applicant_address)  :  $("#view_formDiploma_applicant_address").text("-");
         (formDiploma[0].applicant_postal_code) ? $("#view_formDiploma_applicant_postcode").text(formDiploma[0].applicant_postal_code)  :  $("#view_formDiploma_applicant_postcode").text("-");
         (formDiploma[0].applicant_phone) ? $("#view_formDiploma_applicant_phone").text(formDiploma[0].applicant_phone)  :  $("#view_formDiploma_applicant_phone").text("-");
         (formDiploma[0].applicant_country) ? $("#view_formDiploma_applicant_country").text(formDiploma[0].applicant_country)  :  $("#view_formDiploma_applicant_country").text("-");
         (formDiploma[0].applicant_city) ? $("#view_formDiploma_applicant_city").text(formDiploma[0].applicant_city)  :  $("#view_formDiploma_applicant_city").text("-");
         (formDiploma[0].applicant_region) ? $("#view_formDiploma_applicant_region").text(formDiploma[0].applicant_region)  :  $("#view_formDiploma_applicant_region").text("-");
         (formDiploma[0].applicant_email) ? $("#view_formDiploma_applicant_email").text(formDiploma[0].applicant_email)  :  $("#view_formDiploma_applicant_email").text("-");
         (formDiploma[0].first_time_status) ? $("#view_formDiploma_first_time_status").text(formDiploma[0].first_time_status)  :  $("#view_formDiploma_first_time_status").text("-");
         (formDiploma[0].exam_centre_name) ? $("#view_formDiploma_centre_name").text(formDiploma[0].exam_centre_name)  :  $("#view_formDiploma_centre_name").text("-");
         (formDiploma[0].show_exam_centre_name_status) ? $("#view_formDiploma_show_exam_centre_name_status").text(formDiploma[0].show_exam_centre_name_status)  :  $("#view_formDiploma_show_exam_centre_name_status").text("-");

         // CANDIDATE DETAIL
         (formDiploma[0].candidate_first_name) ? $("#view_formDiploma_candidate_first_name").text(formDiploma[0].candidate_first_name)  :  $("#view_formDiploma_candidate_first_name").text("-");
         (formDiploma[0].candidate_middle_name) ? $("#view_formDiploma_candidate_middle_name").text(formDiploma[0].candidate_middle_name)  :  $("#view_formDiploma_candidate_middle_name").text("-");
         (formDiploma[0].candidate_last_name) ? $("#view_formDiploma_candidate_last_name").text(formDiploma[0].candidate_last_name)  :  $("#view_formDiploma_candidate_last_name").text("-");
         (formDiploma[0].candidate_birthdate) ? $("#view_formDiploma_candidate_birthdate").text(formDiploma[0].candidate_birthdate)  :  $("#view_formDiploma_candidate_birthdate").text("-");
         (formDiploma[0].candidate_gender) ? $("#view_formDiploma_candidate_gender").text(formDiploma[0].candidate_gender)  :  $("#view_formDiploma_candidate_gender").text("-");
         (formDiploma[0].candidate_email) ? $("#view_formDiploma_candidate_email").text(formDiploma[0].candidate_email)  :  $("#view_formDiploma_candidate_email").text("-");
         (formDiploma[0].candidate_permit) ? $("#view_formDiploma_candidate_permit").text(formDiploma[0].candidate_permit)  :  $("#view_formDiploma_candidate_permit").text("-");

         // UJIAN DIPLOMA YANG DIINGINKAN
         var diploma_exam_detail;
         (formDiploma[0].diploma_exam) ? diploma_exam_detail = formDiploma[0].diploma_exam :  diploma_exam_detail = "-";
         diploma_exam_detail = diploma_exam_detail.concat(" : ");
         (formDiploma[0].diploma_exam_choose) ? diploma_exam_detail = diploma_exam_detail.concat(formDiploma[0].diploma_exam_choose)  :  diploma_exam_detail.concat("-");
         $("#view_formDiploma_diploma_exam").text(diploma_exam_detail);
         (formDiploma[0].candidate_subject) ? $("#view_formDiploma_candidate_subject").text(formDiploma[0].candidate_subject)  :  $("#view_formDiploma_candidate_subject").text("-");
         (formDiploma[0].candidate_price) ? $("#view_formDiploma_candidate_price").text(formDiploma[0].candidate_price)  :  $("#view_formDiploma_candidate_price").text("-");

         // TENTANG UJIAN
         (formDiploma[0].exam_location) ? $("#view_formDiploma_exam_location").text(formDiploma[0].exam_location)  :  $("#view_formDiploma_exam_location").text("-");
         (formDiploma[0].preferred_date) ? $("#view_formDiploma_preferred_date").text(formDiploma[0].preferred_date)  :  $("#view_formDiploma_preferred_date").text("-");
         (formDiploma[0].agreement) ? $("#view_formDiploma_agreement").text(formDiploma[0].agreement)  :  $("#view_formDiploma_agreement").text("-");


         // SPECIAL NEED CANDIDATE
         (formDiploma[0].special_need_candidate_first_name) ? $("#view_formDiploma_special_need_candidate_first_name").text(formDiploma[0].special_need_candidate_first_name)  :  $("#view_formDiploma_special_need_candidate_first_name").text("-");
         (formDiploma[0].special_need_candidate_middle_name) ? $("#view_formDiploma_special_need_candidate_middle_name").text(formDiploma[0].special_need_candidate_middle_name)  :  $("#view_formDiploma_special_need_candidate_middle_name").text("-");
         (formDiploma[0].special_need_candidate_last_name) ? $("#view_formDiploma_special_need_candidate_last_name").text(formDiploma[0].special_need_candidate_last_name)  :  $("#view_formDiploma_special_need_candidate_last_name").text("-");

         (formDiploma[0].special_need_info) ? $("#view_formDiploma_special_need_info").text(formDiploma[0].special_need_info)  :  $("#view_formDiploma_special_need_info").text("-");
         (formDiploma[0].special_need_requirement) ? $("#view_formDiploma_special_need_requirement").text(formDiploma[0].special_need_requirement)  :  $("#view_formDiploma_special_need_requirement").text("-");
         
         $('#view_candidate_list_formDiploma') .append("<div id='view_candidates_formDiploma'></div>");
         $('#view_candidates_formDiploma') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formDiploma_uploaded_form_url'><label name='view_formDiploma_uploaded_form' id='view_formDiploma_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");
         (formDiploma[0].uploaded_form) ? $("#view_formDiploma_uploaded_form").text(formDiploma[0].uploaded_form) && $("#view_formDiploma_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formDiploma[0].uploaded_form)  :  $("#view_formDiploma_uploaded_form").text("-") && $("#view_formDiploma_uploaded_form_url").attr("href", "#");
         
         $body.removeClass("loading");
       }); 
//  Open modal popup
$("#view_modal_formDiploma").modal("show");
});   

}

function ViewDataFormDiplomaReceipt(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDiploma.php", {
   },
   function (data, status) {
     $("#active_modals").html(data);
     $('#view_candidates_formDiploma_receipt').remove();
     $.post(base_url_formDiploma + "readFormDiplomaDetails.php",
     {
       id:id
     },
     function (data, status) {
         // Parse json data
         var formDiploma = JSON.parse(data);
         $("#view_formDiploma_id_receipt").text(id);
         // Adding existing values to the modal popup fields
         


         (formDiploma[0].form_submitted_time) ? $("#view_formDiploma_submitted_time_receipt").text(formDiploma[0].form_submitted_time)  :  $("#view_formDiploma_submitted_time_receipt").text("-");
         (formDiploma[0].genre_name) ? $("#view_formDiploma_genre_form_receipt").text(formDiploma[0].genre_name)  :  $("#view_formDiploma_genre_form_receipt").text("-");   
         (formDiploma[0].subtotal) ? $("#view_formDiploma_subtotal_receipt").text(RupiahConvert(formDiploma[0].subtotal))  :  $("#view_formDiploma_subtotal_receipt").text("-");  
         (formDiploma[0].uploaded_payment_proof) ? $("#view_formDiploma_payment_proof_receipt").text(formDiploma[0].uploaded_payment_proof) && $("#view_formDiploma_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formDiploma[0].uploaded_payment_proof)  :  $("#view_formDiploma_payment_proof_receipt").text("-") && $("#view_formDiploma_payment_proof_receipt_url").attr("href", "#");

         var diploma_exam_detail;
         (formDiploma[0].diploma_exam) ? diploma_exam_detail = formDiploma[0].diploma_exam :  diploma_exam_detail = "-";
         diploma_exam_detail = diploma_exam_detail.concat(" : ");
         (formDiploma[0].diploma_exam_choose) ? diploma_exam_detail = diploma_exam_detail.concat(formDiploma[0].diploma_exam_choose)  :  diploma_exam_detail.concat("-");
         $("#view_formDiploma_candidate_grade_receipt").text(diploma_exam_detail);
         (formDiploma[0].candidate_price_round) ? $("#view_formDiploma_candidate_price_receipt").text(RupiahConvert(formDiploma[0].candidate_price_round))  :  $("#view_formDiploma_candidate_price_receipt").text("-");  
         (formDiploma[0].administration_fee_round) ? $("#view_formDiploma_candidate_admin_fee_receipt").text(RupiahConvert(formDiploma[0].administration_fee))  :  $("#view_formDiploma_candidate_admin_fee_receipt").text("-");               
         (formDiploma[0].subtotal) ? $("#view_formDiploma_transaction_subtotal_receipt").text(RupiahConvert(formDiploma[0].subtotal)) && $("#view_formDiploma_order_subtotal_receipt").text(RupiahConvert(formDiploma[0].subtotal))  :  $("#view_formDiploma_transaction_subtotal_receipt").text("-") && $("#view_formDiploma_order_subtotal_receipt").text("-");  

         /* DONWLOAD BUTTON */
         var urlFormDiplomaPDF = '../function/admin/pendaftaran/sertifikasi/form-diploma/getFormDiplomaReceiptPDF.php?id_pendaftaran=' + id +'';

         $("#btn_formDiploma_download_pdf").attr("href", urlFormDiplomaPDF);

         $body.removeClass("loading");
       })
     .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 
      //  Open modal popup
      $("#view_modal_formDiploma_receipt").modal("show");
    })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });   

 }


 function DeleteFormDiploma(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus record data form ini?");
   if (conf == true) {
    // DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_diploma", "form_diploma_id");
    DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_diploma", "form_diploma_id");
    $.post(base_url_formDiploma + "deleteFormDiploma.php", {
     id: id
   },
   function (data, status) {
         // if(data == "success")
         // {
          $body.removeClass("loading");
          alert("Sukses menghapus data!");
                  // reload formDiploma by using readRecords();
                  readRecordsFormDiploma();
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




function sortFormDiploma(n) {
  var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
  table = document.getElementById("formDiplomaTable");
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

