var base_url_pageLinkList = "../function/admin/page-link-list/";
var base_url_function = "../function/";



// $(document).ready(function()
// { 

	$('#update_modal_pageLinkList').on('hidden.bs.modal', function () {
		clearRecordsPageLinkList();
	})

	$('#view_modal_pageLinkList').on('hidden.bs.modal', function () {
		clearRecordsPageLinkList();
	})

	$('#sort_modal_pageLinkList').on('shown.bs.modal', function () {
        $body = $("body");
        $body.addClass("loading");
		$.get(base_url_pageLinkList + "readPageLinkListOrder.php", {
		},
		function (data, status) {
			$("#table_pageLinkList_order").html(data);
            $body.removeClass("loading");
		})
        .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
	});

	$('#sort_modal_pageLinkList').on('hidden.bs.modal', function () {
		readRecordsPageLinkList();
	})


   // Press Enter
   $('#pageLinkListSearch').keyup(function(e){
   	if(e.keyCode == 13)
   	{
   		$(this).trigger("enterKey");
   	}
   });

   // SEARCH
   $('#pageLinkListSearch').bind("enterKey",function(e){
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#pageLinkListSearch').val();
   	var selectedClm = $('#pageLinkListFilter').val();
   	var dataCount = $('#pageLinkListDataCount').val();

   	$.get(base_url_pageLinkList + "readPageLinkListRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#pageLinkListFilter').val(selectedClm);
   		$('#pageLinkListDataCount').val(dataCount);
        $body.removeClass("loading");

   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // COLUMN FILTER
   $('#pageLinkListFilter').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#pageLinkListSearch').val();
   	var selectedClm = $('#pageLinkListFilter').val();
   	var dataCount = $('#pageLinkListDataCount').val();

   	$.get(base_url_pageLinkList + "readPageLinkListRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#pageLinkListFilter').val(selectedClm);
   		$('#pageLinkListDataCount').val(dataCount);
        $body.removeClass("loading");  
   	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // DATA COUNT
   $('#pageLinkListDataCount').change(function()
   {
    $body = $("body");
    $body.addClass("loading");
   	revenueId = revenue_id_global;
   	var keyword = $('#pageLinkListSearch').val();
   	var selectedClm = $('#pageLinkListFilter').val();
   	var dataCount = $('#pageLinkListDataCount').val();

   	$.get(base_url_pageLinkList + "readPageLinkListRecords.php",{
   		keyword: keyword,
   		selectedClm: selectedClm,
   		revenueId: revenueId,
   		dataCount: dataCount,
   	},function(data){
   		$('.records_content').html(data);
   		$('#pageLinkListFilter').val(selectedClm);
   		$('#pageLinkListDataCount').val(dataCount);
        $body.removeClass("loading"); 
   	})
    .fail(function(xhr, status, error) {
        alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   });


  
// });

// Read records
function readRecordsPageLinkList(halaman, keyword, selectedClm, sort, columnName, dataCount) {

	revenueId = revenue_id_global;
	$body = $("body");
	$body.addClass("loading");
	if(dataCount)
		var dataCount = $('#pageLinkListDataCount').val();
	else
		var dataCount = 5;
	$.get(base_url_pageLinkList + "readPageLinkListRecords.php", {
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
		$('#pageLinkListDataCount').val(dataCount);
		$body.removeClass("loading");
	})
    .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});


}


function sortPageLinkList(n) {
	var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
	table = document.getElementById("pageLinkListTable");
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

