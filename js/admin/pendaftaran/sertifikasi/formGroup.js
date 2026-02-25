var base_url_formGroup = "../function/admin/pendaftaran/sertifikasi/form-group/";



var btnIdxAdd = 0;

var btnIdxUpdate = 0;





// SEARCH - FILTER

$(document).ready(function()

{ 

   // Press Enter

   $('#formGroupSearch').keyup(function(e){

      if(e.keyCode == 13)

      {

         $(this).trigger("enterKey");

      }

   });

   $('#formGroupSearch').bind("enterKey",function(e){

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formGroupSearch').val();

     var selectedClm = $('#formGroupFilter').val();

     var dataCount = $('#formGroupDataCount').val();



     $.get(base_url_formGroup + "readFormGroupRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



    },function(data){

       $('.records_content').html(data);

       $('#formGroupFilter').val(selectedClm);

       $('#formGroupDataCount').val(dataCount);

       $body.removeClass("loading");

    })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

   });

  });



   $('#formGroupFilter').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formGroupSearch').val();

     var selectedClm = $('#formGroupFilter').val();

     var dataCount = $('#formGroupDataCount').val();



     $.get(base_url_formGroup + "readFormGroupRecords.php",{

       keyword: keyword,

       selectedClm: selectedClm,

       revenueId: revenueId,

       dataCount:dataCount



    },function(data){

       $('.records_content').html(data);

       $('#formGroupFilter').val(selectedClm);

       $('#formGroupDataCount').val(dataCount);

       $body.removeClass("loading");

    })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

   });



  });



   $('#formGroupDataCount').change(function()

   {

     $body = $("body");

     $body.addClass("loading");

     revenueId = revenue_id_global;

     var keyword = $('#formGroupSearch').val();

     var selectedClm = $('#formGroupFilter').val();

     var dataCount = $('#formGroupDataCount').val();



     $.get(base_url_formGroup + "readFormGroupRecords.php",{

       keyword: keyword,

       dataCount: dataCount,

       revenueId: revenueId,

       dataCount:dataCount



    },function(data){

       $('.records_content').html(data);

       $('#formGroupFilter').val(selectedClm);

       $('#formGroupDataCount').val(dataCount);

       $body.removeClass("loading");

    })

     .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

   });



  });



   



});



function GetFormGroupReceiptPDF()

{

  var url = '../function/admin/pendaftaran/sertifikasi/form-group/getFormGroupReceiptPDF.php?id_pendaftaran=' + $('#view_formGroup_id_receipt').text() +'';

  window.location.href = url;



}





function readRecordsFormGroup(genre, form, revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

   revenueId = revenue_id_global;

   $body = $("body");

   $body.addClass("loading");

   if(dataCount)

      var dataCount = $('#formGroupDataCount').val();

   else

      var dataCount = 5;

   $.get(base_url_formGroup + "readFormGroupRecords.php", {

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

      $('#formGroupDataCount').val(dataCount);

      $body.removeClass("loading");

   }

   )

   .fail(function(xhr, status, error) {

      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

   });



}



function clearRecordsFormGroup()

{

   $('#candidates_formGroup').remove();

   $('#view_candidates_formGroup').remove();

   $('#update_candidates_formGroup').remove();



   document.getElementById("modalFormViewFormGroup").reset();

   document.getElementById("modalFormUpdateFormGroup").reset();







   btnIdxAdd = 0;

   btnIdxUpdate = 0;



}



function validateEmail(email) {

  var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

  return re.test(email);

}



function RemoveClassFormGroup() 

{

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  $('#update_formGroup_candidate_applicant_email'+ i +'').removeClass('errorValidation');

  $('#update_formGroup_candidate_applicant_name'+ i +'').removeClass('errorValidation');

  $('#update_formGroup_candidate_first_name'+ i +'').removeClass('errorValidation');

}





$('#update_formGroup_total_fees').removeClass('errorValidation');

$('#update_formGroup_unavailable_date').removeClass('errorValidation');

$('#update_formGroup_centre_name').removeClass('errorValidation');

$('#update_formGroup_applicant_email').removeClass('errorValidation');

$('#update_formGroup_applicant_phone_evening').removeClass('errorValidation');

$('#update_formGroup_applicant_phone_day').removeClass('errorValidation');

$('#update_formGroup_applicant_postcode').removeClass('errorValidation');

$('#update_formGroup_applicant_address').removeClass('errorValidation');

$('#update_formGroup_applicant_name').removeClass('errorValidation');



}



function ErrorDateFormatFormGroup() {





 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formGroup_candidate_id'+ i +'').length)

  {

   if($('#update_formGroup_candidate_date_of_birth'+ i +'').val() > getCurrentDate())

   {

    $('#update_formGroup_candidate_date_of_birth'+ i +'').addClass('errorValidation');

    $('#update_formGroup_candidate_date_of_birth'+ i +'').focus();

 }

}

}

alert("Harap masukkan format tanggal yang benar!");

}







function ErrorEmailFormatFormGroup() {









 /*DETAIL CANDIDATE*/

 for(var i = btnIdxUpdate; i>=0;i--)

 {

  if($('#update_formGroup_candidate_id'+ i +'').length)



  {

   if (!validateEmail($('#update_formGroup_candidate_applicant_email'+ i +'').val()))

   {

    $('#update_formGroup_candidate_applicant_email'+ i +'').addClass('errorValidation');

    $('#update_formGroup_candidate_applicant_email'+ i +'').focus();

 }

}

}



if (!validateEmail($('#update_formGroup_applicant_email').val())) 

{

  $('#update_formGroup_applicant_email').addClass('errorValidation');

  $('#update_formGroup_applicant_email').focus();

}

alert("Harap masukkan format email yang benar!");

}





 //ERROR VALIDATION

 function ErrorEmptyFieldFormGroup() {





   /*DETAIL CANDIDATE*/

   for(var i = btnIdxUpdate; i>=0;i--)

   {

    if($('#update_formGroup_candidate_id'+ i +'').length)

    {

     if($('#update_formGroup_candidate_applicant_email'+ i +'').val() == "")

     {

      $('#update_formGroup_candidate_applicant_email'+ i +'').addClass('errorValidation');

      $('#update_formGroup_candidate_applicant_email'+ i +'').focus();

   }

   if($('#update_formGroup_candidate_applicant_name'+ i +'').val() == "")

   {

      $('#update_formGroup_candidate_applicant_name'+ i +'').addClass('errorValidation');

      $('#update_formGroup_candidate_applicant_name'+ i +'').focus();

   }

   if($('#update_formGroup_candidate_first_name'+ i +'').val() == "")

   {

      $('#update_formGroup_candidate_first_name'+ i +'').addClass('errorValidation');

      $('#update_formGroup_candidate_first_name'+ i +'').focus();

   }

}

}



if($('#update_formGroup_total_fees').val() == "")

{

  $('#update_formGroup_total_fees').addClass('errorValidation');

  $('#update_formGroup_total_fees').focus();

}

if($('#update_formGroup_unavailable_date').val() == "")

{

  $('#update_formGroup_unavailable_date').addClass('errorValidation');

  $('#update_formGroup_unavailable_date').focus();

}

if($('#update_formGroup_centre_name').val() == "")

{

  $('#update_formGroup_centre_name').addClass('errorValidation');

  $('#update_formGroup_centre_name').focus();

}

if($('#update_formGroup_applicant_email').val() == "")

{

  $('#update_formGroup_applicant_email').addClass('errorValidation');

  $('#update_formGroup_applicant_email').focus();

}

if($('#update_formGroup_applicant_phone_evening').val() == "")

{

  $('#update_formGroup_applicant_phone_evening').addClass('errorValidation');

  $('#update_formGroup_applicant_phone_evening').focus();

}

if($('#update_formGroup_applicant_phone_day').val() == "")

{

  $('#update_formGroup_applicant_phone_day').addClass('errorValidation');

  $('#update_formGroup_applicant_phone_day').focus();

}

if($('#update_formGroup_applicant_postcode').val() == "")

{

  $('#update_formGroup_applicant_postcode').addClass('errorValidation');

  $('#update_formGroup_applicant_postcode').focus();

}

if($('#update_formGroup_applicant_address').val() == "")

{

  $('#update_formGroup_applicant_address').addClass('errorValidation');

  $('#update_formGroup_applicant_address').focus();

}

if($('#update_formGroup_applicant_name').val() == "")

{

  $('#update_formGroup_applicant_name').addClass('errorValidation');

  $('#update_formGroup_applicant_name').focus();

}



alert("Harap isi field yang ditandai !");



}



function ViewDataFormGroup(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormGroup.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formGroup').remove();



    $("#view_formGroup_id").text(id);



    $.post(base_url_formGroup + "readFormGroupDetails.php",

    {

     id:id

  },

  function (data, status) {

         // Parse json data

         var formGroup = JSON.parse(data);



         // Adding existing values to the modal popup fields

         (formGroup[0].exam_type) ? $("#view_formGroup_exam_type").text(formGroup[0].exam_type)  :  $("#view_formGroup_exam_type").text("-");

         (formGroup[0].form_submitted_time) ? $("#view_formGroup_submitted_time").text(formGroup[0].form_submitted_time)  :  $("#view_formGroup_submitted_time").text("-");

         (formGroup[0].genre_name) ? $("#view_formGroup_genre_form").text(formGroup[0].genre_name)  :  $("#view_formGroup_genre_form").text("-");   

         (formGroup[0].payment_status) ? $("#view_formGroup_payment_status").text(formGroup[0].payment_status)  :  $("#view_formGroup_payment_status").text("-");



         // APPLICANT DETAIL

         (formGroup[0].applicant_name) ? $("#view_formGroup_applicant_name").text(formGroup[0].applicant_name)  :  $("#view_formGroup_applicant_name").text("-");

         (formGroup[0].applicant_address) ? $("#view_formGroup_applicant_address").text(formGroup[0].applicant_address)  :  $("#view_formGroup_applicant_address").text("-");

         (formGroup[0].applicant_postal_code) ? $("#view_formGroup_applicant_postcode").text(formGroup[0].applicant_postal_code)  :  $("#view_formGroup_applicant_postcode").text("-");

         (formGroup[0].applicant_phone) ? $("#view_formGroup_applicant_phone").text(formGroup[0].applicant_phone)  :  $("#view_formGroup_applicant_phone").text("-");

         (formGroup[0].applicant_country) ? $("#view_formGroup_applicant_country").text(formGroup[0].applicant_country)  :  $("#view_formGroup_applicant_country").text("-");

         (formGroup[0].applicant_city) ? $("#view_formGroup_applicant_city").text(formGroup[0].applicant_city)  :  $("#view_formGroup_applicant_city").text("-");

         (formGroup[0].applicant_region) ? $("#view_formGroup_applicant_region").text(formGroup[0].applicant_region)  :  $("#view_formGroup_applicant_region").text("-");

         (formGroup[0].applicant_email) ? $("#view_formGroup_applicant_email").text(formGroup[0].applicant_email)  :  $("#view_formGroup_applicant_email").text("-");

         (formGroup[0].first_time_status) ? $("#view_formGroup_first_time_status").text(formGroup[0].first_time_status)  :  $("#view_formGroup_first_time_status").text("-");

         (formGroup[0].exam_centre_name) ? $("#view_formGroup_centre_name").text(formGroup[0].exam_centre_name)  :  $("#view_formGroup_centre_name").text("-");

         (formGroup[0].show_exam_centre_name_status) ? $("#view_formGroup_show_exam_centre_name_status").text(formGroup[0].show_exam_centre_name_status)  :  $("#view_formGroup_show_exam_centre_name_status").text("-");



         // ABOUT EXAM

         // (formGroup[0].centre_name) ? $("#view_formGroup_centre_name").text(formGroup[0].centre_name)  :  $("#view_formGroup_centre_name").text("-");

         (formGroup[0].exam_location) ? $("#view_formGroup_exam_location").text(formGroup[0].exam_location)  :  $("#view_formGroup_exam_location").text("-");

         (formGroup[0].agreement) ? $("#view_formGroup_agreement").text(formGroup[0].agreement)  :  $("#view_formGroup_agreement").text("-");

         (formGroup[0].unavailable_date) ? $("#view_formGroup_unavailable_date").text(formGroup[0].unavailable_date)  :  $("#view_formGroup_unavailable_date").text("-");

         

         // GROUP DETAIL

         (formGroup[0].group_name) ? $("#view_formGroup_group_name").text(formGroup[0].group_name)  :  $("#view_formGroup_group_name").text("-");

         (formGroup[0].group_subject) ? $("#view_formGroup_subject").text(formGroup[0].group_subject)  :  $("#view_formGroup_subject").text("-");

         (formGroup[0].group_grade) ? $("#view_formGroup_grade").text(formGroup[0].group_grade)  :  $("#view_formGroup_grade").text("-");

         (formGroup[0].group_conductor) ? $("#view_formGroup_conductor").text(formGroup[0].group_conductor)  :  $("#view_formGroup_conductor").text("-");

         (formGroup[0].group_accompanist) ? $("#view_formGroup_accompanist").text(formGroup[0].group_accompanist)  :  $("#view_formGroup_accompanist").text("-");

         $("#view_formGroup_grade_and_price").text(formGroup[0].group_level +' - '+ RupiahConvert(formGroup[0].group_price)); 



         // TEACHER AND SCHOOL NAME

         (formGroup[0].teacher_name) ? $("#view_formGroup_teacher_name").text(formGroup[0].teacher_name)  :  $("#view_formGroup_teacher_name").text("-");

         (formGroup[0].teacher_qualification) ? $("#view_formGroup_teacher_qualification").text(formGroup[0].teacher_qualification)  :  $("#view_formGroup_teacher_qualification").text("-");

         (formGroup[0].school_name) ? $("#view_formGroup_school_name").text(formGroup[0].school_name)  :  $("#view_formGroup_school_name").text("-");

         

         // TOTAL FEE & SIGNATURE

         (formGroup[0].total_fees) ? $("#view_formGroup_total_fees").text(formGroup[0].total_fees)  :  $("#view_formGroup_total_fees").text("-");

         (formGroup[0].agreement_date) ? $("#view_formGroup_agreement_date").text(formGroup[0].agreement_date)  :  $("#view_formGroup_agreement_date").text("-");



         // SPECIAL NEED CANDIDATE

         // (formGroup[0].special_need_candidate_name) ? $("#view_formGroup_special_need_candidate_name").text(formGroup[0].special_need_candidate_name)  :  $("#view_formGroup_special_need_candidate_name").text("-");

         (formGroup[0].special_need_candidate_first_name) ? $("#view_formGroup_special_need_candidate_first_name").text(formGroup[0].special_need_candidate_first_name)  :  $("#view_formGroup_special_need_candidate_first_name").text("-");

         (formGroup[0].special_need_candidate_middle_name) ? $("#view_formGroup_special_need_candidate_middle_name").text(formGroup[0].special_need_candidate_middle_name)  :  $("#view_formGroup_special_need_candidate_middle_name").text("-");

         (formGroup[0].special_need_candidate_last_name) ? $("#view_formGroup_special_need_candidate_last_name").text(formGroup[0].special_need_candidate_last_name)  :  $("#view_formGroup_special_need_candidate_last_name").text("-");

         (formGroup[0].special_need_info) ? $("#view_formGroup_special_need_info").text(formGroup[0].special_need_info)  :  $("#view_formGroup_special_need_info").text("-");

         (formGroup[0].special_need_requirement) ? $("#view_formGroup_special_need_requirement").text(formGroup[0].special_need_requirement)  :  $("#view_formGroup_special_need_requirement").text("-");

         // (formGroup[0].braille_certificate) ? $("#view_formGroup_braille_certificate").text(formGroup[0].braille_certificate)  :  $("#view_formGroup_braille_certificate").text("-");



         // CANDIDATE <= 5

         if(formGroup.candidate_count > 0)

         {              

          $('#view_candidate_list_formGroup') .append("<div id='view_candidates_formGroup'></div>");



          for(var i = 0; i<formGroup.candidate_count; i++)

          {

           var no = parseInt(i)+1;

           $('#view_candidates_formGroup').append("<div id='viewListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

           $('#viewListBtn'+ i +'').append("<small>ID Pendaftaran Kandidat:</small><label name='view_formGroup_candidate_id"+ i +"' id='view_formGroup_candidate_id"+ i +"' class='form-control'>");               

           $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-group col-sm'><small>"+ 

            formGroup[25+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_first_name"+ i +"' id='view_formGroup_candidate_first_name"+ i +"' class='form-control'></div><div class='form-group col-sm'><small>"+ 

            formGroup[26+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_middle_name"+ i +"' id='view_formGroup_candidate_middle_name"+ i +"' class='form-control'></div><div class='form-group col-sm'><small>"+ 

            formGroup[27+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_last_name"+ i +"' id='view_formGroup_candidate_last_name"+ i +"' class='form-control'></div></div>");

           $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-group col-sm'><small>"+ 

            formGroup[28+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_birthdate"+ i +"' id='view_formGroup_candidate_birthdate"+ i +"' class='form-control'></div><div class='form-group col-sm'><small>"+ 

            formGroup[29+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_gender"+ i +"' id='view_formGroup_candidate_gender"+ i +"' class='form-control'></div><div class='form-group col-sm'><small>"+ 

            formGroup[30+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_email"+ i +"' id='view_formGroup_candidate_email"+ i +"' class='form-control'></div></div>");
          
          $('#viewListBtn'+ i +'').append("<div class='row'><div class='form-group col-sm'><small>"+ 
           
            formGroup[65+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_permit"+ i +"' id='view_formGroup_candidate_permit"+ i +"' class='form-control'></div></div>");

           $('#viewListBtn'+ i +'').append("<hr class='mt-5'>");



               // SET DATA

               (formGroup[i+1].form_group_candidate_id) ? $("#view_formGroup_candidate_id"+ i +"").text(formGroup[i+1].form_group_candidate_id)  :  $("#view_formGroup_candidate_id"+ i +"").text("-");               

               (formGroup[i+1].candidate_first_name) ? $("#view_formGroup_candidate_first_name"+ i +"").text(formGroup[i+1].candidate_first_name)  :  $("#view_formGroup_candidate_first_name"+ i +"").text("-");

               (formGroup[i+1].candidate_middle_name) ? $("#view_formGroup_candidate_middle_name"+ i +"").text(formGroup[i+1].candidate_middle_name)  :  $("#view_formGroup_candidate_middle_name"+ i +"").text("-");

               (formGroup[i+1].candidate_last_name) ? $("#view_formGroup_candidate_last_name"+ i +"").text(formGroup[i+1].candidate_last_name)  :  $("#view_formGroup_candidate_last_name"+ i +"").text("-");

               (formGroup[i+1].candidate_birthdate) ? $("#view_formGroup_candidate_birthdate"+ i +"").text(formGroup[i+1].candidate_birthdate)  :  $("#view_formGroup_candidate_birthdate"+ i +"").text("-");

               (formGroup[i+1].candidate_gender) ? $("#view_formGroup_candidate_gender"+ i +"").text(formGroup[i+1].candidate_gender)  :  $("#view_formGroup_candidate_gender"+ i +"").text("-"); 

               (formGroup[i+1].candidate_email) ? $("#view_formGroup_candidate_email"+ i +"").text(formGroup[i+1].candidate_email)  :  $("#view_formGroup_candidate_emails"+ i +"").text("-"); 
           
               (formGroup[i+1].candidate_permit) ? $("#view_formGroup_candidate_permit"+ i +"").text(formGroup[i+1].candidate_permit)  :  $("#view_formGroup_candidate_permit"+ i +"").text("-"); 



            }

         }

         else

         {

            // CANDIDATE > 5

            $('#view_candidate_list_formGroup') .append("<div id='view_candidates_formGroup'></div>");

            $('#view_candidates_formGroup') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formGroup_uploaded_form_url'><label name='view_formGroup_uploaded_form' id='view_formGroup_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formGroup[0].uploaded_form) ? $("#view_formGroup_uploaded_form").text(formGroup[0].uploaded_form) && $("#view_formGroup_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formGroup[0].uploaded_form)  :  $("#view_formGroup_uploaded_form").text("-") && $("#view_formGroup_uploaded_form_url").attr("href", "#");

         }

         $body.removeClass("loading");

      })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formGroup").modal("show");

   })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});   



}



// View data by id

function ViewDataFormGroup2(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormGroup.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formGroup').remove();



    $("#view_formGroup_id").text(id);



    $.post(base_url_formGroup + "readFormGroupDetails.php",

    {

     id:id

  },

  function (data, status) {

         // Parse json data

         var formGroup = JSON.parse(data);



         // Adding existing values to the modal popup fields

         (formGroup[0].form_submitted_time) ? $("#view_formGroup_submitted_time").text(formGroup[0].form_submitted_time)  :  $("#view_formGroup_submitted_time").text("-");

         (formGroup[0].genre_name) ? $("#view_formGroup_genre_form").text(formGroup[0].genre_name)  :  $("#view_formGroup_genre_form").text("-");   

         (formGroup[0].payment_status) ? $("#view_formGroup_payment_status").text(formGroup[0].payment_status)  :  $("#view_formGroup_payment_status").text("-");



         // APPLICANT DETAIL

         (formGroup[0].applicant_name) ? $("#view_formGroup_applicant_name").text(formGroup[0].applicant_name)  :  $("#view_formGroup_applicant_name").text("-");

         (formGroup[0].applicant_address) ? $("#view_formGroup_applicant_address").text(formGroup[0].applicant_address)  :  $("#view_formGroup_applicant_address").text("-");

         (formGroup[0].applicant_postcode) ? $("#view_formGroup_applicant_postcode").text(formGroup[0].applicant_postcode)  :  $("#view_formGroup_applicant_postcode").text("-");

         (formGroup[0].applicant_phone_day) ? $("#view_formGroup_applicant_phone_day").text(formGroup[0].applicant_phone_day)  :  $("#view_formGroup_applicant_phone_day").text("-");

         (formGroup[0].applicant_phone_evening) ? $("#view_formGroup_applicant_phone_evening").text(formGroup[0].applicant_phone_evening)  :  $("#view_formGroup_applicant_phone_evening").text("-");

         (formGroup[0].applicant_email) ? $("#view_formGroup_applicant_email").text(formGroup[0].applicant_email)  :  $("#view_formGroup_applicant_email").text("-");

         (formGroup[0].first_time_status) ? $("#view_formGroup_first_time_status").text(formGroup[0].first_time_status)  :  $("#view_formGroup_first_time_status").text("-");



         // ABOUT EXAM

         (formGroup[0].centre_name) ? $("#view_formGroup_centre_name").text(formGroup[0].centre_name)  :  $("#view_formGroup_centre_name").text("-");

         (formGroup[0].exam_date) ? $("#view_formGroup_exam_date").text(formGroup[0].exam_date)  :  $("#view_formGroup_exam_date").text("-");

         (formGroup[0].exam_type) ? $("#view_formGroup_exam_type").text(formGroup[0].exam_type)  :  $("#view_formGroup_exam_type").text("-");

         (formGroup[0].unavailable_date) ? $("#view_formGroup_unavailable_date").text(formGroup[0].unavailable_date)  :  $("#view_formGroup_unavailable_date").text("-");

         

         // TEACHER AND SCHOOL NAME

         (formGroup[0].teacher_name) ? $("#view_formGroup_teacher_name").text(formGroup[0].teacher_name)  :  $("#view_formGroup_teacher_name").text("-");

         (formGroup[0].teacher_qualification) ? $("#view_formGroup_teacher_qualification").text(formGroup[0].teacher_qualification)  :  $("#view_formGroup_teacher_qualification").text("-");

         (formGroup[0].school_name) ? $("#view_formGroup_school_name").text(formGroup[0].school_name)  :  $("#view_formGroup_school_name").text("-");

         

         // TOTAL FEE & SIGNATURE

         (formGroup[0].total_fees) ? $("#view_formGroup_total_fees").text(formGroup[0].total_fees)  :  $("#view_formGroup_total_fees").text("-");

         (formGroup[0].agreement_date) ? $("#view_formGroup_agreement_date").text(formGroup[0].agreement_date)  :  $("#view_formGroup_agreement_date").text("-");



         // APPLICANT DETAIL

         (formGroup[0].special_need_candidate_name) ? $("#view_formGroup_special_need_candidate_name").text(formGroup[0].special_need_candidate_name)  :  $("#view_formGroup_special_need_candidate_name").text("-");

         (formGroup[0].special_need_info) ? $("#view_formGroup_special_need_info").text(formGroup[0].special_need_info)  :  $("#view_formGroup_special_need_info").text("-");

         (formGroup[0].special_need_requirement) ? $("#view_formGroup_special_need_requirement").text(formGroup[0].special_need_requirement)  :  $("#view_formGroup_special_need_requirement").text("-");

         (formGroup[0].braille_certificate) ? $("#view_formGroup_braille_certificate").text(formGroup[0].braille_certificate)  :  $("#view_formGroup_braille_certificate").text("-");



         // CANDIDATE <= 5

         if(formGroup.candidate_count > 0)

         {              

            $('#view_candidate_list_formGroup') .append("<div id='view_candidates_formGroup'></div>");



            for(var i = 0; i<formGroup.candidate_count; i++)

            {

               var no = parseInt(i)+1;

               $('#view_candidates_formGroup').append("<div id='viewListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

               $('#viewListBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formGroup_candidate_id"+ i +"' id='view_formGroup_candidate_id"+ i +"' class='form-control'>");               

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[1+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_first_name"+ i +"' id='view_formGroup_candidate_first_name"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[2+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_middle_name"+ i +"' id='view_formGroup_candidate_middle_name"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[3+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_last_name"+ i +"' id='view_formGroup_candidate_last_name"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[4+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_date_of_birth"+ i +"' id='view_formGroup_candidate_date_of_birth"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[5+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_gender"+ i +"' id='view_formGroup_candidate_gender"+ i +"' class='form-control'>");  
             


               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[6+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_exam_location"+ i +"' id='view_formGroup_candidate_exam_location"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[7+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_examination"+ i +"' id='view_formGroup_candidate_examination"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[8+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_price"+ i +"' id='view_formGroup_candidate_price"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[9+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_administration_fee"+ i +"' id='view_formGroup_candidate_administration_fee"+ i +"' class='form-control'>");



               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[10+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_teacher_name"+ i +"' id='view_formGroup_candidate_teacher_name"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[11+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_show_teacher_name_status"+ i +"' id='view_formGroup_candidate_show_teacher_name_status"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[12+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_applicant_name"+ i +"' id='view_formGroup_candidate_applicant_name"+ i +"' class='form-control'>");



               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[13+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_school_name"+ i +"' id='view_formGroup_candidate_school_name"+ i +"' class='form-control'>");

               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[14+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_show_school_name_status"+ i +"' id='view_formGroup_candidate_show_school_name_status"+ i +"' class='form-control'>");



               $('#viewListBtn'+ i +'').append("<small>"+ formGroup[15+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_applicant_email"+ i +"' id='view_formGroup_candidate_applicant_email"+ i +"' class='form-control'>");



               $('#viewListBtn'+ i +'').append("<hr class='mt-5'>");



               // SET DATA

               (formGroup[i+1].form_group_candidate_id) ? $("#view_formGroup_candidate_id"+ i +"").text(formGroup[i+1].form_group_candidate_id)  :  $("#view_formGroup_candidate_id"+ i +"").text("-");               

               (formGroup[i+1].candidate_first_name) ? $("#view_formGroup_candidate_first_name"+ i +"").text(formGroup[i+1].candidate_first_name)  :  $("#view_formGroup_candidate_first_name"+ i +"").text("-");

               (formGroup[i+1].candidate_middle_name) ? $("#view_formGroup_candidate_middle_name"+ i +"").text(formGroup[i+1].candidate_middle_name)  :  $("#view_formGroup_candidate_middle_name"+ i +"").text("-");

               (formGroup[i+1].candidate_last_name) ? $("#view_formGroup_candidate_last_name"+ i +"").text(formGroup[i+1].candidate_last_name)  :  $("#view_formGroup_candidate_last_name"+ i +"").text("-");

               (formGroup[i+1].candidate_date_of_birth) ? $("#view_formGroup_candidate_date_of_birth"+ i +"").text(formGroup[i+1].candidate_date_of_birth)  :  $("#view_formGroup_candidate_date_of_birth"+ i +"").text("-");

               (formGroup[i+1].candidate_gender) ? $("#view_formGroup_candidate_gender"+ i +"").text(formGroup[i+1].candidate_gender)  :  $("#view_formGroup_candidate_gender"+ i +"").text("-"); 
      
               

               (formGroup[i+1].exam_location) ? $("#view_formGroup_candidate_exam_location"+ i +"").text(formGroup[i+1].exam_location)  :  $("#view_formGroup_candidate_exam_location"+ i +"").text("-");

               (formGroup[i+1].examination) ? $("#view_formGroup_candidate_examination"+ i +"").text(formGroup[i+1].examination)  :  $("#view_formGroup_candidate_examination"+ i +"").text("-");

               (formGroup[i+1].price) ? $("#view_formGroup_candidate_price"+ i +"").text(formGroup[i+1].price)  :  $("#view_formGroup_candidate_price"+ i +"").text("-");

               (formGroup[i+1].administration_fee) ? $("#view_formGroup_candidate_administration_fee"+ i +"").text(formGroup[i+1].administration_fee)  :  $("#view_formGroup_candidate_administration_fee"+ i +"").text("-");

               

               (formGroup[i+1].teacher_name) ? $("#view_formGroup_candidate_teacher_name"+ i +"").text(formGroup[i+1].teacher_name)  :  $("#view_formGroup_candidate_teacher_name"+ i +"").text("-");

               (formGroup[i+1].show_teacher_name_status) ? $("#view_formGroup_candidate_show_teacher_name_status"+ i +"").text(formGroup[i+1].show_teacher_name_status)  :  $("#view_formGroup_candidate_show_teacher_name_status"+ i +"").text("-");

               (formGroup[i+1].school_name) ? $("#view_formGroup_candidate_school_name"+ i +"").text(formGroup[i+1].school_name)  :  $("#view_formGroup_candidate_school_name"+ i +"").text("-");

               (formGroup[i+1].show_school_name_status) ? $("#view_formGroup_candidate_show_school_name_status"+ i +"").text(formGroup[i+1].show_school_name_status)  :  $("#view_formGroup_candidate_show_school_name_status"+ i +"").text("-");



               (formGroup[i+1].applicant_name) ? $("#view_formGroup_candidate_applicant_name"+ i +"").text(formGroup[i+1].applicant_name)  :  $("#view_formGroup_candidate_applicant_name"+ i +"").text("-");

               (formGroup[i+1].applicant_email) ? $("#view_formGroup_candidate_applicant_email"+ i +"").text(formGroup[i+1].applicant_email)  :  $("#view_formGroup_candidate_applicant_email"+ i +"").text("-");

            }

         }

         else

         {

            // CANDIDATE > 5

            $('#view_candidate_list_formGroup') .append("<div id='view_candidates_formGroup'></div>");

            $('#view_candidates_formGroup') .append("<label>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</label><a href='' target='_blank' id='view_formGroup_uploaded_form_url'><label name='view_formGroup_uploaded_form' id='view_formGroup_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formGroup[0].uploaded_form) ? $("#view_formGroup_uploaded_form").text(formGroup[0].uploaded_form) && $("#view_formGroup_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formGroup[0].uploaded_form)  :  $("#view_formGroup_uploaded_form").text("-") && $("#view_formGroup_uploaded_form_url").attr("href", "#");

         }

         $body.removeClass("loading");

      })

.fail(function(xhr, status, error) {

   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formGroup").modal("show");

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



function ViewDataFormGroupReceipt(id) {



   // Add user id to the hidden field for future usage

   // $("#update_username").val(id);

   $body = $("body");

   $body.addClass("loading");

   $.post("../modal/admin/pendaftaran/sertifikasi/modalFormGroup.php", {

   },

   function (data, status) {

    $("#active_modals").html(data);

    $('#view_candidates_formGroup_receipt').remove();

    $.post(base_url_formGroup + "readFormGroupDetails.php",

    {

     id:id

  },

  function (data, status) {

         // Parse json data

         var formGroup = JSON.parse(data);

         $("#view_formGroup_id_receipt").text(id);

         // Adding existing values to the modal popup fields

         

         // (formGroup[0].payment_status) ? $("#view_formGroup_payment_status_receipt").text(formGroup[0].payment_status)  :  $("#view_formGroup_payment_status_receipt").text("-");

         // CANDIDATE <= 5

         if(formGroup.candidate_count > 0)

         {  

          $('#view_candidate_list_formGroup_receipt') .append("<div id='view_candidates_formGroup_receipt'></div>");

          for(var i = 0; i<1; i++)

          {

           var no = parseInt(i)+1;

           $('#view_candidates_formGroup_receipt').append("<div id='viewListReceiptBtn"+ i +"' class='form-group candidate_list_receipt'></div>");

               // $('#viewListReceiptBtn'+ i +'').append("<small>ID Kandidat:</small><label name='view_formGroup_candidate_id"+ i +"' id='view_formGroup_candidate_id"+ i +"' class='form-control'>");               

               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formGroup[1+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_first_name"+ i +"' id='view_formGroup_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append(

                  "<div><b>Level <span id='view_formGroup_candidate_grade_receipt"+ i +"'>&nbsp;</span></b></div>"+

                "  <div class='row'> "+

                "<div class='col-4'>"+

                "<div>Fee</div><div>Administration Fee</div><div>Member Fee</div>" +

                "</div>"+

                "<div class='col-3 text-right'>"+

                "<div><span>&nbsp;</span></div><div><span id='view_formGroup_candidate_admin_fee_receipt"+ i +"'></span></div><div><span id='view_formGroup_candidate_member_fee_receipt"+ i +"'></span></div>" +

                "</div>"+

                "<div class='col-5 text-right pr-5'>"+

                "<div id='view_formGroup_candidate_price_receipt"+ i +"'></div><div id='view_formGroup_candidate_admin_fee_total_receipt"+ i +"'></div><div id='view_formGroup_candidate_member_fee_total_receipt"+ i +"'></div>"+

                "</div>"+

                "</div>");



               // $('#viewListReceiptBtn'+ i +'').append("<small>"+ formGroup[1+formGroup.candidate_count].content_name +"</small><label name='view_formGroup_candidate_first_name"+ i +"' id='view_formGroup_candidate_first_name"+ i +"' class='form-control'>");



               $('#viewListReceiptBtn'+ i +'').append("<div class='mt-4'></div>");





               // SET DATA

               (formGroup[0].group_level) ? $("#view_formGroup_candidate_grade_receipt"+ i +"").text(formGroup[0].group_level)  :  $("#view_formGroup_candidate_grade_receipt"+ i +"").text("-");  

               (formGroup[0].administration_fee) ? $("#view_formGroup_candidate_admin_fee_receipt"+ i +"").text(formGroup[0].administration_fee + " * " + formGroup.candidate_count)  :  $("#view_formGroup_candidate_admin_fee_receipt"+ i +"").text("-");  

               (formGroup[0].member_fee) ? $("#view_formGroup_candidate_member_fee_receipt"+ i +"").text(formGroup[0].member_fee + " * " + formGroup.candidate_count)  :  $("#view_formGroup_candidate_member_fee_receipt"+ i +"").text("-");                 

               (formGroup[0].group_price) ? $("#view_formGroup_candidate_price_receipt"+ i +"").text(RupiahConvert(formGroup[0].group_price))  :  $("#view_formGroup_candidate_price_receipt"+ i +"").text("-");  

               

               var total_admin_fee = formGroup.candidate_count * formGroup[0].administration_fee;

               var total_member_fee = formGroup.candidate_count * formGroup[0].member_fee;

               var subtotal = parseFloat(formGroup[0].group_price) + parseFloat(total_admin_fee) + parseFloat(total_member_fee);

               (formGroup[0].administration_fee) ? $("#view_formGroup_candidate_admin_fee_total_receipt"+ i +"").text(RupiahConvert(total_admin_fee)) :  $("#view_formGroup_candidate_admin_fee_total_receipt"+ i +"").text("-");               

               (formGroup[0].member_fee) ? $("#view_formGroup_candidate_member_fee_total_receipt"+ i +"").text(RupiahConvert(total_member_fee))  :  $("#view_formGroup_candidate_member_fee_total_receipt"+ i +"").text("-");               



               // (formGroup[i+1].candidate_first_name) ? $("#view_formGroup_candidate_first_name"+ i +"").text(formGroup[i+1].candidate_first_name)  :  $("#view_formGroup_candidate_first_name"+ i +"").text("-");

            }

            $('#view_candidates_formGroup_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm font-weight-bold'>"+

               "<div>Subtotal:</div>" +

               "</div>"+

               "<div class='col-sm font-weight-bold text-right pr-5'>"+

               "<div id='view_formGroup_transaction_subtotal_receipt'></div>"+

               "</div>"+

               "</div>");

            $('#view_candidates_formGroup_receipt').append(

               "<hr><div class='row'> "+

               "<div class='col-sm  text-muted'>"+

               "<h4><b>Order Total:</b></h4>" +

               "</div>"+

               "<div class='col-sm text-right text-muted pr-5'>"+

               "<h4><b id='view_formGroup_order_subtotal_receipt'></b></h4>"+

               "</div>"+

               "</div>");

            (subtotal) ? $("#view_formGroup_transaction_subtotal_receipt").text(RupiahConvert(subtotal)) && $("#view_formGroup_order_subtotal_receipt").text(RupiahConvert(subtotal))  :  $("#view_formGroup_transaction_subtotal_receipt").text("-") && $("#view_formGroup_order_subtotal_receipt").text("-");  





         }

         else

         {

            // CANDIDATE > 5

            $('#view_candidate_list_formGroup_receipt') .append("<div id='view_candidates_formGroup'></div>");

            $('#view_candidates_formGroup') .append("<b class='text-muted'>File Registrasi yang Diunggah (jumlah kandidat lebih dari 5 orang) :</b><a href='' target='_blank' id='view_formGroup_uploaded_form_url'><label name='view_formGroup_uploaded_form' id='view_formGroup_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></label></a>");

            (formGroup[0].uploaded_form) ? $("#view_formGroup_uploaded_form").text(formGroup[0].uploaded_form) && $("#view_formGroup_uploaded_form_url").attr("href", "../upload_file/registrasi/daftar_kandidat/" + formGroup[0].uploaded_form)  :  $("#view_formGroup_uploaded_form").text("-") && $("#view_formGroup_uploaded_form_url").attr("href", "#");

         }



         (formGroup[0].form_submitted_time) ? $("#view_formGroup_submitted_time_receipt").text(formGroup[0].form_submitted_time)  :  $("#view_formGroup_submitted_time_receipt").text("-");

         (formGroup[0].genre_name) ? $("#view_formGroup_genre_form_receipt").text(formGroup[0].genre_name)  :  $("#view_formGroup_genre_form_receipt").text("-");   

         (subtotal) ? $("#view_formGroup_subtotal_receipt").text(RupiahConvert(subtotal))  :  $("#view_formGroup_subtotal_receipt").text("-");  

         (formGroup[0].uploaded_payment_proof) ? $("#view_formGroup_payment_proof_receipt").text(formGroup[0].uploaded_payment_proof) && $("#view_formGroup_payment_proof_receipt_url").attr("href", "../upload_file/registrasi/proof_payment/" + formGroup[0].uploaded_payment_proof)  :  $("#view_formGroup_payment_proof_receipt").text("-") && $("#view_formGroup_payment_proof_receipt_url").attr("href", "#");



         /* DONWLOAD BUTTON */

         var urlFormGroupPDF = '../function/admin/pendaftaran/sertifikasi/form-group/getFormGroupReceiptPDF.php?id_pendaftaran=' + $('#view_formGroup_id_receipt').text() +'';



         $("#btn_formGroup_download_pdf").attr("href", urlFormGroupPDF);



         $body.removeClass("loading");

      })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

}); 

      //  Open modal popup

      $("#view_modal_formGroup_receipt").modal("show");

   })

.fail(function(xhr, status, error) {

 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});   



}





function DeleteFormGroup(id, genre, form) {



   $body = $("body");

   $body.addClass("loading");



   var conf = confirm("Anda yakin ingin menghapus record data form ini?");

   if (conf == true) {

    DeleteImage(id, "../upload_file/registrasi/daftar_kandidat/", "uploaded_form", "form_group", "form_group_id");

    DeleteImage(id, "../upload_file/registrasi/proof_payment/", "uploaded_payment_proof", "form_group", "form_group_id");

    $.post(base_url_formGroup + "deleteFormGroup.php", {

     id: id

  },

  function (data, status) {

         // if(data == "success")

         // {

            $body.removeClass("loading");

            alert("Sukses menghapus data!");

                  // reload formGroup by using readRecords();

                  readRecordsFormGroup(genre, form);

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

//       RemoveClassFormGroup();

//       var status = "success";

//       var candidates = document.querySelectorAll("#update_candidates_formGroup input");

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



function ChangeFormGroupStatus(id, stat, genre, form)

{

  $body = $("body");

  $body.addClass("loading");

  revenueId = revenue_id_global;

  var status = stat.value;

  var keyword = $('#formGroupSearch').val();

  var selectedClm = $('#formGroupFilter').val();

  var dataCount = $('#formGroupDataCount').val();

  var color = $('option:selected', $(stat)).attr('formGroup_status_color');

  var conf = confirm("Anda yakin ingin mengubah status Form Group ini?");



  if (conf == true) 

  {

   $.post(base_url_formGroup + "updateFormGroupStatus.php", {

    id: id,

    status: status

 },

 function (data, status) {

    readRecordsFormGroup(genre, form);

    alert("Sukses mengubah status Form Group!");

    $body.removeClass("loading");

         // $.get(base_url_formGroup + "readFormGroupRecords.php",{

         //    keyword: keyword,

         //    selectedClm: selectedClm,

         //    revenueId: revenueId,

         //    dataCount:dataCount



         // },function(data){

         //    $('.records_content').html(data);

         //    $('#formGroupFilter').val(selectedClm);

         //    $('#formGroupDataCount').val(dataCount);

         //    $body.removeClass("loading");

         // });

      })

   .fail(function(xhr, status, error) {

     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

  });

}









else

{

   readRecordsFormGroup();

   $body.removeClass("loading");

}

   // $('#formGroupFilter').val(selectedClm);

   // $('#formGroupDataCount').val(dataCount);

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



      $.post(base_url_formGroup + "readFormGroupDetails.php",

      {

         id:id

      },

      function (data, status) {

         var formGroup = JSON.parse(data);

         var no = parseInt(numCandidates)+1;





         $('#update_candidates_formGroup').append("<div id='updateListBtn"+ button_nums +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT BARU :</label><br></div>");

               // $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ button_nums +"').remove();>x</button></div><br>");               

               $('#updateListBtn'+ button_nums +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ button_nums +");>x</button></div><br>");               



               $('#updateListBtn'+ button_nums +'').append("<label hidden name='update_formGroup_candidate_id"+ button_nums +"' id='update_formGroup_candidate_id"+ button_nums +"' class='form-control'>");               

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[1+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_first_name"+ button_nums +"' id='update_formGroup_candidate_first_name"+ button_nums +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[2+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_middle_name"+ button_nums +"' id='update_formGroup_candidate_middle_name"+ button_nums +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[3+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_last_name"+ button_nums +"' id='update_formGroup_candidate_last_name"+ button_nums +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[4+formGroup.candidate_count].content_name +"</small><input type='date' name='update_formGroup_candidate_date_of_birth"+ button_nums +"' id='update_formGroup_candidate_date_of_birth"+ button_nums +"' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[5+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formGroup_candidate_gender"+ button_nums +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formGroup_candidate_gender"+ button_nums +"'>Perempuan</label><br>");  
         


               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[6+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formGroup_candidate_exam_location"+ button_nums +"' id='update_formGroup_candidate_exam_location"+ button_nums +"'></select>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[7+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formGroup_candidate_examination"+ button_nums +"' id='update_formGroup_candidate_examination"+ button_nums +"'></select>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[8+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formGroup_candidate_price"+ button_nums +"' id='update_formGroup_candidate_price"+ button_nums +"'></select>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[9+formGroup.candidate_count].content_name +"</small><input type='text' disabled name='update_formGroup_candidate_administration_fee"+ button_nums +"' id='update_formGroup_candidate_administration_fee"+ button_nums +"' maxlength='15' value='100000' class='form-control' >");



               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[10+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_teacher_name"+ button_nums +"' id='update_formGroup_candidate_teacher_name"+ button_nums +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[11+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formGroup_candidate_show_teacher_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formGroup_candidate_show_teacher_name_status"+ button_nums +"'>Tidak</label><br>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[12+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_applicant_name"+ button_nums +"' id='update_formGroup_candidate_applicant_name"+ button_nums +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[13+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_school_name"+ button_nums +"' id='update_formGroup_candidate_school_name"+ button_nums +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[14+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formGroup_candidate_show_school_name_status"+ button_nums +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formGroup_candidate_show_school_name_status"+ button_nums +"'>Tidak</label><br>");

               $('#updateListBtn'+ button_nums +'').append("<small>"+ formGroup[15+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_applicant_email"+ button_nums +"' id='update_formGroup_candidate_applicant_email"+ button_nums +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");



               $('#updateListBtn'+ button_nums +'').append("<hr class='mt-5'>");



               document.getElementById('update_formGroup_candidate_date_of_birth'+ button_nums +'').valueAsDate = new Date();





               /* GET LOCATION LIST */

               $.post(base_url_formGroup + "readFormGroupExamLocationSelect.php", 

               {

               },

               function (data, status) {   

                 $("#update_formGroup_candidate_exam_location"+ button_nums +"").html(data);

              }

              );



               /* GET EXAM SUITE LIST */

               $.post(base_url_formGroup + "readFormGroupExaminationSelect.php", 

               {

               },

               function (data, status) {  

                 $("#update_formGroup_candidate_examination"+ button_nums +"").html(data);

              }

              );



               /* GET PRICE LIST */

               $.post(base_url_formGroup + "readFormGroupPriceSelect.php", 

               {

               },

               function (data, status) {   

                 $("#update_formGroup_candidate_price"+ button_nums +"").html(data);



              }

              );

            });

btnIdxUpdate++;



}





// Read record by id

function GetFormGroupDetails(id) {



   // Add user id to the hidden field for future usage

   $("#update_formGroup_id").val(id);

   $('#update_candidates_formGroup').remove();

   

   $body = $("body");

   $body.addClass("loading");



   $.post(base_url_formGroup + "readFormGroupDetails.php",

   {

      id:id

   },

   function (data, status) {

      var formGroup = JSON.parse(data);



         // Adding existing values to the modal popup fields

         $("#update_formGroup_submitted_time").val(formGroup[0].form_submitted_time);

         $("#update_formGroup_genre_form").val(formGroup[0].genre_name);

         $("#update_formGroup_payment_status").val(formGroup[0].payment_status);





         // APPLICANT DETAIL

         $("#update_formGroup_applicant_name").val(formGroup[0].applicant_name);

         $("#update_formGroup_applicant_address").val(formGroup[0].applicant_address);

         $("#update_formGroup_applicant_postcode").val(formGroup[0].applicant_postcode);

         $("#update_formGroup_applicant_phone_day").val(formGroup[0].applicant_phone_day);

         $("#update_formGroup_applicant_phone_evening").val(formGroup[0].applicant_phone_evening);

         $("#update_formGroup_applicant_email").val(formGroup[0].applicant_email);

         $("input[name=update_formGroup_first_time_status][value=" + formGroup[0].first_time_status + "]").prop('checked', true);



         // ABOUT EXAM

         $("#update_formGroup_centre_name").val(formGroup[0].centre_name);

         $("#update_formGroup_exam_date").val(formGroup[0].exam_date);

         $("input[name=update_formGroup_exam_type][value=" + formGroup[0].exam_type + "]").prop('checked', true);

         $("#update_formGroup_unavailable_date").val(formGroup[0].unavailable_date);

         

         // TEACHER AND SCHOOL NAME

         $("#update_formGroup_teacher_name").val(formGroup[0].teacher_name);

         $("#update_formGroup_teacher_qualification").val(formGroup[0].teacher_qualification);

         $("#update_formGroup_school_name").val(formGroup[0].school_name);

         

         // TOTAL FEE & SIGNATURE

         $("#update_formGroup_total_fees").val(formGroup[0].total_fees);

         $("#update_formGroup_agreement_date").val(formGroup[0].agreement_date);



         // APPLICANT DETAIL

         $("#update_formGroup_special_need_candidate_name").val(formGroup[0].special_need_candidate_name);

         $("#update_formGroup_special_need_info").val(formGroup[0].special_need_info);

         $("#update_formGroup_special_need_requirement").val(formGroup[0].special_need_requirement);

         $("input[name=update_formGroup_braille_certificate][value=" + formGroup[0].braille_certificate + "]").prop('checked', true);





         btnIdxUpdate = formGroup.candidate_count;  



         $('#update_candidate_list_formGroup') .append("<div id='update_candidates_formGroup'></div>");



         $('#update_candidates_formGroup').append("<h5>  Jika kandidat peserta lebih dari 5 orang :</h5>");

         $('#update_candidates_formGroup').append("<label>File Registrasi yang Diunggah:</label><a href='' target='_blank' id='update_formGroup_uploaded_form_url'><input type='text' name='update_formGroup_uploaded_form' id='update_formGroup_uploaded_form' style='text-decoration:underline' class='form-control text-primary'></a>");

         $('#update_candidates_formGroup').append("<input type='file' style='margin-bottom: 15px' name='update_formGroup_uploaded_form_file' id='update_formGroup_uploaded_form_file'  class='form-control-file filestyle' data-text='Ubah File' data-btnClass='btn-primary'>");

         $('#update_candidates_formGroup').append("<hr class='mt-5'>");

         $("#update_formGroup_uploaded_form").val(formGroup[0].uploaded_form) && $("#update_formGroup_uploaded_form_url").attr("href", "../upload_file/registrasi/" + formGroup[0].uploaded_form);

         $("#update_formGroup_uploaded_form_file").filestyle({text: "Update/Upload File Baru"});



         // CANDIDATE <= 5

         if(formGroup.candidate_count > 0)

         { 

          $('#update_candidates_formGroup').append("<h5> Jika kandidat peserta berjumlah 1 - 5 orang :</h5>");



          for(var i = 0; i<formGroup.candidate_count; i++)

          {

           var no = parseInt(i)+1;  

           $('#update_candidates_formGroup').append("<div id='updateListBtn"+ i +"' class='form-group candidate_list mt-4'><label class='font-weight-bold'>KANDIDAT "+ no +" :</label><br></div>");

               // $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=$('#updateListBtn"+ i +"').remove();>x</button></div><br>");               

               $('#updateListBtn'+ i +'').append("<div style='float: right;'><button type='button' class='btn-danger' onclick=DeleteCandidate(updateListBtn"+ i +");>x</button></div><br>");               



               $('#updateListBtn'+ i +'').append("<small>ID Kandidat:</small><input disabled type='text' name='update_formGroup_candidate_id"+ i +"' id='update_formGroup_candidate_id"+ i +"' class='form-control'>");               

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[1+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_first_name"+ i +"' id='update_formGroup_candidate_first_name"+ i +"' placeholder='Masukkan nama depan kandidat peserta' maxlength='50' class='form-control' >");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[2+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_middle_name"+ i +"' id='update_formGroup_candidate_middle_name"+ i +"' placeholder='Masukkan nama tengah kandidat peserta' maxlength='50' class='form-control' >");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[3+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_last_name"+ i +"' id='update_formGroup_candidate_last_name"+ i +"' placeholder='Masukkan nama belakang kandidat peserta' maxlength='50' class='form-control'>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[4+formGroup.candidate_count].content_name +"</small><input type='date' name='update_formGroup_candidate_date_of_birth"+ i +"' id='update_formGroup_candidate_date_of_birth"+ i +"' class='form-control'>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[5+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='Laki-laki' name='update_formGroup_candidate_gender"+ i +"'>Laki-laki</label><label class='radio-inline mr-5'><input type='radio' value='Perempuan' name='update_formGroup_candidate_gender"+ i +"'>Perempuan</label><br>");  
             


               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[6+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_exam_location' name='update_formGroup_candidate_exam_location"+ i +"' id='update_formGroup_candidate_exam_location"+ i +"'></select>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[7+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_examination' name='update_formGroup_candidate_examination"+ i +"' id='update_formGroup_candidate_examination"+ i +"'></select>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[8+formGroup.candidate_count].content_name +"</small><select class='form-control form_select_price' name='update_formGroup_candidate_price"+ i +"' id='update_formGroup_candidate_price"+ i +"'></select>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[9+formGroup.candidate_count].content_name +"</small><input type='text' disabled name='update_formGroup_candidate_administration_fee"+ i +"' id='update_formGroup_candidate_administration_fee"+ i +"' maxlength='15' value='100000' class='form-control' >");



               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[10+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_teacher_name"+ i +"' id='update_formGroup_candidate_teacher_name"+ i +"' placeholder='Masukkan nama guru' maxlength='100' class='form-control'>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[11+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formGroup_candidate_show_teacher_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formGroup_candidate_show_teacher_name_status"+ i +"'>Tidak</label><br>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[12+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_applicant_name"+ i +"' id='update_formGroup_candidate_applicant_name"+ i +"' placeholder='Masukkan nama pemohon' maxlength='50' class='form-control'>");



               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[13+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_school_name"+ i +"' id='update_formGroup_candidate_school_name"+ i +"' placeholder='Masukkan nama sekolah' maxlength='100' class='form-control'>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[14+formGroup.candidate_count].content_name +"</small><br><label class='radio-inline mr-5'><input type='radio' value='iya' name='update_formGroup_candidate_show_school_name_status"+ i +"'>Iya</label><label class='radio-inline mr-5'><input type='radio' value='tidak' name='update_formGroup_candidate_show_school_name_status"+ i +"'>Tidak</label><br>");

               $('#updateListBtn'+ i +'').append("<small>"+ formGroup[15+formGroup.candidate_count].content_name +"</small><input type='text' name='update_formGroup_candidate_applicant_email"+ i +"' id='update_formGroup_candidate_applicant_email"+ i +"' placeholder='Masukkan alamat email' maxlength='100' class='form-control'>");







               $('#updateListBtn'+ i +'').append("<hr class='mt-5'>");





               /* GET LOCATION LIST */

               $.post(base_url_formGroup + "readFormGroupExamLocationSelect.php", 

               {

               },

               function (data, status) {   

                  $(".form_select_exam_location").html(data);

                  /*SET DATA*/

                  for(var i = 0; i<formGroup.candidate_count; i++)

                  {

                     $("#update_formGroup_candidate_exam_location"+ i +"").val(formGroup[i+1].exam_location);

                  }

               }

               );



               /* GET EXAM SUITE LIST */

               $.post(base_url_formGroup + "readFormGroupExaminationSelect.php", 

               {

               },

               function (data, status) {  

                  $(".form_select_examination").html(data);

                  /*SET DATA*/

                  for(var i = 0; i<formGroup.candidate_count; i++)

                  {

                     $("#update_formGroup_candidate_examination"+ i +"").val(formGroup[i+1].examination);

                  }

               }

               );



               /* GET PRICE LIST */

               $.post(base_url_formGroup + "readFormGroupPriceSelect.php", 

               {

               },

               function (data, status) {   

                  $(".form_select_price").html(data);

                  /*SET DATA*/

                  for(var i = 0; i<formGroup.candidate_count; i++)

                  {

                     $("#update_formGroup_candidate_price"+ i +"").val(formGroup[i+1].price);

                  }

               }

               );



               /*SET DATA*/

               $("#update_formGroup_candidate_id"+ i +"").val(formGroup[i+1].form_group_candidate_id);               

               $("#update_formGroup_candidate_first_name"+ i +"").val(formGroup[i+1].candidate_first_name);

               $("#update_formGroup_candidate_middle_name"+ i +"").val(formGroup[i+1].candidate_middle_name);

               $("#update_formGroup_candidate_last_name"+ i +"").val(formGroup[i+1].candidate_last_name);

               $("#update_formGroup_candidate_date_of_birth"+ i +"").val(formGroup[i+1].candidate_date_of_birth);

               $("input[name=update_formGroup_candidate_gender"+ i +"][value=" + formGroup[i+1].candidate_gender + "]").prop('checked', true);
         


               $("#update_formGroup_candidate_administration_fee"+ i +"").val(formGroup[i+1].administration_fee);



               $("#update_formGroup_candidate_teacher_name"+ i +"").val(formGroup[i+1].teacher_name);

               $("input[name=update_formGroup_candidate_show_teacher_name_status"+ i +"][value=" + formGroup[i+1].show_teacher_name_status + "]").prop('checked', true);

               $("#update_formGroup_candidate_school_name"+ i +"").val(formGroup[i+1].school_name);

               $("input[name=update_formGroup_candidate_show_school_name_status"+ i +"][value=" + formGroup[i+1].show_school_name_status + "]").prop('checked', true);



               $("#update_formGroup_candidate_applicant_name"+ i +"").val(formGroup[i+1].applicant_name);

               $("#update_formGroup_candidate_applicant_email"+ i +"").val(formGroup[i+1].applicant_email);



            }



         }

         $body.removeClass("loading");

      }

      )

.fail(function(xhr, status, error) {

   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");

});



   //  Open modal popup

   $("#update_modal_formGroup").modal("show");

}



function UpdateFormGroupDetails()

{

   $body = $("body");

   $body.addClass("loading");







   var form = $('#modalFormUpdateFormGroup')[0]; 

   var formData = new FormData(form);





   formData.append("update_formGroup_payment_status", $("#update_formGroup_payment_status").val());

   formData.append("update_formGroup_genre_form", $("#update_formGroup_genre_form").val());

   formData.append("update_formGroup_first_time_status", $('input[name=update_formGroup_first_time_status]:checked').val());

   formData.append("update_formGroup_exam_type", $('input[name=update_formGroup_exam_type]:checked').val());

   formData.append("update_formGroup_braille_certificate", $('input[name=update_formGroup_braille_certificate]:checked').val());



   var buttons = document.querySelectorAll("#update_candidates_formGroup .candidate_list");

   

   var form_group_candidate_id = [];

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

    if($('#update_formGroup_candidate_id'+ i +'').length)

    {

     form_group_candidate_id.push($('#update_formGroup_candidate_id'+ i +'').val());

     candidate_first_name.push($('#update_formGroup_candidate_first_name'+ i +'').val());

     candidate_middle_name.push($('#update_formGroup_candidate_middle_name'+ i +'').val());

     candidate_last_name.push($('#update_formGroup_candidate_last_name'+ i +'').val());

     candidate_date_of_birth.push($('#update_formGroup_candidate_date_of_birth'+ i +'').val());

     candidate_gender.push($('input[name=update_formGroup_candidate_gender'+ i +']:checked').val());
   


     exam_location.push($('#update_formGroup_candidate_exam_location'+ i +'').val());

     examination.push($('#update_formGroup_candidate_examination'+ i +'').val());

     price.push($('#update_formGroup_candidate_price'+ i +'').val());

     administration_fee.push($('#update_formGroup_candidate_administration_fee'+ i +'').val());



     teacher_name.push($('#update_formGroup_candidate_teacher_name'+ i +'').val());

     show_teacher_name_status.push($('input[name=update_formGroup_candidate_show_teacher_name_status'+ i +']:checked').val());

     school_name.push($('#update_formGroup_candidate_school_name'+ i +'').val());

     show_school_name_status.push($('input[name=update_formGroup_candidate_show_school_name_status'+ i +']:checked').val());

     applicant_name.push($('#update_formGroup_candidate_applicant_name'+ i +'').val());

     applicant_email.push($('#update_formGroup_candidate_applicant_email'+ i +'').val());

  }

}



for (var i = 0; i < form_group_candidate_id.length; i++) {



  formData.append("update_formGroup_candidate_id[]", form_group_candidate_id[i]);

  formData.append("update_formGroup_candidate_first_name[]", candidate_first_name[i]);

  formData.append("update_formGroup_candidate_middle_name[]", candidate_middle_name[i]);

  formData.append("update_formGroup_candidate_last_name[]", candidate_last_name[i]);

  formData.append("update_formGroup_candidate_date_of_birth[]", candidate_date_of_birth[i]);

  formData.append("update_formGroup_candidate_gender[]", candidate_gender[i]);



  formData.append("update_formGroup_candidate_exam_location[]", exam_location[i]);

  formData.append("update_formGroup_candidate_examination[]", examination[i]);

  formData.append("update_formGroup_candidate_price[]", price[i]);

  formData.append("update_formGroup_candidate_administration_fee[]", administration_fee[i]);



  formData.append("update_formGroup_candidate_teacher_name[]", teacher_name[i]);

  formData.append("update_formGroup_candidate_show_teacher_name_status[]", show_teacher_name_status[i]);

  formData.append("update_formGroup_candidate_school_name[]", school_name[i]);

  formData.append("update_formGroup_candidate_show_school_name_status[]", show_school_name_status[i]);

  formData.append("update_formGroup_candidate_applicant_name[]", applicant_name[i]);

  formData.append("update_formGroup_candidate_applicant_email[]", applicant_email[i]);

}



if (document.getElementById("update_formGroup_uploaded_form_file").files.length) 

{

  formData.append("update_formGroup_uploaded_form_file", $("#update_formGroup_uploaded_form_file").val());

}

else

{

  formData.append("update_formGroup_uploaded_form_file", $("#update_formGroup_uploaded_form").val());

}



$.ajax({

  url: base_url_formGroup + "updateFormGroupDetails.php",

  method: 'POST',

  data: formData,

  contentType: false,

  processData: false,

  success: function(response){

   if(response == "ERROR_FIELD_NULL")

   {

            // Remove CSS Class

            RemoveClassFormGroup();

            ErrorEmptyFieldFormGroup();

         }

         else if(response == "ERROR_DATE_FORMAT")

         {

            RemoveClassFormGroup()

            ErrorDateFormatFormGroup();

         }

         else if(response == "ERROR_EMAIL_FORMAT")

         {

            RemoveClassFormGroup()

            ErrorEmailFormatFormGroup();

         }

         else if (response == "success")

         {  



            alert("Sukses ubah data form");



            // close the pop up

            $("#update_modal_formGroup").modal("hide");

            

            // Remove CSS Class

            RemoveClassFormGroup();



            // read records again;

            readRecordsFormGroup();



            // clear fields from the popup

            clearRecordsFormGroup();



         }

         $body.removeClass("loading");

      } 

   });



}





function sortFormGroup(n) {

 var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;

 table = document.getElementById("formGroupTable");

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