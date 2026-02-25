var base_url = "function/web/contact-us/";

// Send Email

function SendEmail() {
  $body = $("body");

  $body.addClass("loading");

  //get values

  //id

  var nama = $("#name").val();

  var email = $("#email").val();

  var pesan = $("#message").val();

  var phone = $("#phone").val();

  // Send Email

  $.post(
    base_url + "send_message.php",
    {
      nama: nama,

      email: email,

      pesan: pesan,

      phone: phone,
    },
    function (data, status) {
      if (data == "ERROR_FIELD_NULL") {
        // Remove CSS Class

        RemoveClass("");

        ErrorEmptyField(nama, email, pesan, phone, data);
      } else if (data == "ERROR_EMAIL_FORMAT") {
        // Remove CSS Class

        RemoveClass();

        EmailNotValid(data);
      } else if (data == "success") {
        Swal.fire({
          type: "success",

          title: "Sukses Mengirim Pesan",

          text: "Sukses mengirimkan pesan kepada pihak I-MEC, Terima kasih",
        });

        // Remove CSS Class

        RemoveClass();

        document.getElementById("modalForm").reset();
      } else if (data == "failed") {
        Swal.fire({
          type: "error",

          title: "Gagal Mengirim Pesan",

          text:
            "Gagal mengirimkan pesan kepada pihak I-MEC, Silahkan coba kembali",
        });
      }

      $body.removeClass("loading");
    }
  )
  .fail(function (xhr, status, error) {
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

function ErrorEmptyField(nama, email, pesan, phone, data) {
  if (nama == "") {
    $("#name").addClass("errorValidation");

    $("#name").focus();
  }

  if (email == "") {
    $("#email").addClass("errorValidation");

    $("#email").focus();
  }

  if (pesan == "") {
    $("#message").addClass("errorValidation");

    $("#message").focus();
  }

  if (phone == "") {
    $("#phone").addClass("errorValidation");

    $("#phone").focus();
  }

  Swal.fire({
    type: "error",

    title: "Field Kosong",

    text: "Harap isi field yang kosong",
  });
}

function EmailNotValid(data) {
  if (data == "ERROR_EMAIL_FORMAT") {
    $("#email").addClass("errorValidation");

    $("#email").focus();

    Swal.fire({
      type: "error",

      title: "Format Email Tidak Cocok",

      text:
        "Gunakan format email yang benar seperti berikut example@example.com",
    });
  }
}

function RemoveClass() {
  $("#name").removeClass("errorValidation");

  $("#email").removeClass("errorValidation");

  $("#message").removeClass("errorValidation");

  $("#phone").removeClass("errorValidation");
}
