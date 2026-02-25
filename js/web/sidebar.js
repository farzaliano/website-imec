var state = true;

// Menentukan letak posisi top sesuai dengan posisi dari button show-sidebar ditambah dengan 50px;

var top_sidebar = parseInt($(".show-sidebar").css("top")) + 50;

// Fungsi click untuk button navbar Bootstrap 4

$("#navbarMenuToggler").on("click", function () {
  // Untuk show navbar menu

  $("#navbarIMEC").collapse("show");

  // Untuk hide side menu

  $("#toggle svg").removeClass("fa-chevron-up");

  $("#toggle svg").addClass("fa-chevron-down");

  $(".sidebar").css("top", "-1500px");
});

// Fungsi click untuk button sidemenu dan navbar Bootstrap 4

$(".nav-item").on("click", function () {
  // Untuk hide side menu

  $("#toggle svg").removeClass("fa-chevron-up");

  $("#toggle svg").addClass("fa-chevron-down");

  $(".sidebar").css("top", "-1500px");

  state = true;
});

// Toggle click atau fungsi click untuk show-sidebar button

$("#toggle").on("click", function () {
  // Kondisi untuk menutup atau membuka sidebar

  $(".sidebar").css("top", state ? top_sidebar + "px" : "-1500px");

  // Untuk hide navbar menu

  $("#navbarIMEC").collapse("hide");

  // Melakukan pengecekkan toggle jika true atau sidebar menu terbuka, maka ganti ikon

  if (state) {
    $("#toggle svg").removeClass("fa-chevron-down");

    $("#toggle svg").addClass("fa-chevron-up");
  }

  // Melakukan pengecekkan toggle jika false atau sidebar menu tertutup, maka ganti ikon

  if (!state) {
    $("#toggle svg").removeClass("fa-chevron-up");

    $("#toggle svg").addClass("fa-chevron-down");
  }

  // Mengganti status dari state agar berfungsi sebagai toggle button

  state = !state;
});

// Melakukan pengecekkan ketika windows diresize dan width lebih dari 724px

$(window).resize(function () {
  top_sidebar = parseInt($(".show-sidebar").css("top")) + 50;

  if ($(window).width() > 724) {
    $(".sidebar").css("top", "50px");

    $("#toggle svg").removeClass("fa-chevron-down");

    $("#toggle svg").addClass("fa-chevron-up");

    state = false;
  }

  if ($(window).width() < 725) {
    if (!state) {
      $(".sidebar").css("top", top_sidebar + "px");

      $("#toggle svg").removeClass("fa-chevron-down");

      $("#toggle svg").addClass("fa-chevron-up");

      state = true;
    }
  }
});

// Melakukan pengecekkan ketika windows diresize dan width kurang dari 724px

$(".content").click(function () {
  if ($(window).width() < 725) {
    if (!state) {
      $(".sidebar").css("top", top_sidebar + "px");

      $("#toggle svg").removeClass("fa-chevron-up");

      $("#toggle svg").addClass("fa-chevron-down");

      state = true;
    }
  }
});
