<?php
$a = wp_parse_args($args ?? [], [
	'section' => 'best-sellers', 'eyebrow' => '', 'heading' => '', 'highlight' => '', 'intro' => '',
]);
$items = xb_get_products($a['section']);
if (!$items) return;
?>
<section class="section shelf lt" id="<?php echo esc_attr($a['section']); ?>">
	<div class="container">
		<div class="section-head split-head reveal">
			<div>
				<span class="eyebrow"><?php echo esc_html($a['eyebrow']); ?></span>
				<h2><?php echo esc_html($a['heading']); ?> <em><?php echo esc_html($a['highlight']); ?></em></h2>
			</div>
			<p><?php echo esc_html($a['intro']); ?></p>
		</div>
		<div class="prod-grid">
			<?php foreach ($items as $i => $p) :
				$link = $p['link'] ?: xb_shop_url();
				?>
			<article class="prod reveal" data-acf-repeater="product" style="--d:<?php echo ($i % 4) * .08; ?>s">
				<a class="prod-media" href="<?php echo esc_url($link); ?>" aria-label="<?php echo esc_attr($p['name']); ?>">
					<?php if ($p['image']) : ?><img src="<?php echo esc_url($p['image']); ?>" alt="<?php echo esc_attr($p['name']); ?>" loading="lazy" width="400" height="400"><?php else : ?><span class="prod-nopic"><?php echo xb_icon('leaf'); ?></span><?php endif; ?>
					<?php if (!empty($p['badge'])) : ?><span class="prod-badge" data-acf="badge"><?php echo esc_html($p['badge']); ?></span><?php endif; ?>
				</a>
				<div class="prod-info">
					<?php if (!empty($p['cat'])) : ?><span class="prod-cat" data-acf="cat"><?php echo esc_html($p['cat']); ?></span><?php endif; ?>
					<h3 data-acf="name"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($p['name']); ?></a></h3>
					<div class="prod-foot">
						<span class="prod-price" data-acf="price"><?php echo esc_html($p['price']); ?></span>
						<a href="<?php echo esc_url($link); ?>" class="prod-link">View <?php echo xb_icon('arrow'); ?></a>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
		<div class="shelf-more reveal">
			<a href="<?php echo esc_url(xb_shop_url()); ?>" class="btn btn-ghost btn-md">Browse the full menu <?php echo xb_icon('arrow'); ?></a>
		</div>
	</div>
</section>
