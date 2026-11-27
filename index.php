<?php
$errors = ['duplicate' => 'That Regno already exists.', 'save' => 'Could not save your changes.'];
$error = $errors[$_GET['error'] ?? ''] ?? '';
require __DIR__ . '/select.php';
function h($v) { return htmlspecialchars($v ?? '', ENT_QUOTES); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student enrollment</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head>
<body>

<header class="hero">
  <div>
    <h1>Student enrollment</h1>
  </div>
  <div class="counter">
    <div class="num"><?= count($students) ?></div>
    <div class="label">Students enrolled</div>
  </div>
</header>
<main class="layout">

  <section class="card">
    <h2><?= $edit ? 'Edit student' : 'New student' ?></h2>

    <?php if ($error): ?><div class="notice"><?= h($error) ?></div><?php endif; ?>

    <form method="post" action="<?= $edit ? 'update.php' : 'insert.php' ?>" autocomplete="off">

      <div class="field">
        <label for="regno">Regno</label>
        <input id="regno" name="regno" placeholder="e.g. 24RP05296" required
               value="<?= h($edit['regno'] ?? '') ?>" <?= $edit ? 'readonly' : '' ?>>
      </div>
      <div class="field">
        <label for="firstname">First Name</label>
        <input id="firstname" name="firstname" required value="<?= h($edit['firstname'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="lastname">Last Name</label>
        <input id="lastname" name="lastname" required value="<?= h($edit['lastname'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="location">Location</label>
        <input id="location" name="location" required value="<?= h($edit['location'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= h($edit['email'] ?? '') ?>">
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        <?php else: ?>
          <button type="reset" class="btn btn-ghost">Clear</button>
        <?php endif; ?>
      </div>
    </form>
  </section>
  <section class="card">
    <h2>Enrolled students</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Regno</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th>Location</th>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$students): ?>
            <tr><td colspan="6" class="empty">No students enrolled yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($students as $r): ?>
          <tr>
            <td><?= h($r['regno']) ?></td>
            <td><?= h($r['firstname']) ?></td>
            <td><?= h($r['lastname']) ?></td>
            <td><?= h($r['location']) ?></td>
            <td><?= h($r['email']) ?></td>
            <td>
              <div class="row-actions">
                <a class="link-btn edit" href="?edit=<?= urlencode($r['regno']) ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Delete this student?')">
                  <input type="hidden" name="regno" value="<?= h($r['regno']) ?>">
                  <button type="submit" class="link-btn danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
</body>
</html>