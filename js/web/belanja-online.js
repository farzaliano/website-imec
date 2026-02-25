var base_url = "../function/web/belanja-online/";

function sendEmail() {
  $body = $("body");

  $body.addClass("loading");

  var name = $("#name").val();

  var email = $("#email").val();

  var phone_number = $("#phone_number").val();

  var date = $("#register_date").val();

  var cart_id = $("#cart_id").val();

  $.post(
    base_url + "notifikasi_email.php",
    {
      name: name,

      email: email,

      phone_number: phone_number,

      date: date,

      cart_id: cart_id,
    },
    function (data) {
      if (data == "success") {
        $body.removeClass("loading");
      }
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

function updateCart(id, val) {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "updateCart.php",
    {
      id: id,

      val: val,
    },
    function (data) {
      if (data == "success") {
        Swal.fire({
          type: "success",

          title: "Sukses Mengubah Item",

          text: "Sukses mengubah item dari keranjang belanja kamu",

          showConfirmButton: false,

          timer: 2000,
        });

        $("#informasi").modal("hide");

        ReadCart();

        countCart();
      } else {
        Swal.fire({
          type: "error",

          title: "Gagal Mengubah Item",

          text: "Gagal mengubah item dari keranjang belanja kamu",

          showConfirmButton: false,

          timer: 2000,
        });

        ReadCart();
      }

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

function deleteCart(id) {
  Swal.fire({
    title: "Konfirmasi Hapus Item",

    text: "Apakah kamu yakin ingin menghapus item dari keranjang belanja?",

    type: "warning",

    showCancelButton: true,

    confirmButtonText: "Delete",
  }).then((result) => {
    if (result.value) {
      $body = $("body");

      $body.addClass("loading");

      $.post(
        base_url + "deleteCart.php",
        {
          id: id,
        },
        function (data) {
          if (data == "success") {
            Swal.fire({
              type: "success",

              title: "Sukses Menghapus Item",

              text: "Sukses menghapus item dari keranjang belanja kamu",

              showConfirmButton: false,

              timer: 2000,
            });

            $("#informasi").modal("hide");

            ReadCart();

            countCart();
          } else {
            Swal.fire({
              type: "error",

              title: "Gagal Menghapus Item",

              text: "Gagal menghapus item dari keranjang belanja anda kamu",

              showConfirmButton: false,

              timer: 2000,
            });

            ReadCart();
          }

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
  });
}

function ReadCart() {
  $body = $("body");

  $body.addClass("loading");

  $.post(base_url + "readRecordCart.php", {}, function (data) {
    $("#cart-record").html(data);

    $body.removeClass("loading");
  })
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

function InsertCart() {
  Swal.fire({
    title: "Konfirmasi Pemesanan",

    text: "Kamu sudah yakin dengan pesanan kamu?",

    type: "question",

    showCancelButton: true,

    confirmButtonText: "Iya, Lanjutkan",
  }).then((result) => {
    if (result.value) {
      $body = $("body");

      $body.addClass("loading");

      $.post(base_url + "countDetail.php", {}, function (data) {
        var count = data;

        var name = $("#name").val();

        var email = $("#email").val();

        var phone_number = $("#phone_number").val();

        var address = $("#address").val();

        var postcode = $("#postcode").val();

        var date = $("#register_date").val();

        var arrid_detail = [];

        var arrqty_detail = [];

        for (var i = 1; i <= count; i++) {
          arrid_detail.push($("#id" + i).val());

          arrqty_detail.push($("#qty" + i).val());
        }

        $.post(
          base_url + "insertCart.php",
          {
            name: name,

            email: email,

            phone_number: phone_number,

            address: address,

            postcode: postcode,

            date: date,

            arrid_detail: arrid_detail,

            arrqty_detail: arrqty_detail,

            count: count,
          },
          function (data) {
            if (data == "ERROR_FIELD_NULL") {
              // Remove CSS Class

              RemoveClass("");

              ErrorEmptyField(
                name,
                email,
                phone_number,
                address,
                postcode,
                data
              );

              $body.removeClass("loading");
            } else if (data == "ERROR_EMAIL_FORMAT") {
              // Remove CSS Class

              RemoveClass();

              EmailNotValid(data);

              $body.removeClass("loading");
            } else if (data == "EMPTY_CART") {
              Swal.fire({
                type: "info",

                title: "Keranjang Belanja Kosong",

                text:
                  "Keranjang belanja kamu masih kosong, silahkan tambahkan beberapa item untuk melanjutkan ke proses berikutnya",
              });

              $body.removeClass("loading");
            } else if (data == "success") {
              Swal.fire({
                type: "success",

                title: "Pesanan Sukses",

                text:
                  "Sukses mengirimkan pesanan kepada pihak I-MEC. Terima kasih telah melakukan pesanan disini",
              });

              sendEmail();

              ReadCart();

              // Remove CSS Class

              RemoveClass();

              ClearData();

              $("#cart").modal("hide");

              $("#cart-button").html(
                '<i class="fa fa-shopping-cart mx-2"></i> Keranjang Belanja ( 0 barang )'
              );
            } else if (data == "failed") {
              Swal.fire({
                type: "error",

                title: "Pesanan Gagal",

                text:
                  "Terjadi kesalahan ketika mengirimkan pesan kepada pihak I-MEC, harap ulangi kembali beberapa saat lagi",
              });

              $body.removeClass("loading");
            }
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
      })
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
  });
}

function countCart() {
  $.post(base_url + "countCart.php", {}, function (data) {
    $("#cart-button").html(data);
  })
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

function addToCart() {
  $body = $("body");

  $body.addClass("loading");

  var id = $("#item_id").val();

  var qty = $("#qty").val();

  var potongan = $("#potongan").val();

  var price = $("#price").val();

  $.post(
    base_url + "addRecordCart.php",
    {
      id: id,

      qty: qty,

      potongan: potongan,

      price: price,
    },
    function (data) {
      if (data == "success") {
        Swal.fire({
          type: "success",

          title: "Item Sudah Ditambahkan",

          text: "Sukses menambahkan item ke keranjang belanja",

          showConfirmButton: false,

          timer: 2000,
        });

        $("#informasi").modal("hide");

        ReadCart();

        countCart();
      } else if (data == "wrong input") {
        Swal.fire({
          type: "warning",

          title: "Jumlah Item Tidak Valid",

          text:
            "Gagal menambahkan item ke keranjang belanja, harap masukkan quantity item > 0",
        });
      } else {
        Swal.fire({
          type: "error",

          title: "Item Gagal Ditambahkan",

          text: "Gagal menambahkan item ke keranjang belanja",

          showConfirmButton: false,

          timer: 2000,
        });
      }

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

function pesan_sekarang_modal_info() {
  $body = $("body");

  $body.addClass("loading");

  var id = $("#item_id").val();

  var qty = $("#qty").val();

  var potongan = $("#potongan").val();

  var price = $("#price").val();

  $.post(
    base_url + "addRecordCart.php",
    {
      id: id,

      qty: qty,

      potongan: potongan,

      price: price,
    },
    function (data) {
      if (data == "success") {
        $("#informasi").modal("hide");

        $("#informasi").on("hidden.bs.modal", function () {
          $("#cart").modal("show");
        });

        ReadCart();

        countCart();
      } else if (data == "wrong input") {
        Swal.fire({
          type: "warning",

          title: "Jumlah Item Tidak Valid",

          text:
            "Gagal menambahkan item ke keranjang belanja, harap masukkan quantity item > 0",
        });
      } else {
        Swal.fire({
          type: "error",

          title: "Item Gagal Ditambahkan",

          text: "Gagal menambahkan item ke keranjang belanja",
        });
      }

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

function load_modal_info(id) {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-modal-info.php",
    {
      id: id,
    },
    function (data) {
      $("#load-info").html(data);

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

// Buku Ujian

function load_produk_buku_ujian() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-produk-buku-ujian.php",
    {
      idg: $("#cmbGenre").val(),

      idi: $("#cmbInstrument").val(),

      searchText: $("#searchText").val(),
    },
    function (data) {
      $("#list-product").html(data);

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

// Buku Suplemen Ujian

function load_produk_buku_suplemen_ujian() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-produk-buku-suplemen-ujian.php",
    {
      idg: $("#cmbGenre_suplemen_ujian").val(),

      searchText: $("#searchText").val(),
    },
    function (data) {
      $("#list-product").html(data);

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

// Buku lainnya

function load_produk_buku_lainnya() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-produk-buku-lainnya.php",
    {
      idg: $("#cmbInstrument_buku_lainnya").val(),

      searchText: $("#searchText").val(),
    },
    function (data) {
      $("#list-product").html(data);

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

// Alat Musik

function load_produk_alat_dan_musik() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-produk-alat-dan-musik.php",
    {
      searchText: $("#searchText").val(),
    },
    function (data) {
      $("#list-product").html(data);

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

// Alat Musik

function load_produk_suvenir() {
  $body = $("body");

  $body.addClass("loading");

  $.post(
    base_url + "load-produk-suvenir.php",
    {
      searchText: $("#searchText").val(),
    },
    function (data) {
      $("#list-product").html(data);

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

$(document).ready(function () {
  var thumb = document.getElementsByClassName("thumb-img");

  for (var i = 0; i < thumb.length; i++) {
    thumb[i].addEventListener("click", function () {
      var current = document.getElementsByClassName("active_thumb");

      if (current.length > 0) {
        current[0].className = current[0].className.replace(
          " active_thumb",
          ""
        );
      }

      this.className += " active_thumb";
    });
  }

  $(".thumb a .thumb-img").click(function (e) {
    e.preventDefault();

    $(this).addClass("active_thumb");

    $(".imgBox img").attr("src", $(this).attr("src"));
  });

  $(".thumb a .thumb-img").mouseover(function (e) {
    e.preventDefault();

    $(".imgBox img").attr("src", $(this).attr("src"));
  });

  $("#cmbInstrument_buku_lainnya").change(function (e) {
    e.preventDefault();

    $body = $("body");

    $body.addClass("loading");

    // Buku lainnya

    load_produk_buku_lainnya();
  });

  $("#cmbGenre_suplemen_ujian").change(function (e) {
    e.preventDefault();

    $body = $("body");

    $body.addClass("loading");

    // Buku Supplemen Ujian

    load_produk_buku_suplemen_ujian();
  });

  $("#cmbGenre").change(function (e) {
    e.preventDefault();

    $body = $("body");

    $body.addClass("loading");

    if ($("#cmbGenre").val() == "") {
      $("#cmbInstrument").val("");
    }

    $.post(
      base_url + "load-instrument.php",
      {
        id: $("#cmbGenre").val(),
      },
      function (data) {
        $("#cmbInstrument").html(data);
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

    // Buku Ujian

    load_produk_buku_ujian();
  });

  $("#cmbInstrument").change(function (e) {
    e.preventDefault();

    $body = $("body");

    $body.addClass("loading");

    load_produk_buku_ujian();
  });
});

// ERROR VALIDATION

function ErrorEmptyField(nama, email, phone, alamat, kodepos, data) {
  if (nama == "") {
    $("#name").addClass("errorValidation");

    $("#name").focus();
  }

  if (email == "") {
    $("#email").addClass("errorValidation");

    $("#email").focus();
  }

  if (phone == "") {
    $("#phone_number").addClass("errorValidation");

    $("#phone_number").focus();
  }

  if (alamat == "") {
    $("#address").addClass("errorValidation");

    $("#address").focus();
  }

  if (kodepos == "") {
    $("#postcode").addClass("errorValidation");

    $("#postcode").focus();
  }

  Swal.fire({
    type: "error",

    title: "Field Kosong",

    text: "Harap isi field yang kosong",
  });
}

function EmailNotValid(data) {
  if (data == "ERROR_EMAIL_FORMAT") {
    $("#email").addClass("errorValidation");

    $("#email").focus();

    Swal.fire({
      type: "error",

      title: "Format Email Tidak Cocok",

      text:
        "Gunakan format email yang benar seperti berikut example@example.com",
    });
  }
}

function RemoveClass() {
  $("#name").removeClass("errorValidation");

  $("#email").removeClass("errorValidation");

  $("#phone_number").removeClass("errorValidation");

  $("#address").removeClass("errorValidation");

  $("#postcode").removeClass("errorValidation");
}

function ClearData() {
  $("#name").val("");

  $("#email").val("");

  $("#phone_number").val("");

  $("#address").val("");

  $("#postcode").val("");
}
