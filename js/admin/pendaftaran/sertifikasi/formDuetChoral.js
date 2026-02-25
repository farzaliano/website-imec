var base_url_formDuetChoral = "../function/admin/pendaftaran/sertifikasi/form-duetchoral/";

var btnIdxAdd = 0;
var btnIdxUpdate = 0;


// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#formDuetChoralSearch').keyup(function(e){
    if(e.keyCode == 13)
    {
     $(this).trigger("enterKey");
   }
 });
   $('#formDuetChoralSearch').bind("enterKey",function(e){
     $body = $("body");
     $body.addClass("loading");
     revenueId = revenue_id_global;
     var keyword = $('#formDuetChoralSearch').val();
     var selectedClm = $('#formDuetChoralFilter').val();
     var dataCount = $('#formDuetChoralDataCount').val();

     $.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php",{
       keyword: keyword,
       selectedClm: selectedClm,
       revenueId: revenueId,
       dataCount:dataCount

     },function(data){
       $('.records_content').html(data);
       $('#formDuetChoralFilter').val(selectedClm);
       $('#formDuetChoralDataCount').val(dataCount);
       $body.removeClass("loading");
     })
     .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
   });

   $('#formDuetChoralFilter').change(function()
   {
     $body = $("body");
     $body.addClass("loading");
     revenueId = revenue_id_global;
     var keyword = $('#formDuetChoralSearch').val();
     var selectedClm = $('#formDuetChoralFilter').val();
     var dataCount = $('#formDuetChoralDataCount').val();

     $.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php",{
       keyword: keyword,
       selectedClm: selectedClm,
       revenueId: revenueId,
       dataCount:dataCount

     },function(data){
       $('.records_content').html(data);
       $('#formDuetChoralFilter').val(selectedClm);
       $('#formDuetChoralDataCount').val(dataCount);
       $body.removeClass("loading");
     })
     .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   });

   $('#formDuetChoralDataCount').change(function()
   {
     $body = $("body");
     $body.addClass("loading");
     revenueId = revenue_id_global;
     var keyword = $('#formDuetChoralSearch').val();
     var selectedClm = $('#formDuetChoralFilter').val();
     var dataCount = $('#formDuetChoralDataCount').val();

     $.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php",{
       keyword: keyword,
       dataCount: dataCount,
       revenueId: revenueId,
       dataCount:dataCount

     },function(data){
       $('.records_content').html(data);
       $('#formDuetChoralFilter').val(selectedClm);
       $('#formDuetChoralDataCount').val(dataCount);
       $body.removeClass("loading");
     })
     .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   });

   

 });

function GetFormDuetChoralReceiptPDF()
{
  var url = '../function/admin/pendaftaran/sertifikasi/form-duetchoral/getFormDuetChoralReceiptPDF.php?id_pendaftaran=' + $('#view_formDuetChoral_id_receipt').text() +'';
  window.location.href = url;

}


function readRecordsFormDuetChoral(genre, form, revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 if(dataCount)
  var dataCount = $('#formDuetChoralDataCount').val();
else
  var dataCount = 5;
$.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php", {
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
  $('#formDuetChoralDataCount').val(dataCount);
  $body.removeClass("loading");
}
)
.fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}

function clearRecordsFormDuetChoral()
{
 $('#candidates_formDuetChoral').remove();
 $('#view_candidates_formDuetChoral').remove();
 $('#update_candidates_formDuetChoral').remove();

 document.getElementById("modalFormViewFormDuetChoral").reset();
 document.getElementById("modalFormUpdateFormDuetChoral").reset();



 btnIdxAdd = 0;
 btnIdxUpdate = 0;

}

function validateEmail(email) {
  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(email);
}

function RemoveClassFormDuetChoral() 
{
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  $('#update_formDuetChoral_candidate_applicant_email'+ i +'').removeClass('errorValidation');
  $('#update_formDuetChoral_candidate_applicant_name'+ i +'').removeClass('errorValidation');
  $('#update_formDuetChoral_candidate_first_name'+ i +'').removeClass('errorValidation');
}


$('#update_formDuetChoral_total_fees').removeClass('errorValidation');
$('#update_formDuetChoral_unavailable_date').removeClass('errorValidation');
$('#update_formDuetChoral_centre_name').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_email').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_phone_evening').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_phone_day').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_postcode').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_address').removeClass('errorValidation');
$('#update_formDuetChoral_applicant_name').removeClass('errorValidation');

}

function ErrorDateFormatFormDuetChoral() {


 /*DETAIL CANDIDATE*/
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  if($('#update_formDuetChoral_candidate_id'+ i +'').length)
  {
   if($('#update_formDuetChoral_candidate_date_of_birth'+ i +'').val() > getCurrentDate())
   {
    $('#update_formDuetChoral_candidate_date_of_birth'+ i +'').addClass('errorValidation');
    $('#update_formDuetChoral_candidate_date_of_birth'+ i +'').focus();
  }
}
}
alert("Harap masukkan format tanggal yang benar!");
}



function ErrorEmailFormatFormDuetChoral() {




 /*DETAIL CANDIDATE*/
 for(var i = btnIdxUpdate; i>=0;i--)
 {
  if($('#update_formDuetChoral_candidate_id'+ i +'').length)

  {
   if (!validateEmail($('#update_formDuetChoral_candidate_applicant_email'+ i +'').val()))
   {
    $('#update_formDuetChoral_candidate_applicant_email'+ i +'').addClass('errorValidation');
    $('#update_formDuetChoral_candidate_applicant_email'+ i +'').focus();
  }
}
}

if (!validateEmail($('#update_formDuetChoral_applicant_email').val())) 
{
  $('#update_formDuetChoral_applicant_email').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_email').focus();
}
alert("Harap masukkan format email yang benar!");
}


 //ERROR VALIDATION
 function ErrorEmptyFieldFormDuetChoral() {


   /*DETAIL CANDIDATE*/
   for(var i = btnIdxUpdate; i>=0;i--)
   {
    if($('#update_formDuetChoral_candidate_id'+ i +'').length)
    {
     if($('#update_formDuetChoral_candidate_applicant_email'+ i +'').val() == "")
     {
      $('#update_formDuetChoral_candidate_applicant_email'+ i +'').addClass('errorValidation');
      $('#update_formDuetChoral_candidate_applicant_email'+ i +'').focus();
    }
    if($('#update_formDuetChoral_candidate_applicant_name'+ i +'').val() == "")
    {
      $('#update_formDuetChoral_candidate_applicant_name'+ i +'').addClass('errorValidation');
      $('#update_formDuetChoral_candidate_applicant_name'+ i +'').focus();
    }
    if($('#update_formDuetChoral_candidate_first_name'+ i +'').val() == "")
    {
      $('#update_formDuetChoral_candidate_first_name'+ i +'').addClass('errorValidation');
      $('#update_formDuetChoral_candidate_first_name'+ i +'').focus();
    }
  }
}

if($('#update_formDuetChoral_total_fees').val() == "")
{
  $('#update_formDuetChoral_total_fees').addClass('errorValidation');
  $('#update_formDuetChoral_total_fees').focus();
}
if($('#update_formDuetChoral_unavailable_date').val() == "")
{
  $('#update_formDuetChoral_unavailable_date').addClass('errorValidation');
  $('#update_formDuetChoral_unavailable_date').focus();
}
if($('#update_formDuetChoral_centre_name').val() == "")
{
  $('#update_formDuetChoral_centre_name').addClass('errorValidation');
  $('#update_formDuetChoral_centre_name').focus();
}
if($('#update_formDuetChoral_applicant_email').val() == "")
{
  $('#update_formDuetChoral_applicant_email').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_email').focus();
}
if($('#update_formDuetChoral_applicant_phone_evening').val() == "")
{
  $('#update_formDuetChoral_applicant_phone_evening').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_phone_evening').focus();
}
if($('#update_formDuetChoral_applicant_phone_day').val() == "")
{
  $('#update_formDuetChoral_applicant_phone_day').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_phone_day').focus();
}
if($('#update_formDuetChoral_applicant_postcode').val() == "")
{
  $('#update_formDuetChoral_applicant_postcode').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_postcode').focus();
}
if($('#update_formDuetChoral_applicant_address').val() == "")
{
  $('#update_formDuetChoral_applicant_address').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_address').focus();
}
if($('#update_formDuetChoral_applicant_name').val() == "")
{
  $('#update_formDuetChoral_applicant_name').addClass('errorValidation');
  $('#update_formDuetChoral_applicant_name').focus();
}

alert("Harap isi field yang ditandai !");

}

function ViewDataFormDuetChoral(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDuetChoral.php", {
   },
   function (data, status) {
    $("#active_modals").html(data);
    $('#view_candidates_formDuetChoral').remove();

    $("#view_formDuetChoral_id").text(id);

    $.post(base_url_formDuetChoral + "readFormDuetChoralDetails.php",
    {
     id:id
   },
   function (data, status) {
         // Parse json data
         var formDuetChoral = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formDuetChoral[0].exam_type) ? $("#view_formDuetChoral_exam_type").text(formDuetChoral[0].exam_type)  :  $("#view_formDuetChoral_exam_type").text("-");
         (formDuetChoral[0].form_submitted_time) ? $("#view_formDuetChoral_submitted_time").text(formDuetChoral[0].form_submitted_time)  :  $("#view_formDuetChoral_submitted_time").text("-");
         (formDuetChoral[0].genre_name) ? $("#view_formDuetChoral_genre_form").text(formDuetChoral[0].genre_name)  :  $("#view_formDuetChoral_genre_form").text("-");   
         (formDuetChoral[0].payment_status) ? $("#view_formDuetChoral_payment_status").text(formDuetChoral[0].payment_status)  :  $("#view_formDuetChoral_payment_status").text("-");

         // APPLICANT DETAIL
         (formDuetChoral[0].applicant_name) ? $("#view_formDuetChoral_applicant_name").text(formDuetChoral[0].applicant_name)  :  $("#view_formDuetChoral_applicant_name").text("-");
         (formDuetChoral[0].applicant_address) ? $("#view_formDuetChoral_applicant_address").text(formDuetChoral[0].applicant_address)  :  $("#view_formDuetChoral_applicant_address").text("-");
         (formDuetChoral[0].applicant_postal_code) ? $("#view_formDuetChoral_applicant_postcode").text(formDuetChoral[0].applicant_postal_code)  :  $("#view_formDuetChoral_applicant_postcode").text("-");
         (formDuetChoral[0].applicant_phone) ? $("#view_formDuetChoral_applicant_phone").text(formDuetChoral[0].applicant_phone)  :  $("#view_formDuetChoral_applicant_phone").text("-");
         (formDuetChoral[0].applicant_country) ? $("#view_formDuetChoral_applicant_country").text(formDuetChoral[0].applicant_country)  :  $("#view_formDuetChoral_applicant_country").text("-");
         (formDuetChoral[0].applicant_city) ? $("#view_formDuetChoral_applicant_city").text(formDuetChoral[0].applicant_city)  :  $("#view_formDuetChoral_applicant_city").text("-");
         (formDuetChoral[0].applicant_region) ? $("#view_formDuetChoral_applicant_region").text(formDuetChoral[0].applicant_region)  :  $("#view_formDuetChoral_applicant_region").text("-");
         (formDuetChoral[0].applicant_email) ? $("#view_formDuetChoral_applicant_email").text(formDuetChoral[0].applicant_email)  :  $("#view_formDuetChoral_applicant_email").text("-");
         (formDuetChoral[0].first_time_status) ? $("#view_formDuetChoral_first_time_status").text(formDuetChoral[0].first_time_status)  :  $("#view_formDuetChoral_first_time_status").text("-");
         (formDuetChoral[0].exam_centre_name) ? $("#view_formDuetChoral_centre_name").text(formDuetChoral[0].exam_centre_name)  :  $("#view_formDuetChoral_centre_name").text("-");
         (formDuetChoral[0].show_exam_centre_name_status) ? $("#view_formDuetChoral_show_exam_centre_name_status").text(formDuetChoral[0].show_exam_centre_name_status)  :  $("#view_formDuetChoral_show_exam_centre_name_status").text("-");

         // ABOUT EXAM
         // (formDuetChoral[0].centre_name) ? $("#view_formDuetChoral_centre_name").text(formDuetChoral[0].centre_name)  :  $("#view_formDuetChoral_centre_name").text("-");
         (formDuetChoral[0].exam_location) ? $("#view_formDuetChoral_exam_location").text(formDuetChoral[0].exam_location)  :  $("#view_formDuetChoral_exam_location").text("-");
         (formDuetChoral[0].agreement) ? $("#view_formDuetChoral_agreement").text(formDuetChoral[0].agreement)  :  $("#view_formDuetChoral_agreement").text("-");
         //(formDuetChoral[0].unavailable_date) ? $("#view_formDuetChoral_unavailable_date").text(formDuetChoral[0].unavailable_date)  :  $("#view_formDuetChoral_unavailable_date").text("-");
         (formDuetChoral[0].preferred_date) ? $("#view_formDuetChoral_preferred_date").text(formDuetChoral[0].preferred_date)  :  $("#view_formDuetChoral_preferred_date").text("-");
         
         // GROUP DETAIL
         (formDuetChoral[0].group_name) ? $("#view_formDuetChoral_duetchoral_name").text(formDuetChoral[0].group_name)  :  $("#view_formDuetChoral_duetchoral_name").text("-");
         (formDuetChoral[0].group_subject) ? $("#view_formDuetChoral_subject").text(formDuetChoral[0].group_subject)  :  $("#view_formDuetChoral_subject").text("-");
         (formDuetChoral[0].group_conductor) ? $("#view_formDuetChoral_conductor").text(formDuetChoral[0].group_conductor)  :  $("#view_formDuetChoral_conductor").text("-");
         (formDuetChoral[0].group_accompanist) ? $("#view_formDuetChoral_accompanist").text(formDuetChoral[0].group_accompanist)  :  $("#view_formDuetChoral_accompanist").text("-");
         $("#view_formDuetChoral_grade_and_price_type").text(formDuetChoral[0].group_type);          
         $("#view_formDuetChoral_grade_and_price").text(formDuetChoral[0].group_level +' - '+ RupiahConvert(formDuetChoral[0].group_price)); 

         // TEACHER AND SCHOOL NAME
         (formDuetChoral[0].teacher_name) ? $("#view_formDuetChoral_teacher_name").text(formDuetChoral[0].teacher_name)  :  $("#view_formDuetChoral_teacher_name").text("-");
         (formDuetChoral[0].teacher_qualification) ? $("#view_formDuetChoral_teacher_qualification").text(formDuetChoral[0].teacher_qualification)  :  $("#view_formDuetChoral_teacher_qualification").text("-");
         (formDuetChoral[0].school_name) ? $("#view_formDuetChoral_school_name").text(formDuetChoral[0].school_name)  :  $("#view_formDuetChoral_school_name").text("-");
         
         // TOTAL FEE & SIGNATURE
         (formDuetChoral[0].total_fees) ? $("#view_formDuetChoral_total_fees").text(formDuetChoral[0].total_fees)  :  $("#view_formDuetChoral_total_fees").text("-");
         (formDuetChoral[0].agreement_date) ? $("#view_formDuetChoral_agreement_date").text(formDuetChoral[0].agreement_date)  :  $("#view_formDuetChoral_agreement_date").text("-");

         // SPECIAL NEED CANDIDATE
         // (formDuetChoral[0].special_need_candidate_name) ? $("#view_formDuetChoral_special_need_candidate_name").text(formDuetChoral[0].special_need_candidate_name)  :  $("#view_formDuetChoral_special_need_candidate_name").text("-");
         (formDuetChoral[0].special_need_candidate_first_name) ? $("#view_formDuetChoral_special_need_candidate_first_name").text(formDuetChoral[0].special_need_candidate_first_name)  :  $("#view_formDuetChoral_special_need_candidate_first_name").text("-");
         (formDuetChoral[0].special_need_candidate_middle_name) ? $("#view_formDuetChoral_special_need_candidate_middle_name").text(formDuetChoral[0].special_need_candidate_middle_name)  :  $("#view_formDuetChoral_special_need_candidate_middle_name").text("-");
         (formDuetChoral[0].special_need_candidate_last_name) ? $("#view_formDuetChoral_special_need_candidate_last_name").text(formDuetChoral[0].special_need_candidate_last_name)  :  $("#view_formDuetChoral_special_need_candidate_last_name").text("-");
         (formDuetChoral[0].special_need_info) ? $("#view_formDuetChoral_special_need_info").text(formDuetChoral[0].special_need_info)  :  $("#view_formDuetChoral_special_need_info").text("-");
         (formDuetChoral[0].special_need_requirement) ? $("#view_formDuetChoral_special_need_requirement").text(formDuetChoral[0].special_need_requirement)  :  $("#view_formDuetChoral_special_need_requirement").text("-");
         // (formDuetChoral[0].braille_certificate) ? $("#view_formDuetChoral_braille_certificate").text(formDuetChoral[0].braille_certificate)  :  $("#view_formDuetChoral_braille_certificate").text("-");

         // CANDIDATE <= 5
         if(formDuetChoral.candidate_count > 0)
         {              
          $('#view_candidate_list_formDuetChoral') .append("<div id='view_candidates_formDuetChoral'></div>");

          for(var i = 0; i<formDuetChoral.candidate_count; i++)
          {
           var no = parseInt(i)+1;
           $('#view_candidates_formDuetChoral').append("<div id='viewListBtn"+ i +"' class='form-duetchoral candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");
           $('#viewListBtn'+ i +'').append("<small>ID Pendaftaran Kandidat:</small><label name='view_formDuetChoral_candidate_id"+ i +"' id='view_formDuetChoral_candidate_id"+ i +"' class='form-control'>");               
           $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[25+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_first_name"+ i +"' id='view_formDuetChoral_candidate_first_name"+ i +"' class='form-control'></div><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[26+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_middle_name"+ i +"' id='view_formDuetChoral_candidate_middle_name"+ i +"' class='form-control'></div><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[27+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_last_name"+ i +"' id='view_formDuetChoral_candidate_last_name"+ i +"' class='form-control'></div></div>");
           $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[28+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_birthdate"+ i +"' id='view_formDuetChoral_candidate_birthdate"+ i +"' class='form-control'></div><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[29+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_gender"+ i +"' id='view_formDuetChoral_candidate_gender"+ i +"' class='form-control'></div><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[30+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_email"+ i +"' id='view_formDuetChoral_candidate_email"+ i +"' class='form-control'></div></div>");
           $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[51+formDuetChoral.candidate_count].content_name +":</small><label name='view_formDuetChoral_candidate_subject"+ i +"' id='view_formDuetChoral_candidate_subject"+ i +"' class='form-control'></div><div class='form-duetchoral col-sm'><small>"+ 
            formDuetChoral[64+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_permit"+ i +"' id='view_formDuetChoral_candidate_permit"+ i +"' class='form-control'></div></div>");


           $('#viewListBtn'+ i +'').append("<hr class='mt-5'>");

               // SET DATA
               (formDuetChoral[i+1].form_duetchoral_candidate_id) ? $("#view_formDuetChoral_candidate_id"+ i +"").text(formDuetChoral[i+1].form_duetchoral_candidate_id)  :  $("#view_formDuetChoral_candidate_id"+ i +"").text("-");               
               (formDuetChoral[i+1].candidate_first_name) ? $("#view_formDuetChoral_candidate_first_name"+ i +"").text(formDuetChoral[i+1].candidate_first_name)  :  $("#view_formDuetChoral_candidate_first_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_middle_name) ? $("#view_formDuetChoral_candidate_middle_name"+ i +"").text(formDuetChoral[i+1].candidate_middle_name)  :  $("#view_formDuetChoral_candidate_middle_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_last_name) ? $("#view_formDuetChoral_candidate_last_name"+ i +"").text(formDuetChoral[i+1].candidate_last_name)  :  $("#view_formDuetChoral_candidate_last_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_birthdate) ? $("#view_formDuetChoral_candidate_birthdate"+ i +"").text(formDuetChoral[i+1].candidate_birthdate)  :  $("#view_formDuetChoral_candidate_birthdate"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_gender) ? $("#view_formDuetChoral_candidate_gender"+ i +"").text(formDuetChoral[i+1].candidate_gender)  :  $("#view_formDuetChoral_candidate_gender"+ i +"").text("-"); 
               (formDuetChoral[i+1].candidate_email) ? $("#view_formDuetChoral_candidate_email"+ i +"").text(formDuetChoral[i+1].candidate_email)  :  $("#view_formDuetChoral_candidate_email"+ i +"").text("-"); 
               (formDuetChoral[i+1].candidate_subject) ? $("#view_formDuetChoral_candidate_subject"+ i +"").text(formDuetChoral[i+1].candidate_subject)  :  $("#view_formDuetChoral_candidate_subject"+ i +"").text("-"); 
               (formDuetChoral[i+1].candidate_permit) ? $("#view_formDuetChoral_candidate_permit"+ i +"").text(formDuetChoral[i+1].candidate_permit)  :  $("#view_formDuetChoral_candidate_permit"+ i +"").text("-"); 

             }
           }
           else
           {
            // CANDIDATE > 5
            $('#view_candidate_list_formDuetChoral') .append("<div id='view_candidates_formDuetChoral'></div>");
            $('#view_candidates_formDuetChoral') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formDuetChoral_uploaded_form_url'><label name='view_formDuetChoral_uploaded_form' id='view_formDuetChoral_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");
            (formDuetChoral[0].uploaded_form) ? $("#view_formDuetChoral_uploaded_form").text(formDuetChoral[0].uploaded_form) && $("#view_formDuetChoral_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formDuetChoral[0].uploaded_form)  :  $("#view_formDuetChoral_uploaded_form").text("-") && $("#view_formDuetChoral_uploaded_form_url").attr("href", "#");
          }
          $body.removeClass("loading");
        })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
      //  Open modal popup
      $("#view_modal_formDuetChoral").modal("show");
    })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});   

}

// View data by id
function ViewDataFormDuetChoral2(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDuetChoral.php", {
   },
   function (data, status) {
    $("#active_modals").html(data);
    $('#view_candidates_formDuetChoral').remove();

    $("#view_formDuetChoral_id").text(id);

    $.post(base_url_formDuetChoral + "readFormDuetChoralDetails.php",
    {
     id:id
   },
   function (data, status) {
         // Parse json data
         var formDuetChoral = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formDuetChoral[0].form_submitted_time) ? $("#view_formDuetChoral_submitted_time").text(formDuetChoral[0].form_submitted_time)  :  $("#view_formDuetChoral_submitted_time").text("-");
         (formDuetChoral[0].genre_name) ? $("#view_formDuetChoral_genre_form").text(formDuetChoral[0].genre_name)  :  $("#view_formDuetChoral_genre_form").text("-");   
         (formDuetChoral[0].payment_status) ? $("#view_formDuetChoral_payment_status").text(formDuetChoral[0].payment_status)  :  $("#view_formDuetChoral_payment_status").text("-");

         // APPLICANT DETAIL
         (formDuetChoral[0].applicant_name) ? $("#view_formDuetChoral_applicant_name").text(formDuetChoral[0].applicant_name)  :  $("#view_formDuetChoral_applicant_name").text("-");
         (formDuetChoral[0].applicant_address) ? $("#view_formDuetChoral_applicant_address").text(formDuetChoral[0].applicant_address)  :  $("#view_formDuetChoral_applicant_address").text("-");
         (formDuetChoral[0].applicant_postcode) ? $("#view_formDuetChoral_applicant_postcode").text(formDuetChoral[0].applicant_postcode)  :  $("#view_formDuetChoral_applicant_postcode").text("-");
         (formDuetChoral[0].applicant_phone_day) ? $("#view_formDuetChoral_applicant_phone_day").text(formDuetChoral[0].applicant_phone_day)  :  $("#view_formDuetChoral_applicant_phone_day").text("-");
         (formDuetChoral[0].applicant_phone_evening) ? $("#view_formDuetChoral_applicant_phone_evening").text(formDuetChoral[0].applicant_phone_evening)  :  $("#view_formDuetChoral_applicant_phone_evening").text("-");
         (formDuetChoral[0].applicant_email) ? $("#view_formDuetChoral_applicant_email").text(formDuetChoral[0].applicant_email)  :  $("#view_formDuetChoral_applicant_email").text("-");
         (formDuetChoral[0].first_time_status) ? $("#view_formDuetChoral_first_time_status").text(formDuetChoral[0].first_time_status)  :  $("#view_formDuetChoral_first_time_status").text("-");

         // ABOUT EXAM
         (formDuetChoral[0].centre_name) ? $("#view_formDuetChoral_centre_name").text(formDuetChoral[0].centre_name)  :  $("#view_formDuetChoral_centre_name").text("-");
         (formDuetChoral[0].exam_date) ? $("#view_formDuetChoral_exam_date").text(formDuetChoral[0].exam_date)  :  $("#view_formDuetChoral_exam_date").text("-");
         (formDuetChoral[0].exam_type) ? $("#view_formDuetChoral_exam_type").text(formDuetChoral[0].exam_type)  :  $("#view_formDuetChoral_exam_type").text("-");
         (formDuetChoral[0].unavailable_date) ? $("#view_formDuetChoral_unavailable_date").text(formDuetChoral[0].unavailable_date)  :  $("#view_formDuetChoral_unavailable_date").text("-");
         
         // TEACHER AND SCHOOL NAME
         (formDuetChoral[0].teacher_name) ? $("#view_formDuetChoral_teacher_name").text(formDuetChoral[0].teacher_name)  :  $("#view_formDuetChoral_teacher_name").text("-");
         (formDuetChoral[0].teacher_qualification) ? $("#view_formDuetChoral_teacher_qualification").text(formDuetChoral[0].teacher_qualification)  :  $("#view_formDuetChoral_teacher_qualification").text("-");
         (formDuetChoral[0].school_name) ? $("#view_formDuetChoral_school_name").text(formDuetChoral[0].school_name)  :  $("#view_formDuetChoral_school_name").text("-");
         
         // TOTAL FEE & SIGNATURE
         (formDuetChoral[0].total_fees) ? $("#view_formDuetChoral_total_fees").text(formDuetChoral[0].total_fees)  :  $("#view_formDuetChoral_total_fees").text("-");
         (formDuetChoral[0].agreement_date) ? $("#view_formDuetChoral_agreement_date").text(formDuetChoral[0].agreement_date)  :  $("#view_formDuetChoral_agreement_date").text("-");

         // APPLICANT DETAIL
         (formDuetChoral[0].special_need_candidate_name) ? $("#view_formDuetChoral_special_need_candidate_name").text(formDuetChoral[0].special_need_candidate_name)  :  $("#view_formDuetChoral_special_need_candidate_name").text("-");
         (formDuetChoral[0].special_need_info) ? $("#view_formDuetChoral_special_need_info").text(formDuetChoral[0].special_need_info)  :  $("#view_formDuetChoral_special_need_info").text("-");
         (formDuetChoral[0].special_need_requirement) ? $("#view_formDuetChoral_special_need_requirement").text(formDuetChoral[0].special_need_requirement)  :  $("#view_formDuetChoral_special_need_requirement").text("-");
         (formDuetChoral[0].braille_certificate) ? $("#view_formDuetChoral_braille_certificate").text(formDuetChoral[0].braille_certificate)  :  $("#view_formDuetChoral_braille_certificate").text("-");

         // CANDIDATE <= 5
         if(formDuetChoral.candidate_count > 0)
         {              
          $('#view_candidate_list_formDuetChoral') .append("<div id='view_candidates_formDuetChoral'></div>");

          for(var i = 0; i<formDuetChoral.candidate_count; i++)
          {
           var no = parseInt(i)+1;
           $('#view_candidates_formDuetChoral').append("<div id='viewListBtn"+ i +"' class='form-duetchoral candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");
           $('#viewListBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formDuetChoral_candidate_id"+ i +"' id='view_formDuetChoral_candidate_id"+ i +"' class='form-control'>");               
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[1+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_first_name"+ i +"' id='view_formDuetChoral_candidate_first_name"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[2+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_middle_name"+ i +"' id='view_formDuetChoral_candidate_middle_name"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[3+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_last_name"+ i +"' id='view_formDuetChoral_candidate_last_name"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[4+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_date_of_birth"+ i +"' id='view_formDuetChoral_candidate_date_of_birth"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_gender"+ i +"' id='view_formDuetChoral_candidate_gender"+ i +"' class='form-control'>");  
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_permit"+ i +"' id='view_formDuetChoral_candidate_permit"+ i +"' class='form-control'>");  

           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[6+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_exam_location"+ i +"' id='view_formDuetChoral_candidate_exam_location"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[7+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_examination"+ i +"' id='view_formDuetChoral_candidate_examination"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[8+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_price"+ i +"' id='view_formDuetChoral_candidate_price"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[9+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_administration_fee"+ i +"' id='view_formDuetChoral_candidate_administration_fee"+ i +"' class='form-control'>");

           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[10+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_teacher_name"+ i +"' id='view_formDuetChoral_candidate_teacher_name"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[11+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_show_teacher_name_status"+ i +"' id='view_formDuetChoral_candidate_show_teacher_name_status"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[12+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_applicant_name"+ i +"' id='view_formDuetChoral_candidate_applicant_name"+ i +"' class='form-control'>");

           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[13+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_school_name"+ i +"' id='view_formDuetChoral_candidate_school_name"+ i +"' class='form-control'>");
           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[14+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_show_school_name_status"+ i +"' id='view_formDuetChoral_candidate_show_school_name_status"+ i +"' class='form-control'>");

           $('#viewListBtn'+ i +'').append("<small>"+ formDuetChoral[15+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_applicant_email"+ i +"' id='view_formDuetChoral_candidate_applicant_email"+ i +"' class='form-control'>");

           $('#viewListBtn'+ i +'').append("<hr class='mt-5'>");

               // SET DATA
               (formDuetChoral[i+1].form_duetchoral_candidate_id) ? $("#view_formDuetChoral_candidate_id"+ i +"").text(formDuetChoral[i+1].form_duetchoral_candidate_id)  :  $("#view_formDuetChoral_candidate_id"+ i +"").text("-");               
               (formDuetChoral[i+1].candidate_first_name) ? $("#view_formDuetChoral_candidate_first_name"+ i +"").text(formDuetChoral[i+1].candidate_first_name)  :  $("#view_formDuetChoral_candidate_first_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_middle_name) ? $("#view_formDuetChoral_candidate_middle_name"+ i +"").text(formDuetChoral[i+1].candidate_middle_name)  :  $("#view_formDuetChoral_candidate_middle_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_last_name) ? $("#view_formDuetChoral_candidate_last_name"+ i +"").text(formDuetChoral[i+1].candidate_last_name)  :  $("#view_formDuetChoral_candidate_last_name"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_date_of_birth) ? $("#view_formDuetChoral_candidate_date_of_birth"+ i +"").text(formDuetChoral[i+1].candidate_date_of_birth)  :  $("#view_formDuetChoral_candidate_date_of_birth"+ i +"").text("-");
               (formDuetChoral[i+1].candidate_gender) ? $("#view_formDuetChoral_candidate_gender"+ i +"").text(formDuetChoral[i+1].candidate_gender)  :  $("#view_formDuetChoral_candidate_gender"+ i +"").text("-"); 
               (formDuetChoral[i+1].candidate_permit) ? $("#view_formDuetChoral_candidate_permit"+ i +"").text(formDuetChoral[i+1].candidate_permit)  :  $("#view_formDuetChoral_candidate_permit"+ i +"").text("-"); 
               
               (formDuetChoral[i+1].exam_location) ? $("#view_formDuetChoral_candidate_exam_location"+ i +"").text(formDuetChoral[i+1].exam_location)  :  $("#view_formDuetChoral_candidate_exam_location"+ i +"").text("-");
               (formDuetChoral[i+1].examination) ? $("#view_formDuetChoral_candidate_examination"+ i +"").text(formDuetChoral[i+1].examination)  :  $("#view_formDuetChoral_candidate_examination"+ i +"").text("-");
               (formDuetChoral[i+1].price) ? $("#view_formDuetChoral_candidate_price"+ i +"").text(formDuetChoral[i+1].price)  :  $("#view_formDuetChoral_candidate_price"+ i +"").text("-");
               (formDuetChoral[i+1].administration_fee) ? $("#view_formDuetChoral_candidate_administration_fee"+ i +"").text(formDuetChoral[i+1].administration_fee)  :  $("#view_formDuetChoral_candidate_administration_fee"+ i +"").text("-");
               
               (formDuetChoral[i+1].teacher_name) ? $("#view_formDuetChoral_candidate_teacher_name"+ i +"").text(formDuetChoral[i+1].teacher_name)  :  $("#view_formDuetChoral_candidate_teacher_name"+ i +"").text("-");
               (formDuetChoral[i+1].show_teacher_name_status) ? $("#view_formDuetChoral_candidate_show_teacher_name_status"+ i +"").text(formDuetChoral[i+1].show_teacher_name_status)  :  $("#view_formDuetChoral_candidate_show_teacher_name_status"+ i +"").text("-");
               (formDuetChoral[i+1].school_name) ? $("#view_formDuetChoral_candidate_school_name"+ i +"").text(formDuetChoral[i+1].school_name)  :  $("#view_formDuetChoral_candidate_school_name"+ i +"").text("-");
               (formDuetChoral[i+1].show_school_name_status) ? $("#view_formDuetChoral_candidate_show_school_name_status"+ i +"").text(formDuetChoral[i+1].show_school_name_status)  :  $("#view_formDuetChoral_candidate_show_school_name_status"+ i +"").text("-");

               (formDuetChoral[i+1].applicant_name) ? $("#view_formDuetChoral_candidate_applicant_name"+ i +"").text(formDuetChoral[i+1].applicant_name)  :  $("#view_formDuetChoral_candidate_applicant_name"+ i +"").text("-");
               (formDuetChoral[i+1].applicant_email) ? $("#view_formDuetChoral_candidate_applicant_email"+ i +"").text(formDuetChoral[i+1].applicant_email)  :  $("#view_formDuetChoral_candidate_applicant_email"+ i +"").text("-");
             }
           }
           else
           {
            // CANDIDATE > 5
            $('#view_candidate_list_formDuetChoral') .append("<div id='view_candidates_formDuetChoral'></div>");
            $('#view_candidates_formDuetChoral') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formDuetChoral_uploaded_form_url'><label name='view_formDuetChoral_uploaded_form' id='view_formDuetChoral_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");
            (formDuetChoral[0].uploaded_form) ? $("#view_formDuetChoral_uploaded_form").text(formDuetChoral[0].uploaded_form) && $("#view_formDuetChoral_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formDuetChoral[0].uploaded_form)  :  $("#view_formDuetChoral_uploaded_form").text("-") && $("#view_formDuetChoral_uploaded_form_url").attr("href", "#");
          }
          $body.removeClass("loading");
        })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
      //  Open modal popup
      $("#view_modal_formDuetChoral").modal("show");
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

function ViewDataFormDuetChoralReceipt(id) {

   // Add user id to the hidden field for future usage
   // $("#update_username").val(id);
   $body = $("body");
   $body.addClass("loading");
   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormDuetChoral.php", {
   },
   function (data, status) {
    $("#active_modals").html(data);
    $('#view_candidates_formDuetChoral_receipt').remove();
    $.post(base_url_formDuetChoral + "readFormDuetChoralDetails.php",
    {
     id:id
   },
   function (data, status) {
         // Parse json data
         var formDuetChoral = JSON.parse(data);
         $("#view_formDuetChoral_id_receipt").text(id);
         // Adding existing values to the modal popup fields
         
         // (formDuetChoral[0].payment_status) ? $("#view_formDuetChoral_payment_status_receipt").text(formDuetChoral[0].payment_status)  :  $("#view_formDuetChoral_payment_status_receipt").text("-");
         // CANDIDATE <= 5
         if(formDuetChoral.candidate_count > 0)
         {  
          $('#view_candidate_list_formDuetChoral_receipt') .append("<div id='view_candidates_formDuetChoral_receipt'></div>");
          for(var i = 0; i<1; i++)
          {
           var no = parseInt(i)+1;
           $('#view_candidates_formDuetChoral_receipt').append("<div id='viewListReceiptBtn"+ i +"' class='form-duetchoral candidate_list_receipt'></div>");
               // $('#viewListReceiptBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formDuetChoral_candidate_id"+ i +"' id='view_formDuetChoral_candidate_id"+ i +"' class='form-control'>");               
               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formDuetChoral[1+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_first_name"+ i +"' id='view_formDuetChoral_candidate_first_name"+ i +"' class='form-control'>");

               $('#viewListReceiptBtn'+ i +'').append(
                "<div><b><span id='view_formDuetChoral_candidate_type_receipt"+ i +"'>&nbsp;</span> - Level <span id='view_formDuetChoral_candidate_grade_receipt"+ i +"'>&nbsp;</span></b></div>"+
                "  <div class='row'> "+
                "<div class='col-4'>"+
                "<div>Fee</div><div>Administration Fee</div><div>Member Fee</div>" +
                "</div>"+
                "<div class='col-3 text-right'>"+
                "<div><span>&nbsp;</span></div><div><span id='view_formDuetChoral_candidate_admin_fee_receipt"+ i +"'></span></div><div><span id='view_formDuetChoral_candidate_member_fee_receipt"+ i +"'></span></div>" +
                "</div>"+
                "<div class='col-5 text-right pr-5'>"+
                "<div id='view_formDuetChoral_candidate_price_receipt"+ i +"'></div><div id='view_formDuetChoral_candidate_admin_fee_total_receipt"+ i +"'></div><div id='view_formDuetChoral_candidate_member_fee_total_receipt"+ i +"'></div>"+
                "</div>"+
                "</div>");

               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formDuetChoral[1+formDuetChoral.candidate_count].content_name +"</small><label name='view_formDuetChoral_candidate_first_name"+ i +"' id='view_formDuetChoral_candidate_first_name"+ i +"' class='form-control'>");

               $('#viewListReceiptBtn'+ i +'').append("<div class='mt-4'></div>");


               // SET DATA
               (formDuetChoral[0].group_type) ? $("#view_formDuetChoral_candidate_type_receipt"+ i +"").text(formDuetChoral[0].group_type)  :  $("#view_formDuetChoral_candidate_type_receipt"+ i +"").text("-");                 
               (formDuetChoral[0].group_level) ? $("#view_formDuetChoral_candidate_grade_receipt"+ i +"").text(formDuetChoral[0].group_level)  :  $("#view_formDuetChoral_candidate_grade_receipt"+ i +"").text("-");  
               (formDuetChoral[0].administration_fee) ? $("#view_formDuetChoral_candidate_admin_fee_receipt"+ i +"").text(formDuetChoral[0].administration_fee + " * " + formDuetChoral.candidate_count)  :  $("#view_formDuetChoral_candidate_admin_fee_receipt"+ i +"").text("-");  
               // (formDuetChoral[0].member_fee) ? $("#view_formDuetChoral_candidate_member_fee_receipt"+ i +"").text(formDuetChoral[0].member_fee + " * " + formDuetChoral.candidate_count)  :  $("#view_formDuetChoral_candidate_member_fee_receipt"+ i +"").text("-");                 
               (formDuetChoral[0].group_price) ? $("#view_formDuetChoral_candidate_price_receipt"+ i +"").text(RupiahConvert(formDuetChoral[0].group_price))  :  $("#view_formDuetChoral_candidate_price_receipt"+ i +"").text("-");  
               
               var total_admin_fee = formDuetChoral.candidate_count * formDuetChoral[0].administration_fee;
               // var total_member_fee = formDuetChoral.candidate_count * formDuetChoral[0].member_fee;
               var subtotal = parseFloat(formDuetChoral[0].group_price) + parseFloat(total_admin_fee);
               (formDuetChoral[0].administration_fee) ? $("#view_formDuetChoral_candidate_admin_fee_total_receipt"+ i +"").text(RupiahConvert(total_admin_fee)) :  $("#view_formDuetChoral_candidate_admin_fee_total_receipt"+ i +"").text("-");               
               // (formDuetChoral[0].member_fee) ? $("#view_formDuetChoral_candidate_member_fee_total_receipt"+ i +"").text(RupiahConvert(total_member_fee))  :  $("#view_formDuetChoral_candidate_member_fee_total_receipt"+ i +"").text("-");               

               // (formDuetChoral[i+1].candidate_first_name) ? $("#view_formDuetChoral_candidate_first_name"+ i +"").text(formDuetChoral[i+1].candidate_first_name)  :  $("#view_formDuetChoral_candidate_first_name"+ i +"").text("-");
             }
             $('#view_candidates_formDuetChoral_receipt').append(
               "<hr><div class='row'> "+
               "<div class='col-sm font-weight-bold'>"+
               "<div>Subtotal:</div>" +
               "</div>"+
               "<div class='col-sm font-weight-bold text-right pr-5'>"+
               "<div id='view_formDuetChoral_transaction_subtotal_receipt'></div>"+
               "</div>"+
               "</div>");
             $('#view_candidates_formDuetChoral_receipt').append(
               "<hr><div class='row'> "+
               "<div class='col-sm  text-muted'>"+
               "<h4><b>Order Total:</b></h4>" +
               "</div>"+
               "<div class='col-sm text-right text-muted pr-5'>"+
               "<h4><b id='view_formDuetChoral_order_subtotal_receipt'></b></h4>"+
               "</div>"+
               "</div>");
             (subtotal) ? $("#view_formDuetChoral_transaction_subtotal_receipt").text(RupiahConvert(subtotal)) && $("#view_formDuetChoral_order_subtotal_receipt").text(RupiahConvert(subtotal))  :  $("#view_formDuetChoral_transaction_subtotal_receipt").text("-") && $("#view_formDuetChoral_order_subtotal_receipt").text("-");  


           }
           else
           {
            // CANDIDATE > 5
            $('#view_candidate_list_formDuetChoral_receipt') .append("<div id='view_candidates_formDuetChoral'></div>");
            $('#view_candidates_formDuetChoral') .append("<b class='text-muted'>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</b><a href='' target='_blank' id='view_formDuetChoral_uploaded_form_url'><label name='view_formDuetChoral_uploaded_form' id='view_formDuetChoral_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");
            (formDuetChoral[0].uploaded_form) ? $("#view_formDuetChoral_uploaded_form").text(formDuetChoral[0].uploaded_form) && $("#view_formDuetChoral_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formDuetChoral[0].uploaded_form)  :  $("#view_formDuetChoral_uploaded_form").text("-") && $("#view_formDuetChoral_uploaded_form_url").attr("href", "#");
          }

          (formDuetChoral[0].form_submitted_time) ? $("#view_formDuetChoral_submitted_time_receipt").text(formDuetChoral[0].form_submitted_time)  :  $("#view_formDuetChoral_submitted_time_receipt").text("-");
          (formDuetChoral[0].genre_name) ? $("#view_formDuetChoral_genre_form_receipt").text(formDuetChoral[0].genre_name)  :  $("#view_formDuetChoral_genre_form_receipt").text("-");   
          (subtotal) ? $("#view_formDuetChoral_subtotal_receipt").text(RupiahConvert(subtotal))  :  $("#view_formDuetChoral_subtotal_receipt").text("-");  
          (formDuetChoral[0].uploaded_payment_proof) ? $("#view_formDuetChoral_payment_proof_receipt").text(formDuetChoral[0].uploaded_payment_proof) && $("#view_formDuetChoral_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formDuetChoral[0].uploaded_payment_proof)  :  $("#view_formDuetChoral_payment_proof_receipt").text("-") && $("#view_formDuetChoral_payment_proof_receipt_url").attr("href", "#");

          /* DONWLOAD BUTTON */
          var urlFormDuetChoralPDF = '../function/admin/pendaftaran/sertifikasi/form-duetchoral/getFormDuetChoralReceiptPDF.php?id_pendaftaran=' + $('#view_formDuetChoral_id_receipt').text() +'';

          $("#btn_formDuetChoral_download_pdf").attr("href", urlFormDuetChoralPDF);

          $body.removeClass("loading");
        })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 
      //  Open modal popup
      $("#view_modal_formDuetChoral_receipt").modal("show");
    })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});   

}


function DeleteFormDuetChoral(id, genre, form) {

 $body = $("body");
 $body.addClass("loading");

 var conf = confirm("Anda yakin ingin menghapus record data form ini?");
 if (conf == true) {
  DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_duetchoral", "form_duetchoral_id");
  DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_duetchoral", "form_duetchoral_id");
  $.post(base_url_formDuetChoral + "deleteFormDuetChoral.php", {
   id: id
 },
 function (data, status) {
         // if(data == "success")
         // {
          $body.removeClass("loading");
          alert("Sukses menghapus data!");
                  // reload formDuetChoral by using readRecords();
                  readRecordsFormDuetChoral(genre, form);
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
//       RemoveClassFormDuetChoral();
//       var status = "success";
//       var candidates = document.querySelectorAll("#update_candidates_formDuetChoral input");
//       for(var i = 0; i<candidates.length; i++)
//       {

//          if(candidates[i].value == '')
//          {
//             var id = candidates[i].id;
//             $("#" + id + "").addClass('errorValidation');
//             $("#" + id + "").focus();

//             status = "error";


//          }
//       }
//       return status;
// }

function ChangeFormDuetChoralStatus(id, stat, genre, form)
{
  $body = $("body");
  $body.addClass("loading");
  revenueId = revenue_id_global;
  var status = stat.value;
  var keyword = $('#formDuetChoralSearch').val();
  var selectedClm = $('#formDuetChoralFilter').val();
  var dataCount = $('#formDuetChoralDataCount').val();
  var color = $('option:selected', $(stat)).attr('formDuetChoral_status_color');
  var conf = confirm("Anda yakin ingin mengubah status Form Duet & Choral ini?");

  if (conf == true) 
  {
   $.post(base_url_formDuetChoral + "updateFormDuetChoralStatus.php", {
    id: id,
    status: status
  },
  function (data, status) {
    readRecordsFormDuetChoral(genre, form);
    alert("Sukses mengubah status Form Duet & Choral!");
    $body.removeClass("loading");
         // $.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php",{
         //    keyword: keyword,
         //    selectedClm: selectedClm,
         //    revenueId: revenueId,
         //    dataCount:dataCount

         // },function(data){
         //    $('.records_content').html(data);
         //    $('#formDuetChoralFilter').val(selectedClm);
         //    $('#formDuetChoralDataCount').val(dataCount);
         //    $body.removeClass("loading");
         // });
       })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
 }




 else
 {
   readRecordsFormDuetChoral();
   $body.removeClass("loading");
 }
   // $('#formDuetChoralFilter').val(selectedClm);
   // $('#formDuetChoralDataCount').val(dataCount);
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

     $.post(base_url_formDuetChoral + "readFormDuetChoralDetails.php",
     {
       id:id
     },
     function (data, status) {
       var formDuetChoral = JSON.parse(data);
       var no = parseInt(numCandidates)+1;


       $('#update_candidates_formDuetChoral').append("<div id='updateListBtn"+ button_nums +"' class='form-duetchoral candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT BARU :</label><br></div>");
               // $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div><br>");               
               $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ button_nums +");>x</button></div><br>");               

               $('#updateListBtn'+ button_nums +'').append("<label hidden name='update_formDuetChoral_candidate_id"+ button_nums +"' id='update_formDuetChoral_candidate_id"+ button_nums +"' class='form-control'>");               
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[1+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_first_name"+ button_nums +"' id='update_formDuetChoral_candidate_first_name"+ button_nums +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[2+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_middle_name"+ button_nums +"' id='update_formDuetChoral_candidate_middle_name"+ button_nums +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[3+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_last_name"+ button_nums +"' id='update_formDuetChoral_candidate_last_name"+ button_nums +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[4+formDuetChoral.candidate_count].content_name +"</small><input type='date' name='update_formDuetChoral_candidate_date_of_birth"+ button_nums +"' id='update_formDuetChoral_candidate_date_of_birth"+ button_nums +"' class='form-control'>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formDuetChoral_candidate_gender"+ button_nums +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formDuetChoral_candidate_gender"+ button_nums +"'>Perempuan</label><br>");  
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iyai' name='update_formDuetChoral_candidate_permit"+ button_nums +"'>Iyai</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formDuetChoral_candidate_permit"+ button_nums +"'>Tidak</label><br>");  

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[6+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formDuetChoral_candidate_exam_location"+ button_nums +"' id='update_formDuetChoral_candidate_exam_location"+ button_nums +"'></select>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[7+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formDuetChoral_candidate_examination"+ button_nums +"' id='update_formDuetChoral_candidate_examination"+ button_nums +"'></select>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[8+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formDuetChoral_candidate_price"+ button_nums +"' id='update_formDuetChoral_candidate_price"+ button_nums +"'></select>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[9+formDuetChoral.candidate_count].content_name +"</small><input type='text' disabled name='update_formDuetChoral_candidate_administration_fee"+ button_nums +"' id='update_formDuetChoral_candidate_administration_fee"+ button_nums +"' maxlength='15' value='100000' class='form-control' >");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[10+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_teacher_name"+ button_nums +"' id='update_formDuetChoral_candidate_teacher_name"+ button_nums +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[11+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDuetChoral_candidate_show_teacher_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDuetChoral_candidate_show_teacher_name_status"+ button_nums +"'>Tidak</label><br>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[12+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_applicant_name"+ button_nums +"' id='update_formDuetChoral_candidate_applicant_name"+ button_nums +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[13+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_school_name"+ button_nums +"' id='update_formDuetChoral_candidate_school_name"+ button_nums +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[14+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDuetChoral_candidate_show_school_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDuetChoral_candidate_show_school_name_status"+ button_nums +"'>Tidak</label><br>");
               $('#updateListBtn'+ button_nums +'').append("<small>"+ formDuetChoral[15+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_applicant_email"+ button_nums +"' id='update_formDuetChoral_candidate_applicant_email"+ button_nums +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<hr class='mt-5'>");

               document.getElementById('update_formDuetChoral_candidate_date_of_birth'+ button_nums +'').valueAsDate = new Date();


               /* GET LOCATION LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralExamLocationSelect.php", 
               {
               },
               function (data, status) {   
                 $("#update_formDuetChoral_candidate_exam_location"+ button_nums +"").html(data);
               }
               );

               /* GET EXAM SUITE LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralExaminationSelect.php", 
               {
               },
               function (data, status) {  
                 $("#update_formDuetChoral_candidate_examination"+ button_nums +"").html(data);
               }
               );

               /* GET PRICE LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralPriceSelect.php", 
               {
               },
               function (data, status) {   
                 $("#update_formDuetChoral_candidate_price"+ button_nums +"").html(data);

               }
               );
             });
btnIdxUpdate++;

}


// Read record by id
function GetFormDuetChoralDetails(id) {

   // Add user id to the hidden field for future usage
   $("#update_formDuetChoral_id").val(id);
   $('#update_candidates_formDuetChoral').remove();
   
   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_formDuetChoral + "readFormDuetChoralDetails.php",
   {
    id:id
  },
  function (data, status) {
    var formDuetChoral = JSON.parse(data);

         // Adding existing values to the modal popup fields
         $("#update_formDuetChoral_submitted_time").val(formDuetChoral[0].form_submitted_time);
         $("#update_formDuetChoral_genre_form").val(formDuetChoral[0].genre_name);
         $("#update_formDuetChoral_payment_status").val(formDuetChoral[0].payment_status);


         // APPLICANT DETAIL
         $("#update_formDuetChoral_applicant_name").val(formDuetChoral[0].applicant_name);
         $("#update_formDuetChoral_applicant_address").val(formDuetChoral[0].applicant_address);
         $("#update_formDuetChoral_applicant_postcode").val(formDuetChoral[0].applicant_postcode);
         $("#update_formDuetChoral_applicant_phone_day").val(formDuetChoral[0].applicant_phone_day);
         $("#update_formDuetChoral_applicant_phone_evening").val(formDuetChoral[0].applicant_phone_evening);
         $("#update_formDuetChoral_applicant_email").val(formDuetChoral[0].applicant_email);
         $("input[name=update_formDuetChoral_first_time_status][value=" + formDuetChoral[0].first_time_status + "]").prop('checked', true);

         // ABOUT EXAM
         $("#update_formDuetChoral_centre_name").val(formDuetChoral[0].centre_name);
         $("#update_formDuetChoral_exam_date").val(formDuetChoral[0].exam_date);
         $("input[name=update_formDuetChoral_exam_type][value=" + formDuetChoral[0].exam_type + "]").prop('checked', true);
         $("#update_formDuetChoral_unavailable_date").val(formDuetChoral[0].unavailable_date);
         
         // TEACHER AND SCHOOL NAME
         $("#update_formDuetChoral_teacher_name").val(formDuetChoral[0].teacher_name);
         $("#update_formDuetChoral_teacher_qualification").val(formDuetChoral[0].teacher_qualification);
         $("#update_formDuetChoral_school_name").val(formDuetChoral[0].school_name);
         
         // TOTAL FEE & SIGNATURE
         $("#update_formDuetChoral_total_fees").val(formDuetChoral[0].total_fees);
         $("#update_formDuetChoral_agreement_date").val(formDuetChoral[0].agreement_date);

         // APPLICANT DETAIL
         $("#update_formDuetChoral_special_need_candidate_name").val(formDuetChoral[0].special_need_candidate_name);
         $("#update_formDuetChoral_special_need_info").val(formDuetChoral[0].special_need_info);
         $("#update_formDuetChoral_special_need_requirement").val(formDuetChoral[0].special_need_requirement);
         $("input[name=update_formDuetChoral_braille_certificate][value=" + formDuetChoral[0].braille_certificate + "]").prop('checked', true);


         btnIdxUpdate = formDuetChoral.candidate_count;  

         $('#update_candidate_list_formDuetChoral') .append("<div id='update_candidates_formDuetChoral'></div>");

         $('#update_candidates_formDuetChoral').append("<h5>  Jika kandidat peserta lebih dari 5 orang :</h5>");
         $('#update_candidates_formDuetChoral').append("<label>File Registrasi yang Diunggah:</label><a href='' target='_blank' id='update_formDuetChoral_uploaded_form_url'><input type='text' name='update_formDuetChoral_uploaded_form' id='update_formDuetChoral_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></a>");
         $('#update_candidates_formDuetChoral').append("<input type='file' style='margin-bottom: 15px' name='update_formDuetChoral_uploaded_form_file' id='update_formDuetChoral_uploaded_form_file'  class='form-control-file filestyle' data-text='Ubah File' data-btnClass='btn-primary'>");
         $('#update_candidates_formDuetChoral').append("<hr class='mt-5'>");
         $("#update_formDuetChoral_uploaded_form").val(formDuetChoral[0].uploaded_form) && $("#update_formDuetChoral_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formDuetChoral[0].uploaded_form);
         $("#update_formDuetChoral_uploaded_form_file").filestyle({text: "Update/Upload File Baru"});

         // CANDIDATE <= 5
         if(formDuetChoral.candidate_count > 0)
         { 
          $('#update_candidates_formDuetChoral').append("<h5> Jika kandidat peserta berjumlah 1 - 5 orang :</h5>");

          for(var i = 0; i<formDuetChoral.candidate_count; i++)
          {
           var no = parseInt(i)+1;  
           $('#update_candidates_formDuetChoral').append("<div id='updateListBtn"+ i +"' class='form-duetchoral candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");
               // $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div><br>");               
               $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ i +");>x</button></div><br>");               

               $('#updateListBtn'+ i +'').append("<small>ID Kandidat:</small><input disabled type='text' name='update_formDuetChoral_candidate_id"+ i +"' id='update_formDuetChoral_candidate_id"+ i +"' class='form-control'>");               
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[1+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_first_name"+ i +"' id='update_formDuetChoral_candidate_first_name"+ i +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[2+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_middle_name"+ i +"' id='update_formDuetChoral_candidate_middle_name"+ i +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[3+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_last_name"+ i +"' id='update_formDuetChoral_candidate_last_name"+ i +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[4+formDuetChoral.candidate_count].content_name +"</small><input type='date' name='update_formDuetChoral_candidate_date_of_birth"+ i +"' id='update_formDuetChoral_candidate_date_of_birth"+ i +"' class='form-control'>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formDuetChoral_candidate_gender"+ i +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formDuetChoral_candidate_gender"+ i +"'>Perempuan</label><br>");  
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[5+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Iya' name='update_formDuetChoral_candidate_permit"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='Tidak' name='update_formDuetChoral_candidate_permit"+ i +"'>Tidak</label><br>");  

               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[6+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formDuetChoral_candidate_exam_location"+ i +"' id='update_formDuetChoral_candidate_exam_location"+ i +"'></select>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[7+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formDuetChoral_candidate_examination"+ i +"' id='update_formDuetChoral_candidate_examination"+ i +"'></select>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[8+formDuetChoral.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formDuetChoral_candidate_price"+ i +"' id='update_formDuetChoral_candidate_price"+ i +"'></select>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[9+formDuetChoral.candidate_count].content_name +"</small><input type='text' disabled name='update_formDuetChoral_candidate_administration_fee"+ i +"' id='update_formDuetChoral_candidate_administration_fee"+ i +"' maxlength='15' value='100000' class='form-control' >");

               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[10+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_teacher_name"+ i +"' id='update_formDuetChoral_candidate_teacher_name"+ i +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[11+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDuetChoral_candidate_show_teacher_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDuetChoral_candidate_show_teacher_name_status"+ i +"'>Tidak</label><br>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[12+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_applicant_name"+ i +"' id='update_formDuetChoral_candidate_applicant_name"+ i +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");

               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[13+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_school_name"+ i +"' id='update_formDuetChoral_candidate_school_name"+ i +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[14+formDuetChoral.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formDuetChoral_candidate_show_school_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formDuetChoral_candidate_show_school_name_status"+ i +"'>Tidak</label><br>");
               $('#updateListBtn'+ i +'').append("<small>"+ formDuetChoral[15+formDuetChoral.candidate_count].content_name +"</small><input type='text' name='update_formDuetChoral_candidate_applicant_email"+ i +"' id='update_formDuetChoral_candidate_applicant_email"+ i +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");



               $('#updateListBtn'+ i +'').append("<hr class='mt-5'>");


               /* GET LOCATION LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralExamLocationSelect.php", 
               {
               },
               function (data, status) {   
                $(".form_select_exam_location").html(data);
                /*SET DATA*/
                for(var i = 0; i<formDuetChoral.candidate_count; i++)
                {
                 $("#update_formDuetChoral_candidate_exam_location"+ i +"").val(formDuetChoral[i+1].exam_location);
               }
             }
             );

               /* GET EXAM SUITE LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralExaminationSelect.php", 
               {
               },
               function (data, status) {  
                $(".form_select_examination").html(data);
                /*SET DATA*/
                for(var i = 0; i<formDuetChoral.candidate_count; i++)
                {
                 $("#update_formDuetChoral_candidate_examination"+ i +"").val(formDuetChoral[i+1].examination);
               }
             }
             );

               /* GET PRICE LIST */
               $.post(base_url_formDuetChoral + "readFormDuetChoralPriceSelect.php", 
               {
               },
               function (data, status) {   
                $(".form_select_price").html(data);
                /*SET DATA*/
                for(var i = 0; i<formDuetChoral.candidate_count; i++)
                {
                 $("#update_formDuetChoral_candidate_price"+ i +"").val(formDuetChoral[i+1].price);
               }
             }
             );

               /*SET DATA*/
               $("#update_formDuetChoral_candidate_id"+ i +"").val(formDuetChoral[i+1].form_duetchoral_candidate_id);               
               $("#update_formDuetChoral_candidate_first_name"+ i +"").val(formDuetChoral[i+1].candidate_first_name);
               $("#update_formDuetChoral_candidate_middle_name"+ i +"").val(formDuetChoral[i+1].candidate_middle_name);
               $("#update_formDuetChoral_candidate_last_name"+ i +"").val(formDuetChoral[i+1].candidate_last_name);
               $("#update_formDuetChoral_candidate_date_of_birth"+ i +"").val(formDuetChoral[i+1].candidate_date_of_birth);
               $("input[name=update_formDuetChoral_candidate_gender"+ i +"][value=" + formDuetChoral[i+1].candidate_gender + "]").prop('checked', true);
               $("input[name=update_formDuetChoral_candidate_permit"+ i +"][value=" + formDuetChoral[i+1].candidate_permit + "]").prop('checked', true);

               $("#update_formDuetChoral_candidate_administration_fee"+ i +"").val(formDuetChoral[i+1].administration_fee);

               $("#update_formDuetChoral_candidate_teacher_name"+ i +"").val(formDuetChoral[i+1].teacher_name);
               $("input[name=update_formDuetChoral_candidate_show_teacher_name_status"+ i +"][value=" + formDuetChoral[i+1].show_teacher_name_status + "]").prop('checked', true);
               $("#update_formDuetChoral_candidate_school_name"+ i +"").val(formDuetChoral[i+1].school_name);
               $("input[name=update_formDuetChoral_candidate_show_school_name_status"+ i +"][value=" + formDuetChoral[i+1].show_school_name_status + "]").prop('checked', true);

               $("#update_formDuetChoral_candidate_applicant_name"+ i +"").val(formDuetChoral[i+1].applicant_name);
               $("#update_formDuetChoral_candidate_applicant_email"+ i +"").val(formDuetChoral[i+1].applicant_email);

             }

           }
           $body.removeClass("loading");
         }
         )
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   //  Open modal popup
   $("#update_modal_formDuetChoral").modal("show");
 }

 function UpdateFormDuetChoralDetails()
 {
   $body = $("body");
   $body.addClass("loading");



   var form = $('#modalFormUpdateFormDuetChoral')[0]; 
   var formData = new FormData(form);


   formData.append("update_formDuetChoral_payment_status", $("#update_formDuetChoral_payment_status").val());
   formData.append("update_formDuetChoral_genre_form", $("#update_formDuetChoral_genre_form").val());
   formData.append("update_formDuetChoral_first_time_status", $('input[name=update_formDuetChoral_first_time_status]:checked').val());
   formData.append("update_formDuetChoral_exam_type", $('input[name=update_formDuetChoral_exam_type]:checked').val());
   formData.append("update_formDuetChoral_braille_certificate", $('input[name=update_formDuetChoral_braille_certificate]:checked').val());

   var buttons = document.querySelectorAll("#update_candidates_formDuetChoral .candidate_list");
   
   var form_duetchoral_candidate_id = [];
   var candidate_first_name = [];
   var candidate_middle_name = [];
   var candidate_last_name = [];
   var candidate_date_of_birth = [];
   var candidate_gender = []; 
   var candidate_permit = [];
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
    if($('#update_formDuetChoral_candidate_id'+ i +'').length)
    {
     form_duetchoral_candidate_id.push($('#update_formDuetChoral_candidate_id'+ i +'').val());
     candidate_first_name.push($('#update_formDuetChoral_candidate_first_name'+ i +'').val());
     candidate_middle_name.push($('#update_formDuetChoral_candidate_middle_name'+ i +'').val());
     candidate_last_name.push($('#update_formDuetChoral_candidate_last_name'+ i +'').val());
     candidate_date_of_birth.push($('#update_formDuetChoral_candidate_date_of_birth'+ i +'').val());
     candidate_gender.push($('input[name=update_formDuetChoral_candidate_gender'+ i +']:checked').val());
     candidate_gender.push($('input[name=update_formDuetChoral_candidate_permit'+ i +']:checked').val());

     exam_location.push($('#update_formDuetChoral_candidate_exam_location'+ i +'').val());
     examination.push($('#update_formDuetChoral_candidate_examination'+ i +'').val());
     price.push($('#update_formDuetChoral_candidate_price'+ i +'').val());
     administration_fee.push($('#update_formDuetChoral_candidate_administration_fee'+ i +'').val());

     teacher_name.push($('#update_formDuetChoral_candidate_teacher_name'+ i +'').val());
     show_teacher_name_status.push($('input[name=update_formDuetChoral_candidate_show_teacher_name_status'+ i +']:checked').val());
     school_name.push($('#update_formDuetChoral_candidate_school_name'+ i +'').val());
     show_school_name_status.push($('input[name=update_formDuetChoral_candidate_show_school_name_status'+ i +']:checked').val());
     applicant_name.push($('#update_formDuetChoral_candidate_applicant_name'+ i +'').val());
     applicant_email.push($('#update_formDuetChoral_candidate_applicant_email'+ i +'').val());
   }
 }

 for (var i = 0; i < form_duetchoral_candidate_id.length; i++) {

  formData.append("update_formDuetChoral_candidate_id[]", form_duetchoral_candidate_id[i]);
  formData.append("update_formDuetChoral_candidate_first_name[]", candidate_first_name[i]);
  formData.append("update_formDuetChoral_candidate_middle_name[]", candidate_middle_name[i]);
  formData.append("update_formDuetChoral_candidate_last_name[]", candidate_last_name[i]);
  formData.append("update_formDuetChoral_candidate_date_of_birth[]", candidate_date_of_birth[i]);
  formData.append("update_formDuetChoral_candidate_gender[]", candidate_gender[i]);
  formData.append("update_formDuetChoral_candidate_permit[]", candidate_permitr[i]);

  formData.append("update_formDuetChoral_candidate_exam_location[]", exam_location[i]);
  formData.append("update_formDuetChoral_candidate_examination[]", examination[i]);
  formData.append("update_formDuetChoral_candidate_price[]", price[i]);
  formData.append("update_formDuetChoral_candidate_administration_fee[]", administration_fee[i]);

  formData.append("update_formDuetChoral_candidate_teacher_name[]", teacher_name[i]);
  formData.append("update_formDuetChoral_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);
  formData.append("update_formDuetChoral_candidate_school_name[]", school_name[i]);
  formData.append("update_formDuetChoral_candidate_show_school_name_status[]", show_school_name_status[i]);
  formData.append("update_formDuetChoral_candidate_applicant_name[]", applicant_name[i]);
  formData.append("update_formDuetChoral_candidate_applicant_email[]", applicant_email[i]);
}

if (document.getElementById("update_formDuetChoral_uploaded_form_file").files.length) 
{
  formData.append("update_formDuetChoral_uploaded_form_file", $("#update_formDuetChoral_uploaded_form_file").val());
}
else
{
  formData.append("update_formDuetChoral_uploaded_form_file", $("#update_formDuetChoral_uploaded_form").val());
}

$.ajax({
  url: base_url_formDuetChoral + "updateFormDuetChoralDetails.php",
  method: 'POST',
  data: formData,
  contentType: false,
  processData: false,
  success: function(response){
   if(response == "ERROR_FIELD_NULL")
   {
            // Remove CSS Class
            RemoveClassFormDuetChoral();
            ErrorEmptyFieldFormDuetChoral();
          }
          else if(response == "ERROR_DATE_FORMAT")
          {
            RemoveClassFormDuetChoral()
            ErrorDateFormatFormDuetChoral();
          }
          else if(response == "ERROR_EMAIL_FORMAT")
          {
            RemoveClassFormDuetChoral()
            ErrorEmailFormatFormDuetChoral();
          }
          else if (response == "success")
          {  

            alert("Sukses ubah data form");

            // close the pop up
            $("#update_modal_formDuetChoral").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormDuetChoral();

            // read records again;
            readRecordsFormDuetChoral();

            // clear fields from the popup
            clearRecordsFormDuetChoral();

          }
          $body.removeClass("loading");
        } 
      });

}


function sortFormDuetChoral(n) {
 var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
 table = document.getElementById("formDuetChoralTable");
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