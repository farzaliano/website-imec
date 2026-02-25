/*ADMIN*/
// var base_url_audit_trail = "../function/admin/audit-trail/";
/*KONTEN WEBSITE*/
var base_url_syllabusGrade = "../function/admin/syllabus-grade/";
var base_url_syllabusCertificate = "../function/admin/syllabus-certificate/";
var base_url_syllabusDiploma = "../function/admin/syllabus-diploma/";
var base_url_syllabusTheory = "../function/admin/syllabus-theory/";
var base_url_fileList = "../function/admin/file-list/";
var base_url_pageLinkList = "../function/admin/page-link-list/";
var base_url_footer = "../function/admin/footer/";
var base_url_advertisement = "../function/admin/iklan/";
var base_url_announcement = "../function/admin/announcement/";
var base_url_navigasiMenu = "../function/admin/navigasi-menu/";
var base_url_navigasiLogo = "../function/admin/navigasi-logo/";
var base_url_latestNews = "../function/admin/latest-news/";
var base_url_gradeMap = "../function/admin/grade-map/";
var base_url_gradeMapTeori = "../function/admin/grade-map-teori/";
var base_url_dynamicRevenue = "../function/admin/dynamic-revenue/";
var base_url_dynamicFooter = "../function/admin/dynamic-footer/";
var base_url_dynamicNavigasi = "../function/admin/dynamic-navigasi/";
/*MEMBERSHIP*/
var base_url_accountInformationAccess = "../function/admin/account-information-access/";
var base_url_member = "../function/member/";
var base_url_applicant = "../function/applicant/";
var base_url_membershipType = "../function/membership-type/";
var base_url_reward = "../function/reward/";
var base_url_voucher = "../function/voucher/";
var base_url_voucherHistory = "../function/voucher-history/";
var base_url_examSchedule = "../function/admin/exam-schedule/";
var base_url_memberExamReportHistory = "../function/member-exam-report-history/";
var base_url_memberScheduleHistory = "../function/member-schedule-history/";
var base_url_member_exam_schedule = "../function/admin/member-exam-schedule/";
var base_url_member_exam_result = "../function/admin/member-exam-result/";
/*REGISTRASI*/
var base_url_formGrade = "../function/admin/pendaftaran/sertifikasi/form-grade/";
var base_url_formInstrument = "../function/admin/pendaftaran/sertifikasi/form-instrument/";
var base_url_formPriceList = "../function/admin/pendaftaran/sertifikasi/form-price-list/";
var base_url_formProductList = "../function/admin/pendaftaran/sertifikasi/form-product-list/";
var base_url_formAdminFee = "../function/admin/pendaftaran/sertifikasi/form-admin-fee/";
var base_url_formMemberFee = "../function/admin/pendaftaran/sertifikasi/form-member-fee/";
var base_url_formGradeAndPriceList = "../function/admin/pendaftaran/sertifikasi/form-grade-and-price-list/";
var base_url_formCandidateUpload = "../function/admin/pendaftaran/sertifikasi/form-candidate-upload/"
var base_url_formSolo = "../function/admin/pendaftaran/sertifikasi/form-solo/";
var base_url_formCertificate = "../function/admin/pendaftaran/sertifikasi/form-certificate/";
var base_url_formDuetChoral = "../function/admin/pendaftaran/sertifikasi/form-duetchoral/";
var base_url_formGroup = "../function/admin/pendaftaran/sertifikasi/form-group/";
var base_url_formTheory = "../function/admin/pendaftaran/sertifikasi/form-theory/";
var base_url_formDiploma = "../function/admin/pendaftaran/sertifikasi/form-diploma/";
var base_url_formDrama = "../function/admin/pendaftaran/sertifikasi/form-drama/";
var base_url_formProgramPelatihan = "../function/admin/pendaftaran/program-pelatihan/";
var base_url_formSeminarDanKonser = "../function/admin/pendaftaran/seminar-dan-konser/";
var base_url_tipeUpload = "../function/admin/tipe-upload/";
var base_url_fileUpload = "../function/admin/upload-file/";
/*PENJUALAN*/
var base_url_cart = "../function/admin/cart/";
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*                                                                                                                                          */
/*                                                                   ADMIN                                                                  */
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
// function readRecordsAuditTrail() {
//   $body = $("body");
//   $body.addClass("loading");
//   $.get(base_url_audit_trail + "readAuditTrailRecords.php", {
//   },
//   function (data, status) {
//     $(".records_content").html(data);
//     $body.removeClass("loading");
//   })
//   .fail(function(xhr, status, error) {
//    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
//  });
// }
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*                                                                                                                                          */
/*                                                              KONTEN WEBSITE                                                              */
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
function readRecordsSyllabusGrade2() {
  revenueId = revenue_id_global;
  $body = $("body");
  $.get("../modal/admin/modalSyllabusGrade.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body.addClass("loading");
    $.get(base_url_syllabusGrade + "readSyllabusGradeRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    }
    )
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  }
  )
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsSyllabusCertificate2() {
  $body = $("body");
  $body.addClass("loading");
  $.get("../modal/admin/modalSyllabusCertificate.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $.get(base_url_syllabusCertificate + "readSyllabusCertificateRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsSyllabusDiploma2() {
  $body = $("body");
  $body.addClass("loading");
  $.get("../modal/admin/modalSyllabusDiploma.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $.get(base_url_syllabusDiploma + "readSyllabusDiplomaRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    }
    )
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  }
  )
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsSyllabusTheory2() {
  $.get("../modal/admin/modalSyllabusTheory.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $body.addClass("loading");
    $.get(base_url_syllabusTheory + "readSyllabusTheoryRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    }
    )
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  }
  )
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsFileList2() {
  $.get("../modal/admin/modalFileList.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");
    $.get(base_url_fileList + "readFileListRecords.php", {
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });
}
function readRecordsPageLinkList() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_pageLinkList + "readPageLinkListRecords.php", {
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
function readRecordsFooter2() {
 $.get("../modal/admin/modalFooter.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  
  $.get(base_url_footer + "readFooterRecords.php", {

  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
});
}
function readRecordsAdvertisement2() {
  $.get("../modal/admin/modalAdvertisement.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_advertisement + "readAdvertisementRecords.php", {
    },
    function (data, status) {

      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });
}
function readRecordsAnnouncement2() {
  $.get("../modal/admin/modalAnnouncement.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_announcement + "readAnnouncementRecords.php", {
    },
    function (data, status) {

      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  });
}
function readRecordsNavigasiMenu2() {
 $.get("../modal/admin/modalNavigasiMenu.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_navigasiMenu + "readNavigasiMenuRecords.php", {
  },
  function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
})
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
function readRecordsNavigasiLogo2() {
 $.get("../modal/admin/modalNavigasiLogo.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  
  $.get(base_url_navigasiLogo + "readNavigasiLogoRecords.php", {
  },
  function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
})
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
function readRecordsLatestNews() {
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_latestNews + "readLatestNewsRecords.php", {
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsLatestNews2() {
  $.get("../modal/admin/modalLatestNews.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_latestNews + "readLatestNewsRecords.php", {
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsGradeMap2() {
  $body = $("body");
  $body.addClass("loading");
  revenueId = revenue_id_global;
  $.get("../modal/admin/modalGradeMap.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $.get(base_url_gradeMap + "readGradeMapRecords.php", {
     revenueId:revenueId,
   },
   function (data, status) {
     $(".records_content").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsGradeMapTeori2() {
  revenueId = revenue_id_global;
  $.get("../modal/admin/modalGradeMapTeori.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");
    
    $.get(base_url_gradeMapTeori + "readGradeMapTeoriRecords.php", {
     revenueId:revenueId,
   },
   function (data, status) {
     $(".records_content").html(data);
     $body.removeClass("loading");
   })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsDynamicFooter2() {
 $.get("../modal/admin/modalDynamicFooter.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  
  $.get(base_url_dynamicFooter + "readDynamicFooterRecords.php", {
  },
  function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
});
}
function readRecordsDynamicRevenue2() {
 $.get("../modal/admin/modalDynamicRevenue.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_dynamicRevenue + "readDynamicRevenueRecords.php", {
  },
  function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
})
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
function readRecordsDynamicNavigasi2() {
 $.get("../modal/admin/modalDynamicNavigasi.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  $body = $("body");
  $body.addClass("loading");
  
  $.get(base_url_dynamicNavigasi + "readDynamicNavigasiRecords.php", {
  },
  function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
})
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*                                                                                                                                          */
/*                                                                MEMBERSHIP                                                                */
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
function readRecordsAccountInformationAccess2() {
 $.get("../modal/admin/modalAccountInformationAccess.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");  
  $.get(base_url_accountInformationAccess + "readAccountInformationAccessRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
});
}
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
function readRecordsMembershipType2() {
 $.get("../modal/admin/modalMembershipType.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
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
});
}
function readRecordsReward() {

 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_reward + "readRewardRecords.php", {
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
function readRecordsRewardApplicant() {

 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_reward + "readRewardApplicantRecords.php", {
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
function readRecordsVoucher2() {
 $.get("../modal/admin/modalVoucher.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_voucher + "readVoucherRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
});
}
function readRecordsVoucherHistory() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_voucherHistory + "readVoucherHistoryRecords.php", {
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
function readRecordsVoucherApplicantHistory() {

 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");

 $.get(base_url_voucherHistory + "readVoucherHistoryApplicantRecords.php", {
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
function readRecordsExamSchedule2() {
  $.get("../modal/admin/modalExamSchedule.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_examSchedule + "readExamScheduleRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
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
function readRecordsMemberScheduleHistory() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 $.get(base_url_memberScheduleHistory + "readMemberScheduleHistoryRecords.php", {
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
function readRecordsMemberExamSchedule2() {
  $body = $("body");
  $body.addClass("loading");

  $.get("../modal/admin/modalMemberExamSchedule.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $body.addClass("loading");
    $.get(base_url_member_exam_schedule + "readMemberExamScheduleRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    }
    )
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
function readRecordsMemberExamResult2() {

  $body = $("body");
  $body.addClass("loading");

  $.get("../modal/admin/modalMemberExamResult.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_member_exam_result + "readMemberExamResultRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    }
    )
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*                                                                                                                                          */
/*                                                                REGISTRASI                                                                */
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
function readRecordsFormGrade2() {
 $.get("../modal/admin/modalFormGrade.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formGrade + "readFormGradeRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  }); 
}); 
}
function readRecordsFormInstrument2() {
 $.get("../modal/admin/modalFormInstrument.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formInstrument + "readFormInstrumentRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}
function readRecordsFormPriceList2() {
 revenueId = revenue_id_global;
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormPriceList.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  $.get(base_url_formPriceList + "readFormPriceListRecords.php", {
   revenueId: revenueId,
 },
 function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 }
 )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
)
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
function readRecordsFormProductList2() {
 revenueId = revenue_id_global;
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormProductList.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formProductList + "readFormProductListRecords.php", {
   revenueId: revenueId,
 },
 function (data, status) {
   $(".records_content").html(data);
   $body.removeClass("loading");
 }
 )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
)
 .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
// ADMIN FEE
function readRecordsFormAdminFee2() {
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormAdminFee.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formAdminFee + "readFormAdminFeeRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}
// MEMBER FEE
function readRecordsFormMemberFee2() {
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormMemberFee.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formMemberFee + "readFormMemberFeeRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}
// GRADE DAN HARGA
function readRecordsFormGradeAndPriceList2(genre, form) {
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormGradeAndPriceList.php", {
  form:form
},
function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formGradeAndPriceList + "readFormGradeAndPriceListRecords.php", {
    revenueId: revenueId,
    genre:genre,
    form:form
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}
// FORM UPLOAD KANDIDAT
function readRecordsFormCandidateUpload2() {
 $.get("../modal/admin/pendaftaran/sertifikasi/modalFormCandidateUpload.php", {
 },
 function (data, status) {
  $("#active_modals").html(data);
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formCandidateUpload + "readFormCandidateUploadRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
});
}
// PENDAFTARAN - SERTIFIKASI - FORM SOLO GRADE EXAM
function readRecordsFormSolo(genre, form) {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formSolo + "readFormSoloRecords.php", {
    genre: genre,
    form: form,
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
// PENDAFTARAN - SERTIFIKASI - FORM SOLO PERFORMANCE CERTIFICATE
function readRecordsFormCertificate(genre, form) {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formCertificate + "readFormCertificateRecords.php", {
    genre: genre,
    form: form, 
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
// PENDAFTARAN - SERTIFIKASI - FORM DUET AND CHORAL
function readRecordsFormDuetChoral(genre, form) {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  
  $.get(base_url_formDuetChoral + "readFormDuetChoralRecords.php", {
    genre: genre,
    form: form,
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });
}
// PENDAFTARAN - SERTIFIKASI - FORM GROUP
function readRecordsFormGroup(genre, form) {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 
 $.get(base_url_formGroup + "readFormGroupRecords.php", {
  genre: genre,
  form: form,
  revenueId: revenueId,
},
function (data, status) {
  $(".records_content").html(data);
  $body.removeClass("loading");
}
)
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
// PENDAFTARAN - SERTIFIKASI - FORM THEORY
function readRecordsFormTheory() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");
  $.get(base_url_formTheory + "readFormTheoryRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  }
  )
  .fail(function(xhr, status, error) {
   alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
 });

}
// PENDAFTARAN - SERTIFIKASI - FORM DIPLOMA
function readRecordsFormDiploma() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 
 $.get(base_url_formDiploma + "readFormDiplomaRecords.php", {

  revenueId: revenueId,
},
function (data, status) {
  $(".records_content").html(data);
  $body.removeClass("loading");
}
);
}

function readRecordsFormDrama() {
  revenueId = revenue_id_global;
  $body = $("body");
  $body.addClass("loading");

  $.get(base_url_formDrama + "readFormDramaRecords.php", {
    revenueId: revenueId,
  },
  function (data, status) {
    $(".records_content").html(data);
    $body.removeClass("loading");
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    $body.removeClass("loading");
  });
}

function readRecordsFormProgramPelatihan(revenueId, halaman, keyword, selectedClm, sort, columnName, dataCount) {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 if(dataCount)
  var dataCount = $('#formProgramPelatihanDataCount').val();
else
  var dataCount = 5;
$.get(base_url_formProgramPelatihan + "readFormProgramPelatihanRecords.php", {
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
  $('#formProgramPelatihanDataCount').val(dataCount);
  $body.removeClass("loading");
})
.fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});

}
function readRecordsFormSeminarDanKonser() {
 revenueId = revenue_id_global;
 $body = $("body");
 $body.addClass("loading");
 $.get(base_url_formSeminarDanKonser + "readFormSeminarDanKonserRecords.php", {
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
function readRecordsTipeUpload2() {
  $.get("../modal/admin/modalTipeUpload.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    $body = $("body");
    $body.addClass("loading");
    
    $.get(base_url_tipeUpload + "readTipeUploadRecords.php", {
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  }
  );
}
function readRecordsUploadFile2() {
  $.get("../modal/admin/modalUploadFile.php", {
  },
  function (data, status) {
    $("#active_modals").html(data);
    revenueId = revenue_id_global;
    $body = $("body");
    $body.addClass("loading");

    $.get(base_url_fileUpload + "readUploadFileRecords.php", {
      revenueId: revenueId,
    },
    function (data, status) {
      $(".records_content").html(data);
      $body.removeClass("loading");
    })
    .fail(function(xhr, status, error) {
      alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
    });
  })
  .fail(function(xhr, status, error) {
    alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
  });
}
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*                                                                                                                                          */
/*                                                                PENJUALAN                                                                 */
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
/*__________________________________________________________________________________________________________________________________________*/
function readRecordsCart() {
 $body = $("body");
 $body.addClass("loading");
 $.get(base_url_cart + "readCartRecords.php", {
 },
 function (data, status) {
  $(".records_content").html(data);
  $body.removeClass("loading");
})
 .fail(function(xhr, status, error) {
  alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
});
}
/* ADMIN*/
$.getScript("../js/admin/admin.js");
$.getScript("../js/admin/auditTrail.js");
$.getScript("../js/admin/adminPhpmailer.js");
/* REVENUES */
$.getScript("../js/admin/revenue.js");
$.getScript("../js/admin/genre.js");
$.getScript("../js/admin/instrument.js");
$.getScript("../js/admin/akreditasi.js");
$.getScript("../js/admin/prosedur.js");
$.getScript("../js/admin/tataTertib.js");
$.getScript("../js/admin/lokasi.js");
$.getScript("../js/admin/event.js");
$.getScript("../js/admin/biaya.js");
$.getScript("../js/admin/program-pelatihan/kunjunganGratis.js");
$.getScript("../js/admin/program-pelatihan/layananTambahan.js");
$.getScript("../js/admin/seminarDanKonser.js");
$.getScript("../js/admin/belanjaOnline.js");
$.getScript("../js/admin/belanjaOnlineInstrument.js");
$.getScript("../js/admin/belanjaOnlineCategory.js");
/* MEMBERSHIP */
$.getScript("../js/admin/registrasiMember.js");
/* OTHER SCRIPT */
$.getScript("../js/moment.js");
$.getScript("../js/admin/userActivity.js");