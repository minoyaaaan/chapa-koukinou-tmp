<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<title><?php echo get_the_title(); ?>│<?php bloginfo( 'name' ); ?></title>
<link rel="stylesheet" href="/_css/import.css">
<link rel="stylesheet" href="/_css/print.css" media="print">
<?php include("../_icd/meta.html"); ?>
<?php wp_head(); ?>
</head>

<body id="p_kaitori-jisseki">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<h2 class="title">買取実績</h2>
</div>
<div id="rootlist">
<p><a href="/">トップページ</a><span>&gt;</span><a href="/kaitori-jisseki">買取実績</a></p>
</div>
<main>
<div id="contents">
<section id="kaitori-jisseki">
<div class="cbox">
<h3 class="title2"><?php the_title(); ?></h3>
<div id="post">
<div class="border">
<?php if (have_posts()) : while (have_posts()) : the_post();?>
<?php
$thumbnail = get_field('thumbnail');
$src_thumbnail = ($thumbnail && isset($thumbnail['sizes']['topimage_works']))
? $thumbnail['sizes']['topimage_works']
: $no_img;
?>
<ol class="topimage"><li><img src="<?php echo esc_url($src_thumbnail); ?>" class="w_100" alt=""></li></ol>
<?php the_content();?>
<?php endwhile; endif;?>
</div>
<ol class="button">
<li><a href="/kaitori-jisseki/">買取実績の一覧へ</a></li>
</ol>
</div>
</div>
</section>
</div>
</main>
<?php include("../_icd/foot.html"); ?>
</body>
</html>