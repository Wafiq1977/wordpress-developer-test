<?php
/* Fallback template */
get_header();
?>
<div class="nx-container nx-page-wrap">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			the_title( '<h1 class="nx-page-title">', '</h1>' );
			the_content();
		endwhile;
	else :
		echo '<p>' . esc_html__( 'Nothing found.', 'nexalumina' ) . '</p>';
	endif;
	?>
</div>
<?php
get_footer();
