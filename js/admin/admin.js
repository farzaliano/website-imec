var base_url = "../function/admin/";
var base_url_function = "../function/";
var status_data_value = "add";


// Check validate password
$(document).ready(function () {
	$("#add_modal").on('hidden.bs.modal', function () {
		
		clearRecords();
		validatePassword();
	});

	$("#update_modal").on('hidden.bs.modal', function () {
		
		$("#update_password").val("");
		$("#update_password2").val("");
		validatePassword();
	});

	$(".message").hide();

	$("#password").keyup(function()
	{
		validatePassword();
	});

      
	$("#update_password").keyup(function()
	{
		validatePassword();
	});

	// Press Enter
	$('#adminSearch').keyup(function(e){
		if(e.keyCode == 13)
		{
			$(this).trigger("enterKey");
		}
	});
	$('#adminSearch').bind("enterKey",function(e){

		$body = $("body");
		$body.addClass("loading");

		var keyword = $('#adminSearch').val();
		var selectedClm = $('#adminFilter').val();

		$.get(base_url + "readRecords.php",{
			keyword: keyword,
			selectedClm: selectedClm
		},function(data){
			$('.records_content').html(data);
			$('#adminFilter').val(selectedClm);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});

	$('#adminFilter').change(function()
	{
		$body = $("body");
		$body.addClass("loading");

		var keyword = $('#adminSearch').val();
		var selectedClm = $('#adminFilter').val();

		$.get(base_url + "readRecords.php",{
			keyword: keyword,
			selectedClm: selectedClm
		},function(data){
			$('.records_content').html(data);
			$('#adminFilter').val(selectedClm);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
});

function isNumberKey(evt){
	var charCode = (evt.which) ? evt.which : event.keyCode
	if (charCode > 31 && (charCode < 48 || charCode > 57))
		return false;
	return true;
}

function validatePassword() {
	$('#password_validation_message').show();
	var upperCaseLetters = /[A-Z]/g;
	var lowerCaseLetters = /[a-z]/g;
	var numbers = /[0-9]/g;

	if($("#password").val() !== "" || $("#update_password").val() !== "")
	{
		$(".warning").text("Password must contain upper case letters");
		$(".warning1").text("Password must contain lower case letters");
		$(".warning2").text("Password must contain number");
		$(".warning3").text("Password must contain atleast 8 letters");

		$(".message").show();
		$(".warning1").show();
		$(".warning2").show();
		$(".warning3").show();

		if($("#password").val().match(upperCaseLetters) || $("#update_password").val().match(upperCaseLetters))
		{	
			$(".warning").removeClass('invalid');
			$(".warning").addClass('valid');
			$("#password").removeClass('errorValidation');
			$("#password2").removeClass('errorValidation');
			$("#update_password").removeClass('errorValidation');
			$("#update_password2").removeClass('errorValidation');
		}
		else
		{
			$(".warning").removeClass('valid');
			$(".warning").addClass('invalid');
		}

		if($("#password").val().match(lowerCaseLetters) || $("#update_password").val().match(lowerCaseLetters))
		{	
			$(".warning1").removeClass('invalid');
			$(".warning1").addClass('valid');
			$("#password").removeClass('errorValidation');
			$("#password2").removeClass('errorValidation');
			$("#update_password").removeClass('errorValidation');
			$("#update_password2").removeClass('errorValidation');
		}
		else
		{
			$(".warning1").removeClass('valid');
			$(".warning1").addClass('invalid');
		}

		if($("#password").val().match(numbers) || $("#update_password").val().match(numbers))
		{	
			$(".warning2").removeClass('invalid');
			$(".warning2").addClass('valid');	
			$("#password").removeClass('errorValidation');
			$("#password2").removeClass('errorValidation');
			$("#update_password").removeClass('errorValidation');
			$("#update_password2").removeClass('errorValidation');
		}
		else
		{
			$(".warning2").removeClass('valid');
			$(".warning2").addClass('invalid');
		}

		if($("#password").val().length > 7 || $("#update_password").val().length > 7)
		{	
			$(".warning3").removeClass('invalid');
			$(".warning3").addClass('valid');	
			$("#password").removeClass('errorValidation');
			$("#password2").removeClass('errorValidation');
			$("#update_password").removeClass('errorValidation');
			$("#update_password2").removeClass('errorValidation');
		}
		else
		{
			$(".warning3").removeClass('valid');
			$(".warning3").addClass('invalid');
		}

		if(($("#password").val().match(upperCaseLetters) && $("#password").val().match(lowerCaseLetters)
			&& $("#password").val().match(numbers) && $("#password").val().length > 7) ||
			($("#update_password").val().match(upperCaseLetters) && $("#update_password").val().match(lowerCaseLetters)
				&& $("#update_password").val().match(numbers) && $("#update_password").val().length > 7))
		{
			$(".warning").text("correct password format");
			$(".warning1").hide();
			$(".warning2").hide();
			$(".warning3").hide();
			$("#password").removeClass('errorValidation');
			$("#password2").removeClass('errorValidation');
			$("#update_password").removeClass('errorValidation');
			$("#update_password2").removeClass('errorValidation');
		}
	}
	else if($("#password").val() == "" || $("#update_password").val() == "")
	{
		$(".message").hide();
	}
}


function clearRecords()
{
	var now = new Date();

	var day = ("0" + now.getDate()).slice(-2);
	var month = ("0" + (now.getMonth() + 1)).slice(-2);

	var today = now.getFullYear()+"-"+(month)+"-"+(day) ;

	//id - add
	$("#username").val("");
	$("#password").val("");
	$("#password2").val("");
	$("#level_admin").val("0");

	//information
	$("#first_name").val("");
	$("#last_name").val("");
	$("#email").val("");
	$("#gender").val("Male");
	$("#birthplace").val("");
	$("#birthdate").val(today);
	$("#address").val("");
	$("#phone_number").val("");
	$("#user_create_date").val("");
	$("#user_update_date").val("");

	//id - update
	$("#update_password").val("");
	$("#update_password2").val("");

  	//id - lupa password
  	$("#forget_username").val("");
  }

  function GetPassword() 
  {
  	$body = $("body");
  	$body.addClass("loading"); 

	//get values
	//id
	var username = $("#forget_username").val();
	
	// Add record
	$.post(base_url + "getPassword.php", {
		username: username

	}, function(data, status){

		if(data == "success")
		{
			alert("Suskes kirim email, silahkan cek email untuk reset password");
			clearRecords();
			$("#forget_modal").modal("hide");
		}
		else if(data == "nouser")
		{
			alert("Username tidak terdaftar");
			clearRecords();
		}
		else if(data == "failed")
		{
			alert("Gagal mengirim email, terjadi kesalahan!");
		}
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Send Email
function SendEmail() 
{
	$body = $("body");
	$body.addClass("loading"); 

	//get values
	//id
	var username = $("#username").val();
	var first_name = $("#first_name").val();
	var last_name = $("#last_name").val();
	var email = $("#email").val();

	// Send Email
	$.post(base_url + "sendEmail.php", {
		username: username,
		first_name: first_name,
		last_name: last_name,
		email: email

	}, function(data, status){

		if(data == "success")
		{
			alert("Sukses kirim email, silahkan cek email " + email + " untuk mengaktifkan ID");
		}
		else
		{
			alert("Gagal mengirim email, terjadi kesalahan!");
		}
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function ReSendEmail(username, first_name, last_name, email) 
{
	$body = $("body");
	$body.addClass("loading");

	// Send Email
	$.post(base_url + "sendEmail.php", {
		username: username,
		first_name: first_name,
		last_name: last_name,
		email: email

	}, function(data, status){

		if(data == "success")
		{
			alert("Sukses kirim email, silahkan cek email " + email + " untuk mengaktifkan ID");
		}
		else
		{
			alert("Gagal mengirim email, terjadi kesalahan!");
		}

		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function AddRecord() 
{
	$body = $("body");
	$body.addClass("loading"); 

	//get values
	//id
	var username = $("#username").val();
	var password = $("#password").val();
	var password2 = $("#password2").val();
	var status_id = $("#status_id").val();
	var level_admin = $("#level_admin").val();

	//information
	var first_name = $("#first_name").val();
	var last_name = $("#last_name").val();
	var email = $("#email").val();
	var gender = $("#gender").val();
	var birthplace = $("#birthplace").val();
	var birthdate = $("#birthdate").val();
	var address = $("#address").val();
	var phone_number = $("#phone_number").val();
	var user_create_date = $("#user_create_date").val();
	var user_update_date = $("#user_update_date").val();


	// Add record
	$.post(base_url + "addRecord.php", {
		username: username,
		password: password,
		password2: password2,
		level_admin: level_admin,
		status_id: status_id,
		first_name: first_name,
		last_name: last_name,
		email: email,
		gender: gender,
		birthplace: birthplace,
		birthdate: birthdate,
		address: address,
		phone_number: phone_number,
		user_create_date: user_create_date,
		user_update_date: user_update_date
	}, function(data, status){

			// Validation
			if(data == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				ErrorEmptyField(status_data_value, username, password, email, first_name, birthplace, address,phone_number, data);
			}
			else if (data == "ERROR_USERNAME_EXIST") 
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				ErrorIDExist(status_data_value, data);
			}
			else if (data == "ERROR_EMAIL_EXIST") 
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				ErrorEmailExist(status_data_value, data);
			}
			else if(data == "ERROR_PASSWORD_FORMAT")
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				PasswordNotValid(status_data_value, data);
			} 
			else if (data == "ERROR_PASSWORD_NOT_MATCHING")
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				PasswordNotMatch(status_data_value, data);
			}
			else if(data == "ERROR_EMAIL_FORMAT")
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				EmailNotValid(status_data_value, data);
			}
			else if (data == "ERROR_DATE_FORMAT") 
			{
				// Remove CSS Class
				RemoveClass(status_data_value);
				DateNotValid(status_data_value, data);
			}
			else if (data == "success")
			{	
				alert("Success tambah data " + first_name);
				// Validation Success
				// close the pop up
				$('#add_modal').modal("hide");
				
				// Remove CSS Class
				RemoveClass(status_data_value);

				// read records again;
				readRecords();

				SendEmail(); 

				// clear fields from the popup
				clearRecords();
			}
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function DeleteUser(id) {

	$body = $("body");
	
	var conf = confirm("Are you sure, do you really want to delete User?");
	if (conf == true) {

		$body.addClass("loading"); 

		$.post(base_url + "deleteUser.php", {
			id: id
		},
		function (data, status) {

			if(data == "success")
			{
				alert("Sukses hapus data!");
                  // reload Users by using readRecords();
                  readRecords();
              }
              $body.removeClass("loading");
          })
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	}
}

// Read records
function readRecords(halaman, keyword, selectedClm, sort, columnName) {	
	$body = $("body");
	$body.addClass("loading"); 
	$.get(base_url + "readRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName
	},
	function (data, status) {            
		$(".records_content").html(data);
		$('#adminFilter').val(selectedClm);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	
}

function readRecords2(halaman, keyword, selectedClm, sort, columnName) {	
	$.get("../modal/admin/modalAdmin.php", {
	},
	function (data, status) {
		$("#active_modals").html(data);
		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading"); 
		$.get(base_url + "readRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName
		},
		function (data, status) {            
			$(".records_content").html(data);
			$('#adminFilter').val(selectedClm);
			$body.removeClass("loading");
		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	});
}

function readRecordsTimer(halaman, keyword, selectedClm, sort, columnName) {	

	$.get(base_url + "readRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName
	},
	function (data, status) {            
		$(".records_content").html(data);
		$('#adminFilter').val(selectedClm);
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// View data by id
function ViewData(id) {

	$body = $("body");
	$body.addClass("loading"); 

	// Add user id to the hidden field for future usage
	$("#update_username").val(id);
	
	$.post(base_url + "readUserDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var user = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#view_username").text(user.username);

			if (user.level_admin == 0) 
			{
				var level_admin = "Root";
				$("#view_level_admin").text(level_admin);
			}
			else if (user.level_admin == 1) 
			{
				var level_admin = "Admin";
				$("#view_level_admin").text(level_admin);
			}
			else
			{
				$("#view_level_admin").text("-");
			}

			if (user.status_id == 0) 
			{
				var status_id = "Not Activated";
				$("#view_status_id").text(status_id);
			}
			else if (user.status_id == 1) 
			{
				var status_id = "Activated";
				$("#view_status_id").text(status_id);
			}
			else
			{
				$("#view_status_id").text("-");
			}

			//information
			(user.first_name) ? $("#view_first_name").text(user.first_name)  :  $("#view_first_name").text("-");

			(user.last_name) ? $("#view_last_name").text(user.last_name)  :  $("#view_last_name").text("-");
			(user.email) ? $("#view_email").text(user.email)  :  $("#view_email").text("-");
			(user.gender) ? $("#view_gender").text(user.gender)  :  $("#view_gender").text("-");
			(user.birthplace) ? $("#view_birthplace").text(user.birthplace)  :  $("#view_birthplace").text("-");

			(user.birthdate) ? $("#view_birthdate").text(user.birthdate)  :  $("#view_birthdate").text("-");
			(user.address) ? $("#view_address").text(user.address)  :  $("#view_address").text("-");
			(user.phone_number) ? $("#view_phone_number").text(user.phone_number)  :  $("#view_phone_number").text("-");
			(user.user_create) ? $("#view_user_create").text(user.user_create)  :  $("#view_user_create").text("-");

			(user.user_create_date) ? $("#view_user_create_date").text(user.user_create_date)  :  $("#view_user_create_date").text("-");
			(user.user_update) ? $("#view_user_update").text(user.user_update)  :  $("#view_user_update").text("-");
			(user.user_update_date) ? $("#view_user_update_date").text(user.user_update_date)  :  $("#view_user_update_date").text("-");

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#view_modal").modal("show");
}

// Read record by id
function GetUserDetails(id) {

	$body = $("body");
	$body.addClass("loading"); 

	// Add user id to the hidden field for future usage
	$("#update_username").val(id);

	/*SHOW/HIDE FIELD BASED ON ADMIN LEVEL*/
		// Activate / Deactivate password
		$("#password_validation_message").hide();
		$.post(base_url + "EnableEdit.php",
		{
			id:id
		},
		function (data, status) {

			if(data == "enable_all")
			{
				$("#update_password").show();
				$("#update_password2").show();
				$("#lbl_update_password").show();
				$("#lbl_update_password2").show();
				// $("#password_validation_message").show();
				$("#update_level_admin_box").show();
			}
			else if(data == "enable")
			{
				$("#update_password").show();
				$("#update_password2").show();
				$("#lbl_update_password").show();
				$("#lbl_update_password2").show();
				// $("#password_validation_message").show();		
				$("#update_level_admin_box").hide();
			}
			else
			{
				$("#update_password").hide();
				$("#update_password2").hide();
				$("#lbl_update_password").hide();
				$("#lbl_update_password2").hide();
				// $("#password_validation_message").hide();	
				$("#update_level_admin_box").hide();
			}
			$body.removeClass("loading");

		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	// }
	$.post(base_url + "readUserDetails.php",
	{
		id:id,
	},
	function (data, status) {

			// Parse json data
			var user = JSON.parse(data);

			// Assing existing values to the modal popup fields
			$("#update_adm_id").val(user.id);
			$("#update_username").val(user.username);
			$("#update_label_username").text(user.username);
			$("#update_level_admin").val(user.level_admin);

			//information
			$("#update_first_name").val(user.first_name);
			$("#update_last_name").val(user.last_name);
			$("#update_email").val(user.email);
			$("#update_gender").val(user.gender);
			$("#update_level_admin").val(user.level_admin);
			$("#update_birthplace").val(user.birthplace);
			$("#update_birthdate").val(user.birthdate);
			$("#update_address").val(user.address);
			$("#update_phone_number").val(user.phone_number);
			// $("#update_user_update_date").val(user.user_update_date);
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
	//  Open modal popup
	$("#update_modal").modal("show");
}

// Read record by id
function GetUserOwnDetails(id) {

	$body = $("body");
	$body.addClass("loading"); 
	var get_status = true;

	// Add user id to the hidden field for future usage
	$("#update_username").val(id);

	/*SHOW/HIDE FIELD BASED ON ADMIN LEVEL*/
		// Activate / Deactivate password
		$("#password_validation_message").hide();
		$.post(base_url + "EnableEdit.php",
		{
			id:id
		},
		function (data, status) {

			if(data == "enable_all")
			{
				$("#update_password").show();
				$("#update_password2").show();
				$("#lbl_update_password").show();
				$("#lbl_update_password2").show();
				$("#update_level_admin_box").hide();
				// $("#password_validation_message").show();
				// $("#update_level_admin_box").show();
			}
			else if(data == "enable")
			{
				$("#update_password").show();
				$("#update_password2").show();
				$("#lbl_update_password").show();
				$("#lbl_update_password2").show();
				// $("#password_validation_message").show();		
				$("#update_level_admin_box").hide();
			}
			else
			{
				$("#update_password").hide();
				$("#update_password2").hide();
				$("#lbl_update_password").hide();
				$("#lbl_update_password2").hide();
				// $("#password_validation_message").hide();	
				$("#update_level_admin_box").hide();
			}
			$body.removeClass("loading");

		})
		.fail(function(xhr, status, error) {
			alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
		});
	// }
	$.post(base_url + "readUserDetails.php",
	{
		id:id,
		get_status:get_status
	},
	function (data, status) {

			// Parse json data
			var user = JSON.parse(data);

			// Assing existing values to the modal popup fields
			$("#update_adm_id").val(user.id);
			$("#update_username").val(user.username);
			$("#update_label_username").text(user.username);
			$("#update_level_admin").val(user.level_admin);

			//information
			$("#update_first_name").val(user.first_name);
			$("#update_last_name").val(user.last_name);
			$("#update_email").val(user.email);
			$("#update_gender").val(user.gender);
			$("#update_level_admin").val(user.level_admin);
			$("#update_birthplace").val(user.birthplace);
			$("#update_birthdate").val(user.birthdate);
			$("#update_address").val(user.address);
			$("#update_phone_number").val(user.phone_number);
			// $("#update_user_update_date").val(user.user_update_date);
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	}); 
	//  Open modal popup
	$("#update_modal").modal("show");
}

// TWO FA
// View data by id
function ViewTwofa(id) {

	$body = $("body");
	$body.addClass("loading"); 

	$("#update_user_update_twofa").val(id);
	//  Open modal popup
	$("#twofa_modal").modal("show");
	
	$body.removeClass("loading");

}

// Save data by id
function saveToken(token) {

	$body = $("body");
	$body.addClass("loading"); 

	//information
	var update_user_update_twofa = $("#update_user_update_twofa").val();
	var user_update_date = $("#update_user_update_date_twofa").val();

	// Add record
	$.post(base_url + "saveToken.php", {
		username: update_user_update_twofa,
		token: token,
		user_update_date: user_update_date
	}, function(data, status){
			console.log(data);
			// Validation
			if (data == "success")
			{	
				alert("Success mengaktifkan 2FA untuk user " + update_user_update_twofa);

				// read records again;
				// readRecords();
				location.reload();
			}
			else
			{
				alert("Error: Harap Refresh website dan coba kembali atau hubungi pihak yang bersangkutan1.");
			}

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan2.");
	});
}

// Delete data by id
function deleteToken() {

	$body = $("body");
	$body.addClass("loading"); 

	//information
	var update_user_update_twofa = $("#update_user_update_twofa").val();
	var user_update_date = $("#update_user_update_date_twofa").val();

	// Add record
	$.post(base_url + "deleteToken.php", {
		username: update_user_update_twofa,
		user_update_date: user_update_date
	}, function(data, status){
			console.log(data);
			// Validation
			if (data == "success")
			{	
				alert("Success mendisable 2FA untuk user " + update_user_update_twofa);

				// read records again;
				readRecords();
				location.reload();
			}
			else
			{
				alert("Error: Harap Refresh website dan coba kembali atau hubungi pihak yang bersangkutan.");
			}

			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

function UpdateUserDetails() {
	
	$body = $("body");
	$body.addClass("loading"); 

	//get values
	//id
	var update_adm_id = $("#update_adm_id").val();
	var update_username = $("#update_username").val();
	var update_password = $("#update_password").val();
	var update_password2 = $("#update_password2").val();
	var update_level_admin = $("#update_level_admin").val();

	//information
	var update_first_name = $("#update_first_name").val();
	var update_last_name = $("#update_last_name").val();
	var update_email = $("#update_email").val();
	var update_gender = $("#update_gender").val();
	var update_birthplace = $("#update_birthplace").val();
	var update_birthdate = $("#update_birthdate").val();
	var update_address = $("#update_address").val();
	var update_phone_number = $("#update_phone_number").val();
	var update_user_update = $("#update_user_update").val();
	var update_user_update_date = $("#update_user_update_date").val();

	// Update details by requesting to the server using AJAX
	$.post(base_url + "updateUserDetails.php", 
	{
		update_adm_id: update_adm_id,
		update_username: update_username,
		update_password: update_password,
		update_password2: update_password2,
		update_level_admin: update_level_admin,
		update_first_name: update_first_name,
		update_last_name: update_last_name,
		update_email: update_email,
		update_gender: update_gender,
		update_birthplace: update_birthplace,
		update_birthdate: update_birthdate,
		update_address: update_address,
		update_phone_number: update_phone_number,
		update_user_update: update_user_update,
		update_user_update_date: update_user_update_date
	},
	function (data, status) {
			// Validation
			if(data == "ERROR_FIELD_NULL")
			{
				// Remove CSS Class
				RemoveClass('');

				ErrorEmptyField('', update_username, update_password, update_email, update_first_name, update_birthplace, update_address,update_phone_number, data);
			}
			else if(data == "ERROR_PASSWORD_FORMAT")
			{
				// Remove CSS Class
				RemoveClass('');

				PasswordNotValid('', data);
			} 
			else if (data == "ERROR_PASSWORD_NOT_MATCHING")
			{
				// Remove CSS Class
				RemoveClass('');

				PasswordNotMatch('', data);
			}
			else if (data == "ERROR_EMAIL_EXIST") 
			{
				// Remove CSS Class
				RemoveClass(status_data_value);

				ErrorEmailExist(status_data_value, data);
			}
			else if(data == "ERROR_EMAIL_FORMAT")
			{
				// Remove CSS Class
				RemoveClass('');

				EmailNotValid('', data);
			}
			else if (data == "ERROR_DATE_FORMAT") 
			{
				// Remove CSS Class
				RemoveClass('');
				DateNotValid('', data);
			}

			else if (data == "success")
			{	
				alert("Sukses ubah data " + update_first_name);
				// Validation Success
				// close the pop up
				$("#update_modal").modal("hide");

				// Remove CSS Class
				RemoveClass('');

				// read records again;
				if(update_level_admin == 0)
				{
					readRecords();
				}
				else
				{
					GetUserDetails(update_username,'own_profile');
				}
                // clear fields from the popup
                clearRecords();
            }
            else if (data == "failed"){
            	alert("Failed to update data!");
            }
            $body.removeClass("loading");
        })
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}


function sortAdmin(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("adminTable");
	switching = true;

	sort = "asc"; 

	while (switching) {

		switching = false;
		rows = table.rows;

		for (i = 1; i < (rows.length - 1); i++) {

			shouldSwitch = false;

			x = rows[i].getElementsByTagName("TD")[n];
			y = rows[i + 1].getElementsByTagName("TD")[n];

			if (sort == "asc") {
				if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {

					shouldSwitch= true;
					break;
				}
			} else if (sort == "desc") {
				if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {

					shouldSwitch = true;
					break;
				}
			}
		}
		if (shouldSwitch) {
			rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
			switching = true;
			switchcount ++;    
		} else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && sort == "asc") {
      	sort = "desc";
      	switching = true;
      }
  }
}
}



// ERROR VALIDATION
function ErrorEmptyField(status_data, username, password, email, first_name, birthplace, address,phone_number, data) {

	if(data == "ERROR_FIELD_NULL")
	{
		if (username == "") 
		{
			if(status_data == "add")
			{
				$("#username").addClass('errorValidation');
				$("#username").focus();
			}
			else
			{
				$("#update_username").addClass('errorValidation');
				$("#update_username").focus();
			}	
		}

		if(status_data == "add")
		{
			if(password == "")
			{
				$("#password").addClass('errorValidation');
				$("#password").focus();
			}
		}

		if(email == "")
		{
			if(status_data == "add")
			{
				$("#email").addClass('errorValidation');
				$("#email").focus();
			}
			else
			{
				$("#update_email").addClass('errorValidation');
				$("#update_email").focus();
			}
		}

		if(first_name == "")
		{
			if(status_data == "add")
			{
				$("#first_name").addClass('errorValidation');
				$("#first_name").focus();
			}
			else
			{
				$("#update_first_name").addClass('errorValidation');
				$("#update_first_name").focus();
			}
		}

		if(birthplace == "")
		{
			if(status_data == "add")
			{
				$("#birthplace").addClass('errorValidation');
				$("#birthplace").focus();
			}
			else
			{
				$("#update_birthplace").addClass('errorValidation');
				$("#update_birthplace").focus();
			}
		}

		if(address == "")
		{
			if(status_data == "add")
			{
				$("#address").addClass('errorValidation');
				$("#address").focus();
			}
			else
			{
				$("#update_address").addClass('errorValidation');
				$("#update_address").focus();
			}
		}

		if(phone_number == "")
		{
			if(status_data == "add")
			{
				$("#phone_number").addClass('errorValidation');
				$("#phone_number").focus();
			}
			else
			{
				$("#update_phone_number").addClass('errorValidation');
				$("#update_phone_number").focus();
			}
		}

		alert("Please don't leave empty field");
	}
}

function ErrorIDExist(status_data, data) {

	if (data == "ERROR_USERNAME_EXIST") 
	{
		if(status_data == "add")
		{
			$("#username").addClass('errorValidation');
			$("#username").focus();
			alert("Username telah terdaftar!");
		}
		else
		{
			$("#update_username").addClass('errorValidation');
			$("#update_username").focus();
			alert("Username telah terdaftar!");
		}

	}
}

function ErrorEmailExist(status_data, data) {

	if (data == "ERROR_EMAIL_EXIST") 
	{
		if(status_data == "add")
		{
			$("#email").addClass('errorValidation');
			$("#email").focus();
			alert("Email telah terdaftar!");	
		}
		else
		{
			$("#update_email").addClass('errorValidation');
			$("#update_email").focus();
			alert("Email telah terdaftar!");	
		}
	}
}

function PasswordNotMatch(status_data, data) {

	if (data == "ERROR_PASSWORD_NOT_MATCHING") 
	{
		if (status_data == "add") 
		{
			$("#password").addClass('errorValidation');
			$("#password2").addClass('errorValidation');
			$("#password").focus();
			alert("Password did not match!");
		}
		else
		{
			$("#update_password").addClass('errorValidation');
			$("#update_password2").addClass('errorValidation');
			$("#update_password").focus();
			alert("Password did not match!");
		}

	}
}

function EmailNotValid(status_data, data) {

	if (data == "ERROR_EMAIL_FORMAT") 
	{
		if(status_data == "add")
		{
			$("#email").addClass('errorValidation');
			$("#email").focus();
			alert("Please input correct email!");
		}
		else
		{
			$("#update_email").addClass('errorValidation');
			$("#update_email").focus();
			alert("Please input correct email!");
		}
	}
}

function PasswordNotValid(status_data, data) {

	if (data == "ERROR_PASSWORD_FORMAT") 
	{
		if (status_data == "add") 
		{
			$("#password").addClass('errorValidation');
			$("#password").focus();
			alert("Please input correct password format!");
		}
		else
		{
			$("#update_password").addClass('errorValidation');
			$("#update_password").focus();
		}
	}
}

function DateNotValid(status_data, data) {

	if (data == "ERROR_DATE_FORMAT") 
	{
		if (status_data == "add") 
		{
			$("#birthdate").addClass('errorValidation');
			$("#birthdate").focus();
			alert("Please input correct date!");
		}
		else
		{
			$("#update_birthdate").addClass('errorValidation');
			$("#update_birthdate").focus();
			alert("Please input correct date!");
		}

	}
}

function RemoveClass(status_data) {
	
	if (status_data == "add") 
	{
		$("#username").removeClass('errorValidation');
		$("#password").removeClass('errorValidation');
		$("#password2").removeClass('errorValidation');
		$("#email").removeClass('errorValidation');
		$("#first_name").removeClass('errorValidation');
		$("#birthplace").removeClass('errorValidation');
		$("#birthdate").removeClass('errorValidation');
		$("#address").removeClass('errorValidation');
		$("#phone_number").removeClass('errorValidation');
	}
	else
	{
		$("#update_username").removeClass('errorValidation');
		$("#update_password").removeClass('errorValidation');
		$("#update_password2").removeClass('errorValidation');
		$("#update_email").removeClass('errorValidation');
		$("#update_first_name").removeClass('errorValidation');
		$("#update_birthplace").removeClass('errorValidation');
		$("#update_birthdate").removeClass('errorValidation');
		$("#update_address").removeClass('errorValidation');
		$("#update_phone_number").removeClass('errorValidation');
	}

}

