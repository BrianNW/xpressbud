<?php $items = ['$79 Ounces', 'Free 1/8th — first order', 'XpressPost delivery', 'AAAA craft flower', 'Edibles & gummies', 'Concentrates', 'Vapes', 'Coast to coast']; ?>
<div class="ticker" aria-hidden="true">
	<div class="band band-a"><div class="band-track"><?php for ($r = 0; $r < 2; $r++) foreach ($items as $it) echo '<span>' . esc_html($it) . '</span><i>✦</i>'; ?></div></div>
	<div class="band band-b"><div class="band-track"><?php for ($r = 0; $r < 2; $r++) foreach (array_reverse($items) as $it) echo '<span>' . esc_html($it) . '</span><i>●</i>'; ?></div></div>
</div>
