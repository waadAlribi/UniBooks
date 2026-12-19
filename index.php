<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        q('DELETE FROM books WHERE book_id=?', [post('delete')]);
    } else {
        $d = array_map('post', ['title','subject','material_type','book_condition','owner_name','description']);
        if (!$d[0] || !$d[1] || !$d[4]) go('index.php');
        if (post('book_id')) {
            $d[] = post('book_id');
            q('UPDATE books SET title=?,subject=?,material_type=?,book_condition=?,owner_name=?,description=? WHERE book_id=?', $d);
        } else {
            q('INSERT INTO books (title,subject,material_type,book_condition,owner_name,description) VALUES (?,?,?,?,?,?)', $d);
        }
    }
    go('index.php');
}
$b = isset($_GET['edit']) ? q('SELECT * FROM books WHERE book_id=?', [$_GET['edit']])->fetch_assoc() : null;
top('Manage Books', 'Add and update books or study notes for exchange.');
?>
<form method="post" class="card">
  <h3><?= $b ? 'Edit listing' : 'Add a listing' ?></h3>
  <input type="hidden" name="book_id" value="<?= e($b['book_id'] ?? '') ?>">
  <label>Book title<input name="title" required value="<?= e($b['title'] ?? '') ?>"></label>
  <label>Course / Subject<input name="subject" required value="<?= e($b['subject'] ?? '') ?>"></label>
  <label>Material type<select name="material_type"><?php options(['Textbook','Study notes'], $b['material_type'] ?? '') ?></select></label>
  <label>Condition<select name="book_condition"><?php options(['New','Good','Fair'], $b['book_condition'] ?? '') ?></select></label>
  <label>Owner name<input name="owner_name" required value="<?= e($b['owner_name'] ?? '') ?>"></label>
  <label>Description<input name="description" value="<?= e($b['description'] ?? '') ?>"></label>
  <button><?= $b ? 'Save changes' : 'Add Listing' ?></button>
</form>
<div class="card"><h3>My book listings</h3><table>
<tr><th>Book title<th>Subject<th>Type<th>Condition<th>Actions</tr>
<?php foreach (q('SELECT * FROM books ORDER BY book_id DESC') as $r): ?>
<tr><td><?= e($r['title']) ?><td><?= e($r['subject']) ?><td><?= e($r['material_type']) ?><td><?= e($r['book_condition']) ?>
<td><a href="?edit=<?= $r['book_id'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Delete this listing?')"><button name="delete" value="<?= $r['book_id'] ?>">Delete</button></form></tr>
<?php endforeach ?>
</table></div></main></body></html>
