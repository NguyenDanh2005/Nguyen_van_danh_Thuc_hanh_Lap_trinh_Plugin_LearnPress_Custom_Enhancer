<?php
/**
 * Plugin Name: LearnPress Custom Enhancer
 * Description: Custom plugin for LearnPress (NOT official addon)
 * Version: 1.0
 * Author: Student
 */

if (!in_array('learnpress/learnpress.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    return;
}

function lpce_notification_bar() {
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user();
        $message = "Chào {$current_user->display_name}, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
    } else {
        $message = "Đăng nhập để lưu tiến độ học tập!";
    }

    echo '<div class="lpce-notice-bar">' . esc_html($message) . '</div>';
}
add_action('wp_body_open', 'lpce_notification_bar');

function lpce_course_info_shortcode($atts) {
    $atts = shortcode_atts(array('id' => ''), $atts);
    $course_id = intval($atts['id']);
    if (!$course_id) return "Thiếu ID khóa học";

    if (!function_exists('learn_press_get_course')) return "LearnPress chưa cài!";

    $course = learn_press_get_course($course_id);
    if (!$course) return "Không tồn tại";

    $lessons = $course->count_items('lp_lesson');
    $duration = get_post_meta($course_id, '_lp_duration', true);

    $status = "Chưa đăng nhập";
    if (is_user_logged_in()) {
        $user = learn_press_get_current_user();
        $user_course = $user->get_course_data($course_id);

        if ($user_course) {
            if ($user_course->get_status() === 'finished') {
                $status = "Đã hoàn thành";
            } else {
                $status = "Đã đăng ký";
            }
        } else {
            $status = "Chưa đăng ký";
        }
    }

    return "<div>
        <p>Số bài học: $lessons</p>
        <p>Thời lượng: $duration</p>
        <p>Trạng thái: $status</p>
    </div>";
}
add_shortcode('lp_course_info', 'lpce_course_info_shortcode');

function lpce_enqueue_styles() {
    wp_enqueue_style('lpce-style', plugin_dir_url(__FILE__) . 'assets/style.css');
}
add_action('wp_enqueue_scripts', 'lpce_enqueue_styles');
