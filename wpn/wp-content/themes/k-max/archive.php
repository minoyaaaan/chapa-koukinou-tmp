<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php the_title(); ?>│<?php bloginfo( 'name' ); ?></title>
<link rel="stylesheet" href="/_css/import.css">
<link rel="stylesheet" href="/_css/print.css" media="print">
<?php include("../_icd/meta.html"); ?>
<?php wp_head(); ?>
</head>

<body id="p_archive">
<?php include("../_icd/head.html"); ?>
<div id="h2_wrap">
<h2 class="title">塾生の声<span>Voice</span></h2>
</div>
<div id="rootlist">
<p><a href="<?php echo home_url() ?>">トップページ</a><span>&gt;</span><?php echo get_the_archive_title(); ?></p>
</div>
<div id="contents">
<section id="news">
<div id="log" class="cbox">
<?php
$year = get_query_var('year');
$args = array(
'post_status' => 'publish'
);
if ($year) {
$start_date = $year.'/4/1';
$end_date = ($year+1).'/3/31 23:59:59';
$args += array('date_query' => array (
'compare' => 'BETWEEN',
'after' => $start_date,
'before' => $end_date,
'inclusive' => true
));
}
$query = new WP_Query($args);
if ($query->have_posts()) : while ($query->have_posts() ) : $query->the_post(); ?>
<?php
$cat = get_the_category();
$catslug = $cat[0]->category_nicename;
$catname = $cat[0]->cat_name;
?>
<?php $urla = get_post_meta($post->ID, '内部リンク', true);?>
<?php $urlb = get_post_meta($post->ID, '外部リンク', true);?>
<?php if(empty($urla) === false): ?>
<dl>
<dt>20<?php the_time('y/m/d'); ?></dt>
<dd><a href="<?php echo post_custom('内部リンク'); ?>"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <span>NEW!</span>";} ?></dd>
</dl>
<?php elseif(empty($urlb) === false): ?>
<dl>
<dt>20<?php the_time('y/m/d'); ?></dt>
<dd><a href="<?php echo post_custom('外部リンク'); ?>" target="_blank"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <span>NEW!</span>";} ?></dd>
</dl>
<?php elseif(empty($post->post_content)) : ?>
<dl>
<dt>20<?php the_time('y/m/d'); ?></dt>
<dd><?php the_title(); ?><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <span>NEW!</span>";} ?></dd>
</dl>
<?php else : ?>
<dl>
<dt>20<?php the_time('y/m/d'); ?></dt>
<dd><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php $days=3; $today=date('U'); $entry=get_the_time('U'); $sa=date('U',($today - $entry))/86400; if( $days > $sa ){ echo " <span>NEW!</span>";} ?></dd>
</dl>
<?php endif; ?>
<?php endwhile; endif;
wp_reset_query();
?>
</div>
</section>
</div>

<?php include("../_icd/foot.html"); ?>
<?php wp_footer(); ?>

</body>
</html>