<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'database';

function databaseIdentifier(string $identifier): string {
    return '`' . str_replace('`', '``', $identifier) . '`';
}

$tables = [];
$tableRows = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
foreach ($tableRows as $tableName) {
    $countStmt = $pdo->query('SELECT COUNT(*) FROM ' . databaseIdentifier($tableName));
    $tables[$tableName] = (int)$countStmt->fetchColumn();
}
ksort($tables);

$success = '';
$error = '';
$primaryKey = '';
$selectedTable = (string)($_GET['table'] ?? $_POST['table'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_record'])) {
  $deleteTable = (string)($_POST['table'] ?? '');
  $deleteId = trim((string)($_POST['record_id'] ?? ''));

  if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $error = 'The delete request could not be verified. Please try again.';
  } elseif (!array_key_exists($deleteTable, $tables) || $deleteId === '') {
    $error = 'Invalid table or record selected.';
  } else {
    $deleteColumns = $pdo->query('SHOW COLUMNS FROM ' . databaseIdentifier($deleteTable))->fetchAll();
    foreach ($deleteColumns as $column) {
      if ($column['Key'] === 'PRI') {
        $primaryKey = $column['Field'];
        break;
      }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
      $userId = (int)($_POST['user_id'] ?? 0);
      $newPassword = (string)($_POST['new_password'] ?? '');
      $confirmPassword = (string)($_POST['confirm_password'] ?? '');

      if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'The password update request could not be verified. Please try again.';
      } elseif ($userId < 1 || $newPassword === '' || $newPassword !== $confirmPassword) {
        $error = 'Please enter matching passwords.';
      } elseif (strlen($newPassword) < 8) {
        $error = 'Password must be at least 8 characters long.';
      } else {
        $userCheck = $pdo->prepare('SELECT id FROM users WHERE id = ?');
        $userCheck->execute([$userId]);
        if (!$userCheck->fetch()) {
          $error = 'User was not found.';
        } else {
          $passwordStmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
          $passwordStmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
          $success = 'User password updated successfully.';
        }
      }
    }

    if ($primaryKey === '') {
      $error = 'This table does not have a supported primary key.';
    } else {
      try {
        $deleteStmt = $pdo->prepare(
          'DELETE FROM ' . databaseIdentifier($deleteTable) .
          ' WHERE ' . databaseIdentifier($primaryKey) . ' = ?'
        );
        $deleteStmt->execute([$deleteId]);
        $success = $deleteStmt->rowCount() > 0 ? 'Record deleted successfully.' : 'Record was not found.';
        if ($deleteStmt->rowCount() > 0) {
          $tables[$deleteTable]--;
        }
      } catch (PDOException $exception) {
        $error = 'This record cannot be deleted because other records depend on it.';
      }
    }
  }
}

if (!array_key_exists($selectedTable, $tables)) {
    $selectedTable = array_key_first($tables) ?: '';
}

$columns = [];
$records = [];
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$totalRows = $selectedTable !== '' ? $tables[$selectedTable] : 0;
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page = min($page, $totalPages);

if ($selectedTable !== '') {
    $columnRows = $pdo->query('SHOW COLUMNS FROM ' . databaseIdentifier($selectedTable))->fetchAll();
    foreach ($columnRows as $column) {
    if ($column['Key'] === 'PRI') {
      $primaryKey = $column['Field'];
    }
        if ($selectedTable === 'users' && $column['Field'] === 'password') {
            continue;
        }
        $columns[] = $column['Field'];
    }

    $orderColumn = $columns[0] ?? null;
    $orderSql = $orderColumn ? ' ORDER BY ' . databaseIdentifier($orderColumn) . ' DESC' : '';
    $offset = ($page - 1) * $perPage;
    $records = $pdo->query(
        'SELECT ' . implode(', ', array_map('databaseIdentifier', $columns)) .
        ' FROM ' . databaseIdentifier($selectedTable) . $orderSql .
        ' LIMIT ' . $perPage . ' OFFSET ' . $offset
    )->fetchAll();
}

function databaseCellValue($value): string {
    if ($value === null) {
        return '<span style="color:var(--text-muted);">NULL</span>';
    }
    $text = (string)$value;
    if (strlen($text) > 180) {
        $text = substr($text, 0, 180) . '...';
    }
    return nl2br(e($text));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Database Records | AVANTHI INSTITUTE OF ENGINEERING &amp; TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.database-layout{display:grid;grid-template-columns:260px minmax(0,1fr);gap:20px;align-items:start}.database-table-list{display:flex;flex-direction:column;gap:6px}.database-table-link{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid #e7eaf3;background:#fff;color:var(--dark);font-size:13px}.database-table-link:hover,.database-table-link.active{border-color:var(--primary);color:var(--primary)}.database-table-link .badge{font-size:11px;padding:3px 7px}.database-records{overflow-x:auto}.database-records table{min-width:760px}.database-records td{max-width:280px;vertical-align:top;word-break:break-word;font-size:12px}.database-records th{white-space:nowrap}.database-pagination{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:16px}.database-pagination a{padding:7px 12px;border:1px solid var(--primary);color:var(--primary);font-size:13px}.database-pagination a:hover{background:var(--primary);color:#fff}@media(max-width:900px){.database-layout{grid-template-columns:1fr}.database-table-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){.database-table-list{grid-template-columns:1fr}.database-pagination{align-items:stretch;flex-direction:column}}
</style>
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <h1><i class="fa-solid fa-database"></i> Database Records</h1>
        <p>Inspect the live records stored in every application table.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="database-layout">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-table-list"></i> Tables</h3></div>
        <div class="database-table-list">
          <?php foreach ($tables as $tableName => $count): ?>
            <a class="database-table-link <?= $selectedTable === $tableName ? 'active' : '' ?>" href="?table=<?= urlencode($tableName) ?>">
              <span><?= e($tableName) ?></span><span class="badge badge-info"><?= $count ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header">
          <h3><i class="fa-solid fa-table"></i> <?= e($selectedTable ?: 'No tables found') ?></h3>
          <?php if ($selectedTable): ?><span style="font-size:13px;color:var(--text-muted);"> <?= $totalRows ?> total records</span><?php endif; ?>
        </div>
        <?php if ($records): ?>
          <div class="database-records">
            <table>
              <thead><tr><?php foreach ($columns as $column): ?><th><?= e($column) ?></th><?php endforeach; ?><th>Actions</th></tr></thead>
              <tbody>
              <?php foreach ($records as $record): ?>
                <tr>
                  <?php foreach ($columns as $column): ?><td><?= databaseCellValue($record[$column]) ?></td><?php endforeach; ?>
                  <td>
                    <?php if ($primaryKey !== '' && isset($record[$primaryKey])): ?>
                      <?php if ($selectedTable === 'users'): ?>
                        <button type="button" class="btn btn-sm btn-outline" data-modal-target="#passwordModal<?= (int)$record[$primaryKey] ?>" title="Update password"><i class="fa-solid fa-key"></i></button>
                      <?php endif; ?>
                      <form method="POST" onsubmit="return confirm('Delete this record permanently?');">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <input type="hidden" name="table" value="<?= e($selectedTable) ?>">
                        <input type="hidden" name="record_id" value="<?= e((string)$record[$primaryKey]) ?>">
                        <button type="submit" name="delete_record" class="btn btn-sm btn-danger" title="Delete record"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    <?php else: ?>
                      <span style="color:var(--text-muted);">Unavailable</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="database-pagination">
            <span style="font-size:13px;color:var(--text-muted);">Page <?= $page ?> of <?= $totalPages ?></span>
            <div style="display:flex;gap:8px;">
              <?php if ($page > 1): ?><a href="?table=<?= urlencode($selectedTable) ?>&amp;page=<?= $page - 1 ?>">Previous</a><?php endif; ?>
              <?php if ($page < $totalPages): ?><a href="?table=<?= urlencode($selectedTable) ?>&amp;page=<?= $page + 1 ?>">Next</a><?php endif; ?>
            </div>
          </div>
        <?php elseif ($selectedTable): ?>
          <div class="empty-state"><i class="fa-solid fa-inbox"></i><p>This table has no records yet.</p></div>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-database"></i><p>No database tables were found.</p></div>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($selectedTable === 'users'): ?>
      <?php foreach ($records as $record): ?>
        <div class="modal-overlay" id="passwordModal<?= (int)$record[$primaryKey] ?>">
          <div class="modal-box" style="max-width:460px;">
            <span class="modal-close" data-modal-close>&times;</span>
            <h3><i class="fa-solid fa-key"></i> Update User Password</h3>
            <p style="color:var(--text-muted);margin-bottom:16px;"><?= e($record['full_name'] ?? 'User') ?> (<?= e($record['email'] ?? '') ?>)</p>
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="table" value="users">
              <input type="hidden" name="user_id" value="<?= (int)$record[$primaryKey] ?>">
              <div class="form-group"><label>New Password</label><input type="password" name="new_password" minlength="8" required></div>
              <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" minlength="8" required></div>
              <button type="submit" name="update_password" class="btn btn-primary btn-block"><i class="fa-solid fa-key"></i> Update Password</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
