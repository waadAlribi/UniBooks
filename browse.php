<?php
require 'config.php';
$s = trim($_GET['s'] ?? '');
$t = $_GET['type'] ?? '';
$rows = q("SELECT * FROM books WHERE availability='Available' AND (title LIKE ? OR subject LIKE ?) AND (?='' OR material_type=?)",
    ["%$s%", "%$s%", $t, $t]);
top('Browse Books', 'Find textbooks and study notes shared by other students.');
?>
<form class="card">
  <h3>Search listings</h3>
  <label>Search<input name="s" placeholder="Search by title or subject" value="<?= e($s) ?>"></label>
  <label>Material type<select name="type"><option value="">All materials</option><?php options(['Textbook','Study notes'], $t) ?></select></label>
  <button>Search</button>
</form>
<div class="card"><h3>Available books</h3>
<?php if (!$rows->num_rows): ?><p>No books found.</p><?php endif ?>
<?php foreach ($rows as $r): ?>
<p><b><?= e($r['title']) ?></b> (<?= e($r['subject']) ?>)<br>
<?= e($r['material_type']) ?>, <?= e($r['book_condition']) ?>. Owner: <?= e($r['owner_name']) ?><br>
<?= e($r['description']) ?><br><a href="requests.php?book=<?= $r['book_id'] ?>">Request this book</a></p>
<?php endforeach ?>
</div></main></body></html>
