var base_url = "function/web/sertifikasi/";

// Read records nav menu
function readRecordClassical() {
	$body = $("body");
	$body.addClass("loading"); 

   $.get(base_url + "instrument.php", {},
        function (data, status) {         
			$(".flex-instrument").html(data);
			$body.removeClass("loading");
        })
        .fail(function(xhr, status, error) {
            Swal.fire({
              type: 'error',
              title: status,
              text: 'Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website'
            });
        });
}