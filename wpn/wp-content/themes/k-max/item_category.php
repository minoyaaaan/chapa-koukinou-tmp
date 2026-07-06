<?php
/*
Template Name: ITEM CATEGORY TEMPLATE
*/
?>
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
$page_title = get_the_title(); 
?>

<body id="p_item">
<?php include("../_icd/head.html"); ?>
<div class="h2_wrap">
<?php
$parent_id = wp_get_post_parent_id(get_the_ID());
$parent_title = '';
$parent_slug = '';
if ($parent_id) {
    $parent_post = get_post($parent_id);
    if ($parent_post) {
        $parent_title = get_the_title($parent_id);
        $parent_slug  = $parent_post->post_name;
    }
}
if ($parent_title) {
    echo '<h2 class="title">' . esc_html($parent_title) . '</h2>';
}
?>
</div>
<div id="rootlist">
<p><a href="/">トップページ</a><span>&gt;</span><a href="/<?php echo esc_attr( $parent_slug ); ?>"><?php echo esc_html( $parent_title ); ?></a><span>&gt;</span><?php the_title(); ?></p>
</div>
<div id="contents">
<h2 class="category">
<span><img src="../../item/image/category/<?php echo $slug; ?>.svg" alt=""></span>
<?php the_title(); ?>
</h2>
<section id="s_category">
<div class="cbox_s">
<?php include("s_category_list.php"); ?>
</div>
</section>
<section id="point">
<h3 class="wine">
<span><img src="../../item/image/item_point_robot.png" class="w_100" alt=""></span>
<?php
// タイトルの末尾が「など」で終わっていたら削除
if (str_ends_with($page_title, 'など')) {
$page_title = mb_substr($page_title, 0, -mb_strlen('など'));
}
// 「の買取ポイント」を追加して出力
echo esc_html(trim($page_title) . 'の買取ポイント');
?>
</h3>
<div id="post" class="cbox_ss">
<?php
if (have_posts()) : while (have_posts()) : the_post();
the_content();
endwhile; endif;
?>
</div>
</section>
<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

// 現在の固定ページのスラッグを取得
$current_slug = get_post_field('post_name', get_post());

$args = array(
'post_type'      => 'kaitori-jisseki',
'posts_per_page' => 6,
'orderby'        => 'date',
'order'          => 'DESC',
'paged'          => $paged,
'tax_query'      => array(
array(
'taxonomy' => 'category-w',
'field'    => 'slug',
'terms'    => $current_slug,
)
)
);

$works_query = new WP_Query($args);

if ($works_query->have_posts()) : ?>
<section id="works">
<h3 class="wine"><span><img src="../../item/image/item_bord_robot.png" class="w_100" alt=""></span>買取実績</h3>
<div class="wrap">
<div class="flex">
<?php while ($works_query->have_posts()) : $works_query->the_post();
$thumbnail = get_field('thumbnail');
$no_img = "/image/common/noimage.jpg";
$src_thumbnail = ($thumbnail && isset($thumbnail['sizes']['thumbnail_works']))
? $thumbnail['sizes']['thumbnail_works']
: $no_img;
$text_limit = 100;
$post_cont = get_the_excerpt();
?>
<div class="box">
<ul><li><img src="<?php echo esc_url($src_thumbnail); ?>" class="w_100" alt=""></li></ul>
<dl>
<dt><?php the_title(); ?></dt>
<dd class="more"><a href="<?php the_permalink(); ?>">詳細はこちら</a></dd>
</dl>
</div>
<?php endwhile; ?>
</div>
<ul class="button"><li><a href="/kaitori-jisseki/">すべての買取り実績の一覧</a></li></ul>
</div>
</section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>

</div>
<?php include("../_icd/foot.html"); ?>
<?php wp_footer(); ?>
</body>
</html>