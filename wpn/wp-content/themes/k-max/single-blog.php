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

<?php
  // カテゴリーのデータを取得
  $cat = get_the_category();
  $cat = $cat[0];
?>

<body id="p_<?php echo $cat->slug; ?>">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<h2 class="title"><?php echo $cat->cat_name; ?></h2>
</div>
<div id="rootlist">
<p><a href="/"><i><img src="/image/common/icon/icon_home.svg" alt=""></i>トップページ</a><span>&gt;</span><a href="/<?php echo $cat->slug; ?>"><?php echo $cat->cat_name; ?></a></p>
</div>
<main>
<div id="contents">
<section id="<?php echo $cat->slug; ?>">
<h3 class="title2"><?php the_title(); ?></h3>
<div id="post" class="cbox_l">
<div class="border">
<?php
  if (have_posts()) : while (have_posts()) : the_post();
    the_content();
  endwhile; endif;
?>
</div>
<ul class="blog_button">
<li><a href="/news/">店長ブログの一覧へ</a></li>
</ul>
</div>
</section>
</div>
</main>
<?php include("../_icd/foot.html"); ?>
</body>
</html>