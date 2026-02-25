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
	<table id="tableMembershipType" class="table table-stripped table-hover table-bordered">
		<thead class="thead-dark">
			<th >Membership Type</th>	
		</thead>
		<tbody id="tbodyMembershipType">
			<?php
			$sql = "Select membership_id, membership_name, position from membership order by position";
			$data = query($sql);
			for ($i=0; $i < count($data); $i++) :
				echo
				"<tr data-index=".$data[$i]['membership_id']." data-position=".$data[$i]['position'].">
				<td>".$data[$i]['membership_name']."</td>
				</tr>";
			endfor;
			?>
		</tbody>
	</table>

</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tbodyMembershipType').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsMembershipType();
					// saveNewPositionsInstrument();
				}
			}); 
	}); 

	function saveNewPositionsMembershipType(){
		var table_name = 'membership';
		var column_id = 'membership_id';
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