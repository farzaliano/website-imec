var base_url = "../function/web/sertifikasi/";

$(document).ready(function (e) {
  $("#cmbLokasi").change(function () {
    showData($("#cmbLokasi").val());
  });
});

function showData(province) {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "lokasi-data.php",
    {
      province: province,
    },

    function (data, status) {
      $(".detail-info").html(data);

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

$("path, circle").hover(function (e) {
  $("#info-box").css("display", "block");

  $("#info-box").html($(this).data("info"));
});

$("path, circle").mouseleave(function (e) {
  $("#info-box").css("display", "none");
});

$(window).resize(function () {
  if ($(window).width() <= 800) {
    $(document)
      .mousemove(function (e) {
        $("#info-box").css("top", e.pageY - $("#info-box").height() - 30);

        $("#info-box").css("left", e.pageX - $("#info-box").width() - 50);
      })
      .mouseover();
  } else if ($(window).width() <= 1000) {
    $(document)
      .mousemove(function (e) {
        $("#info-box").css("top", e.pageY - $("#info-box").height() - 30);

        $("#info-box").css("left", e.pageX - $("#info-box").width() - 250);
      })
      .mouseover();
  } else {
    $(document)
      .mousemove(function (e) {
        $("#info-box").css("top", e.pageY - $("#info-box").height() - 30);

        $("#info-box").css("left", e.pageX - $("#info-box").width() - 350);
      })
      .mouseover();
  }
});

$(document)
  .mousemove(function (e) {
    $("#info-box").css("top", e.pageY - $("#info-box").height() - 30);

    $("#info-box").css("left", e.pageX - $("#info-box").width() - 350);
  })
  .mouseover();

var ios = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

if (ios) {
  $("a").on("click touchend", function () {
    var link = $(this).attr("href");

    window.open(link, "_blank");

    return false;
  });
}
