<?php
require_once __DIR__ . '/pass.php';

function db_connect() {
    global $host, $user, $password, $db_name;

    $link = mysqli_connect($host, $user, $password, $db_name);
    if (!$link) {
        die("Database Connection Failed: " . mysqli_connect_error());
    }
    mysqli_set_charset($link, 'utf8');

    return $link;
}

function db_has_column($link, $table, $column) {
    static $cache = [];
    $key = $table . '.' . $column;

    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $stmt = mysqli_prepare($link, "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
    mysqli_stmt_bind_param($stmt, 'ss', $table, $column);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $cache[$key] = ((int)$count) > 0;
    return $cache[$key];
}

function songs_status_public_sql($link, $alias = '') {
    if (!db_has_column($link, 'songs', 'status')) {
        return '';
    }

    $prefix = $alias !== '' ? $alias . '.' : '';
    return " AND ({$prefix}`status` = 'approved' OR {$prefix}`status` IS NULL OR {$prefix}`status` = '')";
}

function singers_status_public_sql($link, $alias = '') {
    if (!db_has_column($link, 'singers', 'status')) {
        return '';
    }

    $prefix = $alias !== '' ? $alias . '.' : '';
    return " AND ({$prefix}`status` = 'approved' OR {$prefix}`status` IS NULL OR {$prefix}`status` = '')";
}
?>
