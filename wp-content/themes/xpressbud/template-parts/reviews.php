<?php
$reviews = xb_get_reviews();
if (!$reviews) return;
?>
<section class="section reviews lt" id="reviews">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php echo esc_html(xb_home('reviews_eyebrow')); ?></span>
			<h2><?php echo esc_html(xb_home('reviews_heading')); ?> <em><?php echo esc_html(xb_home('reviews_highlight')); ?></em></h2>
		</div>
		<div class="rev-grid">
			<?php foreach ($reviews as $i => $r) : ?>
			<figure class="rev reveal" data-acf-repeater="review" style="--d:<?php echo ($i % 3) * .1; ?>s">
				<span class="rev-ico" aria-hidden="true"><?php echo xb_icon('quote'); ?></span>
				<?php echo xb_stars($r['rating'] ?? 5); ?>
				<blockquote data-acf="quote"><?php echo esc_html($r['quote']); ?></blockquote>
				<figcaption>
					<b data-acf="author"><?php echo esc_html($r['author']); ?></b>
					<?php if (!empty($r['context'])) : ?><small data-acf="context"><?php echo esc_html($r['context']); ?></small><?php endif; ?>
				</figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
