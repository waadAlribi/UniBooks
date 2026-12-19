<?php
$db = new mysqli('localhost', 'root', '', 'unibooks');
$db->set_charset('utf8mb4');

function q($sql, $params = []) {
    global $db;
    $s = $db->prepare($sql);
    $s->execute($params);
    return $s->get_result();
}
function e($v) { return htmlspecialchars($v ?? ''); }
function post($k) { return trim($_POST[$k] ?? ''); }
function go($page) { header("Location: $page"); exit; }
function options($list, $selected = '') {
    foreach ($list as $o) echo '<option' . ($o === $selected ? ' selected' : '') . ">$o</option>";
}
function top($title, $intro) { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?> | UniBooks</title><link rel="stylesheet" href="style.css"></head><body>
<nav><h2>UniBooks</h2><small>Campus book exchange</small>
<a href="index.php">Manage Books</a><a href="browse.php">Browse Books</a><a href="requests.php">Exchange Requests</a></nav>
<main><h1><?= $title ?></h1><p><?= $intro ?></p>
<?php }
