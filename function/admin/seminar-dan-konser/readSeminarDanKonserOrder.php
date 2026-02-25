<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


$seminar_dan_konser_category = $_GET["category"];

?>

<div class="table-responsive">
	<table id="tableSeminarDanKonser" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Judul 'Seminar dan Konser'</th>	
		</thead>
		<tbody id="tbodySeminarDanKonser">
			<?php
			$sql = "Select seminar_dan_konser_id, seminar_dan_konser_title, position from seminar_dan_konser where seminar_dan_konser_category = $seminar_dan_konser_category order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['seminar_dan_konser_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['seminar_dan_konser_title']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodySeminarDanKonser').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsSeminarDanKonser();
					// saveNewPositionsSeminarDanKonser();
				}
			}); 
	}); 

	function saveNewPositionsSeminarDanKonser(){
		var table_name = 'seminar_dan_konser';
		var column_id = 'seminar_dan_konser_id';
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