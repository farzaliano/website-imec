<?php 
session_start();
require '../../../../query.php';
require '../../../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}


?>

<div class="table-responsive">
	<table id="tableBelanjaOnline" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Nama Barang</th>	
		</thead>
		<tbody id="tbodyBelanjaOnline">
			<?php
			$sql = "Select grade_and_price_id, grade_and_price_name, position from grade_and_price order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['grade_and_price_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['grade_and_price_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyBelanjaOnline').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsBelanjaOnline();
					// saveNewPositionsBelanjaOnline();
				}
			}); 
	}); 

	function saveNewPositionsBelanjaOnline(){
		var table_name = 'grade_and_price';
		var column_id = 'grade_and_price_id';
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





</script>