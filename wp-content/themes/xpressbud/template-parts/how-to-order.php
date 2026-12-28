<section class="section how lt" id="how">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php echo esc_html(xb_home('how_eyebrow')); ?></span>
			<h2><?php echo esc_html(xb_home('how_heading')); ?> <em><?php echo esc_html(xb_home('how_highlight')); ?></em></h2>
		</div>
		<ol class="timeline">
			<li class="tl-line" aria-hidden="true"><span></span></li>
			<?php for ($i = 1; $i <= 3; $i++) : ?>
			<li class="tl-step reveal" style="--d:<?php echo ($i - 1) * .15; ?>s">
				<span class="tl-num"><?php echo $i; ?></span>
				<h3 data-acf="step_<?php echo $i; ?>_title"><?php echo esc_html(xb_home("step_{$i}_title")); ?></h3>
				<p data-acf="step_<?php echo $i; ?>_text"><?php echo esc_html(xb_home("step_{$i}_text")); ?></p>
			</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>
