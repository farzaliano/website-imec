var max_form = 4;

var btnIdxAdd = 0;

var idArray = [];

var base_url = "function/web/form/";

var counterJumlahCalon = 0;

var index = [];

index.push(0);

index.push(1);

var form_choose = "";

var admin_fee = $("#admin_fee").val();

$( document ).ready(function() {
  
    if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
    {
      $("#grade_and_price_duet").css("display","none");
      $("#grade_and_price_duet_digital").css("display","block");
      $("#grade_and_price_choral").css("display","none");
      $("#grade_and_price_choral_digital").css("display","block");
    }
    else
    {
      $("#grade_and_price_duet").css("display","block");
      $("#grade_and_price_duet_digital").css("display","none");
      $("#grade_and_price_choral").css("display","block");
      $("#grade_and_price_choral_digital").css("display","none");
    }

    $("input[type=radio][name=exam_type]").change(function () {

      if ($("input[name='jumlah_calon']:checked").val() == "0") 
      {
        $("#subtotal").text(formatRupiah((idArray.length+1)*Number(admin_fee), 0));
        $("#amount").text(formatRupiah((idArray.length+1)*Number(admin_fee), 0));
      }

		  $("#grade_and_price_duet")[0].selectedIndex = 0;
		  $("#grade_and_price_duet_digital")[0].selectedIndex = 0;
		  $("#grade_and_price_choral")[0].selectedIndex = 0;
		  $("#grade_and_price_choral_digital")[0].selectedIndex = 0;

		  $("input[type=radio][name=jumlah_calon]").prop("checked", false);
		  $("#kandidat_list").remove();
		  $("#kandidat").css("display", "none");
		  $("#add_kandidat_button").css("display", "none");
		  $("#subtotal").text(formatRupiah(0, 0));
		  $("#amount").text(formatRupiah(0, 0));

    	if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
    	{
    		$("#grade_and_price_duet").css("display","none");
    		$("#grade_and_price_duet_digital").css("display","block");
    		$("#grade_and_price_choral").css("display","none");
    		$("#grade_and_price_choral_digital").css("display","block");
    	}
    	else
    	{
    		$("#grade_and_price_duet").css("display","block");
    		$("#grade_and_price_duet_digital").css("display","none");
    		$("#grade_and_price_choral").css("display","block");
    		$("#grade_and_price_choral_digital").css("display","none");
    	}
    });
});

function validate_file_kandidat(params) {
  var file = params;

  var file_name = file.value;

  var extension = file_name.split(".").pop().toLowerCase();

  var allowedFormats = [
    "doc",
    "docx",
    "docm",
    "wps",
    "pdf",
    "jpg",
    "jpeg",
    "png",
    "xls",
    "xlsx",
  ];

  var msg = "";

  if (!(allowedFormats.indexOf(extension) > -1)) {
    Swal.fire({
      type: "error",

      title: "File Format Tidak Valid",

      text:
        "Tipe ekstensi file yang diterima (doc, docx, docm, wps, pdf, jpg, jpeg, png, xls, dan xlsx)",
    });

    //CLEARED

    $(":file").val("");

    return false;
  }
}

function validate_file_payment(params) {
  var file = params;

  var file_name = file.value;

  var extension = file_name.split(".").pop().toLowerCase();

  var allowedFormats = ["pdf", "jpeg", "jpg", "png"];

  var msg = "";

  if (!(allowedFormats.indexOf(extension) > -1)) {
    Swal.fire({
      type: "error",

      title: "File Format Tidak Valid",

      text: "Tipe ekstensi file yang diterima (pdf, jpeg, jpg, png)",
    });

    //CLEARED

    $(":file").val("");

    return false;
  }
}

// Upload File Styles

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

$("#uploaded_payment_proof").change(function () {
  var i = $(this).next("label").clone();

  if (document.getElementById("uploaded_payment_proof").files.length != 0) {
    var file = $("#uploaded_payment_proof")[0].files[0].name;

    $(this).next("label").text(file);

    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  } else {
    $(this).next("label").text("Upload File");

    $(this).next("label").append("<i class='fa fa-upload ml-3'></i> ");
  }
});

// Clear Array Candidate < 5

$("input[name='jumlah_calon']").click(function () {
  if ($("input:radio[name=jumlah_calon]:checked").val()) {
    idArray = [];
  }
});

// Get ID or Number of Candidate

function getID() {
  var emptyIndex = index.indexOf(-1);

  if (emptyIndex != -1) {
    index[emptyIndex] = emptyIndex;

    return emptyIndex;
  } else {
    if (index.length > 5) {
      return;
    } else {
      emptyIndex = index.length;

      index.push(emptyIndex);

      return emptyIndex;
    }
  }
}

// Remove Candidate and Recalculate Price

function removeButton(button_nums, id) {
  var admin_fee = Number($("#admin_fee").val());

  var amount = Number($("#amount_store").text());

  var subtotal = Number($("#subtotal_store").text());

  amount -= admin_fee;

  subtotal -= admin_fee;

  $("#subtotal").text(formatRupiah(subtotal, 0));

  $("#amount").text(formatRupiah(amount, 0));

  $("#subtotal_store").text(subtotal);

  $("#amount_store").text(amount);

  $("#kandidat_list_col" + button_nums + "").remove();

  for (var i = 0; i < idArray.length; i++) {
    if (idArray[i] == button_nums) {
      idArray.splice(i, 1);
    }
  }

  index[id] = -1;
}

// Calculate Price

// Duet value

$("#grade_and_price_duet").change(function () {
  form_choose = "Duet";

  if (
    $("#grade_and_price_duet").val() ==
    $("#grade_and_price_duet option:first").val()
  ) {
    $("#kandidat_list").remove();

    $("#kandidat").css("display", "none");

    $("#upload_file_participant").css("display", "none");

    $("#add_kandidat_button").css("display", "none");

    $("#subtotal").text(formatRupiah(0, 0));

    $("#amount").text(formatRupiah(0, 0));

    $("input[type=radio][name=jumlah_calon]").prop("checked", false);
  }

  $("#grade_and_price_choral").val(
    $("#grade_and_price_choral option:first").val()
  );

  var select_grade_and_price = $("#grade_and_price_duet").val();

  var admin_fee1 = $("#admin_fee").val();

  var countPerson = 0;

  $.each(index, function (index, value) {
    if (value != -1) {
      countPerson++;
    }
  });

  var array = select_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  if (countPerson > 2) {
    var pricePerson =
      Number(countPerson) * Number(admin_fee1) +
      Number(admin_fee1) -
      2 * Number(admin_fee1);

    var price = Number(grade_and_price_price) + Number(pricePerson);
  } else if (
    $("input[name='jumlah_calon']:checked").val() ==
    $("input[name='jumlah_calon']:first").val()
  ) {
    var price = Number(grade_and_price_price) + Number(admin_fee1);
  } else {
    var price = Number(grade_and_price_price);
  }

  $("#subtotal").text(formatRupiah(price, 0));

  $("#amount").text(formatRupiah(price, 0));

  $("#subtotal_store").text(price);

  $("#amount_store").text(price);
});


$("#grade_and_price_duet_digital").change(function () {
  form_choose = "Duet";

  if (
    $("#grade_and_price_duet_digital").val() ==
    $("#grade_and_price_duet_digital option:first").val()
  ) {
    $("#kandidat_list").remove();

    $("#kandidat").css("display", "none");

    $("#upload_file_participant").css("display", "none");

    $("#add_kandidat_button").css("display", "none");

    $("#subtotal").text(formatRupiah(0, 0));

    $("#amount").text(formatRupiah(0, 0));

    $("input[type=radio][name=jumlah_calon]").prop("checked", false);
  }

  $("#grade_and_price_choral_digital").val(
    $("#grade_and_price_choral_digital option:first").val()
  );

  var select_grade_and_price = $("#grade_and_price_duet_digital").val();

  var admin_fee1 = $("#admin_fee").val();

  var countPerson = 0;

  $.each(index, function (index, value) {
    if (value != -1) {
      countPerson++;
    }
  });

  var array = select_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  if (countPerson > 2) {
    var pricePerson =
      Number(countPerson) * Number(admin_fee1) +
      Number(admin_fee1) -
      2 * Number(admin_fee1);

    var price = Number(grade_and_price_price) + Number(pricePerson);
  } else if (
    $("input[name='jumlah_calon']:checked").val() ==
    $("input[name='jumlah_calon']:first").val()
  ) {
    var price = Number(grade_and_price_price) + Number(admin_fee1);
  } else {
    var price = Number(grade_and_price_price);
  }

  $("#subtotal").text(formatRupiah(price, 0));

  $("#amount").text(formatRupiah(price, 0));

  $("#subtotal_store").text(price);

  $("#amount_store").text(price);
});

// Choral value

$("#grade_and_price_choral").change(function () {
  form_choose = "Choral";

  if (
    $("#grade_and_price_choral").val() ==
    $("#grade_and_price_choral option:first").val()
  ) {
    $("#kandidat_list").remove();

    $("#kandidat").css("display", "none");

    $("#upload_file_participant").css("display", "none");

    $("#add_kandidat_button").css("display", "none");

    $("#subtotal").text(formatRupiah(0, 0));

    $("#amount").text(formatRupiah(0, 0));

    $("input[type=radio][name=jumlah_calon]").prop("checked", false);
  }

  $("#grade_and_price_duet").val($("#grade_and_price_duet option:first").val());

  var select_grade_and_price = $("#grade_and_price_choral").val();

  var admin_fee1 = $("#admin_fee").val();

  var countPerson = 0;

  $.each(index, function (index, value) {
    if (value != -1) {
      countPerson++;
    }
  });

  var array = select_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  if (countPerson > 2) {
    var pricePerson =
      Number(countPerson) * Number(admin_fee1) +
      Number(admin_fee1) -
      2 * Number(admin_fee1);

    var price = Number(grade_and_price_price) + Number(pricePerson);
  } else if (
    $("input[name='jumlah_calon']:checked").val() ==
    $("input[name='jumlah_calon']:first").val()
  ) {
    var price = Number(grade_and_price_price) + Number(admin_fee1);
  } else {
    var price = Number(grade_and_price_price);
  }

  $("#subtotal").text(formatRupiah(price, 0));

  $("#amount").text(formatRupiah(price, 0));

  $("#subtotal_store").text(price);

  $("#amount_store").text(price);
});


$("#grade_and_price_choral_digital").change(function () {
  form_choose = "Choral";

  if (
    $("#grade_and_price_choral_digital").val() ==
    $("#grade_and_price_choral_digital option:first").val()
  ) {
    $("#kandidat_list").remove();

    $("#kandidat").css("display", "none");

    $("#upload_file_participant").css("display", "none");

    $("#add_kandidat_button").css("display", "none");

    $("#subtotal").text(formatRupiah(0, 0));

    $("#amount").text(formatRupiah(0, 0));

    $("input[type=radio][name=jumlah_calon]").prop("checked", false);
  }

  $("#grade_and_price_duet_digital").val($("#grade_and_price_duet_digital option:first").val());

  var select_grade_and_price = $("#grade_and_price_choral_digital").val();

  var admin_fee1 = $("#admin_fee").val();

  var countPerson = 0;

  $.each(index, function (index, value) {
    if (value != -1) {
      countPerson++;
    }
  });

  var array = select_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  if (countPerson > 2) {
    var pricePerson =
      Number(countPerson) * Number(admin_fee1) +
      Number(admin_fee1) -
      2 * Number(admin_fee1);

    var price = Number(grade_and_price_price) + Number(pricePerson);
  } else if (
    $("input[name='jumlah_calon']:checked").val() ==
    $("input[name='jumlah_calon']:first").val()
  ) {
    var price = Number(grade_and_price_price) + Number(admin_fee1);
  } else {
    var price = Number(grade_and_price_price);
  }

  $("#subtotal").text(formatRupiah(price, 0));

  $("#amount").text(formatRupiah(price, 0));

  $("#subtotal_store").text(price);

  $("#amount_store").text(price);
});

// Calculate Price When Users Add Candidate

function calculateAdd(admin_fee) {
  if (idArray.length == 0) {

  	if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
	{
	    if ($("#grade_and_price_duet_digital").val() != $("#grade_and_price_duet_digital option:first").val()) {
	      var value_grade_and_price = $("#grade_and_price_duet_digital").val();
	    } else {
	      var value_grade_and_price = $("#grade_and_price_choral_digital").val();
	    }
	}
	else
	{
	    if ($("#grade_and_price_duet").val() != $("#grade_and_price_duet option:first").val()) {
	      var value_grade_and_price = $("#grade_and_price_duet").val();
	    } else {
	      var value_grade_and_price = $("#grade_and_price_choral").val();
	    }
	}

    var array = value_grade_and_price.split("-"),
      grade_and_price_id = array[0],
      grade_and_price_price = array[1];

    var amount = Number(grade_and_price_price);

    var subtotal = Number(grade_and_price_price);
  } else {
    var amount = Number($("#amount_store").text());

    var subtotal = Number($("#subtotal_store").text());
  }

  var priceNow = amount;

  var person = Number(admin_fee);

  priceNow += Number(person);

  $("#subtotal").text(formatRupiah(priceNow, 0));

  $("#amount").text(formatRupiah(priceNow, 0));

  $("#subtotal_store").text(priceNow);

  $("#amount_store").text(priceNow);
}

// Status For Modal Agreement

function agreement_true() {
  $("#agreement_true").prop("checked", true);

  $("#tata-tertib").modal("toggle");
}

function agreement_false() {
  $("#agreement_false").prop("checked", true);

  $("#tata-tertib").modal("toggle");
}

// Status when users switch jumlah calon

$("input[type=radio][name=jumlah_calon]").change(function () {
  if (this.value == "0") {
    $("#kandidat").append("<div id='kandidat_list'></div>");

    for (var i = 0; i < 5; i++) {
      $("#kandidat_list_col" + i + "").remove();
    }

    index = [];

    index.push(0);

    index.push(1);


	if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
	{
	    if ($("#grade_and_price_duet_digital").val() != $("#grade_and_price_duet_digital option:first").val() ||
	        $("#grade_and_price_choral_digital").val() != $("#grade_and_price_choral_digital option:first").val()) {
	      
	      $("#upload_file_participant").css("display", "none");

	      $("#kandidat").css("display", "block");

	      $("#add_kandidat_button").css("display", "block");

	      if ($("input[type=radio][name=jumlah_calon]").is(":checked")) {
	        counterJumlahCalon++;

	        if (counterJumlahCalon == 1) {
	          calculateAdd(admin_fee);
	        } else {
	          calculateAdd(admin_fee);
	        }
	      }
	    } else {
	      $("input[type=radio][name=jumlah_calon]").prop("checked", false);

	      $("#grade_and_price_duet_digital").focus();

	      Swal.fire({
	        type: "warning",

	        title: "Level dan Harga Kosong",

	        text: "Silahkan pilih level dan harga terlebih dahulu",
	      });
	    }
	}
	else
	{
	    if ($("#grade_and_price_duet").val() != $("#grade_and_price_duet option:first").val() ||
	        $("#grade_and_price_choral").val() != $("#grade_and_price_choral option:first").val()) {
	      
	      $("#upload_file_participant").css("display", "none");

	      $("#kandidat").css("display", "block");

	      $("#add_kandidat_button").css("display", "block");

	      if ($("input[type=radio][name=jumlah_calon]").is(":checked")) {
	        counterJumlahCalon++;

	        if (counterJumlahCalon == 1) {
	          calculateAdd(admin_fee);
	        } else {
	          calculateAdd(admin_fee);
	        }
	      }
	    } else {
	      $("input[type=radio][name=jumlah_calon]").prop("checked", false);

	      $("#grade_and_price_duet").focus();

	      Swal.fire({
	        type: "warning",

	        title: "Level dan Harga Kosong",

	        text: "Silahkan pilih level dan harga terlebih dahulu",
	      });
	    }
	}

  } else if (this.value == "1") {
    $("#kandidat_list").remove();

    $("#kandidat").css("display", "none");

    $("#upload_file_participant").css("display", "block");

    $("#add_kandidat_button").css("display", "none");

    calculateAdd(0);
  }
});

// Sort Candidates

function sortAppendKandidat() {
  $("#kandidat_list")
    .children()
    .sort(function (a, b) {
      // Sort dari paling besar ke kecil

      // return $(b).data('sort') - $(a).data('sort');

      // Sort dari paling kecil ke besar

      return $(a).data("sort") - $(b).data("sort");
    })
    .appendTo("#kandidat_list");
}

// Clear Record Jumlah Calon

function clearRecords1() {
  $("#kandidat_list").remove();

  $("#kandidat").css("display", "none");

  $("#add_kandidat_button").css("display", "none");

  $("#upload_file_participant").css("display", "none");
}

// Send Email

function SendEmail(data) {
  $body = $("body");

  $body.addClass("loading");

  //get values

  var id = data;

  var genre_id = $("#genre_id").val();

  var nama = $("#nama").val();

  var alamat = $("#alamat").val();

  var kota = $("#kota").val();

  var region = $("#region").val();

  var kodepos = $("#kodepos").val();

  var negara = $("#negara").val();

  var phone = $("#phone").val();

  var email = $("#email").val();

  var form_type = "Duet and Choral Certificate";

  $.post(
    "function/web/registrasimail.php",
    {
      id: id,

      genre_id: genre_id,

      nama: nama,

      alamat: alamat,

      kota: kota,

      region: region,

      kodepos: kodepos,

      negara: negara,

      phone: phone,

      email: email,

      form_type: form_type,
    },
    function (data, status) {
      if (data == "success") {
        $body.removeClass("loading");

        Swal.fire({
          type: "success",

          title: "Pengiriman Notifikasi Berhasil",

          text: "Sukses memberikan notifikasi kepada pihak I-MEC",
        }).then((result) => {
          // clear fields from the popup

          document.getElementById("soloForm").reset();

          clearRecords1();

          document.location.reload();
        });
      } else {
        $body.removeClass("loading");

        Swal.fire({
          type: "error",

          title: "Pengiriman Notifikasi Gagal",

          text:
            "Gagal memberikan notifikasi kepada pihak I-MEC, data pendaftaran telah tercatat (Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual)",
        }).then((result) => {
          // clear fields from the popup

          document.getElementById("soloForm").reset();

          clearRecords1();

          document.location.reload();
        });
      }
    }
  )
  .fail(function (xhr, status, error) {
    $body.removeClass("loading");

    Swal.fire({
      type: "error",

      title: status,

      text:
        "Gagal memberikan notifikasi kepada pihak I-MEC, Silahkan hubungi pihak I-MEC untuk melakukan konfirmasi secara manual apakah data sudah terdaftar atau belum",
    })
    .then((result) => {
      // clear fields from the popup

      document.getElementById("soloForm").reset();

      clearRecords1();

      document.location.reload();
    });
  });
}

// Add Record

function AddRecord() {
  $body = $("body");

  $body.addClass("loading");

  var current_datetime = new Date();

  var formatted_date =
    current_datetime.getFullYear() +
    "-" +
    (current_datetime.getMonth() + 1) +
    "-" +
    current_datetime.getDate() +
    " " +
    current_datetime.getHours() +
    ":" +
    current_datetime.getMinutes() +
    ":" +
    current_datetime.getSeconds();

  $("#date_form").val(formatted_date);

  //get values

  // Genre

  // Clear

  var genre_form = $("#genre_id").val();

  // Submitted form

  // Clear

  var date_form = $("#date_form").val();

  //Rincian - Pemohon

  // Clear

  var nama = $("#nama").val();

  var alamat = $("#alamat").val();

  var kota = $("#kota").val();

  var region = $("#region").val();

  var kodepos = $("#kodepos").val();

  var negara = $("#negara").val();

  var phone = $("#phone").val();

  var email = $("#email").val();

  var nama_sekolah_musik = $("#nama_sekolah_musik").val();

  var status_nama_sekolah_musik = $(
    "input[name='status_nama_sekolah_musik']:checked"
  ).val();

  var first_time_status = $("input[name='first_time_status']:checked").val();

  //Detail Group

  // Clear

  var kd_group_name = $("#kd_group_name").val();

  var grp_subject = $("#grp_subject").val();

  var kd_conductor = $("#kd_conductor").val();

  var kd_accompanist = $("#kd_accompanist").val();

  // Tentang Ujian

  // Clear

  var exam_type = $("input[name='exam_type']:checked").val();

  var exam_location = $("#exam_location").val();


  var preferred_date = $("#preferred_date").val();

  var agreement = $("input[name='agreement']:checked").val();

  // Kebutuhan Khusus

  // Clear

  var kb_first_name = $("#kb_first_name").val();

  var kb_middle_name = $("#kb_middle_name").val();

  var kb_last_name = $("#kb_last_name").val();

  var kb_khusus = $("#kb_khusus").val();

  var kb_persyaratan = $("#kb_persyaratan").val();

  // Peserta

  // Clear

  var jumlah_calon = $("input[name='jumlah_calon']:checked").val();

  // Split ID for only 1 candidate
  	if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
	{
  	  if ($("#grade_and_price_duet_digital").val() != $("#grade_and_price_duet_digital option:first").val()) {
	    var value_grade_and_price = $("#grade_and_price_duet_digital").val();
	  } else {
	    var value_grade_and_price = $("#grade_and_price_choral_digital").val();
	  }	
	}
	else
	{
	  if ($("#grade_and_price_duet").val() != $("#grade_and_price_duet option:first").val()) {
	    var value_grade_and_price = $("#grade_and_price_duet").val();
	  } else {
	    var value_grade_and_price = $("#grade_and_price_choral").val();
	  }
	}

  var array = value_grade_and_price.split("-"),
    grade_and_price_id = array[0],
    grade_and_price_price = array[1];

  var grade_and_price = grade_and_price_id;

  if (agreement == "Iya") {
    if (jumlah_calon == "0") {
      $("#progressBar").text("");

      // Check exam type value
      if (
        exam_type.toLowerCase() != "live exam" &&
        exam_type.toLowerCase() != "digital exam"
      ) {
        $body.removeClass("loading");
        Swal.fire({
          type: "warning",

          title: "Value tidak sesuai",

          text: "Silahkan refresh page terlebih dahulu",

          showConfirmButton: false,

          timer: 2500,
        }).then((result) => {
          location.reload();
        });
        return;
      }

      // Peserta

      // First Name

      var arrfirst_name = [];

      var kd_first_name = $("#kd_first_name").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arrfirst_name.push($("#kd_first_name" + idArray[i]).val());
        }
      }

      // Middle Name

      var arrmiddle_name = [];

      var kd_middle_name = $("#kd_middle_name").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_middle_name" + idArray[i]).length != 0) {
          arrmiddle_name.push($("#kd_middle_name" + idArray[i]).val());
        }
      }

      // Last Name

      var arrlast_name = [];

      var kd_last_name = $("#kd_last_name").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_last_name" + idArray[i]).length != 0) {
          arrlast_name.push($("#kd_last_name" + idArray[i]).val());
        }
      }

      // Birthdate

      var arrbirth_date = [];

      var birth_date = $("#birth_date").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#birth_date" + idArray[i]).length != 0) {
          arrbirth_date.push($("#birth_date" + idArray[i]).val());
        }
      }

      // Gender

      var arrgender = [];

      var gender = $("input[name='gender']:checked").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arrgender.push(
            $("input[name='gender" + idArray[i] + "']:checked").val()
          );
        }
      }

       // kd_permit

      var arr_permit = [];

      var kd_permit = $("input[name='kd_permit']:checked").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_first_name" + idArray[i]).length != 0) {
          arr_permit.push(
            $("input[name='kd_permit" + idArray[i] + "']:checked").val()
          );
        }
      }

      // Email peserta

      var arremail_peserta = [];

      var email_peserta = $("#email_peserta").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#email_peserta" + idArray[i]).length != 0) {
          arremail_peserta.push($("#email_peserta" + idArray[i]).val());
        }
      }

      // Subject

      var arrkd_subject = [];

      var kd_subject = $("#kd_subject").val();

      for (var i = 0; i < idArray.length; i++) {
        if ($("#kd_subject" + idArray[i]).length != 0) {
          arrkd_subject.push($("#kd_subject" + idArray[i]).val());
        }
      }

      if (genre_form == "Classical") {
        var kode_file = "CLDCC";
      } else {
        var kode_file = "CLDCC";
      }

      var fd = new FormData();

      var files1 = $("#uploaded_payment_proof")[0].files[0];

      fd.append("file1", files1);

      fd.append("form", kode_file);

      fd.append("nama", nama);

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

        url: "upload_file.php",

        type: "post",

        data: fd,

        contentType: false,

        processData: false,

        success: function (response) {
          if (grade_and_price == "0") {
            RemoveClass();

            $body.removeClass("loading");

  			if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
			{
	            $("#grade_and_price_duet_digital").addClass("errorValidation");

	            $("#grade_and_price_duet_digital").focus();

	            $("#grade_and_price_choral_digital").addClass("errorValidation");

	            $("#grade_and_price_choral_digital").focus();
			}
			else
			{
	            $("#grade_and_price_duet").addClass("errorValidation");

	            $("#grade_and_price_duet").focus();

	            $("#grade_and_price_choral").addClass("errorValidation");

	            $("#grade_and_price_choral").focus();
			}

            Swal.fire({
              type: "error",

              title: "Field Kosong",

              text: "Harap isi field yang kosong",
            });
          } else if (response == "no_file") {
            $('input[name="uploaded_payment_proof"]').focus();

            $body.removeClass("loading");

            Swal.fire({
              type: "warning",

              title: "Bukti Pembayaran Kosong",

              text: "Silahkan upload bukti pembayaran terlebih dahulu",
            });
          } else if (response == "format_failed") {
            $body.removeClass("loading");

            $('input[name="uploaded_payment_proof"]').focus();

            Swal.fire({
              type: "error",

              title: "Format Upload File Tidak Sesuai",

              text:
                "Format file yang diupload tidak sesuai, silahkan upload ulang dengan format jpeg, jpg, png atau pdf",
            });
          } else {
            var file_name = response.replace(/\s+/g, "");

            var upload_payment = file_name;

            $.post(
              base_url + "addformduetchoral.php",
              {
                // File

                file_name: file_name,

                //Rincian - Pemohon

                nama: nama,

                alamat: alamat,

                kota: kota,

                region: region,

                kodepos: kodepos,

                negara: negara,

                phone: phone,

                email: email,

                nama_sekolah_musik: nama_sekolah_musik,

                status_nama_sekolah_musik: status_nama_sekolah_musik,

                first_time_status: first_time_status,

                //About the exam

                exam_type: exam_type,

                exam_location: exam_location,


                preferred_date: preferred_date,

                agreement: agreement,

                //Kb khusus

                kb_first_name: kb_first_name,

                kb_middle_name: kb_middle_name,

                kb_last_name: kb_last_name,

                kb_khusus: kb_khusus,

                kb_persyaratan: kb_persyaratan,

                //Detail Group

                kd_group_name: kd_group_name,

                grp_subject: grp_subject,

                kd_conductor: kd_conductor,

                kd_accompanist: kd_accompanist,

                grade_and_price: grade_and_price,

                // detail kandidat

                kd_first_name: kd_first_name,

                arrfirst_name: arrfirst_name,

                kd_middle_name: kd_middle_name,

                arrmiddle_name: arrmiddle_name,

                kd_last_name: kd_last_name,

                arrlast_name: arrlast_name,

                birth_date: birth_date,

                arrbirth_date: arrbirth_date,

                gender: gender,

                arrgender: arrgender,

                kd_permit: kd_permit,

                arr_permit: arr_permit,

                email_peserta: email_peserta,

                arremail_peserta: arremail_peserta,

                kd_subject: kd_subject,

                arrkd_subject: arrkd_subject,

                button_nums: idArray.length,

                jumlah_calon: jumlah_calon,

                form_choose: form_choose,

                form_genre: genre_form,

                date_form: date_form,

                admin_fee: admin_fee,
              },
              function (data, status) {

                var value_data = data;

                var array = value_data.split("-"),
                  id_peserta = array[0],
                  status_web = array[1];

                // Validation

                if (data == "ERROR_FIELD_NULL") {
                  // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  ErrorEmptyField(
                    nama,
                    alamat,
                    kota,
                    region,
                    kodepos,
                    negara,
                    phone,
                    email,
                    nama_sekolah_musik,
                    exam_location,
                    kd_group_name,
                    grp_subject,
                    grade_and_price,
                    preferred_date,
                    data
                  );

                  ErrorEmptyField1(
                    kd_first_name,
                    arrfirst_name,
                    email_peserta,
                    arremail_peserta,
                    kd_subject,
                    arrkd_subject,
                    data
                  );

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );

                  $body.removeClass("loading");
                } else if (data == "ERROR_EMAIL_FORMAT") {
                  // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  EmailNotValid(data);

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );

                  $body.removeClass("loading");
                } else if (
                  data.substr(0, data.length - 1) == "ERROR_EMAIL_FORMAT"
                ) {
                  // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  EmailNotValid1(arremail_peserta, data);

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );

                  $body.removeClass("loading");
                } else if (data == "ERROR_DATE_FORMAT") {
                  // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  DateNotValid1(arrbirth_date, data);

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );

                  $body.removeClass("loading");
                } else if (
                  data.substr(0, data.length - 1) == "ERROR_DATE_FORMAT"
                ) {
                  // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  DateNotValid1(arrbirth_date, data);

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );

                  $body.removeClass("loading");
                } else if (data == "failed") {
                  $body.removeClass("loading");

                  Swal.fire({
                    type: "error",

                    title: "Pendaftaran Gagal",

                    text:
                      "Gagal melakukan pendaftaran, silahkan ulangi beberapa saat lagi, jika kondisi tersebut masih berlanjut silahkan hubungi admin",
                  });

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );
                } else if (data == "PRICE NOT VALID") {
                  $body.removeClass("loading");

                  Swal.fire({
                    type: "warning",

                    title: "Data Harga Tidak Valid",

                    text: "Data harga tidak valid, silahkan refresh website",
                  });

                  unlink_file(
                    "upload_file/registrasi/proof_payment/",
                    file_name
                  );
                } else if (status_web == "success") {
                  // // Remove CSS Class

                  RemoveClass();

                  RemoveClass1(
                    arrfirst_name,
                    arrbirth_date,
                    arremail_peserta,
                    arrkd_subject
                  );

                  window.scrollTo(0, 0);

                  $body.removeClass("loading");

                  Swal.fire({
                    type: "success",

                    title: "Pendaftaran Sukses",

                    text:
                      "Sukses daftar a/n " +
                      nama +
                      ", mengirim notifikasi kepada pihak I-MEC. Mohon Tunggu..",

                    showConfirmButton: false,

                    timer: 2500,
                  }).then((result) => {
                    SendEmail(id_peserta);
                  });
                } else {
                  window.scrollTo(0, 0);

                  Swal.fire({
                    type: "error",

                    title: "Pendaftaran Gagal",

                    text:
                      "Gagal melakukan pendaftaran, silahkan coba kembali atau hubungi admin jika kendala masih berlangsung",
                  });

                  $body.removeClass("loading");
                }
              }
            );
          }
        },
      });
    } else if (jumlah_calon == "1") {
      // detail kandidat

      var kd_first_name = "";

      var kd_middle_name = "";

      var kd_last_name = "";

      var birth_date = "";

      var gender = "";

      var kd_permit = "";

      var email_peserta = "";

      var kd_subject = "";

      // Check exam type value
      if (
        exam_type.toLowerCase() != "live exam" &&
        exam_type.toLowerCase() != "digital exam"
      ) {
        $body.removeClass("loading");
        Swal.fire({
          type: "warning",

          title: "Value tidak sesuai",

          text: "Silahkan refresh page terlebih dahulu",

          showConfirmButton: false,

          timer: 2500,
        }).then((result) => {
          location.reload();
        });
        return;
      }

      if (genre_form == "Classical") {
        var kode_file = "CLDCC";
      } else {
        var kode_file = "CLDCC";
      }

      var fd = new FormData();

      var files = $("#upload_file")[0].files[0];

      fd.append("file", files);

      var files1 = $("#uploaded_payment_proof")[0].files[0];

      fd.append("file1", files1);

      fd.append("form", kode_file);

      fd.append("nama", nama);

      $("#progressBar").text("0%");

      if (document.getElementById("upload_file").files.length != 0) {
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

          url: "upload_file.php",

          type: "post",

          data: fd,

          contentType: false,

          processData: false,

          success: function (response) {
            if (grade_and_price == "0") {
              RemoveClass();

              $body.removeClass("loading");

	  		  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
			  {
	              $("#grade_and_price_duet_digital").addClass("errorValidation");

	              $("#grade_and_price_duet_digital").focus();

	              $("#grade_and_price_choral_digital").addClass("errorValidation");

	              $("#grade_and_price_choral_digital").focus();
			  }
			  else
			  {
	              $("#grade_and_price_duet").addClass("errorValidation");

	              $("#grade_and_price_duet").focus();

	              $("#grade_and_price_choral").addClass("errorValidation");

	              $("#grade_and_price_choral").focus();
			  }

              Swal.fire({
                type: "error",

                title: "Field Kosong",

                text: "Harap isi field yang kosong",
              });
            } else if (response == "no_file") {
              $body.removeClass("loading");

              $('label[name="upload_file"]').focus();

              Swal.fire({
                type: "warning",

                title: "File Peserta Kosong",

                text: "Silahkan upload file daftar peserta terlebih dahulu",
              });
            } else if (response == "no_file1") {
              $body.removeClass("loading");

              $('input[name="uploaded_payment_proof"]').focus();

              Swal.fire({
                type: "warning",

                title: "Bukti Pembayaran Kosong",

                text: "Silahkan upload bukti pembayaran terlebih dahulu",
              });
            } else if (response == "format_failed") {
              $body.removeClass("loading");

              $('input[name="upload_file"]').focus();

              Swal.fire({
                type: "error",

                title: "Format Upload File Tidak Sesuai",

                text:
                  "Format file yang anda upload tidak sesuai, silahkan upload ulang sesuai dengan format file yang telah di download",
              });
            } else if (response == "format_failed1") {
              $body.removeClass("loading");

              $('input[name="uploaded_payment_proof"]').focus();

              Swal.fire({
                type: "error",

                title: "Format Upload File Tidak Sesuai",

                text:
                  "Format file yang diupload tidak sesuai, silahkan upload ulang dengan format jpeg, jpg, png atau pdf",
              });
            } else {
              var file_name = response.replace(/\s+/g, "");

              var array = file_name.split("$"),
                file_name1 = array[0],
                file_name2 = array[1];

              var upload_file = file_name1;

              var upload_payment = file_name2;

              // Add record

              $.post(
                base_url + "addformduetchoral.php",
                {
                  // File

                  upload_file: file_name1,

                  upload_payment: file_name2,

                  //Rincian - Pemohon

                  nama: nama,

                  alamat: alamat,

                  kota: kota,

                  region: region,

                  kodepos: kodepos,

                  negara: negara,

                  phone: phone,

                  email: email,

                  nama_sekolah_musik: nama_sekolah_musik,

                  status_nama_sekolah_musik: status_nama_sekolah_musik,

                  first_time_status: first_time_status,

                  //About the exam

                  exam_type: exam_type,

                  exam_location: exam_location,

                  preferred_date: preferred_date,

                  agreement: agreement,

                  //Detail Group

                  kd_group_name: kd_group_name,

                  grp_subject: grp_subject,

                  kd_conductor: kd_conductor,

                  kd_accompanist: kd_accompanist,

                  grade_and_price: grade_and_price,

                  //Kb khusus

                  kb_first_name: kb_first_name,

                  kb_middle_name: kb_middle_name,

                  kb_last_name: kb_last_name,

                  kb_khusus: kb_khusus,

                  kb_persyaratan: kb_persyaratan,

                  jumlah_calon: jumlah_calon,

                  form_choose: form_choose,

                  form_genre: genre_form,

                  date_form: date_form,

                  admin_fee: admin_fee,
                },
                function (data, status) {

                  var value_data = data;

                  var array = value_data.split("-"),
                    id_peserta = array[0],
                    status_web = array[1];

                  // Validation

                  if (data == "ERROR_FIELD_NULL") {
                    // Remove CSS Class

                    RemoveClass();

                    ErrorEmptyField(
                      nama,
                      alamat,
                      kota,
                      region,
                      kodepos,
                      negara,
                      phone,
                      email,
                      nama_sekolah_musik,
                      exam_location,
                      kd_group_name,
                      grp_subject,
                      grade_and_price,
                      preferred_date,
                      data
                    );

                    unlink_file(
                      "upload_file/registrasi/daftar_kandidat/",
                      upload_file
                    );

                    unlink_file(
                      "upload_file/registrasi/proof_payment/",
                      upload_payment
                    );

                    $body.removeClass("loading");
                  } else if (data == "ERROR_EMAIL_FORMAT") {
                    // Remove CSS Class

                    RemoveClass();

                    EmailNotValid(data);

                    unlink_file(
                      "upload_file/registrasi/daftar_kandidat/",
                      upload_file
                    );

                    unlink_file(
                      "upload_file/registrasi/proof_payment/",
                      upload_payment
                    );

                    $body.removeClass("loading");
                  } else if (data == "failed") {
                    Swal.fire({
                      type: "error",

                      title: "Pendaftaran Gagal",

                      text:
                        "Gagal melakukan pendaftaran, silahkan ulangi beberapa saat lagi, jika kondisi tersebut masih berlanjut silahkan hubungi admin",
                    });

                    unlink_file(
                      "upload_file/registrasi/daftar_kandidat/",
                      upload_file
                    );

                    unlink_file(
                      "upload_file/registrasi/proof_payment/",
                      upload_payment
                    );

                    $body.removeClass("loading");
                  } else if (data == "PRICE NOT VALID") {
                    Swal.fire({
                      type: "warning",

                      title: "Data Harga Tidak Valid",

                      text: "Data harga tidak valid, silahkan refresh website",
                    });

                    unlink_file(
                      "upload_file/registrasi/daftar_kandidat/",
                      upload_file
                    );

                    unlink_file(
                      "upload_file/registrasi/proof_payment/",
                      upload_payment
                    );

                    $body.removeClass("loading");
                  } else if (status_web == "success") {
                    // Remove CSS Class

                    RemoveClass();

                    window.scrollTo(0, 0);

                    $body.removeClass("loading");

                    Swal.fire({
                      type: "success",

                      title: "Pendaftaran Sukses",

                      text:
                        "Sukses daftar a/n " +
                        nama +
                        ", mengirim notifikasi kepada pihak I-MEC. Mohon Tunggu..",

                      showConfirmButton: false,

                      timer: 2500,
                    }).then((result) => {
                      SendEmail(id_peserta);
                    });
                  } else {
                    window.scrollTo(0, 0);

                    Swal.fire({
                      type: "error",

                      title: "Pendaftaran Gagal",

                      text:
                        "Gagal melakukan pendaftaran, silahkan coba kembali atau hubungi admin jika kendala masih berlangsung",
                    });

                    $body.removeClass("loading");
                  }
                }
              );
            }
          },
        });
      } else {
        if ($(".loading").length) {
          $body.removeClass("loading");
        }

        $('input[name="upload_file"]').focus();

        Swal.fire({
          type: "error",

          title: "Upload File Daftar Peserta Kosong",

          text: "Silahkan upload file daftar peserta terlebih dahulu",
        });
      }
    } else {
      if ($(".loading").length) {
        $body.removeClass("loading");
      }

      $('input[name="jumlah_calon"]').focus();

      Swal.fire({
        type: "error",

        title: "Jumlah Peserta Kosong",

        text: "Silahkan pilih jumlah peserta yang akan didaftarkan",
      });
    }
  } else {
    if ($(".loading").length) {
      $body.removeClass("loading");
    }

    $('input[name="agreement"]').focus();

    Swal.fire({
      type: "info",

      title: "Peraturan dan Persyaratan",

      text:
        "Pendaftaran tidak dapat dilanjutkan karena anda tidak setuju dengan peraturan dan persyaratan yang berlaku. Jika ingin melanjutkan pendaftaran harap pilih iya pada kolom agreement di atas",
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

// ERROR VALIDATION

function ErrorEmptyField1(
  kd_first_name,
  arrfirst_name,
  email_peserta,
  arremail_peserta,
  kd_subject,
  arrkd_subject,
  data
) {
  if (data == "ERROR_FIELD_NULL") {
    if (email_peserta == "") {
      $("#email_peserta").addClass("invalid_active_float");

      $("#email_peserta").focus();
    }

    for (var i = 0; i < arremail_peserta.length; i++) {
      if (arremail_peserta[i] == "") {
        $("#email_peserta" + idArray[i]).addClass("invalid_active_float");

        $("#email_peserta" + idArray[i]).focus();
      }
    }

    if (kd_first_name == "") {
      $("#kd_first_name").addClass("invalid_active_float");

      $("#kd_first_name").focus();
    }

    for (var i = 0; i < arrfirst_name.length; i++) {
      if (arrfirst_name[i] == "") {
        $("#kd_first_name" + idArray[i]).addClass("invalid_active_float");

        $("#kd_first_name" + idArray[i]).focus();
      }
    }

    if (kd_subject == "") {
      $("#kd_subject").addClass("invalid_active_float");

      $("#kd_subject").focus();
    }

    for (var i = 0; i < arrkd_subject.length; i++) {
      if (arrkd_subject[i] == "") {
        $("#kd_subject" + idArray[i]).addClass("invalid_active_float");

        $("#kd_subject" + idArray[i]).focus();
      }
    }
  }

  Swal.fire({
    type: "error",

    title: "Field Kosong",

    text: "Harap isi field yang kosong",
  });
}

function ErrorEmptyField(
  nama,
  alamat,
  kota,
  region,
  kodepos,
  negara,
  phone,
  email,
  nama_sekolah_musik,
  exam_location,
  kd_group_name,
  grp_subject,
  grade_and_price,
  preferred_date,
  data
) {
  if (data == "ERROR_FIELD_NULL") {
    if (nama == "") {
      $("#nama").addClass("invalid_active_float");

      $("#nama").focus();
    }

    if (alamat == "") {
      $("#alamat").addClass("invalid_active_float");

      $("#alamat").focus();
    }

    if (kota == "") {
      $("#kota").addClass("invalid_active_float");

      $("#kota").focus();
    }

    if (region == "") {
      $("#region").addClass("invalid_active_float");

      $("#region").focus();
    }

    if (kodepos == "") {
      $("#kodepos").addClass("invalid_active_float");

      $("#kodepos").focus();
    }

    if (negara == "") {
      $("#negara").addClass("errorValidation");

      $("#negara").focus();
    }

    if (phone == "") {
      $("#phone").addClass("invalid_active_float");

      $("#phone").focus();
    }

    if (email == "") {
      $("#email").addClass("invalid_active_float");

      $("#email").focus();
    }

    if (nama_sekolah_musik == "") {
      $("#nama_sekolah_musik").addClass("invalid_active_float");

      $("#nama_sekolah_musik").focus();
    }

    if (exam_location == "") {
      $("#exam_location").addClass("invalid_active_float");

      $("#exam_location").focus();
    }

    if (kd_group_name == "") {
      $("#kd_group_name").addClass("invalid_active_float");

      $("#kd_group_name").focus();
    }

    if (grp_subject == "") {
      $("#grp_subject").addClass("invalid_active_float");

      $("#grp_subject").focus();
    }

    if (grade_and_price == "0") {
  		if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
		{
	      $("#grade_and_price_duet_digital").addClass("errorValidation");

	      $("#grade_and_price_choral_digital").addClass("errorValidation");

	      $("#grade_and_price_duet_digital").focus();
		}
		else
		{
	      $("#grade_and_price_duet").addClass("errorValidation");

	      $("#grade_and_price_choral").addClass("errorValidation");

	      $("#grade_and_price_duet").focus();
		}
    }

    if (preferred_date == "") {
			$("#preferred_date").addClass("invalid_active_float");
			$("#preferred_date").focus();
		}

  }

  Swal.fire({
    type: "error",

    title: "Field Kosong",

    text: "Harap isi field yang kosong",
  });
}

function EmailNotValid1(arremail_peserta, data) {
  if (data == "ERROR_EMAIL_FORMAT1") {
    $("#email_peserta").addClass("invalid_active_float");

    $("#email_peserta").focus();

    Swal.fire({
      type: "error",

      title: "Format Email Tidak Cocok",

      text:
        "Gunakan format email yang benar seperti berikut example@example.com",
    });
  }

  for (var i = 0; i < arremail_peserta.length; i++) {
    if (data == "ERROR_EMAIL_FORMAT" + (i + 3)) {
      $("#email_peserta" + idArray[i]).addClass("invalid_active_float");

      $("#email_peserta" + idArray[i]).focus();

      Swal.fire({
        type: "error",

        title: "Format Email Tidak Cocok",

        text:
          "Gunakan format email yang benar seperti berikut example@example.com",
      });
    }
  }
}

function EmailNotValid(data) {
  if (data == "ERROR_EMAIL_FORMAT") {
    $("#email").addClass("invalid_active_float");

    $("#email").focus();

    Swal.fire({
      type: "error",

      title: "Format Email Tidak Cocok",

      text:
        "Gunakan format email yang benar seperti berikut example@example.com",
    });
  }
}

function DateNotValid1(arrbirth_date, data) {
  if (data == "ERROR_DATE_FORMAT") {
    $("#birth_date").addClass("errorValidation");

    $("#birth_date").focus();

    Swal.fire({
      type: "error",

      title: "Tanggal Tidak Valid",

      text: "Harap masukkan tanggal dengan benar",
    });
  }

  for (var i = 0; i < arrbirth_date.length; i++) {
    if (data == "ERROR_DATE_FORMAT" + (i + 3)) {
      $("#birth_date" + idArray[i]).addClass("errorValidation");

      $("#birth_date" + idArray[i]).focus();

      Swal.fire({
        type: "error",

        title: "Tanggal Tidak Valid",

        text: "Harap masukkan tanggal dengan benar",
      });
    }
  }
}

function RemoveClass1(
  arrfirst_name,
  arrbirth_date,
  arremail_peserta,
  arrkd_subject
) {
  //Detail kandidat

  $("#kd_first_name").removeClass("invalid_active_float");

  for (var i = 0; i < arrfirst_name.length; i++) {
    if (arrfirst_name[i] != "") {
      $("#kd_first_name" + idArray[i]).removeClass("invalid_active_float");

      $("#kd_first_name" + idArray[i]).focus();
    }
  }

  $("#birth_date").removeClass("errorValidation");

  for (var i = 0; i < arrfirst_name.length; i++) {
    if (arrbirth_date[i] != "") {
      $("#birth_date" + idArray[i]).removeClass("errorValidation");

      $("#birth_date" + idArray[i]).focus();
    }
  }

  $("#email_peserta").removeClass("invalid_active_float");

  for (var i = 0; i < arrfirst_name.length; i++) {
    if (arremail_peserta[i] != "") {
      $("#email_peserta" + idArray[i]).removeClass("invalid_active_float");

      $("#email_peserta" + idArray[i]).focus();
    }
  }

  $("#kd_subject").removeClass("invalid_active_float");

  for (var i = 0; i < arrfirst_name.length; i++) {
    if (arrkd_subject[i] != "") {
      $("#kd_subject" + idArray[i]).removeClass("invalid_active_float");

      $("#kd_subject" + idArray[i]).focus();
    }
  }
}

function RemoveClass() {
  //Rincian - Pemohon

  $("#nama").removeClass("invalid_active_float");

  $("#alamat").removeClass("invalid_active_float");

  $("#kota").removeClass("invalid_active_float");

  $("#region").removeClass("invalid_active_float");

  $("#kodepos").removeClass("invalid_active_float");

  $("#negara").removeClass("errorValidation");

  $("#phone").removeClass("invalid_active_float");

  $("#email").removeClass("invalid_active_float");

  $("#nama_sekolah_musik").removeClass("invalid_active_float");

  //About the exam

  $("#exam_location ").removeClass("invalid_active_float");

  $("#preferred_date ").removeClass("invalid_active_float");


  // Detail Group

  $("#kd_group_name").removeClass("invalid_active_float");

  $("#grp_subject").removeClass("invalid_active_float");

  if ($("input[name='exam_type']:checked").val().toLowerCase() === "digital exam") 
	{
		$("#grade_and_price_duet_digital").removeClass("errorValidation");

  	$("#grade_and_price_duet_digital").removeClass("errorValidation");
	}
	else
	{
		$("#grade_and_price_duet").removeClass("errorValidation");

  	$("#grade_and_price_choral").removeClass("errorValidation");
	}
}
