<?php
/*
Template Name: NEWS TOP TEMPLATE
*/
?>
<?php query_posts('showposts=3&cat=2'); ?>
<?php while (have_posts()) : the_post(); ?>
<?php $text = get_post_meta($post->ID, 'textarea', true);?>
<?php $urla = get_post_meta($post->ID, 'in_link', true);?>
<?php $urlb = get_post_meta($post->ID, 'out_link', true);?>
<?php if(empty($text) === false): ?>
<dl>
<dt>
<time>20<?php the_time('y/m/d'); ?></time>
</dt>
<dd><span class="title"><?php the_title(); ?></span><?php the_field('textarea',$post_id, true); ?><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <i>NEW!</i>";} ?></dd>
</dl>
<?php elseif(empty($urla) === false): ?>
<dl>
<dt>
<time>20<?php the_time('y/m/d'); ?></time>
</dt>
<dd><a href="<?php the_field('in_link'); ?>"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <i>NEW!</i>";} ?></dd>
</dl>
<?php elseif(empty($urlb) === false): ?>
<dl>
<dt>
<time>20<?php the_time('y/m/d'); ?></time>
</dt>
<dd><a href="<?php the_field('out_link'); ?>" target="_blank"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <i>NEW!</i>";} ?></dd>
</dl>
<?php elseif(empty($post->post_content)) : ?>
<dl>
<dt>
<time>20<?php the_time('y/m/d'); ?></time>
</dt>
<dd><?php the_title(); ?><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <i>NEW!</i>";} ?></dd>
</dl>
<?php else : ?>
<dl>
<dt>
<time>20<?php the_time('y/m/d'); ?></time>
</dt>
<dd><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <i>NEW!</i>";} ?></dd>
</dl>
<?php endif; ?>
<?php endwhile; ?>
<?php wp_reset_query(); ?>