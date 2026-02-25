var base_url_memberScheduleHistory = "../function/member-schedule-history/";
// var base_url_function = "../function/";


   // Press Enter
   $('#memberScheduleHistorySearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#memberScheduleHistorySearch').bind("enterKey",function(e){
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#memberScheduleHistorySearch').val();
      var selectedClm = $('#memberScheduleHistoryFilter').val();
      var dataCount = $('#memberScheduleHistoryDataCount').val();

      $.get(base_url_memberScheduleHistory + "readMemberScheduleHistoryRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberScheduleHistoryFilter').val(selectedClm);
         $('#memberScheduleHistoryDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // COLUMN FILTER

   $('#memberScheduleHistoryFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#memberScheduleHistorySearch').val();
      var selectedClm = $('#memberScheduleHistoryFilter').val();
      var dataCount = $('#memberScheduleHistoryDataCount').val();

      $.get(base_url_memberScheduleHistory + "readMemberScheduleHistoryRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberScheduleHistoryFilter').val(selectedClm);
         $('#memberScheduleHistoryDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
   });

   // DATA COUNT
   $('#memberScheduleHistoryDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#memberScheduleHistorySearch').val();
      var selectedClm = $('#memberScheduleHistoryFilter').val();
      var dataCount = $('#memberScheduleHistoryDataCount').val();

      $.get(base_url_memberScheduleHistory + "readMemberScheduleHistoryRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberScheduleHistoryFilter').val(selectedClm);
         $('#memberScheduleHistoryDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

   });
// });

// Read records
function readRecordsMemberScheduleHistory(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   if(dataCount)
      var dataCount = $('#memberScheduleHistoryDataCount').val();
   else
      var dataCount = 5;

   $.get(base_url_memberScheduleHistory + "readMemberScheduleHistoryRecords.php", {
      halaman: halaman,
      keyword: keyword,
      selectedClm: selectedClm,
      sort: sort,
      columnName: columnName,
      revenueId: revenueId,
      dataCount:dataCount
   },
   function (data, status) {
      $(".records_content").html(data);
      $('#memberScheduleHistoryDataCount').val(dataCount);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
	alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}

function sortMemberScheduleHistory(n) {
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("memberScheduleHistoryTable");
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

