$(document).ready(function () {
  if ($(".iklan").css("display") == "none") {
    $(".iklan").css("visible", "hidden");
  }

  var i = sessionStorage.getItem("counter");

  if (i === null) {
    i = 0;
  }

  i++;

  sessionStorage.setItem("counter", i);

  // How many times ads show up (3 times per click)
  if (i % 3 == 0) {
    $body = $("body");

    $(".iklan button").css("visible", "show");

    $body.addClass("showup");

    i = i-3;
    
    sessionStorage.setItem("counter", i);

    // sessionStorage.clear();
  }

  $(document).keyup(function (e) {
    $body = $("body");

    // Enter + Esc

    if (e.keyCode === 13 || e.keyCode === 27) {
      $body.removeClass("showup");
    }
  });
});

function removeClassAds() {
  $body.removeClass("showup");
}
