var base_url_fileUpload = "../function/admin/upload-file/";
var base_url_function = "../function/";
var base_url_fileUpload_img = "../img/file-upload/";

// Check validate password
$(document).ready(function () {

	// Press Enter
   $('#fileUploadSearch').keyup(function(e){
        if(e.keyCode == 13)
        {
            $(this).trigger("enterKey");
        }
    });
   $('#fileUploadSearch').bind("enterKey",function(e){
        $body = $("body");
        $body.addClass("loading");
        var keyword = $('#fileUploadSearch').val();
        var selectedClm = $('#fileUploadFilter').val();

        $.get(base_url_fileUpload + "readUploadFileRecords.php",{
            keyword: keyword,
            selectedClm: selectedClm
        },function(data){
            $('.records_content').html(data);
            $('#fileUploadFilter').val(selectedClm);
            $body.removeClass("loading");
        })
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

    });

    $('#fileUploadFilter').change(function()
    {
        $body = $("body");
        $body.addClass("loading");
        var keyword = $('#fileUploadSearch').val();
        var selectedClm = $('#fileUploadFilter').val();

        $.get(base_url_fileUpload + "readUploadFileRecords.php",{
            keyword: keyword,
            selectedClm: selectedClm
        },function(data){
            $('.records_content').html(data);
            $('#fileUploadFilter').val(selectedClm);
            $body.removeClass("loading");
        })
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

    });


    $('#fileUploadDataCount').change(function()
    {
        $body = $("body");
        $body.addClass("loading");

        var selectedClm = $('#fileUploadFilter').val();
        var dataCount = $('#fileUploadDataCount').val();
        var category = $('#categoryfileUpload').val();
        var keyword = $('#fileUploadSearch').val();

        $.get(base_url_fileUpload + "readUploadFileRecords.php",{
            dataCount: dataCount,
            dataCount:dataCount,
            category:category,
            keyword: keyword

        },function(data){
            $('.records_content').html(data);
            $('#fileUploadFilter').val(selectedClm);
            $('#fileUploadDataCount').val(dataCount);
            $body.removeClass("loading");
        })
        .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
        });


    });

});

// Read records
function readRecordsUploadFile(halaman, keyword, selectedClm, sort, columnName, dataCount) {

		revenueId = revenue_id_global;
		$body = $("body");
		$body.addClass("loading");
		if(dataCount)
			var dataCount = $('#fileUploadDataCount').val();
		else
			var dataCount = 5;
		$.get(base_url_fileUpload + "readUploadFileRecords.php", {
			halaman: halaman,
			keyword: keyword,
			selectedClm: selectedClm,
			sort: sort,
			columnName: columnName,
			revenueId: revenueId,
			dataCount:dataCount,
			
		},
		function (data, status) {
			$(".records_content").html(data);
			$('#fileUploadDataCount').val(dataCount);
			$body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});


}


// View data by id
function ViewDataUploadFile(id) {
    
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_fileUpload + "readUploadFileDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var fileUpload = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (fileUpload.upload_file_name) ? $("#view_nama").text(fileUpload.nama)  :  $("#view_nama").text("-");
         (fileUpload.upload_file_name) ? $("#view_nama_file").val(fileUpload.upload_file_name)  :  $("#view_nama_file").val("-");
         (fileUpload.upload_file_name) ? $("#view_kategori").text(fileUpload.tipe_upload_name)  :  $("#view_kategori").text("-");
         (fileUpload.upload_file_name) ? $("#view_info").text(fileUpload.informasi_file)  :  $("#view_info").text("-");


         if (fileUpload.status == 0) 
         {
         	var fileUploadstatus = "Tidak Aktif";
         }
         else if (fileUpload.status == 1) 
         {
         	var fileUploadstatus = "Aktif";
         }
         else
         {
         	var fileUploadstatus = "-";
         }

         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   

   //  Open modal popup
   $("#view_modal_fileUpload").modal("show");
}


function DeleteUploadFile(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data ini?");

	if (conf == true) {
		var category = $('#categoryUploadFile').val();

		$.post(base_url_fileUpload + "deleteUploadFile.php", {
			id: id
		},
		function (data, status) {
         // reload fileUpload by using readRecords();
         readRecordsUploadFile(category);
         // $body.removeClass("loading");
         alert("Sukses menghapus data upload file !"); 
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
function sortUploadFile(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("fileUploadTable");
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





