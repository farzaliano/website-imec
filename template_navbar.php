<?php 
	// Maintenance
$query_data_maintenance = "SELECT status FROM maintenance";
$data_maintenance = query($query_data_maintenance);

if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
{
	header("Location: maintenance_page");
	exit;
}

$status = '1';
$navigasi_menu_id1 = 6;
$navigasi_menu_id2 = 7;

	// Navigasi
$query_data_navbar = "SELECT * FROM navigasi_menu WHERE navigasi_menu_id != ? AND navigasi_menu_id != ? ORDER BY position";

$params = array("ii" , $navigasi_menu_id1, $navigasi_menu_id2);
$data_navbar = queryReadAll($query_data_navbar,$params);

	// Navigasi Logo
$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo WHERE status = ? ORDER BY position";

$params = array("s" , $status);
$data_navigasi_logo = queryReadAll($query_navigasi_logo,$params);
?>

<?php if (isset($data_background)): ?>
	<?php if ($data_background[0]['navigasi_menu_background'] != ""): ?>
		<body style="background:url(<?= $background_image_link.$data_background[0]['navigasi_menu_background'] ?>) no-repeat center center fixed;
		background-size: cover;
		-webkit-background-size: cover;
		-moz-background-size: cover;
		-o-background-size: cover;
		background-size: cover;">
		<?php else: ?>
			<body>
			<?php endif ?>
			<?php elseif(isset($dataNews)): ?>
				<?php if ($data_news[0]["latest_news_background_color"] != ""): ?>
					<body style="background-color: <?= $data_news[0]["latest_news_background_color"] ?>;">	
						<?php else: ?>
							<body>
							<?php endif ?>
							<?php elseif(isset($dataPendaftaran)): ?>
								<?php if ($sidebar_background !=""): ?>
									<body style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
									background-size: cover;
									-webkit-background-size: cover;
									-moz-background-size: cover;
									-o-background-size: cover;
									background-size: cover;">
									<?php else: ?>
										<body>
										<?php endif ?>
										<?php elseif(isset($menu) && $menu == "index"): ?>

											<body>	

												<?php else: ?>
													<?php if ($main_background != ""): ?>
														<body style="background:url(<?= $background_image_link.$main_background ?>) no-repeat center center fixed;
														background-size: cover;
														-webkit-background-size: cover;
														-moz-background-size: cover;
														-o-background-size: cover;
														background-size: cover;">
														<?php else: ?>
															<body>
															<?php endif ?>			 
														<?php endif ?>


														<nav class="animated fadeInDown navbar sticky-top navbar-expand-lg navbar-light navbar-header" style="background-color: #fefefe; z-index: 1040;">
															<?php foreach ($data_navigasi_logo as $row): ?>
																<?php if ($row["navigasi_site_url"] == 'inside'): ?>
																	<a class="navbar-brand px-2" href="<?= $logo_link.$row['navigasi_logo_url'] ?>"><img title="<?= $row['navigasi_logo_title'] ?>" alt="<?= $row['navigasi_logo_title'] ?>" src="<?= $navigasi_logo.$row['navigasi_logo_image'] ?>"></a>
																	<?php elseif($row["navigasi_site_url"] == 'outside'): ?>
																		<a class="navbar-brand px-2" target="_blank" href="<?= $row['navigasi_logo_url'] ?>"><img title="<?= $row['navigasi_logo_title'] ?>" alt="<?= $row['navigasi_logo_title'] ?>" src="<?= $navigasi_logo.$row['navigasi_logo_image'] ?>"></a>
																	<?php endif ?>	
																<?php endforeach ?>
																<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarIMEC" aria-controls="navbarIMEC "aria-expanded="false" aria-label="Toggle navigation">
																	<span class="navbar-toggler-icon"></span>
																</button>
																<div class="collapse navbar-collapse" id="navbarIMEC">
																	<ul class="navbar-nav ml-auto">

																		<?php if(isset($_SESSION['bypassm'])): ?>
																			<?php $query_data_navbar = "SELECT * FROM navigasi_menu WHERE navigasi_menu_id != 4 AND navigasi_menu_id != 5 ORDER BY position";
																			$data_navbar = query($query_data_navbar);
																			?>
																			<?php foreach ($data_navbar as $row): ?>
																				<?php if (strpos($row["url"], 'content') === false): ?>
																					<li class="nav-item nav-bs" style="padding: 0 5px;">
																						<a class="nav-link" href="<?= $row["url"] ?>"><?= $row["navigasi_menu_name"] ?></a>
																					</li>	
																					<?php else: ?>
																						<li class="nav-item nav-bs">
																							<form action="<?= $row["url"] ?>" method="get" style="cursor: pointer;">
																								<input type="hidden" name="nid" value="<?= password_hash($row["navigasi_menu_id"], PASSWORD_DEFAULT) ?>">
																								<a class="nav-link" onclick="$(this).closest('form').submit(); return false;" ><?= $row["navigasi_menu_name"] ?></a>
																							</form>
																						</li>	
																					<?php endif ?>
																				<?php endforeach ?>
																				<?php else: ?>
																					<?php $query_data_navbar = "SELECT * FROM navigasi_menu WHERE navigasi_menu_id != 5 AND navigasi_menu_id != 6 AND navigasi_menu_id != 7 ORDER BY position";
																					$data_navbar = query($query_data_navbar);
																					?>
																					<?php foreach ($data_navbar as $row): ?>
																						<?php if (strpos($row["url"], 'content') === false): ?>
																							<li class="nav-item nav-bs">
																								<a class="nav-link" href="<?= $row["url"] ?>"><?= $row["navigasi_menu_name"] ?></a>
																							</li>	
																							<?php else: ?>
																								<li class="nav-item nav-bs">
																									<form action="<?= $row["url"] ?>" method="get" style="cursor: pointer;">
																										<input type="hidden" name="nid" value="<?= password_hash($row["navigasi_menu_id"], PASSWORD_DEFAULT) ?>">
																										<a class="nav-link" onclick="$(this).closest('form').submit(); return false;" ><?= $row["navigasi_menu_name"] ?></a>
																									</form>
																								</li>	
																							<?php endif ?>
																						<?php endforeach ?>	
																					<?php endif; ?>		
																				</ul>
																			</div>
																		</nav>