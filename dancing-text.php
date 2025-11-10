<?php
/**
 * Plugin Name: Dancing Text Plugin
 * Description: টেক্সট মজার animation এ নাচবে 💃🕺
 * Version: 1.0
 * Author: Your Name
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists('DANCING_TEXT_Plugin') ) :

class DANCING_TEXT_Plugin {

    public function __construct() {
        add_shortcode('dancing_text', array($this, 'render_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_css'));
    }

    public function enqueue_css() {
        wp_register_style('dancing-text-style', false);
        wp_enqueue_style('dancing-text-style');
        wp_add_inline_style('dancing-text-style', $this->get_css());
    }

    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'text' => 'Dancing Text 💃🕺'
        ), $atts, 'dancing_text');

        $text = esc_html($atts['text']);

        return '<div class="dancing-text">' . $text . '</div>';
    }

    private function get_css() {
        return "
        .dancing-text {
            display: inline-block;
            font-size: 24px;
            font-weight: bold;
            color: #ff69b4;
            animation: dance 2s infinite ease-in-out;
            user-select: none;
        }
        @keyframes dance {
            0%, 100% {
                transform: translateY(0) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-10px) rotate(5deg) scale(1.1);
            }
            50% {
                transform: translateY(0) rotate(0deg) scale(1);
            }
            75% {
                transform: translateY(-5px) rotate(-5deg) scale(1.05);
            }
        }
        ";
    }

}

new DANCING_TEXT_Plugin();
endif;
