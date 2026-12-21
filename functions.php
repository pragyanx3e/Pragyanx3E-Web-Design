<?php
/**
 * PragyanX-3E theme functions
 */
if (!defined('ABSPATH')) exit;

define('PRAGYANX_VER', '1.4.1');

/* ---------------- Theme setup ---------------- */
function pragyanx_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>200,'width'=>200,'flex-height'=>true,'flex-width'=>true));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'pragyanx-3e'),
        'side'    => __('Side Navigation', 'pragyanx-3e'),
    ));
}
add_action('after_setup_theme', 'pragyanx_setup');

/* ---------------- Styles & scripts ---------------- */
function pragyanx_assets() {
    // Google Fonts
    wp_enqueue_style('pragyanx-fonts',
        'https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Rajdhani:wght@600;700&display=swap',
        array(), null);
    // theme.css holds the full design system
    wp_enqueue_style('pragyanx-theme', get_template_directory_uri() . '/theme.css', array(), PRAGYANX_VER);
    // style.css (theme header) loaded last
    wp_enqueue_style('pragyanx-style', get_stylesheet_uri(), array('pragyanx-theme'), PRAGYANX_VER);
    // Shared presentation refinements; file version avoids stale visual previews.
    wp_enqueue_style('pragyanx-premium', get_template_directory_uri() . '/assets/premium.css', array('pragyanx-style'), (string) filemtime(get_template_directory() . '/assets/premium.css'));
    // JS (navbar, side-nav, animations, counters, blog filter, form)
    wp_enqueue_script('pragyanx-site', get_template_directory_uri() . '/assets/site.js', array(), (string) filemtime(get_template_directory() . '/assets/site.js'), true);
    // expose asset base + home url to JS
    wp_localize_script('pragyanx-site', 'PRAGYANX', array(
        'assets' => get_template_directory_uri() . '/assets',
        'home'   => home_url('/'),
    ));
}
add_action('wp_enqueue_scripts', 'pragyanx_assets');

/* ---------------- Helper: asset URL ---------------- */
function pragyanx_asset($file) {
    return get_template_directory_uri() . '/assets/' . ltrim($file, '/');
}

/* ---------------- Auto-create pages on activation ---------------- */
function pragyanx_create_pages() {
    pragyanx_register_content();
    $pages = array(
        'home'    => array('title' => 'Home',            'tpl' => 'page-home.php'),
        'about'   => array('title' => 'About',           'tpl' => 'page-about.php'),
        'explore' => array('title' => 'Explore',         'tpl' => 'page-explore.php'),
        'evolve'  => array('title' => 'Evolve',          'tpl' => 'page-evolve.php'),
        'excel'   => array('title' => 'Excel',           'tpl' => 'page-excel.php'),
        'ai-lab'  => array('title' => 'AI Learning Lab', 'tpl' => 'page-ai-lab.php'),
        'resources'=>array('title' => 'Resources',       'tpl' => 'page-resources.php'),
        'forms'   => array('title' => 'Forms',           'tpl' => 'page-forms.php'),
        'blog'    => array('title' => 'Blog',            'tpl' => 'page-blog.php'),
        'contact' => array('title' => 'Contact',         'tpl' => 'page-contact.php'),
    );
    $ids = array();
    foreach ($pages as $slug => $info) {
        $existing = get_page_by_path($slug);
        if ($existing) { $ids[$slug] = $existing->ID; continue; }
        $id = wp_insert_post(array(
            'post_title'   => $info['title'],
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ));
        if ($id && !is_wp_error($id)) {
            update_post_meta($id, '_wp_page_template', $info['tpl']);
            $ids[$slug] = $id;
        }
    }
    // Home as front page
    if (!empty($ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['home']);
    }
    // Build primary menu
    pragyanx_build_menu($ids);
    pragyanx_seed_content();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'pragyanx_create_pages');

/* ---------------- Build primary menu ---------------- */
function pragyanx_build_menu($ids) {
    $menu_name = 'PragyanX Primary';
    $menu = wp_get_nav_menu_object($menu_name);
    if (!$menu) {
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu->term_id;
        // clear existing items to avoid duplicates
        $items = wp_get_nav_menu_items($menu_id);
        if ($items) foreach ($items as $it) { wp_delete_post($it->ID, true); }
    }
    $order = array('home','about','explore','evolve','excel','ai-lab','resources','forms');
    foreach ($order as $slug) {
        if (empty($ids[$slug])) continue;
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'     => get_the_title($ids[$slug]),
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $ids[$slug],
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ));
    }
    if (!empty($ids['blog'])) {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'     => 'Blog',
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $ids['blog'],
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ));
    }
    if (!empty($ids['contact'])) {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'     => 'Contact',
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $ids['contact'],
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ));
    }
    $locations = get_theme_mod('nav_menu_locations');
    if (!is_array($locations)) $locations = array();
    $locations['primary'] = $menu_id;
    $locations['side']    = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/* ---------------- Seed sample blog posts ---------------- */
function pragyanx_register_content() {
    register_post_type('px_article', array(
        'labels' => array('name'=>'3E Articles','singular_name'=>'Article','add_new_item'=>'Add Article','edit_item'=>'Edit Article'),
        'public'=>true, 'show_in_rest'=>true, 'menu_icon'=>'dashicons-welcome-write-blog',
        'supports'=>array('title','editor','excerpt','thumbnail','author'), 'rewrite'=>array('slug'=>'articles'),
    ));
    register_taxonomy('px_stream', 'px_article', array(
        'labels'=>array('name'=>'3E Streams','singular_name'=>'3E Stream'),
        'public'=>true, 'show_in_rest'=>true, 'hierarchical'=>true, 'rewrite'=>array('slug'=>'stream'),
    ));
    register_post_type('px_notice', array(
        'labels'=>array('name'=>'Notice Board','singular_name'=>'Notice','add_new_item'=>'Add Notice','edit_item'=>'Edit Notice'),
        'public'=>true, 'show_in_rest'=>true, 'menu_icon'=>'dashicons-megaphone',
        'supports'=>array('title','editor','excerpt','thumbnail','author'), 'rewrite'=>array('slug'=>'notices'),
    ));
}
add_action('init', 'pragyanx_register_content');

function pragyanx_seed_content() {
    if (get_option('pragyanx_content_seeded')) return;
    if (!post_type_exists('px_article')) pragyanx_register_content();
    $streams = array('explore'=>'Explore','evolve'=>'Evolve','excel'=>'Excel');
    foreach ($streams as $slug=>$name) {
        if (!term_exists($slug, 'px_stream')) wp_insert_term($name, 'px_stream', array('slug'=>$slug));
        $id = wp_insert_post(array(
            'post_title'=>$name . ' Learning Update',
            'post_content'=>'Add your latest ' . $name . ' program article here from the WordPress dashboard.',
            'post_excerpt'=>'Latest guidance and updates for the ' . $name . ' learning stream.',
            'post_status'=>'publish', 'post_type'=>'px_article',
        ));
        if ($id && !is_wp_error($id)) wp_set_object_terms($id, $slug, 'px_stream');
    }
    wp_insert_post(array(
        'post_title'=>'Welcome to the PragyanX-3E Notice Board',
        'post_content'=>'Publish organization news, announcements and advertisements here.',
        'post_excerpt'=>'Organization news, announcements and important updates.',
        'post_status'=>'publish', 'post_type'=>'px_notice',
    ));
    update_option('pragyanx_content_seeded', 1);
}

function pragyanx_admin_only_login($user) {
    if (is_wp_error($user) || !($user instanceof WP_User)) return $user;
    if (!in_array('administrator', (array) $user->roles, true)) {
        return new WP_Error('px_admin_only', __('Only administrators may sign in.', 'pragyanx-3e'));
    }
    return $user;
}
add_filter('wp_authenticate_user', 'pragyanx_admin_only_login', 20);

function pragyanx_2fa_notice() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="notice notice-warning"><p><strong>PragyanX security:</strong> Install and require a maintained WordPress TOTP/Google Authenticator plugin for administrator two-factor verification.</p></div>';
}
add_action('admin_notices', 'pragyanx_2fa_notice');

/* ---------------- Resource links ---------------- */
function pragyanx_resource_url($stream) {
    $defaults = array(
        'explore' => 'https://drive.google.com/drive/folders/12Bs2J5NZr5cUpayGgDydkURty5gBwDcd?usp=sharing',
        'evolve'  => 'https://drive.google.com/drive/folders/1KV5sJqPqMPitykOXSNLm5mCRR28FRceZ?usp=sharing',
        'excel'   => 'https://drive.google.com/drive/folders/1deyRSZJseXwvfoi1t-qWsnG-Mr7hf-y8?usp=sharing',
    );
    $fallback = isset($defaults[$stream]) ? $defaults[$stream] : 'https://drive.google.com/';
    $url = get_theme_mod('pragyanx_' . $stream . '_drive', $fallback);
    return $url ? $url : $fallback;
}

function pragyanx_customize_resources($customizer) {
    $customizer->add_section('pragyanx_resources', array(
        'title'=>__('Resource Drive Links', 'pragyanx-3e'),
        'description'=>__('Paste the shared Google Drive folder URL for each learning stream.', 'pragyanx-3e'),
        'priority'=>35,
    ));
    foreach (array('explore'=>'Explore','evolve'=>'Evolve','excel'=>'Excel') as $slug=>$label) {
        $setting = 'pragyanx_' . $slug . '_drive';
        $customizer->add_setting($setting, array(
            'default'=>pragyanx_resource_url($slug),
            'sanitize_callback'=>'esc_url_raw',
        ));
        $customizer->add_control($setting, array(
            'label'=>$label . ' Google Drive Folder',
            'section'=>'pragyanx_resources',
            'type'=>'url',
        ));
    }
}
add_action('customize_register', 'pragyanx_customize_resources');

/* ---------------- Contact form handler (admin-post) ---------------- */
function pragyanx_handle_contact() {
    $name  = isset($_POST['px_name'])  ? sanitize_text_field($_POST['px_name'])  : '';
    $phone = isset($_POST['px_phone']) ? sanitize_text_field($_POST['px_phone']) : '';
    $email = isset($_POST['px_email']) ? sanitize_email($_POST['px_email'])      : '';
    $prog  = isset($_POST['px_prog'])  ? sanitize_text_field($_POST['px_prog'])  : '';
    $msg   = isset($_POST['px_msg'])   ? sanitize_textarea_field($_POST['px_msg']): '';
    $trap  = isset($_POST['px_website']) ? sanitize_text_field($_POST['px_website']) : '';
    if (!wp_verify_nonce(isset($_POST['px_nonce']) ? $_POST['px_nonce'] : '', 'px_contact')) {
        wp_safe_redirect(add_query_arg('px', 'error', home_url('/contact/'))); exit;
    }
    if ($trap !== '') {
        wp_safe_redirect(add_query_arg('px', 'sent', home_url('/contact/'))); exit;
    }
    if ($name === '' || $phone === '' || ($email !== '' && !is_email($email))) {
        wp_safe_redirect(add_query_arg('px', 'error', home_url('/contact/'))); exit;
    }
    $to = get_option('admin_email');
    $subject = 'New enquiry from PragyanX-3E website';
    $body = "Name: $name\nPhone: $phone\nEmail: $email\nProgram: $prog\n\nMessage:\n$msg";
    $headers = $email !== '' ? array('Reply-To: ' . $email) : array();
    $sent = wp_mail($to, $subject, $body, $headers);
    wp_safe_redirect(add_query_arg('px', $sent ? 'sent' : 'error', home_url('/contact/'))); exit;
}
add_action('admin_post_nopriv_px_contact', 'pragyanx_handle_contact');
add_action('admin_post_px_contact', 'pragyanx_handle_contact');

/* ---------------- Apply structural theme upgrades ---------------- */
function pragyanx_upgrade_content() {
    if (get_option('pragyanx_content_version') === PRAGYANX_VER) return;
    pragyanx_create_pages();
    update_option('pragyanx_content_version', PRAGYANX_VER);
}
add_action('init', 'pragyanx_upgrade_content');
