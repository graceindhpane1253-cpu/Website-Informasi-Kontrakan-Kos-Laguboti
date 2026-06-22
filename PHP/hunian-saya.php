<?php
/*
Template Name: Hunian Saya
*/

if ( !is_user_logged_in() ) {
    auth_redirect();
}

get_header();

$current_user_id = get_current_user_id();
if(isset($_POST['update_hunian'])){

    $post_id = intval($_POST['post_id']);

    $post = get_post($post_id);

    if($post && $post->post_author == $current_user_id){

        wp_update_post(array(
            'ID' => $post_id,
            'post_title' => sanitize_text_field($_POST['judul'])
        ));

        update_post_meta(
            $post_id,
            '_regular_price',
            sanitize_text_field($_POST['harga'])
        );

        update_post_meta(
            $post_id,
            '_price',
            sanitize_text_field($_POST['harga'])
        );
            update_post_meta(
                $post_id,
                'no_wa',
                sanitize_text_field($_POST['no_wa'])
        );

            update_post_meta(
                $post_id,
                'link_maps',
                esc_url_raw($_POST['link_maps'])
        );

            update_post_meta(
                $post_id,
                'fasilitas_hunian',
                sanitize_textarea_field($_POST['fasilitas'])
        );

            wp_update_post(array(
                'ID' => $post_id,
                'post_excerpt' => wp_kses_post($_POST['deskripsi'])
        ));

            $wa_clean = preg_replace('/[^0-9]/', '', $_POST['no_wa']);

            if(substr($wa_clean,0,2) == '08'){
                $wa_clean = '62' . substr($wa_clean,1);
        }

        update_post_meta(
            $post_id,
            'wa_link',
            'https://wa.me/' . $wa_clean
        );

        if(!empty($_FILES['foto_baru']['name'])){

            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');

            $attach_id = media_handle_upload(
                'foto_baru',
                $post_id
            );

            if(!is_wp_error($attach_id)){

            set_post_thumbnail(
                $post_id,
                $attach_id
            );
        }
    }

        echo "
        <div style='background:#d1e7dd;padding:15px;border-radius:10px;margin-bottom:20px;'>
            Data berhasil diperbarui.
        </div>";
    }
}
if(isset($_GET['hapus'])){

    $post_id = intval($_GET['hapus']);

    $post = get_post($post_id);

    if($post && $post->post_author == $current_user_id){

        wp_trash_post($post_id);

        echo "
        <div style='background:#d1e7dd;padding:15px;border-radius:10px;margin-bottom:20px;'>
            Hunian berhasil dihapus.
        </div>";
    }
}
if(isset($_GET['edit'])){

    $edit_id = intval($_GET['edit']);

    $post = get_post($edit_id);

    if($post && $post->post_author == $current_user_id){

?>

<div style="background:#fff;padding:20px;border-radius:10px;margin-bottom:30px;">

    <h3>Edit Hunian</h3>

    <form method="post" enctype="multipart/form-data">

        <input type="hidden"
               name="post_id"
               value="<?php echo $edit_id; ?>">

        <label>Nama Hunian</label>

        <input type="text"
               name="judul"
               value="<?php echo esc_attr($post->post_title); ?>"
               style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;">

        <label>Harga</label>

        <input type="number"
                name="harga"
                value="<?php echo esc_attr(get_post_meta($edit_id,'_price',true)); ?>"
                style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;">

        <label>Nomor WhatsApp</label>

        <input type="text"
                name="no_wa"
                value="<?php echo esc_attr(get_post_meta($edit_id,'no_wa',true)); ?>"
                style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;">


        <label>Link Google Maps</label>

        <input type="url"
                name="link_maps"
                value="<?php echo esc_attr(get_post_meta($edit_id,'link_maps',true)); ?>"
                style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;">


        <label>Deskripsi</label>

        <textarea
                name="deskripsi"
                rows="5"
                style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;"><?php echo esc_textarea($post->post_excerpt); ?></textarea>


        <label>Fasilitas</label>

        <textarea
                name="fasilitas"
                rows="4"
                style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;"><?php echo esc_textarea(get_post_meta($edit_id,'fasilitas_hunian',true)); ?></textarea>  
                
        <label>Foto Saat Ini</label>
        <br><br>

        <?php
        if(has_post_thumbnail($edit_id)){
            echo get_the_post_thumbnail($edit_id,'medium');
        }
        ?>

        <br><br>

        <label>Ganti Foto</label>

        <input
            type="file"
            name="foto_baru"
            accept="image/*"
            style="width:100%;padding:10px;margin-top:10px;margin-bottom:20px;">        

        <button type="submit"
                name="update_hunian"
                style="
                background:#198754;
                color:white;
                border:none;
                padding:12px 20px;
                border-radius:6px;
                cursor:pointer;
                ">
            Simpan Perubahan
        </button>

    </form>

</div>

<?php
    }
}
$args = array(
    'post_type'      => 'product',
    'post_status'    => array('pending', 'publish'),
    'author'         => $current_user_id,
    'posts_per_page' => -1
);

$hunian = new WP_Query($args);
?>

<div class="content-area" style="background:#f8f9fa;padding:60px 0;">
    <div class="container" style="max-width:900px;margin:auto;">

        <h2 style="text-align:center;margin-bottom:30px;">
            Hunian Saya
        </h2>

        <?php if($hunian->have_posts()) : ?>

            <?php while($hunian->have_posts()) : $hunian->the_post(); ?>

                <div style="
                    background:#fff;
                    padding:20px;
                    border-radius:12px;
                    margin-bottom:20px;
                    box-shadow:0 5px 15px rgba(0,0,0,.05);
                ">

                    <h3><?php the_title(); ?></h3>

                    <p>
                        Status :
                        <strong>
                            <?php echo ucfirst(get_post_status()); ?>
                        </strong>
                    </p>

                    <?php if(has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php endif; ?>

                    <div style="margin-top:15px;">

                        <a href="<?php the_permalink(); ?>"
                            style="
                            display:inline-block;
                            background:#198754;
                            color:#fff;
                            padding:10px 15px;
                            border-radius:6px;
                            text-decoration:none;
                            ">
                            Lihat Hunian
                        </a>

                        <a href="?edit=<?php echo get_the_ID(); ?>"
                            style="
                            display:inline-block;
                            background:#ffc107;
                            color:#000;
                            padding:10px 15px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-left:10px;
                            ">
                            Edit
                        </a>

                        <a href="?hapus=<?php echo get_the_ID(); ?>"
                            onclick="return confirm('Yakin ingin menghapus hunian ini?')"
                            style="
                            display:inline-block;
                            background:#dc3545;
                            color:#fff;
                            padding:10px 15px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-left:10px;
                            ">
                            Hapus
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>

            <div style="
                background:#fff;
                padding:20px;
                border-radius:10px;
                text-align:center;
            ">
                Anda belum memiliki hunian.
            </div>

        <?php endif; ?>

    </div>
</div>
<?php if ( is_user_logged_in() ) : ?>

<div style="margin-top:20px;text-align:center;">
    <a href="<?php echo wp_logout_url(home_url()); ?>"
       style="display:inline-block;padding:10px 20px;background:#dc3545;color:#fff;text-decoration:none;border-radius:8px;">
       Logout
    </a>
</div>

<?php endif; ?>
<?php get_footer(); ?>