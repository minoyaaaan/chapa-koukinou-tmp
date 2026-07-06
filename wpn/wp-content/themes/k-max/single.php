<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<title><?php echo get_the_title(); ?>│<?php bloginfo( 'name' ); ?></title>
<link rel="stylesheet" href="/_css/import.css">
<link rel="stylesheet" href="/_css/print.css" media="print">
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
// 投稿ページで本文が空の場合は noindex を出力
if ( is_single() ) {
global $post;
$content = apply_filters('the_content', $post->post_content); // フィルターを適用して同じ状態に
$content = trim(strip_tags($content)); // HTMLを除去して空白をトリム
if ( empty($content) ) {
echo '<meta name="robots" content="noindex">';
}
}
?>

<?php include("../_icd/meta.html"); ?>
<?php wp_head(); ?>
</head>

<?php
// カテゴリーのデータを取得
$cat = get_the_category();
if (!empty($cat)) {
    $cat = $cat[0];
    $parent_cat = get_category($cat->category_parent);
}
?>

<body id="p_item">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<h2 class="title">取扱品目</h2>
</div>
<div id="rootlist">
<p>
<a href="/">トップページ</a><span>&gt;</span><a href="/item/">取扱品目</a><span>&gt;</span><a href="/item/<?php echo esc_html($parent_cat->slug); ?>"><?php echo esc_html($parent_cat->name); if ($parent_cat->slug !== 'other') { echo 'など';}?></a><span>&gt;</span><?php the_title(); ?></p>
</div>

<h2 class="category">
<span><img src="../../item/image/category/<?php echo $parent_cat->slug; ?>.svg" alt=""></span>
<?php 
echo esc_html($parent_cat->name); 
if ($parent_cat->slug !== 'other') { echo 'など';}?>
</h2>
<main>
<div id="contents">
<section id="<?php echo $cat->slug; ?>">
<div class="cbox">
<h3 class="border_orange"><?php the_title(); ?>の買取について</h3>
<div id="post">
<?php
  if (have_posts()) : while (have_posts()) : the_post();
    the_content();
  endwhile; endif;
?>
</div>
<ul class="back_button">
<li>
<a href="/item/<?php echo esc_html($parent_cat->slug); ?>">
<?php echo esc_html($parent_cat->name); ?>のページへ
</a>
</li>
</ul>
</div>
</section>
</div>
</main>
<?php include("../_icd/foot.html"); ?>
<?php wp_footer(); ?>
</body>
</html>