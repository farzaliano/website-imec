var base_url_formMemberFee = "../function/admin/pendaftaran/sertifikasi/form-member-fee/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_formMemberFee').on('hidden.bs.modal', function () {
		clearRecordsFormMemberFee();
	})

	$('#view_modal_formMemberFee').on('hidden.bs.modal', function () {
		clearRecordsFormMemberFee();
	})

	$('#sort_modal_formMemberFee').on('shown.bs.modal', function () {
        $body = $("body");
        $body.addClass("loading");
		$.get(base_url_formMemberFee + "readFormMemberFeeOrder.php", {
		},
		function (data, status) {
			$("#table_formMemberFee_order").html(data);
            $body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
	});

	$('#sort_modal_formMemberFee').on('hidden.bs.modal', function () {
		readRecordsFormMemberFee();
	})


   // Press Enter
   $('#formMemberFeeSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#formMemberFeeSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");   
   	revenueId = revenue_id_global;
   	var keyword = $('#formMemberFeeSearch').val();
   	var selectedClm = $('#formMemberFeeFilter').val();
   	var dataCount = $('#formMemberFeeDataCount').val();

   	$.get(base_url_formMemberFee + "readFormMemberFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formMemberFeeFilter').val(selectedClm);
   		$('#formMemberFeeDataCount').val(dataCount);
        $body.removeClass("loading");

   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // COLUMN FILTER
   $('#formMemberFeeFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");   
   	revenueId = revenue_id_global;
   	var keyword = $('#formMemberFeeSearch').val();
   	var selectedClm = $('#formMemberFeeFilter').val();
   	var dataCount = $('#formMemberFeeDataCount').val();

   	$.get(base_url_formMemberFee + "readFormMemberFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formMemberFeeFilter').val(selectedClm);
   		$('#formMemberFeeDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // DATA COUNT
   $('#formMemberFeeDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#formMemberFeeSearch').val();
   	var selectedClm = $('#formMemberFeeFilter').val();
   	var dataCount = $('#formMemberFeeDataCount').val();

   	$.get(base_url_formMemberFee + "readFormMemberFeeRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#formMemberFeeFilter').val(selectedClm);
   		$('#formMemberFeeDataCount').val(dataCount);
        $body.removeClass("loading");
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });


// });

// Read records
function readRecordsFormMemberFee(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#formMemberFeeDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_formMemberFee + "readFormMemberFeeRecords.php", {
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
		$('#formMemberFeeDataCount').val(dataCount);
		$body.removeClass("loading");
	}
	)
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });


}

// Read records
// function readRecordsFormMemberFee2(halaman, keyword, selectedClm, sort, columnName, dataCount) {
//    revenueId = revenue_id_global;
// 	$.get("../modal/admin/pendaftaran/sertifikasi/modalFormMemberFee.php", {
// 	},
// 	function (data, status) {
// 		$("#active_modals").html(data);
// 		// $('#formMemberFeeDataCount').val(dataCount);
// 		// $body.removeClass("loading");
// 		revenueId = revenue_id_global;
// 		$body = $("body");
// 		$body.addClass("loading");
// 		if(dataCount)
// 			var dataCount = $('#formMemberFeeDataCount').val();
// 		else
// 			var dataCount = 5;
// 		$.get(base_url_formMemberFee + "readFormMemberFeeRecords.php", {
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
// 			$('#formMemberFeeDataCount').val(dataCount);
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

function AddRecordFormMemberFee()
{
	$body = $("body");
	$body.addClass("loading");


	var price_value = $("#formMemberFee_value").val();
	var form = $('#modalFormAddFormMemberFee')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_formMemberFee + "addFormMemberFeeRecord.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassFormMemberFee(status_data_value);
            ErrorEmptyFieldFormMemberFee(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "ERROR_VALUE_LENGTH")
         { 
            RemoveClassFormMemberFee(status_data_value);
            ErrorValueLengthMemberFee(status_data_value);
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses tambah data nilai harga : "+price_value);

            // close the pop up
            $("#add_modal_formMemberFee").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormMemberFee(status_data_value);

            // read records again;
            readRecordsFormMemberFee();

            // clear fields from the popup
            clearRecordsFormMemberFee();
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


function clearRecordsFormMemberFee()
{
	document.getElementById("modalFormViewFormMemberFee").reset();
	document.getElementById("modalFormUpdateFormMemberFee").reset();
	// document.getElementById("modalFormAddFormMemberFee").reset();

}

function RemoveClassFormMemberFee(status_data) {

	if (status_data == "add") 
	{
		$("#formMemberFee_value").removeClass('errorValidation');
	}
	else
	{
		$("#update_formMemberFee_value").removeClass('errorValidation');
	}
}

 //ERROR VALIDATION
 function ErrorEmptyFieldFormMemberFee(status_data) {

   if(status_data == "add")
   {
      if($("#formMemberFee_value").val() == "")
      {
         $("#formMemberFee_value").addClass('errorValidation');
         $("#formMemberFee_value").focus();
      }
   }
   else
   {
      if($("#update_formMemberFee_value").val() == "")
      {
         $("#update_formMemberFee_value").addClass('errorValidation');
         $("#update_formMemberFee_value").focus();
      }
   }  

   alert("Harap isi field yang ditandai");

}

 function ErrorValueLengthMemberFee(status_data) {

   if(status_data == "add")
   {
         $("#formMemberFee_value").addClass('errorValidation');
         $("#formMemberFee_value").focus();
   }
   else
   {
         $("#update_formMemberFee_value").addClass('errorValidation');
         $("#update_formMemberFee_value").focus();
   }  

   alert("Nilai digit harga melebihi batas (Maksimal 13 karakter)");

}


// View data by id
function ViewDataFormMemberFee(id) {
	$body = $("body");
	$body.addClass("loading");

	$.post(base_url_formMemberFee + "readFormMemberFeeDetails.php",
	{
		id:id
	},
	function (data, status) {
         // Parse json data
         var formMemberFee = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (formMemberFee.price_value_round) ? $("#view_formMemberFee_value").text(RupiahConvert(formMemberFee.price_value_round))  :  $("#view_formMemberFee_value").text("-");
         
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#view_modal_formMemberFee").modal("show");
}

function RupiahConvert(bilangan)
{
   var reverse = bilangan.toString().split('').reverse().join(''),
   rupiah   = reverse.match(/\d{1,3}/g);
   rupiah   = rupiah.join('.').split('').reverse().join('');
   rupiah = "IDR " + rupiah + ",00";
   return rupiah;
}


function DeleteFormMemberFee(id) {

	$body = $("body");
	$body.addClass("loading");

	var conf = confirm("Anda yakin ingin menghapus data nilai harga ini?");

	if (conf == true) {
      $.post(base_url_formMemberFee + "deleteFormMemberFee.php", {
         id: id
      },
      function (data, status) {
         // reload formMemberFee by using readRecords();
         readRecordsFormMemberFee();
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
function GetFormMemberFeeDetails(id) {
    $body = $("body");
    $body.addClass("loading");
   // Add id to the hidden field for future usage
   $("#update_formMemberFee_id").val(id);

   $.post(base_url_formMemberFee + "readFormMemberFeeDetails.php",
   {
   	id:id
   },
   function (data, status) {

      // Parse json data
      var formMemberFee = JSON.parse(data);

      var id = formMemberFee.genre_id;

      	// Adding existing values to the modal popup fields
      	$("#update_formMemberFee_value").val((formMemberFee.price_value_round));

        $body.removeClass("loading");
      }
      )
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

   //  Open modal popup
   $("#update_modal_formMemberFee").modal("show");
}


function UpdateFormMemberFeeDetails() {

	$body = $("body");
	$body.addClass("loading");

	var price_value = $("#update_formMemberFee_value").val();
	var form = $('#modalFormUpdateFormMemberFee')[0]; 
	var formData = new FormData(form);

	$.ajax({
		url: base_url_formMemberFee + "updateFormMemberFeeDetails.php",
		method: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		success: function(response){
			if(response == "ERROR_FIELD_NULL")
			{
            // Remove CSS Class
            RemoveClassFormMemberFee('');
            ErrorEmptyFieldFormMemberFee('');
            $body.removeClass("loading");
         }
         else if (response == "ERROR_VALUE_LENGTH")
         { 
            RemoveClassFormMemberFee('');
            ErrorValueLengthMemberFee('');
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            alert("Sukses ubah data nilai harga : "+price_value);

            // close the pop up
            $("#update_modal_formMemberFee").modal("hide");
            
            // Remove CSS Class
            RemoveClassFormMemberFee('');

            // read records again;
            readRecordsFormMemberFee();

            // clear fields from the popup
            clearRecordsFormMemberFee();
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

function sortFormMemberFee(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("formMemberFeeTable");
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

