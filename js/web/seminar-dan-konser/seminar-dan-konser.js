	var base_url = "function/web/seminar-dan-konser/";

	function check(id_seminar, nama_seminar, id_menu, nama_menu) {

		$('#kategori').val(nama_menu);
		$('#kategori_id').val(id_menu);
		$('#seminar_name').val(nama_seminar);
		$('#seminar_id').val(id_seminar);
	}

	// Send Email
	function SendEmail() 
	{
		$body = $("body");
		$body.addClass("loading"); 

		//get values
	    var kategori = $('#kategori').val();
	    var seminar = $('#seminar_name').val();

	    var nama = $('#name').val();
	    var email = $('#email').val();
	    var telp = $('#phone_number').val();
	    var date = $('#register_date').val();

		// Send Email
		$.post(base_url + "notifikasi_email_seminar.php", {
			kategori: kategori,
			seminar: seminar,
			nama: nama,
			email: email,
			telp: telp,
			date: date

		}, function(data, status){
	      		if(data == "success")
	            {
					Swal.fire({
					  type: 'success',
					  title: 'Registrasi Sukses',
					  text: 'Sukses melakukan registrasi, Terima kasih'
					});
	            }
	      		else
	            {
					Swal.fire({
					  type: 'error',
					  title: 'Registrasi Gagal',
					  text: 'Gagal melakukan registrasi, Silahkan coba kembali'
					});
				}
				$body.removeClass("loading");
			})
	        .fail(function(xhr, status, error) {
	            
	            $body.removeClass("loading");
	            
				Swal.fire({
				  type: 'error',
				  title: status,
				  text: 'Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website'
				});
	        });
	}


	function AddRecord() {
		
	    var id = $('#kategori_id').val();
	    var seminar_id = $('#seminar_id').val();

	    var nama = $('#name').val();
	    var email = $('#email').val();
	    var telp = $('#phone_number').val();
	    var date = $('#register_date').val();

	    $body = $("body");
		$body.addClass("loading"); 
		$.post(base_url + "addForm.php",{
		    	id: id,
		    	seminar_id,
		    	nama: nama,
		    	email: email,
		    	telp: telp,
		    	date: date
		    },function(data){
		    		if(data == "ERROR_FIELD_NULL")
					{
						// Remove CSS Class
						RemoveClass('');

						ErrorEmptyField(nama, email, telp, data);
						$body.removeClass("loading");
					}
					else if(data == "ERROR_EMAIL_FORMAT")
					{
						// Remove CSS Class
						RemoveClass();

						EmailNotValid(data);
						$body.removeClass("loading");
					}
					else if (data == "success")
					{	
						SendEmail();
						// alert("Sukses registrasi, harap tunggu untuk informasi selanjutnya.");
						// Validation Success
						// close the pop up
						$("#add_modal").modal("hide");

						// Remove CSS Class
						RemoveClass();
		         		
		         		document.getElementById("modalForm").reset();

					}
					else if (data == "failed"){
						Swal.fire({
						  type: 'error',
						  title: 'Registrasi Gagal',
						  text: 'Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.'
						});
						$body.removeClass("loading");
					}
					else
					{
						Swal.fire({
						  type: 'error',
						  title: 'Registrasi Gagal',
						  text: 'Terjadi kesalahan ketika melakukan registrasi, harap ulangi kembali beberapa saat lagi.'
						});
						$body.removeClass("loading");
					}
		    })
            .fail(function(xhr, status, error) {
                
                $body.removeClass("loading");
                
				Swal.fire({
				  type: 'error',
				  title: status,
				  text: 'Terjadi kesalahan pada website, harap clear cache kemudian refresh kembali website'
				});
            });
	}

	$(document).ready(function() {
		// $('p img').addClass('img-fluid');
		$('a[href^="#"]').on('click',function (e) {
		    // e.preventDefault();

		    var target = this.hash,
		    $target = $(target);

		   $('html, body').stop().animate({
		     'scrollTop': $target.offset().top
		    }, 900, 'swing', function () {
		     window.location.hash = target;
		    });
		});
	});

	$(window).scroll(function() {
			var scrollDistance = $(window).scrollTop();
			
			// Assign active class to nav links while scolling
			$('.seminar-dan-konser-menu').each(function(i) {
					if ($(this).position().top-50 <= scrollDistance) {
							$('.content-lv2 .sidebar ul li a.active_navbar').removeClass('active_navbar');
							$('.content-lv2 .sidebar ul li a').eq(i).addClass('active_navbar');
					}
			});
	}).scroll();	



	// ERROR VALIDATION
	function ErrorEmptyField(nama, email, phone, data) {
			
				if (nama == "") 
				{
					$("#name").addClass('errorValidation');
					$("#name").focus();
				}

				if(email == "")
				{
					$("#email").addClass('errorValidation');
					$("#email").focus();
				}

				if(phone == "")
				{
						$("#phone_number").addClass('errorValidation');
						$("#phone_number").focus();
				}

				Swal.fire({
				  type: 'error',
				  title: 'Field Kosong',
				  text: 'Harap isi field yang kosong'
				});
	}

	function EmailNotValid(data) {
			
			if (data == "ERROR_EMAIL_FORMAT") 
			{
				$("#email").addClass('errorValidation');
				$("#email").focus();
				
				Swal.fire({
				  type: 'error',
				  title: 'Format Email Tidak Cocok',
				  text: 'Gunakan format email yang benar seperti berikut example@example.com'
				});
			}
	}


	function RemoveClass() {
		
			$("#name").removeClass('errorValidation');
			$("#email").removeClass('errorValidation');
			$("#phone_number").removeClass('errorValidation');
	}