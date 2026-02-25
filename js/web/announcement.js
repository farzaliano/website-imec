$(document).ready(function () {
  if ($(".announcement").css("display") == "none") {
    $(".announcement").css("visible", "hidden");
  }

  // check sessionStorage
  var visited = sessionStorage.getItem("visited");

  if (visited == null) {

      $body = $("body");
      $(".announcement button").css("visible", "show");
      $body.addClass("showup1"); 

   }

    // set sessionStorage
    sessionStorage.setItem("visited", "true");

});

function removeClassAnnouncement() {
  $body.removeClass("showup1");

  $(".iklan button").css("visible", "show");
  $body.addClass("showup");

}
