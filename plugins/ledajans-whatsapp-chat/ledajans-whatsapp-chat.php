<?php
/**
 * Plugin Name: LEDAJANS WhatsApp Sohbet
 * Description: Sohbette yazılan mesajı +90 544 943 57 46 numarasına WhatsApp taslağı olarak açar. Sayfadaki WhatsApp bağlantılarını bu numaraya çevirir.
 * Version: 1.0.1
 * Author: LEDAJANS
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_footer', function () {
    if (is_admin()) {
        return;
    }
    $path = __DIR__ . '/snippet.html';
    if (!is_readable($path)) {
        return;
    }
    readfile($path);
}, 50);
