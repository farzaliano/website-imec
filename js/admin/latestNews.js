var base_url_latestNews = "../function/admin/latest-news/";
var base_url_latestNews_img = "../img/berita-baru/";



// SEARCH - FILTER
$(document).ready(function()
{ 
   // Press Enter
   $('#latestNewsSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });
   $('#latestNewsSearch').bind("enterKey",function(e){

    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#latestNewsSearch').val();
    var selectedClm = $('#latestNewsFilter').val();
    var dataCount = $('#latestNewsDataCount').val();

    $.get(base_url_latestNews + "readLatestNewsRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#latestNewsFilter').val(selectedClm);
     $('#latestNewsDataCount').val(dataCount); 
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

   $('#latestNewsFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#latestNewsSearch').val();
    var selectedClm = $('#latestNewsFilter').val();
    var dataCount = $('#latestNewsDataCount').val();

    $.get(base_url_latestNews + "readLatestNewsRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#latestNewsFilter').val(selectedClm);
     $('#latestNewsDataCount').val(dataCount); 
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
  });

   $('#latestNewsDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
    revenueId = revenue_id_global;
    var keyword = $('#latestNewsSearch').val();
    var selectedClm = $('#latestNewsFilter').val();
    var dataCount = $('#latestNewsDataCount').val();

    $.get(base_url_latestNews + "readLatestNewsRecords.php",{
     keyword: keyword,
     selectedClm: selectedClm,
     revenueId: revenueId,
     dataCount: dataCount
   },function(data){
     $('.records_content').html(data);
     $('#latestNewsFilter').val(selectedClm);
     $('#latestNewsDataCount').val(dataCount); 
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

function setDateTimeLatestNews()
{
	var currentdate = new Date(); 
	var datetime = currentdate.getDate()
	$("#latest_news_post_date").val(moment(datetime).format("YYYY-MM-DDTkk:mm"));
}



// Read records
function readRecordsLatestNews(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	$body = $("body");
	$body.addClass("loading");

	if(dataCount)
		var dataCount = $('#latestNewsDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_latestNews + "readLatestNewsRecords.php", {
		halaman: halaman,
		keyword: keyword,
		selectedClm: selectedClm,
		sort: sort,
		columnName: columnName,
		dataCount :dataCount
	},
	function (data, status) {
		$(".records_content").html(data);
		$('#latestNewsDataCount').val(dataCount);
		$body.removeClass("loading");
	})
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

}


function AddRecordLatestNews(){
	
	$body = $("body");
  $body.addClass("loading");

  var latest_news_name = $("#latest_news_title").val();
  var form = $('#modalFormAddLatestNews')[0]; 
  var formData = new FormData(form);

  var latest_news_subtitle = CKEDITOR.instances.latest_news_subtitle.getData();
  var latest_news_content = CKEDITOR.instances.latest_news_content.getData();
  formData.append("latest_news_subtitle", latest_news_subtitle);
  formData.append("latest_news_content", latest_news_content);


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
   url: base_url_latestNews + "addLatestNewsRecord.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
     $('#progressBar').text('');
     if(response == "ERROR_FIELD_NULL")
     {
            // Remove CSS Class
            RemoveClassLatestNews(status_data_value);
            ErrorEmptyFieldLatestNews(status_data_value);
            $body.removeClass("loading");
          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else if(response == "ERROR_COLOR_FORMAT")
          {
           // Remove CSS Class
           RemoveClassLatestNews(status_data_value); 
           ErrorColorFormatLatestNews(status_data_value);
           $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
           // Remove CSS Class
           RemoveClassLatestNews(status_data_value); 
           LatestNewsExpireDateNotValid(status_data_value);
           $body.removeClass("loading");
         }
         // else if(response == "CHANGED")
         // {
         //   // Remove CSS Class
         //   RemoveClassLatestNews(status_data_value); 
         //   AlertDataChanged();
         //   $body.removeClass("loading");
         // }
         else if (response == "success")
         {  

          alert("Sukses tambah berita '"+latest_news_name+"'");

            // close the pop up
            $("#add_modal_latestNews").modal("hide");
            
            // Remove CSS Class
            RemoveClassLatestNews(status_data_value);

            // read records again;
            readRecordsLatestNews();

            // clear fields from the popup
            clearRecordsLatestNews();
            $body.removeClass("loading");

          }
          else
          {
            alert("Gagal tambah berita '"+latest_news_name+"'");
            $body.removeClass("loading");
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     });
}





function clearRecordsLatestNews()
{
	document.getElementById("modalFormViewLatestNews").reset();
	document.getElementById("modalFormUpdateLatestNews").reset();
	document.getElementById("modalFormAddLatestNews").reset();

	$('#latest_news_image_img').attr('src', "");
	$('#update_latest_news_image_img').attr('src', "");
	$('#update_latest_news_image_img_new').attr('src', "");
	$('#view_latest_news_image_img_new').attr('src', "");

 CKEDITOR.instances['latest_news_content'].setData('');
 CKEDITOR.instances['update_latest_news_content'].setData('');
 CKEDITOR.instances['latest_news_subtitle'].setData('');
 CKEDITOR.instances['update_latest_news_subtitle'].setData('');
}

function RemoveClassLatestNews(status_data) {

	if (status_data == "add") 
	{

		$("#latest_news_content_box").removeClass('errorValidation');
    $("#latest_news_subtitle_box").removeClass('errorValidation');
    $("#latest_news_title").removeClass('errorValidation');
    $("#latest_news_expire_date").removeClass('errorValidation');
    $("#latest_news_background_color").removeClass('errorValidation');
  }
  else
  {
    $("#update_latest_news_content_box").removeClass('errorValidation');
    $("#update_latest_news_subtitle_box").removeClass('errorValidation');
    $("#update_latest_news_title").removeClass('errorValidation');
    $("#update_latest_news_expire_date").removeClass('errorValidation');
    $("#update_latest_news_background_color").removeClass('errorValidation');
  }
}

  //ERROR VALIDATION
  function ErrorEmptyFieldLatestNews(status_data) 
  {
  	if(status_data == 'add')
  	{
      if (CKEDITOR.instances.latest_news_content.getData() == "") 
      {
        $("#latest_news_content_box").addClass('errorValidation');
        $("#latest_news_content").focus();
      }
      if (CKEDITOR.instances.latest_news_subtitle.getData() == "") 
      {
        $("#latest_news_subtitle_box").addClass('errorValidation');
        $("#latest_news_subtitle").focus();
      }
      if ($("#latest_news_title").val() == "") 
      {
       $("#latest_news_title").addClass('errorValidation');
       $("#latest_news_title").focus();
     }
     if ($("#latest_news_background_color").val() == "") 
     {
       $("#latest_news_background_color").addClass('errorValidation');
       $("#latest_news_background_color").focus();
     }

   }
   else
   {
    if (CKEDITOR.instances.update_latest_news_content.getData() == "") 
    {
      $("#update_latest_news_content_box").addClass('errorValidation');
      $("#update_latest_news_content").focus();
    }
    if (CKEDITOR.instances.update_latest_news_subtitle.getData() == "") 
    {
      $("#update_latest_news_subtitle_box").addClass('errorValidation');
      $("#update_latest_news_subtitle").focus();
    }

    if ($("#update_latest_news_title").val() == "") 
    {
     $("#update_latest_news_title").addClass('errorValidation');
     $("#update_latest_news_title").focus();
   }
   if ($("#update_latest_news_background_color").val() == "") 
   {
     $("#update_latest_news_background_color").addClass('errorValidation');
     $("#update_latest_news_background_color").focus();
   }
 }


 alert("Harap isi field yang ditandai !");
}


function ErrorColorFormatLatestNews(status_data)
{
 if(status_data == "add")
 {
  $("#latest_news_background_color").addClass('errorValidation');
  $("#latest_news_background_color").focus();
}
else
{
  $("#update_latest_news_background_color").addClass('errorValidation');
  $("#update_latest_news_background_color").focus();
}

alert("Harap isi field warna dengan format yang benar");
}


function LatestNewsExpireDateNotValid(status_data) {


 if (status_data == "add") 
 {
  $("#latest_news_expire_date").addClass('errorValidation');
  $("#latest_news_expire_date").focus();
}
else
{
  $("#update_latest_news_expire_date").addClass('errorValidation');
  $("#update_latest_news_expire_date").focus();
}
alert("Harap masukkan tanggal yang valid !");

}

// View data by id
function ViewDataLatestNews(id) {

	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_latestNews + "readLatestNewsDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var latestNews = JSON.parse(data);
         // Adding existing values to the modal popup fields
         (latestNews.latest_news_image) ? $("#view_latest_news_image").text(latestNews.latest_news_image)  :  $("#view_latest_news_image").text("-");
         (latestNews.latest_news_title) ? $("#view_latest_news_title").text(latestNews.latest_news_title)  :  $("#view_latest_news_name").text("-");
         (latestNews.latest_news_post_date) ? $("#view_latest_news_post_date").text(latestNews.latest_news_post_date)  :  $("#view_latest_news_post_date").text("-");
         (latestNews.latest_news_subtitle) ? CKEDITOR.instances['view_latest_news_subtitle'].setData(latestNews.latest_news_subtitle)  :  CKEDITOR.instances['view_latest_news_subtitle'].setData('-');
         (latestNews.latest_news_content) ? CKEDITOR.instances['view_latest_news_content'].setData(latestNews.latest_news_content)  :  CKEDITOR.instances['view_latest_news_content'].setData('-');
         (latestNews.latest_news_background_color) ? $("#view_latest_news_background_color").text(latestNews.latest_news_background_color) && $("#view_latest_news_background_color_picker").val(latestNews.latest_news_background_color) :  $("#view_latest_news_background_color_picker").text("-");

         if (latestNews.status == 0) 
         {
          var genrestatus = "Tidak Aktif";
        }
        else if (latestNews.status == 1) 
        {
          var genrestatus = "Aktif";
        }
        else
        {
          var genrestatus = "-";
        }

        $("#view_latestNews_status").text(genrestatus);
        (latestNews.active_date) ? $("#view_latestNews_active_date").text(latestNews.active_date)  :  $("#view_latestNews_active_date").text("-");
        (latestNews.expire_date) ? $("#view_latestNews_expire_date").text(latestNews.expire_date)  :  $("#view_latestNews_expire_date").text("-");
        (latestNews.user_create) ? $("#view_latestNews_user_create").text(latestNews.user_create)  :  $("#view_latestNews_user_create").text("-");
        (latestNews.user_create_date) ? $("#view_latestNews_user_create_date").text(latestNews.user_create_date)  :  $("#view_latestNews_user_create_date").text("-");
        (latestNews.user_update) ? $("#view_latestNews_user_update").text(latestNews.user_update)  :  $("#view_latestNews_user_update").text("-");
        (latestNews.user_update_date) ? $("#view_latestNews_user_update_date").text(latestNews.user_update_date)  :  $("#view_latestNews_user_update_date").text("-");

        if(latestNews.latest_news_image)
          $('#view_latest_news_image_img').attr('src', base_url_latestNews_img+latestNews.latest_news_image);

        $body.removeClass("loading");
      })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

   //  Open modal popup
   $("#view_modal_latestNews").modal("show");
 }


 function DeleteLatestNews(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus berita ini?");
   if (conf == true) {
    DeleteImage(id, base_url_latestNews_img, "latest_news_image", "latest_news", "latest_news_id");


    $.post(base_url_latestNews + "deleteLatestNews.php", {
     id: id
   },
   function (data, status) {
			// if(data == "success")
			// {
				$body.removeClass("loading");
				alert("Sukses menghapus berita!");
                  // reload latestNews by using readRecords();
                  readRecordsLatestNews();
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
}

// Read record by id
function GetLatestNewsDetails(id) {

  $body = $("body");
  $body.addClass("loading");

	// Add user id to the hidden field for future usage
	$("#update_latest_news_id").val(id);
	// document.getElementById("modalFormUpdateLatestNews").reset();


	$.post(base_url_latestNews + "readLatestNewsDetails.php",
	{
		id:id
	},
	function (data, status) {

			// Parse json data
			var latestNews = JSON.parse(data);

			// Adding existing values to the modal popup fields
			$("#current_latest_news_image").val(latestNews.latest_news_image);
			$("#current_latest_news_image2").val(latestNews.latest_news_image);
			$("#update_latest_news_title").val(latestNews.latest_news_title);
			$("#update_latest_news_post_date").val(moment(latestNews.latest_news_post_date).format("YYYY-MM-DDTkk:mm"));
			$("#update_latest_news_post_date").val(moment(latestNews.latest_news_post_date).format("YYYY-MM-DDTkk:mm"));
			CKEDITOR.instances['update_latest_news_subtitle'].setData(latestNews.latest_news_subtitle);
			CKEDITOR.instances['update_latest_news_content'].setData(latestNews.latest_news_content);
			$("#update_latest_news_background_color").val(latestNews.latest_news_background_color);
			$("#update_latest_news_background_color_picker").val(latestNews.latest_news_background_color);
      $("#update_latest_news_status").val(latestNews.status);
      


      $("#update_latestNews_status").val(latestNews.status);
      $("#update_latest_news_active_date").val(latestNews.active_date);
      $("#update_latest_news_expire_date").val(latestNews.expire_date);


      if(latestNews.latest_news_image)
        $('#update_latest_news_image_img').attr('src', base_url_latestNews_img+latestNews.latest_news_image);
      $body.removeClass("loading");
    })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

	//  Open modal popup
	$("#update_modal_latestNews").modal("show");
}


function UpdateLatestNewsDetails() {
	$body = $("body");
	$body.addClass("loading");

	var latest_news_name = $("#update_latest_news_title").val();
	var form = $('#modalFormUpdateLatestNews')[0]; 
	var formData = new FormData(form);

	var update_latest_news_subtitle = CKEDITOR.instances.update_latest_news_subtitle.getData();
	var update_latest_news_content = CKEDITOR.instances.update_latest_news_content.getData();
  formData.append("update_latest_news_subtitle", update_latest_news_subtitle);
  formData.append("update_latest_news_content", update_latest_news_content);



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
   url: base_url_latestNews + "updateLatestNewsDetails.php",
   method: 'POST',
   data: formData,
   contentType: false,
   processData: false,
   success: function(response){
    $('#progressBar').text('');
    if(response == "ERROR_FIELD_NULL")
    {
            // Remove CSS Class
            RemoveClassLatestNews('');
            ErrorEmptyFieldLatestNews('');
            $body.removeClass("loading");
          }
          else if (response == "ERROR_IMAGE_SIZE") 
          {
            alert("Ukuran file terlalu besar! Harap pilih file dengan ukuran tidak lebih dari 500 KB.");
            $body.removeClass("loading");
          }
          else if(response == "ERROR_COLOR_FORMAT")
          {
           // Remove CSS Class
           RemoveClassLatestNews(''); 
           ErrorColorFormatLatestNews('');
           $body.removeClass("loading");
         }
         else if(response == "ERROR_EXPIRE_DATE")
         {
           // Remove CSS Class
           RemoveClassLatestNews(''); 
           LatestNewsExpireDateNotValid('');
           $body.removeClass("loading");
         }
         else if (response == "success")
         {  

          alert("Sukses ubah data berita '"+latest_news_name+"'");

            // close the pop up
            $("#update_modal_latestNews").modal("hide");
            
            // Remove CSS Class
            RemoveClassLatestNews('');

            // read records again;
            readRecordsLatestNews();

            // clear fields from the popup
            clearRecordsLatestNews();
            $body.removeClass("loading");

          }
          else
          {
            alert("Gagal ubah data berita '"+latest_news_name+"'");
            $body.removeClass("loading");  
          }
        },fail: function(xhr, status, error){
         alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
       }

     })

}

function sortLatestNews(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("latestNewsTable");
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

