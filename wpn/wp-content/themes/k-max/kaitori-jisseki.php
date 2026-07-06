<?php
/*
Template Name: WORKS TEMPLATE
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

<?php
global $post;
$slug = $post->post_name;
?>

<body id="p_<?php echo $slug ?>">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<h2 class="title"><?php the_title(); ?></h2>
</div>
<div id="rootlist">
<p><a href="/">トップページ</a><span>&gt;</span><?php the_title(); ?></p>
</div>
<div id="contents">
<section id="works">
<div class="wrap">
<div class="flex">
<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$args = array(
'post_type'      => 'kaitori-jisseki', // カスタム投稿タイプ
'posts_per_page' => 3,       // 表示する件数
'orderby'        => 'date',
'order'          => 'DESC',
'paged'          => $paged
); ?>
<?php
$works_query = new WP_Query($args);
if ($works_query->have_posts()) :
while ($works_query->have_posts()) : $works_query->the_post(); ?>
<?php
// サムネイルの写真
$thumbnail = get_field('thumbnail');
$no_img = "/image/common/noimage.jpg";
// カスタム画像サイズ 'thumbnail_blog' を指定して取得
$src_thumbnail = ($thumbnail && isset($thumbnail['sizes']['thumbnail_works']))
? $thumbnail['sizes']['thumbnail_works']
: $no_img;
// 抜粋
$text_limit = 100;
$post_cont = get_the_excerpt();
?>

<div class="box">
<ul><li><img src="<?php echo esc_url($src_thumbnail); ?>" class="w_100" alt=""></li></ul>
<dl>
<dt><?php the_title(); ?></dt>
<dd>
<?php
if(mb_strlen($post_cont) > $text_limit) {
$excerpt_cont = mb_substr($post_cont, 0, $text_limit);
echo esc_html($excerpt_cont) . '...';
} else {
echo esc_html($post_cont);
}
?>
</dd>
<dd class="more"><a href="<?php the_permalink(); ?>">詳細はこちら</a></dd>
</dl>
</div>
<?php endwhile; ?>
<?php else : ?>
<p>投稿がありません。</p>
<?php endif; ?>
</div>
<div class="wp-pagenavi">
<?php if(function_exists('wp_pagenavi')) { wp_pagenavi(array('query' => $works_query)); } ?>
</div>
</div>
<?php wp_reset_postdata(); ?>
</section>
</div>
<?php include("../_icd/foot.html"); ?>
</body>
</html>