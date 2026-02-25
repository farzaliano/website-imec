var base_url = "function/web/upload-page/";

$("#upload_file").change(function () {
  var i = $(this).next("label").clone();

  if (document.getElementById("upload_file").files.length != 0) {
    var file = $("#upload_file")[0].files[0].name;

    $(this).next("label").text(file);

    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  } else {
    $(this).next("label").text("Upload File");

    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  }
});

function AddRecord() {
  $body = $("body");

  $body.addClass("loading");

  var upload_date = $("#upload_date").val();

  var tipe_upload = $("#tipe_upload").val();

  var nama = $("#nama").val();

  var informasi = $("#informasi").val();

  var fd = new FormData();

  var files = $("#upload_file")[0].files[0];

  fd.append("file", files);

  fd.append("nama", nama);

  fd.append("tipe", tipe_upload);

  if (nama == "") {
    Swal.fire({
      type: "error",

      title: "Field Nama Kosong",

      text: "Silahkan masukkan nama lengkap kamu, agar mudah untuk diproses",
    });

    $body.removeClass("loading");

    $("#nama").focus();
  } else if (informasi == "") {
    Swal.fire({
      type: "error",

      title: "Field Informasi Kosong",

      text: "Silahkan masukkan informasi mengenai file yang akan diupload",
    });

    $body.removeClass("loading");

    $("#informasi").focus();
  } else if (tipe_upload == "") {
    Swal.fire({
      type: "error",

      title: "Field Tipe File Kosong",

      text: "Silahkan pilih tipe file yang ingin diupload",
    });

    $body.removeClass("loading");
  } else {
    $.ajax({
      xhr: function () {
        var xhr = new window.XMLHttpRequest();

        xhr.upload.addEventListener("progress", function (e) {
          if (e.lengthComputable) {
            var percent = Math.round((e.loaded / e.total) * 100);

            $("#progressBar").text(percent + "%");
          }
        });

        return xhr;
      },

      url: "upload_file_upload_page.php",

      type: "post",

      data: fd,

      contentType: false,

      processData: false,

      success: function (response) {
        console.log("response " + response);

        if (response == "no_file") {
          Swal.fire({
            type: "warning",

            title: "Tidak Ada File",

            text: "Silahkan upload file terlebih dahulu",
          });

          $body.removeClass("loading");
        } else if (response == "format_failed") {
          Swal.fire({
            type: "warning",

            title: "Format File Error",

            text:
              "Format file yang diperbolehkan adalah sebagai berikut : pdf, docx, doc, jpeg, jpg, png, xlsx, xls, dan gif",
          });

          $body.removeClass("loading");
        } else if (response == "failed") {
          Swal.fire({
            type: "error",

            title: "Upload File Gagal",

            text:
              "Terjadi kesalahan silahkan refresh halaman, kemudian coba kembali",
          });

          $body.removeClass("loading");
        } else {
          var file_name = response.replace(/\s+/g, "");

          var upload_file = file_name;

          $.post(
            base_url + "add-upload-page.php",
            {
              upload_date: upload_date,

              tipe_upload: tipe_upload,

              nama: nama,

              informasi: informasi,

              upload_file: upload_file,
            },
            function (data, status) {
              console.log("data " + data);

              if (data == "success") {
                Swal.fire({
                  type: "success",

                  title: "Upload Sukses",

                  text: "Sukses melakukan upload file",

                  confirmButtonColor: "#3085d6",

                  cancelButtonColor: "#d33",

                  confirmButtonText: "OK",
                }).then((result) => {
                  window.scrollTo(0, 0);

                  document.getElementById("unggahForm").reset();

                  document.location.reload();
                });

                $body.removeClass("loading");
              } else {
                Swal.fire({
                  type: "error",

                  title: "Upload Gagal",

                  text: "Gagal melakukan upload file",
                });

                unlink_file("upload_file/upload_page/", file_name);

                $body.removeClass("loading");
              }
            }
          );
        }
      },
    });
  }
}

function unlink_file(path, file_name) {
  $.post(
    "unlink_file.php",
    {
      path: path,

      file_name: file_name,
    },
    function (data, status) {}
  );
}

function readURL(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();

    reader.onload = function (e) {
      $("#img").attr("src", e.target.result);
    };

    reader.readAsDataURL(input.files[0]);
  }
}
