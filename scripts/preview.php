<?php
/**
 * PragyanX-3E — Launch Preview
 * Run from this directory with: php -S 127.0.0.1:8088
 * Then open: http://127.0.0.1:8088/scripts/preview.php
 */
define('ABSPATH', __DIR__);
$theme_dir = dirname(__DIR__);

$allowed_pages = array('home', 'about', 'explore', 'evolve', 'excel', 'ai-lab', 'resources', 'forms', 'blog', 'contact');
$preview_page = isset($_GET['page']) ? preg_replace('/[^a-z-]/', '', $_GET['page']) : (PHP_SAPI === 'cli' && isset($argv[1]) ? $argv[1] : 'home');
if (!in_array($preview_page, $allowed_pages, true)) {
    $preview_page = 'home';
}

function preview_url($path = '/') {
    $slug = trim($path, '/');
    return '/scripts/preview.php' . ($slug && $slug !== 'home' ? '?page=' . rawurlencode($slug) : '');
}

function language_attributes() { echo 'lang="en"'; }
function bloginfo($key) { if ($key === 'charset') echo 'UTF-8'; }
function wp_head() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="/theme.css?v=24">';
    echo '<link rel="stylesheet" href="/style.css?v=24">';
    echo '<link rel="stylesheet" href="/assets/premium.css?v=' . filemtime($GLOBALS['theme_dir'] . '/assets/premium.css') . '">';
}
function wp_footer() {
    echo '<script src="/assets/site.js?v=' . filemtime($GLOBALS['theme_dir'] . '/assets/site.js') . '"></' . 'script>';
}
function wp_body_open() {}
function body_class($class = '') { echo 'class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"'; }
function is_front_page() { global $preview_page; return $preview_page === 'home'; }
function is_home() { return false; }
function is_page() { return true; }
function is_singular($type = '') { return false; }
function is_category() { return false; }
function is_archive() { return false; }
function get_queried_object_id() { return 1; }
function get_post_field($field, $id = null) { global $preview_page; return $preview_page; }
function get_template_directory_uri() { return ''; }
function home_url($path = '/') { return preview_url($path); }
function admin_url($path = '') { return '#preview-contact-form'; }
function pragyanx_asset($file) { return get_template_directory_uri() . '/assets/' . ltrim($file, '/'); }
function pragyanx_resource_url($stream) {
    $defaults = array(
        'explore' => 'https://drive.google.com/drive/folders/12Bs2J5NZr5cUpayGgDydkURty5gBwDcd?usp=sharing',
        'evolve'  => 'https://drive.google.com/drive/folders/1KV5sJqPqMPitykOXSNLm5mCRR28FRceZ?usp=sharing',
        'excel'   => 'https://drive.google.com/drive/folders/1deyRSZJseXwvfoi1t-qWsnG-Mr7hf-y8?usp=sharing',
    );
    return isset($defaults[$stream]) ? $defaults[$stream] : 'https://drive.google.com/';
}
function esc_url($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function wp_kses_post($value) { return $value; }
function wp_unslash($value) { return $value; }
function sanitize_key($value) { return preg_replace('/[^a-z0-9_-]/', '', strtolower($value)); }
function get_theme_mod($name, $default = false) { return $default; }
function wp_nonce_field($action, $name) { echo '<input type="hidden" name="' . esc_attr($name) . '" value="preview">'; }
function locate_template($file) { global $theme_dir; return $theme_dir . '/' . ltrim($file, '/'); }
function get_header() { include locate_template('header.php'); }
function get_footer() { include locate_template('footer.php'); }

$page_file = $theme_dir . '/page-' . $preview_page . '.php';
if (file_exists($page_file)) {
    include $page_file;
} else {
    echo "Page not found: " . htmlspecialchars($page_file);
}
