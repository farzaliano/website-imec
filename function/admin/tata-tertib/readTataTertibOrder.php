<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

?>

<div class="table-responsive">
	<table id="tableTataTertib" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Tata Tertib Name </th>	
		</thead>
		<tbody id="tbodyTataTertib">
			<?php
			$sql = "Select tata_tertib_id, tata_tertib_title, position from tata_tertib order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['tata_tertib_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['tata_tertib_title']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyTataTertib').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsTataTertib();
					// saveNewPositionsTataTertib();
				}
			}); 
	}); 

	function saveNewPositionsTataTertib(){
		var table_name = 'tata_tertib';
		var column_id = 'tata_tertib_id';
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