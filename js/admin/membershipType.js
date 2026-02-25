var base_url_membershipType = "../function/membership-type/";
var base_url_function = "../function/";

   $('#update_modal_membershipType').on('hidden.bs.modal', function () {
      clearRecordsMembershipType();
   })

   $('#view_modal_membershipType').on('hidden.bs.modal', function () {
      clearRecordsMembershipType();
   })

   $('#sort_modal_membershipType').on('shown.bs.modal', function () {
      $("#table_membershipType_order").load(base_url_membershipType + "readMembershipTypeOrder.php");
   })

   $('#sort_modal_membershipType').on('hidden.bs.modal', function () {
      readRecordsMembershipType();

   })


// Read records
function readRecordsMembershipType() {

   revenueId = revenue_id_global;
   $body = $("body");
   $body.addClass("loading");

   $.get(base_url_membershipType + "readMembershipTypeRecords.php", {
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

function AddRecordMembershipType(){

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var membershipType_name = $("#membershipType_name").val();
   var membershipType_fee = $("#membershipType_fee").val();
   var membershipType_info = CKEDITOR.instances.membershipType_info.getData();
   var membershipType_status = $("#membershipType_status").val();


   // DATA VALIDATION
   if(membershipType_name == "" || membershipType_fee == "" || membershipType_info == "")
   {
      RemoveClassMembershipType(status_data_value);
      ErrorEmptyFieldMembershipType(status_data_value, membershipType_name, membershipType_info, membershipType_fee);
      $body.removeClass("loading");
      return false;
   }

   $.post(base_url_membershipType + "addMembershipTypeRecord.php",  {
      membershipType_name: membershipType_name,
      membershipType_info: membershipType_info,
      membershipType_fee: membershipType_fee,
      membershipType_status: membershipType_status

   }, function(data, status){

      if (data == "success") 
      {  
         alert("Sukses tambah data Tipe Membership : " + membershipType_name);
         $('#add_modal_membershipType').modal("hide");

         // Remove CSS Class
         RemoveClassMembershipType(status_data_value);

         // RELOAD RECORD CONTENT
         readRecordsMembershipType();

         // clear fields from the popup
         clearRecordsMembershipType();
         $body.removeClass("loading");
      }
      else
      {
         alert("Gagal menambahkan Tipe Membership : " + membershipType_name);
         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
   
}


function clearRecordsMembershipType()
{
   document.getElementById("modalFormViewMembershipType").reset();
   document.getElementById("modalFormUpdateMembershipType").reset();
   document.getElementById("modalFormAddMembershipType").reset();

   CKEDITOR.instances['membershipType_info'].setData('');
   CKEDITOR.instances['update_membershipType_info'].setData('');
   CKEDITOR.instances['view_membershipType_info'].setData('');


}

function RemoveClassMembershipType(status_data) {

   if (status_data == "add") 
   {
      $("#membershipType_name").removeClass('errorValidation');
      $("#membershipType_info").removeClass('errorValidation');
      $("#membershipType_fee").removeClass('errorValidation');
   }
   else
   {
      $("#update_membershipType_name").removeClass('errorValidation');
      $("#update_membershipType_info").removeClass('errorValidation');
      $("#update_membershipType_fee").removeClass('errorValidation');
   }
}

 //ERROR VALIDATION
 function ErrorEmptyFieldMembershipType(status_data, membershipType_name, membershipType_info, membershipType_fee, membershipType_grade_image) {

   if (membershipType_name == "") 
   {
      if(status_data == "add")
      {
         $("#membershipType_name").addClass('errorValidation');
         $("#membershipType_name").focus();
      }
      else
      {
         $("#update_membershipType_name").addClass('errorValidation');
         $("#update_membershipType_name").focus();
      }  
   }

   if (membershipType_info == "") 
   {
      if(status_data == "add")
      {
         $("#membershipType_info").addClass('errorValidation');
         $("#membershipType_info").focus();
      }
      else
      {
         $("#update_membershipType_info").addClass('errorValidation');
         $("#update_membershipType_info").focus();
      }  
   }

   if (membershipType_fee == "") 
   {
      if(status_data == "add")
      {
         $("#membershipType_fee").addClass('errorValidation');
         $("#membershipType_fee").focus();
      }
      else
      {
         $("#update_membershipType_fee").addClass('errorValidation');
         $("#update_membershipType_fee").focus();
      }  
   }


   alert("Harap isi field yang ditandai !");

}

function ErrorEmptyFileMembershipType(status_data, membershipType_image_file) {

   if (membershipType_image_file == null) 
   {
      if(status_data == "add")
      {
         $("#membershipType_image").addClass('errorValidation');
         $("#membershipType_image").focus();
      }
      else
      {
         $("#update_membershipType_image").addClass('errorValidation');
         $("#update_membershipType_image").focus();
      }  
   }

}


function ConvertToRupiah(angka)
{
   // angka = parseInt(angka.slice(0, -3));
   angka = Math.floor(angka);
   var rupiah = '';     
   var angkarev = angka.toString().split('').reverse().join('');
   for(var i = 0; i < angkarev.length; i++) if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.';
      return 'IDR '+rupiah.split('',rupiah.length-1).reverse().join('')+',00';
}

// View data by id
function ViewDataMembershipType(id) {

   $body = $("body");
   $body.addClass("loading");

   $.post(base_url_membershipType + "readMembershipTypeDetails.php",
   {
      id:id
   },
   function (data, status) {
         // Parse json data
         var membershipType = JSON.parse(data);

         // Adding existing values to the modal popup fields
         (membershipType.membership_name) ? $("#view_membershipType_name").text(membershipType.membership_name)  :  $("#view_membershipType_name").text("-");
         (membershipType.membership_fee) ? $("#view_membershipType_fee").text(ConvertToRupiah(membershipType.membership_fee))  :  $("#view_membershipType_fee").text("-");
         (membershipType.membership_info) ? CKEDITOR.instances['view_membershipType_info'].setData(membershipType.membership_info)  :  CKEDITOR.instances['view_membershipType_info'].setData("-");
         (membershipType.user_create) ? $("#view_membershipType_user_create").text(membershipType.user_create)  :  $("#view_membershipType_user_create").text("-");
         (membershipType.user_create_date) ? $("#view_membershipType_user_create_date").text(membershipType.user_create_date)  :  $("#view_membershipType_user_create_date").text("-");
         (membershipType.user_update) ? $("#view_membershipType_user_update").text(membershipType.user_update)  :  $("#view_membershipType_user_update").text("-");
         (membershipType.user_update_date) ? $("#view_membershipType_user_update_date").text(membershipType.user_update_date)  :  $("#view_membershipType_user_update_date").text("-");

         if (membershipType.status == 0) 
         {
            var status = "Tidak Aktif";
         }
         else if (membershipType.status == 1) 
         {
            var status = "Aktif";
         }
         else
         {
            var status = "-";
         }

         (membershipType.status) ? $("#view_membershipType_status").text(status)  :  $("#view_membershipType_status").text("-");

         $body.removeClass("loading");
      })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });


   //  Open modal popup
   $("#view_modal_membershipType").modal("show");
}


function DeleteMembershipType(id,side_menu_id) {

   $body = $("body");
   $body.addClass("loading");
   $.post(base_url_membershipType + "checkMembershipTypeFK.php",
   {
      id:id
   },
   function (data, status) {
      if(data > 0)
      {
         alert("Tidak dapat menghapus data! Pastikan bahwa tidak ada data lain yang bergantung pada data ini. (cth: Member > Pendaftar/Penanggung Jawab, Kandidat). Harap ubah data atau hapus dahulu data lain yang bergantung pada data ini.");
         $body.removeClass("loading");
         return false;
      }
      var conf = confirm("Anda yakin ingin menghapus data Tipe Membership ini?");

      if (conf == true) {
         $.post(base_url_membershipType + "deleteMembershipType.php", {
            id: id,
            side_menu_id:side_menu_id,
         },
         function (data, status) {

         // reload membershipType by using readRecords();
         readRecordsMembershipType();

         // $body.removeClass("loading");
         alert("Sukses menghapus data Tipe Membership !"); 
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
   })
   .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
   });
}

// Read record by id
function GetMembershipTypeDetails(id) {

   $body = $("body");
   $body.addClass("loading");

   $("#update_membershipType_id").val(id);

   $.post(base_url_membershipType + "readMembershipTypeDetails.php",
   {
      id:id
   },
   function (data, status) {

      // Parse json data
      var membershipType = JSON.parse(data);

      // Adding existing values to the modal popup fields
      $("#update_membershipType_name").val(membershipType.membership_name);
      $("#update_membershipType_fee").val(Math.floor(membershipType.membership_fee));
      $("#update_membershipType_side_menu_id").val(membershipType.side_menu_id);
      $("#update_membershipType_status").val(membershipType.status);
      CKEDITOR.instances['update_membershipType_info'].setData(membershipType.membership_info)

      $body.removeClass("loading");
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });


   //  Open modal popup
   $("#update_modal_membershipType").modal("show");
}


function UpdateMembershipTypeDetails() {

   $body = $("body");
   $body.addClass("loading");

   // GET DATA
   var update_membershipType_id = $("#update_membershipType_id").val();
   var side_menu_id = $("#update_membershipType_side_menu_id").val();
   var update_membershipType_name = $("#update_membershipType_name").val();
   var update_membershipType_fee = $("#update_membershipType_fee").val();
   var update_membershipType_status = $("#update_membershipType_status").val();
   var update_membershipType_info = CKEDITOR.instances.update_membershipType_info.getData();

   // DATA VALIDATION
   if(update_membershipType_name == "" || update_membershipType_fee == "" || update_membershipType_info == "")
   {
      RemoveClassMembershipType('');
      ErrorEmptyFieldMembershipType('', membershipType_name, membershipType_info, membershipType_fee);
      $body.removeClass("loading");
      return false;
   }

   // Update details by requesting to the server using AJAX
   $.post(base_url_membershipType + "updateMembershipTypeDetails.php", 
   {
      update_membershipType_id: update_membershipType_id,
      update_membershipType_name: update_membershipType_name,
      update_membershipType_fee: update_membershipType_fee,
      update_membershipType_info: update_membershipType_info,
      side_menu_id:side_menu_id,
      update_membershipType_status: update_membershipType_status
   },
   function (data, status) {


      if (data == "success")
      {  
         alert("Sukses ubah data Tipe Membership : " + update_membershipType_name);

         // close the pop up
         $("#update_modal_membershipType").modal("hide");

         // Remove CSS Class
         RemoveClassMembershipType('');

         // read records again;
         readRecordsMembershipType();

         // clear fields from the popup
         clearRecordsMembershipType();
         $body.removeClass("loading");
      }
      else
      {
         alert("Gagal ubah data Tipe Membership : " + update_membershipType_name);
         $body.removeClass("loading");
      }
   })
   .fail(function(xhr, status, error) {
     alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });

}
