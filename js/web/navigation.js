$(function () {
  $("nav div ul .nav-bs").on("click", function () {
    $(this).parent().find("li.active").removeClass("active");
    $(this).addClass("active");
  });
});
