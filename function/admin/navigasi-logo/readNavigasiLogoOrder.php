<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

?>

<div class="table-responsive">
	<table id="tableGenre" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Genre Name </th>	
		</thead>
		<tbody id="tbodyGenre">
			<?php
			$sql = "Select navigasi_logo_id, navigasi_logo_title, position from navigasi_logo order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['navigasi_logo_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['navigasi_logo_title']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyGenre').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsGenre();
					// saveNewPositionsInstrument();
				}
			}); 
	}); 

	function saveNewPositionsGenre(){
		var table_name = 'navigasi_logo';
		var column_id = 'navigasi_logo_id';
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

	// function GetGenreOrder()
	// {

	// 	$.("../function/instrument/readInstrumentSelect.php", 
	// 	{
	// 		id: id,
	// 		column_id: column_id,
	// 		column_title: column_title,
	// 		table_title: table_title
	// 	},
	// 	function (data, status) {   
	// 		console.log(data);
	// 		$("#syllabusGrade_instrument_title").html(data);
	// 	}
	// 	);
	// }



</script>