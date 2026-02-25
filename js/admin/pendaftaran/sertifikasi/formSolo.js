var base_url_formSolo = "../function/admin/pendaftaran/sertifikasi/form-solo/";



var btnIdxAdd = 0;

var btnIdxUpdate = 0;





// SEARCH - FILTER

$(document).ready(function()

{ 

   // Press Enter

   $('#formSoloSearch').keyup(function(e){

   	if(e.keyCode == 13)

   	{

   		$(this).trigger("enterKey");

   	}

   });

   $('#formSoloSearch').bind("enterKey",function(e){

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formSoloSearch').val();

     var selectedClm = $('#formSoloFilter').val();

     var dataCount = $('#formSoloDataCount').val();



     $.get(base_url_formSolo + "readFormSoloRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formSoloFilter').val(selectedClm);

       $('#formSoloDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });

   });



   $('#formSoloFilter').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formSoloSearch').val();

     var selectedClm = $('#formSoloFilter').val();

     var dataCount = $('#formSoloDataCount').val();



     $.get(base_url_formSolo + "readFormSoloRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formSoloFilter').val(selectedClm);

       $('#formSoloDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });



   });



   $('#formSoloDataCount').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formSoloSearch').val();

     var selectedClm = $('#formSoloFilter').val();

     var dataCount = $('#formSoloDataCount').val();



     $.get(base_url_formSolo + "readFormSoloRecords.php",{

       keyword: keyword,

       dataCount: dataCount,

       revenueId: revenueId,

       dataCount:dataCount



     },function(data){

       $('.records_content').html(data);

       $('#formSoloFilter').val(selectedClm);

       $('#formSoloDataCount').val(dataCount);

       $body.removeClass("loading");

     })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

    });



   });



   



 });



function GetFormSoloReceiptPDF()

{

  var url = '../function/admin/pendaftaran/sertifikasi/form-solo/getFormSoloReceiptPDF.php?id_pendaftaran=' + $('#view_formSolo_id_receipt').text() +'';

  window.location.href = url;



}





function readRecordsFormSolo(genre, form, revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;

	$body = $("body");

	$body.addClass("loading");

	if(dataCount)

		var dataCount = $('#formSoloDataCount').val();

	else

		var dataCount = 5;

	$.get(base_url_formSolo + "readFormSoloRecords.php", {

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

		$('#formSoloDataCount').val(dataCount);

		$body.removeClass("loading");

	}

	)

  .fail(function(xhr, status, error) {

   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

 });



}



function clearRecordsFormSolo()

{

	$('#candidates_formSolo').remove();

 $('#view_candidates_formSolo').remove();

 $('#update_candidates_formSolo').remove();



 document.getElementById("modalFormViewFormSolo").reset();

 document.getElementById("modalFormUpdateFormSolo").reset();







 btnIdxAdd = 0;

 btnIdxUpdate = 0;



}



function validateEmail(email) {

  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

  return re.test(email);

}



function RemoveClassFormSolo() 

{

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  $('#update_formSolo_candidate_applicant_email'+ i +'').removeClass('errorValidation');

  $('#update_formSolo_candidate_applicant_name'+ i +'').removeClass('errorValidation');

  $('#update_formSolo_candidate_first_name'+ i +'').removeClass('errorValidation');

}





$('#update_formSolo_total_fees').removeClass('errorValidation');

$('#update_formSolo_preferred_date').removeClass('errorValidation');

$('#update_formSolo_centre_name').removeClass('errorValidation');

$('#update_formSolo_applicant_email').removeClass('errorValidation');

$('#update_formSolo_applicant_phone_evening').removeClass('errorValidation');

$('#update_formSolo_applicant_phone_day').removeClass('errorValidation');

$('#update_formSolo_applicant_postcode').removeClass('errorValidation');

$('#update_formSolo_applicant_address').removeClass('errorValidation');

$('#update_formSolo_applicant_name').removeClass('errorValidation');



}



function ErrorDateFormatFormSolo() {





 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formSolo_candidate_id'+ i +'').length)

  {

   if($('#update_formSolo_candidate_date_of_birth'+ i +'').val() > getCurrentDate())

   {

    $('#update_formSolo_candidate_date_of_birth'+ i +'').addClass('errorValidation');

    $('#update_formSolo_candidate_date_of_birth'+ i +'').focus();

  }

}

}

alert("Harap masukkan format tanggal yang benar!");

}







function ErrorEmailFormatFormSolo() {









 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formSolo_candidate_id'+ i +'').length)



  {

   if (!validateEmail($('#update_formSolo_candidate_applicant_email'+ i +'').val()))

   {

    $('#update_formSolo_candidate_applicant_email'+ i +'').addClass('errorValidation');

    $('#update_formSolo_candidate_applicant_email'+ i +'').focus();

  }

}

}



if (!validateEmail($('#update_formSolo_applicant_email').val())) 

{

  $('#update_formSolo_applicant_email').addClass('errorValidation');

  $('#update_formSolo_applicant_email').focus();

}

alert("Harap masukkan format email yang benar!");

}





 //ERROR VALIDATION

 function ErrorEmptyFieldFormSolo() {





   /*DETAIL CANDIDATE*/

   for(var i = btnIdxUpdate; i>=0;i--)

   {

    if($('#update_formSolo_candidate_id'+ i +'').length)

    {

     if($('#update_formSolo_candidate_applicant_email'+ i +'').val() == "")

     {

      $('#update_formSolo_candidate_applicant_email'+ i +'').addClass('errorValidation');

      $('#update_formSolo_candidate_applicant_email'+ i +'').focus();

    }

    if($('#update_formSolo_candidate_applicant_name'+ i +'').val() == "")

    {

      $('#update_formSolo_candidate_applicant_name'+ i +'').addClass('errorValidation');

      $('#update_formSolo_candidate_applicant_name'+ i +'').focus();

    }

    if($('#update_formSolo_candidate_first_name'+ i +'').val() == "")

    {

      $('#update_formSolo_candidate_first_name'+ i +'').addClass('errorValidation');

      $('#update_formSolo_candidate_first_name'+ i +'').focus();

    }

  }

}



if($('#update_formSolo_total_fees').val() == "")

{

  $('#update_formSolo_total_fees').addClass('errorValidation');

  $('#update_formSolo_total_fees').focus();

}

if($('#update_formSolo_unavailable_date').val() == "")

{

  $('#update_formSolo_unavailable_date').addClass('errorValidation');

  $('#update_formSolo_unavailable_date').focus();

}

if($('#update_formSolo_centre_name').val() == "")

{

  $('#update_formSolo_centre_name').addClass('errorValidation');

  $('#update_formSolo_centre_name').focus();

}

if($('#update_formSolo_applicant_email').val() == "")

{

  $('#update_formSolo_applicant_email').addClass('errorValidation');

  $('#update_formSolo_applicant_email').focus();

}

if($('#update_formSolo_applicant_phone_evening').val() == "")

{

  $('#update_formSolo_applicant_phone_evening').addClass('errorValidation');

  $('#update_formSolo_applicant_phone_evening').focus();

}

if($('#update_formSolo_applicant_phone_day').val() == "")

{

  $('#update_formSolo_applicant_phone_day').addClass('errorValidation');

  $('#update_formSolo_applicant_phone_day').focus();

}

if($('#update_formSolo_applicant_postcode').val() == "")

{

  $('#update_formSolo_applicant_postcode').addClass('errorValidation');

  $('#update_formSolo_applicant_postcode').focus();

}

if($('#update_formSolo_applicant_address').val() == "")

{

  $('#update_formSolo_applicant_address').addClass('errorValidation');

  $('#update_formSolo_applicant_address').focus();

}

if($('#update_formSolo_applicant_name').val() == "")

{

  $('#update_formSolo_applicant_name').addClass('errorValidation');

  $('#update_formSolo_applicant_name').focus();

}



alert("Harap isi field yang ditandai !");



}



function ViewDataFormSolo(id) {

    // Fungsi internal untuk mencegah XSS
    function escapeHtml(text) {
        return text ? String(text).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[m]) : "-";
    }

    $body = $("body");
    $body.addClass("loading");

    $.post("../modal/admin/pendaftaran/sertifikasi/modalFormSolo.php", {}, function (data, status) {
        $("#active_modals").html(data);
        $("#view_formSolo_id").text(id);

        $.post(base_url_formSolo + "readFormSoloDetails.php", { id: id }, function (data, status) {
            
            var formSolo = JSON.parse(data);
            var master = formSolo[0]; // Data utama ada di index 0

            // 1. FILL MASTER DATA (Applicant & Exam Info)
            (master.exam_type) ? $("#view_formSolo_exam_type").text(master.exam_type) : $("#view_formSolo_exam_type").text("-");
            (master.form_submitted_time) ? $("#view_formSolo_submitted_time").text(master.form_submitted_time) : $("#view_formSolo_submitted_time").text("-");
            (master.genre_name) ? $("#view_formSolo_genre_form").text(master.genre_name) : $("#view_formSolo_genre_form").text("-");
            (master.payment_status) ? $("#view_formSolo_payment_status").text(master.payment_status) : $("#view_formSolo_payment_status").text("-");

            (master.applicant_name) ? $("#view_formSolo_applicant_name").text(master.applicant_name) : $("#view_formSolo_applicant_name").text("-");
            (master.applicant_address) ? $("#view_formSolo_applicant_address").text(master.applicant_address) : $("#view_formSolo_applicant_address").text("-");
            (master.applicant_postal_code) ? $("#view_formSolo_applicant_postcode").text(master.applicant_postal_code) : $("#view_formSolo_applicant_postcode").text("-");
            (master.applicant_phone) ? $("#view_formSolo_applicant_phone").text(master.applicant_phone) : $("#view_formSolo_applicant_phone").text("-");
            (master.applicant_country) ? $("#view_formSolo_applicant_country").text(master.applicant_country) : $("#view_formSolo_applicant_country").text("-");
            (master.applicant_city) ? $("#view_formSolo_applicant_city").text(master.applicant_city) : $("#view_formSolo_applicant_city").text("-");
            (master.applicant_region) ? $("#view_formSolo_applicant_region").text(master.applicant_region) : $("#view_formSolo_applicant_region").text("-");
            (master.applicant_email) ? $("#view_formSolo_applicant_email").text(master.applicant_email) : $("#view_formSolo_applicant_email").text("-");
            (master.first_time_status) ? $("#view_formSolo_first_time_status").text(master.first_time_status) : $("#view_formSolo_first_time_status").text("-");
            (master.exam_centre_name) ? $("#view_formSolo_centre_name").text(master.exam_centre_name) : $("#view_formSolo_centre_name").text("-");
            (master.show_exam_centre_name_status) ? $("#view_formSolo_show_exam_centre_name_status").text(master.show_exam_centre_name_status) : $("#view_formSolo_show_exam_centre_name_status").text("-");

            (master.exam_location) ? $("#view_formSolo_exam_location").text(master.exam_location) : $("#view_formSolo_exam_location").text("-");
            (master.agreement) ? $("#view_formSolo_agreement").text(master.agreement) : $("#view_formSolo_agreement").text("-");
            (master.preferred_date) ? $("#view_formSolo_preferred_date").text(master.preferred_date) : $("#view_formSolo_preferred_date").text("-");

            (master.teacher_name) ? $("#view_formSolo_teacher_name").text(master.teacher_name) : $("#view_formSolo_teacher_name").text("-");
            (master.teacher_qualification) ? $("#view_formSolo_teacher_qualification").text(master.teacher_qualification) : $("#view_formSolo_teacher_qualification").text("-");
            (master.school_name) ? $("#view_formSolo_school_name").text(master.school_name) : $("#view_formSolo_school_name").text("-");

            (master.total_fees) ? $("#view_formSolo_total_fees").text(master.total_fees) : $("#view_formSolo_total_fees").text("-");
            (master.agreement_date) ? $("#view_formSolo_agreement_date").text(master.agreement_date) : $("#view_formSolo_agreement_date").text("-");

            (master.special_need_candidate_first_name) ? $("#view_formSolo_special_need_candidate_first_name").text(master.special_need_candidate_first_name) : $("#view_formSolo_special_need_candidate_first_name").text("-");
            (master.special_need_candidate_middle_name) ? $("#view_formSolo_special_need_candidate_middle_name").text(master.special_need_candidate_middle_name) : $("#view_formSolo_special_need_candidate_middle_name").text("-");
            (master.special_need_candidate_last_name) ? $("#view_formSolo_special_need_candidate_last_name").text(master.special_need_candidate_last_name) : $("#view_formSolo_special_need_candidate_last_name").text("-");
            (master.special_need_info) ? $("#view_formSolo_special_need_info").text(master.special_need_info) : $("#view_formSolo_special_need_info").text("-");
            (master.special_need_requirement) ? $("#view_formSolo_special_need_requirement").text(master.special_need_requirement) : $("#view_formSolo_special_need_requirement").text("-");

            // 2. CANDIDATE LIST LOGIC
            var candidateContainer = $('#view_candidate_list_formSolo');
            candidateContainer.html(''); // Kosongkan container sebelum append data baru

            // Cek apakah ada data kandidat di array 'candidates' (disarankan) atau iterasi manual sesuai jumlah candidate_count
            var candidates = formSolo.candidates || []; 
            
            // Jika data pendaftaran berasal dari input manual (biasanya < 5) atau detail sudah di-loop di PHP
            if (candidates.length > 0 || formSolo.candidate_count > 0) {
                
                // Gunakan array candidates jika ada, jika tidak, kita buat array dari index formSolo[1...n]
                var listToDraw = candidates.length > 0 ? candidates : [];
                if(listToDraw.length === 0 && formSolo.candidate_count > 0){
                    for(var i=1; i <= formSolo.candidate_count; i++) {
                        listToDraw.push(formSolo[i]);
                    }
                }

                listToDraw.forEach((cand, index) => {
                    var no = index + 1;
                    var htmlList = `
                        <div class="candidate-section mb-4 p-3" style="border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                            <label class="font-weight-bold text-primary">KANDIDAT ${no} :</label>
                            
                            <div class="form-group">
                                <small>ID Pendaftaran Kandidat:</small>
                                <div class="form-control bg-light">${escapeHtml(cand.form_solo_candidate_id)}</div>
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
                                    <small>Email</small>
                                    <div class="form-control bg-light">${escapeHtml(cand.candidate_email)}</div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <small>Subject</small>
                                    <div class="form-control bg-light">${escapeHtml(cand.candidate_subject)}</div>
                                </div>
                                <div class="col-md-6">
                                    <small>Grade & Price</small>
                                    <div class="form-control bg-light">${escapeHtml(cand.candidate_grade)} ${cand.price_value_round ? ' - ' + RupiahConvert(cand.price_value_round) : ''}</div>
                                </div>
                            </div>
                        </div>`;
                    candidateContainer.append(htmlList);
                });
            }

            // 3. EXCEL FILE LOGIC (Untuk pendaftaran > 5 orang)
            if (master.uploaded_form) {
                var fileUrl = "../upload_file/registrasi/daftar_kandidat/" + master.uploaded_form;
                var htmlDownload = `
                    <div class="mt-3 p-3 text-center border" style="background-color: #f8f9fa; border-style: dashed !important;">
                        <p class="mb-2"><strong>File Registrasi (Jumlah > 5 Orang):</strong></p>
                        <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-success">
                            <i class="fas fa-file-excel"></i> Download Excel: ${master.uploaded_form}
                        </a>
                    </div>`;
                candidateContainer.append(htmlDownload);
            }

            $body.removeClass("loading");
            $("#view_modal_formSolo").modal("show");

        }).fail(function(xhr) {
            $body.removeClass("loading");
            alert('Error Data: ' + xhr.status + ". Gagal mengambil detail Solo.");
        });

    }).fail(function(xhr) {
        $body.removeClass("loading");
        alert('Error Modal: ' + xhr.status + ". Gagal memuat kerangka modal Solo.");
    });
}



// View data by id

function ViewDataFormSolo2(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormSolo.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formSolo').remove();



    $("#view_formSolo_id").text(id);



    $.post(base_url_formSolo + "readFormSoloDetails.php",

    {

     id:id

   },

   function (data, status) {

         // Parse json data

         var formSolo = JSON.parse(data);



         // Adding existing values to the modal popup fields

         (formSolo[0].exam_type) ? $("#view_formSolo_exam_type").text(formSolo[0].exam_type)  :  $("#view_formSolo_exam_type").text("-");

         (formSolo[0].form_submitted_time) ? $("#view_formSolo_submitted_time").text(formSolo[0].form_submitted_time)  :  $("#view_formSolo_submitted_time").text("-");

         (formSolo[0].genre_name) ? $("#view_formSolo_genre_form").text(formSolo[0].genre_name)  :  $("#view_formSolo_genre_form").text("-");   

         (formSolo[0].payment_status) ? $("#view_formSolo_payment_status").text(formSolo[0].payment_status)  :  $("#view_formSolo_payment_status").text("-");



         // APPLICANT DETAIL

         (formSolo[0].applicant_name) ? $("#view_formSolo_applicant_name").text(formSolo[0].applicant_name)  :  $("#view_formSolo_applicant_name").text("-");

         (formSolo[0].applicant_address) ? $("#view_formSolo_applicant_address").text(formSolo[0].applicant_address)  :  $("#view_formSolo_applicant_address").text("-");

         (formSolo[0].applicant_postcode) ? $("#view_formSolo_applicant_postcode").text(formSolo[0].applicant_postcode)  :  $("#view_formSolo_applicant_postcode").text("-");

         (formSolo[0].applicant_phone_day) ? $("#view_formSolo_applicant_phone_day").text(formSolo[0].applicant_phone_day)  :  $("#view_formSolo_applicant_phone_day").text("-");

         (formSolo[0].applicant_phone_evening) ? $("#view_formSolo_applicant_phone_evening").text(formSolo[0].applicant_phone_evening)  :  $("#view_formSolo_applicant_phone_evening").text("-");

         (formSolo[0].applicant_email) ? $("#view_formSolo_applicant_email").text(formSolo[0].applicant_email)  :  $("#view_formSolo_applicant_email").text("-");

         (formSolo[0].first_time_status) ? $("#view_formSolo_first_time_status").text(formSolo[0].first_time_status)  :  $("#view_formSolo_first_time_status").text("-");



         // ABOUT EXAM

         (formSolo[0].centre_name) ? $("#view_formSolo_centre_name").text(formSolo[0].centre_name)  :  $("#view_formSolo_centre_name").text("-");

         (formSolo[0].exam_date) ? $("#view_formSolo_exam_date").text(formSolo[0].exam_date)  :  $("#view_formSolo_exam_date").text("-");

         (formSolo[0].exam_type) ? $("#view_formSolo_exam_type").text(formSolo[0].exam_type)  :  $("#view_formSolo_exam_type").text("-");

         (formSolo[0].unavailable_date) ? $("#view_formSolo_unavailable_date").text(formSolo[0].unavailable_date)  :  $("#view_formSolo_unavailable_date").text("-");

         

         // TEACHER AND SCHOOL NAME

         (formSolo[0].teacher_name) ? $("#view_formSolo_teacher_name").text(formSolo[0].teacher_name)  :  $("#view_formSolo_teacher_name").text("-");

         (formSolo[0].teacher_qualification) ? $("#view_formSolo_teacher_qualification").text(formSolo[0].teacher_qualification)  :  $("#view_formSolo_teacher_qualification").text("-");

         (formSolo[0].school_name) ? $("#view_formSolo_school_name").text(formSolo[0].school_name)  :  $("#view_formSolo_school_name").text("-");

         

         // TOTAL FEE & SIGNATURE

         (formSolo[0].total_fees) ? $("#view_formSolo_total_fees").text(formSolo[0].total_fees)  :  $("#view_formSolo_total_fees").text("-");

         (formSolo[0].agreement_date) ? $("#view_formSolo_agreement_date").text(formSolo[0].agreement_date)  :  $("#view_formSolo_agreement_date").text("-");



         // APPLICANT DETAIL

         (formSolo[0].special_need_candidate_name) ? $("#view_formSolo_special_need_candidate_name").text(formSolo[0].special_need_candidate_name)  :  $("#view_formSolo_special_need_candidate_name").text("-");

         (formSolo[0].special_need_info) ? $("#view_formSolo_special_need_info").text(formSolo[0].special_need_info)  :  $("#view_formSolo_special_need_info").text("-");

         (formSolo[0].special_need_requirement) ? $("#view_formSolo_special_need_requirement").text(formSolo[0].special_need_requirement)  :  $("#view_formSolo_special_need_requirement").text("-");

         (formSolo[0].braille_certificate) ? $("#view_formSolo_braille_certificate").text(formSolo[0].braille_certificate)  :  $("#view_formSolo_braille_certificate").text("-");



         // CANDIDATE <= 5

         if(formSolo.candidate_count > 0)

         {              

         	$('#view_candidate_list_formSolo') .append("<div id='view_candidates_formSolo'></div>");



         	for(var i = 0; i<formSolo.candidate_count; i++)

         	{

         		var no = parseInt(i)+1;

         		$('#view_candidates_formSolo').append("<div id='viewListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

         		$('#viewListBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formSolo_candidate_id"+ i +"' id='view_formSolo_candidate_id"+ i +"' class='form-control'>");               

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[1+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_first_name"+ i +"' id='view_formSolo_candidate_first_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[2+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_middle_name"+ i +"' id='view_formSolo_candidate_middle_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[3+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_last_name"+ i +"' id='view_formSolo_candidate_last_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[4+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_date_of_birth"+ i +"' id='view_formSolo_candidate_date_of_birth"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_gender"+ i +"' id='view_formSolo_candidate_gender"+ i +"' class='form-control'>");  
        
            $('#viewListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_permit"+ i +"' id='view_formSolo_candidate_permit"+ i +"' class='form-control'>");  

            $('#viewListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_exam_techniques"+ i +"' id='view_formSolo_exam_techniques"+ i +"' class='form-control'>");  



         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[6+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_exam_location"+ i +"' id='view_formSolo_candidate_exam_location"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[7+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_examination"+ i +"' id='view_formSolo_candidate_examination"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[8+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_price"+ i +"' id='view_formSolo_candidate_price"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[9+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_administration_fee"+ i +"' id='view_formSolo_candidate_administration_fee"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[10+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_teacher_name"+ i +"' id='view_formSolo_candidate_teacher_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[11+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_show_teacher_name_status"+ i +"' id='view_formSolo_candidate_show_teacher_name_status"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[12+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_applicant_name"+ i +"' id='view_formSolo_candidate_applicant_name"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[13+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_school_name"+ i +"' id='view_formSolo_candidate_school_name"+ i +"' class='form-control'>");

         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[14+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_show_school_name_status"+ i +"' id='view_formSolo_candidate_show_school_name_status"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<small>"+ formSolo[15+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_applicant_email"+ i +"' id='view_formSolo_candidate_applicant_email"+ i +"' class='form-control'>");



         		$('#viewListBtn'+ i +'').append("<hr class='mt-5'>");



               // SET DATA

               (formSolo[i+1].form_solo_candidate_id) ? $("#view_formSolo_candidate_id"+ i +"").text(formSolo[i+1].form_solo_candidate_id)  :  $("#view_formSolo_candidate_id"+ i +"").text("-");               

               (formSolo[i+1].candidate_first_name) ? $("#view_formSolo_candidate_first_name"+ i +"").text(formSolo[i+1].candidate_first_name)  :  $("#view_formSolo_candidate_first_name"+ i +"").text("-");

               (formSolo[i+1].candidate_middle_name) ? $("#view_formSolo_candidate_middle_name"+ i +"").text(formSolo[i+1].candidate_middle_name)  :  $("#view_formSolo_candidate_middle_name"+ i +"").text("-");

               (formSolo[i+1].candidate_last_name) ? $("#view_formSolo_candidate_last_name"+ i +"").text(formSolo[i+1].candidate_last_name)  :  $("#view_formSolo_candidate_last_name"+ i +"").text("-");

               (formSolo[i+1].candidate_date_of_birth) ? $("#view_formSolo_candidate_date_of_birth"+ i +"").text(formSolo[i+1].candidate_date_of_birth)  :  $("#view_formSolo_candidate_date_of_birth"+ i +"").text("-");

               (formSolo[i+1].candidate_gender) ? $("#view_formSolo_candidate_gender"+ i +"").text(formSolo[i+1].candidate_gender)  :  $("#view_formSolo_candidate_gender"+ i +"").text("-"); 
             
               (formSolo[i+1].candidate_permit) ? $("#view_formSolo_candidate_permit"+ i +"").text(formSolo[i+1].candidate_permit)  :  $("#view_formSolo_candidate_permit"+ i +"").text("-"); 

               (formSolo[i+1].exam_techniques) ? $("#view_formSolo_exam_techniques"+ i +"").text(formSolo[i+1].exam_techniques)  :  $("#view_formSolo_exam_techniques"+ i +"").text("-"); 

               

               (formSolo[i+1].exam_location) ? $("#view_formSolo_candidate_exam_location"+ i +"").text(formSolo[i+1].exam_location)  :  $("#view_formSolo_candidate_exam_location"+ i +"").text("-");

               (formSolo[i+1].examination) ? $("#view_formSolo_candidate_examination"+ i +"").text(formSolo[i+1].examination)  :  $("#view_formSolo_candidate_examination"+ i +"").text("-");

               (formSolo[i+1].price) ? $("#view_formSolo_candidate_price"+ i +"").text(formSolo[i+1].price)  :  $("#view_formSolo_candidate_price"+ i +"").text("-");

               (formSolo[i+1].administration_fee) ? $("#view_formSolo_candidate_administration_fee"+ i +"").text(formSolo[i+1].administration_fee)  :  $("#view_formSolo_candidate_administration_fee"+ i +"").text("-");

               

               (formSolo[i+1].teacher_name) ? $("#view_formSolo_candidate_teacher_name"+ i +"").text(formSolo[i+1].teacher_name)  :  $("#view_formSolo_candidate_teacher_name"+ i +"").text("-");

               (formSolo[i+1].show_teacher_name_status) ? $("#view_formSolo_candidate_show_teacher_name_status"+ i +"").text(formSolo[i+1].show_teacher_name_status)  :  $("#view_formSolo_candidate_show_teacher_name_status"+ i +"").text("-");

               (formSolo[i+1].school_name) ? $("#view_formSolo_candidate_school_name"+ i +"").text(formSolo[i+1].school_name)  :  $("#view_formSolo_candidate_school_name"+ i +"").text("-");

               (formSolo[i+1].show_school_name_status) ? $("#view_formSolo_candidate_show_school_name_status"+ i +"").text(formSolo[i+1].show_school_name_status)  :  $("#view_formSolo_candidate_show_school_name_status"+ i +"").text("-");



               (formSolo[i+1].applicant_name) ? $("#view_formSolo_candidate_applicant_name"+ i +"").text(formSolo[i+1].applicant_name)  :  $("#view_formSolo_candidate_applicant_name"+ i +"").text("-");

               (formSolo[i+1].applicant_email) ? $("#view_formSolo_candidate_applicant_email"+ i +"").text(formSolo[i+1].applicant_email)  :  $("#view_formSolo_candidate_applicant_email"+ i +"").text("-");

             }

           }

           else

           {

            // CANDIDATE > 5

            $('#view_candidate_list_formSolo') .append("<div id='view_candidates_formSolo'></div>");

            $('#view_candidates_formSolo') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formSolo_uploaded_form_url'><label name='view_formSolo_uploaded_form' id='view_formSolo_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formSolo[0].uploaded_form) ? $("#view_formSolo_uploaded_form").text(formSolo[0].uploaded_form) && $("#view_formSolo_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formSolo[0].uploaded_form)  :  $("#view_formSolo_uploaded_form").text("-") && $("#view_formSolo_uploaded_form_url").attr("href", "#");

          }

          $body.removeClass("loading");

        })

.fail(function(xhr, status, error) {

	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formSolo").modal("show");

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



function ViewDataFormSoloReceipt(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormSolo.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formSolo_receipt').remove();

    $.post(base_url_formSolo + "readFormSoloDetails.php",

    {

     id:id

   },

   function (data, status) {

         // Parse json data

         var formSolo = JSON.parse(data);

         $("#view_formSolo_id_receipt").text(id);

         // Adding existing values to the modal popup fields

         

         // (formSolo[0].payment_status) ? $("#view_formSolo_payment_status_receipt").text(formSolo[0].payment_status)  :  $("#view_formSolo_payment_status_receipt").text("-");

         // CANDIDATE <= 5

         if(formSolo.candidate_count > 0)

         {  

          $('#view_candidate_list_formSolo_receipt') .append("<div id='view_candidates_formSolo_receipt'></div>");

          for(var i = 0; i<formSolo.candidate_count; i++)

          {

           var no = parseInt(i)+1;

           $('#view_candidates_formSolo_receipt').append("<div id='viewListReceiptBtn"+ i +"' class='form-group candidate_list_receipt'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

               // $('#viewListReceiptBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formSolo_candidate_id"+ i +"' id='view_formSolo_candidate_id"+ i +"' class='form-control'>");               

               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formSolo[1+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_first_name"+ i +"' id='view_formSolo_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append(

                "  <div class='row'> "+

                "<div class='col'>"+

                "<div>Grade & Fee - <span id='view_formSolo_candidate_grade_receipt"+ i +"'></span></div><div>Administration Fee</div>" +

                "</div>"+

                "<div class='col text-right pr-5'>"+

                "<div id='view_formSolo_candidate_price_receipt"+ i +"'></div><div id='view_formSolo_candidate_admin_fee_receipt"+ i +"'></div>"+

                "</div>"+

                "</div>");



               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formSolo[1+formSolo.candidate_count].content_name +"</small><label name='view_formSolo_candidate_first_name"+ i +"' id='view_formSolo_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append("<div class='mt-4'></div>");





               // SET DATA

               (formSolo[i+1].candidate_grade) ? $("#view_formSolo_candidate_grade_receipt"+ i +"").text(formSolo[i+1].candidate_grade)  :  $("#view_formSolo_candidate_grade_receipt"+ i +"").text("-");               

               (formSolo[i+1].price_value_round) ? $("#view_formSolo_candidate_price_receipt"+ i +"").text(RupiahConvert(formSolo[i+1].price_value_round))  :  $("#view_formSolo_candidate_price_receipt"+ i +"").text("-");  

               (formSolo[0].administration_fee) ? $("#view_formSolo_candidate_admin_fee_receipt"+ i +"").text(RupiahConvert(formSolo[0].administration_fee))  :  $("#view_formSolo_candidate_admin_fee_receipt"+ i +"").text("-");               



               // (formSolo[i+1].candidate_first_name) ? $("#view_formSolo_candidate_first_name"+ i +"").text(formSolo[i+1].candidate_first_name)  :  $("#view_formSolo_candidate_first_name"+ i +"").text("-");

             }

             $('#view_candidates_formSolo_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm font-weight-bold'>"+

               "<div>Subtotal:</div>" +

               "</div>"+

               "<div class='col-sm font-weight-bold text-right pr-5'>"+

               "<div id='view_formSolo_transaction_subtotal_receipt'></div>"+

               "</div>"+

               "</div>");

             $('#view_candidates_formSolo_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm  text-muted'>"+

               "<h4><b>Order Total:</b></h4>" +

               "</div>"+

               "<div class='col-sm text-right text-muted pr-5'>"+

               "<h4><b id='view_formSolo_order_subtotal_receipt'></b></h4>"+

               "</div>"+

               "</div>");

             (formSolo.subtotal) ? $("#view_formSolo_transaction_subtotal_receipt").text(RupiahConvert(formSolo.subtotal)) && $("#view_formSolo_order_subtotal_receipt").text(RupiahConvert(formSolo.subtotal))  :  $("#view_formSolo_transaction_subtotal_receipt").text("-") && $("#view_formSolo_order_subtotal_receipt").text("-");  





           }

           else

           {

            // CANDIDATE > 5

            $('#view_candidate_list_formSolo_receipt') .append("<div id='view_candidates_formSolo'></div>");

            $('#view_candidates_formSolo') .append("<b class='text-muted'>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</b><a href='' target='_blank' id='view_formSolo_uploaded_form_url'><label name='view_formSolo_uploaded_form' id='view_formSolo_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formSolo[0].uploaded_form) ? $("#view_formSolo_uploaded_form").text(formSolo[0].uploaded_form) && $("#view_formSolo_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formSolo[0].uploaded_form)  :  $("#view_formSolo_uploaded_form").text("-") && $("#view_formSolo_uploaded_form_url").attr("href", "#");

          }



          (formSolo[0].form_submitted_time) ? $("#view_formSolo_submitted_time_receipt").text(formSolo[0].form_submitted_time)  :  $("#view_formSolo_submitted_time_receipt").text("-");

          (formSolo[0].genre_name) ? $("#view_formSolo_genre_form_receipt").text(formSolo[0].genre_name)  :  $("#view_formSolo_genre_form_receipt").text("-");   

          (formSolo.subtotal) ? $("#view_formSolo_subtotal_receipt").text(RupiahConvert(formSolo.subtotal))  :  $("#view_formSolo_subtotal_receipt").text("-");  

          (formSolo[0].uploaded_payment_proof) ? $("#view_formSolo_payment_proof_receipt").text(formSolo[0].uploaded_payment_proof) && $("#view_formSolo_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formSolo[0].uploaded_payment_proof)  :  $("#view_formSolo_payment_proof_receipt").text("-") && $("#view_formSolo_payment_proof_receipt_url").attr("href", "#");



          /* DONWLOAD BUTTON */

          var urlFormSoloPDF = '../function/admin/pendaftaran/sertifikasi/form-solo/getFormSoloReceiptPDF.php?id_pendaftaran=' + $('#view_formSolo_id_receipt').text() +'';

          

          $("#btn_formSolo_download_pdf").attr("href", urlFormSoloPDF);



          $body.removeClass("loading");

        })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formSolo_receipt").modal("show");

    })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});   



}





function DeleteFormSolo(id, genre, type) {



	$body = $("body");

	$body.addClass("loading");



	var conf = confirm("Anda yakin ingin menghapus record data form ini?");

	if (conf == true) {

    DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_solo", "form_solo_id");

    DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_solo", "form_solo_id");

    $.post(base_url_formSolo + "deleteFormSolo.php", {

     id: id

   },

   function (data, status) {

         // if(data == "success")

         // {

         	$body.removeClass("loading");

         	alert("Sukses menghapus data!");

                  // reload formSolo by using readRecords();

                  readRecordsFormSolo(genre,type);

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

// 		RemoveClassFormSolo();

// 		var status = "success";

// 		var candidates = document.querySelectorAll("#update_candidates_formSolo input");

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



function ChangeFormSoloStatus(id, stat, genre, form)

{

  $body = $("body");

  $body.addClass("loading");

  revenueId = revenue_id_global;

  var status = stat.value;

  var keyword = $('#formSoloSearch').val();

  var selectedClm = $('#formSoloFilter').val();

  var dataCount = $('#formSoloDataCount').val();

  var color = $('option:selected', $(stat)).attr('formSolo_status_color');

  var conf = confirm("Anda yakin ingin mengubah status Form Solo ini?");



  if (conf == true) 

  {

   $.post(base_url_formSolo + "updateFormSoloStatus.php", {

    id: id,

    status: status

  },

  function (data, status) {

    readRecordsFormSolo(genre, form);

    alert("Sukses mengubah status Form Solo!");

    $body.removeClass("loading");

         // $.get(base_url_formSolo + "readFormSoloRecords.php",{

         //    keyword: keyword,

         //    selectedClm: selectedClm,

         //    revenueId: revenueId,

         //    dataCount:dataCount



         // },function(data){

         //    $('.records_content').html(data);

         //    $('#formSoloFilter').val(selectedClm);

         //    $('#formSoloDataCount').val(dataCount);

         //    $body.removeClass("loading");

         // });

       })

   .fail(function(xhr, status, error) {

     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

   });

 }









 else

 {

   readRecordsFormSolo();

   $body.removeClass("loading");

 }

   // $('#formSoloFilter').val(selectedClm);

   // $('#formSoloDataCount').val(dataCount);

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



    $.post(base_url_formSolo + "readFormSoloDetails.php",

    {

      id:id

    },

    function (data, status) {

      var formSolo = JSON.parse(data);

      var no = parseInt(numCandidates)+1;





      $('#update_candidates_formSolo').append("<div id='updateListBtn"+ button_nums +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT BARU :</label><br></div>");

         		// $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div><br>");               

         		$('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ button_nums +");>x</button></div><br>");               



         		$('#updateListBtn'+ button_nums +'').append("<label hidden name='update_formSolo_candidate_id"+ button_nums +"' id='update_formSolo_candidate_id"+ button_nums +"' class='form-control'>");               

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[1+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_first_name"+ button_nums +"' id='update_formSolo_candidate_first_name"+ button_nums +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[2+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_middle_name"+ button_nums +"' id='update_formSolo_candidate_middle_name"+ button_nums +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[3+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_last_name"+ button_nums +"' id='update_formSolo_candidate_last_name"+ button_nums +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[4+formSolo.candidate_count].content_name +"</small><input type='date' name='update_formSolo_candidate_date_of_birth"+ button_nums +"' id='update_formSolo_candidate_date_of_birth"+ button_nums +"' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formSolo_candidate_gender"+ button_nums +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formSolo_candidate_gender"+ button_nums +"'>Perempuan</label><br>");  
          
            $('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iya' name='update_formSolo_candidate_permit"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formSolo_candidate_permit"+ button_nums +"'>Tidak</label><br>");  

            $('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><input type='date' name='update_formSolo_exam_techniques"+ button_nums +"' id='update_formSolo_exam_techniques"+ button_nums +"' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[6+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formSolo_candidate_exam_location"+ button_nums +"' id='update_formSolo_candidate_exam_location"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[7+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formSolo_candidate_examination"+ button_nums +"' id='update_formSolo_candidate_examination"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[8+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formSolo_candidate_price"+ button_nums +"' id='update_formSolo_candidate_price"+ button_nums +"'></select>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[9+formSolo.candidate_count].content_name +"</small><input type='text' disabled name='update_formSolo_candidate_administration_fee"+ button_nums +"' id='update_formSolo_candidate_administration_fee"+ button_nums +"' maxlength='15' value='100000' class='form-control' >");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[10+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_teacher_name"+ button_nums +"' id='update_formSolo_candidate_teacher_name"+ button_nums +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[11+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formSolo_candidate_show_teacher_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formSolo_candidate_show_teacher_name_status"+ button_nums +"'>Tidak</label><br>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[12+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_applicant_name"+ button_nums +"' id='update_formSolo_candidate_applicant_name"+ button_nums +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[13+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_school_name"+ button_nums +"' id='update_formSolo_candidate_school_name"+ button_nums +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[14+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formSolo_candidate_show_school_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formSolo_candidate_show_school_name_status"+ button_nums +"'>Tidak</label><br>");

         		$('#updateListBtn'+ button_nums +'').append("<small>"+ formSolo[15+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_applicant_email"+ button_nums +"' id='update_formSolo_candidate_applicant_email"+ button_nums +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");



         		$('#updateListBtn'+ button_nums +'').append("<hr class='mt-5'>");



             document.getElementById('update_formSolo_candidate_date_of_birth'+ button_nums +'').valueAsDate = new Date();





             /* GET LOCATION LIST */

             $.post(base_url_formSolo + "readFormSoloExamLocationSelect.php", 

             {

             },

             function (data, status) {   

              $("#update_formSolo_candidate_exam_location"+ button_nums +"").html(data);

            }

            );



             /* GET EXAM SUITE LIST */

             $.post(base_url_formSolo + "readFormSoloExaminationSelect.php", 

             {

             },

             function (data, status) {  

              $("#update_formSolo_candidate_examination"+ button_nums +"").html(data);

            }

            );



             /* GET PRICE LIST */

             $.post(base_url_formSolo + "readFormSoloPriceSelect.php", 

             {

             },

             function (data, status) {   

              $("#update_formSolo_candidate_price"+ button_nums +"").html(data);



            }

            );

           });

btnIdxUpdate++;



}





// Read record by id

function GetFormSoloDetails(id) {



   // Add user id to the hidden field for future usage

   $("#update_formSolo_id").val(id);

   $('#update_candidates_formSolo').remove();

   

   $body = $("body");

   $body.addClass("loading");



   $.post(base_url_formSolo + "readFormSoloDetails.php",

   {

   	id:id

   },

   function (data, status) {

   	var formSolo = JSON.parse(data);



         // Adding existing values to the modal popup fields

         $("#update_formSolo_submitted_time").val(formSolo[0].form_submitted_time);

         $("#update_formSolo_genre_form").val(formSolo[0].genre_name);

         $("#update_formSolo_payment_status").val(formSolo[0].payment_status);





         // APPLICANT DETAIL

         $("#update_formSolo_applicant_name").val(formSolo[0].applicant_name);

         $("#update_formSolo_applicant_address").val(formSolo[0].applicant_address);

         $("#update_formSolo_applicant_postcode").val(formSolo[0].applicant_postcode);

         $("#update_formSolo_applicant_phone_day").val(formSolo[0].applicant_phone_day);

         $("#update_formSolo_applicant_phone_evening").val(formSolo[0].applicant_phone_evening);

         $("#update_formSolo_applicant_email").val(formSolo[0].applicant_email);

         $("input[name=update_formSolo_first_time_status][value=" + formSolo[0].first_time_status + "]").prop('checked', true);



         // ABOUT EXAM

         $("#update_formSolo_centre_name").val(formSolo[0].centre_name);

         $("#update_formSolo_exam_date").val(formSolo[0].exam_date);

         $("input[name=update_formSolo_exam_type][value=" + formSolo[0].exam_type + "]").prop('checked', true);

         $("#update_formSolo_unavailable_date").val(formSolo[0].unavailable_date);

         

         // TEACHER AND SCHOOL NAME

         $("#update_formSolo_teacher_name").val(formSolo[0].teacher_name);

         $("#update_formSolo_teacher_qualification").val(formSolo[0].teacher_qualification);

         $("#update_formSolo_school_name").val(formSolo[0].school_name);

         

         // TOTAL FEE & SIGNATURE

         $("#update_formSolo_total_fees").val(formSolo[0].total_fees);

         $("#update_formSolo_agreement_date").val(formSolo[0].agreement_date);



         // APPLICANT DETAIL

         $("#update_formSolo_special_need_candidate_name").val(formSolo[0].special_need_candidate_name);

         $("#update_formSolo_special_need_info").val(formSolo[0].special_need_info);

         $("#update_formSolo_special_need_requirement").val(formSolo[0].special_need_requirement);

         $("input[name=update_formSolo_braille_certificate][value=" + formSolo[0].braille_certificate + "]").prop('checked', true);





         btnIdxUpdate = formSolo.candidate_count;  



         $('#update_candidate_list_formSolo') .append("<div id='update_candidates_formSolo'></div>");



         $('#update_candidates_formSolo').append("<h5>  Jika kandidat peserta lebih dari 5 orang :</h5>");

         $('#update_candidates_formSolo').append("<label>File Registrasi yang Diunggah:</label><a href='' target='_blank' id='update_formSolo_uploaded_form_url'><input type='text' name='update_formSolo_uploaded_form' id='update_formSolo_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></a>");

         $('#update_candidates_formSolo').append("<input type='file' style='margin-bottom: 15px' name='update_formSolo_uploaded_form_file' id='update_formSolo_uploaded_form_file'  class='form-control-file filestyle' data-text='Ubah File' data-btnClass='btn-primary'>");

         $('#update_candidates_formSolo').append("<hr class='mt-5'>");

         $("#update_formSolo_uploaded_form").val(formSolo[0].uploaded_form) && $("#update_formSolo_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formSolo[0].uploaded_form);

         $("#update_formSolo_uploaded_form_file").filestyle({text: "Update/Upload File Baru"});



         // CANDIDATE <= 5

         if(formSolo.candidate_count > 0)

         { 

          $('#update_candidates_formSolo').append("<h5> Jika kandidat peserta berjumlah 1 - 5 orang :</h5>");



          for(var i = 0; i<formSolo.candidate_count; i++)

          {

           var no = parseInt(i)+1;  

           $('#update_candidates_formSolo').append("<div id='updateListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

         		// $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div><br>");               

         		$('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ i +");>x</button></div><br>");               



         		$('#updateListBtn'+ i +'').append("<small>ID Kandidat:</small><input disabled type='text' name='update_formSolo_candidate_id"+ i +"' id='update_formSolo_candidate_id"+ i +"' class='form-control'>");               

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[1+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_first_name"+ i +"' id='update_formSolo_candidate_first_name"+ i +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[2+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_middle_name"+ i +"' id='update_formSolo_candidate_middle_name"+ i +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[3+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_last_name"+ i +"' id='update_formSolo_candidate_last_name"+ i +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[4+formSolo.candidate_count].content_name +"</small><input type='date' name='update_formSolo_candidate_date_of_birth"+ i +"' id='update_formSolo_candidate_date_of_birth"+ i +"' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formSolo_candidate_gender"+ i +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formSolo_candidate_gender"+ i +"'>Perempuan</label><br>");  
      
            $('#updateListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iya' name='update_formSolo_candidate_permit"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formSolo_candidate_permit"+ i +"'>Tidak</label><br>");  

            $('#updateListBtn'+ i +'').append("<small>"+ formSolo[5+formSolo.candidate_count].content_name +"</small><input type='date' name='update_formSolo_exam_techniques"+ i +"' id='update_formSolo_exam_techniques"+ i +"' class='form-control'>");



         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[6+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formSolo_candidate_exam_location"+ i +"' id='update_formSolo_candidate_exam_location"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[7+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formSolo_candidate_examination"+ i +"' id='update_formSolo_candidate_examination"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[8+formSolo.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formSolo_candidate_price"+ i +"' id='update_formSolo_candidate_price"+ i +"'></select>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[9+formSolo.candidate_count].content_name +"</small><input type='text' disabled name='update_formSolo_candidate_administration_fee"+ i +"' id='update_formSolo_candidate_administration_fee"+ i +"' maxlength='15' value='100000' class='form-control' >");



         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[10+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_teacher_name"+ i +"' id='update_formSolo_candidate_teacher_name"+ i +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[11+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formSolo_candidate_show_teacher_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formSolo_candidate_show_teacher_name_status"+ i +"'>Tidak</label><br>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[12+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_applicant_name"+ i +"' id='update_formSolo_candidate_applicant_name"+ i +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[13+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_school_name"+ i +"' id='update_formSolo_candidate_school_name"+ i +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[14+formSolo.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formSolo_candidate_show_school_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formSolo_candidate_show_school_name_status"+ i +"'>Tidak</label><br>");

         		$('#updateListBtn'+ i +'').append("<small>"+ formSolo[15+formSolo.candidate_count].content_name +"</small><input type='text' name='update_formSolo_candidate_applicant_email"+ i +"' id='update_formSolo_candidate_applicant_email"+ i +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");







         		$('#updateListBtn'+ i +'').append("<hr class='mt-5'>");





         		/* GET LOCATION LIST */

         		$.post(base_url_formSolo + "readFormSoloExamLocationSelect.php", 

         		{

         		},

         		function (data, status) {   

         			$(".form_select_exam_location").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formSolo.candidate_count; i++)

         			{

         				$("#update_formSolo_candidate_exam_location"+ i +"").val(formSolo[i+1].exam_location);

         			}

         		}

         		);



         		/* GET EXAM SUITE LIST */

         		$.post(base_url_formSolo + "readFormSoloExaminationSelect.php", 

         		{

         		},

         		function (data, status) {  

         			$(".form_select_examination").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formSolo.candidate_count; i++)

         			{

         				$("#update_formSolo_candidate_examination"+ i +"").val(formSolo[i+1].examination);

         			}

         		}

         		);



         		/* GET PRICE LIST */

         		$.post(base_url_formSolo + "readFormSoloPriceSelect.php", 

         		{

         		},

         		function (data, status) {   

         			$(".form_select_price").html(data);

         			/*SET DATA*/

         			for(var i = 0; i<formSolo.candidate_count; i++)

         			{

         				$("#update_formSolo_candidate_price"+ i +"").val(formSolo[i+1].price);

         			}

         		}

         		);



             /*SET DATA*/

             $("#update_formSolo_candidate_id"+ i +"").val(formSolo[i+1].form_solo_candidate_id);               

             $("#update_formSolo_candidate_first_name"+ i +"").val(formSolo[i+1].candidate_first_name);

             $("#update_formSolo_candidate_middle_name"+ i +"").val(formSolo[i+1].candidate_middle_name);

             $("#update_formSolo_candidate_last_name"+ i +"").val(formSolo[i+1].candidate_last_name);

             $("#update_formSolo_candidate_date_of_birth"+ i +"").val(formSolo[i+1].candidate_date_of_birth);

             $("input[name=update_formSolo_candidate_gender"+ i +"][value=" + formSolo[i+1].candidate_gender + "]").prop('checked', true);

             $("input[name=update_formSolo_candidate_permit"+ i +"][value=" + formSolo[i+1].candidate_permit + "]").prop('checked', true);

             $("#update_formSolo_exam_techniques"+ i +"").val(formSolo[i+1].exam_techniques);



             $("#update_formSolo_candidate_administration_fee"+ i +"").val(formSolo[i+1].administration_fee);



             $("#update_formSolo_candidate_teacher_name"+ i +"").val(formSolo[i+1].teacher_name);

             $("input[name=update_formSolo_candidate_show_teacher_name_status"+ i +"][value=" + formSolo[i+1].show_teacher_name_status + "]").prop('checked', true);

             $("#update_formSolo_candidate_school_name"+ i +"").val(formSolo[i+1].school_name);

             $("input[name=update_formSolo_candidate_show_school_name_status"+ i +"][value=" + formSolo[i+1].show_school_name_status + "]").prop('checked', true);



             $("#update_formSolo_candidate_applicant_name"+ i +"").val(formSolo[i+1].applicant_name);

             $("#update_formSolo_candidate_applicant_email"+ i +"").val(formSolo[i+1].applicant_email);



           }



         }

         $body.removeClass("loading");

       }

       )

.fail(function(xhr, status, error) {

	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});



   //  Open modal popup

   $("#update_modal_formSolo").modal("show");

 }



 function UpdateFormSoloDetails()

 {

   $body = $("body");

   $body.addClass("loading");







   var form = $('#modalFormUpdateFormSolo')[0]; 

   var formData = new FormData(form);





   formData.append("update_formSolo_payment_status", $("#update_formSolo_payment_status").val());

   formData.append("update_formSolo_genre_form", $("#update_formSolo_genre_form").val());

   formData.append("update_formSolo_first_time_status", $('input[name=update_formSolo_first_time_status]:checked').val());

   formData.append("update_formSolo_exam_type", $('input[name=update_formSolo_exam_type]:checked').val());

   formData.append("update_formSolo_braille_certificate", $('input[name=update_formSolo_braille_certificate]:checked').val());



   var buttons = document.querySelectorAll("#update_candidates_formSolo .candidate_list");

   

   var form_solo_candidate_id = [];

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

    if($('#update_formSolo_candidate_id'+ i +'').length)

    {

     form_solo_candidate_id.push($('#update_formSolo_candidate_id'+ i +'').val());

     candidate_first_name.push($('#update_formSolo_candidate_first_name'+ i +'').val());

     candidate_middle_name.push($('#update_formSolo_candidate_middle_name'+ i +'').val());

     candidate_last_name.push($('#update_formSolo_candidate_last_name'+ i +'').val());

     candidate_date_of_birth.push($('#update_formSolo_candidate_date_of_birth'+ i +'').val());

     candidate_gender.push($('input[name=update_formSolo_candidate_gender'+ i +']:checked').val());

     candidate_permit.push($('input[name=update_formSolo_candidate_permit'+ i +']:checked').val());

     exam_techniques.push($('#update_formSolo_exam_techniques'+ i +'').val());



     exam_location.push($('#update_formSolo_candidate_exam_location'+ i +'').val());

     examination.push($('#update_formSolo_candidate_examination'+ i +'').val());

     price.push($('#update_formSolo_candidate_price'+ i +'').val());

     administration_fee.push($('#update_formSolo_candidate_administration_fee'+ i +'').val());



     teacher_name.push($('#update_formSolo_candidate_teacher_name'+ i +'').val());

     show_teacher_name_status.push($('input[name=update_formSolo_candidate_show_teacher_name_status'+ i +']:checked').val());

     school_name.push($('#update_formSolo_candidate_school_name'+ i +'').val());

     show_school_name_status.push($('input[name=update_formSolo_candidate_show_school_name_status'+ i +']:checked').val());

     applicant_name.push($('#update_formSolo_candidate_applicant_name'+ i +'').val());

     applicant_email.push($('#update_formSolo_candidate_applicant_email'+ i +'').val());

   }

 }



 for (var i = 0; i < form_solo_candidate_id.length; i++) {



  formData.append("update_formSolo_candidate_id[]", form_solo_candidate_id[i]);

  formData.append("update_formSolo_candidate_first_name[]", candidate_first_name[i]);

  formData.append("update_formSolo_candidate_middle_name[]", candidate_middle_name[i]);

  formData.append("update_formSolo_candidate_last_name[]", candidate_last_name[i]);

  formData.append("update_formSolo_candidate_date_of_birth[]", candidate_date_of_birth[i]);

  formData.append("update_formSolo_candidate_gender[]", candidate_gender[i]);

  formData.append("update_formSolo_candidate_permit[]", candidate_permit[i]);

  formData.append("update_formSolo_exam_techniques[]", exam_techniques[i]);



  formData.append("update_formSolo_candidate_exam_location[]", exam_location[i]);

  formData.append("update_formSolo_candidate_examination[]", examination[i]);

  formData.append("update_formSolo_candidate_price[]", price[i]);

  formData.append("update_formSolo_candidate_administration_fee[]", administration_fee[i]);



  formData.append("update_formSolo_candidate_teacher_name[]", teacher_name[i]);

  formData.append("update_formSolo_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);

  formData.append("update_formSolo_candidate_school_name[]", school_name[i]);

  formData.append("update_formSolo_candidate_show_school_name_status[]", show_school_name_status[i]);

  formData.append("update_formSolo_candidate_applicant_name[]", applicant_name[i]);

  formData.append("update_formSolo_candidate_applicant_email[]", applicant_email[i]);

}



if (document.getElementById("update_formSolo_uploaded_form_file").files.length) 

{

  formData.append("update_formSolo_uploaded_form_file", $("#update_formSolo_uploaded_form_file").val());

}

else

{

  formData.append("update_formSolo_uploaded_form_file", $("#update_formSolo_uploaded_form").val());

}



$.ajax({

  url: base_url_formSolo + "updateFormSoloDetails.php",

  method: 'POST',

  data: formData,

  contentType: false,

  processData: false,

  success: function(response){

   if(response == "ERROR_FIELD_NULL")

   {

            // Remove CSS Class

            RemoveClassFormSolo();

            ErrorEmptyFieldFormSolo();

          }

          else if(response == "ERROR_DATE_FORMAT")

          {

            RemoveClassFormSolo()

            ErrorDateFormatFormSolo();

          }

          else if(response == "ERROR_EMAIL_FORMAT")

          {

            RemoveClassFormSolo()

            ErrorEmailFormatFormSolo();

          }

          else if (response == "success")

          {  



            alert("Sukses ubah data form");



            // close the pop up

            $("#update_modal_formSolo").modal("hide");

            

            // Remove CSS Class

            RemoveClassFormSolo();



            // read records again;

            readRecordsFormSolo();



            // clear fields from the popup

            clearRecordsFormSolo();



          }

          $body.removeClass("loading");

        } 

      });



}





function sortFormSolo(n) {

 var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;

 table = document.getElementById("formSoloTable");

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
