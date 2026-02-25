var base_url = "function/web/form/";

$("#genre_form").change(function () {
  var genre = $(this).val();

  if (genre == "") {
    Swal.fire({
      type: "warning",

      title: "Genre Tidak Dipilih",

      text: "Silahkan pilih genre yang tersedia untuk melanjutkan",
    });
  } else {
    $body = $("body");

    $body.addClass("loading");

    $.post(
      base_url + "change_form.php",
      {
        genre: genre,
      },
      function (data, status) {
        if (data == "error") {
          Swal.fire({
            type: "error",

            title: "Website Error",

            text:
              "Terjadi kesalahan pada website harap lakukan refresh atau hubungi admin",
          });
        } else {
          $("#tipe_formulir_form").html(data);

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
});

function loginFirst() {
  if (typeof window.triggerAlert !== 'undefined' && window.triggerAlert === true) {
    Swal.fire({
      type: "warning",
      title: "Login Required",
      text: "Silakan Login Untuk Mendaftar Ujian",
    }).then(() => {
        window.location.href = 'membership/masuk'; // Redirect to login page
    });
}
}

function ShowForm() {
  $body = $("body");

  $body.addClass("loading");

  $("#progressBar").text("");

  var form_type = $("#formulir_form").val();

  var form_genre = $("#genre_form").val();

  if (form_genre != "" && form_type != "") {
    if (form_type == "SGE" && (form_genre == "CL" || form_genre == "RP")) {
      $.post(
        "form_solo.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info",
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
    } else if (form_type == "TGE" && form_genre == "TH") {
      $.post(
        "form_theory.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info",
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
    } else if (form_type == "MDP" && form_genre == "DP") {
      $.post(
        "form_diploma.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info", 
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
    else if (
      form_type == "GRC" &&
      (form_genre == "CL" || form_genre == "RP")
    ) {
      $.post(
        "form_group.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info", 
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
    }else if (form_type == "DRM" && form_genre == "DR") {
  $.post(
    "form_drama.php",
        { 
         genre: form_genre,
 	},
      function (data, status) {
          $body.removeClass("loading");

          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
              type: "info",
              title: "Sesi Pendaftaran Telah Berakhir",
              html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color:#007bff;text-decoration:underline;">Jadwal Yang Tersedia</a>`
            }).then(() => {
              location.reload();
            });
          } else {
            $("#form-type").html(data);

	    $body.removeClass("loading");
          }
        }
      )
      .fail(function (xhr, status, error) {
        $body.removeClass("loading");
        Swal.fire({
          type: "error",
          title: status,
          text: "Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website",
        });
      });
    }


    else if (
      form_type == "SPC" &&
      (form_genre == "CL" || form_genre == "RP")
    ) {
      $.post(
        "form_certificate.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info", 
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
    } else if (form_type == "DCC" && form_genre == "CL") {
      $.post(
        "form_duetchoral.php",
        {
          genre: form_genre,
        },
        function (data, status) {
          $body.removeClass("loading");

          // Check for Date Registration
          if (data.trim() === "no_sessions") {
            $body.removeClass("loading");
            Swal.fire({
                type: "info", 
                title: "Sesi Pendaftaran Telah Berakhir",
                html: `Silakan Mendaftar Pada <a href="sertifikasi/jadwal" style="color: #007bff; text-decoration: underline;">Jadwal Yang Tersedia</a>`,
            }).then(() => {
                location.reload();
            });
          } else {
            $("#form-type").html(data);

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
  } else if ($("#genre_form").val() == "") {
    Swal.fire({
      type: "warning",

      title: "Genre Tidak Dipilih",

      text: "Silahkan pilih genre yang tersedia",
    });

    $body.removeClass("loading");
  } else {
    Swal.fire({
      type: "warning",

      title: "Tipe Formulir Tidak Dipilih",

      text: "Silahkan pilih tipe formulir yang tersedia",
    });

    $body.removeClass("loading");
  }
}

// ✅ Disable scroll restoration by browser
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}