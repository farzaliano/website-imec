<?php 
session_start();
include '../../function/query.php';
include '../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
    header("Location: ../../admin/login.php");
    exit;
}
?>

<div class="modals">
    <div class="modal fade" id="view_modal_event" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Detail Data Event</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
                </div>
                <form action="" method="" id="modalFormViewEvent">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Judul Kategori :</label>
                            <label name="view_title" id="view_title" class="form-control"></label>
                        </div>
                        <div class="form-group">
                            <label>Sesi :</label>
                            <label name="view_session" id="view_session" class="form-control"></label>
                        </div>
                        <div class="form-group">
                            <label for="view_event_info">Info Event :</label>
                            <textarea disabled name="view_event_info" id="view_event_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="view_start_event">Tanggal Mulai untuk Pendaftaran : </label>
                            <label name="view_start_event" id="view_start_event" class="form-control"></label>
                        </div>
                        <div class="form-group">
                            <label for="view_end_event">Tanggal Terakhir untuk Pendaftaran : </label>
                            <label name="view_end_event" id="view_end_event" class="form-control"></label>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label for="view_event_user_create">User Create : </label>
                            <label name="view_event_user_create" id="view_event_user_create" class="form-control"></label>
                        </div>
                        <div class="form-group">
                            <label for="view_event_user_create_date">User Create Date : </label>
                            <label name="view_event_user_create_date" id="view_event_user_create_date" class="form-control"></label>
                        </div>
                        <div class="form-group">    
                            <label for="view_event_user_update">User Update : </label>
                            <label name="view_event_user_update" id="view_event_user_update" class="form-control"></label>
                        </div>
                        <div class="form-group">    
                            <label for="view_event_user_update_date">User Update Date : </label>
                            <label name="view_event_user_update_date" id="view_event_user_update_date" class="form-control"></label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="update_modal_event" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Update Event</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
            </div>
            <form action="" method="POST" id="modalFormUpdateEvent">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="update_title">Judul Kategori :</label>
                        <select class="form-control" name="update_title" id="update_title">
                            <option value="Drama Exam">Drama Exam</option>
                            <?php 
                            $sql = "select distinct title from event_calendar";
                            $result = mysqli_query($dbconn,$sql);
                            while($row = mysqli_fetch_assoc($result)){ 
                                if($row["title"] != "Drama Exam") { ?>
                                    <option value="<?php echo $row["title"]; ?>"><?php echo $row["title"]; ?> </option>
                            <?php } 
                            } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="update_session">Sesi :</label>
                        <input type="text" name="update_session" id="update_session" placeholder="Masukkan nama sesi atau sub-judul" maxlength="100" required class="form-control" >
                    </div>
                    <div class="form-group">
                        <label for="update_event_info">Info Event :</label>
                        <textarea name="update_event_info" id="update_event_info" placeholder="Masukkan informasi tentang event" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
                    </div>
                    <div class="form-group">
                        <label for="update_start_event">Tanggal Mulai untuk Pendaftaran : </label>
                        <input type="datetime-local" name="update_start_event" id="update_start_event" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="update_end_event">Tanggal Terakhir untuk Pendaftaran : </label>
                        <input type="datetime-local" name="update_end_event" id="update_end_event" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <input type="hidden" name="update_event_id" id="update_event_id" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="UpdateEventDetails(id)">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="add_modal_event" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Tambah Event</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
            </div>
            <form enctype="multipart/form-data" action="" method="POST" id="modalFormAddEvent">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="title">Judul Kategori :</label>
                        <select class="form-control" name="title" id="title">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Drama Exam">Drama Exam</option>
                            <?php 
                            $sql = "select distinct title from event_calendar";
                            $result = mysqli_query($dbconn,$sql);
                            while($row = mysqli_fetch_assoc($result)){ 
                                if($row["title"] != "Drama Exam") { ?>
                                    <option value="<?php echo $row["title"]; ?>"><?php echo $row["title"]; ?> </option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="session">Sesi :</label>
                        <input type="text" name="session" id="session" placeholder="Masukkan nama sesi atau sub-judul" maxlength="100" required class="form-control" >
                    </div>
                    <div class="form-group">
                        <label for="event_info">Info Event :</label>
                        <textarea name="event_info" id="event_info" placeholder="Masukkan informasi tentang event" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
                    </div>
                    <div class="form-group">
                        <label for="start_event">Tanggal Mulai untuk Pendaftaran : </label>
                        <input type="datetime-local" name="start_event" id="start_event" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label for="end_event">Tanggal Terakhir untuk Pendaftaran : </label>
                        <input type="datetime-local" name="end_event" id="end_event" class="form-control" >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="AddRecordEvent()">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $( "#add_modal_event" ).on('shown.bs.modal', function(){
        var currentdate = new Date();
        var m = moment(currentdate);
        m.set({h: 1, m: 0});
        $("#start_event,#end_event").val(m.format("YYYY-MM-DDTkk:mm"));
    });
</script>