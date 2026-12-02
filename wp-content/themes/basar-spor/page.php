<?php
get_header();
?>
<section class="bs-section">
	<div class="bs-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="bs-neu bs-card-pad">
				<h1 class="bs-h1"><?php the_title(); ?></h1>
				<div style="color:var(--text-muted);"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
