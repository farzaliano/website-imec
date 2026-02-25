var base_url = "../function/web/program-pelatihan/";

function check() {
  if (
    $("#cmbGenre").length &&
    $("#cmbInstrument").length &&
    $("#cmbGrade").length
  ) {
    if ($("#cmbInstrument").val() == "") {
      Swal.fire({
        type: "warning",

        title: "Instrumen Tidak Dipilih",

        text: "Silahkan pilih instrument yang tersedia",
      });
    } else if ($("#cmbGrade").val() == "") {
      Swal.fire({
        type: "warning",

        title: "Grade Tidak Dipilih",

        text: "Silahkan pilih grade/level yang tersedia",
      });
    } else if ($("#cmbInstrument").val() != "" && $("#cmbGrade").val() != "") {
      var genre = $("#cmbGenre").val();

      var instrument = $("#cmbInstrument").val();

      var grade = $("#cmbGrade").val();

      $("#genre").val(genre);

      $("#instrument1").val(instrument);

      $("#grade1").val(grade);

      $("#layanan").hide();

      $("#kelas-khusus").show();

      $("#add_modal").modal("show");
    }
  } else if ($("#cmbLayanan").length) {
    if ($("#cmbLayanan").val() == "") {
      Swal.fire({
        type: "warning",

        title: "Layanan Tidak Dipilih",

        text: "Silahkan pilih layanan yang tersedia",
      });
    } else if ($("#cmbLayanan").val() != "") {
      var layanan = $("#cmbLayanan").val();

      $("#kelas-khusus").hide();

      $("#layanan1").val(layanan);

      $("#layanan").show();

      $("#add_modal").modal("show");
    }
  } else {
    $("#layanan").hide();

    $("#kelas-khusus").hide();
  }
}

// Send Email

function SendEmail() {
  $body = $("body");

  $body.addClass("loading");

  //get values

  var genre = $("#genre").val();

  var instrument = $("#instrument1").val();

  var grade = $("#grade1").val();

  var layanan = $("#layanan1").val();

  var id = $("#Kategori").val();

  var nama = $("#name").val();

  var email = $("#email").val();

  var telp = $("#phone_number").val();

  var date = $("#register_date").val();

  // Send Email

  $.post(
    base_url + "notifikasi_email_program_pelatihan.php",
    {
      genre: genre,

      instrument: instrument,

      grade: grade,

      layanan: layanan,

      id: id,

      nama: nama,

      email: email,

      telp: telp,

      date: date,
    },
    function (data, status) {
      if (data == "success") {
        Swal.fire({
          type: "success",

          title: "Registrasi Sukses",

          text: "Sukses melakukan registrasi, Terima kasih",
        });
      } else {
        Swal.fire({
          type: "error",

          title: "Registrasi Gagal",

          text: "Gagal melakukan registrasi, Silahkan coba kembali",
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

function AddRecord() {
  var genre = $("#genre").val();

  var instrument = $("#instrument1").val();

  var grade = $("#grade1").val();

  var layanan = $("#layanan1").val();

  var id = $("#Kategori_id").val();

  var nama = $("#name").val();

  var email = $("#email").val();

  var telp = $("#phone_number").val();

  var date = $("#register_date").val();

  $body = $("body");

  $body.addClass("loading");

  if (
    $("#cmbGenre").length &&
    $("#cmbInstrument").length &&
    $("#cmbGrade").length
  ) {
    $.post(
      base_url + "addForm.php",
      {
        id: id,

        nama: nama,

        email: email,

        telp: telp,

        date: date,

        genre: genre,

        instrument: instrument,

        grade: grade,
      },
      function (data) {
        if (data == "ERROR_FIELD_NULL") {
          // Remove CSS Class

          RemoveClass("");

          ErrorEmptyField(nama, email, telp, data);

          $body.removeClass("loading");
        } else if (data == "ERROR_EMAIL_FORMAT") {
          // Remove CSS Class

          RemoveClass();

          EmailNotValid(data);

          $body.removeClass("loading");
        } else if (data == "success") {
          SendEmail();

          // alert("Sukses registrasi, harap tunggu untuk informasi selanjutnya.");

          // Validation Success

          // close the pop up

          $("#add_modal").modal("hide");

          // Remove CSS Class

          RemoveClass();

          document.getElementById("modalForm").reset();
        } else if (data == "failed") {
          Swal.fire({
            type: "error",

            title: "Registrasi Gagal",

            text:
              "Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.",
          });

          $body.removeClass("loading");
        } else {
          Swal.fire({
            type: "error",

            title: "Registrasi Gagal",

            text:
              "Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.",
          });

          $body.removeClass("loading");
        }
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
  } else if ($("#cmbLayanan").length) {
    $.post(
      base_url + "addForm.php",
      {
        id: id,

        nama: nama,

        email: email,

        telp: telp,

        date: date,

        layanan: layanan,
      },
      function (data) {
        if (data == "ERROR_FIELD_NULL") {
          // Remove CSS Class

          RemoveClass("");

          ErrorEmptyField(nama, email, telp, data);

          $body.removeClass("loading");
        } else if (data == "ERROR_EMAIL_FORMAT") {
          // Remove CSS Class

          RemoveClass();

          EmailNotValid(data);

          $body.removeClass("loading");
        } else if (data == "success") {
          SendEmail();

          // alert("Sukses registrasi, harap tunggu untuk informasi selanjutnya.");

          // Validation Success

          // close the pop up

          $("#add_modal").modal("hide");

          // Remove CSS Class

          RemoveClass();

          document.getElementById("modalForm").reset();
        } else if (data == "failed") {
          Swal.fire({
            type: "error",

            title: "Registrasi Gagal",

            text:
              "Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.",
          });

          $body.removeClass("loading");
        }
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
  } else {
    $.post(
      base_url + "addForm.php",
      {
        id: id,

        nama: nama,

        email: email,

        telp: telp,

        date: date,
      },
      function (data) {
        if (data == "ERROR_FIELD_NULL") {
          // Remove CSS Class

          RemoveClass("");

          ErrorEmptyField(nama, email, telp, data);

          $body.removeClass("loading");
        } else if (data == "ERROR_EMAIL_FORMAT") {
          // Remove CSS Class

          RemoveClass();

          EmailNotValid(data);

          $body.removeClass("loading");
        } else if (data == "success") {
          SendEmail();

          // alert("Sukses registrasi, harap tunggu untuk informasi selanjutnya.");

          // Validation Success

          // close the pop up

          $("#add_modal").modal("hide");

          // Remove CSS Class

          RemoveClass();

          document.getElementById("modalForm").reset();
        } else if (data == "failed") {
          Swal.fire({
            type: "error",

            title: "Registrasi Gagal",

            text:
              "Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.",
          });

          $body.removeClass("loading");
        }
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
}

// ERROR VALIDATION

function ErrorEmptyField(nama, email, phone, data) {
  if (nama == "") {
    $("#name").addClass("errorValidation");

    $("#name").focus();
  }

  if (email == "") {
    $("#email").addClass("errorValidation");

    $("#email").focus();
  }

  if (phone == "") {
    $("#phone_number").addClass("errorValidation");

    $("#phone_number").focus();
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

  $("#phone_number").removeClass("errorValidation");
}
