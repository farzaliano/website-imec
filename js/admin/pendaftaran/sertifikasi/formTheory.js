var base_url_formTheory = "../function/admin/pendaftaran/sertifikasi/form-theory/";

var btnIdxAdd = 0;
var btnIdxUpdate = 0;


function GetFormTheoryReceiptPDF()
{
  var url = '../function/admin/pendaftaran/sertifikasi/form-theory/getFormTheoryReceiptPDF.php?id_pendaftaran=' + $('#view_formTheory_id_receipt').text() +'';
  window.location.href = url;

}

function readRecordsFormTheory() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  $.get(base_url_formTheory + "readFormTheoryRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

}

function clearRecordsFormTheory()
{
  $('#candidates_formTheory').remove();
 $('#view_candidates_formTheory').remove();
 $('#update_candidates_formTheory').remove();

 document.getElementById("modalFormViewFormTheory").reset();
 document.getElementById("modalFormUpdateFormTheory").reset();



 btnIdxAdd = 0;
 btnIdxUpdate = 0;

}

function validateEmail(email) {
  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(email);
}

function RemoveClassFormTheory() 
{
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  $('#update_formTheory_candidate_applicant_email'+ i +'').removeClass('errorValidation');
  $('#update_formTheory_candidate_applicant_name'+ i +'').removeClass('errorValidation');
  $('#update_formTheory_candidate_first_name'+ i +'').removeClass('errorValidation');
}


$('#update_formTheory_total_fees').removeClass('errorValidation');
$('#update_formTheory_unavailable_date').removeClass('errorValidation');
$('#update_formTheory_centre_name').removeClass('errorValidation');
$('#update_formTheory_applicant_email').removeClass('errorValidation');
$('#update_formTheory_applicant_phone_evening').removeClass('errorValidation');
$('#update_formTheory_applicant_phone_day').removeClass('errorValidation');
$('#update_formTheory_applicant_postcode').removeClass('errorValidation');
$('#update_formTheory_applicant_address').removeClass('errorValidation');
$('#update_formTheory_applicant_name').removeClass('errorValidation');

}

function ErrorDateFormatFormTheory() {


 /*DETAIL CANDIDATE*/
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  if($('#update_formTheory_candidate_id'+ i +'').length)
  {
   if($('#update_formTheory_candidate_date_of_birth'+ i +'').val() > getCurrentDate())
   {
    $('#update_formTheory_candidate_date_of_birth'+ i +'').addClass('errorValidation');
    $('#update_formTheory_candidate_date_of_birth'+ i +'').focus();
  }
}
}
alert("Harap masukkan format tanggal yang benar!");
}



function ErrorEmailFormatFormTheory() {




 /*DETAIL CANDIDATE*/
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  if($('#update_formTheory_candidate_id'+ i +'').length)

  {
   if (!validateEmail($('#update_formTheory_candidate_applicant_email'+ i +'').val()))
   {
    $('#update_formTheory_candidate_applicant_email'+ i +'').addClass('errorValidation');
    $('#update_formTheory_candidate_applicant_email'+ i +'').focus();
  }
}
}

if (!validateEmail($('#update_formTheory_applicant_email').val())) 
{
  $('#update_formTheory_applicant_email').addClass('errorValidation');
  $('#update_formTheory_applicant_email').focus();
}
alert("Harap masukkan format email yang benar!");
}


 //ERROR VALIDATION
 function ErrorEmptyFieldFormTheory() {


   /*DETAIL CANDIDATE*/
   for(var i = btnIdxUpdate; i>=0;i--)
   {
    if($('#update_formTheory_candidate_id'+ i +'').length)
    {
     if($('#update_formTheory_candidate_applicant_email'+ i +'').val() == "")
     {
      $('#update_formTheory_candidate_applicant_email'+ i +'').addClass('errorValidation');
      $('#update_formTheory_candidate_applicant_email'+ i +'').focus();
    }
    if($('#update_formTheory_candidate_applicant_name'+ i +'').val() == "")
    {
      $('#update_formTheory_candidate_applicant_name'+ i +'').addClass('errorValidation');
      $('#update_formTheory_candidate_applicant_name'+ i +'').focus();
    }
    if($('#update_formTheory_candidate_first_name'+ i +'').val() == "")
    {
      $('#update_formTheory_candidate_first_name'+ i +'').addClass('errorValidation');
      $('#update_formTheory_candidate_first_name'+ i +'').focus();
    }
  }
}

if($('#update_formTheory_total_fees').val() == "")
{
  $('#update_formTheory_total_fees').addClass('errorValidation');
  $('#update_formTheory_total_fees').focus();
}
if($('#update_formTheory_unavailable_date').val() == "")
{
  $('#update_formTheory_unavailable_date').addClass('errorValidation');
  $('#update_formTheory_unavailable_date').focus();
}
if($('#update_formTheory_centre_name').val() == "")
{
  $('#update_formTheory_centre_name').addClass('errorValidation');
  $('#update_formTheory_centre_name').focus();
}
if($('#update_formTheory_applicant_email').val() == "")
{
  $('#update_formTheory_applicant_email').addClass('errorValidation');
  $('#update_formTheory_applicant_email').focus();
}
if($('#update_formTheory_applicant_phone_evening').val() == "")
{
  $('#update_formTheory_applicant_phone_evening').addClass('errorValidation');
  $('#update_formTheory_applicant_phone_evening').focus();
}
if($('#update_formTheory_applicant_phone_day').val() == "")
{
  $('#update_formTheory_applicant_phone_day').addClass('errorValidation');
  $('#update_formTheory_applicant_phone_day').focus();
}
if($('#update_formTheory_applicant_postcode').val() == "")
{
  $('#update_formTheory_applicant_postcode').addClass('errorValidation');
  $('#update_formTheory_applicant_postcode').focus();
}
if($('#update_formTheory_applicant_address').val() == "")
{
  $('#update_formTheory_applicant_address').addClass('errorValidation');
  $('#update_formTheory_applicant_address').focus();
}
if($('#update_formTheory_applicant_name').val() == "")
{
  $('#update_formTheory_applicant_name').addClass('errorValidation');
  $('#update_formTheory_applicant_name').focus();
}

alert("Harap isi field yang ditandai !");

}

function ViewDataFormTheory(id) {

    // Fungsi internal untuk mencegah XSS
    function escapeHtml(text) {
        return text ? String(text).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[m]) : "-";
    }

    $body = $("body");
    $body.addClass("loading");

    // 1. Load Modal Template Theory
    $.post("../modal/admin/pendaftaran/sertifikasi/modalFormTheory.php", {}, function (data, status) {
        $("#active_modals").html(data);
        $("#view_formTheory_id").text(id);

        // 2. Ambil Detail Data Theory
        $.post(base_url_formTheory + "readFormTheoryDetails.php", { id: id }, function (data, status) {
            
            var formTheory = JSON.parse(data);
            var master = formTheory[0]; // Data utama (Master Theory) ada di index 0

            // FILL MASTER DATA (Applicant & Exam Info)
            (master.form_submitted_time) ? $("#view_formTheory_submitted_time").text(master.form_submitted_time) : $("#view_formTheory_submitted_time").text("-");
            (master.genre_name) ? $("#view_formTheory_genre_form").text(master.genre_name) : $("#view_formTheory_genre_form").text("-");
            (master.payment_status) ? $("#view_formTheory_payment_status").text(master.payment_status) : $("#view_formTheory_payment_status").text("-");

            (master.applicant_name) ? $("#view_formTheory_applicant_name").text(master.applicant_name) : $("#view_formTheory_applicant_name").text("-");
            (master.applicant_address) ? $("#view_formTheory_applicant_address").text(master.applicant_address) : $("#view_formTheory_applicant_address").text("-");
            (master.applicant_postal_code) ? $("#view_formTheory_applicant_postcode").text(master.applicant_postal_code) : $("#view_formTheory_applicant_postcode").text("-");
            (master.applicant_phone) ? $("#view_formTheory_applicant_phone").text(master.applicant_phone) : $("#view_formTheory_applicant_phone").text("-");
            (master.applicant_country) ? $("#view_formTheory_applicant_country").text(master.applicant_country) : $("#view_formTheory_applicant_country").text("-");
            (master.applicant_city) ? $("#view_formTheory_applicant_city").text(master.applicant_city) : $("#view_formTheory_applicant_city").text("-");
            (master.applicant_region) ? $("#view_formTheory_applicant_region").text(master.applicant_region) : $("#view_formTheory_applicant_region").text("-");
            (master.applicant_email) ? $("#view_formTheory_applicant_email").text(master.applicant_email) : $("#view_formTheory_applicant_email").text("-");
            (master.first_time_status) ? $("#view_formTheory_first_time_status").text(master.first_time_status) : $("#view_formTheory_first_time_status").text("-");
            (master.exam_centre_name) ? $("#view_formTheory_centre_name").text(master.exam_centre_name) : $("#view_formTheory_centre_name").text("-");
            (master.show_exam_centre_name_status) ? $("#view_formTheory_show_exam_centre_name_status").text(master.show_exam_centre_name_status) : $("#view_formTheory_show_exam_centre_name_status").text("-");

            (master.exam_location) ? $("#view_formTheory_exam_location").text(master.exam_location) : $("#view_formTheory_exam_location").text("-");
            (master.agreement) ? $("#view_formTheory_agreement").text(master.agreement) : $("#view_formTheory_agreement").text("-");
            (master.preferred_date) ? $("#view_formTheory_preferred_date").text(master.preferred_date) : $("#view_formTheory_preferred_date").text("-");

            (master.teacher_name) ? $("#view_formTheory_teacher_name").text(master.teacher_name) : $("#view_formTheory_teacher_name").text("-");
            (master.teacher_qualification) ? $("#view_formTheory_teacher_qualification").text(master.teacher_qualification) : $("#view_formTheory_teacher_qualification").text("-");
            (master.school_name) ? $("#view_formTheory_school_name").text(master.school_name) : $("#view_formTheory_school_name").text("-");

            (master.total_fees) ? $("#view_formTheory_total_fees").text(RupiahConvert(master.total_fees)) : $("#view_formTheory_total_fees").text("-");
            (master.agreement_date) ? $("#view_formTheory_agreement_date").text(master.agreement_date) : $("#view_formTheory_agreement_date").text("-");

            (master.special_need_candidate_first_name) ? $("#view_formTheory_special_need_candidate_first_name").text(master.special_need_candidate_first_name) : $("#view_formTheory_special_need_candidate_first_name").text("-");
            (master.special_need_candidate_middle_name) ? $("#view_formTheory_special_need_candidate_middle_name").text(master.special_need_candidate_middle_name) : $("#view_formTheory_special_need_candidate_middle_name").text("-");
            (master.special_need_candidate_last_name) ? $("#view_formTheory_special_need_candidate_last_name").text(master.special_need_candidate_last_name) : $("#view_formTheory_special_need_candidate_last_name").text("-");
            (master.special_need_info) ? $("#view_formTheory_special_need_info").text(master.special_need_info) : $("#view_formTheory_special_need_info").text("-");
            (master.special_need_requirement) ? $("#view_formTheory_special_need_requirement").text(master.special_need_requirement) : $("#view_formTheory_special_need_requirement").text("-");

            // 3. CANDIDATE LIST LOGIC
            var candidateContainer = $('#view_candidate_list_formTheory');
            candidateContainer.html(''); 

            var candidates = formTheory.candidates || []; 
            
            // Re-build list dari index formTheory[1...n] jika format candidates belum ada
            if (candidates.length === 0 && formTheory.candidate_count > 0) {
                for (var i = 1; i <= formTheory.candidate_count; i++) {
                    if (formTheory[i]) listToDraw.push(formTheory[i]);
                }
            } else {
                var listToDraw = candidates;
            }

            if (listToDraw.length > 0) {
                listToDraw.forEach((cand, index) => {
                    var no = index + 1;
                    var htmlList = `
                        <div class="candidate-section mb-4 p-3" style="border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                            <label class="font-weight-bold text-success">KANDIDAT ${no} :</label>
                            
                            <div class="form-group">
                                <small>ID Pendaftaran Kandidat:</small>
                                <div class="form-control bg-light">${escapeHtml(cand.form_theory_candidate_id)}</div>
                            </div>

                            <div class="row">
                                <div class="col-md-4"><small>Nama Depan</small><div class="form-control bg-light">${escapeHtml(cand.candidate_first_name)}</div></div>
                                <div class="col-md-4"><small>Nama Tengah</small><div class="form-control bg-light">${escapeHtml(cand.candidate_middle_name)}</div></div>
                                <div class="col-md-4"><small>Nama Belakang</small><div class="form-control bg-light">${escapeHtml(cand.candidate_last_name)}</div></div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-4"><small>Tgl Lahir</small><div class="form-control bg-light">${escapeHtml(cand.candidate_birthdate)}</div></div>
                                <div class="col-md-4"><small>Jenis Kelamin</small><div class="form-control bg-light">${escapeHtml(cand.candidate_gender)}</div></div>
                                <div class="col-md-4"><small>Email</small><div class="form-control bg-light">${escapeHtml(cand.candidate_email)}</div></div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <small>Grade & Price</small>
                                    <div class="form-control bg-light">${escapeHtml(cand.candidate_grade)} ${cand.price_value_round ? ' - ' + RupiahConvert(cand.price_value_round) : ''}</div>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <small>Ijin/Permit</small>
                                    <div class="form-control bg-light">${escapeHtml(cand.candidate_permit)}</div>
                                </div>
                            </div>
                        </div>`;
                    candidateContainer.append(htmlList);
                });
            }

            // 4. EXCEL FILE LOGIC (Untuk pendaftaran > 5 orang)
            if (master.uploaded_form) {
                var fileUrl = "../upload_file/registrasi/daftar_kandidat/" + master.uploaded_form;
                var htmlDownload = `
                    <div class="mt-3 p-3 text-center border" style="background-color: #f0f4f8; border-style: dashed !important; border-color: #28a745;">
                        <p class="mb-2"><strong>File Registrasi Theory (Jumlah > 5 Orang):</strong></p>
                        <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-success">
                            <i class="fas fa-file-excel"></i> Download Excel: ${master.uploaded_form}
                        </a>
                    </div>`;
                candidateContainer.append(htmlDownload);
            }

            $body.removeClass("loading");
            $("#view_modal_formTheory").modal("show");

        }).fail(function(xhr) {
            $body.removeClass("loading");
            alert('Error Data: ' + xhr.status + ". Gagal mengambil detail Theory.");
        });

    }).fail(function(xhr) {
        $body.removeClass("loading");
        alert('Error Modal: ' + xhr.status + ". Gagal memuat kerangka modal Theory.");
    });
}


function RupiahConvert(bilangan)
{
 var reverse = bilangan.toString().split('').reverse().join(''),
 rupiah   = reverse.match(/\d{1,3}/g);
 rupiah   = rupiah.join('.').split('').reverse().join('');
 rupiah = "IDR " + rupiah + ",00";
 return rupiah;
}

function ViewDataFormTheoryReceipt(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormTheory.php", {
   },
   function (data, status) {
    $("#active_modals").html(data);
    $('#view_candidates_formTheory_receipt').remove();
    $.post(base_url_formTheory + "readFormTheoryDetails.php",
    {
     id:id
   },
   function (data, status) {
         // Parse json data
         var formTheory = JSON.parse(data);
         $("#view_formTheory_id_receipt").text(id);
         // Adding existing values to the modal popup fields
         
         // (formTheory[0].payment_status) ? $("#view_formTheory_payment_status_receipt").text(formTheory[0].payment_status)  :  $("#view_formTheory_payment_status_receipt").text("-");
         // CANDIDATE <= 5
         if(formTheory.candidate_count > 0)
         {  
          $('#view_candidate_list_formTheory_receipt') .append("<div id='view_candidates_formTheory_receipt'></div>");
          for(var i = 0; i<formTheory.candidate_count; i++)
          {
           var no = parseInt(i)+1;
           $('#view_candidates_formTheory_receipt').append("<div id='viewListReceiptBtn"+ i +"' class='form-group candidate_list_receipt'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");
               // $('#viewListReceiptBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formTheory_candidate_id"+ i +"' id='view_formTheory_candidate_id"+ i +"' class='form-control'>");               
               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formTheory[1+formTheory.candidate_count].content_name +"</small><label name='view_formTheory_candidate_first_name"+ i +"' id='view_formTheory_candidate_first_name"+ i +"' class='form-control'>");

               $('#viewListReceiptBtn'+ i +'').append(
                "  <div class='row'> "+
                "<div class='col'>"+
                "<div>Grade & Fee - <span id='view_formTheory_candidate_grade_receipt"+ i +"'></span></div><div>Administration Fee</div>" +
                "</div>"+
                "<div class='col text-right pr-5'>"+
                "<div id='view_formTheory_candidate_price_receipt"+ i +"'></div><div id='view_formTheory_candidate_admin_fee_receipt"+ i +"'></div>"+
                "</div>"+
                "</div>");

               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formTheory[1+formTheory.candidate_count].content_name +"</small><label name='view_formTheory_candidate_first_name"+ i +"' id='view_formTheory_candidate_first_name"+ i +"' class='form-control'>");

               $('#viewListReceiptBtn'+ i +'').append("<div class='mt-4'></div>");


               // SET DATA
               (formTheory[i+1].candidate_grade) ? $("#view_formTheory_candidate_grade_receipt"+ i +"").text(formTheory[i+1].candidate_grade)  :  $("#view_formTheory_candidate_grade_receipt"+ i +"").text("-");               
               (formTheory[i+1].price_value_round) ? $("#view_formTheory_candidate_price_receipt"+ i +"").text(RupiahConvert(formTheory[i+1].price_value_round))  :  $("#view_formTheory_candidate_price_receipt"+ i +"").text("-");  
               (formTheory[0].administration_fee) ? $("#view_formTheory_candidate_admin_fee_receipt"+ i +"").text(RupiahConvert(formTheory[0].administration_fee))  :  $("#view_formTheory_candidate_admin_fee_receipt"+ i +"").text("-");               

               // (formTheory[i+1].candidate_first_name) ? $("#view_formTheory_candidate_first_name"+ i +"").text(formTheory[i+1].candidate_first_name)  :  $("#view_formTheory_candidate_first_name"+ i +"").text("-");
             }
             $('#view_candidates_formTheory_receipt').append(
               "<hr><div class='row'> "+
               "<div class='col-sm font-weight-bold'>"+
               "<div>Subtotal:</div>" +
               "</div>"+
               "<div class='col-sm font-weight-bold text-right pr-5'>"+
               "<div id='view_formTheory_transaction_subtotal_receipt'></div>"+
               "</div>"+
               "</div>");
             $('#view_candidates_formTheory_receipt').append(
               "<hr><div class='row'> "+
               "<div class='col-sm  text-muted'>"+
               "<h4><b>Order Total:</b></h4>" +
               "</div>"+
               "<div class='col-sm text-right text-muted pr-5'>"+
               "<h4><b id='view_formTheory_order_subtotal_receipt'></b></h4>"+
               "</div>"+
               "</div>");
             (formTheory.subtotal) ? $("#view_formTheory_transaction_subtotal_receipt").text(RupiahConvert(formTheory.subtotal)) && $("#view_formTheory_order_subtotal_receipt").text(RupiahConvert(formTheory.subtotal))  :  $("#view_formTheory_transaction_subtotal_receipt").text("-") && $("#view_formTheory_order_subtotal_receipt").text("-");  


           }
           else
           {
            // CANDIDATE > 5
            $('#view_candidate_list_formTheory_receipt') .append("<div id='view_candidates_formTheory'></div>");
            $('#view_candidates_formTheory') .append("<b class='text-muted'>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</b><a href='' target='_blank' id='view_formTheory_uploaded_form_url'><label name='view_formTheory_uploaded_form' id='view_formTheory_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");
            (formTheory[0].uploaded_form) ? $("#view_formTheory_uploaded_form").text(formTheory[0].uploaded_form) && $("#view_formTheory_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formTheory[0].uploaded_form)  :  $("#view_formTheory_uploaded_form").text("-") && $("#view_formTheory_uploaded_form_url").attr("href", "#");
          }

          (formTheory[0].form_submitted_time) ? $("#view_formTheory_submitted_time_receipt").text(formTheory[0].form_submitted_time)  :  $("#view_formTheory_submitted_time_receipt").text("-");
          (formTheory[0].genre_name) ? $("#view_formTheory_genre_form_receipt").text(formTheory[0].genre_name)  :  $("#view_formTheory_genre_form_receipt").text("-");   
          (formTheory.subtotal) ? $("#view_formTheory_subtotal_receipt").text(RupiahConvert(formTheory.subtotal))  :  $("#view_formTheory_subtotal_receipt").text("-");  
          (formTheory[0].uploaded_payment_proof) ? $("#view_formTheory_payment_proof_receipt").text(formTheory[0].uploaded_payment_proof) && $("#view_formTheory_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formTheory[0].uploaded_payment_proof)  :  $("#view_formTheory_payment_proof_receipt").text("-") && $("#view_formTheory_payment_proof_receipt_url").attr("href", "#");

          /* DONWLOAD BUTTON */
          var urlFormTheoryPDF = '../function/admin/pendaftaran/sertifikasi/form-theory/getFormTheoryReceiptPDF.php?id_pendaftaran=' + $('#view_formTheory_id_receipt').text() +'';
          
          $("#btn_formTheory_download_pdf").attr("href", urlFormTheoryPDF);

          $body.removeClass("loading");
        })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
      //  Open modal popup
      $("#view_modal_formTheory_receipt").modal("show");
    })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});   

}


function DeleteFormTheory(id) {

  $body = $("body");
  $body.addClass("loading");

  var conf = confirm("Anda yakin ingin menghapus record data form ini?");
  if (conf == true) {
    DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_theory", "form_theory_id");
    DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_theory", "form_theory_id");
    $.post(base_url_formTheory + "deleteFormTheory.php", {
     id: id
   },
   function (data, status) {
         // if(data == "success")
         // {
          $body.removeClass("loading");
          alert("Sukses menghapus data !");
                  // reload formTheory by using readRecords();
                  readRecordsFormTheory();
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

function ChangeFormTheoryStatus(id, stat)
{
  $body = $("body");
  $body.addClass("loading");
  revenueId = revenue_id_global;
  var status = stat.value;
  var keyword = $('#formTheorySearch').val();
  var selectedClm = $('#formTheoryFilter').val();
  var dataCount = $('#formTheoryDataCount').val();
  var color = $('option:selected', $(stat)).attr('formTheory_status_color');
  var conf = confirm("Anda yakin ingin mengubah status Form Theory ini?");

  if (conf == true) 
  {
   $.post(base_url_formTheory + "updateFormTheoryStatus.php", {
    id: id,
    status: status
  },
  function (data, status) {
    readRecordsFormTheory();
    alert("Sukses mengubah status Form Theory!");
    $body.removeClass("loading");
       })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
 }




 else
 {
   readRecordsFormTheory();
   $body.removeClass("loading");
 }

 }

 function DeleteCandidate(id){
   $(id).remove();
 }


 function addNewCandidate(id)
 {
  var numCandidates = $('.candidate_list').length;;

  /* VALIDATION - FALSE IF CANDIDATE COUNT ALREADY 5 */
  if(numCandidates >= 5)
  {
   alert("Jumlah kandidat peserta sudah mencapai batas maksimum");
   return false;
 }

    //count element                           
    var button_nums = btnIdxUpdate;
    if(button_nums==0)
    {
      $('#update_buttons_prosedur small').remove();
      $('#update_button_list_prosedur') .append("<div id='update_buttons_prosedur'></div>");
    }

    $.post(base_url_formTheory + "readFormTheoryDetails.php",
    {
      id:id
    },
    function (data, status) {
      var formTheory = JSON.parse(data);
      var no = parseInt(numCandidates)+1;


      $('#update_candidates_formTheory').append("<div id='updateListBtn"+ button_nums +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT BARU :</label><br></div>");
            // $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div><br>");               
            $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ button_nums +");>x</button></div><br>");               

            $('#updateListBtn'+ button_nums +'').append("<label hidden name='update_formTheory_candidate_id"+ button_nums +"' id='update_formTheory_candidate_id"+ button_nums +"' class='form-control'>");               
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[1+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_first_name"+ button_nums +"' id='update_formTheory_candidate_first_name"+ button_nums +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[2+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_middle_name"+ button_nums +"' id='update_formTheory_candidate_middle_name"+ button_nums +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[3+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_last_name"+ button_nums +"' id='update_formTheory_candidate_last_name"+ button_nums +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[4+formTheory.candidate_count].content_name +"</small><input type='date' name='update_formTheory_candidate_date_of_birth"+ button_nums +"' id='update_formTheory_candidate_date_of_birth"+ button_nums +"' class='form-control'>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[5+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formTheory_candidate_gender"+ button_nums +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formTheory_candidate_gender"+ button_nums +"'>Perempuan</label><br>");  

            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[6+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formTheory_candidate_exam_location"+ button_nums +"' id='update_formTheory_candidate_exam_location"+ button_nums +"'></select>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[7+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formTheory_candidate_examination"+ button_nums +"' id='update_formTheory_candidate_examination"+ button_nums +"'></select>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[8+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formTheory_candidate_price"+ button_nums +"' id='update_formTheory_candidate_price"+ button_nums +"'></select>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[9+formTheory.candidate_count].content_name +"</small><input type='text' disabled name='update_formTheory_candidate_administration_fee"+ button_nums +"' id='update_formTheory_candidate_administration_fee"+ button_nums +"' maxlength='15' value='100000' class='form-control' >");

            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[10+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_teacher_name"+ button_nums +"' id='update_formTheory_candidate_teacher_name"+ button_nums +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[11+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formTheory_candidate_show_teacher_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formTheory_candidate_show_teacher_name_status"+ button_nums +"'>Tidak</label><br>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[12+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_applicant_name"+ button_nums +"' id='update_formTheory_candidate_applicant_name"+ button_nums +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");

            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[13+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_school_name"+ button_nums +"' id='update_formTheory_candidate_school_name"+ button_nums +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[14+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formTheory_candidate_show_school_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formTheory_candidate_show_school_name_status"+ button_nums +"'>Tidak</label><br>");
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formTheory[15+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_applicant_email"+ button_nums +"' id='update_formTheory_candidate_applicant_email"+ button_nums +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");

            $('#updateListBtn'+ button_nums +'').append("<hr class='mt-5'>");

             document.getElementById('update_formTheory_candidate_date_of_birth'+ button_nums +'').valueAsDate = new Date();


             /* GET LOCATION LIST */
             $.post(base_url_formTheory + "readFormTheoryExamLocationSelect.php", 
             {
             },
             function (data, status) {   
              $("#update_formTheory_candidate_exam_location"+ button_nums +"").html(data);
            }
            );

             /* GET EXAM SUITE LIST */
             $.post(base_url_formTheory + "readFormTheoryExaminationSelect.php", 
             {
             },
             function (data, status) {  
              $("#update_formTheory_candidate_examination"+ button_nums +"").html(data);
            }
            );

             /* GET PRICE LIST */
             $.post(base_url_formTheory + "readFormTheoryPriceSelect.php", 
             {
             },
             function (data, status) {   
              $("#update_formTheory_candidate_price"+ button_nums +"").html(data);

            }
            );
           });
btnIdxUpdate++;

}


// Read record by id
function GetFormTheoryDetails(id) {

   $("#update_formTheory_id").val(id);
   $('#update_candidates_formTheory').remove();
   
   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_formTheory + "readFormTheoryDetails.php",
   {
    id:id
   },
   function (data, status) {
    var formTheory = JSON.parse(data);

         // Adding existing values to the modal popup fields
         $("#update_formTheory_submitted_time").val(formTheory[0].form_submitted_time);
         $("#update_formTheory_genre_form").val(formTheory[0].genre_name);
         $("#update_formTheory_payment_status").val(formTheory[0].payment_status);


         // APPLICANT DETAIL
         $("#update_formTheory_applicant_name").val(formTheory[0].applicant_name);
         $("#update_formTheory_applicant_address").val(formTheory[0].applicant_address);
         $("#update_formTheory_applicant_postcode").val(formTheory[0].applicant_postcode);
         $("#update_formTheory_applicant_phone_day").val(formTheory[0].applicant_phone_day);
         $("#update_formTheory_applicant_phone_evening").val(formTheory[0].applicant_phone_evening);
         $("#update_formTheory_applicant_email").val(formTheory[0].applicant_email);
         $("input[name=update_formTheory_first_time_status][value=" + formTheory[0].first_time_status + "]").prop('checked', true);

         // ABOUT EXAM
         $("#update_formTheory_centre_name").val(formTheory[0].centre_name);
         $("#update_formTheory_exam_date").val(formTheory[0].exam_date);
         $("input[name=update_formTheory_exam_type][value=" + formTheory[0].exam_type + "]").prop('checked', true);
         $("#update_formTheory_unavailable_date").val(formTheory[0].unavailable_date);
         
         // TEACHER AND SCHOOL NAME
         $("#update_formTheory_teacher_name").val(formTheory[0].teacher_name);
         $("#update_formTheory_teacher_qualification").val(formTheory[0].teacher_qualification);
         $("#update_formTheory_school_name").val(formTheory[0].school_name);
         
         // TOTAL FEE & SIGNATURE
         $("#update_formTheory_total_fees").val(formTheory[0].total_fees);
         $("#update_formTheory_agreement_date").val(formTheory[0].agreement_date);

         // APPLICANT DETAIL
         $("#update_formTheory_special_need_candidate_name").val(formTheory[0].special_need_candidate_name);
         $("#update_formTheory_special_need_info").val(formTheory[0].special_need_info);
         $("#update_formTheory_special_need_requirement").val(formTheory[0].special_need_requirement);
         $("input[name=update_formTheory_braille_certificate][value=" + formTheory[0].braille_certificate + "]").prop('checked', true);


         btnIdxUpdate = formTheory.candidate_count;  

         $('#update_candidate_list_formTheory') .append("<div id='update_candidates_formTheory'></div>");

         $('#update_candidates_formTheory').append("<h5>  Jika kandidat peserta lebih dari 5 orang :</h5>");
         $('#update_candidates_formTheory').append("<label>File Registrasi yang Diunggah:</label><a href='' target='_blank' id='update_formTheory_uploaded_form_url'><input type='text' name='update_formTheory_uploaded_form' id='update_formTheory_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></a>");
         $('#update_candidates_formTheory').append("<input type='file' style='margin-bottom: 15px' name='update_formTheory_uploaded_form_file' id='update_formTheory_uploaded_form_file'  class='form-control-file filestyle' data-text='Ubah File' data-btnClass='btn-primary'>");
         $('#update_candidates_formTheory').append("<hr class='mt-5'>");
         $("#update_formTheory_uploaded_form").val(formTheory[0].uploaded_form) && $("#update_formTheory_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formTheory[0].uploaded_form);
         $("#update_formTheory_uploaded_form_file").filestyle({text: "Update/Upload File Baru"});

         // CANDIDATE <= 5
         if(formTheory.candidate_count > 0)
         { 
          $('#update_candidates_formTheory').append("<h5> Jika kandidat peserta berjumlah 1 - 5 orang :</h5>");

          for(var i = 0; i<formTheory.candidate_count; i++)
          {
           var no = parseInt(i)+1;  
           $('#update_candidates_formTheory').append("<div id='updateListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");
            // $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div><br>");               
            $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ i +");>x</button></div><br>");               

            $('#updateListBtn'+ i +'').append("<small>ID Kandidat:</small><input disabled type='text' name='update_formTheory_candidate_id"+ i +"' id='update_formTheory_candidate_id"+ i +"' class='form-control'>");               
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[1+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_first_name"+ i +"' id='update_formTheory_candidate_first_name"+ i +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[2+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_middle_name"+ i +"' id='update_formTheory_candidate_middle_name"+ i +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[3+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_last_name"+ i +"' id='update_formTheory_candidate_last_name"+ i +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[4+formTheory.candidate_count].content_name +"</small><input type='date' name='update_formTheory_candidate_date_of_birth"+ i +"' id='update_formTheory_candidate_date_of_birth"+ i +"' class='form-control'>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[5+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formTheory_candidate_gender"+ i +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formTheory_candidate_gender"+ i +"'>Perempuan</label><br>");  

            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[6+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formTheory_candidate_exam_location"+ i +"' id='update_formTheory_candidate_exam_location"+ i +"'></select>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[7+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formTheory_candidate_examination"+ i +"' id='update_formTheory_candidate_examination"+ i +"'></select>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[8+formTheory.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formTheory_candidate_price"+ i +"' id='update_formTheory_candidate_price"+ i +"'></select>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[9+formTheory.candidate_count].content_name +"</small><input type='text' disabled name='update_formTheory_candidate_administration_fee"+ i +"' id='update_formTheory_candidate_administration_fee"+ i +"' maxlength='15' value='100000' class='form-control' >");

            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[10+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_teacher_name"+ i +"' id='update_formTheory_candidate_teacher_name"+ i +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[11+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formTheory_candidate_show_teacher_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formTheory_candidate_show_teacher_name_status"+ i +"'>Tidak</label><br>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[12+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_applicant_name"+ i +"' id='update_formTheory_candidate_applicant_name"+ i +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");

            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[13+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_school_name"+ i +"' id='update_formTheory_candidate_school_name"+ i +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[14+formTheory.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formTheory_candidate_show_school_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formTheory_candidate_show_school_name_status"+ i +"'>Tidak</label><br>");
            $('#updateListBtn'+ i +'').append("<small>"+ formTheory[15+formTheory.candidate_count].content_name +"</small><input type='text' name='update_formTheory_candidate_applicant_email"+ i +"' id='update_formTheory_candidate_applicant_email"+ i +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");



            $('#updateListBtn'+ i +'').append("<hr class='mt-5'>");


            /* GET LOCATION LIST */
            $.post(base_url_formTheory + "readFormTheoryExamLocationSelect.php", 
            {
            },
            function (data, status) {   
              $(".form_select_exam_location").html(data);
              /*SET DATA*/
              for(var i = 0; i<formTheory.candidate_count; i++)
              {
                $("#update_formTheory_candidate_exam_location"+ i +"").val(formTheory[i+1].exam_location);
              }
            }
            );

            /* GET EXAM SUITE LIST */
            $.post(base_url_formTheory + "readFormTheoryExaminationSelect.php", 
            {
            },
            function (data, status) {  
              $(".form_select_examination").html(data);
              /*SET DATA*/
              for(var i = 0; i<formTheory.candidate_count; i++)
              {
                $("#update_formTheory_candidate_examination"+ i +"").val(formTheory[i+1].examination);
              }
            }
            );

            /* GET PRICE LIST */
            $.post(base_url_formTheory + "readFormTheoryPriceSelect.php", 
            {
            },
            function (data, status) {   
              $(".form_select_price").html(data);
              /*SET DATA*/
              for(var i = 0; i<formTheory.candidate_count; i++)
              {
                $("#update_formTheory_candidate_price"+ i +"").val(formTheory[i+1].price);
              }
            }
            );

             /*SET DATA*/
             $("#update_formTheory_candidate_id"+ i +"").val(formTheory[i+1].form_theory_candidate_id);               
             $("#update_formTheory_candidate_first_name"+ i +"").val(formTheory[i+1].candidate_first_name);
             $("#update_formTheory_candidate_middle_name"+ i +"").val(formTheory[i+1].candidate_middle_name);
             $("#update_formTheory_candidate_last_name"+ i +"").val(formTheory[i+1].candidate_last_name);
             $("#update_formTheory_candidate_date_of_birth"+ i +"").val(formTheory[i+1].candidate_date_of_birth);
             $("input[name=update_formTheory_candidate_gender"+ i +"][value=" + formTheory[i+1].candidate_gender + "]").prop('checked', true);

             $("#update_formTheory_candidate_administration_fee"+ i +"").val(formTheory[i+1].administration_fee);

             $("#update_formTheory_candidate_teacher_name"+ i +"").val(formTheory[i+1].teacher_name);
             $("input[name=update_formTheory_candidate_show_teacher_name_status"+ i +"][value=" + formTheory[i+1].show_teacher_name_status + "]").prop('checked', true);
             $("#update_formTheory_candidate_school_name"+ i +"").val(formTheory[i+1].school_name);
             $("input[name=update_formTheory_candidate_show_school_name_status"+ i +"][value=" + formTheory[i+1].show_school_name_status + "]").prop('checked', true);

             $("#update_formTheory_candidate_applicant_name"+ i +"").val(formTheory[i+1].applicant_name);
             $("#update_formTheory_candidate_applicant_email"+ i +"").val(formTheory[i+1].applicant_email);

           }

         }
         $body.removeClass("loading");
       }
       )
.fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   //  Open modal popup
   $("#update_modal_formTheory").modal("show");
 }

 function UpdateFormTheoryDetails()
 {
   $body = $("body");
   $body.addClass("loading");



   var form = $('#modalFormUpdateFormTheory')[0]; 
   var formData = new FormData(form);


   formData.append("update_formTheory_payment_status", $("#update_formTheory_payment_status").val());
   formData.append("update_formTheory_genre_form", $("#update_formTheory_genre_form").val());
   formData.append("update_formTheory_first_time_status", $('input[name=update_formTheory_first_time_status]:checked').val());
   formData.append("update_formTheory_exam_type", $('input[name=update_formTheory_exam_type]:checked').val());
   formData.append("update_formTheory_braille_certificate", $('input[name=update_formTheory_braille_certificate]:checked').val());

   var buttons = document.querySelectorAll("#update_candidates_formTheory .candidate_list");
   
   var form_theory_candidate_id = [];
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
    if($('#update_formTheory_candidate_id'+ i +'').length)
    {
     form_theory_candidate_id.push($('#update_formTheory_candidate_id'+ i +'').val());
     candidate_first_name.push($('#update_formTheory_candidate_first_name'+ i +'').val());
     candidate_middle_name.push($('#update_formTheory_candidate_middle_name'+ i +'').val());
     candidate_last_name.push($('#update_formTheory_candidate_last_name'+ i +'').val());
     candidate_date_of_birth.push($('#update_formTheory_candidate_date_of_birth'+ i +'').val());
     candidate_gender.push($('input[name=update_formTheory_candidate_gender'+ i +']:checked').val());

     exam_location.push($('#update_formTheory_candidate_exam_location'+ i +'').val());
     examination.push($('#update_formTheory_candidate_examination'+ i +'').val());
     price.push($('#update_formTheory_candidate_price'+ i +'').val());
     administration_fee.push($('#update_formTheory_candidate_administration_fee'+ i +'').val());

     teacher_name.push($('#update_formTheory_candidate_teacher_name'+ i +'').val());
     show_teacher_name_status.push($('input[name=update_formTheory_candidate_show_teacher_name_status'+ i +']:checked').val());
     school_name.push($('#update_formTheory_candidate_school_name'+ i +'').val());
     show_school_name_status.push($('input[name=update_formTheory_candidate_show_school_name_status'+ i +']:checked').val());
     applicant_name.push($('#update_formTheory_candidate_applicant_name'+ i +'').val());
     applicant_email.push($('#update_formTheory_candidate_applicant_email'+ i +'').val());
   }
 }

 for (var i = 0; i < form_theory_candidate_id.length; i++) {

  formData.append("update_formTheory_candidate_id[]", form_theory_candidate_id[i]);
  formData.append("update_formTheory_candidate_first_name[]", candidate_first_name[i]);
  formData.append("update_formTheory_candidate_middle_name[]", candidate_middle_name[i]);
  formData.append("update_formTheory_candidate_last_name[]", candidate_last_name[i]);
  formData.append("update_formTheory_candidate_date_of_birth[]", candidate_date_of_birth[i]);
  formData.append("update_formTheory_candidate_gender[]", candidate_gender[i]);

  formData.append("update_formTheory_candidate_exam_location[]", exam_location[i]);
  formData.append("update_formTheory_candidate_examination[]", examination[i]);
  formData.append("update_formTheory_candidate_price[]", price[i]);
  formData.append("update_formTheory_candidate_administration_fee[]", administration_fee[i]);

  formData.append("update_formTheory_candidate_teacher_name[]", teacher_name[i]);
  formData.append("update_formTheory_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);
  formData.append("update_formTheory_candidate_school_name[]", school_name[i]);
  formData.append("update_formTheory_candidate_show_school_name_status[]", show_school_name_status[i]);
  formData.append("update_formTheory_candidate_applicant_name[]", applicant_name[i]);
  formData.append("update_formTheory_candidate_applicant_email[]", applicant_email[i]);
}

if (document.getElementById("update_formTheory_uploaded_form_file").files.length) 
{
  formData.append("update_formTheory_uploaded_form_file", $("#update_formTheory_uploaded_form_file").val());
}
else
{
  formData.append("update_formTheory_uploaded_form_file", $("#update_formTheory_uploaded_form").val());
}

$.ajax({
  url: base_url_formTheory + "updateFormTheoryDetails.php",
  method: 'POST',
  data: formData,
  contentType: false,
  processData: false,
  success: function(response){
   if(response == "ERROR_FIELD_NULL")
   {
            // Remove CSS Class
            RemoveClassFormTheory();
            ErrorEmptyFieldFormTheory();
          }
          else if(response == "ERROR_DATE_FORMAT")
          {
            RemoveClassFormTheory()
            ErrorDateFormatFormTheory();
          }
          else if(response == "ERROR_EMAIL_FORMAT")
          {
            RemoveClassFormTheory()
            ErrorEmailFormatFormTheory();
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data form");

            // close the pop up
            $("#update_modal_formTheory").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormTheory();

            // read records again;
            readRecordsFormTheory();

            // clear fields from the popup
            clearRecordsFormTheory();

          }
          $body.removeClass("loading");
        } 
      });

}
