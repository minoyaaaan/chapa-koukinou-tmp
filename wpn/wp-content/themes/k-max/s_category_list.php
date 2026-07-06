<?php
// 現在の固定ページのスラッグを取得
$current_post = get_post(get_the_ID());
$current_slug = $current_post ? $current_post->post_name : '';

if (!$current_slug) {
  echo '<p>スラッグが取得できません。</p>';
  return;
}

// 固定ページスラッグと同じスラッグのカテゴリーを取得
$parent_cat = get_category_by_slug($current_slug);

if (!$parent_cat) {
  echo '<p>スラッグに対応するカテゴリーが見つかりません（スラッグ：' . esc_html($current_slug) . '）。</p>';
  return;
}

// 子カテゴリー一覧取得
$child_categories = get_categories(array(
  'child_of'   => $parent_cat->term_id,
  'hide_empty' => false,
));

if (empty($child_categories)) {
  echo '<p>子カテゴリーが見つかりません。</p>';
  return;
}

foreach ($child_categories as $child_cat) {
  // 子カテゴリーに属する投稿を取得
  $query = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'category__in'   => array($child_cat->term_id),
  ));

  if ($query->have_posts()) {
    echo '<h4 id="' . esc_attr($child_cat->slug) . '">' . esc_html($child_cat->name) . '</h4>';
    echo '<ul>';

    while ($query->have_posts()) {
      $query->the_post();

      $content   = trim(strip_tags(get_the_content()));
      $title     = get_the_title();
      $permalink = get_permalink();

      if (!empty($content)) {
        echo '<li><a href="' . esc_url($permalink) . '">' . esc_html($title) . '</a></li>';
      } else {
        echo '<li>' . esc_html($title) . '</li>';
      }
    }

    echo '</ul>';
  }

  wp_reset_postdata();
}
?>
