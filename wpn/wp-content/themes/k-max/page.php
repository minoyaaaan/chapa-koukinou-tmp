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

<?php
	global $post;
	$slug = $post->post_name;
?>

<body id="p_<?php echo $slug ?>">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<?php echo '<h2 class="title">' . get_the_title() . '</h2>';?>
</div>
<div id="rootlist">
<p><a href="/">トップページ</a><span>&gt;</span><?php the_title(); ?></p>
</div>
<div id="contents">
<section>
<div id="post" class="cbox">
<?php
  if (have_posts()) : while (have_posts()) : the_post();
    the_content();
  endwhile; endif;
?>
</div>
</section>
</div>
<?php include("../_icd/foot.html"); ?>
<?php wp_footer(); ?>
</body>
</html>