<?php
/**
 * Single post template.
 *
 * @package Nexora
 */

get_header();
?>
<section class="nx-section nx-single">
	<div class="nx-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'nx-article' ); ?>>
				<p class="nx-eyebrow">// <?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="nx-h1"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="nx-single-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="nx-entry"><?php the_content(); ?></div>
			</article>
			<div class="nx-post-nav">
				<?php
				$prev = get_previous_post();
				$next = get_next_post();
				if ( $prev ) {
					echo '<a class="nx-btn nx-btn-outline" href="' . esc_url( get_permalink( $prev ) ) . '">← ' . esc_html( get_the_title( $prev ) ) . '</a>';
				}
				if ( $next ) {
					echo '<a class="nx-btn" href="' . esc_url( get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' →</a>';
				}
				?>
			</div>
			<?php
		endwhile;
		?>
	</div>
</section>
<?php
get_footer();
