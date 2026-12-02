<?php
get_header();
?>
<section class="bs-section">
	<div class="bs-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="bs-neu bs-card-pad">
				<span class="bs-kicker">BAŞAR SPOR DETAY</span>
				<h1 class="bs-h1"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin:20px 0;border-radius:18px;overflow:hidden;">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>
				<div style="color:var(--text-muted);"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
