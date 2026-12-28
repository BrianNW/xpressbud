<?php get_header(); ?>
<section class="page-hero">
	<span class="shape s1" aria-hidden="true"></span>
	<div class="container narrow">
		<h1><?php
			if (is_singular()) single_post_title();
			elseif (is_search()) printf('Search: %s', esc_html(get_search_query()));
			elseif (is_archive()) the_archive_title();
			else echo esc_html(get_the_title(get_option('page_for_posts')) ?: 'Latest news');
		?></h1>
	</div>
</section>
<div class="page-body">
	<div class="container narrow prose">
		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<?php if (is_singular()) : the_content(); else : ?>
				<article class="post-card"><div><h2 class="h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div></article>
			<?php endif; ?>
		<?php endwhile; the_posts_pagination(); else : ?>
			<p>Nothing here yet.</p>
		<?php endif; ?>
	</div>
</div>
<?php get_template_part('template-parts/cta'); ?>
<?php get_footer();
