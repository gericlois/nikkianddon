<?php
session_start();

define('ADMIN_PASSWORD', 'nikkianddon2026');

// Handle login
if (isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['rsvp_admin'] = true;
    } else {
        $loginError = 'Incorrect password';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: rsvp_admin.php');
    exit;
}

$loggedIn = isset($_SESSION['rsvp_admin']);

// Load RSVPs for stats
$entries = [];
if ($loggedIn) {
    $file = __DIR__ . '/data/rsvp.json';
    if (file_exists($file)) {
        $entries = json_decode(file_get_contents($file), true) ?: [];
    }
}

$total = count($entries);
$accepting = count(array_filter($entries, fn($e) => $e['attendance'] === 'accept'));
$declining = count(array_filter($entries, fn($e) => $e['attendance'] === 'decline'));
$responseRate = $total > 0 ? round(($accepting / $total) * 100) : 0;
$messagesCount = count(array_filter($entries, fn($e) => !empty(trim($e['message'] ?? ''))));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Nikki & Don</title>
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
    --lavender: #E0D8F0;
    --blush: #F5D5CE;
  }

  body {
    font-family: 'Lora', serif;
    background: linear-gradient(135deg, var(--ivory), var(--ivory-warm));
    color: var(--text-dark);
    min-height: 100vh;
    padding: 40px 20px;
  }

  .container { max-width: 1100px; margin: 0 auto; }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 50px;
    padding-bottom: 24px;
    border-bottom: 1px solid rgba(212, 169, 176, 0.3);
  }

  .header h1 {
    font-family: 'Pinyon Script', cursive;
    font-size: 48px;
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

  .logout-btn {
    padding: 10px 20px;
    background: transparent;
    border: 1px solid var(--text-light);
    color: var(--text-medium);
    border-radius: 24px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s;
  }

  .logout-btn:hover {
    background: var(--text-medium);
    color: white;
    border-color: var(--text-medium);
  }

  /* Stats */
  .stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
  }

  .stat-card {
    background: white;
    padding: 28px;
    border-radius: 12px;
    border: 1px solid rgba(212, 169, 176, 0.15);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    text-align: center;
  }

  .stat-number {
    font-family: 'Cinzel', serif;
    font-size: 42px;
    font-weight: 600;
    color: var(--gold-dark);
    line-height: 1;
  }

  .stat-label {
    font-family: 'Cinzel', serif;
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--text-light);
    margin-top: 10px;
  }

  .stat-card.sage .stat-number { color: var(--sage-dark); }
  .stat-card.rose .stat-number { color: #C48787; }

  /* Section heading */
  .section-heading {
    font-family: 'Cinzel', serif;
    font-size: 12px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 20px;
    text-align: center;
  }

  /* Nav Cards */
  .nav-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
  }

  .nav-card {
    background: white;
    border-radius: 16px;
    padding: 40px 32px;
    text-decoration: none;
    color: inherit;
    border: 1px solid rgba(212, 169, 176, 0.15);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }

  .nav-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--gold), var(--gold-dark));
  }

  .nav-card.sage::before {
    background: linear-gradient(90deg, var(--sage), var(--sage-dark));
  }

  .nav-card.lavender::before {
    background: linear-gradient(90deg, var(--lavender), var(--gold));
  }

  .nav-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
  }

  .nav-card-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--blush), var(--gold));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
    margin-bottom: 24px;
  }

  .nav-card.sage .nav-card-icon {
    background: linear-gradient(135deg, var(--sage), var(--sage-dark));
  }

  .nav-card.lavender .nav-card-icon {
    background: linear-gradient(135deg, var(--lavender), var(--gold));
  }

  .nav-card-title {
    font-family: 'Cinzel', serif;
    font-size: 18px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 10px;
    letter-spacing: 1px;
  }

  .nav-card-desc {
    font-family: 'Lora', serif;
    font-size: 14px;
    color: var(--text-medium);
    line-height: 1.7;
    font-style: italic;
    flex: 1;
  }

  .nav-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid rgba(212, 169, 176, 0.15);
  }

  .nav-card-count {
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--text-light);
  }

  .nav-card-count strong {
    color: var(--gold-dark);
    font-weight: 600;
    font-size: 14px;
  }

  .nav-card.sage .nav-card-count strong { color: var(--sage-dark); }

  .nav-card-arrow {
    font-size: 20px;
    color: var(--gold-dark);
    transition: transform 0.3s;
  }

  .nav-card.sage .nav-card-arrow { color: var(--sage-dark); }

  .nav-card:hover .nav-card-arrow { transform: translateX(6px); }

  /* Login page */
  .login-wrap {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .login-card {
    background: white;
    padding: 60px 50px;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
    border: 1px solid rgba(212, 169, 176, 0.2);
    max-width: 420px;
    width: 100%;
    text-align: center;
  }

  .login-card h1 {
    font-family: 'Pinyon Script', cursive;
    font-size: 44px;
    color: var(--gold-dark);
    margin-bottom: 8px;
  }

  .login-card p {
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 36px;
  }

  .login-card input {
    width: 100%;
    padding: 14px 18px;
    border: 1px solid rgba(212, 169, 176, 0.3);
    border-radius: 8px;
    font-family: 'Lora', serif;
    font-size: 15px;
    margin-bottom: 16px;
    outline: none;
    transition: border-color 0.3s;
  }

  .login-card input:focus { border-color: var(--gold); }

  .login-card button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: white;
    border: none;
    border-radius: 8px;
    font-family: 'Cinzel', serif;
    font-size: 12px;
    letter-spacing: 3px;
    text-transform: uppercase;
    cursor: pointer;
    transition: transform 0.3s;
  }

  .login-card button:hover { transform: translateY(-2px); }

  .error {
    background: #FAE0E0;
    color: #A85858;
    padding: 10px;
    border-radius: 6px;
    font-size: 13px;
    margin-bottom: 16px;
  }

  @media (max-width: 700px) {
    .header h1 { font-size: 36px; }
    .stat-number { font-size: 32px; }
  }
</style>
</head>
<body>

<div class="container">

<?php if (!$loggedIn): ?>

  <div class="login-wrap">
    <div class="login-card">
      <h1>Nikki &amp; Don</h1>
      <p>Admin Login</p>
      <form method="post">
        <?php if (!empty($loginError)): ?>
          <div class="error"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>
        <input type="password" name="password" placeholder="Enter admin password" required autofocus>
        <button type="submit">Sign In</button>
      </form>
    </div>
  </div>

<?php else: ?>

  <div class="header">
    <div>
      <h1>Dashboard</h1>
      <p class="subtitle">Nikki &amp; Don · June 20, 2026</p>
    </div>
    <a href="?logout=1" class="logout-btn">Logout</a>
  </div>

  <!-- Stats -->
  <div class="stats">
    <div class="stat-card">
      <div class="stat-number"><?= $total ?></div>
      <div class="stat-label">Total Responses</div>
    </div>
    <div class="stat-card sage">
      <div class="stat-number"><?= $accepting ?></div>
      <div class="stat-label">Attending</div>
    </div>
    <div class="stat-card rose">
      <div class="stat-number"><?= $declining ?></div>
      <div class="stat-label">Declining</div>
    </div>
    <div class="stat-card">
      <div class="stat-number"><?= $responseRate ?>%</div>
      <div class="stat-label">Acceptance Rate</div>
    </div>
  </div>

  <!-- Navigation Cards -->
  <p class="section-heading">Manage</p>
  <div class="nav-grid">

    <a href="rsvp_list.php" class="nav-card">
      <div class="nav-card-icon">&#9776;</div>
      <h3 class="nav-card-title">RSVP List</h3>
      <p class="nav-card-desc">View, search, filter, and manage all guest RSVP submissions.</p>
      <div class="nav-card-meta">
        <span class="nav-card-count"><strong><?= $total ?></strong> responses</span>
        <span class="nav-card-arrow">&rarr;</span>
      </div>
    </a>

    <a href="messages.php" class="nav-card sage">
      <div class="nav-card-icon">&#9825;</div>
      <h3 class="nav-card-title">Messages Wall</h3>
      <p class="nav-card-desc">Browse beautiful messages from guests in polaroid, slideshow, or mosaic views.</p>
      <div class="nav-card-meta">
        <span class="nav-card-count"><strong><?= $messagesCount ?></strong> messages</span>
        <span class="nav-card-arrow">&rarr;</span>
      </div>
    </a>

    <a href="design_2.html" class="nav-card lavender">
      <div class="nav-card-icon">&#10084;</div>
      <h3 class="nav-card-title">View Invitation</h3>
      <p class="nav-card-desc">Preview the live wedding invitation page as your guests see it.</p>
      <div class="nav-card-meta">
        <span class="nav-card-count">Live site</span>
        <span class="nav-card-arrow">&rarr;</span>
      </div>
    </a>

  </div>

<?php endif; ?>

</div>

</body>
</html>
