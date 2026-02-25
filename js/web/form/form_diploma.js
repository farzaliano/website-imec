var max_form = 6;

var btnIdxAdd = 0;

var idArray = [];

var base_url = "function/web/form/";

var index = [];

index.push(0);

index.push(1);

// VARIABEL STEPER GLOBAL
let currentStep = 1;
const totalSteps = 5;

$( document ).ready(function() {

  // Initialize Stepper System
  initializeStepper();

    if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 

    {

      $("#ujian_diploma_live").css("display","none");

      $("#ujian_diploma_digital").css("display","flex");

    }

    else

    {

      $("#ujian_diploma_live").css("display","flex");

      $("#ujian_diploma_digital").css("display","none");

    }



    $("input[type=radio][name=exam_type]").change(function () {



    	$(".chk_ujian_diploma").prop("checked", false);

    	$(".chk_ujian_diploma_digital").prop("checked", false);

    	$("#harga").val("-");

    	$("#subtotal").text(formatRupiah(0, 0));

    	$("#amount").text(formatRupiah(0, 0));



    	if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 

    	{

    		$("#ujian_diploma_live").css("display","none");

    		$("#ujian_diploma_digital").css("display","flex");

    	}

    	else

    	{

    		$("#ujian_diploma_live").css("display","flex");

    		$("#ujian_diploma_digital").css("display","none");

    	}

    });

});


// ==================== STEPPER SYSTEM ====================

function initializeStepper() {
    sessionStorage.removeItem('formStepperData');  

    updateStepper();

    setupCheckboxValidation();
    
    // Next step buttons
    document.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const nextStep = parseInt(this.getAttribute('data-next'));
            if (validateCurrentStep(currentStep)) {
                saveStepData(currentStep);
                currentStep = nextStep;
                updateStepper();
                window.scrollTo(0, 0);
            }
        });
    });
    
    // Previous step buttons
    document.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const prevStep = parseInt(this.getAttribute('data-prev'));
            saveStepData(currentStep);
            currentStep = prevStep;
            updateStepper();
            window.scrollTo(0, 0);
        });
    });
    
    document.querySelectorAll('.step-indicator').forEach(indicator => {
        indicator.addEventListener('click', function() {
            const stepToGo = parseInt(this.getAttribute('data-step'));
            
            // Validasi: hanya bisa klik step yang sudah completed atau step selanjutnya yang sudah divalidasi
            if (stepToGo <= currentStep || validateAllPreviousSteps(stepToGo)) {
                saveStepData(currentStep);
                currentStep = stepToGo;
                updateStepper();
                window.scrollTo(0, 0);
            }
        });
    });

    // Auto-save on input change
    document.addEventListener('input', function() {
        saveStepData(currentStep);
    });
    
    document.addEventListener('change', function() {
        saveStepData(currentStep);
    });
}

// Show/Hide Submit button inside modal based on agreement
$(document).on("change", "input[name='agreement']", function() {
    if ($("#agreement_true").is(":checked")) {
        $("#add_record_button").show();
        $("#back_button").hide();
    } else if ($("#agreement_false").is(":checked")) {
        $("#add_record_button").hide();
        $("#back_button").show();
    }
});

function updateStepper() {
    // Update step indicators
    document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
        const stepNumber = index + 1;
        indicator.classList.remove('active', 'completed');
        
        if (stepNumber === currentStep) {
            indicator.classList.add('active');
        } else if (stepNumber < currentStep) {
            indicator.classList.add('completed');
        }
    });
    
    // Show/hide form steps
    document.querySelectorAll('.form-step').forEach(step => {
        step.classList.remove('active');
        if (parseInt(step.getAttribute('data-step')) === currentStep) {
            step.classList.add('active');
        }
    });
    
    loadStepData(currentStep);
}

function saveStepData(step) {
    const stepElement = document.querySelector(`.form-step[data-step="${step}"]`);
    if (!stepElement) return;
    
    const inputs = stepElement.querySelectorAll('input, select, textarea');
    
    let formData = JSON.parse(sessionStorage.getItem('formStepperData') || '{}');
    formData[`step${step}`] = {};
    
    inputs.forEach(input => {
        if (input.type === 'radio') {
            if (input.checked) {
                formData[`step${step}`][input.name] = input.value;
            }
        } else if (input.type === 'checkbox') {
            formData[`step${step}`][input.name] = input.checked;
        } else {
            formData[`step${step}`][input.name] = input.value;
        }
    });
    
    sessionStorage.setItem('formStepperData', JSON.stringify(formData));
}

function loadStepData(step) {
    const savedData = sessionStorage.getItem('formStepperData');
    if (savedData) {
        const allData = JSON.parse(savedData);
        const stepData = allData[`step${step}`];
        
        if (stepData) {
            const stepElement = document.querySelector(`.form-step[data-step="${step}"]`);
            if (!stepElement) return;
            
            const inputs = stepElement.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                if (input.type === 'radio') {
                    if (stepData[input.name] === input.value) {
                        input.checked = true;
                    }
                } else if (input.type === 'checkbox') {
                    input.checked = stepData[input.name] || false;
                } else {
                    if (input.type !== 'file') {
                        input.value = stepData[input.name] || '';
                    }
                }
            });
        }
    }
}

function validateCurrentStep(step, showUI = true) {
    const stepElement = document.querySelector(`.form-step[data-step="${step}"]`);
    if (!stepElement) return true;
    
    const requiredInputs = stepElement.querySelectorAll('[required]');
    let isValid = true;
    
    // Clear previous validation
    stepElement.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });
    stepElement.querySelectorAll('.invalid-feedback').forEach(el => {
        el.remove();
    });
    
    // Validate each required field
    requiredInputs.forEach(input => {
        let value = input.value.trim();
        
        if (step === 2) {
            if (!validateParticipant()) {
                isValid = false;
            }
        }
        

        if (step === 3) {
            if (!validateStep3()) {
                isValid = false;
            }
            return;
        }
        
        if (input.type === 'radio') {
            const radioGroup = stepElement.querySelectorAll(`input[name="${input.name}"]`);
            const isChecked = Array.from(radioGroup).some(radio => radio.checked);
            if (!isChecked) {
                isValid = false;
                showValidationError(input, 'Pilihan ini wajib dipilih');
            }
        } 
        else if (input.tagName === 'SELECT') {
            if (!value || value === "" || value === "0-0" || value === "Pilih Negara") {
                isValid = false;
                showValidationError(input, 'Pilihan ini wajib dipilih');
            }
        }
        else if (!value) {
            isValid = false;
            showValidationError(input, 'Field ini wajib diisi');
        }
        else if (input.type === 'email' || input.id.includes('email')) {
            if (!isValidEmail(value)) {
                isValid = false;
                showValidationError(input, 'Format email tidak valid');
            }
        }
        else if (input.id.includes('phone')) {
            if (!isValidPhone(value)) {
                isValid = false;
                showValidationError(input, 'Format nomor telepon tidak valid');
            }
        }
    });
    
    if (!isValid && showUI) {
        const firstError = stepElement.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        Swal.fire({
            type: 'warning',
            title: 'Data Belum Lengkap',
            text: 'Harap lengkapi semua field yang wajib diisi',
            confirmButtonColor: '#007bff'
        });
    }
    
    return isValid;
}

function validateAllPreviousSteps(targetStep) {
    for (let step = 1; step < targetStep; step++) {
        if (!validateCurrentStep(step, false)) {
            // Jika ada step yang belum valid, pindah ke step tersebut
            currentStep = step;
            updateStepper();
            
            Swal.fire({
                type: 'warning',
                title: 'Data Belum Lengkap',
                text: `Harap lengkapi Step ${step} terlebih dahulu sebelum melanjutkan ke Step ${targetStep}`,
                confirmButtonColor: '#007bff'
            });
            return false;
        }
    }
    return true;
}

function validateStep3() {
    let isValid = true;

    // === Validasi Subject / Instrument ===
    const subject = document.getElementById('kd_subject');
    if (!subject || subject.value.trim() === "") {
        isValid = false;
        showValidationError(subject, 'Subjek / Instrumen wajib dipilih');

        Swal.fire({
            icon: "warning",
            title: "Subjek / Instrumen belum dipilih",
            text: "Silahkan pilih Subjek / Instrumen terlebih dahulu",
            confirmButtonColor: "#007bff"
        });

        subject.scrollIntoView({ behavior: "smooth", block: "center" });
    }

    // === Validasi Checkbox exam ===
    const examType = document.querySelector('input[name="exam_type"]:checked');
    if (!examType) {
        isValid = false;
        showValidationError(document.querySelector('input[name="exam_type"]'), 'Pilih jenis ujian terlebih dahulu');
        return isValid;
    }

    const examTypeValue = examType.value.toLowerCase();

    if (examTypeValue === "digital exam") {
        const checked = document.querySelectorAll('.chk_ujian_diploma_digital:checked');
        if (checked.length === 0) {
            isValid = false;
            showValidationError(document.querySelector('.chk_ujian_diploma_digital'), 'Pilih minimal satu grade');
        }
    } else {
        const checked = document.querySelectorAll('.chk_ujian_diploma:checked');
        if (checked.length === 0) {
            isValid = false;
            showValidationError(document.querySelector('.chk_ujian_diploma'), 'Pilih minimal satu grade');
        }
    }

    return isValid;
}


function setupCheckboxValidation() {
    // Live exam checkboxes
    document.querySelectorAll('.chk_ujian_diploma').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                clearCheckboxValidation('.chk_ujian_diploma');
            }
        });
    });
    
    // Digital exam checkboxes
    document.querySelectorAll('.chk_ujian_diploma_digital').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                clearCheckboxValidation('.chk_ujian_diploma_digital');
            }
        });
    });
}

function clearCheckboxValidation(checkboxClass) {
    const checkboxes = document.querySelectorAll(checkboxClass);
    checkboxes.forEach(checkbox => {
        checkbox.classList.remove('is-invalid');
        const errorDiv = checkbox.closest('.form-check').querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    });
}

function validateParticipant() {
    let isValid = true;
    
    if (!document.getElementById('kd_first_name').value.trim()) {
        showValidationError(document.getElementById('kd_first_name'), 'Nama depan peserta wajib diisi');
        isValid = false;
    }
    
    if (!document.getElementById('birth_date').value) {
        showValidationError(document.getElementById('birth_date'), 'Tanggal lahir wajib diisi');
        isValid = false;
    }
    
    if (!document.getElementById('email_peserta').value.trim()) {
        showValidationError(document.getElementById('email_peserta'), 'Email peserta wajib diisi');
        isValid = false;
    } else if (!isValidEmail(document.getElementById('email_peserta').value)) {
        showValidationError(document.getElementById('email_peserta'), 'Format email peserta tidak valid');
        isValid = false;
    }
                  
    return isValid;
}


function showValidationError(input, message) {
    if (!input) return;
    
    input.classList.add('is-invalid');
    
    const existingError = input.parentNode.querySelector('.invalid-feedback');
    if (existingError) {
        existingError.remove();
    }
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback';
    errorDiv.textContent = message;
    input.parentNode.appendChild(errorDiv);

    const clearError = () => {
        input.classList.remove('is-invalid');
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
        input.removeEventListener('input', clearError);
        input.removeEventListener('change', clearError);
        input.removeEventListener('focus', clearError);
    };
    
    input.addEventListener('input', clearError);
    input.addEventListener('change', clearError);
    input.addEventListener('focus', clearError);
}

function clearStepperData() {
    sessionStorage.removeItem('formStepperData');
    
    const stepperIndicators = document.querySelectorAll('.step-indicator');
    const formSteps = document.querySelectorAll('.form-step');
    
    stepperIndicators.forEach((indicator, index) => {
        indicator.classList.remove('active', 'completed');
        if (index === 0) {
            indicator.classList.add('active');
        }
    });
    
    formSteps.forEach((step, index) => {
        step.classList.remove('active');
        if (index === 0) {
            step.classList.add('active');
        }
    });
    
    // Reset current step variable
    currentStep = 1;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[0-9+\-\s()]{10,}$/;
    return phoneRegex.test(phone);
}
// ==================== END STEPPER SYSTEM ====================



function validate_file_payment(params) {

  var file = params;



  var file_name = file.value;



  var extension = file_name.split(".").pop().toLowerCase();



  var allowedFormats = ["pdf", "jpeg", "jpg", "png"];



  var msg = "";



  if (!(allowedFormats.indexOf(extension) > -1)) {

    Swal.fire({

      type: "error",



      title: "File Format Tidak Valid",



      text: "Tipe ekstensi file yang diterima (pdf, jpeg, jpg, png)",

    });



    //CLEARED



    $(":file").val("");



    return false;

  }

}



// Calculate price

$(".chk_ujian_diploma_digital").change(function () {

  $(".chk_ujian_diploma_digital").prop("checked", false);



  $(this).prop("checked", true);



  var value_grade_and_price = $(this).val();



  var array = value_grade_and_price.split("-"),

    grade_and_price_id = array[0],

    grade_and_price_price = array[1];



  $("#harga").val(formatRupiah(grade_and_price_price, 0));



  var price = Number(grade_and_price_price) + admin_fee;



  $("#subtotal").text(formatRupiah(price, 0));



  $("#amount").text(formatRupiah(price, 0));



  $("#subtotal_store").text(price);



  $("#amount_store").text(price);



  $("#grade_and_price_id").val(grade_and_price_id);

});



$(".chk_ujian_diploma").change(function () {

  $(".chk_ujian_diploma").prop("checked", false);



  $(this).prop("checked", true);



  var value_grade_and_price = $(this).val();



  var array = value_grade_and_price.split("-"),

    grade_and_price_id = array[0],

    grade_and_price_price = array[1];



  $("#harga").val(formatRupiah(grade_and_price_price, 0));



  var price = Number(grade_and_price_price) + admin_fee;



  $("#subtotal").text(formatRupiah(price, 0));



  $("#amount").text(formatRupiah(price, 0));



  $("#subtotal_store").text(price);



  $("#amount_store").text(price);



  $("#grade_and_price_id").val(grade_and_price_id);

});



// Upload File Styles



$("#uploaded_payment_proof").change(function () {

  var i = $(this).next("label").clone();



  if (document.getElementById("uploaded_payment_proof").files.length != 0) {

    var file = $("#uploaded_payment_proof")[0].files[0].name;



    $(this).next("label").text(file);



    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");

  } else {

    $(this).next("label").text("Upload File");



    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");

  }

});




// Send Email



function SendEmail(data) {

  $body = $("body");



  $body.addClass("loading");



  //get values



  var id = data;



  var genre_id = $("#genre_id").val();



  var nama = $("#nama").val();



  var alamat = $("#alamat").val();



  var kota = $("#kota").val();



  var region = $("#region").val();



  var kodepos = $("#kodepos").val();



  var negara = $("#negara").val();



  var phone = $("#phone").val();



  var email = $("#email").val();



  var form_type = "Music Diploma";



  $.post(

    "function/web/registrasimail.php",

    {

      id: id,



      genre_id: genre_id,



      nama: nama,



      alamat: alamat,



      kota: kota,



      region: region,



      kodepos: kodepos,



      negara: negara,



      phone: phone,



      email: email,



      form_type: form_type,

    },

    function (data, status) {

      if (data == "success") {

        $body.removeClass("loading");



        Swal.fire({

          type: "success",



          title: "Pengiriman Notifikasi Berhasil",



          text: "Sukses memberikan notifikasi kepada pihak I-MEC",

        }).then((result) => {

          // clear fields from the popup



          document.getElementById("soloForm").reset();



          document.location.reload();

        });

      } else {

        $body.removeClass("loading");



        Swal.fire({

          type: "error",



          title: "Pengiriman Notifikasi Gagal",



          text:

            "Gagal memberikan notifikasi kepada pihak I-MEC, data pendaftaran telah tercatat (Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual)",

        }).then((result) => {

          // clear fields from the popup



          document.getElementById("soloForm").reset();



          document.location.reload();

        });

      }

    }

  )

  .fail(function (xhr, status, error) {

    $body.removeClass("loading");



    Swal.fire({

      type: "error",



      title: status,



      text:

        "Gagal memberikan notifikasi kepada pihak I-MEC, Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual apakah data sudah terdaftar atau belum",

    })

    .then((result) => {

      // clear fields from the popup



      document.getElementById("soloForm").reset();



      clearRecords1();



      document.location.reload();

    });

  });

}



// Add Record



function AddRecord() {

  $("#tata-tertib").modal("hide");
  
  $body = $("body");
  $body.addClass("loading");

var current_datetime = new Date();
var formatted_date =

    current_datetime.getFullYear() +"-" +

    (current_datetime.getMonth() + 1) +"-" +

    current_datetime.getDate() +" " +

    current_datetime.getHours() +":" +

    current_datetime.getMinutes() +":" +

    current_datetime.getSeconds();
  $("#date_form").val(formatted_date);



  //get values



  // Genre



  // Clear



  var genre_form = $("#genre_id").val();



  // Submitted form



  // Clear



  var date_form = $("#date_form").val();
  var nama = $("#nama").val();
  var alamat = $("#alamat").val();
  var kota = $("#kota").val();
  var region = $("#region").val();
  var kodepos = $("#kodepos").val();
  var negara = $("#negara").val();
  var phone = $("#phone").val();
  var email = $("#email").val();
  var nama_sekolah_musik = $("#nama_sekolah_musik").val();
  var status_nama_sekolah_musik = $(
    "input[name='status_nama_sekolah_musik']:checked"
  ).val();
  var first_time_status = $("input[name='first_time_status']:checked").val();
  // Detail Kandidat
  var kd_first_name = $("#kd_first_name").val();
  var kd_middle_name = $("#kd_middle_name").val();
  var kd_last_name = $("#kd_last_name").val();
  var birth_date = $("#birth_date").val();
  var gender = $("input[name='gender']:checked").val();
  var kd_permit = $("input[name='kd_permit']:checked").val();
  var email_peserta = $("#email_peserta").val();
  var kd_subject = $("#kd_subject").val();
  var grade_and_price = $("#harga").val();
  var grade_and_price_id = $("#grade_and_price_id").val();
  var exam_type = $("input[name='exam_type']:checked").val();
  var exam_location = $("#exam_location").val();
  var preferred_date = $("#preferred_date").text();
  var agreement = $("input[name='agreement']:checked").val();
  var kb_first_name = $("#kb_first_name").val();
  var kb_middle_name = $("#kb_middle_name").val();
  var kb_last_name = $("#kb_last_name").val();
  var kb_khusus = $("#kb_khusus").val();
  var kb_persyaratan = $("#kb_persyaratan").val();
  var admin_fee = $("#admin_fee").val();

  if (agreement == "Iya") {
    var fd = new FormData();
    var files1 = $("#uploaded_payment_proof")[0].files[0];
    fd.append("file1", files1);
    fd.append("form", "DPMDP");
    fd.append("nama", nama);
    $("#progressBar").text("0%");

    if (

      exam_type.toLowerCase() != "live exam" &&

      exam_type.toLowerCase() != "digital exam"

    ) {

      $body.removeClass("loading");

      Swal.fire({

        type: "warning",
        title: "Value tidak sesuai",
        text: "Silahkan refresh page terlebih dahulu",
        showConfirmButton: false,
        timer: 2500,

      }).then((result) => {

        location.reload();
      });
      return;
    }
          // Peserta
      var arrfirst_name = [];
      var kd_first_name = $("#kd_first_name").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arrfirst_name.push($("#kd_first_name" + idArray[i]).val());
        }
      }

      var arrmiddle_name = [];
      var kd_middle_name = $("#kd_middle_name").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_middle_name" + idArray[i]).length != 0) {
          arrmiddle_name.push($("#kd_middle_name" + idArray[i]).val());
        }
      }

      var arrlast_name = [];
      var kd_last_name = $("#kd_last_name").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_last_name" + idArray[i]).length != 0) {
          arrlast_name.push($("#kd_last_name" + idArray[i]).val());
        }
      }


    if (document.getElementById("uploaded_payment_proof").files.length != 0) {

      $.ajax({

        xhr: function () {

          var xhr = new window.XMLHttpRequest();
          xhr.upload.addEventListener("progress", function (e) {
            if (e.lengthComputable) {
              var percent = Math.round((e.loaded / e.total) * 100);
              $("#progressBar").text(percent + "%");
            }

          });
          return xhr;

        },

        url: "upload_file.php",
        type: "post",
        data: fd,
        contentType: false,
        processData: false,
        success: function (response) {

          if (response == "no_file") {

            $body.removeClass("loading");
            $('label[name="upload_file"]').focus();
            Swal.fire({
              type: "warning",
              title: "File Peserta Kosong",
              text: "Silahkan upload file daftar peserta terlebih dahulu",

            });

          } else if (response == "no_file1") {

            $body.removeClass("loading");



            $('input[name="uploaded_payment_proof"]').focus();



            Swal.fire({

              type: "warning",



              title: "Bukti Pembayaran Kosong",



              text: "Silahkan upload bukti pembayaran terlebih dahulu",

            });

          } else if (response == "format_failed") {

            $body.removeClass("loading");



            $('input[name="upload_file"]').focus();



            Swal.fire({

              type: "error",

              title: "Format Upload File Tidak Sesuai",

              text:

                "Format file yang anda upload tidak sesuai, silahkan upload ulang sesuai dengan format file yang telah di download",

            });

          } else if (response == "format_failed1") {

            $body.removeClass("loading");

            $('input[name="uploaded_payment_proof"]').focus();

            Swal.fire({

              type: "error",

              title: "Format Upload File Tidak Sesuai",



              text:

                "Format file yang diupload tidak sesuai, silahkan upload ulang dengan format jpeg, jpg, png atau pdf",

            });

          } else {

            var file_name = response.replace(/\s+/g, "");

            var upload_payment = file_name;

            // ====== UPDATE HIDDEN GRADE & PRICE SAAT USER PILIH ======
            $('.chk_ujian_diploma, .chk_ujian_diploma_digital').on('change', function(){
                $('.chk_ujian_diploma, .chk_ujian_diploma_digital').not(this).prop('checked', false);

                const v = $(this).val();
                if(v && v.includes('-')) {
                    const [id, price] = v.split('-');
                    $('#grade_and_price_id').val(id);
                    $('#grade_and_price').val(price);
                }
            });

            // Add record

            $.post(

              base_url + "addformdiploma.php",

              {

                // File

                upload_payment: file_name,

                //Rincian - Pemohon

                nama: nama,

                alamat: alamat,

                kota: kota,

                region: region,

                kodepos: kodepos,

                negara: negara,

                phone: phone,

                email: email,

                nama_sekolah_musik: nama_sekolah_musik,

                status_nama_sekolah_musik: status_nama_sekolah_musik,

                first_time_status: first_time_status,

                //About the exam

                exam_type: exam_type,

                exam_location: exam_location,


                preferred_date: preferred_date,

                agreement: agreement,

                // Detail Kandidat

                kd_first_name: kd_first_name,

                kd_middle_name: kd_middle_name,

                kd_last_name: kd_last_name,

                birth_date: birth_date,

                gender: gender,
             
                kd_permit: kd_permit,

                email_peserta: email_peserta,

                kd_subject: kd_subject,

                grade_and_price: grade_and_price,

                grade_and_price_id: grade_and_price_id,



                //Kb khusus



                kb_first_name: kb_first_name,



                kb_middle_name: kb_middle_name,



                kb_last_name: kb_last_name,



                kb_khusus: kb_khusus,



                kb_persyaratan: kb_persyaratan,



                form_genre: genre_form,



                date_form: date_form,



                admin_fee: admin_fee,

              },

              function (data, status) {

                var value_data = data;



                var array = value_data.split("-"),

                  id_peserta = array[0],

                  status_web = array[1];

                  if (data == "failed") {

                  $body.removeClass("loading");



                  Swal.fire({

                    type: "error",



                    title: "Pendaftaran Gagal",



                    text:

                      "Gagal melakukan pendaftaran, silahkan ulangi beberapa saat lagi, jika kondisi tersebut masih berlanjut silahkan hubungi admin",

                  });



                  unlink_file(

                    "upload_file/registrasi/proof_payment/",

                    upload_payment

                  );

                } else if (data == "PRICE NOT VALID") {

                  $body.removeClass("loading");



                  Swal.fire({

                    type: "warning",



                    title: "Data Harga Tidak Valid",



                    text: "Data harga tidak valid, silahkan refresh website",

                  });



                  unlink_file(

                    "upload_file/registrasi/proof_payment/",

                    upload_payment

                  );

                } else if (status_web == "success") {
                  // Remove CSS Class
                  window.scrollTo(0, 0);
                  $body.removeClass("loading");
                  Swal.fire({
                    type: "success",
                    title: "Pendaftaran Sukses",
                    text:
                      "Sukses daftar a/n " +
                      nama + ", mengirim notifikasi kepada pihak I-MEC. Mohon Tunggu..",
                    showConfirmButton: false,
                    timer: 2500,
                  }).then((result) => {
                    SendEmail(id_peserta);
                  });
                } else {
                  window.scrollTo(0, 0);
                  Swal.fire({
                    type: "error",
                    title: "Pendaftaran Gagal",
                    text:
                      "Gagal melakukan pendaftaran, silahkan coba kembali atau hubungi admin jika kendala masih berlangsung",
                  });
                  $body.removeClass("loading");
                }
              }
            );
          }
        },
      });
    } else {
      $body.removeClass("loading");
      Swal.fire({
        type: "warning",
        title: "Bukti Pembayaran Kosong",
        text: "Silahkan upload bukti pembayaran terlebih dahulu",
      });
      $('input[name="uploaded_payment_proof"]').focus();
    }
  } 
}

function BackRecord() {
  $("#tata-tertib").modal("hide"); 
    if ($(".loading").length) {
      $body.removeClass("loading");
    }    
    Swal.fire({    
      type: "info",
      title: "Peraturan dan Persyaratan",
      text: "Pendaftaran tidak dapat dilanjutkan karena anda tidak setuju dengan peraturan dan persyaratan yang berlaku. Jika ingin melanjutkan pendaftaran harap pilih setuju pada kolom agreement",  
    });
}

function unlink_file(path, file_name) {
  $.post(
    "unlink_file.php",
    {
      path: path,
      file_name: file_name,
    },
    function (data, status) {}
  );
}