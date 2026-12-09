<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package bellaworks
 */

get_header(); ?>

<style>
	.single-post .wrapper:has(.post) {
 
	background: linear-gradient(to bottom, transparent 0%, rgba(255, 255, 255, .98) 100%);

}
</style>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">
			<div class="hero">
				<div class="wrapper">	

		<?php
		while ( have_posts() ) : the_post();

			get_template_part( 'parts/content', get_post_format() );

			the_post_navigation();

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>
				</div>
			</div>
		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_sidebar();
get_footer();
