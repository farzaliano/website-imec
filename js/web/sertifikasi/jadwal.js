var calendar_load_url = "../function/web/sertifikasi/load-event-calendar.php";

var calendar_view_url = "../function/web/sertifikasi/view-event-calendar.php";

var calendar_category_url =
  "../function/web/sertifikasi/load-category-event-calendar.php";

function nl2br(str, is_xhtml) {
  if (typeof str === "undefined" || str === null) {
    return "";
  }

  var breakTag =
    is_xhtml || typeof is_xhtml === "undefined" ? "<br />" : "<br>";

  return (str + "").replace(
    /([^>\r\n]?)(\r\n|\n\r|\r|\n)/g,
    "$1" + breakTag + "$2"
  );
}

$(document).ready(function () {
  var selectedEvents = calendar_load_url;

  $("#cmbCategory").change(function () {
    selectedEvents1 =
      "../function/web/sertifikasi/load-event-calendar.php?filter=" +
      $("#cmbCategory").val();

    $("#calendar").fullCalendar("removeEventSource", selectedEvents);

    $("#calendar").fullCalendar("refetchEvents");

    $("#calendar").fullCalendar("addEventSource", selectedEvents1);

    selectedEvents = selectedEvents1;

    $body = $("body");

    $body.addClass("loading");

    $.get(
      calendar_category_url,
      {
        filter: $("#cmbCategory").val(),
      },
      function (data) {
        $("#description-calendar").html(data);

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
  });

  $("#cmbDate").change(function () {
    $body = $("body");

    $body.addClass("loading");

    $.get(
      calendar_category_url,
      {
        month: $("#cmbDate").val(),
      },
      function (data) {
        $("#description-calendar").html(data);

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
  });

  var calendar = $("#calendar").fullCalendar({
    themeSystem: "bootstrap4",

    handleWindowResize: true,

    editable: false,

    dayNamesShort: ["Su", "M", "T", "W", "T", "F", "S"],

    header: {
      left: "prev,next today",

      right: "title",
    },

    eventSources: [selectedEvents],

    eventRender: function (event, element) {
      var title = event.title;

      var splitString = title.split(" - ");

      if (splitString[0] == "Classical Exam") {
        element.css("background-color", "#994FE2");
      } else if (splitString[0] == "Rock and Pop Exam") {
        element.css("background-color", "#81D742");
      } else if (splitString[0] == "Theory Exam") {
        element.css("background-color", "#DD9E40");
      } else if (splitString[0] == "Diploma") {
        element.css("background-color", "#F9FF47");
      } else {
        element.css("background-color", "#337EBF");
      }
    },

    eventClick: function (event) {
      var id = event.id;

      $body = $("body");

      $body.addClass("loading");

      $.post(
        calendar_view_url,

        {
          id: id,
        },

        function (data, status) {
          var event = JSON.parse(data);

          // Assing existing values to the modal popup fields

          $("#view_event_title").text(event.title);

          $("#view_event_session").text(event.session);

          $("#view_event_start_date").text(event.start_event_date);

          $("#view_event_end_date").text(event.end_event_date);

          $("#view_event_description").text(event.event_info);
          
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

      //  Open modal popup

      $("#view_modal_jadwal").modal("show");
    },
  });
});
