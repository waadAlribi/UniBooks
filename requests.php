<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $r = q("SELECT r.book_id FROM exchange_requests r JOIN books b USING(book_id)
                WHERE request_id=? AND status='Pending' AND availability='Available'", [post('id')])->fetch_assoc();
        if ($r && post('action') === 'accept') {
            q("UPDATE exchange_requests SET status=IF(request_id=?,'Accepted','Rejected') WHERE book_id=? AND status='Pending'", [post('id'), $r['book_id']]);
            q("UPDATE books SET availability='Exchanged' WHERE book_id=?", [$r['book_id']]);
        } elseif ($r) {
            q("UPDATE exchange_requests SET status='Rejected' WHERE request_id=?", [post('id')]);
        }
        go('requests.php');
    }
    $d = array_map('post', ['book_id','student_name','university_id','message']);
    $ok = q("SELECT 1 FROM books WHERE book_id=? AND availability='Available'", [$d[0]])->num_rows;
    if (!$ok || in_array('', $d, true)) $error = 'Choose an available book and fill in all fields.';
    else try {
        q('INSERT INTO exchange_requests (book_id,student_name,university_id,message) VALUES (?,?,?,?)', $d);
        go('requests.php');
    } catch (mysqli_sql_exception $x) {
        if ($x->getCode() !== 1062) throw $x;
        $error = 'You already requested this book.';
    }
}
top('Exchange Requests', 'Send a request and track its status.');
?>
<?php if ($error): ?><p class="error"><?= $error ?></p><?php endif ?>
<form method="post" class="card">
  <h3>New exchange request</h3>
  <label>Select book<select name="book_id" required><option value="">Choose available book</option>
  <?php foreach (q("SELECT book_id,title FROM books WHERE availability='Available'") as $b): ?>
    <option value="<?= $b['book_id'] ?>" <?= ($_GET['book'] ?? '') == $b['book_id'] ? 'selected' : '' ?>><?= e($b['title']) ?></option>
  <?php endforeach ?></select></label>
  <label>Student name<input name="student_name" required></label>
  <label>University ID<input name="university_id" required></label>
  <label>Message<input name="message" required></label>
  <button>Send Request</button>
</form>
<div class="card"><h3>Request history</h3><table>
<tr><th>Book<th>Requester<th>Message<th>Status<th>Actions</tr>
<?php foreach (q('SELECT r.*, b.title FROM exchange_requests r JOIN books b USING(book_id) ORDER BY request_id DESC') as $r): ?>
<tr><td><?= e($r['title']) ?><td><?= e($r['student_name']) ?><td><?= e($r['message']) ?><td><?= $r['status'] ?><td>
<?php if ($r['status'] === 'Pending'): ?><form method="post"><input type="hidden" name="id" value="<?= $r['request_id'] ?>">
<button name="action" value="accept">Accept</button> <button name="action" value="reject">Reject</button></form><?php endif ?></tr>
<?php endforeach ?>
</table></div></main></body></html>
