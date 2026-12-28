<?php
$cats = xb_default_categories();
?>
<section class="section disp lt">
	<div class="container">
		<div class="section-head split-head reveal">
			<div>
				<span class="eyebrow"><?php echo esc_html(xb_home('disp_eyebrow')); ?></span>
				<h2><?php echo esc_html(xb_home('disp_heading')); ?> <em><?php echo esc_html(xb_home('disp_highlight')); ?></em></h2>
			</div>
			<p data-acf="disp_text"><?php echo esc_html(xb_home('disp_text')); ?></p>
		</div>
		<div class="bento">
			<?php foreach ($cats as $i => $c) : $n = $i + 1; ?>
			<a class="cat reveal" href="<?php echo esc_url($c['link']); ?>" style="--d:<?php echo $i * .08; ?>s">
				<span class="cat-num">0<?php echo $n; ?></span>
				<div class="cat-ico"><?php echo xb_icon($c['icon']); ?></div>
				<h3><?php echo esc_html($c['title']); ?></h3>
				<p><?php echo esc_html($c['text']); ?></p>
				<span class="cat-link">Shop <?php echo xb_icon('arrow'); ?></span>
			</a>
			<?php endforeach; ?>
			<a class="cat cat-promo reveal" href="/79oz/" style="--d:.32s">
				<h3>$79 ounces.</h3>
				<p>Canada's biggest selection of budget ounces — quality bud at prices nobody touches.</p>
				<span class="btn btn-ghost btn-sm"><span class="btn-roll"><span data-t="Shop $79 oz">Shop $79 oz</span></span><?php echo xb_icon('arrow'); ?></span>
			</a>
		</div>
		<div class="choose reveal">
			<h3 data-acf="choose_heading"><?php echo esc_html(xb_home('choose_heading')); ?></h3>
			<ul class="choose-list">
				<?php for ($i = 1; $i <= 4; $i++) : ?>
				<li data-acf="choose_<?php echo $i; ?>"><?php echo xb_icon('check'); ?> <?php echo esc_html(xb_home("choose_{$i}")); ?></li>
				<?php endfor; ?>
			</ul>
		</div>
	</div>
</section>
