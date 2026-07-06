<?php
/*
Template Name: WORKS TOP TEMPLATE
*/
?>

<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$args = array(
'post_type'      => 'kaitori-jisseki', // カスタム投稿タイプ
'posts_per_page' => 6,       // 表示する件数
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
<?php wp_reset_postdata(); ?>