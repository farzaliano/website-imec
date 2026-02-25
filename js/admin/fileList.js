var base_url_fileList = "../function/admin/file-list/";
var base_url_file_img = "../files/";
var base_url_file = "../files/uploaded_images_and_files/";
var base_url_file_view = "/files/uploaded_images_and_files/";


// SEARCH - FILTER
$(document).ready(function()
{ 

   // Press Enter
   $('#fileListSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#fileListSearch').bind("enterKey",function(e){
   	var keyword = $('#fileListSearch').val();
   	var selectedClm = $('#fileListFilter').val();
   	var dataCount = $('#fileListDataCount').val();

   	$body = $("body");
   	$body.addClass("loading");

   	$.get(base_url_fileList + "readFileListRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,
   		selectedClm: selectedClm,
   	},function(data){
   		$('.records_content').html(data);
   		$('#fileListFilter').val(selectedClm);
   		$('#fileListDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#fileListFilter').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading");  

   	var keyword = $('#fileListSearch').val();
   	var selectedClm = $('#fileListFilter').val();
   	var dataCount = $('#fileListDataCount').val();

   	$.get(base_url_fileList + "readFileListRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,
   		selectedClm: selectedClm,
   	},function(data){
   		$('.records_content').html(data);
   		$('#fileListFilter').val(selectedClm);
   		$('#fileListDataCount').val(dataCount);
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  
   });

   $('#fileListDataCount').change(function()
   {
   	$body = $("body");
   	$body.addClass("loading"); 

   	var keyword = $('#fileListSearch').val();
   	var selectedClm = $('#fileListFilter').val();
   	var dataCount = $('#fileListDataCount').val();

   	$.get(base_url_fileList + "readFileListRecords.php",{
   		dataCount: dataCount,
   		keyword: keyword,

   	},function(data){
   		$('.records_content').html(data);
   		$('#fileListFilter').val(selectedClm);
   		$('#fileListDataCount').val(dataCount);     
   		$body.removeClass("loading");
   	})
   	.fail(function(xhr, status, error) {
   		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   	});  

   });

});


// function readURL(input,id){
// 	if(input.files && input.files[0]){
// 		var reader = new FileReader();

// 		reader.onload = function(e){
// 			$('#'+id).attr('src', e.target.result);
// 		}
// 		reader.readAsDataURL(input.files[0]);
// 	}
// }


function readRecordsFileList(halaman, keyword, selectedClm, sort, columnName, dataCount) {
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#fileListDataCount').val();
	else
		var dataCount = 5;

	$.get(base_url_fileList + "readFileListRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount: dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#fileListDataCount').val(dataCount);
		$body.removeClass("loading");
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

}


function AddRecordFileList()
{


	$body = $("body");
	$body.addClass("loading");

	var form = $('#modalFormAddFileList')[0]; 
	var formData = new FormData(form);

	var file_name = $("#fileList_name").val();

	if(file_name == "")
	{
		RemoveClassFileList(status_data_value);
		ErrorEmptyFieldFileList(status_data_value);
		$body.removeClass("loading");
		return false;
	}



      // GET IMAGE
      if ($('#fileList_file')[0].files.length)
      { 

      	var fileList_file = $('#fileList_file')[0].files[0];

      }

   // IMAGE VALIDATION
   if(fileList_file == null)
   {
   	RemoveClassFileList(status_data_value);
   	ErrorEmptyFieldFileList(status_data_value);
   	$body.removeClass("loading");
   	return false;
   }

   $('#progressBar').text('0%');
   $.ajax({
   	xhr: function() {
   		var xhr = new window.XMLHttpRequest();

   		xhr.upload.addEventListener('progress', function(e){
   			if(e.lengthComputable) {
   				var percent = Math.round((e.loaded / e.total)*100);     
   				$('#progressBar').text(percent + '%');
   			}
   		});
   		return xhr;
   	},
   	url: base_url_fileList + "addFileListRecord.php",
   	method: 'POST',
   	data: formData,
   	contentType: false,
   	processData: false,
   	success: function(response){
   		$('#progressBar').text('');
   		if (response == "success") 
   		{	
   			alert("Sukses tambah data file!");
   			$('#add_modal_fileList').modal("hide");

						// Remove CSS Class
						RemoveClassFileList(status_data_value);

						// read records again;
						readRecordsFileList();

						// clear fields from the popup
						clearRecordsFileList();

						$body.removeClass("loading");
					}
					else if (response == "ERROR_IMAGE_SIZE") 
					{
						alert("Ukuran gambar terlalu besar! Harap pilih gambar dengan ukuran tidak lebih dari 500 KB)");
						$body.removeClass("loading");
					}
					else if (response == "ERROR_FILE_SIZE") 
					{
						alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 6 MB.");
						$body.removeClass("loading");
					}
					else
					{
						alert("Gagal tambah data file!");
						$body.removeClass("loading");
					}


				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}

			});
}



function ErrorEmptyFieldFileList(status_data) {
	// if (file_name == "") 
	// {
		if(status_data == "add")
		{
			if($("#fileList_name").val() == "")
			{
				$("#fileList_name").addClass('errorValidation');
				$("#fileList_name").focus();
			}
			else
			{
				$("#fileList_file_box").addClass('errorValidation');
				$("#fileList_file").focus();
			}
			
		}
		else
		{
			$("#update_fileList_name").addClass('errorValidation');
			$("#update_fileList_name").focus();
		}  
	// }
	// else
	// {

	// 		$("#fileList_file_box").addClass('errorValidation');
	// 		$("#fileList_file").focus();


	// }

	alert("Harap isi field yang ditandai !");

}




// !!
function clearRecordsFileList()
{
	document.getElementById("modalFormViewFileList").reset();
	document.getElementById("modalFormUpdateFileList").reset();
	document.getElementById("modalFormAddFileList").reset();


}

function RemoveClassFileList(status_data) {
	
	if (status_data == "add") 
	{
		$("#fileList_name").removeClass('errorValidation');
		$("#fileList_file_box").removeClass('errorValidation');
		// $("#fileList_active_date").removeClass('errorValidation');
		// $("#fileList_expire_date").removeClass('errorValidation');
	}
	else
	{
		$("#update_fileList_name").removeClass('errorValidation');
		// $("#update_fileList_active_date").removeClass('errorValidation');
		// $("#update_fileList_expire_date").removeClass('errorValidation');

	}
}


// View data by id
function ViewDataFileList(id) {

	// Add user id to the hidden field for future usage
	// $("#update_username").val(id);
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_fileList + "readFileListDetails.php",
	{
		id:id
	},
	function (data, status) {
			// 
			// Parse json data
			var fileList = JSON.parse(data);

			// Adding existing values to the modal popup fields
			(fileList.file_name) ? $("#view_fileList_name").text(fileList.file_name)  :  $("#view_fileList_name").text("-");
			(fileList.file_info) ? $("#view_fileList_info").text(fileList.file_info)  :  $("#view_fileList_info").text("-");
			(fileList.file_category) ? $("#view_fileList_category").text(fileList.file_category)  :  $("#view_fileList_category").text("-");
			(fileList.file_url) ? $("#view_fileList_file").text(window.location.protocol + "//" + window.location.hostname + "/files/uploaded_images_and_files/" + fileList.file_url)  :  $("#view_fileList_file").text("-");
			
			// if (fileList.status == 1) 
			// {
			// 	var fileListstatus = "Aktif";
			// }
			// else if (fileList.status == 0) 
			// {
			// 	var fileListstatus = "Tidak Aktif";
			// }
			// else
			// {
			// 	var fileListstatus = "-";
			// }

			// $("#view_fileList_status").text(fileListstatus);
			// (fileList.active_date) ? $("#view_fileList_active_date").text(fileList.active_date)  :  $("#view_fileList_active_date").text("-");
			// (fileList.expire_date) ? $("#view_fileList_expire_date").text(fileList.expire_date)  :  $("#view_fileList_expire_date").text("-");
			(fileList.user_create) ? $("#view_fileList_user_create").text(fileList.user_create)  :  $("#view_fileList_user_create").text("-");
			(fileList.user_create_date) ? $("#view_fileList_user_create_date").text(fileList.user_create_date)  :  $("#view_fileList_user_create_date").text("-");
			(fileList.user_update) ? $("#view_fileList_user_update").text(fileList.user_update)  :  $("#view_fileList_user_update").text("-");
			(fileList.user_update_date) ? $("#view_fileList_user_update_date").text(fileList.user_update_date)  : $("#view_fileList_user_update_date").text("-");

			
			$body.removeClass("loading");
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
	//  Open modal popup
	$("#view_modal_fileList").modal("show");
}


function DeleteFileList(id) {

	$body = $("body");
	$body.addClass("loading");
	$.post(base_url_fileList + "checkFileListFK.php",
	{
		id:id
	},
	function (data, status) {
		if(data > 0)
		{
			alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Sertifikasi : Biaya, Tata Tertib, Prosedur, Syllabus, Syllabus Teori; Membership : Exam Result, Exam Timetable). Harap hapus dahulu data lain yang bergantung pada data ini.");
			$body.removeClass("loading");
			return false;
		}
		var conf = confirm("Anda yakin ingin menghapus data ini?");
		if (conf == true) {

			DeleteImage(id, base_url_file, "file_url", "file", "file_id");

			$.post(base_url_fileList + "deleteFileList.php", {
				id: id
			},
			function (data, status) {
			// if(data == "success")
			// {
				$body.removeClass("loading");
				alert("Sukses menghapus data !");
                  // reload fileList by using readRecords();
                  readRecordsFileList();
			  // }
			  $body.removeClass("loading");
			})
			.fail(function(xhr, status, error) {
				alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
			});
		}
		else
		{
			$body.removeClass("loading");
		}
	})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});
}

// Read record by id
function GetFileListDetails(id) {

	$body = $("body");
	$body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_fileList_id").val(id);

	$.post(base_url_fileList + "readFileListDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var fileList = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#current_fileList_file_box").show();
			$("#update_fileList_name").val(fileList.file_name);
			$("#update_fileList_info").val(fileList.file_info);
			$("#update_fileList_category").val(fileList.file_category);
			$("#current_fileList_file").text(fileList.file_url);
			$("#current_fileList_file2").val(fileList.file_url);
			// alert(fileList.status);
			// if (fileList.status == 1) 
			// {
			// 	$("#update_fileList_status").val(1);
			// }
			// else
			// {
			// 	$("#update_fileList_status").val(0);
			// }
			// // else
			// // {
			// // 	var fileListstatus = "Tidak Aktif";
			// // }
			// // $("#update_fileList_status").val(fileList.status);
			// $("#update_fileList_active_date").text(fileList.active_date);
			// $("#update_fileList_expire_date").text(fileList.expire_date);

			if(fileList.file_image)
				$('#imgFileListUpdate').attr('src', base_url_file_img+fileList.file_image);
			if(fileList.grade_exam_image)
				$('#imgCertificateExamFileListUpdate').attr('src', base_url_file_img+fileList.grade_exam_image);

			$body.removeClass("loading");
			
		})
	.fail(function(xhr, status, error) {
		alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
	});

	//  Open modal popup
	$("#update_modal_fileList").modal("show");
}

function UpdateFileListDetails() {
	$body = $("body");
	$body.addClass("loading");


	var form = $('#modalFormUpdateFileList')[0]; 
	var formData = new FormData(form);

	var file_name = $("#update_fileList_name").val();
	  // DATA VALIDATION
	  if(file_name == "")
	  {
	  	RemoveClassFileList('');
	  	ErrorEmptyFieldFileList('', file_name);
	  	$body.removeClass("loading");
	  	return false;
	  }



	  $('#progressBar').text('0%');
	  $.ajax({
	  	xhr: function() {
	  		var xhr = new window.XMLHttpRequest();

	  		xhr.upload.addEventListener('progress', function(e){
	  			if(e.lengthComputable) {
	  				var percent = Math.round((e.loaded / e.total)*100);     
	  				$('#progressBar').text(percent + '%');
	  			}
	  		});
	  		return xhr;
	  	},
	  	url: base_url_fileList + "updateFileListDetails.php",
	  	method: 'POST',
	  	data: formData,
	  	contentType: false,
	  	processData: false,
	  	success: function(response){
	  		$('#progressBar').text('');
	  		if (response == "success")
	  		{	

	  			alert("Sukses ubah data File!");
						// Validation Success
						// close the pop up
						$("#update_modal_fileList").modal("hide");
						
						// Remove CSS Class
						RemoveClassFileList('');

						// read records again;
						readRecordsFileList();



						// clear fields from the popup
						clearRecordsFileList();
						$body.removeClass("loading");
					}
					else if (response == "ERROR_IMAGE_SIZE") 
					{
						alert("Ukuran gambar terlalu besar! Harap pilih gambar dengan ukuran tidak lebih dari 500 KB.");
						$body.removeClass("loading");
					}
					else if (response == "ERROR_FILE_SIZE") 
					{
						alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 6 MB.");
						$body.removeClass("loading");
					}
					else
					{
						alert("Gagal ubah data File!");
						$body.removeClass("loading");
					}
				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}

			})

	}



	function sortFileList(n) {
		var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
		table = document.getElementById("fileListTable");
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

