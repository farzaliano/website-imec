var base_url_examSchedule = "../function/admin/exam-schedule/";
var base_url_function = "../function/";
var base_url_examSchedule_img = "../img/exam_schedule/";


// $(document).ready(function()
// { 

	$('#update_modal_examSchedule').on('hidden.bs.modal', function () {
		clearRecordsExamSchedule();
	})

	$('#view_modal_examSchedule').on('hidden.bs.modal', function () {
		clearRecordsExamSchedule();
	})

	$('#sort_modal_examSchedule').on('shown.bs.modal', function () {

    $body = $("body");
    $body.addClass("loading");

    var category = $('#categoryExamSchedule').val();
    $.get("../function/admin/exam-schedule/readExamScheduleOrder.php", {
     category:category,
   },
   function (data, status) {
     $("#table_examSchedule_order").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

	$('#sort_modal_examSchedule').on('hidden.bs.modal', function () {
		var category = $('#categoryExamSchedule').val();
		readRecordsExamSchedule(category);
	})


   // Press Enter
   $('#examScheduleSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#examScheduleSearch').bind("enterKey",function(e){
   	
    $body = $("body");
    $body.addClass("loading");

    revenueId = revenue_id_global;
    var keyword = $('#examScheduleSearch').val();
    var selectedClm = $('#examScheduleFilter').val();
    var dataCount = $('#examScheduleDataCount').val();
    var category = $('#categoryExamSchedule').val();

    $.get(base_url_examSchedule + "readExamScheduleRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#examScheduleFilter').val(selectedClm);
     $('#examScheduleDataCount').val(dataCount);
     $('#categoryExamSchedule').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });

   // COLUMN FILTER
   $('#examScheduleFilter').change(function()
   {

    $body = $("body");
    $body.addClass("loading"); 

    revenueId = revenue_id_global;
    var keyword = $('#examScheduleSearch').val();
    var selectedClm = $('#examScheduleFilter').val();
    var dataCount = $('#examScheduleDataCount').val();
    var category = $('#categoryExamSchedule').val();

    $.get(base_url_examSchedule + "readExamScheduleRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#examScheduleFilter').val(selectedClm);
     $('#examScheduleDataCount').val(dataCount);
     $('#categoryExamSchedule').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }); 
  });

   // DATA COUNT
   $('#examScheduleDataCount').change(function()
   {

    $body = $("body");
    $body.addClass("loading");  

    revenueId = revenue_id_global;
    var keyword = $('#examScheduleSearch').val();
    var selectedClm = $('#examScheduleFilter').val();
    var dataCount = $('#examScheduleDataCount').val();
    var category = $('#categoryExamSchedule').val();

    $.get(base_url_examSchedule + "readExamScheduleRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount,
     category: category
   },function(data){
     $('.records_content').html(data);
     $('#examScheduleFilter').val(selectedClm);
     $('#examScheduleDataCount').val(dataCount);
     $('#categoryExamSchedule').val(category);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  

  });


   /*GET INSTRUMENT LIST BASED ON GENRE*/
   $('#examSchedule_genre').change(function()
   {
    $body = $("body");
    $body.addClass("loading");

    var id = $('#examSchedule_genre').val();

    $.post("../function/instrument/readInstrumentSelect.php", 
    {
     id: id,
   },
   function (data, status) {   
     $("#examSchedule_instrument").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });   
  });

   $('#update_examSchedule_genre').change(function()
   {
    $body = $("body");
    $body.addClass("loading");  
    var id = $('#update_examSchedule_genre').val();

    $.post("../function/instrument/readInstrumentSelect.php", 
    {
     id: id,
   },
   function (data, status) {   
     $("#update_examSchedule_instrument").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });  
  });
// });

/*SET DATETIME DEFAULT*/
$( "#add_modal_examSchedule" ).on('shown.bs.modal', function(){
  var currentdate = new Date();
  var m = moment(currentdate);
  m.set({h: 1, m: 0});
  $("#exam_schedule_start_date").val(m.format("YYYY-MM-DDTkk:mm"));
  $("#exam_schedule_end_date").val(m.format("YYYY-MM-DDTkk:mm"));
});

// Read records
function readRecordsExamSchedule(category, halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#examScheduleDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_examSchedule + "readExamScheduleRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		revenueId: revenueId,
		dataCount:dataCount,
		category:category,
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#examScheduleDataCount').val(dataCount);
		$body.removeClass("loading");
	})
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}




function AddRecordExamSchedule()
{
	$body = $("body");
	$body.addClass("loading");


	var exam_schedule_name = $("#exam_schedule_name").val();
	var form = $('#modalFormAddExamSchedule')[0]; 
	var formData = new FormData(form);


	$.ajax({
		url: base_url_examSchedule + "addExamScheduleRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassExamSchedule(status_data_value);
            ErrorEmptyFieldExamSchedule(status_data_value);
          }
          else if(response == "ERROR_EXPIRE_DATE")
          {
            // Remove CSS Class
            RemoveClassExamSchedule(status_data_value);
            ExamScheduleExpireDateNotValid(status_data_value);
          }
          else if (response == "success")
          {  

           alert("Sukses tambah data jadwal ujian : "+exam_schedule_name);

            // close the pop up
            $("#add_modal_examSchedule").modal("hide");
            
            // Remove CSS Class
            RemoveClassExamSchedule(status_data_value);

            // read records again;
            readRecordsExamSchedule();

            // clear fields from the popup
            clearRecordsExamSchedule();

          }
          $body.removeClass("loading");
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });
	
}


function AddRecordExamSchedule2(){

	$body = $("body");
	$body.addClass("loading");

	var arrFiles = [];
	var arrUrls = [];
	var arrFields = [];
	var examSchedule_image_file = null;

   // GET DATA
   var exam_schedule_category = $("#examSchedule_category").val();
   var exam_schedule_name = $("#examSchedule_name").val();
   var exam_schedule_price = $("#examSchedule_price").val();
   var exam_schedule_info = $("#examSchedule_info").val();
   var status = $("#examSchedule_status").val();


   // DATA VALIDATION
   if(exam_schedule_category == "" || exam_schedule_name == "" || exam_schedule_price == "" || exam_schedule_info == "")
   {
   	RemoveClassExamSchedule(status_data_value);
   	ErrorEmptyFieldExamSchedule(status_data_value, exam_schedule_category, exam_schedule_name, exam_schedule_price, exam_schedule_info);
   	$body.removeClass("loading");
   	return false;
   }

   // GET IMAGE
   if ($('#examSchedule_image')[0].files.length)
   { 
   	var examSchedule_image_file = $('#examSchedule_image')[0].files[0];
   	arrFiles.push(examSchedule_image_file);
   	arrUrls.push(base_url_examSchedule_img);
   	arrFields.push("exam_schedule_image");
   }

   // APPEND FILE IMAGE(S) TO FORMDATA
   var fd = new FormData();
   for (var i = 0; i < arrFiles.length; i++) 
   {
   	fd.append('arrFiles[]', arrFiles[i]);
   	fd.append('arrUrls[]', arrUrls[i]);
   	fd.append('arrFields[]', arrFields[i]);
   }
   
   $.ajax({
   	url: base_url_function + "imgUpload.php",
   	type: 'post',
   	data: fd,
   	contentType: false,
   	processData: false,
   	success: function(response){

   		if(response == "no_image")
   		{
   			alert("Please select image file");r
   			$body.removeClass("loading");
   			return false;
   		}
   		else if(response == "format_failed")
   		{
   			alert("Unknown format image");
   			$body.removeClass("loading");
   			return false;
   		}
   		else if(response == "big_size")
   		{
   			alert("File image too big");
   			$body.removeClass("loading");
   			return false;
   		}
   		else
   		{  
   			if(arrFiles.length>0)
   			{
   				var examSchedule = JSON.parse(response);
   				if(examSchedule.examSchedule_image)
   					examSchedule_image = examSchedule.examSchedule_image;
   			}

   			$.post(base_url_examSchedule + "addExamScheduleRecord.php",  {
   				examSchedule_name: examSchedule_name,
   				examSchedule_info: examSchedule_info,
   				examSchedule_button_name: examSchedule_button_name,
   				examSchedule_image: examSchedule_image,
   				examSchedule_grade_image: examSchedule_grade_image,
   				examSchedule_status: examSchedule_status,
   				examSchedule_active_date: examSchedule_active_date,
   				examSchedule_expire_date: examSchedule_expire_date,

   			}, function(data, status){

   				if (data == "success") 
   				{  
   					alert("Sukses tambah data " + examSchedule_name);
   					$('#add_modal_examSchedule').modal("hide");

               // Remove CSS Class
               RemoveClassExamSchedule(status_data_value);

               // RELOAD RECORD CONTENT
               readRecordsExamSchedule();

               // clear fields from the popup
               clearRecordsExamSchedule();
             }
             else
             {
              alert("Gagal menambahkan jadwal " + examSchedule_name);
            }
            $body.removeClass("loading");
          })
        .fail(function(xhr, status, error) {
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });
      }
    },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    }
  });
   
 }


 function clearRecordsExamSchedule()
 {
   document.getElementById("modalFormViewExamSchedule").reset();
   document.getElementById("modalFormUpdateExamSchedule").reset();
   document.getElementById("modalFormAddExamSchedule").reset();

 }

 function RemoveClassExamSchedule(status_data) {

   if (status_data == "add") 
   {
    $("#exam_schedule_name").removeClass('errorValidation');
    $("#exam_schedule_end_date").removeClass('errorValidation');

  }
  else
  {
    $("#update_exam_schedule_name").removeClass('errorValidation');
    $("#update_exam_schedule_end_date").removeClass('errorValidation');

  }
}

function ExamScheduleExpireDateNotValid(status_data) {


 if (status_data == "add") 
 {
  $("#exam_schedule_end_date").addClass('errorValidation');
  $("#exam_schedule_end_date").focus();
}
else
{
  $("#update_exam_schedule_end_date").addClass('errorValidation');
  $("#update_exam_schedule_end_date").focus();
}
alert("Harap masukkan data tanggal yang valid");

}

 //ERROR VALIDATION
 function ErrorEmptyFieldExamSchedule(status_data) {

 	
   if(status_data == "add")
   {
    $("#exam_schedule_name").addClass('errorValidation');
    $("#exam_schedule_name").focus();
  }
  else
  {
    $("#update_exam_schedule_name").addClass('errorValidation');
    $("#update_exam_schedule_name").focus();
  }  


  alert("Harap isi field yang ditandai !");

}


// View data by id
function ViewDataExamSchedule(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_examSchedule + "readExamScheduleDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var examSchedule = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (examSchedule.exam_schedule_name) ? $("#view_exam_schedule_name").text(examSchedule.exam_schedule_name)  :  $("#view_exam_schedule_name").text("-");
         (examSchedule.exam_schedule_start_date) ? $("#view_exam_schedule_start_date").text(examSchedule.exam_schedule_start_date)  :  $("#view_exam_schedule_start_date").text("-");
         (examSchedule.exam_schedule_end_date) ? $("#view_exam_schedule_end_date").text(examSchedule.exam_schedule_end_date)  :  $("#view_exam_schedule_end_date").text("-");
         (examSchedule.user_create) ? $("#view_exam_schedule_user_create").text(examSchedule.user_create)  :  $("#view_exam_schedule_user_create").text("-");
         (examSchedule.user_create_date) ? $("#view_exam_schedule_user_create_date").text(examSchedule.user_create_date)  :  $("#view_exam_schedule_user_create_date").text("-");
         (examSchedule.user_update) ? $("#view_exam_schedule_user_update").text(examSchedule.user_update)  :  $("#view_exam_schedule_user_update").text("-");
         (examSchedule.user_update_date) ? $("#view_exam_schedule_user_update_date").text(examSchedule.user_update_date)  :  $("#view_exam_schedule_user_update_date").text("-");
         
         $body.removeClass("loading");
       })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });   

   //  Open modal popup
   $("#view_modal_examSchedule").modal("show");
 }


 function DeleteExamSchedule(id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_examSchedule + "checkExamScheduleFK.php",
   {
    id:id
  },
  function (data, status) {
    if(data > 0)
    {
      alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Daftar Member > Kandidat > Individual Timetable). Harap hapus dahulu data lain yang bergantung pada data ini.");
      $body.removeClass("loading");
      return false;
    }
    var conf = confirm("Anda yakin ingin menghapus data ini?");

    if (conf == true) {
      var category = $('#categoryExamSchedule').val();
      $.post(base_url_examSchedule + "deleteExamSchedule.php", {
       id: id
     },
     function (data, status) {
         // reload examSchedule by using readRecords();
         if(data == "success")
         {
          readRecordsExamSchedule(category);
         // $body.removeClass("loading");
         alert("Sukses menghapus data jadwal ujian !"); 
         $body.removeClass("loading");
       }
       else
       {
        alert("Gagal menghapus data jadwal ujian! Pastikan bahwa data jadwal ini tidak sedang dimasukkan/dipakai di Data Member pada bagian Daftar Jadwal Ujian.")
        $body.removeClass("loading");
      }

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
function GetExamScheduleDetails(id) {

  $body = $("body");
  $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#update_exam_schedule_id").val(id);

   $.post(base_url_examSchedule + "readExamScheduleDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var examSchedule = JSON.parse(data);

    //   var id = examSchedule.genre_id;

    //   $.post("../function/instrument/readInstrumentSelect.php", 
    //   {
    //   	id: id,
    //   },
    //   function (data, status) {   
    //   	$("#update_examSchedule_instrument").html(data);

      	// Adding existing values to the modal popup fields
      	$("#update_exam_schedule_name").val(examSchedule.exam_schedule_name);
         // $("#update_exam_schedule_start_date").val(examSchedule.exam_schedule_start_date);
         // $("#update_exam_schedule_end_date").val(examSchedule.exam_schedule_end_date);
         $("#update_exam_schedule_start_date").val(moment(examSchedule.exam_schedule_start_date).format("YYYY-MM-DDTkk:mm"));
         $("#update_exam_schedule_end_date").val(moment(examSchedule.exam_schedule_end_date).format("YYYY-MM-DDTkk:mm"));
         $("#update_exam_schedule_user_create").val(examSchedule.user_create);
         $("#update_exam_schedule_user_create_date").val(examSchedule.user_create_date);
         $("#update_exam_schedule_user_update").val(examSchedule.user_update);
         $("#update_exam_schedule_user_update_date").val(examSchedule.user_update_date);
    //   }
    //   );

    $body.removeClass("loading");

  })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

   //  Open modal popup
   $("#update_modal_examSchedule").modal("show");
 }


 function UpdateExamScheduleDetails() {

   $body = $("body");
   $body.addClass("loading");

   var exam_schedule_name = $("#update_exam_schedule_name").val();
   var form = $('#modalFormUpdateExamSchedule')[0]; 
   var formData = new FormData(form);


   $.ajax({
    url: base_url_examSchedule + "updateExamScheduleDetails.php",
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(response){
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassExamSchedule();
            ErrorEmptyFieldExamSchedule();
          }
          else if(response == "ERROR_EXPIRE_DATE")
          {
            // Remove CSS Class
            RemoveClassExamSchedule();
            ExamScheduleExpireDateNotValid();
          }
          else if (response == "success")
          {  

           alert("Sukses ubah data jadwal ujian : "+exam_schedule_name);

            // close the pop up
            $("#update_modal_examSchedule").modal("hide");
            
            // Remove CSS Class
            RemoveClassExamSchedule('');

            // read records again;
            readRecordsExamSchedule();

            // clear fields from the popup
            clearRecordsExamSchedule('');

          }
          $body.removeClass("loading");
        },fail: function(xhr, status, error){
          alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        }
      });


 }

 function sortExamSchedule(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("examScheduleTable");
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

