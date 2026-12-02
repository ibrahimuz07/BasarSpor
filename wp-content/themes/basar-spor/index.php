<?php
get_header();
?>
<section class="bs-section">
	<div class="bs-container">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="bs-neu bs-card-pad">
				<h1 class="bs-h1"><?php the_title(); ?></h1>
				<div class="bs-lead" style="max-width:none;"><?php the_content(); ?></div>
			</article>
		<?php endwhile; else : ?>
			<div class="bs-neu bs-card-pad">
				<h1 class="bs-h1">İçerik Bulunamadı</h1>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bs-btn bs-btn-gold">Ana Sayfaya Dön</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
