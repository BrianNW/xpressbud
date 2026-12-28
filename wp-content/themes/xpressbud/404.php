<?php get_header(); ?>
<section class="page-hero">
	<span class="shape s1" aria-hidden="true"></span>
	<div class="container narrow" style="text-align:center">
		<span class="eyebrow">404</span>
		<h1>This page went up in smoke.</h1>
		<p class="muted">The page you're looking for isn't here — but the good stuff is.</p>
		<p style="margin-top:2rem"><a href="<?php echo esc_url(xb_shop_url()); ?>" class="btn btn-primary btn-lg"><span class="btn-roll"><span data-t="Shop the menu">Shop the menu</span></span><?php echo xb_icon('cart'); ?></a></p>
	</div>
</section>
<?php get_footer();
