<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


$program_pelatihan_category = $_GET["category"];

?>

<div class="table-responsive">
	<table id="tableKunjunganGratis" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Judul 'Program Pelatihan'</th>	
		</thead>
		<tbody id="tbodyKunjunganGratis">
			<?php
			$sql = "Select program_pelatihan_id, program_pelatihan_title, position from program_pelatihan where program_pelatihan_category = $program_pelatihan_category order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['program_pelatihan_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['program_pelatihan_title']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyKunjunganGratis').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsKunjunganGratis();
					// saveNewPositionsKunjunganGratis();
				}
			}); 
	}); 

	function saveNewPositionsKunjunganGratis(){
		var table_name = 'program_pelatihan';
		var column_id = 'program_pelatihan_id';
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