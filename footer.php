	</div><!-- #content -->

	<?php  
	$footlogo = get_field("footlogo","option");
	$address = get_field("address","option");
	$phone = get_field("phone","option");
	$fMessage = get_field("message","option");
	//$email = get_field("email","option");
	// $contacts = array($address,$phone,$fax,$email);
	$facebook = get_field("facebook","option");
	$twitter = get_field("twitter","option");
	$instagram = get_field("instagram","option");
	$footer_logos = get_field("fs_group","option");
	?>
	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="footer-content cf">
				

			<div class="foot-addy">
				<div class="flex">
					<div class="address">
						<?php echo $address; ?>
					</div>
					
				</div>
			</div>

				

			<div class="footcol fcol4 fs-logos">
				<div class="social">
					<div class="flex">
						<?php if( $facebook ) {?>
							<a href="<?php echo $facebook; ?>" aria-label="Calle Sol on Facebook">
								<i class="fab fa-facebook-square"></i>
							</a>
							<?php } ?>
						<?php if( $twitter ) {?>
							<a href="<?php echo $twitter; ?>" aria-label="Calle Sol on Twitter">
								<i class="fab fa-twitter"></i>
							</a>
							<?php } ?>
						<?php if( $instagram ) {?>
							<a href="<?php echo $instagram; ?>" aria-label="Calle Sol on Instagram">
								<i class="fab fa-instagram"></i>
							</a>
							<?php } ?>
					</div>
				</div>
				<div class="inner">
					<!-- <div class="rewards">
						<div class="reward">
							<a target="_blank" href="https://www.toasttab.com/calle-sol-1205-thomas-ave/rewardsSignup">Rewards Signup</a>
						</div>
						<div class="reward">
							<a target="_blank" href="https://www.toasttab.com/calle-sol-1205-thomas-ave/rewards">Check Rewards</a>
						</div>
					</div> -->
					<div class="foot-message">
						<?php echo $fMessage; ?>
					</div>
					<?php if ($footer_logos) { ?>
					<div class="footlogos">
						<?php foreach ($footer_logos as $f) { 
							$logo = ($f['logo']) ? $f['logo']['url']:'';
							$link = ($f['link']) ? parse_external_url($f['link']):'';
							?>
							<?php if ($logo && $link) { ?>
							<a href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>"<?php echo ( $link['target'] == '_blank' ) ? ' rel="noopener"' : '' ?>>
								<img src="<?php echo $logo ?>" alt="<?php echo esc_attr( $f['logo']['title'] ) ?>" /><?php if ( $link['target'] == '_blank' ) { ?><span class="sr new-tab-note"> (opens in a new tab)</span><?php } ?>
							</a>
							<?php } else { ?>
								<?php if ($logo) { ?>
								<img src="<?php echo $logo ?>" alt="<?php echo $f['logo']['title'] ?>" />	
								<?php } ?>
							<?php } ?>	
						<?php } ?>
					</div>	
					<?php } ?>
				</div>

				<div class="siteby">Designed by <a href="https://bellaworksweb.com" target="_blank" rel="noopener">BW<span class="sr new-tab-note"> (opens in a new tab)</span></a></div>
				
			</div>

				
		</div><!-- wrapper -->
	</footer><!-- #colophon -->
	
</div><!-- #page -->

<?php wp_footer(); 


$active = get_field('toggle_on', 'option');
if( is_array($active) && isset($active[0]) && $active[0] == 'turnon' && is_front_page() ) {
?>
<?php if(is_front_page()) { ?>
	<script type="text/javascript">
		jQuery(document).ready(function ($) {
			// Popup
			// Accessibility: name the dialog, mark it modal, and put focus
			// somewhere sensible after it closes (it opens on load, so there
			// is no earlier focus to return to). No visual change.
			$.colorbox({
				inline:true, href:".ajax",
				maxWidth:'80%',
				returnFocus: false,
				onComplete: function () {
					$('#colorbox').attr({ 'aria-modal': 'true', 'aria-label': 'Special offer' });
				},
				onClosed: function () {
					var page = document.getElementById('page');
					if (page) {
						page.setAttribute('tabindex', '-1');
						page.focus({ preventScroll: true });
					}
				}
			});
		});
	</script>
<?php }} ?>


<style>
	
	@media screen and (max-width: 768px) {
		.sticky-bottom-links{
			display: block !important;
		}
		body{
			position: relative;
		}

	}
	.sticky-bottom-links{
		display: none;
		position:absolute;
		bottom: 0px;
		width: 100%;
		    text-align: center;
    background-color: #fff1ab;
    padding: 10px;

	}
	.sticky-bottom-links a{
    color: #007ea5;
    font-size: 18px;
	}
</style>

<!-- <div class="sticky-bottom-links">
	<a href="">Call</a> / <a href="">Directions</a>
</div> -->

</body>
</html>
