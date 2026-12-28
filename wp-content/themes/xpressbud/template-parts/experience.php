<?php
$icons = ['shield', 'truck', 'package', 'award'];
?>
<section class="section why lt">
	<div class="why-glow" aria-hidden="true"></div>
	<div class="container why-grid">
		<div class="why-copy reveal">
			<span class="eyebrow"><?php echo esc_html(xb_home('exp_eyebrow')); ?></span>
			<h2><?php echo esc_html(xb_home('exp_heading')); ?> <em><?php echo esc_html(xb_home('exp_highlight')); ?></em></h2>
			<p data-acf="exp_text"><?php echo esc_html(xb_home('exp_text')); ?></p>
			<div class="hero-ctas"><?php echo xb_buttons('Shop the menu', 'Contact us'); ?></div>
		</div>
		<div class="features">
			<?php foreach ($icons as $i => $icon) : $n = $i + 1; ?>
			<div class="feature reveal" data-acf-repeater="feature" style="--d:<?php echo $i * .1; ?>s">
				<span class="f-ico"><?php echo xb_icon($icon); ?></span>
				<h3 data-acf="feature_<?php echo $n; ?>_title"><?php echo esc_html(xb_home("feature_{$n}_title")); ?></h3>
				<p data-acf="feature_<?php echo $n; ?>_text"><?php echo esc_html(xb_home("feature_{$n}_text")); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
