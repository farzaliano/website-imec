var base_url = "function/web/yuk-jadi-member/";

function membership_choose(type) {
  $body = $("body");

  $body.addClass("loading");

  var type = type;

  $.post(
    base_url + "membership-type.php",
    {
      type: type,
    },
    function (data, status) {
      console.log(data);

      $("#membership-type").html(data);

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

  window.scrollTo(0, 0);
}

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
