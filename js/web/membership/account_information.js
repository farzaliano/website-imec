var base_url = "../function/membership/";

var btns = document.getElementsByClassName("menu");

btns[0].className += " active_navbar";

for (var i = 0; i < btns.length; i++) {
  btns[i].addEventListener("click", function () {
    var current = document.getElementsByClassName("active_navbar");

    if (current.length > 0) {
      current[0].className = current[0].className.replace(" active_navbar", "");
    }

    this.className += " active_navbar";
  });
}

function show_schedule() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "schedule_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_reward() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "reward_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_edit() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "edit_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_voucher() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "voucher_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_exam_result() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "exam_result_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_exam_reports() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "exam_reports_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function modal_exam_report(id, date) {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "exam_reports_member_modal.php",
    {
      id: id,
    },
    function (data, status) {
      $("#myModalLabel").text("Informasi Exam Report  - " + date);

      $("#report_info").text(data);

      //  Open modal popup

      $("#view_modal_applicant").modal("hide");

      $("#view_modal").modal("show");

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

function show_exam_schedule() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "exam_schedule_member.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_appointment_details() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "appointment_details.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_tambah_kandidat() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "readRecordKandidat.php", {}, function (data, status) {
    $("#data_menu").html(data);

    $body.removeClass("loading");
  })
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

function show_lihat_kandidat() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "readRecordKandidatApplicant.php",
    {},
    function (data, status) {
      $("#data_menu").html(data);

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
