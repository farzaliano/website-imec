var max_form = 4;

var btnIdxAdd = 0;

var idArray = [];

var base_url = "function/web/form/";

var index = [];

index.push(0);

index.push(1);




// VARIABEL STEPER GLOBAL
let currentStep = 1;
const totalSteps = 4;

$(document).ready(function () {
  // Initialize Stepper System
  initializeStepper();

  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
    $("#grade_and_price").css("display", "none");
    $("#grade_and_price_digital").css("display", "block");
  } else {
    $("#grade_and_price").css("display", "block");
    $("#grade_and_price_digital").css("display", "none");
  }

  $("input[type=radio][name=exam_type]").change(function () {
    validate_exam_type_candidate();

    if ($("input[name='jumlah_calon']:checked").val() == "0") {
      $("#subtotal").text(formatRupiah((idArray.length + 1) * $("#admin_fee").val(), 0));
      $("#amount").text(formatRupiah((idArray.length + 1) * $("#admin_fee").val(), 0));
    }

    $("#grade_and_price")[0].selectedIndex = 0;
    $("#grade_and_price_digital")[0].selectedIndex = 0;

    for (var i = 0; i < idArray.length; i++) {
      $("#grade_and_price" + idArray[i])[0].selectedIndex = 0;
      $("#grade_and_price_digital" + idArray[i])[0].selectedIndex = 0;
    }

    if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
      $("#grade_and_price").css("display", "none");
      $("#grade_and_price_digital").css("display", "block");
    } else {
      $("#grade_and_price").css("display", "block");
      $("#grade_and_price_digital").css("display", "none");
    }
  });

  $("input[type=radio][name='exam_type']").change(function() {
    filterPreferredDates();
    updatePreferredDate();
  });


    
  filterPreferredDates();
  updatePreferredDate();


});

// ==================== STEPER SYSTEM ====================
function initializeStepper() {
    sessionStorage.removeItem('formStepperData');  

    updateStepper();
    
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
    
    // Check if jumlah calon is selected
    const jumlahCalon = document.querySelector('input[name="jumlah_calon"]:checked');
    if (!jumlahCalon) {
        isValid = false;
        showValidationError(document.querySelector('input[name="jumlah_calon"]'), 'Pilih jumlah peserta yang akan didaftarkan');
        return isValid;
    }
    
    const selectedValue = jumlahCalon.value;
    
    if (selectedValue === "0") {
        // Validation for 1-5 participants
        isValid = validateParticipants1to5();
    } else if (selectedValue === "1") {
        // Validation for >5 participants
        isValid = validateParticipantsMoreThan5();
    }
    
    return isValid;
}

function validateParticipants1to5() {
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
    
    if (!document.getElementById('kd_subject').value.trim()) {
        showValidationError(document.getElementById('kd_subject'), 'Subjek ujian wajib diisi');
        isValid = false;
    }
    
    const examType = document.querySelector('input[name="exam_type"]:checked').value;
    let gradeSelect;
    if (examType.toLowerCase() === "digital exam") {
        gradeSelect = document.getElementById('grade_and_price_digital');
    } else {
        gradeSelect = document.getElementById('grade_and_price');
    }
    
    if (!gradeSelect.value || gradeSelect.value === "0-0") {
        showValidationError(gradeSelect, 'Pilih grade dan harga ujian');
        isValid = false;
    }
    
    var genre_form = $("#genre_id").val();

    if (genre_form == "Classical") {
        if (!document.getElementById('exam_techniques').value) {
            showValidationError(document.getElementById('exam_techniques'), 'Pilih teknik ujian untuk peserta');
            isValid = false;
        }
    }

    for (let i = 0; i < idArray.length; i++) {
        const participantId = idArray[i];
        
        if (!document.getElementById('kd_first_name' + participantId).value.trim()) {
            showValidationError(document.getElementById('kd_first_name' + participantId), 'Nama depan peserta wajib diisi');
            isValid = false;
        }
        
        if (!document.getElementById('birth_date' + participantId).value) {
            showValidationError(document.getElementById('birth_date' + participantId), 'Tanggal lahir peserta wajib diisi');
            isValid = false;
        }
        
        if (!document.getElementById('email_peserta' + participantId).value.trim()) {
            showValidationError(document.getElementById('email_peserta' + participantId), 'Email peserta wajib diisi');
            isValid = false;
        } else if (!isValidEmail(document.getElementById('email_peserta' + participantId).value)) {
            showValidationError(document.getElementById('email_peserta' + participantId), 'Format email peserta tidak valid');
            isValid = false;
        }
        
        if (!document.getElementById('kd_subject' + participantId).value.trim()) {
            showValidationError(document.getElementById('kd_subject' + participantId), 'Subjek ujian peserta wajib diisi');
            isValid = false;
        }
        
        let additionalGradeSelect;
        if (examType.toLowerCase() === "digital exam") {
            additionalGradeSelect = document.getElementById('grade_and_price_digital' + participantId);
        } else {
            additionalGradeSelect = document.getElementById('grade_and_price' + participantId);
        }
        
        if (!additionalGradeSelect.value || additionalGradeSelect.value === "0-0") {
            showValidationError(additionalGradeSelect, 'Pilih grade dan harga ujian untuk peserta');
            isValid = false;
        }

        var genre_form = $("#genre_id").val();

        if (genre_form == "Classical") {
            if (!document.getElementById('exam_techniques' + participantId).value) {
                showValidationError(document.getElementById('exam_techniques' + participantId), 'Pilih teknik ujian untuk peserta');
                isValid = false;
            }
        }

    }
    
    return isValid;
}

function validateParticipantsMoreThan5() {
    let isValid = true;
    
    // Check if file is uploaded for >5 participants
    const uploadFile = document.getElementById('upload_file');
    if (!uploadFile.files.length) {
        showValidationError(uploadFile, 'File daftar peserta wajib diupload untuk peserta lebih dari 5 orang');
        isValid = false;
    }
    
    return isValid;
}

function showValidationError(input, message) {
    if (!input) return;

    if (input.name === "jumlah_calon") {
        const errorContainer = document.getElementById("jumlah-error");
        errorContainer.innerHTML = `<div class="invalid-feedback">${message}</div>`;
        
        $("input[name='jumlah_calon']").on("change", function () {
            $("#jumlah-error").empty();
        });
        return; 
    }
    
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
// ==================== END STEPER SYSTEM ====================

function validate_exam_type_candidate() {
  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
    for (var i = 0; i < idArray.length; i++) {
      $("#grade_and_price" + idArray[i]).css("display", "none");
      $("#grade_and_price_digital" + idArray[i]).css("display", "block");
    }
  } else {
    for (var i = 0; i < idArray.length; i++) {
      $("#grade_and_price" + idArray[i]).css("display", "block");
      $("#grade_and_price_digital" + idArray[i]).css("display", "none");
    }
  }
}

function validate_file_kandidat(params) {
  var file = params;
  var file_name = file.value;
  var extension = file_name.split(".").pop().toLowerCase();
  var allowedFormats = ["doc", "docx", "docm", "wps", "pdf", "jpg", "jpeg", "png", "xls", "xlsx"];
  var msg = "";

  if (!(allowedFormats.indexOf(extension) > -1)) {
    Swal.fire({
      type: "error",
      title: "File Format Tidak Valid",
      text: "Tipe ekstensi file yang diterima (doc, docx, docm, wps, pdf, jpg, jpeg, png, xls, dan xlsx)",
    });

    //CLEARED
    $(":file").val("");
    return false;
  }
}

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

// Upload File Styles
$("#upload_file").change(function () {
  var i = $(this).next("label").clone();
  if (document.getElementById("upload_file").files.length != 0) {
    var file = $("#upload_file")[0].files[0].name;
    $(this).next("label").text(file);
    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  } else {
    $(this).next("label").text("Upload File");
    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  }
});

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

// Clear Array Candidate < 5
$("input[name='jumlah_calon']").click(function () {
  if ($("input:radio[name=jumlah_calon]:checked").val()) {
    idArray = [];
  }
});

// Get ID or Number of Candidate
function getID() {
  var emptyIndex = index.indexOf(-1);
  if (emptyIndex != -1) {
    index[emptyIndex] = emptyIndex;
    return emptyIndex;
  } else {
    if (index.length > 5) {
      return;
    } else {
      emptyIndex = index.length;
      index.push(emptyIndex);
      return emptyIndex;
    }
  }
}

// Remove Candidate and Recalculate Price
function removeButton(button_nums, id) {
  var admin_fee = Number($("#admin_fee").val());
  var amount = Number($("#amount_store").text());
  var subtotal = Number($("#subtotal_store").text());
  var price = 0;

  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
    var grade = "#grade_and_price_digital" + button_nums;
  } else {
    var grade = "#grade_and_price" + button_nums;
  }

  var value_grade_and_price = $(grade).val();
  var array = value_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  price = Number(grade_and_price_price) + admin_fee;

  $("input[type=radio][name=exam_type]").change(function () {
    price = (idArray.length + 1) * $("#admin_fee").val();
  });

  amount -= Number(price);
  subtotal -= Number(price);

  $("#subtotal").text(formatRupiah(subtotal, 0));
  $("#amount").text(formatRupiah(amount, 0));
  $("#subtotal_store").text(subtotal);
  $("#amount_store").text(amount);

  $("#kandidat_list_col" + button_nums + "").remove();

  for (var i = 0; i < idArray.length; i++) {
    if (idArray[i] == button_nums) {
      idArray.splice(i, 1);
    }
  }

  index[id] = -1;
}

// Calculate Price
function calculate() {
  var sum = 0;

  $("input[type=radio][name=exam_type]").change(function () {
    sum = 0;
  });

  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
    var select_grade_and_price = $(".grade_and_price_digital");
  } else {
    var select_grade_and_price = $(".grade_and_price");
  }

  var admin_fee = Number($("#admin_fee").val());

  select_grade_and_price.each(function (i, val) {
    var current = $(select_grade_and_price[i]);
    var value_grade_and_price = current.val();
    var array = value_grade_and_price.split("-"),
      grade_and_price_id = array[0],
      grade_and_price_price = array[1];

    var price = Number(grade_and_price_price) + admin_fee;
    sum += price;

    $("#subtotal").text(formatRupiah(sum, 0));
    $("#amount").text(formatRupiah(sum, 0));
    $("#subtotal_store").text(sum);
    $("#amount_store").text(sum);
  });
}

// ==================== UPDATE FOR STEPER SYSTEM ====================

function filterPreferredDates() {
    var selectedExamType = $("input[name='exam_type']:checked").val();

    $('.available-date-item').hide();
    
    if (selectedExamType) {
        var selector = '.available-date-item[data-exam-type="'+selectedExamType+'"]';
        var $matchingItems = $(selector);        
        $matchingItems.show();
    } else {
        $('.available-date-item').show();
    }
        $('.available-date-item:visible').each(function(i) {
    });
}

function updatePreferredDate() {
    var examType = $("input[name='exam_type']:checked").val();    
    var preferredDate = '';
    
    var $matchingItem = $('.available-date-item[data-exam-type="' + examType + '"]').first();
    
    if ($matchingItem.length) {
        preferredDate = $matchingItem.find('p').first().text().trim();
    }
    
    if (!preferredDate) {
        $('p').each(function() {
            var text = $(this).text().trim();
            if (text.includes(examType) && text.includes('Session')) {
                preferredDate = text;
                return false;
            }
        });
    }
    
    $('#preferred_date').val(preferredDate);
    
    // SIMPAN KE SESSIONSTORAGE
    let formData = JSON.parse(sessionStorage.getItem('formStepperData') || '{}');
    if (!formData.step2) formData.step2 = {};
    formData.step2['preferred_date'] = preferredDate;
    if (examType) formData.step2['exam_type'] = examType;
    sessionStorage.setItem('formStepperData', JSON.stringify(formData));
    
    return preferredDate;
}

function addCandidate(id = null) {
    if (id === null) {
        id = idArray.length + 1;
    }

    idArray.push(id);

    $("#kandidat_list").append(`
        <div class="row mb-3" id="kandidat_list_col${id}" data-sort="${id}">
            
            <div class="col-md-4">
                <label>Nama Depan</label>
                <input type="text" class="form-control" id="kd_first_name${id}" required>
            </div>

            <div class="col-md-4">
                <label>Tanggal Lahir</label>
                <input type="date" class="form-control" id="birth_date${id}" required>
            </div>

            <div class="col-md-4">
                <label>Email Peserta</label>
                <input type="email" class="form-control" id="email_peserta${id}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label>Subject</label>
                <select class="form-control" id="kd_subject${id}" required></select>
            </div>

            <div class="col-md-4 mt-3">
                <label>Grade</label>
                <select class="form-control grade_and_price" id="grade_and_price${id}" required>
                    <option value="0-0">Pilih Grade</option>
                </select>
            </div>

            <div class="col-md-2 mt-3">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger form-control" onclick="removeButton(${id}, ${id})">Hapus</button>
            </div>

        </div>
    `);

    sortAppendKandidat();
}


// ==================== END OF UPDATE FOR STEPER SYSTEM ====================

// Status when users switch jumlah calon
$("input[type=radio][name=jumlah_calon]").change(function () {
 if (this.value == "0") {

    $("#kandidat_list").remove();
    $("#kandidat").append("<div id='kandidat_list'></div>");

    idArray = [];
    index = [0, 1];

    $("#upload_file_participant").css("display", "none");
    $("#kandidat").css("display", "block");
    $("#add_kandidat_button").css("display", "block");


    calculate();
}else if (this.value == "1") {
    $("#kandidat_list").remove();
    $("#kandidat").css("display", "none");
    $("#upload_file_participant").css("display", "block");
    $("#add_kandidat_button").css("display", "none");

    $("#subtotal").text(formatRupiah(0, 0));
    $("#amount").text(formatRupiah(0, 0));
  }
});

// Status when users switch agreement
$("input[type=radio][name=agreement]").change(function () {
  if (this.value == "Iya") {
    $("#add_record_button").css("display", "block");
    $("#back_button").css("display", "none");
    calculate();
  } else if (this.value == "Tidak") {
    $("#back_button").css("display", "block");
    $("#add_record_button").css("display", "none");
  }
});

// Sort Candidates
function sortAppendKandidat() {
  $("#kandidat_list")
    .children()
    .sort(function (a, b) {
      return $(a).data("sort") - $(b).data("sort");
    })
    .appendTo("#kandidat_list");
}

// Clear Record Jumlah Calon
function clearRecords1() {
  $("#kandidat_list").remove();
  $("#kandidat").css("display", "none");
  $("#add_kandidat_button").css("display", "none");
  $("#upload_file_participant").css("display", "none");
  
  // CLEAR STEPPER DATA - UPDATE STEPPER
  clearStepperData();
}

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
  var form_type = "Solo Grade Exam";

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
      console.log("RESPONSE FROM PHP:", data);
      if (data == "success") {
        $body.removeClass("loading");
        Swal.fire({
          type: "success",
          title: "Pengiriman Notifikasi Berhasil",
          text: "Sukses memberikan notifikasi kepada pihak I-MEC",
        }).then((result) => {
          // clear fields from the popup
          document.getElementById("soloForm").reset();
          clearRecords1();
          // CLEAR STEPPER DATA - UPDATE STEPPER
          clearStepperData();
          document.location.reload();
        });
      } else {
        $body.removeClass("loading");
        Swal.fire({
          type: "error",
          title: "Pengiriman Notifikasi Gagal",
          text: "Gagal memberikan notifikasi kepada pihak I-MEC, data pendaftaran telah tercatat (Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual)",
        }).then((result) => {
          // clear fields from the popup
          document.getElementById("soloForm").reset();
          clearRecords1();
          // CLEAR STEPPER DATA - UPDATE STEPPER
          clearStepperData();
          document.location.reload();
        });
      }
    }
  ).fail(function (xhr, status, error) {
    $body.removeClass("loading");
    Swal.fire({
      type: "error",
      title: status,
      text: "Gagal memberikan notifikasi kepada pihak I-MEC, Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual apakah data sudah terdaftar atau belum",
    }).then((result) => {
      // clear fields from the popup
      document.getElementById("soloForm").reset();
      clearRecords1();
      // CLEAR STEPPER DATA - STEPPER UPDATE
      clearStepperData();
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
    current_datetime.getFullYear() + "-" + (current_datetime.getMonth() + 1) + "-" + current_datetime.getDate() + " " + current_datetime.getHours() + ":" + current_datetime.getMinutes() + ":" + current_datetime.getSeconds();

  $("#date_form").val(formatted_date);

  //get values
  var genre_form = $("#genre_id").val();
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
  var status_nama_sekolah_musik = $("input[name='status_nama_sekolah_musik']:checked").val();
  var first_time_status = $("input[name='first_time_status']:checked").val();
  var exam_location = $("#exam_location").val();
  var preferred_date = $("#preferred_date").val();
  var agreement = $("input[name='agreement']:checked").val();
  var exam_type = $("input[name='exam_type']:checked").val();
  var kb_first_name = $("#kb_first_name").val();
  var kb_middle_name = $("#kb_middle_name").val();
  var kb_last_name = $("#kb_last_name").val();
  var kb_khusus = $("#kb_khusus").val();
  var kb_persyaratan = $("#kb_persyaratan").val();
  var jumlah_calon = $("input[name='jumlah_calon']:checked").val();
  var admin_fee = $("#admin_fee").val();

  if (agreement == "Iya") {
    if (jumlah_calon == "0") {
      // Check exam type value
      if (exam_type.toLowerCase() != "live exam" && exam_type.toLowerCase() != "digital exam") {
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

      // ================= KEBUTUHAN KHUSUS PER PESERTA =================
var arrkb_first_name      = [];
var arrkb_middle_name     = [];
var arrkb_last_name       = [];
var arrkb_khusus          = [];
var arrkb_persyaratan     = [];

for (var i = 0; i < idArray.length; i++) {

    if ($("#kb_first_name" + idArray[i]).length != 0) {
        arrkb_first_name.push($("#kb_first_name" + idArray[i]).val());
    }

    if ($("#kb_middle_name" + idArray[i]).length != 0) {
        arrkb_middle_name.push($("#kb_middle_name" + idArray[i]).val());
    }

    if ($("#kb_last_name" + idArray[i]).length != 0) {
        arrkb_last_name.push($("#kb_last_name" + idArray[i]).val());
    }

    if ($("#kb_khusus" + idArray[i]).length != 0) {
        arrkb_khusus.push($("#kb_khusus" + idArray[i]).val());
    }

    if ($("#kb_persyaratan" + idArray[i]).length != 0) {
        arrkb_persyaratan.push($("#kb_persyaratan" + idArray[i]).val());
    }
}


      $("#progressBar").text("");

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

      var arrbirth_date = [];
      var birth_date = $("#birth_date").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#birth_date" + idArray[i]).length != 0) {
          arrbirth_date.push($("#birth_date" + idArray[i]).val());
        }
      }

      var arrgender = [];
      var gender = $("input[name='gender']:checked").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arrgender.push($("input[name='gender" + idArray[i] + "']:checked").val());
        }
      }

      var arr_permit = [];
      var kd_permit = $("input[name='kd_permit']:checked").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arr_permit.push($("input[name='kd_permit" + idArray[i] + "']:checked").val());
        }
      }

      var arremail_peserta = [];
      var email_peserta = $("#email_peserta").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#email_peserta" + idArray[i]).length != 0) {
          arremail_peserta.push($("#email_peserta" + idArray[i]).val());
        }
      }

      var arrkd_subject = [];
      var kd_subject = $("#kd_subject").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_subject" + idArray[i]).length != 0) {
          arrkd_subject.push($("#kd_subject" + idArray[i]).val());
        }
      }

      var arrgrade_and_price = [];
      var arrexam_techniques = [];
      var exam_techniques = $("#exam_techniques").val();
      for (var i = 0; i < idArray.length; i++) {
        if ($("#exam_techniques" + idArray[i]).length != 0) {
          arrexam_techniques.push($("#exam_techniques" + idArray[i]).val());
        }
      }

      var arrvalue_grade_and_price = [];
      var arrarray = [];
      var arrgrade_and_price_id = [];
      var arrgrade_and_price_price = [];

      // Split ID for only 1 candidate
      if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
        var value_grade_and_price = $("#grade_and_price_digital").val();
      } else {
        var value_grade_and_price = $("#grade_and_price").val();
      }

      var array = value_grade_and_price.split("-"),
        grade_and_price_id = array[0],
        grade_and_price_price = array[1];

      var grade_and_price = grade_and_price_id;

      if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") {
        for (var i = 0; i < idArray.length; i++) {
          if ($("#grade_and_price_digital" + idArray[i]).length != 0) {
            arrvalue_grade_and_price[i] = $("#grade_and_price_digital" + idArray[i]).val();
            (arrarray[i] = arrvalue_grade_and_price[i].split("-")), (arrgrade_and_price_id[i] = arrarray[i][0]), (arrgrade_and_price_price[i] = arrarray[i][1]);
            arrgrade_and_price.push(arrgrade_and_price_id[i]);
          }
        }
      } else {
        for (var i = 0; i < idArray.length; i++) {
          if ($("#grade_and_price" + idArray[i]).length != 0) {
            arrvalue_grade_and_price[i] = $("#grade_and_price" + idArray[i]).val();
            (arrarray[i] = arrvalue_grade_and_price[i].split("-")), (arrgrade_and_price_id[i] = arrarray[i][0]), (arrgrade_and_price_price[i] = arrarray[i][1]);
            arrgrade_and_price.push(arrgrade_and_price_id[i]);
          }
        }
      }

      if (genre_form == "Classical") {
        var kode_file = "CLSGE";
      } else {
        var kode_file = "RPSGE";
        var exam_techniques = "";
      }

      var fd = new FormData();
      var files1 = $("#uploaded_payment_proof")[0].files[0];
      fd.append("file1", files1);
      fd.append("form", kode_file);
      fd.append("nama", nama);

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
            $('input[name="uploaded_payment_proof"]').focus();
            $body.removeClass("loading");
            Swal.fire({
              type: "warning",
              title: "Bukti Pembayaran Kosong",
              text: "Silahkan upload bukti pembayaran terlebih dahulu",
            });
          } else if (response == "format_failed") {
            $body.removeClass("loading");
            $('input[name="uploaded_payment_proof"]').focus();
            Swal.fire({
              type: "error",
              title: "Format Upload File Tidak Sesuai",
              text: "Format file yang diupload tidak sesuai, silahkan upload ulang dengan format jpeg, jpg, png atau pdf",
            });
          } else {
    var file_name = response.replace(/\s+/g, "");
    
    // 1. Ambil ID dari input hidden
    var ids = $("#id_array").val() ? $("#id_array").val().split(',') : [];
 var postData = {
	file_name: file_name,
                id_array: $("#id_array").val(),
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
                //Kb khusus
                kb_first_name: kb_first_name,
                kb_middle_name: kb_middle_name,
                kb_last_name: kb_last_name,
                kb_khusus: kb_khusus,
                kb_persyaratan: kb_persyaratan,
                arrkb_first_name: arrkb_first_name,
arrkb_middle_name: arrkb_middle_name,
arrkb_last_name: arrkb_last_name,
arrkb_khusus: arrkb_khusus,
arrkb_persyaratan: arrkb_persyaratan,

                // detail kandidat
                kd_first_name: kd_first_name,
                arrfirst_name: arrfirst_name,
                kd_middle_name: kd_middle_name,
                arrmiddle_name: arrmiddle_name,
                kd_last_name: kd_last_name,
                arrlast_name: arrlast_name,
                birth_date: birth_date,
                arrbirth_date: arrbirth_date,
                gender: gender,
                arrgender: arrgender,
                kd_permit: kd_permit,
                arr_permit: arr_permit,
                email_peserta: email_peserta,
                arremail_peserta: arremail_peserta,
                kd_subject: kd_subject,
                arrkd_subject: arrkd_subject,
                exam_techniques: exam_techniques,
                arrexam_techniques: arrexam_techniques,
                grade_and_price: grade_and_price,
                arrgrade_and_price: arrgrade_and_price,
                arremail_peserta: arremail_peserta,
                button_nums: idArray.length,
                jumlah_calon: jumlah_calon,
                form_genre: genre_form,
                date_form: date_form,
                admin_fee: admin_fee
};

 // Ambil daftar indeks (0, 1, 2...)
var ids = $("#id_array").val() ? $("#id_array").val().split(',') : [];

ids.forEach(function(sfx) {
    sfx = sfx.trim();
    if(sfx !== "") {
        // Mengirim data dengan nama kd_first_name0, kd_first_name1, dst
        postData['kd_first_name' + sfx] = $("[name='kd_first_name" + sfx + "']").val();
        postData['kd_middle_name' + sfx] = $("[name='kd_middle_name" + sfx + "']").val();
        postData['kd_last_name' + sfx] = $("[name='kd_last_name" + sfx + "']").val();
        postData['birth_date' + sfx] = $("[name='birth_date" + sfx + "']").val();
        postData['gender' + sfx] = $("input[name='gender" + sfx + "']:checked").val();
        postData['email_peserta' + sfx] = $("[name='email_peserta" + sfx + "']").val();
        postData['kd_subject' + sfx] = $("[name='kd_subject" + sfx + "']").val();
        postData['kd_permit' + sfx] = $("input[name='kd_permit" + sfx + "']:checked").val();
        
        // Sesuaikan Grade (Digital atau Live)
        if (exam_type.toLowerCase() === "digital exam") {
            postData['grade_and_price' + sfx] = $("[name='grade_and_price_digital" + sfx + "']").val();
        } else {
            postData['grade_and_price' + sfx] = $("[name='grade_and_price" + sfx + "']").val();
        }
    }
});
  
$.post(base_url + "addformsolo.php", postData, function (data, status) {
    var value_data = data.trim(); 
    console.log("Respon Server 1-5 Orang: " + value_data);

    var id_peserta = "";
    var status_web = "";

    // 1. Logika Sukses (Sama dengan logika pendaftaran >5 orang yang sudah berhasil)
    if (value_data.toLowerCase().includes("success")) {
        status_web = "success";
        
        if (value_data.includes("|")) {
            id_peserta = value_data.split("|")[0].trim();
        } else {
            // Menangani format SLO-xxxx-success
            id_peserta = value_data.toLowerCase().split("success")[0].replace(/[^a-zA-Z0-9-]/g, '').trim();
        }
    }

    // 2. Logika Validasi Alert
    if (status_web === "success") {
        window.scrollTo(0, 0);
        $body.removeClass("loading");
        $("#btnSubmit").attr("disabled", true);

        Swal.fire({
            icon: "success", // Gunakan icon untuk Swal2
            title: "Pendaftaran Sukses",
            text: "Sukses daftar a/n " + nama + ". Mohon tunggu..",
            showConfirmButton: false,
            timer: 2500,
        }).then(() => {
            SendEmail(id_peserta);
        });

    } else if (value_data === "PRICE NOT VALID") {
        $body.removeClass("loading");
        Swal.fire({
            icon: "warning",
            title: "Data Harga Tidak Valid",
            text: "Silahkan refresh website"
        });
        unlink_file("upload_file/registrasi/proof_payment/", file_name);

    } else if (value_data.toLowerCase().includes("failed")) {
        // Ini akan menangkap "failed" biasa atau "prepare errorfailed_master"
        $body.removeClass("loading");
        Swal.fire({
            icon: "error",
            title: "Pendaftaran Gagal",
            text: "Terjadi kesalahan pada sistem database: " + value_data
        });
        unlink_file("upload_file/registrasi/proof_payment/", file_name);

    } else {
        // Backup jika ada error PHP yang tidak terduga
        $body.removeClass("loading");
        window.scrollTo(0, 0);
        Swal.fire({
            icon: "error",
            title: "Pendaftaran Bermasalah",
            text: "Server merespon: " + value_data
        });
    }
}
            );
          }
        },
      });
    } else if (jumlah_calon == "1") {
      // detail kandidat

      var kd_first_name = "";

      var kd_middle_name = "";

      var kd_last_name = "";

      var birth_date = "";

      var gender = "";

      var kd_permit = "";

      var email_peserta = "";

      var exam_techniques = "";

      var kd_subject = "";

      var grade_and_price = "";

      // Check exam type value

      if (exam_type.toLowerCase() != "live exam" && exam_type.toLowerCase() != "digital exam") {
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

      if (genre_form == "Classical") {
        var kode_file = "CLSGE";
      } else {
        var kode_file = "RPSGE";
        var exam_techniques = "";
      }

      var fd = new FormData();

      var files = $("#upload_file")[0].files[0];

      fd.append("file", files);

      var files1 = $("#uploaded_payment_proof")[0].files[0];

      fd.append("file1", files1);

      fd.append("form", kode_file);

      fd.append("nama", nama);

      $("#progressBar").text("0%");

      if (document.getElementById("upload_file").files.length != 0) {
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
            if (response == "no_file1") {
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

                text: "Format file yang anda upload tidak sesuai, silahkan upload ulang sesuai dengan format file yang telah di download",
              });
            } else if (response == "format_failed") {
              $body.removeClass("loading");

              $('input[name="uploaded_payment_proof"]').focus();

              Swal.fire({
                type: "error",

                title: "Format Upload File Tidak Sesuai",

                text: "Format file yang diupload tidak sesuai, silahkan upload ulang dengan format jpeg, jpg, png atau pdf",
              });
            } else {
              var file_name = response.replace(/\s+/g, "");

              var array = file_name.split("$"),
                file_name1 = array[0],
                file_name2 = array[1];

              var upload_file = file_name1;

              var upload_payment = file_name2;

              // Add record

              $.post(
                base_url + "addformsolo.php",

                {
                  // File

                  upload_file: file_name1,

                  upload_payment: file_name2,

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

                  //Kb khusus

                  kb_first_name: kb_first_name,

                  kb_middle_name: kb_middle_name,

                  kb_last_name: kb_last_name,

                  kb_khusus: kb_khusus,

                  kb_persyaratan: kb_persyaratan,

                  jumlah_calon: jumlah_calon,

                  form_genre: genre_form,

                  date_form: date_form,

                  admin_fee: admin_fee,
                },

              
function (data, status) {
    var value_data = data.trim(); // Bersihkan spasi hantu
    console.log("Respon Server Murni: " + value_data);
var id_peserta = "";
    var status_web = "";

    // Gunakan pengecekan .includes agar tidak kaku pada simbol
    if (value_data.toLowerCase().includes("success")) {
        status_web = "success";
        
        // Ambil ID: Ambil bagian sebelum tanda "|"
        if (value_data.includes("|")) {
            id_peserta = value_data.split("|")[0];
        } else {
            // Jika formatnya SLO-xxx-success, ambil bagian sebelum kata success
            id_peserta = value_data.toLowerCase().split("success")[0].replace(/[^a-zA-Z0-9-]/g, '');
        }
    }

                // Validation
                if (data == "failed") {
                  $body.removeClass("loading");
                  Swal.fire({
                    type: "error",
                    title: "Pendaftaran Gagal",
                    text: "Gagal melakukan pendaftaran, silahkan ulangi beberapa saat lagi, jika kondisi tersebut masih berlanjut silahkan hubungi admin",
                  });
                  unlink_file("upload_file/registrasi/proof_payment/", file_name);
                } else if (data == "PRICE NOT VALID") {
                  $body.removeClass("loading");
                  Swal.fire({
                    type: "warning",
                    title: "Data Harga Tidak Valid",
                    text: "Data harga tidak valid, silahkan refresh website",
                  });
                  unlink_file("upload_file/registrasi/proof_payment/", file_name);
                } else if (status_web == "success") {
                  window.scrollTo(0, 0);
                  $body.removeClass("loading");
                  Swal.fire({
                    type: "success",
                    title: "Pendaftaran Sukses",
                    text: "Sukses daftar a/n " + nama + ", mengirim notifikasi kepada pihak I-MEC. Mohon Tunggu..",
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
                    text: "Gagal melakukan pendaftaran, silahkan coba kembali atau hubungi admin jika kendala masih berlangsung",
                  });
                  $body.removeClass("loading");
                }
              }
              );
            }
          },
        });
      } else {
        if ($(".loading").length) {
          $body.removeClass("loading");
        }

        $('input[name="upload_file"]').focus();

        Swal.fire({
          type: "error",

          title: "Upload File Daftar Peserta Kosong",

          text: "Silahkan upload file daftar peserta terlebih dahulu",
        });
      }
    } else {
      if ($(".loading").length) {
        $body.removeClass("loading");
      }
      $('input[name="jumlah_calon"]').focus();
      Swal.fire({
        type: "error",
        title: "Jumlah Peserta Kosong",
        text: "Silahkan pilih jumlah peserta yang akan didaftarkan",
      });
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

// ✅ Disable scroll restoration by browser
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}