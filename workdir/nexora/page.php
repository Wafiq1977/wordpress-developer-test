<?php
/**
 * Page template — content comes entirely from the block editor (Pages).
 *
 * @package Nexora
 */

get_header();
?>
<?php
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
?>
<?php
get_footer();
