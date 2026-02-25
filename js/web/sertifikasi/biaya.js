var base_url_biaya = "../function/web/sertifikasi/";

$(document).ready(function (e) {
  $("#cmbBiaya").change(function () {
    showBiaya(this.value);
  });
});

function showBiaya(Category) {
  $body = $("body");

  $body.addClass("loading");

  $.get(
    base_url_biaya + "load_biaya.php",

    {
      Category: Category,
    },

    function (data, status) {
      $(".imageBox").html(data);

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
