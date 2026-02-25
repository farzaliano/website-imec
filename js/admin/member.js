var base_url_member = "../function/member/";
var base_url_function = "../function/";
var base_url_file_member = "../files/membership_only_pages/member_appointment_details/";
var base_url_registrasi_member = "../function/membership/CMS/";

function resendEmail(id) {
   $body = $("body");
   $body.addClass("loading"); 

   $.post(base_url_registrasi_member + "resendEmail.php", {
         id: id
      }, function(data, status){
         console.log(data);
         if (data == "success") 
         {
            alert("Success resend email");
            $body.removeClass("loading"); 
         }
         else
         {
            alert("Gagal resend email");
            $body.removeClass("loading"); 
         }
         
      })
        .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
}

$('#update_modal_member').on('hidden.bs.modal', function () {
   clearRecordsMember();
})

$('#view_modal_member').on('hidden.bs.modal', function () {
   clearRecordsMember();
})

   // Press Enter
   $('#memberSearch').keyup(function(e){
      if(e.keyCode == 13)
      {
         $(this).trigger("enterKey");
      }
   });

   // SEARCH
   $('#memberSearch').bind("enterKey",function(e){

      $body = $("body");
      $body.addClass("loading");

      revenueId = revenue_id_global;
      var keyword = $('#memberSearch').val();
      var selectedClm = $('#memberFilter').val();
      var dataCount = $('#memberDataCount').val();

      $.get(base_url_member + "readMemberRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberFilter').val(selectedClm);
         $('#memberDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   });

   // COLUMN FILTER
   $('#memberFilter').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#memberSearch').val();
      var selectedClm = $('#memberFilter').val();
      var dataCount = $('#memberDataCount').val();

      $.get(base_url_member + "readMemberRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberFilter').val(selectedClm);
         $('#memberDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });

   });

   // DATA COUNT
   $('#memberDataCount').change(function()
   {
      $body = $("body");
      $body.addClass("loading");
      revenueId = revenue_id_global;
      var keyword = $('#memberSearch').val();
      var selectedClm = $('#memberFilter').val();
      var dataCount = $('#memberDataCount').val();

      $.get(base_url_member + "readMemberRecords.php",{
         keyword: keyword,
         selectedClm: selectedClm,
         revenueId: revenueId,
         dataCount: dataCount
      },function(data){
         $('.records_content').html(data);
         $('#memberFilter').val(selectedClm);
         $('#memberDataCount').val(dataCount);
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });


   });


   $('#add_modal_member_voucher').on('shown.bs.modal', function (e) {

      var id = $('#member_voucher_id').val();

      $body = $("body");
      $body.addClass("loading");

      $.post("../function/voucher/readVoucherSelect.php", 
      {

      },
      function (data, status) {   
        $("#member_voucher_select").html(data);
        $body.removeClass("loading");
     })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });


   });


// Read records
function readRecordsMember() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_member + "readMemberRecords.php", {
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




function clearRecordsMember()
{
   document.getElementById("modalFormViewMember").reset();
   document.getElementById("modalFormUpdateMember").reset();
   document.getElementById("modalFormAddMemberReward").reset();
   RemoveClassMember('');
}


function RemoveClassMember(status_data) 
{

   if (status_data == "add") 
   {
      $("#member_name").removeClass('errorValidation');
      $("#member_email").removeClass('errorValidation');
      $("#member_active_date").removeClass('errorValidation');
      $("#member_expire_date").removeClass('errorValidation');
   }
   else
   {
      $("#update_member_name").removeClass('errorValidation');
      $("#update_member_email").removeClass('errorValidation');
      $("#update_member_active_date").removeClass('errorValidation');
      $("#update_member_expire_date").removeClass('errorValidation');
   }
}

 //ERROR VALIDATION
 function ErrorEmptyFieldMember(status_data, member_name) {

   if (member_name == "") 
   {
      if(status_data == "add")
      {
         $("#member_name").addClass('errorValidation');
         $("#member_name").focus();
      }
      else
      {
         $("#update_member_name").addClass('errorValidation');
         $("#update_member_name").focus();
      }  
   }

   // if (member_email == "") 
   // {
   //    if(status_data == "add")
   //    {
   //       $("#member_email").addClass('errorValidation');
   //       $("#member_email").focus();
   //    }
   //    else
   //    {
   //       $("#update_member_email").addClass('errorValidation');
   //       $("#update_member_email").focus();
   //    }  
   // }



   alert("Harap isi field yang ditandai");

}


function MemberExpireDateNotValid(status_data) {

   if (status_data == "add") 
   {
      $("#member_expire_date").addClass('errorValidation');
      $("#member_expire_date").focus();
   }
   else
   {
      $("#update_member_expire_date").addClass('errorValidation');
      $("#update_member_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid !");

}

// View data by id
function ViewDataMember(id) {

   $body = $("body");
   $body.addClass("loading");
   var member_id = id;
   var view_member = true;
   $.post("../modal/admin/modalMember.php", {
      member_id:member_id,
      view_member:view_member,
   },
   function (data, status) {
      $("#active_modals").html(data);
      // $('.view_voucher_list').remove();

      $.post(base_url_member + "readMemberDetails.php",
      {
         id:id
      },
      function (data, status) {
         // Parse json data
         var member = JSON.parse(data);
         
         // Adding existing values to the modal popup fields
         (member[0].applicant_id) ? $("#view_applicant_id").text(member[0].applicant_id)  :  $("#view_applicant_id").text("-");
         (member[0].kategori_applicant) ? $("#view_applicant_category").text(member[0].kategori_applicant)  :  $("#view_applicant_category").text("-");
         (member[0].applicant_name) ? $("#view_applicant_name").text(member[0].applicant_name)  :  $("#view_applicant_name").text("-");
         (member[0].applicant_email) ? $("#view_applicant_email").text(member[0].applicant_email)  :  $("#view_member_name").text("-");
         (member[0].applicant_phone) ? $("#view_applicant_phone").text(member[0].applicant_phone)  :  $("#view_applicant_phone").text("-");

         (member[0].member_id) ? $("#view_member_id").text(member[0].member_id)  :  $("#view_member_id").text("-");
         (member[0].kategori_member) ? $("#view_member_category").text(member[0].kategori_member)  :  $("#view_member_category").text("-");         
         (member[0].member_name) ? $("#view_member_name").text(member[0].member_name)  :  $("#view_member_name").text("-");
         (member[0].member_address) ? $("#view_member_address").text(member[0].member_address)  :  $("#view_member_address").text("-");
         (member[0].member_phone) ? $("#view_member_phone").text(member[0].member_phone)  :  $("#view_member_phone").text("-");
         (member[0].member_membership) ? $("#view_member_membership").text(member[0].membership_name)  :  $("#view_member_membership").text("-");
         (member[0].member_email) ? $("#view_member_email").text(member[0].member_email)  :  $("#view_member_email").text("-");
         (member[0].total_reward) ? $("#view_member_reward_point").text(member[0].total_reward)  :  $("#view_member_reward_point").text("-");
         (member[0].exam_result) ? $("#view_member_exam_result").text(member[0].exam_result) && $("#view_member_exam_result_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_result) :  $("#view_member_exam_result").text("-");
         (member[0].exam_report) ? $("#view_member_exam_report").text(member[0].exam_report) && $("#view_member_exam_report_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_report)  :  $("#view_member_exam_report").text("-");
         (member[0].exam_schedule) ? $("#view_member_exam_schedule").text(member[0].exam_schedule) && $("#view_member_exam_schedule_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_schedule)  :  $("#view_member_exam_schedule").text("-");
         
         if (member[0].member_status == 0) 
         {
            var memberstatus = "Tidak Aktif";
         }
         else if (member[0].member_status == 1) 
         {
            var memberstatus = "Aktif";
         }
         else
         {
            var memberstatus = "-";
         }

         $("#view_member_status").text(memberstatus);
         (member[0].member_active_date) ? $("#view_member_active_date").text(member[0].member_active_date)  :  $("#view_member_active_date").text("-");
         (member[0].member_expire_date) ? $("#view_member_expire_date").text(member[0].member_expire_date)  :  $("#view_member_expire_date").text("-");

         $('.view_voucher') .append("<div class=view_voucher_list></div>");
         if(member.voucher_count > 0)
         {              
            $('.view_voucher_list') .append("<ul class='voucher_list'></ul>");

            for(var i = 0; i<member.voucher_count; i++)
            {

               $('.voucher_list').append("<li>" + member[i+1].voucher_name + "</li>");
               
            }
         }
         else
         {
            $('.view_voucher_list') .append("<div><small>(tidak memiliki voucher)</small></div>");

         }
         $body.removeClass("loading");
      })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
      $("#view_modal_member").modal("show");
   })
.fail(function(xhr, status, error) {
 alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});  

   //  Open modal popup
   // $("#view_modal_member").modal("show");
}

function UseVoucher(id, member_id)
{
   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menandai bahwa voucher milik Kandidat ini akan dipakai?");

   if (conf == true) {
      $.post(base_url_voucherHistory + "useVoucher.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses mengubah data voucher !"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsVoucher(member_id);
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

function DeleteMemberVoucher(id)
{

   $body = $("body");
   $body.addClass("loading");

   var member_id = $("#member_voucher_id").val();

   var conf = confirm("Anda yakin ingin menghapus voucher milik Kandidat ini?");

   if (conf == true) {
      $.post(base_url_member + "deleteMemberVoucher.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus voucher milik kandidat!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsVoucher(member_id);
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

function DeleteMemberReward(id)
{

   $body = $("body");
   $body.addClass("loading");

   var member_id = $("#member_reward_id").val();

   var conf = confirm("Anda yakin ingin menghapus reward milik Kandidat ini?");

   if (conf == true) {
      $.post(base_url_member + "deleteMemberReward.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsRewardHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus reward !"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsReward(member_id);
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

function DeleteMemberSchedule(id)
{

   $body = $("body");
   $body.addClass("loading");

   var member_id = $("#member_schedule_id").val();

   var conf = confirm("Anda yakin ingin menghapus jadwal ujian milik Kandidat ini?");

   if (conf == true) {
      $.post(base_url_member + "deleteMemberSchedule.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus jadwal ujian!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsSchedule(member_id);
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

function DeleteMemberExamReport(id)
{

   $body = $("body");
   $body.addClass("loading");

   var member_id = $("#member_exam_report_id").val();

   var conf = confirm("Anda yakin ingin menghapus Examiner Materials milik Kandidat ini?");

   if (conf == true) {
      DeleteImage(id, base_url_file_member, "member_exam_report_file", "member_exam_report", "member_exam_report_id");
      $.post(base_url_member + "deleteMemberExamReport.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus Examiner Materials!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsExamReport(member_id);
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

function DeleteMemberAppointmentDetail(id)
{

   $body = $("body");
   $body.addClass("loading");

   var member_id = $("#member_appointment_detail_id").val();

   var conf = confirm("Anda yakin ingin menghapus Appointment Detail milik Kandidat ini?");

   if (conf == true) {
      DeleteImage(id, base_url_file_member, "member_appointment_file", "member_appointment_detail", "member_appointment_detail_id");
      $.post(base_url_member + "deleteMemberAppointmentDetail.php", {
         id: id
      },
      function (data, status) {
         // reload member by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus Appointment Detail!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetMemberDetailsAppointmentDetail(member_id);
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

function DeleteMember(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data Kandidat ini?");

   if (conf == true) 
   {
      var conf2 = confirm("*)CATATAN : Data-data milik Kandidat seperti Reward, Voucher, Individual Timetable, Exam Appointment Detail, Examiner Materials akan ikut terhapus. Lanjutkan?");
      if (conf2 == true) 
      {
         $.post(base_url_member + "deleteMember.php", {
            id: id
         },
         function (data, status) {
         // reload member by using readRecords();
         readRecordsMember();
         // $body.removeClass("loading");
         alert("Sukses menghapus data !"); 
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
  else
  {
     $body.removeClass("loading"); 
  }
}

// Read record by id
function GetMemberDetails(id) {

   $body = $("body");
   $body.addClass("loading");
   var member_id = id;
   $.post("../modal/admin/modalMember.php", {
      member_id:member_id,
   },
   function (data, status) {
      $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#update_member_id").val(id);
   // $('.view_voucher_list').remove();

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].total_reward) ? $("#update_member_reward_point").text(member[0].total_reward)  :  $("#update_member_reward_point").text("-");

      (member[0].applicant_id) ? $("#update_applicant_id").text(member[0].applicant_id)  :  $("#update_applicant_id").text("-");
      (member[0].kategori_applicant) ? $("#update_applicant_category").text(member[0].kategori_applicant)  :  $("#update_applicant_category").text("-");
      (member[0].applicant_name) ? $("#update_applicant_name").text(member[0].applicant_name)  :  $("#update_applicant_name").text("-");
      (member[0].applicant_email) ? $("#update_applicant_email").text(member[0].applicant_email)  :  $("#update_applicant_email").text("-");
      (member[0].applicant_phone) ? $("#update_applicant_phone").text(member[0].applicant_phone)  :  $("#update_applicant_phone").text("-");

      // (member[0].kategori_member) ? $("#update_member_category").text(member[0].kategori_member)  :  $("#update_member_category").text("-");
      // $("#update_member_category").val(member[0].kategori_member);
      $("#update_member_id").text(member[0].member_id);
      $("#update_member_name").val(member[0].member_name);
      $("#update_member_address").val(member[0].member_address);
      $("#update_member_phone").val(member[0].member_phone);
      $("#update_member_membership").val(member[0].member_membership);
      // $("#update_member_email").val(member[0].member_email);
      $("#update_member_status").val(member[0].member_status);
      $("#update_member_active_date").val(member[0].member_active_date);
      $("#update_member_expire_date").val(member[0].member_expire_date);

      (member[0].exam_result) ? $("#current_member_exam_result").text(member[0].exam_result) && $("#update_member_exam_result_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_result) :  $("#current_member_exam_result").text("") && $("#update_member_exam_result_anchor").attr("href", "#");
      (member[0].exam_report) ? $("#current_member_exam_report").text(member[0].exam_report) && $("#update_member_exam_report_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_report)  :  $("#current_member_exam_report").text("") && $("#update_member_exam_report_anchor").attr("href", "");
      (member[0].exam_schedule) ? $("#current_member_exam_schedule").text(member[0].exam_schedule) && $("#update_member_exam_schedule_anchor").attr("href", "../files/membership_only_pages/" + member[0].exam_schedule)  :  $("#current_member_exam_schedule").text("") && $("#update_member_exam_schedule_anchor").attr("href", "");



      $('.view_voucher') .append("<div class=view_voucher_list></div>");
      if(member.voucher_count > 0)
      {              
         $('.view_voucher_list') .append("<ul class='voucher_list'></ul>");

         for(var i = 0; i<member.voucher_count; i++)
         {

            $('.voucher_list').append("<li>" + member[i+1].voucher_name + "</li>");

         }
      }
      else
      {
         $('.view_voucher_list') .append("<div><small>(tidak memiliki voucher)</small></div>");

      }

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   
   $("#update_modal_member").modal("show");
})
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   //  Open modal popup
   // $("#update_modal_member").modal("show");
}

function GetMemberDetailsReward(id) {

 $body = $("body");
 $body.addClass("loading");
 var member_id = id;
 $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);

   // Add id to the hidden field for future usage
   $("#member_reward_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_reward_name").text(member[0].member_name)  :  $("#member_reward_name").text("-");
      (member[0].member_email) ? $("#member_reward_email").text(member[0].member_email)  :  $("#member_reward_email").text("-");
      (member[0].total_reward) ? $("#total_member_reward_point").text(member[0].total_reward)  :  $("#total_member_reward_point").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_member_reward").modal("show");
});   
}

function GetMemberDetailsVoucherAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#add_member_voucher_id").val(id);


   //  Open modal popup
   $("#add_modal_member_voucher").modal("show");
   $body.removeClass("loading");
}

function GetMemberDetailsRewardAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   //  Open modal popup
   $("#add_modal_member_reward").modal("show");
   $body.removeClass("loading");
}

function ViewMemberDetailsVoucher(id) {

 $body = $("body");
 $body.addClass("loading");
 var member_id = id;
 $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#member_voucher_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_voucher_name").text(member[0].member_name)  :  $("#member_voucher_name").text("-");
      (member[0].member_email) ? $("#member_voucher_email").text(member[0].member_email)  :  $("#member_voucher_email").text("-");

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }); 

   //  Open modal popup
   $("#update_modal_member_voucher").modal("show");
}); 
}

function GetMemberDetailsVoucher(id) {

 $body = $("body");
 $body.addClass("loading");
 var member_id = id;
 $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#member_voucher_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_voucher_name").text(member[0].member_name)  :  $("#member_voucher_name").text("-");
      (member[0].member_email) ? $("#member_voucher_email").text(member[0].member_email)  :  $("#member_voucher_email").text("-");

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }); 

   //  Open modal popup
   $("#update_modal_member_voucher").modal("show");
}); 
}



function GetMemberDetailsRewardAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   //  Open modal popup
   $("#add_modal_member_reward").modal("show");
   $body.removeClass("loading");
}



function GetMemberDetailsSchedule(id) {

  $body = $("body");
  $body.addClass("loading");
  var member_id = id;
  $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#member_schedule_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_schedule_name").text(member[0].member_name)  :  $("#member_schedule_name").text("-");
      (member[0].member_email) ? $("#member_schedule_email").text(member[0].member_email)  :  $("#member_schedule_email").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_member_schedule").modal("show");
}); 
}

function GetMemberDetailsScheduleAdd(id) {

 $body = $("body");
 $body.addClass("loading");


   //  Open modal popup
   $("#add_modal_member_schedule").modal("show");
   $body.removeClass("loading");
}

function GetMemberDetailsExamReport(id) {

  $body = $("body");
  $body.addClass("loading");
  var member_id = id;
  $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#member_exam_report_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_exam_report_name").text(member[0].member_name)  :  $("#member_exam_report_name").text("-");
      (member[0].member_email) ? $("#member_exam_report_email").text(member[0].member_email)  :  $("#member_exam_report_email").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_member_exam_report").modal("show");
}); 
}

function GetMemberDetailsExamReportAdd(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#add_member_exam_report_id").val(id);

   //  Open modal popup
   $("#add_modal_member_exam_report").modal("show");
   $body.removeClass("loading");
}

function GetMemberDetailsExamReportUpdate(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#update_detail_member_exam_report_id").val(id);
 $.post(base_url_member + "readMemberExamReportDetails.php",
 {
   id:id
},
function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member.member_exam_report_date) ? $("#update_member_exam_report_date").val(member.member_exam_report_date)  :  null ;
      (member.member_exam_report_name) ? $("#update_member_exam_report_file_name").val(member.member_exam_report_name)  :  null;
      (member.member_exam_report_info) ? $("#update_member_exam_report_info").text(member.member_exam_report_info)  :  null;
      (member.member_exam_report_file) ? $("#current_member_exam_report_file").text(member.member_exam_report_file)  :  $("#current_member_exam_report_file").text("-");
      (member.member_exam_report_file) ? $("#current_member_exam_report_file_2").text(member.member_exam_report_file)  :  null;

      (member.user_create) ? $("#member_exam_report_user_create").text(member.user_create)  :  $("#member_exam_report_create").text("-");
      (member.user_create_date) ? $("#member_exam_report_user_create_date").text(member.user_create_date)  :  $("#member_exam_report_create_date").text("-");
      (member.user_update) ? $("#member_exam_report_user_update").text(member.user_update)  :  $("#member_exam_report_update").text("-");
      (member.user_update_date) ? $("#member_exam_report_user_update_date").text(member.user_update_date)  :  $("#member_exam_report_update_date").text("-");
      $body.removeClass("loading");
   })
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#update_detail_modal_member_exam_report").modal("show");
   $body.removeClass("loading");
}

function GetMemberDetailsAppointmentDetail(id) {

  $body = $("body");
  $body.addClass("loading");
  var member_id = id;
  $.post("../modal/admin/modalMember.php", {
   member_id:member_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#member_appointment_detail_id").val(id);

   $.post(base_url_member + "readMemberDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member[0].member_name) ? $("#member_appointment_detail_name").text(member[0].member_name)  :  $("#member_appointment_detail_name").text("-");
      (member[0].member_email) ? $("#member_appointment_detail_email").text(member[0].member_email)  :  $("#member_appointment_detail_email").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_member_appointment_detail").modal("show");
}); 
}

function GetMemberDetailsAppointmentDetailAdd(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#add_member_appointment_detail_id").val(id);

   //  Open modal popup
   $("#add_modal_member_appointment_detail").modal("show");
   $body.removeClass("loading");
}



function GetMemberDetailsExamReportAdd(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#add_member_exam_report_id").val(id);

   //  Open modal popup
   $("#add_modal_member_exam_report").modal("show");
   $body.removeClass("loading");
}



function GetMemberDetailsAppointmentDetailUpdate(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#update_member_appointment_detail_id").val(id);
 $.post(base_url_member + "readMemberAppointmentDetail.php",
 {
   id:id
},
function (data, status) {

      // Parse json data
      var member = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (member.member_appointment_name) ? $("#update_member_appointment_detail_name").val(member.member_appointment_name)  :  null ;
      (member.member_appointment_active_date) ? $("#update_member_appointment_detail_active_date").val(member.member_appointment_active_date)  :  $("#update_member_appointment_detail_active_date").val("-");
      (member.member_appointment_expire_date) ? $("#update_member_appointment_detail_expire_date").val(member.member_appointment_expire_date)  :  $("#update_member_appointment_detail_expire_date").val("-");
      (member.member_appointment_file) ? $("#current_member_appointment_detail_file").text(member.member_appointment_file)  :  $("#current_member_appointment_detail_file").text("-");
      (member.member_appointment_file) ? $("#current_member_appointment_detail_file_2").text(member.member_appointment_file)  :  null;


      (member.user_create) ? $("#member_appointment_detail_user_create").text(member.user_create)  :  $("#member_appointment_detail_user_create").text("-");
      (member.user_create_date) ? $("#member_appointment_detail_user_create_date").text(member.user_create_date)  :  $("#member_appointment_detail_user_create_date").text("-");
      (member.user_update) ? $("#member_appointment_detail_user_update").text(member.user_update)  :  $("#member_appointment_detail_user_update").text("-");
      (member.user_update_date) ? $("#member_appointment_detail_user_update_date").text(member.user_update_date)  :  $("#member_appointment_detail_user_update_date").text("-");
      $body.removeClass("loading");
   })
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#update_detail_modal_member_appointment_detail").modal("show");
   $body.removeClass("loading");
}

function AddRewardMember() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var member_name =  $("#member_reward_name").text();
   var member_id = $("#member_reward_id").val();
   var reward_point = $("#member_reward_point").val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_member + "addMemberReward.php", 
   {
      member_id: member_id,
      reward_point: reward_point,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        $("#member_reward_point").addClass('errorValidation');
        $("#member_reward_point").focus();
        alert("Harap untuk memasukkan nilai Reward terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  
      $("#member_reward_point").addClass('errorValidation');
      alert("Sukses menambah reward untuk " + member_name + " sebesar " + reward_point + "poin");
         // close the pop up
         $("#add_modal_member_reward").modal("hide");
         // read records again;
         // readRecordsMember();
         // clear fields from the popup
         clearRecordsMember();
         GetMemberDetailsReward(member_id);
         $body.removeClass("loading");
      }
      else
      {
         $("#member_reward_point").addClass('errorValidation');
         alert("Gagal menambah reward untuk " + member_name + " sebesar " + reward_point + "poin");
         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
   
}

function AddVoucherMember() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var member_name =  $("#member_voucher_name").text();
   var member_id = $("#member_voucher_id").val();
   var voucher_id = $("#member_voucher_select").val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_member + "addMemberVoucher.php", 
   {
      member_id: member_id,
      voucher_id: voucher_id,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        $("#member_voucher_select").addClass('errorValidation');
        $("#member_voucher_select").focus();
        alert("Harap untuk memilih voucher terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  
      $("#member_voucher_select").removeClass('errorValidation');
      alert("Sukses menambah voucher untuk " + member_name + ".");
         // close the pop up
         $("#add_modal_member_voucher").modal("hide");
         // read records again;
         // readRecordsMember();
         GetMemberDetailsVoucher(member_id);

         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");
      }
      else
      {
         $("#member_voucher_select").removeClass('errorValidation');
         alert("Gagal menambah voucher untuk " + member_name + ".");

         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
}

function AddScheduleMember() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var member_name =  $("#member_schedule_name").text();
   var member_id = $("#member_schedule_id").val();
   var exam_schedule_id = $("#member_schedule_select").val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_member + "addMemberSchedule.php", 
   {
      member_id: member_id,
      exam_schedule_id: exam_schedule_id,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        $("#member_schedule_select").addClass('errorValidation');
        $("#member_schedule_select").focus();
        alert("Harap untuk memilih jadwal ujian terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  
      $("#member_schedule_select").removeClass('errorValidation');
      alert("Sukses menambah jadwal ujian untuk " + member_name + ".");
         // close the pop up
         $("#add_modal_member_schedule").modal("hide");
         // read records again;
         // readRecordsMember();
         GetMemberDetailsSchedule(member_id);
         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");
      }
      else
      {
         $("#member_schedule_select").removeClass('errorValidation');
         alert("Gagal menambah jadwal ujian untuk " + member_name + ".");
         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
}

function AddExamReportMember(){

   $body = $("body");
   $body.addClass("loading");

   var member_name =  $("#member_exam_report_name").text();
   var member_id = $("#member_exam_report_id").val();
   // var member_exam_report_file = $("#member_exam_report_file").val();

   var form = $('#modalFormAddMemberExamReport')[0]; 
   var formData = new FormData(form);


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
      url: base_url_member + "addMemberExamReport.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         $('#progressBar').text('');
         if(response == "ERROR_FIELD_NULL")
         {
            // Remove CSS Class
            $("#member_exam_report_file_box").addClass('errorValidation');
            $("#member_exam_report_file").focus();
            alert("Harap untuk memilih file terlebih dahulu");
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  

            $("#member_exam_report_file_box").removeClass('errorValidation');
            alert("Sukses menambah Examiner Materials untuk " + member_name + ".");
         // close the pop up
         $("#add_modal_member_exam_report").modal("hide");
         // read records again;
         // readRecordsMember();
         GetMemberDetailsExamReport(member_id);
         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");
         $('.modal-backdrop').remove();

      }
      else
      {
         $("#member_exam_report_file_box").removeClass('errorValidation');
         alert("Gagal menambah Examiner Materials untuk " + member_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
}

function UpdateExamReportMember(){

   $body = $("body");
   $body.addClass("loading");

   var member_name =  $("#member_exam_report_name").text();
   var member_id = $("#member_exam_report_id").val();
   // var member_exam_report_file = $("#member_exam_report_file").val();

   var form = $('#modalFormUpdateDetailMemberExamReport')[0]; 
   var formData = new FormData(form);


   $.ajax({
     url: base_url_member + "updateMemberExamReportDetails.php",
     method: 'POST',
     data: formData,
     contentType: false,
     processData: false,
     success: function(response){
      if (response == "success")
      {  

         alert("Sukses mengubah data Examiner Materials untuk " + member_name + ".");
         // close the pop up
         $("#update_detail_modal_member_exam_report").modal("hide");
         // read records again;
         // readRecordsMember();

         GetMemberDetailsExamReport(member_id);
         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");

      }
      else
      {
         alert("Gagal menambah Examiner Materials untuk " + member_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
   $('.modal-backdrop').remove();
}

function AddAppointmentDetailMember(){

   $body = $("body");
   $body.addClass("loading");

   var member_name =  $("#member_appointment_detail_name").text();
   var member_id = $("#member_appointment_detail_id").val();
   // var member_appointment_detail_file = $("#member_appointment_detail_file").val();

   var form = $('#modalFormAddMemberAppointmentDetail')[0]; 
   var formData = new FormData(form);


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
      url: base_url_member + "addMemberAppointmentDetail.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
         $('#progressBar').text('');
         if(response == "ERROR_FIELD_NULL")
         {
            $("#add_member_appointment_detail_file_box").removeClass('errorValidation');
            $("#add_member_appointment_detail_name").addClass('errorValidation');
            $("#add_member_appointment_detail_name").focus();
            alert("Harap isi field yang ditandai");
            $body.removeClass("loading");
         }
         else if(response == "ERROR_FILE_NULL")
         {
            $("#add_member_appointment_detail_name").removeClass('errorValidation');
            $("#add_member_appointment_detail_file_box").addClass('errorValidation');
            $("#add_member_appointment_detail_file").focus();
            alert("Harap untuk memilih file terlebih dahulu");
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  
            $("#add_member_appointment_detail_name").removeClass('errorValidation');
            $("#add_member_appointment_detail_file_box").removeClass('errorValidation');
            alert("Sukses menambah File Appointment Detail untuk " + member_name + ".");
         // close the pop up
         $("#add_modal_member_appointment_detail").modal("hide");
         // read records again;
         // readRecordsMember();
         GetMemberDetailsAppointmentDetail(member_id);
         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");
         $('.modal-backdrop').remove();

      }
      else
      {
         $("#member_appointment_detail_file_box").removeClass('errorValidation');
         alert("Gagal menambah File Appointment Detail untuk " + member_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
}

function UpdateAppointmentDetailMember(){

   $body = $("body");
   $body.addClass("loading");

   var member_name =  $("#member_appointment_detail_name").text();
   var member_id = $("#member_appointment_detail_id").val();
   // var member_appointment_detail_file = $("#member_appointment_detail_file").val();

   var form = $('#modalFormUpdateDetailMemberAppointmentDetail')[0]; 
   var formData = new FormData(form);
   formData.append("member_id", member_id);


   $.ajax({
     url: base_url_member + "updateMemberAppointmentDetails.php",
     method: 'POST',
     data: formData,
     contentType: false,
     processData: false,
     success: function(response){
      if (response == "success")
      {  

         alert("Sukses mengubah data Appointment Detail untuk " + member_name + ".");
         // close the pop up
         $("#update_detail_modal_member_appointment_detail").modal("hide");
         // read records again;
         // readRecordsMember();

         GetMemberDetailsAppointmentDetail(member_id);
         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");

      }
      else
      {
         alert("Gagal menambah Appointment Detail untuk " + member_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
   $('.modal-backdrop').remove();
}



function UpdateMemberDetails() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var update_member_id = $("#update_member_id").val();
   // var update_member_category = $("#update_member_category").val();
   var update_member_address = $("#update_member_address").val();
   var update_member_name = $("#update_member_name").val();
   var update_member_phone = $("#update_member_phone").val();
   var update_member_membership = $("#update_member_membership").val();
   // var update_member_email = $("#update_member_email").val();
   var update_member_status = $("#update_member_status").val();
   var update_member_active_date = $("#update_member_active_date").val();
   var update_member_expire_date = $("#update_member_expire_date").val();


   // DATA VALIDATION
   if(update_member_name == "")
   {
      RemoveClassMember('');
      ErrorEmptyFieldMember('', update_member_name);
      $body.removeClass("loading");
      return false;
   }

   // EXPIRE DATE VALIDATION
   if(update_member_active_date > update_member_expire_date)
   {
      RemoveClassMember('');
      MemberExpireDateNotValid('');
      $body.removeClass("loading");
      return false;
   }


   
   // Update details by requesting to the server using AJAX
   $.post(base_url_member + "updateMemberDetails.php", 
   {
      update_member_id: update_member_id,
      // update_member_category:update_member_category,
      update_member_name: update_member_name,
      update_member_phone:update_member_phone,
      update_member_address: update_member_address,
      update_member_membership: update_member_membership,
      // update_member_email: update_member_email,
      update_member_status: update_member_status,
      update_member_active_date: update_member_active_date,
      update_member_expire_date: update_member_expire_date,
   },
   function (data, status) {


      if (data == "success")
      {  
         alert("Success ubah data " + update_member_name);

         // close the pop up
         $("#update_modal_member").modal("hide");

         // Remove CSS Class
         RemoveClassMember('');

         // read records again;
         readRecordsMember();

         // clear fields from the popup
         clearRecordsMember();
         $body.removeClass("loading");
      }
      else
      {
         alert("Gagal ubah data " + update_member_name);
         $body.removeClass("loading");
      }

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });




}

function sortMember(n) {
   return false;
   var table, rows, switching, i, x, y, shouldSwitch, sort, switchcount = 0;
   table = document.getElementById("memberTable");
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

