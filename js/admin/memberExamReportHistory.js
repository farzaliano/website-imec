var base_url_memberExamReportHistory = "../function/member-exam-report-history/";

// Read records
function readRecordsMemberExamReportHistory() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_memberExamReportHistory + "readMemberExamReportHistoryRecords.php", {
      revenueId: revenueId,
   },
   function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}


function clearRecordsMemberExamReportHistory()
{
   document.getElementById("modalFormViewMemberExamReport").reset();

}


// View data by id
function ViewDataExamReportHistory(id) {

   $body = $("body");
   $body.addClass("loading");
   var member_exam_report_id = id;

   $.post("../modal/admin/modalMemberExamReportHistory.php", {
      member_exam_report_id:member_exam_report_id,

   },
   function (data, status) {
      $("#active_modals").html(data);

      $("#view_modal_member_exam_report").modal("show");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 }); 
   $body.removeClass("loading");
}

