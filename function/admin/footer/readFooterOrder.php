<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


// $footer_category = $_GET["category"];

?>

<div class="table-responsive">
	<table id="tableFooter" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Kategori</th>
			<th >Nama Footer</th>	
		</thead>
		<tbody id="tbodyFooter">
			<?php
			$sql = "Select footer_id, footer_name, footer_category, position from footer_feature order by footer_category, position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr class='updated' data-index=".$data[$i]['footer_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['footer_category']."</td>
				<td>".$data[$i]['footer_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyFooter').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsFooter();
					// saveNewPositionsFooter();
				}
			}); 
	}); 

	function saveNewPositionsFooter(){
		var table_name = 'footer';
		var column_id = 'footer_id';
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