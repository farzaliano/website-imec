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
			<th >Nama Page </th>	
			<th >Judul Konten </th>	
		</thead>
		<tbody id="tbodyGenre">
			<?php
			$sql = "Select dynamic_content_id, navigasi_menu_name, dynamic_content_title, c.position as realpos from dynamic_content_navigasi c left join navigasi_menu f on(c.id = f.navigasi_menu_id) order by navigasi_menu_id, c.position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :

				echo
				"<tr class='updated' data-index=".$data[$i]['dynamic_content_id']." data-position=".$data[$i]['realpos'].">
				<td>".$data[$i]['navigasi_menu_name']."</td>
				<td>".$data[$i]['dynamic_content_title']."</td>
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
		var table_name = 'dynamic_content_navigasi';
		var column_id = 'dynamic_content_id';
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