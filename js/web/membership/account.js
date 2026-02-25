var base_url = "../function/membership/";
var kode = "";

document.addEventListener('DOMContentLoaded', () => {
  function togglePasswordVisibility(inputId, eyeIconId) {
    const passwordField = document.getElementById(inputId);
    const eyeIcon = document.getElementById(eyeIconId);

    if (!passwordField || !eyeIcon) {
      console.error(`Element with ID "${inputId}" or "${eyeIconId}" not found.`);
      return;
    }

    const isPassword = passwordField.type === 'password';

    // Toggle input type
    passwordField.type = isPassword ? 'text' : 'password';

    // Update the SVG for the eye icon
    eyeIcon.innerHTML = isPassword
      ? `
        <line x1="1" y1="1" x2="23" y2="23" stroke="#ffffff" stroke-width="2"></line>
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="#ffffff"></path>
        <circle cx="12" cy="12" r="3" stroke="#ffffff"></circle>
      `
      : `
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="#ffffff"></path>
        <circle cx="12" cy="12" r="3" stroke="#ffffff"></circle>
      `;
  }

  // Add event listeners for the password fields
  const togglePassword = document.getElementById('togglePassword');
  const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
  const toggleViewPassword = document.getElementById('toggleViewPassword');

  if (togglePassword) {
    togglePassword.addEventListener('click', function () {
      togglePasswordVisibility('password', 'eyeIcon1');
    });
  }

  if (toggleConfirmPassword) {
    toggleConfirmPassword.addEventListener('click', function () {
      togglePasswordVisibility('confirm_password', 'eyeIcon2');
    });
  }

  if (toggleViewPassword) {
    toggleViewPassword.addEventListener('click', function () {
      togglePasswordVisibility('password_login', 'eyeIcon3');
    });
  }
});


$(document).ready(function () {
  $("#kategori_content").hide();

  $("input[name=kategori_member]").change(function () {
    $body = $("body");
    $body.addClass("loading");

    var kategori_member = $("input[name=kategori_member]:checked").val();

    $.post(
      base_url + "newcode.php",
      {
        kategori_member: kategori_member,
      },
      function (data, status) {
        console.log(data);
        kode = data;
        $body.removeClass("loading");
      }
    ).fail(function (xhr, status, error) {
      $body.removeClass("loading");

      Swal.fire({
        type: "error",
        title: status,
        text:
          "Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website",
      });
    });
  });

  $("#id_forget").keyup(function () {
    if ($("#id_forget").val() != "") {
      $("#recovery_text").text("NOTE: Recovery akun menggunakan member id");
      $("#email_forget").val("");
      $("#kategori_content").hide();
    } else if ($("#id_forget").val() == "") {
      $("#recovery_text").text("NOTE: Recovery akun menggunakan member email");
    } else if ($("#id_forget").val() == "" && $("#email_forget").val() == "") {
      $("#recovery_text").text("");
      $("#email_forget").val("");
      $("#id_forget").val("");
      $("#kategori_content").hide();
    } else {
      $("#email_forget").val("");
      $("#id_forget").val("");
      $("#kategori_content").hide();
    }
  });

  $("#email_forget").keyup(function () {
    if ($("#email_forget").val() != "") {
      $("#recovery_text").text("NOTE: Recovery akun menggunakan member email");
      $("#id_forget").val("");
      $("#kategori_content").show();
    } else if ($("#email_forget").val() == "") {
      $("#recovery_text").text("NOTE: Recovery akun menggunakan member id");
    } else if ($("#id_forget").val() == "" && $("#email_forget").val() == "") {
      $("#recovery_text").text("");
      $("#kategori_content").hide();
    } else {
      $("#email_forget").val("");
      $("#id_forget").val("");
      $("#kategori_content").hide();
    }
  });
});

$('a[href^="#"]').on("click", function (e) {
  // e.preventDefault();

  var target = this.hash,
    $target = $(target);

  $("html, body")
    .stop()
    .animate(
      {
        scrollTop: $target.offset().top - 80,
      },
      900,
      "swing",
      function () {
        window.location.hash = target;
      }
    );
});

$("#password").keyup(function () {
  validatePassword();
});

function validatePassword() {
  var upperCaseLetters = /[A-Z]/g;
  var lowerCaseLetters = /[a-z]/g;
  var numbers = /[0-9]/g;

  if ($("#password").val() !== "") {
    $("#password").addClass("active_float");
    // $(".warning").text("Password harus memiliki huruf besar");
    // $(".warning1").text("Password harus memiliki huruf kecil");
    // $(".warning2").text("Password harus memiliki angka");
    $(".warning3").text("Password minimal terdiri dari 8 angka/huruf");

    $(".message").show();
    // $(".warning1").show();
    // $(".warning2").show();
    $(".warning3").show();

    // if($("#password").val().match(upperCaseLetters))
    // {
    // 	$(".warning").removeClass('invalid');
    // 	$(".warning").addClass('valid');
    // }
    // else
    // {
    // 	$("#password").addClass("invalid_active_float");
    // 	$(".warning").removeClass('valid');
    // 	$(".warning").addClass('invalid');
    // }

    // if($("#password").val().match(lowerCaseLetters))
    // {
    // 	$(".warning1").removeClass('invalid');
    // 	$(".warning1").addClass('valid');
    // }
    // else
    // {
    // 	$("#password").addClass("invalid_active_float");
    // 	$(".warning1").removeClass('valid');
    // 	$(".warning1").addClass('invalid');
    // }

    // if($("#password").val().match(numbers))
    // {
    // 	$(".warning2").removeClass('invalid');
    // 	$(".warning2").addClass('valid');
    // }
    // else
    // {
    // 	$("#password").addClass("invalid_active_float");
    // 	$(".warning2").removeClass('valid');
    // 	$(".warning2").addClass('invalid');
    // }

    if ($("#password").val().length > 7) {
      $(".warning3").removeClass("invalid");
      $(".warning3").addClass("valid");
    } else {
      $("#password").addClass("invalid_active_float");
      $(".warning3").removeClass("valid");
      $(".warning3").addClass("invalid");
    }

    if ($("#password").val().length > 7) {
      $("#password").removeClass("invalid_active_float");
      // $(".warning").text("correct password format");
      // $(".warning1").hide();
      // $(".warning2").hide();
      // $(".warning3").hide();
      $(".warning3").text("correct password format");
    }

    // if(($("#password").val().match(upperCaseLetters) && $("#password").val().match(lowerCaseLetters)
    // 	&& $("#password").val().match(numbers) && $("#password").val().length > 7))
    // {
    // 	$("#password").removeClass("invalid_active_float");
    // 	$(".warning").text("correct password format");
    // 	$(".warning1").hide();
    // 	$(".warning2").hide();
    // 	$(".warning3").hide();
    // }
  } else if ($("#password").val() == "" || $("#update_password").val() == "") {
    $("#password").removeClass("invalid_active_float");
    $("#password").removeClass("active_float");
    $(".message").hide();
    // $(".warning").removeClass('invalid');
    // $(".warning1").removeClass('invalid');
    // $(".warning2").removeClass('invalid');
    $(".warning3").removeClass("invalid");
  }
}

function Reset() {
  document.getElementById("pendaftaran_form").reset();
  $(".message").hide();
}

function GetPassword() {
  $body = $("body");
  $body.addClass("loading");

  //get values
  //id
  if ($("#id_forget").val() != "") {
    var id_member = $("#id_forget").val();
    var id_email = "";
    var kategori_member = "";
  } else {
    var id_member = "";
    var id_email = $("#email_forget").val();
    var kategori_member = $("input[name=kategori_member]:checked").val();
  }

  // Add record
  $.post(
    base_url + "forget_email.php",
    {
      id_member: id_member,
      id_email: id_email,
      kategori_member: kategori_member,
    },
    function (data, status) {
      console.log(data);
      if (data == "success") {
        Swal.fire({
          type: "info",
          title: "Sukses Kirim Email",
          text:
            "Silahkan cek email untuk reset password (Email hanya berlaku selama 24 jam)",
        });
        document.getElementById("forget_form").reset();
      } else if (data == "ERROR_FIELD_NULL") {
        // Remove CSS Class
        RemoveClass2();
        ErrorEmptyField2(id_member, id_email, data);
      } else if (data == "nouser") {
        Swal.fire({
          type: "error",
          title: "Email/ID Tidak Ditemukan",
          text: "Email/ID tidak terdaftar, silahkan cek kembali id/email kamu",
        });
        document.getElementById("forget_form").reset();
      } else if (data == "failed") {
        Swal.fire({
          type: "warning",
          title: "Gagal Kirim Email",
          text: "Terjadi kesalahan! Silahkan coba kembali beberapa saat lagi",
        });
        document.getElementById("forget_form").reset();
      }
      $body.removeClass("loading");
    }
  ).fail(function (xhr, status, error) {
    $body.removeClass("loading");

    Swal.fire({
      type: "error",
      title: status,
      text:
        "Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website",
    });
  });
}

// Send Email
function SendEmail() {
  $body = $("body");
  $body.addClass("loading");

  //get values
  //id
  var nama = $("#nama").val();
  var email = $("#email").val();

  if (kode == "") {
    kode = $("#kode").val();
  }

  // Send Email
  $.post(
    base_url + "activate_email.php",
    {
      nama: nama,
      email: email,
      kode: kode,
    },
    function (data, status) {
      console.log(data);
      if (data == "success") {
        Swal.fire({
          type: "info",
          title: "Sukses Kirim Email",
          text:
            "Silahkan cek email " +
            email +
            " untuk mengaktifkan ID (Email hanya berlaku selama 24 jam)",
        });
      } else if (data == "ERROR_FIELD_NULL") {
        // Remove CSS Class
        RemoveClass1();

        ErrorEmptyField1(email, data);
        $body.removeClass("loading");
      } else if (data == "DATA_NOT_FOUND") {
        Swal.fire({
          type: "error",
          title: "Email/ID Tidak Terdaftar",
          text:
            "Maaf, Email/ID kamu belum terdaftar. Silahkan daftar terlebih dahulu",
        });
      } else {
        Swal.fire({
          type: "warning",
          title: "Gagal Kirim Email",
          text: "Terjadi kesalahan! Silahkan coba kembali beberapa saat lagi",
        });
      }
      $body.removeClass("loading");
    }
  ).fail(function (xhr, status, error) {
    $body.removeClass("loading");

    Swal.fire({
      type: "error",
      title: status,
      text:
        "Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website",
    });
  });
}

function AddRecord() {
  $body = $("body");
  $body.addClass("loading");

  //get values
  //id
  var nama = $("#nama").val();
  var email = $("#email").val();
  var password = $("#password").val();
  var password2 = $("#confirm_password").val();
  var telepon = $("#telp").val();
  var kategori_member = $("input[name=kategori_member]:checked").val();

  if (kode == "") {
    kode = $("#kode").val();
  }

  // Add record
  $.post(
    base_url + "addMember.php",
    {
      nama: nama,
      email: email,
      telepon: telepon,
      password: password,
      password2: password2,
      kategori_member: kategori_member,
      kode: kode,
    },
    function (data, status) {
      console.log(data);
      // Validation
      if (data == "ERROR_FIELD_NULL") {
        // Remove CSS Class
        RemoveClass();

        ErrorEmptyField(nama, password, email, telepon, data);
        $body.removeClass("loading");
      } else if (data == "ERROR_EMAIL_EXIST") {
        // Remove CSS Class
        RemoveClass();

        ErrorEmailExist(data);
        $body.removeClass("loading");
      } else if (data == "ERROR_PASSWORD_FORMAT") {
        // Remove CSS Class
        RemoveClass();

        PasswordNotValid(data);
        $body.removeClass("loading");
      } else if (data == "ERROR_PASSWORD_NOT_MATCHING") {
        // Remove CSS Class
        RemoveClass();

        PasswordNotMatch(data);
        $body.removeClass("loading");
      } else if (data == "ERROR_EMAIL_FORMAT") {
        // Remove CSS Class
        RemoveClass();

        EmailNotValid(data);
        $body.removeClass("loading");
      } else if (data == "success") {
        Swal.fire({
          title: "Registrasi Sukses",
          text: "Sukses melakukan registrasi",
          type: "success",
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "OK",
        }).then(() => {
          window.location.href = 'membership/masuk'; // Redirect to login page
        });

        // Remove CSS Class
        // RemoveClass();

        // Verifikasi By Email
        // SendEmail();
        // document.location.reload();

        // Hapus removeClass kalau menggunakan verifikasi by email
        $body.removeClass("loading");
        // window.location = "https://i-mec.id/membership/masuk";
      } else {
        Swal.fire({
          type: "error",
          title: "Registrasi Gagal",
          text: "Gagal melakukan registrasi",
        });
        $body.removeClass("loading");
      }
    }
  ).fail(function (xhr, status, error) {
    $body.removeClass("loading");

    Swal.fire({
      type: "error",
      title: status,
      text:
        "Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website",
    });
  });
}

// ERROR VALIDATION
function ErrorEmptyField(nama, password, email, telepon, data) {
  if (data == "ERROR_FIELD_NULL") {
    if (password == "") {
      $("#password").addClass("invalid_active_float");
      $("#password").focus();
    }

    if (telepon == "") {
      $("#telp").addClass("invalid_active_float");
      $("#telp").focus();
    }

    if (email == "") {
      $("#email").addClass("invalid_active_float");
      $("#email").focus();
    }

    if (nama == "") {
      $("#nama").addClass("invalid_active_float");
      $("#nama").focus();
    }

    Swal.fire({
      type: "error",
      title: "Field Kosong",
      text: "Harap isi field yang kosong",
    });
  }
}

function ErrorEmptyField1(email, data) {
  if (data == "ERROR_FIELD_NULL") {
    if (email == "") {
      $("#email").addClass("invalid_active_float");
      $("#email").focus();
    }

    Swal.fire({
      type: "error",
      title: "Field Kosong",
      text: "Harap isi field yang kosong",
    });
  }
}

function ErrorEmptyField2(id_member, id_email, data) {
  if (data == "ERROR_FIELD_NULL") {
    if (id_member == "") {
      $("#id_forget").addClass("invalid_active_float");
      $("#id_forget").focus();
    }

    if (id_email == "") {
      $("#email_forget").addClass("invalid_active_float");
      $("#email_forget").focus();
    }

    Swal.fire({
      type: "error",
      title: "Field Kosong",
      text: "Harap isi field yang kosong",
    });
  }
}

function ErrorEmailExist(data) {
  if (data == "ERROR_EMAIL_EXIST") {
    $("#email").addClass("invalid_active_float");
    $("#email").focus();

    Swal.fire({
      type: "warning",
      title: "Email Terdaftar",
      text:
        "Email yang kamu pakai sudah terdaftar, silahkan gunakan email lain",
    });
  }
}

function PasswordNotMatch(data) {
  if (data == "ERROR_PASSWORD_NOT_MATCHING") {
    $("#confirm_password").addClass("invalid_active_float");
    $("#confirm_password").focus();
    $("#confirm_password").val("");

    Swal.fire({
      type: "error",
      title: "Password Tidak Cocok",
      text:
        "Confirm password kamu tidak cocok dengan password yang kamu masukkan, silahkan coba lagi",
    });
  }
}

function EmailNotValid(data) {
  if (data == "ERROR_EMAIL_FORMAT") {
    $("#email").addClass("invalid_active_float");
    $("#email").focus();

    Swal.fire({
      type: "error",
      title: "Format Email Tidak Cocok",
      text:
        "Gunakan format email yang benar seperti berikut example@example.com",
    });
  }
}

function PasswordNotValid(data) {
  if (data == "ERROR_PASSWORD_FORMAT") {
    $("#password").addClass("invalid_active_float");
    $("#password").focus();
    $("#confirm_password").val("");

    Swal.fire({
      type: "error",
      title: "Format Password Tidak Cocok",
      text: "Gunakan atau ikuti format password yang ada",
    });
  }
}

function RemoveClass() {
  $("#nama").removeClass("invalid_active_float");
  $("#password").removeClass("invalid_active_float");
  $("#confirm_password").removeClass("invalid_active_float");
  $("#email").removeClass("invalid_active_float");
  $("#telp").removeClass("invalid_active_float");
}

function RemoveClass1() {
  $("#email").removeClass("invalid_active_float");
}

function RemoveClass2() {
  $("#id_forget").removeClass("invalid_active_float");
}
