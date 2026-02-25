<?php  
session_start();
require '../../dbc.php';
require '../../query.php';

$tipe = $_POST["type"];

$revenue = 5;
$status = '1';

$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color  FROM revenue WHERE revenue_id = ?";

$params = array("i" ,$revenue);

$data_homepage = queryReadAll($query_data_homepage,$params);

$title_color = $data_homepage[0]["revenue_title_color"];
$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

$query_data_membership = "SELECT * FROM membership WHERE membership_name = ? AND status = ?";

$params = array("ss" ,$tipe, $status);

$data_membership = queryReadAll($query_data_membership,$params);

?>

<?php foreach ($data_membership as $row): ?>
	<div class="row my-3" data-aos="fade-down" data-aos-duration="2500">
		<h1 style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $row["membership_name"] ?></h1>
	</div>
	<div class="row text-center" data-aos="fade-right" data-aos-duration="2500">
		<div style="color:<?=$paragraph_color;?>;"><?= $row["membership_info"] ?></div>
	</div>
<?php endforeach ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, disable: 'mobile' });
</script>