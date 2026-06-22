<?php
/**
 * Blocksy functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Blocksy
 */

if (version_compare(PHP_VERSION, '5.7.0', '<')) {
	require get_template_directory() . '/inc/php-fallback.php';
	return;
}

require get_template_directory() . '/inc/init.php';
/* ===== TAMBAH PASSWORD DI HALAMAN REGISTER ===== */

add_action('register_form', function () {
?>
<p>
    <label for="password">Password<br/>
    <input type="password" name="password" id="password" class="input" size="25" /></label>
</p>

<p>
    <label for="confirm_password">Konfirmasi Password<br/>
    <input type="password" name="confirm_password" id="confirm_password" class="input" size="25" /></label>
</p>
<?php
});

add_filter('registration_errors', function ($errors, $sanitized_user_login, $user_email) {

    if (empty($_POST['password'])) {
        $errors->add('password_error', 'Password wajib diisi.');
    }

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors->add('password_error', 'Konfirmasi password tidak cocok.');
    }

    return $errors;

}, 10, 3);

add_action('user_register', function ($user_id) {

    if (!empty($_POST['password'])) {
        wp_set_password($_POST['password'], $user_id);
    }

});
add_filter('send_password_change_email', '__return_false');
add_filter('send_email_change_email', '__return_false');

remove_action('register_new_user', 'wp_send_new_user_notifications');
remove_action('edit_user_created_user', 'wp_send_new_user_notifications', 10);
add_action('woocommerce_single_product_summary', 'tampilkan_info_hunian', 30);

function tampilkan_info_hunian() {

    $desa      = get_post_meta(get_the_ID(), 'desa_hunian', true);
    $kategori  = get_post_meta(get_the_ID(), 'kategori_hunian', true);
    $fasilitas = get_post_meta(get_the_ID(), 'fasilitas_hunian', true);
    $maps      = get_post_meta(get_the_ID(), 'link_maps', true);
    $wa        = get_post_meta(get_the_ID(), 'wa_link', true);

    echo '<div style="margin-top:15px;">';

    if (!empty($desa)) {
        echo '<p><strong>Desa:</strong> ' . esc_html($desa) . '</p>';
    }

    if (!empty($kategori)) {
        echo '<p><strong>Kategori:</strong> ' . esc_html($kategori) . '</p>';
    }

    if (!empty($fasilitas)) {
        echo '<p><strong>Fasilitas:</strong><br>' . nl2br(esc_html($fasilitas)) . '</p>';
    }

    if (!empty($maps)) {
        echo '<p><a href="' . esc_url($maps) . '" target="_blank">📍 Lihat Lokasi di Maps</a></p>';
    }

    if (!empty($wa)) {
        echo '<p><a href="' . esc_url($wa) . '" target="_blank">💬 Hubungi via WhatsApp</a></p>';
    }

    echo '</div>';
}
/* =========================
   RATING
========================= */
add_action('woocommerce_single_product_summary', function() {

    if (function_exists('kk_star_ratings')) {

        echo '<div style="margin-top:20px;">';
        echo kk_star_ratings();
        echo '</div>';

    }

}, 50);


/* =========================
   VIEWS
========================= */
add_action('woocommerce_single_product_summary', 'tampilkan_post_views_hunian', 55);

function tampilkan_post_views_hunian() {

    if (function_exists('pvc_get_post_views')) {

        echo '<p><strong>Dilihat:</strong> '
             . pvc_get_post_views(get_the_ID())
             . ' kali</p>';

    }

}
add_shortcode('statistik_hunian', function() {

    $products = get_posts(array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    ));

    if (!$products) {
        return '<p>Belum ada data hunian.</p>';
    }

    $data = [];

    foreach ($products as $product) {

        $views = 0;

        if (function_exists('pvc_get_post_views')) {
            $views = pvc_get_post_views($product->ID);
        }

        $data[] = [
            'title' => $product->post_title,
            'views' => (int)$views
        ];
    }

    usort($data, function($a, $b) {
        return $b['views'] <=> $a['views'];
    });

    $output = '<table class="statistik-hunian">';
    $output .= '<tr>
        <th>Ranking</th>
        <th>Nama Hunian</th>
        <th>Jumlah View</th>
    </tr>';

    $rank = 1;

    foreach ($data as $item) {

        $output .= '<tr>
            <td class="statistik-ranking">'.$rank.'</td>
            <td class="statistik-nama">'.$item['title'].'</td>
            <td class="statistik-view">'.$item['views'].' kali</td>
        </tr>';

        $rank++;
    }

    $output .= '</table>';

    return $output;
});