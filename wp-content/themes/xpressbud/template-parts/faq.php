<?php $faqs = xb_home_faqs(); if (!$faqs) return; ?>
<section class="section faq lt" id="faq">
	<div class="container faq-grid">
		<div class="faq-side reveal">
			<span class="eyebrow">FAQ</span>
			<h2><?php echo esc_html(xb_home('faq_heading')); ?></h2>
			<div class="faq-card">
				<p><b>Got questions?</b> Email us — a real person answers, fast.</p>
				<a href="mailto:<?php echo esc_attr(xb_email()); ?>" class="btn btn-ghost btn-sm"><?php echo xb_icon('mail'); ?> <?php echo esc_html(xb_email()); ?></a>
			</div>
		</div>
		<div class="accordion">
			<?php foreach ($faqs as $i => [$q, $ans]) : ?>
			<details class="reveal" style="--d:<?php echo $i * .06; ?>s"<?php echo $i === 0 ? ' open' : ''; ?>><summary><span data-acf="faq_<?php echo $i + 1; ?>_q"><?php echo esc_html($q); ?></span><span class="faq-ico"><?php echo xb_icon('plus'); ?></span></summary><div class="faq-a"><p data-acf="faq_<?php echo $i + 1; ?>_a"><?php echo esc_html($ans); ?></p></div></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
