<?php
/**
 * Fungsi Helper Umum
 * SIM-PTUN - Sistem Informasi Magang PTUN
 */

/**
 * Format tanggal ke format Indonesia
 * @param string $date Date string (YYYY-MM-DD)
 * @param bool $with_day Include day name
 * @return string Formatted date
 */
function format_tanggal($date, $with_day = false) {
    if (empty($date) || $date == '0000-00-00') {
        return '-';
    }
    
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $hari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month = $bulan[(int)date('n', $timestamp)];
    $year = date('Y', $timestamp);
    
    if ($with_day) {
        $day_name = $hari[date('l', $timestamp)];
        return "$day_name, $day $month $year";
    }
    
    return "$day $month $year";
}

/**
 * Format tanggal dan waktu
 * @param string $datetime Datetime string
 * @return string Formatted datetime
 */
function format_datetime($datetime) {
    if (empty($datetime) || $datetime == '0000-00-00 00:00:00') {
        return '-';
    }
    
    $date = date('Y-m-d', strtotime($datetime));
    $time = date('H:i', strtotime($datetime));
    
    return format_tanggal($date) . ' ' . $time . ' WIB';
}

/**
 * Format waktu (HH:MM)
 * @param string $time Time string
 * @return string Formatted time
 */
function format_time($time) {
    if (empty($time)) {
        return '-';
    }
    return date('H:i', strtotime($time)) . ' WIB';
}

/**
 * Hitung selisih hari
 * @param string $date1 Start date
 * @param string $date2 End date
 * @return int Days difference
 */
function hitung_hari($date1, $date2) {
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);
    $interval = $datetime1->diff($datetime2);
    return $interval->days;
}

/**
 * Format rupiah
 * @param int $angka Amount
 * @return string Formatted rupiah
 */
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Format number dengan separator
 * @param mixed $number Number
 * @param int $decimals Decimal places
 * @return string Formatted number
 */
function format_number($number, $decimals = 0) {
    return number_format($number, $decimals, ',', '.');
}

/**
 * Generate random string
 * @param int $length String length
 * @return string Random string
 */
function generate_random_string($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $string = '';
    
    for ($i = 0; $i < $length; $i++) {
        $string .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $string;
}

/**
 * Generate random number
 * @param int $length Number length
 * @return string Random number
 */
function generate_random_number($length = 6) {
    $characters = '0123456789';
    $number = '';
    
    for ($i = 0; $i < $length; $i++) {
        $number .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $number;
}

/**
 * Generate unique ID
 * @param string $prefix Prefix for ID
 * @return string Unique ID
 */
function generate_unique_id($prefix = '') {
    return $prefix . time() . rand(1000, 9999);
}

/**
 * Sanitize filename
 * @param string $filename Original filename
 * @return string Safe filename
 */
function sanitize_filename($filename) {
    // Remove special characters
    $filename = preg_replace("/[^a-zA-Z0-9._-]/", "", $filename);
    // Remove multiple dots
    $filename = preg_replace("/\.{2,}/", ".", $filename);
    return $filename;
}

/**
 * Get file extension
 * @param string $filename Filename
 * @return string File extension
 */
function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Format file size
 * @param int $bytes File size in bytes
 * @return string Formatted size
 */
function format_filesize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Redirect ke URL
 * @param string $url Target URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Get current URL
 * @return string Current URL
 */
function current_url() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    return $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Get base URL
 * @return string Base URL
 */
function base_url() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    return $protocol . "://" . $host . $path;
}

/**
 * Set flash message
 * @param string $type Message type (success, error, warning, info)
 * @param string $message Message text
 */
function set_flash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Get and clear flash message
 * @return array Flash message data
 */
function get_flash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML
 * @return string HTML for flash message
 */
function display_flash() {
    $flash = get_flash();
    if ($flash) {
        $alert_class = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $icon = [
            'success' => 'check-circle',
            'error' => 'x-circle',
            'warning' => 'alert-triangle',
            'info' => 'info'
        ];
        
        $class = $alert_class[$flash['type']] ?? 'alert-info';
        $icon_name = $icon[$flash['type']] ?? 'info';
        
        return '
        <div class="alert ' . $class . ' alert-dismissible fade show" role="alert">
            <i class="bi bi-' . $icon_name . ' me-2"></i>
            ' . htmlspecialchars($flash['message']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
    return '';
}

/**
 * Truncate text
 * @param string $text Text to truncate
 * @param int $length Maximum length
 * @param string $suffix Suffix for truncated text
 * @return string Truncated text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Create slug from string
 * @param string $text Text to slugify
 * @return string Slug
 */
function create_slug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Get status badge HTML
 * @param string $status Status text
 * @return string HTML badge
 */
function status_badge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning text-dark">Pending</span>',
        'approved' => '<span class="badge bg-success">Disetujui</span>',
        'rejected' => '<span class="badge bg-danger">Ditolak</span>',
        'active' => '<span class="badge bg-success">Aktif</span>',
        'inactive' => '<span class="badge bg-secondary">Tidak Aktif</span>',
        'completed' => '<span class="badge bg-primary">Selesai</span>',
        'hadir' => '<span class="badge bg-success">Hadir</span>',
        'izin' => '<span class="badge bg-warning">Izin</span>',
        'sakit' => '<span class="badge bg-info">Sakit</span>',
        'alpha' => '<span class="badge bg-danger">Alpha</span>',
    ];
    
    return $badges[strtolower($status)] ?? '<span class="badge bg-secondary">' . $status . '</span>';
}

/**
 * Pagination HTML
 * @param array $pagination Pagination data from db_paginate
 * @param string $url Base URL for pagination
 * @return string HTML pagination
 */
function pagination_html($pagination, $url) {
    if ($pagination['total_pages'] <= 1) {
        return '';
    }
    
    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($pagination['has_prev']) {
        $prev_page = $pagination['current_page'] - 1;
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $prev_page . '">Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    $start = max(1, $pagination['current_page'] - 2);
    $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
    
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $pagination['current_page']) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    // Next button
    if ($pagination['has_next']) {
        $next_page = $pagination['current_page'] + 1;
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $next_page . '">Next</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Debug variable (only in development)
 * @param mixed $var Variable to debug
 * @param bool $die Die after output
 */
function debug($var, $die = true) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
    if ($die) {
        die();
    }
}

/**
 * Check if request is AJAX
 * @return bool
 */
function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * JSON response
 * @param bool $success Success status
 * @param string $message Message
 * @param array $data Additional data
 */
function json_response($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}
?>