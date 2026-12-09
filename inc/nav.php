<button type="button" class="burger" aria-expanded="false" aria-controls="mobile-menu" aria-label="Menu">
	<span></span>
</button>

<nav class="mobilemenu" id="mobile-menu" aria-label="Mobile menu">
	<?php wp_nav_menu( array( 
		'theme_location' => 'primary', 
		'menu_id' => 'primary',
		'container' => 'ul',
		'container_class' => 'main'
	) ) ?>
</nav>

<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="Main menu">
	<div class="desktop">
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'primary' ) ); ?>
	</div>
</nav><!-- #site-navigation -->
