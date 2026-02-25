var base_url_applicant = "../function/applicant/";
var base_url_function = "../function/";
var base_url_file_applicant = "../files/membership_only_pages/applicant_appointment_details/";
var base_url_registrasi_member = "../function/membership/CMS/";

function resendEmail(id) {
   $body = $("body");
   $body.addClass("loading"); 

   $.post(base_url_registrasi_member + "resendEmail.php", {
         id: id
      }, function(data, status){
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

$('#update_modal_applicant').on('hidden.bs.modal', function () {
   clearRecordsApplicant();
})

$('#view_modal_applicant').on('hidden.bs.modal', function () {
   clearRecordsApplicant();
})

   $('#add_modal_applicant_voucher').on('shown.bs.modal', function (e) {

      var id = $('#applicant_voucher_id').val();

      $body = $("body");
      $body.addClass("loading");

      $.post("../function/voucher/readVoucherSelect.php", 
      {

      },
      function (data, status) {   
        $("#add_applicant_voucher_select").html(data);
        $body.removeClass("loading");
     })
      .fail(function(xhr, status, error) {
       alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });


   });


// Read records
function readRecordsApplicant() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_applicant + "readApplicantRecords.php", {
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




function clearRecordsApplicant()
{
   document.getElementById("modalFormViewApplicant").reset();
   document.getElementById("modalFormUpdateApplicant").reset();
   document.getElementById("modalFormAddApplicantReward").reset();
   RemoveClassApplicant('');
}


function RemoveClassApplicant(status_data) 
{

   if (status_data == "add") 
   {
      $("#applicant_name").removeClass('errorValidation');
      $("#applicant_email").removeClass('errorValidation');
      $("#applicant_phone").removeClass('errorValidation');
      $("#applicant_active_date").removeClass('errorValidation');
      $("#applicant_expire_date").removeClass('errorValidation');
   }
   else
   {
      $("#update_applicant_name").removeClass('errorValidation');
      $("#update_applicant_phone").removeClass('errorValidation');
      $("#update_applicant_email").removeClass('errorValidation');
      $("#update_applicant_active_date").removeClass('errorValidation');
      $("#update_applicant_expire_date").removeClass('errorValidation');
   }
}

 //ERROR VALIDATION
 function ErrorEmptyFieldApplicant(status_data, applicant_name, applicant_phone) {

   if (applicant_phone == "") 
   {
      if(status_data == "add")
      {
         $("#applicant_phone").addClass('errorValidation');
         $("#applicant_phone").focus();
      }
      else
      {
         $("#update_applicant_phone").addClass('errorValidation');
         $("#update_applicant_phone").focus();
      }  
   }
   if (applicant_name == "") 
   {
      if(status_data == "add")
      {
         $("#applicant_name").addClass('errorValidation');
         $("#applicant_name").focus();
      }
      else
      {
         $("#update_applicant_name").addClass('errorValidation');
         $("#update_applicant_name").focus();
      }  
   }





   alert("Harap isi field yang ditandai");

}


function ApplicantExpireDateNotValid(status_data) {

   if (status_data == "add") 
   {
      $("#applicant_expire_date").addClass('errorValidation');
      $("#applicant_expire_date").focus();
   }
   else
   {
      $("#update_applicant_expire_date").addClass('errorValidation');
      $("#update_applicant_expire_date").focus();
   }
   alert("Harap masukkan tanggal yang valid !");

}

// View data by id
function ViewDataApplicant(id) {

   $body = $("body");
   $body.addClass("loading");
   var applicant_id = id;
   var view_applicant = true;
   $.post("../modal/admin/modalApplicant.php", {
      applicant_id:applicant_id,
      view_applicant:view_applicant,
   },
   function (data, status) {
      $("#active_modals").html(data);
      // $('.view_voucher_list').remove();

      $.post(base_url_applicant + "readApplicantDetails.php",
      {
         id:id
      },
      function (data, status) {
         // Parse json data
         var applicant = JSON.parse(data);
         
         // Adding existing values to the modal popup fields
         (applicant[0].applicant_name) ? $("#view_applicant_name").text(applicant[0].applicant_name)  :  $("#view_applicant_name").text("-");
         (applicant[0].applicant_email) ? $("#view_applicant_email").text(applicant[0].applicant_email)  :  $("#view_applicant_email").text("-");
         (applicant[0].applicant_address) ? $("#view_applicant_address").text(applicant[0].applicant_address)  :  $("#view_applicant_address").text("-");
         (applicant[0].applicant_phone) ? $("#view_applicant_phone").text(applicant[0].applicant_phone)  :  $("#view_applicant_phone").text("-");
         (applicant[0].membership_name) ? $("#view_applicant_membership").text(applicant[0].membership_name)  :  $("#view_applicant_membership").text("-");
         (applicant[0].kategori_applicant) ? $("#view_applicant_category").text(applicant[0].kategori_applicant)  :  $("#view_applicant_category").text("-");

         if (applicant[0].applicant_status == 0) 
         {
            var applicantstatus = "Tidak Aktif";
         }
         else if (applicant[0].applicant_status == 1) 
         {
            var applicantstatus = "Aktif";
         }
         else
         {
            var applicantstatus = "-";
         }

         $("#view_applicant_status").text(applicantstatus);
         (applicant[0].applicant_active_date) ? $("#view_applicant_active_date").text(applicant[0].applicant_active_date)  :  $("#view_applicant_active_date").text("-");
         (applicant[0].applicant_expire_date) ? $("#view_applicant_expire_date").text(applicant[0].applicant_expire_date)  :  $("#view_applicant_expire_date").text("-");

         $('.view_voucher') .append("<div class=view_voucher_list></div>");
         if(applicant.voucher_count > 0)
         {              
            $('.view_voucher_list') .append("<ul class='voucher_list'></ul>");

            for(var i = 0; i<applicant.voucher_count; i++)
            {

               $('.voucher_list').append("<li>" + applicant[i+1].voucher_name + "</li>");
               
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
      $("#view_modal_applicant").modal("show");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });  

   //  Open modal popup
   // $("#view_modal_applicant").modal("show");
}

function UseVoucherApplicant(id, applicant_id)
{
   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menandai bahwa voucher milik Pendaftar / Penanggung Jawab ini akan dipakai?");

   if (conf == true) {
      $.post(base_url_voucherHistory + "useVoucherApplicant.php", {
         id: id
      },
      function (data, status) {
         // reload applicant by using readRecords();

         alert("Sukses mengubah data voucher !"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetApplicantDetailsVoucher(applicant_id);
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

function DeleteApplicantReward(id)
{

   $body = $("body");
   $body.addClass("loading");

   var applicant_id = $("#applicant_reward_id").val();

   var conf = confirm("Anda yakin ingin menghapus reward milik Pendaftar / Penanggung Jawab ini?");

   if (conf == true) {
      $.post(base_url_applicant + "deleteApplicantReward.php", {
         id: id
      },
      function (data, status) {

         // reload applicant by using readRecords();
         // readRecordsRewardHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus reward !"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetApplicantDetailsReward(applicant_id);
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

function DeleteApplicantVoucher(id)
{

   $body = $("body");
   $body.addClass("loading");

   var applicant_id = $("#applicant_voucher_id").val();

   var conf = confirm("Anda yakin ingin menghapus voucher milik Pendaftar / Penanggung Jawab ini?");

   if (conf == true) {
      $.post(base_url_applicant + "deleteApplicantVoucher.php", {
         id: id
      },
      function (data, status) {
         // reload applicant by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus voucher!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetApplicantDetailsVoucher(applicant_id);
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



function DeleteApplicantMember(id)
{

   $body = $("body");
   $body.addClass("loading");

   var applicant_id = $("#applicant_member_id").val();

   var conf = confirm("Anda yakin ingin menghapus member dari Pendaftar / Penanggung Jawab ini?");

   if (conf == true) 
   {
      $.post(base_url_applicant + "deleteApplicantMember.php", {
         id: id
      },
      function (data, status) {
         // reload applicant by using readRecords();
         // readRecordsMemberHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus member dari Pendaftar / Penanggung Jawab!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetApplicantDetailsMember(applicant_id);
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

function DeleteApplicant(id) {

   $body = $("body");
   $body.addClass("loading");

   var conf = confirm("Anda yakin ingin menghapus data Pendaftar / Penanggung Jawab ini?");

   if (conf == true) 
   {
      var conf2 = confirm("*)CATATAN : Data-data milik Pendaftar / Penanggung Jawab seperti Reward, Voucher akan ikut terhapus. Lanjutkan?");
      if (conf2 == true) 
      {
         $.post(base_url_applicant + "deleteApplicant.php", {
            id: id
         },
         function (data, status) {
         // reload applicant by using readRecords();
         readRecordsApplicant();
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

function DeleteApplicantAppointmentDetail(id)
{

   $body = $("body");
   $body.addClass("loading");

   var applicant_id = $("#applicant_appointment_detail_id").val();

   var conf = confirm("Anda yakin ingin menghapus Appointment Detail milik Pendaftar / Penanggung Jawab ini?");

   if (conf == true) {
      DeleteImage(id, base_url_file_applicant, "applicant_appointment_file", "applicant_appointment_detail", "applicant_appointment_detail_id");
      $.post(base_url_applicant + "deleteApplicantAppointmentDetail.php", {
         id: id
      },
      function (data, status) {
         // reload applicant by using readRecords();
         // readRecordsVoucherHistory();
         // $body.removeClass("loading");
         alert("Sukses menghapus Appointment Detail!"); 
         $body.removeClass("loading");

         $('.modal-backdrop').remove();
         GetApplicantDetailsAppointmentDetail(applicant_id);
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
function GetApplicantDetails(id) {

   $body = $("body");
   $body.addClass("loading");
   var applicant_id = id;
   $.post("../modal/admin/modalApplicant.php", {
      applicant_id:applicant_id,
   },
   function (data, status) {
      $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#update_applicant_id").val(id);
   // $('.view_voucher_list').remove();

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields

      $("#update_applicant_name").val(applicant[0].applicant_name);
      $("#update_applicant_phone").val(applicant[0].applicant_phone);
      $("#update_applicant_address").val(applicant[0].applicant_address);
      $("#update_applicant_membership").val(applicant[0].applicant_membership);
      $("#update_applicant_category").val(applicant[0].kategori_applicant);
      // $("#update_applicant_email").val(applicant[0].applicant_email);
      $("#update_applicant_status").val(applicant[0].applicant_status);
      $("#update_applicant_active_date").val(applicant[0].applicant_active_date);
      $("#update_applicant_expire_date").val(applicant[0].applicant_expire_date);


      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   
   $("#update_modal_applicant").modal("show");
})
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   //  Open modal popup
   // $("#update_modal_applicant").modal("show");
}

function GetApplicantDetailsAppointmentDetail(id) {

  $body = $("body");
  $body.addClass("loading");
  var applicant_id = id;
  $.post("../modal/admin/modalApplicant.php", {
   applicant_id:applicant_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#applicant_appointment_detail_id").val(id);

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (applicant[0].applicant_name) ? $("#applicant_appointment_detail_name").text(applicant[0].applicant_name)  :  $("#applicant_appointment_detail_name").text("-");
      (applicant[0].applicant_email) ? $("#applicant_appointment_detail_email").text(applicant[0].applicant_email)  :  $("#applicant_appointment_detail_email").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_applicant_appointment_detail").modal("show");
}); 
}

function GetApplicantDetailsAppointmentDetailUpdate(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#update_applicant_appointment_detail_id").val(id);
 $.post(base_url_applicant + "readApplicantAppointmentDetail.php",
 {
   id:id
},
function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);
console.log(applicant.applicant_appointment_active_date);
      // Adding existing values to the modal popup fields
      (applicant.applicant_appointment_name) ? $("#update_applicant_appointment_detail_name").val(applicant.applicant_appointment_name)  :  null ;
      (applicant.applicant_appointment_active_date) ? $("#update_applicant_appointment_detail_active_date").val(applicant.applicant_appointment_active_date)  :  null ;
      (applicant.applicant_appointment_expire_date) ? $("#update_applicant_appointment_detail_expire_date").val(applicant.applicant_appointment_expire_date)  :  null ;
      (applicant.applicant_appointment_file) ? $("#current_applicant_appointment_detail_file").text(applicant.applicant_appointment_file)  :  $("#current_applicant_appointment_detail_file").text("-");
      (applicant.applicant_appointment_file) ? $("#current_applicant_appointment_detail_file_2").text(applicant.applicant_appointment_file)  :  null;


      (applicant.user_create) ? $("#applicant_appointment_detail_user_create").text(applicant.user_create)  :  $("#applicant_appointment_detail_user_create").text("-");
      (applicant.user_create_date) ? $("#applicant_appointment_detail_user_create_date").text(applicant.user_create_date)  :  $("#applicant_appointment_detail_user_create_date").text("-");
      (applicant.user_update) ? $("#applicant_appointment_detail_user_update").text(applicant.user_update)  :  $("#applicant_appointment_detail_user_update").text("-");
      (applicant.user_update_date) ? $("#applicant_appointment_detail_user_update_date").text(applicant.user_update_date)  :  $("#applicant_appointment_detail_user_update_date").text("-");
      $body.removeClass("loading");
   })
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
}); 

   //  Open modal popup
   $("#update_detail_modal_applicant_appointment_detail").modal("show");
   $body.removeClass("loading");
}

function GetApplicantDetailsReward(id) {

 $body = $("body");
 $body.addClass("loading");
 var applicant_id = id;

 $.post("../modal/admin/modalApplicant.php", {
   applicant_id:applicant_id,
},
function (data, status) {

   $("#active_modals").html(data);

   // Add id to the hidden field for future usage
   $("#applicant_reward_id").val(id);

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (applicant[0].applicant_name) ? $("#applicant_reward_name").text(applicant[0].applicant_name)  :  $("#applicant_reward_name").text("-");
      (applicant[0].applicant_email) ? $("#applicant_reward_email").text(applicant[0].applicant_email)  :  $("#applicant_reward_email").text("-");
      (applicant[0].total_reward) ? $("#total_applicant_reward_point").text(applicant[0].total_reward)  :  $("#total_applicant_reward_point").text("-");
      $body.removeClass("loading");

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });   

   //  Open modal popup
   $("#update_modal_applicant_reward").modal("show");
});   
}

function GetApplicantDetailsRewardAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   //  Open modal popup
   $("#add_modal_applicant_reward").modal("show");
   $body.removeClass("loading");
}

function GetApplicantDetailsVoucherAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#add_applicant_voucher_id").val(id);


   //  Open modal popup
   $("#add_modal_applicant_voucher").modal("show");
   $body.removeClass("loading");
}


function GetApplicantDetailsMemberAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#add_applicant_member_id").val(id);


   //  Open modal popup
   $("#add_modal_applicant_member").modal("show");
   $body.removeClass("loading");
}

function GetApplicantDetailsMemberNewAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   // Add id to the hidden field for future usage
   $("#add_applicant_member_new_id").val(id);


   //  Open modal popup
   $("#add_modal_applicant_member_new").modal("show");
   $body.removeClass("loading");
}


function ViewApplicantDetailsVoucher(id) {

 $body = $("body");
 $body.addClass("loading");
 var applicant_id = id;
 $.post("../modal/admin/modalApplicant.php", {
   applicant_id:applicant_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#applicant_voucher_id").val(id);

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (applicant[0].applicant_name) ? $("#applicant_voucher_name").text(applicant[0].applicant_name)  :  $("#applicant_voucher_name").text("-");
      (applicant[0].applicant_email) ? $("#applicant_voucher_email").text(applicant[0].applicant_email)  :  $("#applicant_voucher_email").text("-");

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }); 

   //  Open modal popup
   $("#update_modal_applicant_voucher").modal("show");
}); 
}

function GetApplicantDetailsVoucher(id) {

 $body = $("body");
 $body.addClass("loading");
 var applicant_id = id;
 $.post("../modal/admin/modalApplicant.php", {
   applicant_id:applicant_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#applicant_voucher_id").val(id);

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (applicant[0].applicant_name) ? $("#applicant_voucher_name").text(applicant[0].applicant_name)  :  $("#applicant_voucher_name").text("-");
      (applicant[0].applicant_email) ? $("#applicant_voucher_email").text(applicant[0].applicant_email)  :  $("#applicant_voucher_email").text("-");

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }); 

   //  Open modal popup
   $("#update_modal_applicant_voucher").modal("show");
}); 
}

function GetApplicantDetailsMember(id) {

 $body = $("body");
 $body.addClass("loading");
 var applicant_id = id;
 $.post("../modal/admin/modalApplicant.php", {
   applicant_id:applicant_id,
},
function (data, status) {
   $("#active_modals").html(data);
   // Add id to the hidden field for future usage
   $("#applicant_member_id").val(id);

   $.post(base_url_applicant + "readApplicantDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var applicant = JSON.parse(data);

      // Adding existing values to the modal popup fields
      (applicant[0].kategori_applicant) ? $("#applicant_member_category").text(applicant[0].kategori_applicant)  :  $("#applicant_member_category").text("-");
      (applicant[0].applicant_name) ? $("#applicant_member_name").text(applicant[0].applicant_name)  :  $("#applicant_member_name").text("-");
      (applicant[0].applicant_email) ? $("#applicant_member_email").text(applicant[0].applicant_email)  :  $("#applicant_member_email").text("-");

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }); 

   //  Open modal popup
   $("#update_modal_applicant_member").modal("show");
}); 
}


function GetApplicantDetailsRewardAdd(id) {

 $body = $("body");
 $body.addClass("loading");

   //  Open modal popup
   $("#add_modal_applicant_reward").modal("show");
   $body.removeClass("loading");
}




function AddRewardApplicant() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var applicant_name =  $("#applicant_reward_name").text();
   var applicant_id = $("#applicant_reward_id").val();
   var reward_point = $("#applicant_reward_point").val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_applicant + "addApplicantReward.php", 
   {
      applicant_id: applicant_id,
      reward_point: reward_point,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        $("#applicant_reward_point").addClass('errorValidation');
        $("#applicant_reward_point").focus();
        alert("Harap untuk memasukkan nilai Reward terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  
      $("#applicant_reward_point").addClass('errorValidation');
      alert("Sukses menambah reward untuk " + applicant_name + " sebesar " + reward_point + "poin");
         // close the pop up
         $("#add_modal_applicant_reward").modal("hide");
         // read records again;
         // readRecordsApplicant();
         // clear fields from the popup
         clearRecordsApplicant();
         GetApplicantDetailsReward(applicant_id);
         $body.removeClass("loading");
      }
      else
      {
         $("#applicant_reward_point").addClass('errorValidation');
         alert("Gagal menambah reward untuk " + applicant_name + " sebesar " + reward_point + "poin");
         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
   
}

function AddVoucherApplicant() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var applicant_name =  $("#applicant_voucher_name").text();
   var applicant_id = $("#add_applicant_voucher_id").val();
   var voucher_id = $("#add_applicant_voucher_select").val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_applicant + "addApplicantVoucher.php", 
   {
      applicant_id: applicant_id,
      voucher_id: voucher_id,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        $("#add_applicant_voucher_select").addClass('errorValidation');
        $("#add_applicant_voucher_select").focus();
        alert("Harap untuk memilih voucher terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  
      $("#add_applicant_voucher_select").removeClass('errorValidation');
      alert("Sukses menambah voucher untuk " + applicant_name + ".");
         // close the pop up
         $("#add_modal_applicant_voucher").modal("hide");
         // read records again;
         // readRecordsApplicant();
         GetApplicantDetailsVoucher(applicant_id);

         // clear fields from the popup
         clearRecordsApplicant();
         $body.removeClass("loading");
      }
      else
      {
         $("#add_applicant_voucher_select").removeClass('errorValidation');
         alert("Gagal menambah voucher untuk " + applicant_name + ".");

         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
}




function AddMemberApplicant() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var applicant_name =  $("#applicant_member_name").text();
   var applicant_id = $("#add_applicant_member_id").val();
   var member_id = [];
   $('input:checkbox.member_available_id').each(function () {
     this.checked ? member_id.push($(this).val()) : null;
  });
   // $('.member_available_id:checkbox:checked').val();

   // Update details by requesting to the server using AJAX
   $.post(base_url_applicant + "addApplicantMember.php", 
   {
      applicant_id: applicant_id,
      member_id: member_id,
   },
   function (data, status) {
      if (data == "ERROR_FIELD_NULL")
      {  
        alert("Harap untuk memilih kandidat terlebih dahulu");
        $body.removeClass("loading");
     }
     else if (data == "success")
     {  

      alert("Sukses menambah kandidat untuk Pendaftar / Penanggung Jawab : " + applicant_name + ".");
         // close the pop up
         $("#add_modal_applicant_member").modal("hide");
         // read records again;
         // readRecordsApplicant();
         GetApplicantDetailsMember(applicant_id);

         // clear fields from the popup
         clearRecordsApplicant();
         $body.removeClass("loading");
      }
      else
      {
         $("#add_applicant_member_select").removeClass('errorValidation');
         alert("Gagal menambah kandidat untuk Pendaftar / Penanggung Jawab : " + applicant_name + ".");

         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
}

function AddMemberNewApplicant() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var applicant_name =  $("#applicant_member_name").text();

   var applicant_id = $("#add_applicant_member_new_id").val();
   var candidate_name = $("#add_applicant_member_new_name").val();
   var candidate_email = $("#add_applicant_member_new_email").val();
   // var candidate_category = $("#add_applicant_member_new_category").val();
   var candidate_category = 'Kandidat Peserta Individual';


   // Update details by requesting to the server using AJAX
   $.post(base_url_applicant + "addApplicantMemberNew.php", 
   {
      applicant_id: applicant_id,
      candidate_name:candidate_name,
      candidate_email:candidate_email,
      candidate_category:candidate_category
   },
   function (data, status) {
      // CLEAR ERROR CLASS
      $("#add_applicant_member_new_name").removeClass('errorValidation');
      $("#add_applicant_member_new_email").removeClass('errorValidation');

      // REMOVE CLASS LOADING
      $body.removeClass("loading");

      if (data == "ERROR_FIELD_NULL")
      {  
        alert("Harap untuk isi field yang ditandai");

        $("#add_applicant_member_new_email").val() == '' ? $("#add_applicant_member_new_email").addClass('errorValidation') : null ;
        $("#add_applicant_member_new_name").val() == '' ? $("#add_applicant_member_new_name").addClass('errorValidation') : null ;

        // $("#add_applicant_member_new_email").addClass('errorValidation');
     }
     else if(data == "ERROR_EMAIL_EXIST")
     {
      $("#add_applicant_member_new_email").addClass('errorValidation');
      alert("Email sudah terdaftar");

   }
   else if(data == "ERROR_EMAIL_FORMAT")
   {
      $("#add_applicant_member_new_email").addClass('errorValidation');
      alert("Format email tidak valid");

   }
   else if (data == "success")
   {  
      alert("Sukses menambah kandidat untuk Pendaftar / Penanggung Jawab : " + applicant_name + ".");
      $("#add_modal_applicant_member_new").modal("hide");
      GetApplicantDetailsMember(applicant_id);
      clearRecordsApplicant();
   }
   else
   {
      alert("Gagal menambah kandidat untuk Pendaftar / Penanggung Jawab : " + applicant_name + ".");
   }
})
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
   $('.modal-backdrop').remove();
}


function UpdateApplicantDetails() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var update_applicant_id = $("#update_applicant_id").val();
   var update_applicant_category = $("#update_applicant_category").val();
   var update_applicant_name = $("#update_applicant_name").val();
   var update_applicant_phone = $("#update_applicant_phone").val();
   var update_applicant_address = $("#update_applicant_address").val();
   var update_applicant_membership = $("#update_applicant_membership").val();
   // var update_applicant_email = $("#update_applicant_email").val();
   var update_applicant_status = $("#update_applicant_status").val();
   var update_applicant_active_date = $("#update_applicant_active_date").val();
   var update_applicant_expire_date = $("#update_applicant_expire_date").val();


   // DATA VALIDATION
   if(update_applicant_name == "" ||  update_applicant_phone == "")
   {
      RemoveClassApplicant('');  
      ErrorEmptyFieldApplicant('', update_applicant_name, update_applicant_phone);
      $body.removeClass("loading");
      return false;
   }

   // EXPIRE DATE VALIDATION
   if(update_applicant_active_date > update_applicant_expire_date)
   {
      RemoveClassApplicant('');
      ApplicantExpireDateNotValid('');
      $body.removeClass("loading");
      return false;
   }
   
   // Update details by requesting to the server using AJAX
   $.post(base_url_applicant + "updateApplicantDetails.php", 
   {
      update_applicant_id: update_applicant_id,
      update_applicant_category:update_applicant_category,
      update_applicant_name: update_applicant_name,
      update_applicant_phone:update_applicant_phone,
      update_applicant_address: update_applicant_address,
      update_applicant_membership: update_applicant_membership,
      // update_applicant_email: update_applicant_email,
      update_applicant_status: update_applicant_status,
      update_applicant_active_date: update_applicant_active_date,
      update_applicant_expire_date: update_applicant_expire_date,
   },
   function (data, status) {


      if (data == "success")
      {  
         alert("Sukses ubah data " + update_applicant_name);

         // close the pop up
         $("#update_modal_applicant").modal("hide");

         // Remove CSS Class
         RemoveClassApplicant('');

         // read records again;
         readRecordsApplicant();

         // clear fields from the popup
         clearRecordsApplicant();
         $body.removeClass("loading");
      }
      else
      {
         alert("Gagal ubah data " + update_applicant_name);
         $body.removeClass("loading");
      }

   })
   .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

}

function GetApplicantDetailsAppointmentDetailAdd(id) {

 $body = $("body");
 $body.addClass("loading");

 $("#add_applicant_appointment_detail_id").val(id);

   //  Open modal popup
   $("#add_modal_applicant_appointment_detail").modal("show");
   $body.removeClass("loading");
}

function AddAppointmentDetailApplicant(){

   $body = $("body");
   $body.addClass("loading");

   var applicant_name =  $("#applicant_appointment_detail_name").text();
   var applicant_id = $("#applicant_appointment_detail_id").val();
   // var applicant_appointment_detail_file = $("#applicant_appointment_detail_file").val();

   var form = $('#modalFormAddApplicantAppointmentDetail')[0]; 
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
      url: base_url_applicant + "addApplicantAppointmentDetail.php",
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
          console.log(response)
         $('#progressBar').text('');
         if(response == "ERROR_FIELD_NULL")
         {
            $("#add_applicant_appointment_detail_file_box").removeClass('errorValidation');
            $("#add_applicant_appointment_detail_name").addClass('errorValidation');
            $("#add_applicant_appointment_detail_name").focus();
            alert("Harap isi field yang ditandai");
            $body.removeClass("loading");
         }
         else if(response == "ERROR_FILE_NULL")
         {
            $("#add_applicant_appointment_detail_name").removeClass('errorValidation');
            $("#add_applicant_appointment_detail_file_box").addClass('errorValidation');
            $("#add_applicant_appointment_detail_file").focus();
            alert("Harap untuk memilih file terlebih dahulu");
            $body.removeClass("loading");
         }
         else if (response == "success")
         {  
            $("#add_applicant_appointment_detail_name").removeClass('errorValidation');
            $("#add_applicant_appointment_detail_file_box").removeClass('errorValidation');
            alert("Sukses menambah File Appointment Detail untuk " + applicant_name + ".");
         // close the pop up
         $("#add_modal_applicant_appointment_detail").modal("hide");
         // read records again;
         // readRecordsApplicant();
         GetApplicantDetailsAppointmentDetail(applicant_id);
         // clear fields from the popup
         clearRecordsApplicant();
         $body.removeClass("loading");
         $('.modal-backdrop').remove();

      }
      else
      {
         $("#applicant_appointment_detail_file_box").removeClass('errorValidation');
         alert("Gagal menambah File Appointment Detail untuk " + applicant_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
}

function UpdateAppointmentDetailApplicant(){

   $body = $("body");
   $body.addClass("loading");

   var applicant_name =  $("#applicant_appointment_detail_name").text();
   var applicant_id = $("#applicant_appointment_detail_id").val();
   // var applicant_appointment_detail_file = $("#applicant_appointment_detail_file").val();

   var form = $('#modalFormUpdateDetailApplicantAppointmentDetail')[0]; 
   var formData = new FormData(form);
   formData.append("applicant_id", applicant_id);


   $.ajax({
     url: base_url_applicant + "updateApplicantAppointmentDetails.php",
     method: 'POST',
     data: formData,
     contentType: false,
     processData: false,
     success: function(response){
      if (response == "success")
      {  

         alert("Sukses mengubah data Appointment Detail untuk " + applicant_name + ".");
         // close the pop up
         $("#update_detail_modal_applicant_appointment_detail").modal("hide");
         // read records again;
         // readRecordsApplicant();

         GetApplicantDetailsAppointmentDetail(applicant_id);
         // clear fields from the popup
         clearRecordsApplicant();
         $body.removeClass("loading");

      }
      else
      {
         alert("Gagal menambah Appointment Detail untuk " + applicant_name + ".");
         $body.removeClass("loading");
      }
   },fail: function(xhr, status, error){
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   }

});
   $('.modal-backdrop').remove();
}

