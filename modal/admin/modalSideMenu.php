
<div class="modals">
	<div class="modal fade" id="sort_modal_sideMenu" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Side Menu Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_sideMenu_order"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Done</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	// $('#sort_modal_sideMenu').on('shown.bs.modal', function () {
	// 	// $("#table_sideMenu_order").load("../function/sideMenu/readSideMenuOrder.php");
	// 	$.POST("../function/side_menu/readSideMenuOrder.php",{
	// 		side_menu_id: side_menu_id
	// 	},function(data){
 //         // $('.records_content').html(data);
 //         $("#table_sideMenu_order").html(data);
 //     });
	// })

	// function GetSideMenuOrder(id)
	// {
	// 	var side_menu_id = id;
	// 	$.POST("../function/side_menu/readSideMenuOrder.php",{
	// 		side_menu_id: side_menu_id
	// 	},function(data){
	// 		$("#table_sideMenu_order").html(data);
	// 	});
	// }

	// $('#sort_modal_sideMenu').on('hidden.bs.modal', function () {
	// 	readRecordsSideMenu();

	// })
</script>