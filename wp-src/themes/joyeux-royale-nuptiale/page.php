<?php
/**
 * Standard Page Fallback — automatically routes slugs or renders luminous page layout.
 */
if ( is_page( 'services-realisations' ) ) {
	get_template_part( 'page', 'services-realisations' );
	return;
}
if ( is_page( 'contact-reservation' ) ) {
	get_template_part( 'page', 'contact-reservation' );
	return;
}

get_header();
?>
<section class="jrn-page-hero">
	<div class="jrn-container">
		<div class="jrn-page-hero-content">
			<h1><?php the_title(); ?></h1>
		</div>
	</div>
</section>
<section class="jrn-section jrn-bg-white">
	<div class="jrn-container jrn-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>
<?php
get_footer();
