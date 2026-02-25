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
	<table id="tableProsedur" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Prosedur Name </th>	
		</thead>
		<tbody id="tbodyProsedur">
			<?php
			$sql = "Select prosedur_id, prosedur_title, position from prosedur order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['prosedur_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['prosedur_title']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyProsedur').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsProsedur();
				}
			}); 
	}); 

	function saveNewPositionsProsedur(){
		var table_name = 'prosedur';
		var column_id = 'prosedur_id';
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