//Responsive Image Map

$(document).ready(function (e) {
  $("img[usemap]").rwdImageMaps();

  $("a").on("click", function (event) {
    if (this.hash !== "") {
      event.preventDefault();

      // Store hash

      var hash = this.hash;

      $("html, body").animate(
        {
          scrollTop: $(hash).offset().top,
        },
        1000,
        function () {
          window.location.hash = hash;
        }
      );
    }
  });

  // $("#cmbGrade").change(function() {

  //   	readRecordSyllabus(this.value);

  //  });
});

$(".flex-instrument .box .overlay-image-box").click(function () {
  $(".flex-instrument .box .overlay-image-box").css("opacity", "1");

  $(this).css("opacity", "0");
});

var base_url_tipesertifikasi = "../function/web/sertifikasi/";

// Read records nav menu

function readRecordInstrument(id) {
  $(".grades").css("visibility", "hidden");

  $body = $("body");

  $body.addClass("loading");

  $.post(
    "",

    {
      id: id,
    },

    function (data, status) {
      $("body").html(data);

      $(".genreBox").removeClass("active_genre");

      $(".genreBox#" + id).addClass("active_genre");

      $body.removeClass("loading");

      $("#instrument_text").css("display", "block");

      $("#instrument-text").css("display", "block");

      $("#instrument-genre-text").text($("#" + id).text());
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

// Read records nav menu

function readRecordGrades(id_genre, id_instrument) {
  $(".grades").css("visibility", "visible");

  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url_tipesertifikasi + "grades.php",

    {
      id_g: id_genre,

      id_i: id_instrument,
    },

    function (data, status) {
      $("#grade-display-desktop #imageBox div").html(data);

      $("#grade-display-phone .imageBox a div").html(data);

      $("#grade-display-phone .imageBox #Grade-Exam div").html(data);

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

function readRecordSyllabus(id_grade) {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url_tipesertifikasi + "syllabus.php",

    {
      id_gr: id_grade,
    },

    function (data, status) {
      $body.removeClass("loading");

      location.href = "syllabus";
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
