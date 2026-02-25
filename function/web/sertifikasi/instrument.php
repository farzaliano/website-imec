<?php  
	require '../../../function/dbc.php';
	require '../../../function/query.php';

	if (isset($_POST["id"])) {
		$genre_id = $_POST["id"];
	}

	$status	= '1';
	
	$query_data_instrument = "SELECT * FROM instrument WHERE genre_id = ? AND status = ? ORDER BY order_data";

	$params = array("is" , $genre_id, $status);

	$data_instrument = queryReadAll($query_data_instrument,$params);

	$image_link = "../img/instrument/";	

?>

<?php foreach ($data_instrument as $row): ?>
<div class="box text-center">
	<a  href="#grades" onclick="readRecordGrades(<?= $genre_id ?>, <?= $row['instrument_id'] ?>);">
		<div class="overlay-image-box text-center pt-2">
			<h5 class="text-center" style="color: <?= $paragraph_color ?>"><?= $row['instrument_name'] ?></h5>
		</div>

		<div class="imageBox">
			<img id="<?= $row['instrument_id'] ?>" src="<?= $image_link.$row['instrument_image'] ?>">
		</div>
	</a>
</div>
<?php endforeach; ?>

<script type="text/javascript">

	$(document).ready(function(){

	  $("a").on('click', function(event) {

	    if (this.hash !== "") {

	      event.preventDefault();

	      var hash = this.hash;

	      $('html, body').animate({
	        scrollTop: $(hash).offset().top
	      }, 800, function(){
	        window.location.hash = hash;
	      });
	    }
	  });
	});

	$('.flex-instrument .box .overlay-image-box').click(function(){
		
	    $('.flex-instrument .box .overlay-image-box').css('opacity','1');
	    $(this).css('opacity','0');
	});
    	
</script>