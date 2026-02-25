var base_url_formAdminFee = "../function/admin/pendaftaran/sertifikasi/form-admin-fee/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_formAdminFee').on('hidden.bs.modal', function () {
		clearRecordsFormAdminFee();
	})

	$('#view_modal_formAdminFee').on('hidden.bs.modal', function () {
		clearRecordsFormAdminFee();
	})

	$('#sort_modal_formAdminFee').on('shown.bs.modal', function () {
        $body = $("body");
        $body.addClass("loading");
		$.get(base_url_formAdminFee + "readFormAdminFeeOrder.php", {
		},
		function (data, status) {
			$("#table_formAdminFee_order").html(data);
            $body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
	});

	$('#sort_modal_formAdminFee').on('hidden.bs.modal', function () {
		readRecordsFormAdminFee();
	})


   // Press Enter
   $('#formAdminFeeSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#formAdminFeeSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");   
   	revenueId = revenue_id_global;
   	var keyword = $('#formAdminFeeSearch').val();
   	var selectedClm = $('#formAdminFeeFilter').val();
   	var dataCount = $('#formAdminFeeDataCount').val();

   	$.get(base_url_formAdminFee + "readFormAdminFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formAdminFeeFilter').val(selectedClm);
   		$('#formAdminFeeDataCount').val(dataCount);
        $body.removeClass("loading");

   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // COLUMN FILTER
   $('#formAdminFeeFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");   
   	revenueId = revenue_id_global;
   	var keyword = $('#formAdminFeeSearch').val();
   	var selectedClm = $('#formAdminFeeFilter').val();
   	var dataCount = $('#formAdminFeeDataCount').val();

   	$.get(base_url_formAdminFee + "readFormAdminFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formAdminFeeFilter').val(selectedClm);
   		$('#formAdminFeeDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // DATA COUNT
   $('#formAdminFeeDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#formAdminFeeSearch').val();
   	var selectedClm = $('#formAdminFeeFilter').val();
   	var dataCount = $('#formAdminFeeDataCount').val();

   	$.get(base_url_formAdminFee + "readFormAdminFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formAdminFeeFilter').val(selectedClm);
   		$('#formAdminFeeDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });


// });

// Read records
function readRecordsFormAdminFee(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#formAdminFeeDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_formAdminFee + "readFormAdminFeeRecords.php", {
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
		$('#formAdminFeeDataCount').val(dataCount);
		$body.removeClass("loading");
	}
	)
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });


}

// Read records
// function readRecordsFormAdminFee2(halaman, keyword, selectedClm, sort, columnName, dataCount) {
//    revenueId = revenue_id_global;
// 	$.get("../modal/admin/pendaftaran/sertifikasi/modalFormAdminFee.php", {
// 	},
// 	function (data, status) {
// 		$("#active_modals").html(data);
// 		// $('#formAdminFeeDataCount').val(dataCount);
// 		// $body.removeClass("loading");
// 		revenueId = revenue_id_global;
// 		$body = $("body");
// 		$body.addClass("loading");
// 		if(dataCount)
// 			var dataCount = $('#formAdminFeeDataCount').val();
// 		else
// 			var dataCount = 5;
// 		$.get(base_url_formAdminFee + "readFormAdminFeeRecords.php", {
// 			halaman: halaman,
// 			keyword: keyword,
// 			selectedClm: selectedClm,
// 			sort: sort,
// 			columnName: columnName,
// 			revenueId: revenueId,
// 			dataCount:dataCount
// 		},
// 		function (data, status) {
// 			$(".records_content").html(data);
// 			$('#formAdminFeeDataCount').val(dataCount);
// 			$body.removeClass("loading");
// 		}
// 		)
//         .fail(function(xhr, status, error) {
// 	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// });
// 	}
// 	)
//     .fail(function(xhr, status, error) {
// 	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
// });

// }

function AddRecordFormAdminFee()
{
	$body = $("body");
	$body.addClass("loading");


	var price_value = $("#formAdminFee_value").val();
	var form = $('#modalFormAddFormAdminFee')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_formAdminFee + "addFormAdminFeeRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassFormAdminFee(status_data_value);
            ErrorEmptyFieldFormAdminFee(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "ERROR_VALUE_LENGTH")
         { 
            RemoveClassFormAdminFee(status_data_value);
            ErrorValueLengthAdminFee(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data nilai harga : "+price_value);

            // close the pop up
            $("#add_modal_formAdminFee").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormAdminFee(status_data_value);

            // read records again;
            readRecordsFormAdminFee();

            // clear fields from the popup
            clearRecordsFormAdminFee();
            $body.removeClass("loading");

         }
         else
         {
             alert("Gagal tambah data nilai harga : "+price_value);
             $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}
   });
}


function clearRecordsFormAdminFee()
{
	document.getElementById("modalFormViewFormAdminFee").reset();
	document.getElementById("modalFormUpdateFormAdminFee").reset();
	// document.getElementById("modalFormAddFormAdminFee").reset();

}

function RemoveClassFormAdminFee(status_data) {

	if (status_data == "add") 
	{
		$("#formAdminFee_value").removeClass('errorValidation');
	}
	else
	{
		$("#update_formAdminFee_value").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldFormAdminFee(status_data) {

   if(status_data == "add")
   {
      if($("#formAdminFee_value").val() == "")
      {
         $("#formAdminFee_value").addClass('errorValidation');
         $("#formAdminFee_value").focus();
      }
   }
   else
   {
      if($("#update_formAdminFee_value").val() == "")
      {
         $("#update_formAdminFee_value").addClass('errorValidation');
         $("#update_formAdminFee_value").focus();
      }
   }  

   alert("Harap isi field yang ditandai");

}

 function ErrorValueLengthAdminFee(status_data) {

   if(status_data == "add")
   {
         $("#formAdminFee_value").addClass('errorValidation');
         $("#formAdminFee_value").focus();
   }
   else
   {
         $("#update_formAdminFee_value").addClass('errorValidation');
         $("#update_formAdminFee_value").focus();
   }  

   alert("Nilai digit harga melebihi batas (Maksimal 13 karakter)");

}


// View data by id
function ViewDataFormAdminFee(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_formAdminFee + "readFormAdminFeeDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var formAdminFee = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formAdminFee.price_value_round) ? $("#view_formAdminFee_value").text(RupiahConvert(formAdminFee.price_value_round))  :  $("#view_formAdminFee_value").text("-");
         
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#view_modal_formAdminFee").modal("show");
}

function RupiahConvert(bilangan)
{
   var reverse = bilangan.toString().split('').reverse().join(''),
   rupiah   = reverse.match(/\d{1,3}/g);
   rupiah   = rupiah.join('.').split('').reverse().join('');
   rupiah = "IDR " + rupiah + ",00";
   return rupiah;
}


function DeleteFormAdminFee(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data nilai harga ini?");

	if (conf == true) {
      $.post(base_url_formAdminFee + "deleteFormAdminFee.php", {
         id: id
      },
      function (data, status) {
         // reload formAdminFee by using readRecords();
         readRecordsFormAdminFee();
         // $body.removeClass("loading");
         alert("Sukses menghapus data nilai harga !"); 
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
function GetFormAdminFeeDetails(id) {
    $body = $("body");
    $body.addClass("loading");
   // Add id to the hidden field for future usage
   $("#update_formAdminFee_id").val(id);

   $.post(base_url_formAdminFee + "readFormAdminFeeDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var formAdminFee = JSON.parse(data);

      var id = formAdminFee.genre_id;

      	// Adding existing values to the modal popup fields
      	$("#update_formAdminFee_value").val((formAdminFee.price_value_round));

        $body.removeClass("loading");
      }
      )
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

   //  Open modal popup
   $("#update_modal_formAdminFee").modal("show");
}


function UpdateFormAdminFeeDetails() {

	$body = $("body");
	$body.addClass("loading");

	var price_value = $("#update_formAdminFee_value").val();
	var form = $('#modalFormUpdateFormAdminFee')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_formAdminFee + "updateFormAdminFeeDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassFormAdminFee('');
            ErrorEmptyFieldFormAdminFee('');
            $body.removeClass("loading");
         }
         else if (response == "ERROR_VALUE_LENGTH")
         { 
            RemoveClassFormAdminFee('');
            ErrorValueLengthAdminFee('');
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses ubah data nilai harga : "+price_value);

            // close the pop up
            $("#update_modal_formAdminFee").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormAdminFee('');

            // read records again;
            readRecordsFormAdminFee();

            // clear fields from the popup
            clearRecordsFormAdminFee();
            $body.removeClass("loading");
         }
         else
         {
             alert("Gagal ubah data nilai harga : "+price_value);
             $body.removeClass("loading");
         }
      },fail: function(xhr, status, error){
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}
   });
}

function sortFormAdminFee(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("formAdminFeeTable");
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

