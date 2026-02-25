<?php 
session_start();
require '../query.php';
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}
?>

<div class="table-responsive">
	<table id="tableRevenue" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Revenue Name </th>	
		</thead>
		<tbody id="tbodyRevenue">
			<?php
			$sql = "Select revenue_id, revenue_name, position from revenue order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['revenue_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['revenue_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyRevenue').sortable({
			update: function(event, ui){
				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');
					}
				});
				saveNewPositionsRevenue();
				}
			}); 
	}); 

	function saveNewPositionsRevenue(){
		var table_name = 'revenue';
		var column_id = 'revenue_id';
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
			}
		})
	}

</script>