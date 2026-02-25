var base_url_formDrama = "../function/admin/pendaftaran/sertifikasi/form-drama/";

var btnIdxAdd = 0;

var btnIdxUpdate = 0;

// SEARCH - FILTER

$(document).ready(function()

{ 

   // Press Enter

   $('#formDramaSearch').keyup(function(e){

   	if(e.keyCode == 13)

   	{

   		$(this).trigger("enterKey");

   	}

   });

   $('#formDramaSearch').bind("enterKey",function(e){

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formDramaSearch').val();

     var selectedClm = $('#formDramaFilter').val();

     var dataCount = $('#formDramaDataCount').val();



     $.get(base_url_formDrama + "readFormDramaRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formDramaFilter').val(selectedClm);

       $('#formDramaDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });

   });



   $('#formDramaFilter').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formDramaSearch').val();

     var selectedClm = $('#formDramaFilter').val();

     var dataCount = $('#formDramaDataCount').val();



     $.get(base_url_formDrama + "readFormDramaRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formDramaFilter').val(selectedClm);

       $('#formDramaDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });



   });



   $('#formDramaDataCount').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formDramaSearch').val();

     var selectedClm = $('#formDramaFilter').val();

     var dataCount = $('#formDramaDataCount').val();



     $.get(base_url_formDrama + "readFormDramaRecords.php",{

       keyword: keyword,

       dataCount: dataCount,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formDramaFilter').val(selectedClm);

       $('#formDramaDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });



   });



   



 });



function GetFormDramaReceiptPDF()

{

  var url = '../function/admin/pendaftaran/sertifikasi/form-Drama/getFormDramaReceiptPDF.php?id_pendaftaran=' + $('#view_formDrama_id_receipt').text() +'';

  window.location.href = url;



}





function readRecordsFormDrama(genre, form, revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;

	$body = $("body");

	$body.addClass("loading");

	if(dataCount)

		var dataCount = $('#formDramaDataCount').val();

	else

		var dataCount = 5;

	$.get(base_url_formDrama+ "readFormDramaRecords.php", {

    genre: genre,

    form: form,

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

		$('#formDramaDataCount').val(dataCount);

		$body.removeClass("loading");

	}

	)

  .fail(function(xhr, status, error) {

   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

 });



}



function clearRecordsFormDrama()

{

	$('#candidates_formDrama').remove();

 $('#view_candidates_formDrama').remove();

 $('#update_candidates_formDrama').remove();



 document.getElementById("modalFormViewFormDrama").reset();

 document.getElementById("modalFormUpdateFormDrama").reset();







 btnIdxAdd = 0;

 btnIdxUpdate = 0;



}



function validateEmail(email) {

  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

  return re.test(email);

}



function RemoveClassFormDrama() 

{

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  $('#update_formDrama_candidate_applicant_email'+ i +'').removeClass('errorValidation');

  $('#update_formDrama_candidate_applicant_name'+ i +'').removeClass('errorValidation');

  $('#update_formDrama_candidate_first_name'+ i +'').removeClass('errorValidation');

}





$('#update_formDrama_total_fees').removeClass('errorValidation');

$('#update_formDrama_preferred_date').removeClass('errorValidation');

$('#update_formDrama_centre_name').removeClass('errorValidation');

$('#update_formDrama_applicant_email').removeClass('errorValidation');

$('#update_formDrama_applicant_phone_evening').removeClass('errorValidation');

$('#update_formDrama_applicant_phone_day').removeClass('errorValidation');

$('#update_formDrama_applicant_postcode').removeClass('errorValidation');

$('#update_formDrama_applicant_address').removeClass('errorValidation');

$('#update_formDrama_applicant_name').removeClass('errorValidation');



}



function ErrorDateFormatFormDrama() {





 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formDrama_candidate_id'+ i +'').length)

  {

   if($('#update_formDrama_candidate_date_of_birth'+ i +'').val() > getCurrentDate())

   {

    $('#update_formDrama_candidate_date_of_birth'+ i +'').addClass('errorValidation');

    $('#update_formDrama_candidate_date_of_birth'+ i +'').focus();

  }

}

}

alert("Harap masukkan format tanggal yang benar!");

}







function ErrorEmailFormatFormDrama() {









 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formDrama_candidate_id'+ i +'').length)



  {

   if (!validateEmail($('#update_formDrama_candidate_applicant_email'+ i +'').val()))

   {

    $('#update_formDrama_candidate_applicant_email'+ i +'').addClass('errorValidation');

    $('#update_formDrama_candidate_applicant_email'+ i +'').focus();

  }

}

}



if (!validateEmail($('#update_formDrama_applicant_email').val())) 

{

  $('#update_formDrama_applicant_email').addClass('errorValidation');

  $('#update_formDrama_applicant_email').focus();

}

alert("Harap masukkan format email yang benar!");

}





 //ERROR VALIDATION

 function ErrorEmptyFieldFormDrama() {





   /*DETAIL CANDIDATE*/

   for(var i = btnIdxUpdate; i>=0;i--)

   {

    if($('#update_formDrama_candidate_id'+ i +'').length)

    {

     if($('#update_formDrama_candidate_applicant_email'+ i +'').val() == "")

     {

      $('#update_formDrama_candidate_applicant_email'+ i +'').addClass('errorValidation');

      $('#update_formDrama_candidate_applicant_email'+ i +'').focus();

    }

    if($('#update_formDrama_candidate_applicant_name'+ i +'').val() == "")

    {

      $('#update_formDrama_candidate_applicant_name'+ i +'').addClass('errorValidation');

      $('#update_formDrama_candidate_applicant_name'+ i +'').focus();

    }

    if($('#update_formDrama_candidate_first_name'+ i +'').val() == "")

    {

      $('#update_formDrama_candidate_first_name'+ i +'').addClass('errorValidation');

      $('#update_formDrama_candidate_first_name'+ i +'').focus();

    }

  }

}



if($('#update_formDrama_total_fees').val() == "")

{

  $('#update_formDrama_total_fees').addClass('errorValidation');

  $('#update_formDrama_total_fees').focus();

}

if($('#update_formDrama_unavailable_date').val() == "")

{

  $('#update_formDrama_unavailable_date').addClass('errorValidation');

  $('#update_formDrama_unavailable_date').focus();

}

if($('#update_formDrama_centre_name').val() == "")

{

  $('#update_formDrama_centre_name').addClass('errorValidation');

  $('#update_formDrama_centre_name').focus();

}

if($('#update_formDrama_applicant_email').val() == "")

{

  $('#update_formDrama_applicant_email').addClass('errorValidation');

  $('#update_formDrama_applicant_email').focus();

}

if($('#update_formDrama_applicant_phone_evening').val() == "")

{

  $('#update_formDrama_applicant_phone_evening').addClass('errorValidation');

  $('#update_formDrama_applicant_phone_evening').focus();

}

if($('#update_formDrama_applicant_phone_day').val() == "")

{

  $('#update_formDrama_applicant_phone_day').addClass('errorValidation');

  $('#update_formDrama_applicant_phone_day').focus();

}

if($('#update_formDrama_applicant_postcode').val() == "")

{

  $('#update_formDrama_applicant_postcode').addClass('errorValidation');

  $('#update_formDrama_applicant_postcode').focus();

}

if($('#update_formDrama_applicant_address').val() == "")

{

  $('#update_formDrama_applicant_address').addClass('errorValidation');

  $('#update_formDrama_applicant_address').focus();

}

if($('#update_formDrama_applicant_name').val() == "")

{

  $('#update_formDrama_applicant_name').addClass('errorValidation');

  $('#update_formDrama_applicant_name').focus();

}



alert("Harap isi field yang ditandai !");



}



function ViewDataFormdrama(id) {

  function escapeHtml(text) {
    return text ? String(text).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    })[m]) : "-";
  }

   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDrama.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $("#view_formDrama_id").text(id);

    $('#view_candidates_formDrama').remove();



    $("#view_formDrama_id").text(id);



    $.post(base_url_formDrama + "readFormDramaDetails.php",

    {

     id:id

   },

   function (data, status) {

         // Parse json data

         var formDrama = JSON.parse(data);



         // Adding existing values to the modal popup fields

         (formDrama.master.exam_type) ? $("#view_formDrama_exam_type").text(formDrama.master.exam_type)  :  $("#view_formDrama_exam_type").text("-");

         (formDrama.master.form_submitted_time) ? $("#view_formDrama_submitted_time").text(formDrama.master.form_submitted_time)  :  $("#view_formDrama_submitted_time").text("-");

         (formDrama.master.genre_name) ? $("#view_formDrama_genre_form").text(formDrama.master.genre_name)  :  $("#view_formDrama_genre_form").text("-");   

         (formDrama.master.payment_status) ? $("#view_formDrama_payment_status").text(formDrama.master.payment_status)  :  $("#view_formDrama_payment_status").text("-");



         // APPLICANT DETAIL

         (formDrama.master.applicant_name) ? $("#view_formDrama_applicant_name").val(formDrama.master.applicant_name)  :  $("#view_formDrama_applicant_name").val("-");

         (formDrama.master.applicant_address) ? $("#view_formDrama_applicant_address").val(formDrama.master.applicant_address)  :  $("#view_formDrama_applicant_address").val("-");

         (formDrama.master.applicant_postal_code) ? $("#view_formDrama_applicant_postcode").val(formDrama.master.applicant_postal_code)  :  $("#view_formDrama_applicant_postcode").val("-");

         (formDrama.master.applicant_phone) ? $("#view_formDrama_applicant_phone").val(formDrama.master.applicant_phone)  :  $("#view_formDrama_applicant_phone").val("-");

         (formDrama.master.applicant_country) ? $("#view_formDrama_applicant_country").val(formDrama.master.applicant_country)  :  $("#view_formDrama_applicant_country").val("-");

         (formDrama.master.applicant_city) ? $("#view_formDrama_applicant_city").val(formDrama.master.applicant_city)  :  $("#view_formDrama_applicant_city").val("-");

         (formDrama.master.applicant_region) ? $("#view_formDrama_applicant_region").val(formDrama.master.applicant_region)  :  $("#view_formDrama_applicant_region").val("-");

         (formDrama.master.applicant_email) ? $("#view_formDrama_applicant_email").val(formDrama.master.applicant_email)  :  $("#view_formDrama_applicant_email").val("-");

         (formDrama.master.first_time_status) ? $("#view_formDrama_first_time_status").text(formDrama.master.first_time_status)  :  $("#view_formDrama_first_time_status").text("-");

         (formDrama.master.exam_centre_name) ? $("#view_formDrama_centre_name").val(formDrama.master.exam_centre_name)  :  $("#view_formDrama_centre_name").val("-");

         (formDrama.master.show_exam_centre_name_status) ? $("#view_formDrama_show_exam_centre_name_status").text(formDrama.master.show_exam_centre_name_status)  :  $("#view_formDrama_show_exam_centre_name_status").text("-");



         // ABOUT EXAM

         // (formDrama.master.centre_name) ? $("#view_formDrama_centre_name").text(formDrama.master.centre_name)  :  $("#view_formDrama_centre_name").text("-");

         (formDrama.master.exam_location) ? $("#view_formDrama_exam_location").val(formDrama.master.exam_location)  :  $("#view_formDrama_exam_location").val("-");

         (formDrama.master.agreement) ? $("#view_formDrama_agreement").text(formDrama.master.agreement)  :  $("#view_formDrama_agreement").text("-");

         (formDrama.master.preferred_date) ? $("#view_formDrama_preferred_date").val(formDrama.master.preferred_date)  :  $("#view_formDrama_preferred_date").val("-");



         // TEACHER AND SCHOOL NAME

         (formDrama.master.teacher_name) ? $("#view_formDrama_teacher_name").text(formDrama.master.teacher_name)  :  $("#view_formDrama_teacher_name").text("-");

         (formDrama.master.teacher_qualification) ? $("#view_formDrama_teacher_qualification").text(formDrama.master.teacher_qualification)  :  $("#view_formDrama_teacher_qualification").text("-");

         (formDrama.master.school_name) ? $("#view_formDrama_school_name").text(formDrama.master.school_name)  :  $("#view_formDrama_school_name").text("-");

         

         // TOTAL FEE & SIGNATURE

         (formDrama.master.total_fees) ? $("#view_formDrama_total_fees").text(formDrama.master.total_fees)  :  $("#view_formDrama_total_fees").text("-");

         (formDrama.master.agreement_date) ? $("#view_formDrama_agreement_date").text(formDrama.master.agreement_date)  :  $("#view_formDrama_agreement_date").text("-");



         // SPECIAL NEED CANDIDATE

         // (formDrama.master.special_need_candidate_name) ? $("#view_formDrama_special_need_candidate_name").text(formDrama.master.special_need_candidate_name)  :  $("#view_formDrama_special_need_candidate_name").text("-");

         (formDrama.master.special_need_candidate_first_name) ? $("#view_formDrama_special_need_candidate_first_name").text(formDrama.master.special_need_candidate_first_name)  :  $("#view_formDrama_special_need_candidate_first_name").text("-");

         (formDrama.master.special_need_candidate_middle_name) ? $("#view_formDrama_special_need_candidate_middle_name").text(formDrama.master.special_need_candidate_middle_name)  :  $("#view_formDrama_special_need_candidate_middle_name").text("-");

         (formDrama.master.special_need_candidate_last_name) ? $("#view_formDrama_special_need_candidate_last_name").text(formDrama.master.special_need_candidate_last_name)  :  $("#view_formDrama_special_need_candidate_last_name").text("-");



         (formDrama.master.special_need_info) ? $("#view_formDrama_special_need_info").text(formDrama.master.special_need_info)  :  $("#view_formDrama_special_need_info").text("-");

         (formDrama.master.special_need_requirement) ? $("#view_formDrama_special_need_requirement").text(formDrama.master.special_need_requirement)  :  $("#view_formDrama_special_need_requirement").text("-");

         // (formDrama.master.braille_certificate) ? $("#view_formDrama_braille_certificate").text(formDrama.master.braille_certificate)  :  $("#view_formDrama_braille_certificate").text("-");



         // CANDIDATE <= 5

var candidateContainer = $('#view_candidate_list_formDrama');
candidateContainer.html(''); // Kosongkan container

var candidates = formDrama.candidates;

if (candidates && candidates.length > 0) {
    candidates.forEach((cand, index) => {
        var no = index + 1;
        // Pastikan semua data dilewatkan ke escapeHtml sebelum ditampilkan
        var htmlList = `
            <div class="candidate-section mb-4 p-3" style="border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                <label class="font-weight-bold text-primary">KANDIDAT ${no} :</label>
                
                <div class="form-group">
                    <small>ID Pendaftaran Kandidat:</small>
                    <div class="form-control bg-light">${escapeHtml(cand.form_drama_candidate_id)}</div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <small>Nama Depan</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_first_name)}</div>
                    </div>
                    <div class="col-md-4">
                        <small>Nama Tengah</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_middle_name)}</div>
                    </div>
                    <div class="col-md-4">
                        <small>Nama Belakang</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_last_name)}</div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <small>Tgl Lahir</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_birthdate)}</div>
                    </div>
                    <div class="col-md-4">
                        <small>Jenis Kelamin</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_gender)}</div>
                    </div>
                    <div class="col-md-4">
                        <small>Email Peserta</small>
                        <div class="form-control bg-light">${escapeHtml(cand.candidate_email)}</div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <small>Area of Study</small>
                        <div class="form-control bg-light">${(cand.candidate_area_of_study) ? escapeHtml(cand.candidate_area_of_study) : "-"}</div>
                    </div>
                

                    <div class="col-md-6">
                        <small>Level & Harga</small>
                        <div class="form-control bg-light">${(cand.candidate_price !== null && cand.candidate_price !== undefined) ? escapeHtml(cand.candidate_price) : "-"}</div>
                    </div>
                </div>
            </div>`;
        
        candidateContainer.append(htmlList);
    });
} else {
    // Jika data benar-benar kosong
    candidateContainer.append('<div class="alert alert-warning text-center">Data kandidat tidak ditemukan.</div>');
}

// Tambahkan Link Download Excel di bawah list (Optional, sebagai cadangan saja)
if (formDrama.master.uploaded_form) {
    var fileUrl = "../upload_file/registrasi/form_drama/" + formDrama.master.uploaded_form;
    var htmlDownload = `
        <div class="mt-3 p-2 text-right">
            <small>Data di atas di-import dari file: </small>
            <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="fas fa-download"></i> Download Original Excel
            </a>
        </div>`;
    candidateContainer.append(htmlDownload);
}
            // 4. SELESAI: Hilangkan Loading dan Tampilkan Modal
            $body.removeClass("loading");
            $("#view_modal_formDrama").modal("show");

        }).fail(function(xhr) {
            $body.removeClass("loading");
            alert('Error Data: ' + xhr.status + ". Gagal mengambil detail pendaftaran.");
        });

    }).fail(function(xhr) {
        $body.removeClass("loading");
        alert('Error Modal: ' + xhr.status + ". Gagal memuat kerangka modal.");
    });
}





// View data by id

function ViewDataFormdrama2(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDrama.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formDrama').remove();



    $("#view_formDrama_id").text(id);



    $.post(base_url_formDrama + "readFormDramaDetails.php",

    {

     id:id

   },

   function (data, status) {

         // Parse json data

         var formDrama = JSON.parse(data);



         // Adding existing values to the modal popup fields

         (formDrama[0].exam_type) ? $("#view_formDrama_exam_type").text(formDrama[0].exam_type)  :  $("#view_formDrama_exam_type").text("-");

         (formDrama[0].form_submitted_time) ? $("#view_formDrama_submitted_time").text(formDrama[0].form_submitted_time)  :  $("#view_formDrama_submitted_time").text("-");

         (formDrama[0].genre_name) ? $("#view_formDrama_genre_form").text(formDrama[0].genre_name)  :  $("#view_formDrama_genre_form").text("-");   

         (formDrama[0].payment_status) ? $("#view_formDrama_payment_status").text(formDrama[0].payment_status)  :  $("#view_formDrama_payment_status").text("-");



         // APPLICANT DETAIL

         (formDrama[0].applicant_name) ? $("#view_formDrama_applicant_name").text(formDrama[0].applicant_name)  :  $("#view_formDrama_applicant_name").text("-");

         (formDrama[0].applicant_address) ? $("#view_formDrama_applicant_address").text(formDrama[0].applicant_address)  :  $("#view_formDrama_applicant_address").text("-");

         (formDrama[0].applicant_postcode) ? $("#view_formDrama_applicant_postcode").text(formDrama[0].applicant_postcode)  :  $("#view_formDrama_applicant_postcode").text("-");

         (formDrama[0].applicant_phone_day) ? $("#view_formDrama_applicant_phone_day").text(formDrama[0].applicant_phone_day)  :  $("#view_formDrama_applicant_phone_day").text("-");

         (formDrama[0].applicant_phone_evening) ? $("#view_formDrama_applicant_phone_evening").text(formDrama[0].applicant_phone_evening)  :  $("#view_formDrama_applicant_phone_evening").text("-");

         (formDrama[0].applicant_email) ? $("#view_formDrama_applicant_email").text(formDrama[0].applicant_email)  :  $("#view_formDrama_applicant_email").text("-");

         (formDrama[0].first_time_status) ? $("#view_formDrama_first_time_status").text(formDrama[0].first_time_status)  :  $("#view_formDrama_first_time_status").text("-");



         // ABOUT EXAM

         (formDrama[0].centre_name) ? $("#view_formDrama_centre_name").text(formDrama[0].centre_name)  :  $("#view_formDrama_centre_name").text("-");

         (formDrama[0].exam_date) ? $("#view_formDrama_exam_date").text(formDrama[0].exam_date)  :  $("#view_formDrama_exam_date").text("-");

         (formDrama[0].exam_type) ? $("#view_formDrama_exam_type").text(formDrama[0].exam_type)  :  $("#view_formDrama_exam_type").text("-");

         (formDrama[0].unavailable_date) ? $("#view_formDrama_unavailable_date").text(formDrama[0].unavailable_date)  :  $("#view_formDrama_unavailable_date").text("-");

         

         // TEACHER AND SCHOOL NAME

         (formDrama[0].teacher_name) ? $("#view_formDrama_teacher_name").text(formDrama[0].teacher_name)  :  $("#view_formDrama_teacher_name").text("-");

         (formDrama[0].teacher_qualification) ? $("#view_formDrama_teacher_qualification").text(formDrama[0].teacher_qualification)  :  $("#view_formDrama_teacher_qualification").text("-");

         (formDrama[0].school_name) ? $("#view_formDrama_school_name").text(formDrama[0].school_name)  :  $("#view_formDrama_school_name").text("-");

         

         // TOTAL FEE & SIGNATURE

         (formDrama[0].total_fees) ? $("#view_formDrama_total_fees").text(formDrama[0].total_fees)  :  $("#view_formDrama_total_fees").text("-");

         (formDrama[0].agreement_date) ? $("#view_formDrama_agreement_date").text(formDrama[0].agreement_date)  :  $("#view_formDrama_agreement_date").text("-");



         // APPLICANT DETAIL

         (formDrama[0].special_need_candidate_name) ? $("#view_formDrama_special_need_candidate_name").text(formDrama[0].special_need_candidate_name)  :  $("#view_formDrama_special_need_candidate_name").text("-");

         (formDrama[0].special_need_info) ? $("#view_formDrama_special_need_info").text(formDrama[0].special_need_info)  :  $("#view_formDrama_special_need_info").text("-");

         (formDrama[0].special_need_requirement) ? $("#view_formDrama_special_need_requirement").text(formDrama[0].special_need_requirement)  :  $("#view_formDrama_special_need_requirement").text("-");

         (formDrama[0].braille_certificate) ? $("#view_formDrama_braille_certificate").text(formDrama[0].braille_certificate)  :  $("#view_formDrama_braille_certificate").text("-");



         // CANDIDATE <= 5

         if(formDrama.candidate_count > 0)

         {              

         	$('#view_candidate_list_formDrama') .append("<div id='view_candidates_formDrama'></div>");



         	for(var i = 0; i<formDrama.candidate_count; i++)

         	{

         		var no = parseInt(i)+1;

         		$('#view_candidates_formDrama').append("<div id='viewListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

         		$('#viewListBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formDrama_candidate_id"+ i +"' id='view_formDrama_candidate_id"+ i +"' class='form-control'>");               

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[1+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_first_name"+ i +"' id='view_formDrama_candidate_first_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[2+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_middle_name"+ i +"' id='view_formDrama_candidate_middle_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[3+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_last_name"+ i +"' id='view_formDrama_candidate_last_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[4+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_date_of_birth"+ i +"' id='view_formDrama_candidate_date_of_birth"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_gender"+ i +"' id='view_formDrama_candidate_gender"+ i +"' class='form-control'>");  
        
            $('#viewListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_permit"+ i +"' id='view_formDrama_candidate_permit"+ i +"' class='form-control'>");  

            $('#viewListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_exam_techniques"+ i +"' id='view_formDrama_exam_techniques"+ i +"' class='form-control'>");  



         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[6+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_exam_location"+ i +"' id='view_formDrama_candidate_exam_location"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[7+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_examination"+ i +"' id='view_formDrama_candidate_examination"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[8+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_price"+ i +"' id='view_formDrama_candidate_price"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[9+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_administration_fee"+ i +"' id='view_formDrama_candidate_administration_fee"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[10+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_teacher_name"+ i +"' id='view_formDrama_candidate_teacher_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[11+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_show_teacher_name_status"+ i +"' id='view_formDrama_candidate_show_teacher_name_status"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[12+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_applicant_name"+ i +"' id='view_formDrama_candidate_applicant_name"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[13+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_school_name"+ i +"' id='view_formDrama_candidate_school_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[14+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_show_school_name_status"+ i +"' id='view_formDrama_candidate_show_school_name_status"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formDrama[15+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_applicant_email"+ i +"' id='view_formDrama_candidate_applicant_email"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<hr class='mt-5'>");



               // SET DATA

               (formDrama[i+1].form_Drama_candidate_id) ? $("#view_formDrama_candidate_id"+ i +"").text(formDrama[i+1].form_Drama_candidate_id)  :  $("#view_formDrama_candidate_id"+ i +"").text("-");               

               (formDrama[i+1].candidate_first_name) ? $("#view_formDrama_candidate_first_name"+ i +"").text(formDrama[i+1].candidate_first_name)  :  $("#view_formDrama_candidate_first_name"+ i +"").text("-");

               (formDrama[i+1].candidate_middle_name) ? $("#view_formDrama_candidate_middle_name"+ i +"").text(formDrama[i+1].candidate_middle_name)  :  $("#view_formDrama_candidate_middle_name"+ i +"").text("-");

               (formDrama[i+1].candidate_last_name) ? $("#view_formDrama_candidate_last_name"+ i +"").text(formDrama[i+1].candidate_last_name)  :  $("#view_formDrama_candidate_last_name"+ i +"").text("-");

               (formDrama[i+1].candidate_date_of_birth) ? $("#view_formDrama_candidate_date_of_birth"+ i +"").text(formDrama[i+1].candidate_date_of_birth)  :  $("#view_formDrama_candidate_date_of_birth"+ i +"").text("-");

               (formDrama[i+1].candidate_gender) ? $("#view_formDrama_candidate_gender"+ i +"").text(formDrama[i+1].candidate_gender)  :  $("#view_formDrama_candidate_gender"+ i +"").text("-"); 
             
               (formDrama[i+1].candidate_permit) ? $("#view_formDrama_candidate_permit"+ i +"").text(formDrama[i+1].candidate_permit)  :  $("#view_formDrama_candidate_permit"+ i +"").text("-"); 

               (formDrama[i+1].exam_techniques) ? $("#view_formDrama_exam_techniques"+ i +"").text(formDrama[i+1].exam_techniques)  :  $("#view_formDrama_exam_techniques"+ i +"").text("-"); 

               

               (formDrama[i+1].exam_location) ? $("#view_formDrama_candidate_exam_location"+ i +"").text(formDrama[i+1].exam_location)  :  $("#view_formDrama_candidate_exam_location"+ i +"").text("-");

               (formDrama[i+1].examination) ? $("#view_formDrama_candidate_examination"+ i +"").text(formDrama[i+1].examination)  :  $("#view_formDrama_candidate_examination"+ i +"").text("-");

               (formDrama[i+1].price) ? $("#view_formDrama_candidate_price"+ i +"").text(formDrama[i+1].price)  :  $("#view_formDrama_candidate_price"+ i +"").text("-");

               (formDrama[i+1].administration_fee) ? $("#view_formDrama_candidate_administration_fee"+ i +"").text(formDrama[i+1].administration_fee)  :  $("#view_formDrama_candidate_administration_fee"+ i +"").text("-");

               

               (formDrama[i+1].teacher_name) ? $("#view_formDrama_candidate_teacher_name"+ i +"").text(formDrama[i+1].teacher_name)  :  $("#view_formDrama_candidate_teacher_name"+ i +"").text("-");

               (formDrama[i+1].show_teacher_name_status) ? $("#view_formDrama_candidate_show_teacher_name_status"+ i +"").text(formDrama[i+1].show_teacher_name_status)  :  $("#view_formDrama_candidate_show_teacher_name_status"+ i +"").text("-");

               (formDrama[i+1].school_name) ? $("#view_formDrama_candidate_school_name"+ i +"").text(formDrama[i+1].school_name)  :  $("#view_formDrama_candidate_school_name"+ i +"").text("-");

               (formDrama[i+1].show_school_name_status) ? $("#view_formDrama_candidate_show_school_name_status"+ i +"").text(formDrama[i+1].show_school_name_status)  :  $("#view_formDrama_candidate_show_school_name_status"+ i +"").text("-");



               (formDrama[i+1].applicant_name) ? $("#view_formDrama_candidate_applicant_name"+ i +"").text(formDrama[i+1].applicant_name)  :  $("#view_formDrama_candidate_applicant_name"+ i +"").text("-");

               (formDrama[i+1].applicant_email) ? $("#view_formDrama_candidate_applicant_email"+ i +"").text(formDrama[i+1].applicant_email)  :  $("#view_formDrama_candidate_applicant_email"+ i +"").text("-");

             }

           }

           else

           {

            // CANDIDATE > 5

            $('#view_candidate_list_formDrama') .append("<div id='view_candidates_formDrama'></div>");

            $('#view_candidates_formDrama') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formDrama_uploaded_form_url'><label name='view_formDrama_uploaded_form' id='view_formDrama_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formDrama[0].uploaded_form) ? $("#view_formDrama_uploaded_form").text(formDrama[0].uploaded_form) && $("#view_formDrama_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formDrama[0].uploaded_form)  :  $("#view_formDrama_uploaded_form").text("-") && $("#view_formDrama_uploaded_form_url").attr("href", "#");

          }

          // $body.removeClass("loading");

        })

.fail(function(xhr, status, error) {

	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formDrama").modal("show");

    })

.fail(function(xhr, status, error) {

	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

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



function ViewDataFormdramaReceipt(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDrama.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formDrama_receipt').remove();

    $.post(base_url_formDrama + "readFormDramaDetails.php",

    {

     id:id

   },

   function (data, status) {

         // Parse json data

         var formDrama = JSON.parse(data);

         $("#view_formDrama_id_receipt").text(id);

         // Adding existing values to the modal popup fields

         

         // (formDrama[0].payment_status) ? $("#view_formDrama_payment_status_receipt").text(formDrama[0].payment_status)  :  $("#view_formDrama_payment_status_receipt").text("-");

         // CANDIDATE <= 5

         if(formDrama.candidate_count > 0)

         {  

          $('#view_candidate_list_formDrama_receipt') .append("<div id='view_candidates_formDrama_receipt'></div>");

          for(var i = 0; i<formDrama.candidate_count; i++)

          {

           var no = parseInt(i)+1;

           $('#view_candidates_formDrama_receipt').append("<div id='viewListReceiptBtn"+ i +"' class='form-group candidate_list_receipt'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

               // $('#viewListReceiptBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formDrama_candidate_id"+ i +"' id='view_formDrama_candidate_id"+ i +"' class='form-control'>");               

               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formDrama[1+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_first_name"+ i +"' id='view_formDrama_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append(

                "  <div class='row'> "+

                "<div class='col'>"+

                "<div>Grade & Fee - <span id='view_formDrama_candidate_grade_receipt"+ i +"'></span></div><div>Administration Fee</div>" +

                "</div>"+

                "<div class='col text-right pr-5'>"+

                "<div id='view_formDrama_candidate_price_receipt"+ i +"'></div><div id='view_formDrama_candidate_admin_fee_receipt"+ i +"'></div>"+

                "</div>"+

                "</div>");



               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formDrama[1+formDrama.candidate_count].content_name +"</small><label name='view_formDrama_candidate_first_name"+ i +"' id='view_formDrama_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append("<div class='mt-4'></div>");





               // SET DATA

               (formDrama[i+1].candidate_grade) ? $("#view_formDrama_candidate_grade_receipt"+ i +"").text(formDrama[i+1].candidate_grade)  :  $("#view_formDrama_candidate_grade_receipt"+ i +"").text("-");               

               (formDrama[i+1].price_value_round) ? $("#view_formDrama_candidate_price_receipt"+ i +"").text(RupiahConvert(formDrama[i+1].price_value_round))  :  $("#view_formDrama_candidate_price_receipt"+ i +"").text("-");  

               (formDrama[0].administration_fee) ? $("#view_formDrama_candidate_admin_fee_receipt"+ i +"").text(RupiahConvert(formDrama[0].administration_fee))  :  $("#view_formDrama_candidate_admin_fee_receipt"+ i +"").text("-");               



               // (formDrama[i+1].candidate_first_name) ? $("#view_formDrama_candidate_first_name"+ i +"").text(formDrama[i+1].candidate_first_name)  :  $("#view_formDrama_candidate_first_name"+ i +"").text("-");

             }

             $('#view_candidates_formDrama_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm font-weight-bold'>"+

               "<div>Subtotal:</div>" +

               "</div>"+

               "<div class='col-sm font-weight-bold text-right pr-5'>"+

               "<div id='view_formDrama_transaction_subtotal_receipt'></div>"+

               "</div>"+

               "</div>");

             $('#view_candidates_formDrama_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm  text-muted'>"+

               "<h4><b>Order Total:</b></h4>" +

               "</div>"+

               "<div class='col-sm text-right text-muted pr-5'>"+

               "<h4><b id='view_formDrama_order_subtotal_receipt'></b></h4>"+

               "</div>"+

               "</div>");

             (formDrama.subtotal) ? $("#view_formDrama_transaction_subtotal_receipt").text(RupiahConvert(formDrama.subtotal)) && $("#view_formDrama_order_subtotal_receipt").text(RupiahConvert(formDrama.subtotal))  :  $("#view_formDrama_transaction_subtotal_receipt").text("-") && $("#view_formDrama_order_subtotal_receipt").text("-");  





           }

           else

           {

            // CANDIDATE > 5

            $('#view_candidate_list_formDrama_receipt') .append("<div id='view_candidates_formDrama'></div>");

            $('#view_candidates_formDrama') .append("<b class='text-muted'>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</b><a href='' target='_blank' id='view_formDrama_uploaded_form_url'><label name='view_formDrama_uploaded_form' id='view_formDrama_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formDrama[0].uploaded_form) ? $("#view_formDrama_uploaded_form").text(formDrama[0].uploaded_form) && $("#view_formDrama_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formDrama[0].uploaded_form)  :  $("#view_formDrama_uploaded_form").text("-") && $("#view_formDrama_uploaded_form_url").attr("href", "#");

          }



          (formDrama[0].form_submitted_time) ? $("#view_formDrama_submitted_time_receipt").text(formDrama[0].form_submitted_time)  :  $("#view_formDrama_submitted_time_receipt").text("-");

          (formDrama[0].genre_name) ? $("#view_formDrama_genre_form_receipt").text(formDrama[0].genre_name)  :  $("#view_formDrama_genre_form_receipt").text("-");   

          (formDrama.subtotal) ? $("#view_formDrama_subtotal_receipt").text(RupiahConvert(formDrama.subtotal))  :  $("#view_formDrama_subtotal_receipt").text("-");  

          (formDrama[0].uploaded_payment_proof) ? $("#view_formDrama_payment_proof_receipt").text(formDrama[0].uploaded_payment_proof) && $("#view_formDrama_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formDrama[0].uploaded_payment_proof)  :  $("#view_formDrama_payment_proof_receipt").text("-") && $("#view_formDrama_payment_proof_receipt_url").attr("href", "#");



          /* DONWLOAD BUTTON */

          var urlFormDramaPDF = '../function/admin/pendaftaran/sertifikasi/form-Drama/getFormDramaReceiptPDF.php?id_pendaftaran=' + $('#view_formDrama_id_receipt').text() +'';

          

          $("#btn_formDrama_download_pdf").attr("href", urlFormDramaPDF);



          $body.removeClass("loading");

        })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formDrama_receipt").modal("show");

    })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});   



}





function DeleteFormdrama(id, genre, type) {



	$body = $("body");

	$body.addClass("loading");



	var conf = confirm("Anda yakin ingin menghapus record data form ini?");

	if (conf == true) {

    DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_Drama", "form_Drama_id");

    DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_Drama", "form_Drama_id");

    $.post(base_url_formDrama + "deleteFormDrama.php", {

     id: id

   },

   function (data, status) {

         // if(data == "success")

         // {

         	$body.removeClass("loading");

         	alert("Sukses menghapus data!");

                  // reload formDrama by using readRecords();

                  readRecordsFormDrama(genre,type);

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



// function validasiCandidateList(status_data)

// {

// 		RemoveClassFormDrama();

// 		var status = "success";

// 		var candidates = document.querySelectorAll("#update_candidates_formDrama input");

// 		for(var i = 0; i<candidates.length; i++)

// 		{



// 			if(candidates[i].value == '')

// 			{

// 				var id = candidates[i].id;

// 				$("#" + id + "").addClass('errorValidation');

// 				$("#" + id + "").focus();



// 				status = "error";





// 			}

// 		}

// 		return status;

// }



function ChangeFormDramaStatus(id, stat) {
    var statusValue = stat.value;
    
    // 1. Alert Konfirmasi
    var conf = confirm("Apakah anda yakin ingin mengubah status pendaftarannya?");
    
    if (conf == true) {
        // Tambahkan class loading ke body jika ada CSS-nya
        $("body").addClass("loading");

        // 2. Kirim data ke Server
        $.post(base_url_formDrama + "updateFormDramaStatus.php", {
            id: id,
            status: statusValue
        },
        function (data, status) {
            // 3. Notifikasi Sukses
            alert("Sukses mengubah status!");
            
            // 4. Refresh data agar tampilan dropdown & warna konsisten dengan DB
            // Ambil nilai filter tanggal saat ini agar list tidak ter-reset
            var startDate = $('#startDateFilter').val() || '';
            var endDate = $('#endDateFilter').val() || '';
            
            readRecordsFormdramaWithDateFilter(startDate, endDate);
            
            $("body").removeClass("loading");
        })
        .fail(function(xhr, status, error) {
            alert('Error : ' + xhr.status + ", Harap Refresh website.");
            $("body").removeClass("loading");
        });
    } else {
        // Jika user klik 'Cancel', kembalikan dropdown ke status sebelumnya (refresh view)
        var startDate = $('#startDateFilter').val() || '';
        var endDate = $('#endDateFilter').val() || '';
        readRecordsFormdramaWithDateFilter(startDate, endDate);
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



    $.post(base_url_formDrama + "readFormDramaDetails.php",

    {

      id:id

    },

    function (data, status) {

      var formDrama = JSON.parse(data);

      var no = parseInt(numCandidates)+1;





      $('#update_candidates_formDrama').append("<div id='updateListBtn"+ button_nums +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT BARU :</label><br></div>");

         		// $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div><br>");               

         		$('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ button_nums +");>x</button></div><br>");               



         		$('#updateListBtn'+ button_nums +'').append("<label hidden name='update_formDrama_candidate_id"+ button_nums +"' id='update_formDrama_candidate_id"+ button_nums +"' class='form-control'>");               

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[1+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_first_name"+ button_nums +"' id='update_formDrama_candidate_first_name"+ button_nums +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[2+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_middle_name"+ button_nums +"' id='update_formDrama_candidate_middle_name"+ button_nums +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[3+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_last_name"+ button_nums +"' id='update_formDrama_candidate_last_name"+ button_nums +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[4+formDrama.candidate_count].content_name +"</small><input type='date' name='update_formDrama_candidate_date_of_birth"+ button_nums +"' id='update_formDrama_candidate_date_of_birth"+ button_nums +"' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formDrama_candidate_gender"+ button_nums +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formDrama_candidate_gender"+ button_nums +"'>Perempuan</label><br>");  
          
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iya' name='update_formDrama_candidate_permit"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formDrama_candidate_permit"+ button_nums +"'>Tidak</label><br>");  

            $('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><input type='date' name='update_formDrama_exam_techniques"+ button_nums +"' id='update_formDrama_exam_techniques"+ button_nums +"' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[6+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formDrama_candidate_exam_location"+ button_nums +"' id='update_formDrama_candidate_exam_location"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[7+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formDrama_candidate_examination"+ button_nums +"' id='update_formDrama_candidate_examination"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[8+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formDrama_candidate_price"+ button_nums +"' id='update_formDrama_candidate_price"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[9+formDrama.candidate_count].content_name +"</small><input type='text' disabled name='update_formDrama_candidate_administration_fee"+ button_nums +"' id='update_formDrama_candidate_administration_fee"+ button_nums +"' maxlength='15' value='100000' class='form-control' >");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[10+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_teacher_name"+ button_nums +"' id='update_formDrama_candidate_teacher_name"+ button_nums +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[11+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDrama_candidate_show_teacher_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDrama_candidate_show_teacher_name_status"+ button_nums +"'>Tidak</label><br>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[12+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_applicant_name"+ button_nums +"' id='update_formDrama_candidate_applicant_name"+ button_nums +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[13+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_school_name"+ button_nums +"' id='update_formDrama_candidate_school_name"+ button_nums +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[14+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDrama_candidate_show_school_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDrama_candidate_show_school_name_status"+ button_nums +"'>Tidak</label><br>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formDrama[15+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_applicant_email"+ button_nums +"' id='update_formDrama_candidate_applicant_email"+ button_nums +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<hr class='mt-5'>");



             document.getElementById('update_formDrama_candidate_date_of_birth'+ button_nums +'').valueAsDate = new Date();





             /* GET LOCATION LIST */

             $.post(base_url_formDrama + "readFormDramaExamLocationSelect.php", 

             {

             },

             function (data, status) {   

              $("#update_formDrama_candidate_exam_location"+ button_nums +"").html(data);

            }

            );



             /* GET EXAM SUITE LIST */

             $.post(base_url_formDrama + "readFormDramaExaminationSelect.php", 

             {

             },

             function (data, status) {  

              $("#update_formDrama_candidate_examination"+ button_nums +"").html(data);

            }

            );



             /* GET PRICE LIST */

             $.post(base_url_formDrama + "readFormDramaPriceSelect.php", 

             {

             },

             function (data, status) {   

              $("#update_formDrama_candidate_price"+ button_nums +"").html(data);



            }

            );

           });

btnIdxUpdate++;



}





// Read record by id

function GetFormDramaDetails(id) {



   // Add user id to the hidden field for future usage

   $("#update_formDrama_id").val(id);

   $('#update_candidates_formDrama').remove();

   

   $body = $("body");

   $body.addClass("loading");



   $.post(base_url_formDrama + "readFormDramaDetails.php",

   {

   	id:id

   },

   function (data, status) {

   	var formDrama = JSON.parse(data);



         // Adding existing values to the modal popup fields

         $("#update_formDrama_submitted_time").val(formDrama[0].form_submitted_time);

         $("#update_formDrama_genre_form").val(formDrama[0].genre_name);

         $("#update_formDrama_payment_status").val(formDrama[0].payment_status);





         // APPLICANT DETAIL

         $("#update_formDrama_applicant_name").val(formDrama[0].applicant_name);

         $("#update_formDrama_applicant_address").val(formDrama[0].applicant_address);

         $("#update_formDrama_applicant_postcode").val(formDrama[0].applicant_postcode);

         $("#update_formDrama_applicant_phone_day").val(formDrama[0].applicant_phone_day);

         $("#update_formDrama_applicant_phone_evening").val(formDrama[0].applicant_phone_evening);

         $("#update_formDrama_applicant_email").val(formDrama[0].applicant_email);

         $("input[name=update_formDrama_first_time_status][value=" + formDrama[0].first_time_status + "]").prop('checked', true);



         // ABOUT EXAM

         $("#update_formDrama_centre_name").val(formDrama[0].centre_name);

         $("#update_formDrama_exam_date").val(formDrama[0].exam_date);

         $("input[name=update_formDrama_exam_type][value=" + formDrama[0].exam_type + "]").prop('checked', true);

         $("#update_formDrama_unavailable_date").val(formDrama[0].unavailable_date);

         

         // TEACHER AND SCHOOL NAME

         $("#update_formDrama_teacher_name").val(formDrama[0].teacher_name);

         $("#update_formDrama_teacher_qualification").val(formDrama[0].teacher_qualification);

         $("#update_formDrama_school_name").val(formDrama[0].school_name);

         

         // TOTAL FEE & SIGNATURE

         $("#update_formDrama_total_fees").val(formDrama[0].total_fees);

         $("#update_formDrama_agreement_date").val(formDrama[0].agreement_date);



         // APPLICANT DETAIL

         $("#update_formDrama_special_need_candidate_name").val(formDrama[0].special_need_candidate_name);

         $("#update_formDrama_special_need_info").val(formDrama[0].special_need_info);

         $("#update_formDrama_special_need_requirement").val(formDrama[0].special_need_requirement);

         $("input[name=update_formDrama_braille_certificate][value=" + formDrama[0].braille_certificate + "]").prop('checked', true);





         btnIdxUpdate = formDrama.candidate_count;  



         $('#update_candidate_list_formDrama') .append("<div id='update_candidates_formDrama'></div>");



         $('#update_candidates_formDrama').append("<h5>  Jika kandidat peserta lebih dari 5 orang :</h5>");

         $('#update_candidates_formDrama').append("<label>File Registrasi yang Diunggah:</label><a href='' target='_blank' id='update_formDrama_uploaded_form_url'><input type='text' name='update_formDrama_uploaded_form' id='update_formDrama_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></a>");

         $('#update_candidates_formDrama').append("<input type='file' style='margin-bottom: 15px' name='update_formDrama_uploaded_form_file' id='update_formDrama_uploaded_form_file'  class='form-control-file filestyle' data-text='Ubah File' data-btnClass='btn-primary'>");

         $('#update_candidates_formDrama').append("<hr class='mt-5'>");

         $("#update_formDrama_uploaded_form").val(formDrama[0].uploaded_form) && $("#update_formDrama_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formDrama[0].uploaded_form);

         $("#update_formDrama_uploaded_form_file").filestyle({text: "Update/Upload File Baru"});



         // CANDIDATE <= 5

         if(formDrama.candidate_count > 0)

         { 

          $('#update_candidates_formDrama').append("<h5> Jika kandidat peserta berjumlah 1 - 5 orang :</h5>");



          for(var i = 0; i<formDrama.candidate_count; i++)

          {

           var no = parseInt(i)+1;  

           $('#update_candidates_formDrama').append("<div id='updateListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

         		// $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div><br>");               

         		$('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ i +");>x</button></div><br>");               



         		$('#updateListBtn'+ i +'').append("<small>ID Kandidat:</small><input disabled type='text' name='update_formDrama_candidate_id"+ i +"' id='update_formDrama_candidate_id"+ i +"' class='form-control'>");               

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[1+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_first_name"+ i +"' id='update_formDrama_candidate_first_name"+ i +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[2+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_middle_name"+ i +"' id='update_formDrama_candidate_middle_name"+ i +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[3+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_last_name"+ i +"' id='update_formDrama_candidate_last_name"+ i +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[4+formDrama.candidate_count].content_name +"</small><input type='date' name='update_formDrama_candidate_date_of_birth"+ i +"' id='update_formDrama_candidate_date_of_birth"+ i +"' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formDrama_candidate_gender"+ i +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formDrama_candidate_gender"+ i +"'>Perempuan</label><br>");  
      
            $('#updateListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iya' name='update_formDrama_candidate_permit"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formDrama_candidate_permit"+ i +"'>Tidak</label><br>");  

            $('#updateListBtn'+ i +'').append("<small>"+ formDrama[5+formDrama.candidate_count].content_name +"</small><input type='date' name='update_formDrama_exam_techniques"+ i +"' id='update_formDrama_exam_techniques"+ i +"' class='form-control'>");



         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[6+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formDrama_candidate_exam_location"+ i +"' id='update_formDrama_candidate_exam_location"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[7+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formDrama_candidate_examination"+ i +"' id='update_formDrama_candidate_examination"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[8+formDrama.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formDrama_candidate_price"+ i +"' id='update_formDrama_candidate_price"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[9+formDrama.candidate_count].content_name +"</small><input type='text' disabled name='update_formDrama_candidate_administration_fee"+ i +"' id='update_formDrama_candidate_administration_fee"+ i +"' maxlength='15' value='100000' class='form-control' >");



         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[10+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_teacher_name"+ i +"' id='update_formDrama_candidate_teacher_name"+ i +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[11+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDrama_candidate_show_teacher_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDrama_candidate_show_teacher_name_status"+ i +"'>Tidak</label><br>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[12+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_applicant_name"+ i +"' id='update_formDrama_candidate_applicant_name"+ i +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[13+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_school_name"+ i +"' id='update_formDrama_candidate_school_name"+ i +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[14+formDrama.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDrama_candidate_show_school_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDrama_candidate_show_school_name_status"+ i +"'>Tidak</label><br>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formDrama[15+formDrama.candidate_count].content_name +"</small><input type='text' name='update_formDrama_candidate_applicant_email"+ i +"' id='update_formDrama_candidate_applicant_email"+ i +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");







         		$('#updateListBtn'+ i +'').append("<hr class='mt-5'>");





         		/* GET LOCATION LIST */

         		$.post(base_url_formDrama + "readFormDramaExamLocationSelect.php", 

         		{

         		},

         		function (data, status) {   

         			$(".form_select_exam_location").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formDrama.candidate_count; i++)

         			{

         				$("#update_formDrama_candidate_exam_location"+ i +"").val(formDrama[i+1].exam_location);

         			}

         		}

         		);



         		/* GET EXAM SUITE LIST */

         		$.post(base_url_formDrama + "readFormDramaExaminationSelect.php", 

         		{

         		},

         		function (data, status) {  

         			$(".form_select_examination").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formDrama.candidate_count; i++)

         			{

         				$("#update_formDrama_candidate_examination"+ i +"").val(formDrama[i+1].examination);

         			}

         		}

         		);



         		/* GET PRICE LIST */

         		$.post(base_url_formDrama + "readFormDramaPriceSelect.php", 

         		{

         		},

         		function (data, status) {   

         			$(".form_select_price").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formDrama.candidate_count; i++)

         			{

         				$("#update_formDrama_candidate_price"+ i +"").val(formDrama[i+1].price);

         			}

         		}

         		);



             /*SET DATA*/

             $("#update_formDrama_candidate_id"+ i +"").val(formDrama[i+1].form_Drama_candidate_id);               

             $("#update_formDrama_candidate_first_name"+ i +"").val(formDrama[i+1].candidate_first_name);

             $("#update_formDrama_candidate_middle_name"+ i +"").val(formDrama[i+1].candidate_middle_name);

             $("#update_formDrama_candidate_last_name"+ i +"").val(formDrama[i+1].candidate_last_name);

             $("#update_formDrama_candidate_date_of_birth"+ i +"").val(formDrama[i+1].candidate_date_of_birth);

             $("input[name=update_formDrama_candidate_gender"+ i +"][value=" + formDrama[i+1].candidate_gender + "]").prop('checked', true);

             $("input[name=update_formDrama_candidate_permit"+ i +"][value=" + formDrama[i+1].candidate_permit + "]").prop('checked', true);

             $("#update_formDrama_exam_techniques"+ i +"").val(formDrama[i+1].exam_techniques);



             $("#update_formDrama_candidate_administration_fee"+ i +"").val(formDrama[i+1].administration_fee);



             $("#update_formDrama_candidate_teacher_name"+ i +"").val(formDrama[i+1].teacher_name);

             $("input[name=update_formDrama_candidate_show_teacher_name_status"+ i +"][value=" + formDrama[i+1].show_teacher_name_status + "]").prop('checked', true);

             $("#update_formDrama_candidate_school_name"+ i +"").val(formDrama[i+1].school_name);

             $("input[name=update_formDrama_candidate_show_school_name_status"+ i +"][value=" + formDrama[i+1].show_school_name_status + "]").prop('checked', true);



             $("#update_formDrama_candidate_applicant_name"+ i +"").val(formDrama[i+1].applicant_name);

             $("#update_formDrama_candidate_applicant_email"+ i +"").val(formDrama[i+1].applicant_email);



           }



         }

         $body.removeClass("loading");

       }

       )

.fail(function(xhr, status, error) {

	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});



   //  Open modal popup

   $("#update_modal_formDrama").modal("show");

 }



 function UpdateFormDramaDetails()

 {

   $body = $("body");

   $body.addClass("loading");







   var form = $('#modalFormUpdateFormDrama')[0]; 

   var formData = new FormData(form);





   formData.append("update_formDrama_payment_status", $("#update_formDrama_payment_status").val());

   formData.append("update_formDrama_genre_form", $("#update_formDrama_genre_form").val());

   formData.append("update_formDrama_first_time_status", $('input[name=update_formDrama_first_time_status]:checked').val());

   formData.append("update_formDrama_exam_type", $('input[name=update_formDrama_exam_type]:checked').val());

   formData.append("update_formDrama_braille_certificate", $('input[name=update_formDrama_braille_certificate]:checked').val());



   var buttons = document.querySelectorAll("#update_candidates_formDrama .candidate_list");

   

   var form_Drama_candidate_id = [];

   var candidate_first_name = [];

   var candidate_middle_name = [];

   var candidate_last_name = [];

   var candidate_date_of_birth = [];

   var candidate_gender = [];

   var candidate_permit = [];

   var exam_techniques = [];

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

    if($('#update_formDrama_candidate_id'+ i +'').length)

    {

     form_Drama_candidate_id.push($('#update_formDrama_candidate_id'+ i +'').val());

     candidate_first_name.push($('#update_formDrama_candidate_first_name'+ i +'').val());

     candidate_middle_name.push($('#update_formDrama_candidate_middle_name'+ i +'').val());

     candidate_last_name.push($('#update_formDrama_candidate_last_name'+ i +'').val());

     candidate_date_of_birth.push($('#update_formDrama_candidate_date_of_birth'+ i +'').val());

     candidate_gender.push($('input[name=update_formDrama_candidate_gender'+ i +']:checked').val());

     candidate_permit.push($('input[name=update_formDrama_candidate_permit'+ i +']:checked').val());

     exam_techniques.push($('#update_formDrama_exam_techniques'+ i +'').val());



     exam_location.push($('#update_formDrama_candidate_exam_location'+ i +'').val());

     examination.push($('#update_formDrama_candidate_examination'+ i +'').val());

     price.push($('#update_formDrama_candidate_price'+ i +'').val());

     administration_fee.push($('#update_formDrama_candidate_administration_fee'+ i +'').val());



     teacher_name.push($('#update_formDrama_candidate_teacher_name'+ i +'').val());

     show_teacher_name_status.push($('input[name=update_formDrama_candidate_show_teacher_name_status'+ i +']:checked').val());

     school_name.push($('#update_formDrama_candidate_school_name'+ i +'').val());

     show_school_name_status.push($('input[name=update_formDrama_candidate_show_school_name_status'+ i +']:checked').val());

     applicant_name.push($('#update_formDrama_candidate_applicant_name'+ i +'').val());

     applicant_email.push($('#update_formDrama_candidate_applicant_email'+ i +'').val());

   }

 }



 for (var i = 0; i < form_Drama_candidate_id.length; i++) {



  formData.append("update_formDrama_candidate_id[]", form_Drama_candidate_id[i]);

  formData.append("update_formDrama_candidate_first_name[]", candidate_first_name[i]);

  formData.append("update_formDrama_candidate_middle_name[]", candidate_middle_name[i]);

  formData.append("update_formDrama_candidate_last_name[]", candidate_last_name[i]);

  formData.append("update_formDrama_candidate_date_of_birth[]", candidate_date_of_birth[i]);

  formData.append("update_formDrama_candidate_gender[]", candidate_gender[i]);

  formData.append("update_formDrama_candidate_permit[]", candidate_permit[i]);

  formData.append("update_formDrama_exam_techniques[]", exam_techniques[i]);



  formData.append("update_formDrama_candidate_exam_location[]", exam_location[i]);

  formData.append("update_formDrama_candidate_examination[]", examination[i]);

  formData.append("update_formDrama_candidate_price[]", price[i]);

  formData.append("update_formDrama_candidate_administration_fee[]", administration_fee[i]);



  formData.append("update_formDrama_candidate_teacher_name[]", teacher_name[i]);

  formData.append("update_formDrama_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);

  formData.append("update_formDrama_candidate_school_name[]", school_name[i]);

  formData.append("update_formDrama_candidate_show_school_name_status[]", show_school_name_status[i]);

  formData.append("update_formDrama_candidate_applicant_name[]", applicant_name[i]);

  formData.append("update_formDrama_candidate_applicant_email[]", applicant_email[i]);

}



if (document.getElementById("update_formDrama_uploaded_form_file").files.length) 

{

  formData.append("update_formDrama_uploaded_form_file", $("#update_formDrama_uploaded_form_file").val());

}

else

{

  formData.append("update_formDrama_uploaded_form_file", $("#update_formDrama_uploaded_form").val());

}


var formData = new FormData($('#form_pendaftaran')[0]);

// 2. Buat array sementara untuk menampung ID yang benar-benar ada di layar
var activeIds = [];

$('.kandidat_container').each(function() {
    var id = $(this).attr('id').replace('kandidat_list_col', '');
    activeIds.push(id);
    
    // Gunakan set() alih-alih append() untuk menimpa jika sudah ada, 
    // mencegah data dobel jika input sudah punya atribut 'name'
    formData.set('kd_first_name' + id, $('#kd_first_name' + id).val());
    formData.set('kd_middle_name' + id, $('#kd_middle_name' + id).val());
    formData.set('kd_last_name' + id, $('#kd_last_name' + id).val());
    formData.set('birth_date' + id, $('#birth_date' + id).val());
    formData.set('gender' + id, $('input[name="gender' + id + '"]:checked').val());
    formData.set('email_peserta' + id, $('#email_peserta' + id).val());
    formData.set('grade_and_price' + id, $('#grade_and_price' + id).val());
    formData.set('kd_permit' + id, $('input[name="kd_permit' + id + '"]:checked').val());
});

// 1. Inisialisasi FormData dari element form
var formElement = document.getElementById('form_pendaftaran'); 
var formData = new FormData(formElement);

// 2. AMBIL SEMUA ID AKTIF (BAGIAN YANG DIUBAH)
var activeIds = [];
// Gunakan selector yang lebih luas untuk memastikan semua elemen tertangkap
$('#kandidat_list .kandidat_list').each(function() {
    var idAttr = $(this).attr('id');
    if (idAttr) {
        // Menggunakan regex untuk mengambil angka saja dari ID (contoh: kandidat_list_col2 -> 2)
        var match = idAttr.match(/\d+/); 
        if (match) {
            activeIds.push(match[0]);
        }
    }
});

// 3. PENTING: Paksa update id_array di dalam formData
formData.set('id_array', activeIds.join(','));

// Debugging di browser: Pastikan muncul "1,2,3" dst jika peserta ditambah
console.log("Suffix aktif yang benar-benar dikirim: " + activeIds.join(','));

// 4. Kirim via AJAX
$.ajax({
    url: base_url_formDrama + "addformdrama.php",
    method: 'POST',
    data: formData,
    contentType: false, 
    processData: false, 
    success: function(response) {
        console.log("Response Server: " + response);

        // Bersihkan spasi dari response
        var cleanResponse = response.trim();

        // Cek jika response mengandung kata 'success' (mengantisipasi format DRM-xxx|success)
        if (cleanResponse === "ERROR_FIELD_NULL") {
            RemoveClassFormDrama();
            ErrorEmptyFieldFormDrama();
        } else if (cleanResponse === "ERROR_DATE_FORMAT") {
            RemoveClassFormDrama();
            ErrorDateFormatFormDrama();
        } else if (cleanResponse === "ERROR_EMAIL_FORMAT") {
            RemoveClassFormDrama();
            ErrorEmailFormatFormDrama();
        } else if (cleanResponse.includes("success")) { 
            alert("Sukses menambah data pendaftaran!");
            $("#update_modal_formDrama").modal("hide");
            RemoveClassFormDrama();
            if (typeof readRecordsFormDrama === 'function') readRecordsFormDrama();
            if (typeof clearRecordsFormDrama === 'function') clearRecordsFormDrama();
        }
        
        $body.removeClass("loading");
    },
    error: function(xhr, status, error) {
        console.error("AJAX Error: " + error);
        $body.removeClass("loading");
        alert("Gagal menghubungi server.");
    }
});
 }




function sortFormDrama(n) {

 var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;

 table = document.getElementById("formDramaTable");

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
