<?php
//スラッシュを追加
function add_slash_uri_end($uri, $type) {
if ($type != 'single') {
$uri = trailingslashit($uri);
}
return $uri;
}
add_filter('user_trailingslashit', 'add_slash_uri_end', 10, 2);

// オリジナル画像サムネイルサイズの指定
add_theme_support('post-thumbnails');    // アイキャッチ画像を追加
add_image_size('thumbnail_sn' ,300,300,true );
add_image_size('thumbnail_s' ,200,false );
add_image_size('thumbnail_m' ,300,false );
add_image_size('thumbnail_l' ,600,false );
add_image_size('thumbnail_works' ,420,260,true );
add_image_size('topimage_works' ,820,false );


// 画像拡大
add_filter( 'image_send_to_editor', 'image_lity', 10 );
function image_lity( $html ){
    $html = preg_replace( '/a href=/', 'a data-lity href=', $html );
    return $html;
}

// カテゴリ順番保持
function new_excerpt_mblength($length) {
return 50;
}
add_filter('excerpt_mblength', 'new_excerpt_mblength');

function solecolor_wp_terms_checklist_args( $args, $post_id ){
   if ( $args['checked_ontop'] !== false ){
        $args['checked_ontop'] = false;
   }
   return $args;
}
add_filter('wp_terms_checklist_args', 'solecolor_wp_terms_checklist_args',10,2);

// ビジュアルエディタのフォント変更
add_editor_style('editor-style.css');
function custom_editor_settings( $initArray ){
$initArray['body_class'] = 'editor-area'; //オリジナルのクラスを設定する
return $initArray;
}
add_filter( 'tiny_mce_before_init', 'custom_editor_settings' );

/* エディタースタイルのキャッシュクリア */
function extend_tiny_mce_before_init($mce_init){
    $mce_init['cache_suffix']='v='.time();
    return $mce_init;    
}
add_filter('tiny_mce_before_init','extend_tiny_mce_before_init');

// サイドバー
if ( function_exists('register_sidebar') )

    register_sidebar();
	
// 上部マージンゼロ
add_filter( 'show_admin_bar', '__return_false' );

// バージョンアップ通知を非表示
function update_nag_hide() {
    remove_action( 'admin_notices', 'update_nag', 3 );
}
add_action( 'admin_init', 'update_nag_hide' );

// カスタム投稿の投稿一覧
function add_post_taxonomy_restrict_filter() {
    global $post_type;
    if ( 'report' == $post_type ) {
        ?>
        <select name="blog_cat">
            <option value="">カテゴリー指定なし</option>
            <?php
            $terms = get_terms('report_category');
            foreach ($terms as $term) { ?>
                <option value="<?php echo $term->slug; ?>"><?php echo $term->name; ?></option>
            <?php } ?>
        </select>
        <?php
    }
}
add_action( 'restrict_manage_posts', 'add_post_taxonomy_restrict_filter' );

// 勝手にwidthやheightが入らないように設定
    function tinymce_custom($settings) {
      $default_style = array(
        'border-collapse' => 'collapse'
      );
      $initArray['table_default_styles'] = json_encode($default_style);
      return $settings;
    }
    add_filter('tiny_mce_before_init', 'tinymce_custom', 0);
	
// ブロックエディタ用CSSの読み込み
add_action( 'after_setup_theme', function(){
	add_theme_support( 'editor-styles' );
	add_editor_style( '/common/css/editor-style.css' );
} );

//H1やH2タグを使えないようにする
function restrict_heading_levels( $args, $block_type ) {
    if ( 'core/heading' !== $block_type ) {
        return $args;
    }

    // H3〜H6 のみを許可
    $args['attributes']['levelOptions'] = array(
        'type'    => 'array',
        'default' => array( 3, 4, 5, 6 ),
    );

    // デフォルトの見出しレベルを H3 に設定
    $args['attributes']['level']['default'] = 3;

    return $args;
}
add_filter( 'register_block_type_args', 'restrict_heading_levels', 10, 2 );
?>