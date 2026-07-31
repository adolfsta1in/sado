<?php
// (1) DATABASE CONFIG
// ! CHANGE THESE TO YOUR OWN !
define('DB_HOST', 'localhost');
define('DB_NAME', 'u356741213_sadoitor');
// define('DB_NAME', 'id13107726_sadoitor');
define('DB_CHARSET', 'utf8');
// define('DB_USER', 'root');
// define('DB_PASSWORD', '');
define('DB_USER', 'u356741213_sadoitor');
define('DB_PASSWORD', 'sadoitorDB_4dmin');
// define('DB_USER', 'id13107726_user');
// define('DB_PASSWORD', 'N)V$Dr]r15ExiUr)');

// (2) CONNECT TO DATABASE
try {
  $pdo = new PDO(
    "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET . ";dbname=" . DB_NAME,
    DB_USER, DB_PASSWORD, [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false ]
  );
} catch (Exception $ex) {
  die($ex->getMessage());
}

// (3) SEARCH
$query = "(SELECT abbr, name, 'a_song' as 'table' FROM songs WHERE name LIKE ? OR tj_chords LIKE ?)
UNION
(SELECT abbr, name, 'a_singer' as 'table' FROM singers WHERE name LIKE ?)";
$stmt = $pdo->prepare($query);
$stmt->execute(["%" . $_POST['search'] . "%", "%" . $_POST['search'] . "%", "%" . $_POST['search'] . "%"]);
$results = $stmt->fetchAll();
if (isset($_POST['ajax'])) { echo json_encode($results); }