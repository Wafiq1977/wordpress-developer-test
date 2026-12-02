<?php
/**
 * Template Name: Homepage Sections
 *
 * The homepage template. Every visible section is rendered from ACF fields
 * attached to this page — fully editable under Pages > (this page),
 * with zero hardcoded content.
 */

get_header();
?>

<?php get_template_part( 'template-parts/section', 'hero' ); ?>
<?php get_template_part( 'template-parts/section', 'services' ); ?>
<?php get_template_part( 'template-parts/section', 'process' ); ?>
<?php get_template_part( 'template-parts/section', 'why-us' ); ?>
<?php get_template_part( 'template-parts/section', 'pricing' ); ?>
<?php get_template_part( 'template-parts/section', 'portfolio' ); ?>
<?php get_template_part( 'template-parts/section', 'security' ); ?>
<?php get_template_part( 'template-parts/section', 'results' ); ?>

<?php
get_footer();
