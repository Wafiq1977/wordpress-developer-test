<?php
/**
 * Blog index.
 *
 * @package Nexora
 */

get_header();
?>
<section class="nx-section nx-blog">
	<div class="nx-wrap">
		<div class="nx-head-center">
			<p class="nx-eyebrow">// BLOG</p>
			<h1 class="nx-h1">Notes from the <span class="nx-green">pipeline</span></h1>
			<p class="nx-sub">Build notes, performance teardowns and playbooks from the team.</p>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="nx-blog-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'nx-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="nx-post-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<p class="nx-post-meta"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="nx-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="nx-post-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a class="nx-post-more" href="<?php the_permalink(); ?>">READ MORE <?php echo nx_icon( 'arrow-right' ); // phpcs:ignore ?></a>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<div class="nx-pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '←',
						'next_text' => '→',
					)
				);
				?>
			</div>
		<?php else : ?>
			<p class="nx-sub">No posts yet.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
