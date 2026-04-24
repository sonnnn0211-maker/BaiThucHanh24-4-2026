<?php
/*
Plugin Name: Student Manager
Description: Quản lý sinh viên
Version: 1.0
Author: Sơn
*/

if (!defined('ABSPATH')) exit;

function tao_sinh_vien() {
    register_post_type('sinh_vien', [
        'labels' => [
            'name' => 'Sinh viên',
            'singular_name' => 'Sinh viên'
        ],
        'public' => true,
        'menu_icon' => 'dashicons-id',
        'supports' => ['title', 'editor']
    ]);
}
add_action('init', 'tao_sinh_vien');

function them_meta_box() {
    add_meta_box(
        'thong_tin_sv',
        'Thông tin sinh viên',
        'hien_meta_box',
        'sinh_vien'
    );
}
add_action('add_meta_boxes', 'them_meta_box');

function hien_meta_box($post) {
    wp_nonce_field('luu_sv', 'sv_nonce');

    $mssv = get_post_meta($post->ID, 'mssv', true);
    $lop = get_post_meta($post->ID, 'lop', true);
    $ngaysinh = get_post_meta($post->ID, 'ngaysinh', true);
?>
MSSV: <input type="text" name="mssv" value="<?php echo $mssv; ?>"><br><br>

Lớp:
<select name="lop">
    <option value="CNTT">CNTT</option>
    <option value="Kinh tế">Kinh tế</option>
    <option value="Marketing">Marketing</option>
</select><br><br>

Ngày sinh:
<input type="date" name="ngaysinh" value="<?php echo $ngaysinh; ?>">
<?php
}
function luu_meta_box($post_id) {
    if (!isset($_POST['sv_nonce']) || !wp_verify_nonce($_POST['sv_nonce'], 'luu_sv'))
        return;

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return;

    if (isset($_POST['mssv']))
        update_post_meta($post_id, 'mssv', sanitize_text_field($_POST['mssv']));

    if (isset($_POST['lop']))
        update_post_meta($post_id, 'lop', sanitize_text_field($_POST['lop']));

    if (isset($_POST['ngaysinh']))
        update_post_meta($post_id, 'ngaysinh', sanitize_text_field($_POST['ngaysinh']));
}
add_action('save_post', 'luu_meta_box');

function hien_danh_sach_sv() {

    $query = new WP_Query([
        'post_type' => 'sinh_vien',
        'posts_per_page' => -1
    ]);

    $html = "<div class='sm-container'>
            <h2 class='sm-title'>Danh sách sinh viên</h2>
            <table class='sm-table'>
                <tr>
                    <th>STT</th>
                    <th>MSSV</th>
                    <th>Họ tên</th>
                    <th>Lớp</th>
                    <th>Ngày sinh</th>
                </tr>";

    $i = 1;

    while ($query->have_posts()) {
        $query->the_post();

        $mssv = get_post_meta(get_the_ID(), 'mssv', true);
        $lop = get_post_meta(get_the_ID(), 'lop', true);
        $ngaysinh = get_post_meta(get_the_ID(), 'ngaysinh', true);

        $html .= "<tr>
            <td>$i</td>
            <td>$mssv</td>
            <td>" . get_the_title() . "</td>
            <td>$lop</td>
            <td>$ngaysinh</td>
        </tr>";

        $i++;
    }

    wp_reset_postdata();

    $html .= "</table>";

    return $html;
}

add_shortcode('danh_sach_sinh_vien', 'hien_danh_sach_sv');

function sm_load_style() {
    wp_enqueue_style(
        'sm-style',
        plugin_dir_url(__FILE__) . 'assets/style.css'
    );
}
add_action('wp_enqueue_scripts', 'sm_load_style');