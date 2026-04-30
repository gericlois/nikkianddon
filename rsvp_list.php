<?php
session_start();

define('ADMIN_PASSWORD', 'nikkianddon2026');

if (!isset($_SESSION['rsvp_admin'])) {
    header('Location: rsvp_admin.php');
    exit;
}

// Handle delete
if (isset($_POST['delete_id'])) {
    $file = __DIR__ . '/data/rsvp.json';
    if (file_exists($file)) {
        $entries = json_decode(file_get_contents($file), true) ?: [];
        $entries = array_filter($entries, function($e) {
            return $e['id'] !== $_POST['delete_id'];
        });
        file_put_contents($file, json_encode(array_values($entries), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    header('Location: rsvp_list.php');
    exit;
}

// Load RSVPs
$entries = [];
$file = __DIR__ . '/data/rsvp.json';
if (file_exists($file)) {
    $entries = json_decode(file_get_contents($file), true) ?: [];
}
// Newest first
$entries = array_reverse($entries);

// Filter
$filter = $_GET['filter'] ?? 'all';
$searchQuery = trim($_GET['q'] ?? '');

$filtered = $entries;

if ($filter === 'accept') {
    $filtered = array_filter($filtered, fn($e) => $e['attendance'] === 'accept');
} elseif ($filter === 'decline') {
    $filtered = array_filter($filtered, fn($e) => $e['attendance'] === 'decline');
}

if ($searchQuery !== '') {
    $filtered = array_filter($filtered, function($e) use ($searchQuery) {
        $q = strtolower($searchQuery);
        return str_contains(strtolower($e['name']), $q)
            || str_contains(strtolower($e['email']), $q)
            || str_contains(strtolower($e['message']), $q);
    });
}

$filtered = array_values($filtered);

// Export CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rsvp_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Name', 'Email', 'Attendance', 'Message', 'Submitted']);
    foreach ($filtered as $e) {
        fputcsv($out, [$e['name'], $e['email'], $e['attendance'], $e['message'], $e['submitted_at']]);
    }
    fclose($out);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RSVP List | Nikki & Don</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Lora:ital,wght@0,400;1,400&family=Pinyon+Script&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --sage: #B8D4C8;
    --sage-dark: #8FBAA8;
    --gold: #D4A9B0;
    --gold-dark: #C48E96;
    --ivory: #FFF9F7;
    --ivory-warm: #FFF0ED;
    --text-dark: #4A3848;
    --text-medium: #7A6878;
    --text-light: #A89AAA;
  }

  body {
    font-family: 'Lora', serif;
    background: linear-gradient(135deg, var(--ivory), var(--ivory-warm));
    color: var(--text-dark);
    min-height: 100vh;
    padding: 40px 20px;
  }

  .container { max-width: 1200px; margin: 0 auto; }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 24px;
    border-bottom: 1px solid rgba(212, 169, 176, 0.3);
  }

  .header h1 {
    font-family: 'Pinyon Script', cursive;
    font-size: 42px;
    color: var(--gold-dark);
  }

  .header .subtitle {
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--text-light);
    margin-top: 4px;
  }

  .actions { display: flex; gap: 12px; flex-wrap: wrap; }

  .btn {
    padding: 10px 20px;
    background: white;
    border: 1px solid var(--gold);
    color: var(--gold-dark);
    border-radius: 24px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .btn:hover {
    background: var(--gold);
    color: white;
  }

  .btn.back {
    background: transparent;
    border-color: var(--text-light);
    color: var(--text-medium);
  }

  .btn.back:hover {
    background: var(--text-medium);
    color: white;
    border-color: var(--text-medium);
  }

  .btn.danger {
    background: transparent;
    border-color: #E8A8A8;
    color: #C48787;
    font-size: 10px;
    padding: 6px 12px;
  }

  .btn.danger:hover { background: #E8A8A8; color: white; }

  /* Filters */
  .filters {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }

  .filter-chip {
    padding: 8px 16px;
    background: white;
    border: 1px solid rgba(212, 169, 176, 0.3);
    color: var(--text-medium);
    border-radius: 20px;
    font-family: 'Cinzel', serif;
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s;
  }

  .filter-chip.active,
  .filter-chip:hover {
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: white;
    border-color: transparent;
  }

  .search-box {
    flex: 1;
    min-width: 240px;
    max-width: 380px;
    position: relative;
  }

  .search-box input {
    width: 100%;
    padding: 10px 18px 10px 40px;
    border: 1px solid rgba(212, 169, 176, 0.3);
    border-radius: 20px;
    font-family: 'Lora', serif;
    font-size: 14px;
    outline: none;
    background: white;
    transition: border-color 0.3s;
  }

  .search-box input:focus { border-color: var(--gold); }

  .search-box::before {
    content: '⌕';
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
    font-size: 18px;
  }

  .results-count {
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 16px;
  }

  .rsvp-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.05);
    border: 1px solid rgba(212, 169, 176, 0.15);
  }

  .table-scroll { overflow-x: auto; }

  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
  }

  th {
    background: linear-gradient(135deg, #F5E1E8, #E8D5F0);
    color: var(--text-dark);
    padding: 16px 18px;
    text-align: left;
    font-family: 'Cinzel', serif;
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 500;
  }

  td {
    padding: 18px;
    border-bottom: 1px solid rgba(212, 169, 176, 0.1);
    font-size: 14px;
    vertical-align: top;
  }

  tr:last-child td { border-bottom: none; }

  tr:hover td { background: rgba(255, 240, 237, 0.5); }

  .badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-family: 'Cinzel', serif;
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
    font-weight: 500;
  }

  .badge.accept { background: #E0F0E5; color: #4A7862; }
  .badge.decline { background: #FAE0E0; color: #A85858; }

  .message-cell {
    font-style: italic;
    color: var(--text-medium);
    max-width: 300px;
    word-wrap: break-word;
  }

  .message-cell.empty {
    color: var(--text-light);
    font-style: normal;
    font-size: 12px;
  }

  .name-cell strong {
    font-family: 'Cinzel', serif;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-dark);
    display: block;
  }

  .email-cell {
    font-size: 12px;
    color: var(--text-light);
  }

  .date-cell {
    font-size: 12px;
    color: var(--text-light);
    white-space: nowrap;
  }

  .empty-state {
    text-align: center;
    padding: 80px 20px;
    color: var(--text-light);
  }

  .empty-state h3 {
    font-family: 'Pinyon Script', cursive;
    font-size: 28px;
    color: var(--gold-dark);
    margin-bottom: 8px;
  }

  @media (max-width: 700px) {
    .header h1 { font-size: 32px; }
  }
</style>
</head>
<body>

<div class="container">

  <div class="header">
    <div>
      <h1>RSVP Responses</h1>
      <p class="subtitle">All Guest Submissions</p>
    </div>
    <div class="actions">
      <a href="rsvp_admin.php" class="btn back">&larr; Dashboard</a>
      <a href="?<?= http_build_query(array_merge($_GET, ['export' => 1])) ?>" class="btn">Export CSV</a>
    </div>
  </div>

  <div class="filters">
    <a href="?filter=all<?= $searchQuery ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-chip <?= $filter === 'all' ? 'active' : '' ?>">All (<?= count($entries) ?>)</a>
    <a href="?filter=accept<?= $searchQuery ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-chip <?= $filter === 'accept' ? 'active' : '' ?>">Attending</a>
    <a href="?filter=decline<?= $searchQuery ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-chip <?= $filter === 'decline' ? 'active' : '' ?>">Declining</a>
    <form method="get" class="search-box" style="margin-left: auto;">
      <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
      <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Search name, email, message...">
    </form>
  </div>

  <p class="results-count">
    Showing <?= count($filtered) ?> of <?= count($entries) ?> responses
  </p>

  <div class="rsvp-table">
    <?php if (count($filtered) === 0): ?>
      <div class="empty-state">
        <h3>No responses found</h3>
        <p><?= $searchQuery ? 'Try adjusting your search or filter.' : 'RSVPs will appear here once guests submit the form.' ?></p>
      </div>
    <?php else: ?>
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Guest</th>
              <th>Attendance</th>
              <th>Message</th>
              <th>Submitted</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($filtered as $e): ?>
              <tr>
                <td class="name-cell">
                  <strong><?= htmlspecialchars($e['name']) ?></strong>
                  <span class="email-cell"><?= htmlspecialchars($e['email']) ?></span>
                </td>
                <td>
                  <?php if ($e['attendance'] === 'accept'): ?>
                    <span class="badge accept">Accepting</span>
                  <?php else: ?>
                    <span class="badge decline">Declining</span>
                  <?php endif; ?>
                </td>
                <td class="message-cell <?= empty($e['message']) ? 'empty' : '' ?>">
                  <?= !empty($e['message']) ? nl2br(htmlspecialchars($e['message'])) : '—' ?>
                </td>
                <td class="date-cell"><?= htmlspecialchars($e['submitted_at']) ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Delete this RSVP?');" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?= htmlspecialchars($e['id']) ?>">
                    <button type="submit" class="btn danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</div>

</body>
</html>
