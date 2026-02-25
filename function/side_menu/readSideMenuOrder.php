<?php 
session_start();
require '../query.php';
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../i-mec-org/signout-page.php");
	exit;
}

$revenue_id = $_POST['revenue_id'];
$sql = "Select side_menu_id, side_menu_name, position from side_menu where revenue_id = '$revenue_id' order by position";
$data = query($sql);

?>

<div class="modals" style="z-index:20000; position:absolute">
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
					<!-- <div id="table_sideMenu_order"></div> -->
					<div class="table-responsive">
	<table id="tableSideMenu" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Side Menu Name </th>	
		</thead>
		<tbody id="tbodySideMenu">
			<?php
			
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['side_menu_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['side_menu_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Done</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- <div class="table-responsive">
	<table id="tableSideMenu" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Side Menu Name </th>	
		</thead>
		<tbody id="tbodySideMenu">
			<?php
			
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr data-index=".$data[$i]['side_menu_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['side_menu_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div> -->

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodySideMenu').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsSideMenu();
				}
			}); 
	}); 

	function saveNewPositionsSideMenu(){
		var table_name = 'side_menu';
		var column_id = 'side_menu_id';
		var positions = [];
		$('.updated').each(function(){
			positions.push([$(this).attr('data-index'), $(this).attr('data-position')]);
			$(this).removeClass('updated');
		});

		$.ajax({
			url: '../function/recordOrder.php',
			method: 'POST',
			dataType: 'text',
			data: {
				update: 1,
				positions: positions,
				table_name: table_name,
				column_id: column_id
			}, success: function(response){
				console.log(response);
			}
		})
	}

	$('#sort_modal_sideMenu').on('hidden.bs.modal', function () {
      location.reload();

   });

	// function GetSideMenuOrder()
	// {

	// 	$.("../function/instrument/readInstrumentSelect.php", 
	// 	{
	// 		id: id,
	// 		column_id: column_id,
	// 		column_name: column_name,
	// 		table_name: table_name
	// 	},
	// 	function (data, status) {   
	// 		console.log(data);
	// 		$("#syllabusGrade_instrument_name").html(data);
	// 	}
	// 	);
	// }



</script>