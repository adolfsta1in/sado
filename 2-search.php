<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=UTF-8');

$search = isset($_POST['search']) ? trim((string)$_POST['search']) : '';
if ($search === '' || text_search_length($search) < 3) {
    echo '[]';
    exit;
}

$search = text_search_substr($search, 0, 100);
$pattern = '%' . $search . '%';
$link = db_connect();
$songStatusSql = songs_status_public_sql($link, 'songs');
$singerStatusSql = singers_status_public_sql($link, 'singers');

$query = "(SELECT songs.abbr, songs.name, 'a_song' AS result_table
           FROM songs
           INNER JOIN singers ON singers.id = songs.id_singers
           WHERE (songs.name LIKE ? OR songs.tj_chords LIKE ?) $songStatusSql $singerStatusSql)
          UNION
          (SELECT singers.abbr, singers.name, 'a_singer' AS result_table
           FROM singers
           WHERE singers.name LIKE ? $singerStatusSql)
          LIMIT 30";

$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, 'sss', $pattern, $pattern, $pattern);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $abbr, $name, $resultTable);

$results = [];
while (mysqli_stmt_fetch($stmt)) {
    $results[] = [
        'abbr' => $abbr,
        'name' => $name,
        'table' => $resultTable,
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($link);

echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

function text_search_length($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function text_search_substr($value, $start, $length) {
    return function_exists('mb_substr') ? mb_substr($value, $start, $length, 'UTF-8') : substr($value, $start, $length);
}
?>
