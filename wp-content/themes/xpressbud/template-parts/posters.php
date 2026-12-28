<?php
$cards = xb_get_posters();
?>
<section class="section pcats-sec lt" aria-label="Shop categories">
	<div class="container">
		<div class="section-head split-head reveal">
			<div>
				<span class="eyebrow" data-acf="cats_eyebrow"><?php echo esc_html(xb_home('cats_eyebrow')); ?></span>
				<h2><span data-acf="cats_heading"><?php echo esc_html(xb_home('cats_heading')); ?></span> <em data-acf="cats_highlight"><?php echo esc_html(xb_home('cats_highlight')); ?></em></h2>
			</div>
			<p data-acf="cats_text"><?php echo esc_html(xb_home('cats_text')); ?></p>
		</div>
		<div class="pcats">
			<?php foreach ($cards as $i => $c) : ?>
			<a class="pcard reveal" href="<?php echo esc_url($c['link'] ?: xb_shop_url()); ?>" style="--d:<?php echo ($i * .06); ?>s">
				<?php if (!empty($c['src'])) : ?><span class="pcard-img" style="background-image:url('<?php echo esc_url($c['src']); ?>')"></span><?php endif; ?>
				<span class="pcard-shade"></span>
				<span class="pcard-tag"><?php echo esc_html($c['tag']); ?></span>
				<span class="pcard-info"><b><?php echo esc_html($c['name']); ?></b></span>
				<span class="pcard-go"><?php echo xb_icon('arrow'); ?></span>
			</a>
			<?php endforeach; ?>
			<a class="pcard pcard-promo reveal" href="<?php echo esc_url(xb_shop_url()); ?>" style="--d:<?php echo (count($cards) * .06); ?>s">
				<span class="pcard-promo-ico"><?php echo xb_icon('leaf'); ?></span>
				<b>Browse the<br>full menu</b>
				<span class="btn btn-ghost btn-sm"><span class="btn-roll"><span data-t="Shop now">Shop now</span></span><?php echo xb_icon('arrow'); ?></span>
			</a>
		</div>
	</div>
</section>
