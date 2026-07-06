<?php
/*
Template Name: NEWS TEMPLATE
*/
?>
<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<title><?php the_title(); ?>│<?php bloginfo( 'name' ); ?></title>
<link rel="stylesheet" href="/_css/import.css">
<link rel="stylesheet" href="/_css/print.css" media="print">
<?php include("../_icd/meta.html"); ?>
<?php wp_head(); ?>
</head>

<body id="p_news">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<h2 class="title">お知らせ</h2>
</div>
<div id="rootlist">
<p><a href="/"><i><img src="/image/common/icon/icon_home.svg" alt=""></i>トップページ</a><span>&gt;</span>お知らせ</p>
</div>
<div id="contents">
<h3 class="title"><span>お知らせ</span></h3>
<section id="news">
<div class="cbox">
<div class="log">
<?php query_posts('cat=2 & posts_per_page=20&paged='.$paged); ?>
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
</div>
<div class="wp-pagenavi"><?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } ?></div>
</div>
</section>
</div>
<?php include("../_icd/foot.html"); ?>
</body>
</html>