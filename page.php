<?php
/**
 * Standard page template.
 *
 * @package CanadianHomeShield
 */
get_header();
?>
<main id="main-content" class="mx-auto w-[calc(100%_-_20px)] max-w-7xl py-4 sm:py-6 lg:py-8">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'rounded-[30px] bg-white px-5 py-8 text-hs-navy sm:px-10 sm:py-12 lg:px-16 lg:py-16' ); ?>>
				<header class="border-b border-hs-line pb-8 sm:pb-10">
					<p class="mb-4 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-hs-muted">
						<span class="h-px w-5 bg-hs-muted" aria-hidden="true"></span>
						<?php esc_html_e( 'Legal', 'canadian-homeshield' ); ?>
					</p>
					<h1 class="max-w-4xl font-display text-[clamp(2.5rem,6vw,5.5rem)] font-bold leading-[0.92] tracking-[-0.06em]"><?php the_title(); ?></h1>
				</header>
				<div class="legal-content mx-auto mt-8 max-w-3xl text-sm leading-7 text-hs-muted sm:mt-10 sm:text-base sm:leading-8">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p class="rounded-[30px] bg-white p-8 text-hs-navy"><?php esc_html_e( 'No content found.', 'canadian-homeshield' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
