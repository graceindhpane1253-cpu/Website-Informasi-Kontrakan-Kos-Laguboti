```php
<?php
/*
Template Name: Form Tambah Properti (Dospem Version)
*/

// Proteksi: Hanya user yang sudah login yang bisa melihat form ini
if ( !is_user_logged_in() ) {
    auth_redirect();
}

$status_msg = "";

// Cek apakah form sudah di-submit
if ( isset($_POST['submit_kos']) ) {

    // Sanitasi input agar aman dari hacker
    $judul   = sanitize_text_field($_POST['judul_kos']);
    $konten  = wp_kses_post($_POST['deskripsi_kos']);
    $harga   = sanitize_text_field($_POST['harga_kos']);
    $wa_link = esc_url_raw($_POST['wa_link']);
    $maps      = esc_url_raw($_POST['link_maps']);
    $fasilitas = sanitize_textarea_field($_POST['fasilitas']);
    $kategori  = sanitize_text_field($_POST['kategori_hunian']);
    $desa      = sanitize_text_field($_POST['desa_hunian']);

    // Data utama postingan
    $data_properti = array(
        'post_title'    => $judul,
        'post_content'  => '',
        'post_excerpt'  => $konten,
        'post_status'   => 'pending',
        'post_type'     => 'product',
        'post_author'   => get_current_user_id(),
    );

    // Masukkan ke database
    $product_id = wp_insert_post($data_properti);

    if ( $product_id ) {

        // Simpan harga ke metadata WooCommerce
        update_post_meta($product_id, '_regular_price', $harga);
        update_post_meta($product_id, '_price', $harga);
        update_post_meta($product_id, '_visibility', 'visible');
        update_post_meta($product_id, '_stock_status', 'instock');

        // Simpan data utama
        update_post_meta($product_id, 'link_maps', $maps);
        update_post_meta($product_id, 'fasilitas_hunian', $fasilitas);
        update_post_meta($product_id, 'kategori_hunian', $kategori);
        update_post_meta($product_id, 'desa_hunian', $desa);

        // SIMPAN LINK WHATSAPP
        update_post_meta($product_id, 'wa_link', $wa_link);
        // Upload foto
        if ( ! empty( $_FILES['foto_kos']['name'] ) ) {

            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');

            $attach_id = media_handle_upload('foto_kos', $product_id);

            if ( ! is_wp_error($attach_id) ) {
                set_post_thumbnail($product_id, $attach_id);
            }
        }

        $status_msg = "
        <div style='padding:15px; background:#d1e7dd; color:#0f5132; border-radius:8px; margin-bottom:20px;'>
            <strong>Berhasil!</strong> Properti Anda telah dikirim ke Admin untuk ditinjau sebelum dipublikasikan.
        </div>";
    }
}

get_header();
?>

<div class="content-area" style="background:#f8f9fa;padding:60px 0;">
    <div class="container" style="max-width:700px;margin:0 auto;background:#fff;padding:40px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,.05);">

        <header style="text-align:center;margin-bottom:30px;">
            <h2 style="font-weight:700;color:#333;">Daftarkan Hunian Baru</h2>
            <p style="color:#666;">
                Silakan isi formulir di bawah untuk menambahkan informasi kontrakan atau kos.
            </p>
        </header>

        <?php echo $status_msg; ?>

        <form method="post" enctype="multipart/form-data">

            <div style="margin-bottom:20px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Nama Kontrakan / Kos
                </label>

                <input
                    type="text"
                    name="judul_kos"
                    required
                    placeholder="Contoh: Kontrakan Kuning Asri"
                    style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;">
                        Harga (Rp / Bulan)
                    </label>

                    <input
                        type="number"
                        name="harga_kos"
                        required
                        placeholder="Contoh: 700000"
                        style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
                </div>

                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;">
                        Link WhatsApp
                    </label>

                    <input
                        type="url"
                        name="wa_link"
                        required
                        placeholder="https://wa.me/62812345678"
                        style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
                </div>

            </div>
            <div style="margin-bottom:20px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                Link Google Maps
                </label>

                <input
                    type="url"
                    name="link_maps"
                    required
                    placeholder="https://maps.app.goo.gl/..."
                    style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Deskripsi & Fasilitas
                </label>

                <textarea
                    name="deskripsi_kos"
                    rows="5"
                    required
                    placeholder="Jelaskan detail hunian..."
                    style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;"></textarea>
                    <div style="margin-top:20px;">
                        <label style="display:block;font-weight:600;margin-bottom:8px;">
                            Fasilitas
                        </label>

                        <textarea
                            name="fasilitas"
                            rows="4"
                            placeholder="Contoh: Air PAM, Listrik Token, WiFi"
                            style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;"></textarea>
            </div>
            <div style="margin-top:20px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Kategori Hunian
                </label>

                <select
                    name="kategori_hunian"
                    required
                    style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">

                    <option value="">Pilih Kategori</option>
                    <option value="Kontrakan">Kontrakan</option>
                    <option value="Kos">Kos</option>

                </select>
            </div>
            <div style="margin-top:20px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Desa
                </label>

                <select
                    name="desa_hunian"
                    required
                    style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">

                    <option value="">Pilih Desa</option>
                    <option value="Gasaribu">Gasaribu</option>
                    <option value="Lumban Bagasan">Lumban Bagasan</option>
                    <option value="Lumban Binanga">Lumban Binanga</option>
                    <option value="Ompu Raja Hutapea">Ompu Raja Hutapea</option>
                    <option value="Ompu Raja Hutapea Timur">Ompu Raja Hutapea Timur</option>
                    <option value="Pintu Bosi">Pintu Bosi</option>
                    <option value="Sibuea">Sibuea</option>
                    <option value="Sidulang">Sidulang</option>
                    <option value="Sitoluama">Sitoluama</option>
                    <option value="Ujung Tanduk">Ujung Tanduk</option>
                </select>
            </div>
            </div>

            <div style="margin-bottom:30px;">
                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Unggah Foto Utama
                </label>

                <input
                    type="file"
                    name="foto_kos"
                    accept="image/*"
                    style="width:100%;padding:10px;background:#fdfdfd;border:1px dashed #ccc;border-radius:8px;">
            </div>

            <button
                type="submit"
                name="submit_kos"
                style="width:100%;background:#2dce89;color:#fff;padding:15px;border:none;border-radius:8px;font-size:16px;font-weight:700;cursor:pointer;">

                KIRIM DATA

            </button>

        </form>

    </div>
</div>

<?php get_footer(); ?>
```
