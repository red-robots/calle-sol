<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link rel="stylesheet" href="https://use.typekit.net/pii4rtl.css">
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Arvo:wght@400;700&display=swap" rel="stylesheet">
<script defer src="<?php bloginfo( 'template_url' ); ?>/assets/svg-with-js/js/fontawesome-all.js"></script>

<script src="https://widgets.resy.com/embed.js"></script>
<script>
    resyWidget.addButton(document.getElementById('resyButton-EzBNcMKpKKfTgMDkZLr6S'), {"venueId":52538,"apiKey":"dXWgaznMclQwQSDir6Ln0Aw75SuBhTbO","replace":true,});
</script>


<?php 
wp_head(); 
$ordDeli = get_field('order_&_delivery', 'option');
$ordDeliText = get_field('order_text', 'option');
$rezLink = get_field('reservations_link', 'option');
$rezText = get_field('reservations_text', 'option');
$order = get_field('order', 'option');
$reservations = get_field('reservations', 'option');

// echo '<pre>';
// print_r($order);
// echo '</pre>';

?>
</head>

<body <?php body_class(); ?>>

	<?php 
$active = get_field('toggle_on', 'option');
$offer = get_field('offer', 'option');
$btnText = get_field('button_text', 'option');
$btnLink = get_field('button_link', 'option');
// echo '<pre>';
// print_r($active);
// echo '</pre>';
 ?>
<!-- Gift Card popup -->
<?php if( is_array($active) && isset($active[0]) && $active[0] == 'turnon' && is_front_page() ) { ?>
	<div style="display: none;">
		<div class='ajax popup' >
			<a href="<?php echo $btnLink; ?>" target="_blank" rel="noopener">
				<?php echo $offer; ?><span class="sr new-tab-note"> (opens in a new tab)</span>
			</a>
		<br>
			<div class="view-btn">
				<a href="<?php echo $btnLink; ?>" target="_blank" rel="noopener"><?php echo $btnText; ?><span class="sr new-tab-note"> (opens in a new tab)</span></a>
			</div>
		</div>
	</div>
<?php } ?>


<div id="page" class="site cf">
	<a class="skip-link sr" href="#content"><?php esc_html_e( 'Skip to content', 'bellaworks' ); ?></a>

	<header id="masthead" class="site-header " role="banner">
		<div class="wrapper relative">

			<div class="order-rez-wrap desk">
				
				<div class="order-n-delivery ">
						<a class="first" href="/contact">
							Contact
						</a>
					</div>
				<?php if( $order ) { ?>
					<div class="order-n-delivery ">
						<button type="button" class="first options-toggle" id="order-toggle" aria-expanded="false" aria-controls="order-options">Order</button>
						<div class="dropdown" id="order-options">
							<?php foreach( $order as $o ) { ?>
								
								<div class="drop">
									<a href="<?php echo $o['link']; ?>">
										<div class="img">
											<img src="<?php echo $o['logo']['url']; ?>" alt="<?php echo $o['logo']['alt']; ?>">
										</div>
										<div class="tesxt"><?php echo $o['text']; ?></div>
									</a>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				
				<style>
					.phone-links{
						width: 210px;
						display: inline;
						color: rgb(0, 126, 165);
					}
					.phone-links a{
						font-size: 14px;
						text-decoration: none;
						color: rgb(0, 126, 165);
					}
				</style>
				
<!-- 				<div class="phone-links">
					<a href="tel:7045658291">704-565-8291</a>/
					<a href="tel:7046261022">704-626-1022 </a>
				</div> -->
				
				

				<?php if( $reservations ) { ?>
					<div class="order-n-delivery ">
						<button type="button" class="first options-toggle" id="reservations-toggle" aria-expanded="false" aria-controls="reservations-options">Reservations</button>
						<div class="dropdown " id="reservations-options">
							<?php foreach( $reservations as $r ) { ?>
								
								<div class="drop padding">
									<a href="<?php echo $r['link']['url']; ?>">
										<div class="tesxt"><?php echo $r['link']['title']; ?></div>
									</a>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>

				<?php if( $rezLink ) { ?>
					<!-- <div class="order-n-delivery">
						<a class="first" href="<?php echo $rezLink; ?>" id="resyButton-EzBNcMKpKKfTgMDkZLr6S" >
							<?php echo $rezText; ?>
						</a>
					</div> -->
				<?php } ?>
			</div>
			
			<?php if( is_front_page() ) { ?>
	             <h1 class="logo">
		            <a href="<?php bloginfo('url'); ?>">
		            	<img src="<?php bloginfo( 'template_url' ); ?>/images/logo.png" alt="Calle Sol, Latin Café & Cevicheria Charlotte NC">
		            </a>
	            </h1>
	        <?php } else { ?>
	            <div class="logo">
	            	<a href="<?php bloginfo('url'); ?>">
		            	<img src="<?php bloginfo( 'template_url' ); ?>/images/logo.png" alt="Calle Sol, Latin Café & Cevicheria Charlotte NC">
		            </a>
	            </div>
	        <?php } ?>


	        <?php get_template_part('inc/nav'); ?>

			<div class="order-rez-wrap mobile">
				<?php if( $rezLink ) { ?>
					<div class="center">
				        <div class="order-n-delivery">
							<a  class="first" href="<?php echo $rezLink; ?>" id="resyButton-EzBNcMKpKKfTgMDkZLr6S" >
								<?php echo $rezText; ?>
							</a>
						</div>
					</div>
				<?php } ?>
				<?php if( $order ) { ?>
					<div class="center">
						<div class="order-n-delivery ">
							<!-- <a class="first" href="#">
								Order
							</a> -->
							
								<?php foreach( $order as $o ) { ?>
									<div class="drop">
										<a href="<?php echo $o['link']; ?>">
											<div class="img">
												<img src="<?php echo $o['logo']['url']; ?>" alt="<?php echo $o['logo']['alt']; ?>">
											</div>
											<div class="tesxt"><?php echo $o['text']; ?></div>
										</a>
									</div>
								<?php } ?>
								<?php foreach( $reservations as $r ) { ?>
									<div class="drop padding">
										<a href="<?php echo $r['link']['url']; ?>">
											<div class="tesxt"><?php echo $r['link']['title']; ?></div>
										</a>
									</div>
								<?php } ?>
							
						</div>
					</div>
				<?php } ?>
				
			</div>
			
	</div><!-- wrapper -->
	</header><!-- #masthead -->

	<div id="content" class="site-content ">
