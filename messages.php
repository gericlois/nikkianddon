<?php
// Load RSVPs that have messages
$file = __DIR__ . '/data/rsvp.json';
$entries = [];
if (file_exists($file)) {
    $entries = json_decode(file_get_contents($file), true) ?: [];
}

// Only keep entries with a non-empty message
$messages = array_values(array_filter($entries, function($e) {
    return !empty(trim($e['message'] ?? ''));
}));

// Shuffle for variety on each load
shuffle($messages);

$total = count($messages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages of Love | Nikki & Don</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Lora:ital,wght@0,400;0,500;1,400&family=Pinyon+Script&family=Caveat:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --sage: #B8D4C8;
    --sage-dark: #8FBAA8;
    --gold: #D4A9B0;
    --gold-dark: #C48E96;
    --ivory: #FFF9F7;
    --ivory-warm: #FFF0ED;
    --charcoal: #5C4A5A;
    --text-dark: #4A3848;
    --text-medium: #7A6878;
    --text-light: #A89AAA;
    --blush: #F5D5CE;
    --dusty-rose: #E8B8C4;
    --lavender: #E0D8F0;
    --mint: #D4E8DC;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'Lora', serif;
    background: linear-gradient(135deg, #FFF9F7 0%, #FFF0ED 50%, #F5E6EA 100%);
    color: var(--text-dark);
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
  }

  /* ===== FLOATING BACKGROUND HEARTS ===== */
  .bg-heart {
    position: fixed;
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
    animation: floatUp linear infinite;
  }

  @keyframes floatUp {
    0% { transform: translateY(100vh) scale(0.5); opacity: 0; }
    10% { opacity: 0.3; }
    90% { opacity: 0.3; }
    100% { transform: translateY(-10vh) scale(1); opacity: 0; }
  }

  /* ===== HEADER ===== */
  .header {
    text-align: center;
    padding: 80px 20px 40px;
    position: relative;
    z-index: 2;
  }

  .back-link {
    position: absolute;
    top: 30px;
    left: 30px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--text-medium);
    text-decoration: none;
    transition: color 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .back-link:hover { color: var(--gold-dark); }

  .header .tag {
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 5px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 14px;
  }

  .header h1 {
    font-family: 'Pinyon Script', cursive;
    font-size: clamp(48px, 7vw, 76px);
    color: var(--charcoal);
    line-height: 1.1;
    margin-bottom: 16px;
  }

  .header .subtitle {
    font-family: 'Lora', serif;
    font-style: italic;
    font-size: 16px;
    color: var(--text-medium);
    max-width: 500px;
    margin: 0 auto;
  }

  .count-badge {
    display: inline-block;
    margin-top: 24px;
    padding: 8px 20px;
    background: white;
    border: 1px solid var(--gold-light, #F0D5DA);
    border-radius: 30px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 3px;
    color: var(--gold-dark);
    text-transform: uppercase;
  }

  .header-divider {
    width: 60px;
    height: 1px;
    background: var(--gold);
    margin: 30px auto;
  }

  /* ===== VIEW SWITCHER ===== */
  .view-switcher {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin: 30px 0;
    flex-wrap: wrap;
  }

  .view-btn {
    padding: 10px 22px;
    background: white;
    border: 1px solid rgba(212, 169, 176, 0.3);
    border-radius: 30px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--text-medium);
    cursor: pointer;
    transition: all 0.3s;
  }

  .view-btn:hover {
    border-color: var(--gold);
    color: var(--gold-dark);
  }

  .view-btn.active {
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 15px rgba(212, 169, 176, 0.4);
  }

  .shuffle-btn {
    padding: 10px 22px;
    background: transparent;
    border: 1px solid var(--sage-dark);
    border-radius: 30px;
    font-family: 'Cinzel', serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--sage-dark);
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .shuffle-btn:hover {
    background: var(--sage-dark);
    color: white;
  }

  .shuffle-btn.spinning span { animation: spin 0.6s ease; }

  @keyframes spin {
    100% { transform: rotate(360deg); }
  }

  /* ===== POLAROID WALL VIEW ===== */
  .wall-view {
    display: none;
    padding: 40px 20px 100px;
    max-width: 1300px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
  }

  .wall-view.active { display: block; }

  .polaroid-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 40px 30px;
  }

  .polaroid {
    background: white;
    padding: 18px 18px 55px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08), 0 20px 40px rgba(0,0,0,0.05);
    position: relative;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s;
    cursor: pointer;
    opacity: 0;
    animation: polaroidIn 0.8s ease forwards;
  }

  .polaroid:nth-child(3n+1) { transform: rotate(-2deg); }
  .polaroid:nth-child(3n+2) { transform: rotate(1.5deg); }
  .polaroid:nth-child(3n+3) { transform: rotate(-0.5deg); }

  .polaroid:nth-child(5n+4) { transform: rotate(2.5deg); }
  .polaroid:nth-child(5n+5) { transform: rotate(-1deg); }

  .polaroid:hover {
    transform: rotate(0deg) scale(1.05) translateY(-8px) !important;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12), 0 30px 60px rgba(0,0,0,0.1);
    z-index: 10;
  }

  @keyframes polaroidIn {
    from { opacity: 0; transform: translateY(30px) rotate(0deg); }
    to { opacity: 1; }
  }

  .polaroid-content {
    background: linear-gradient(135deg, var(--ivory-warm), #FFF5F0);
    padding: 40px 24px;
    min-height: 240px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }

  .polaroid-content::before {
    content: '"';
    position: absolute;
    top: -20px;
    left: 10px;
    font-family: 'Pinyon Script', cursive;
    font-size: 120px;
    color: var(--gold);
    opacity: 0.15;
    line-height: 1;
  }

  .polaroid-message {
    font-family: 'Caveat', cursive;
    font-size: 20px;
    line-height: 1.5;
    color: var(--text-dark);
    position: relative;
    z-index: 1;
  }

  .polaroid-footer {
    position: absolute;
    bottom: 15px;
    left: 18px;
    right: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .polaroid-name {
    font-family: 'Cinzel', serif;
    font-size: 12px;
    letter-spacing: 2px;
    color: var(--text-dark);
    font-weight: 500;
  }

  .polaroid-badge {
    font-size: 14px;
  }

  /* ===== SLIDESHOW VIEW ===== */
  .slideshow-view {
    display: none;
    padding: 40px 20px 100px;
    position: relative;
    z-index: 2;
  }

  .slideshow-view.active { display: block; }

  .slide-container {
    max-width: 750px;
    margin: 0 auto;
    position: relative;
    min-height: 400px;
  }

  .slide {
    display: none;
    background: white;
    border-radius: 20px;
    padding: 70px 60px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
    animation: slideIn 0.6s ease;
  }

  .slide.active { display: block; }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .slide::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--gold), var(--sage), var(--lavender));
  }

  .slide::after {
    content: '"';
    position: absolute;
    top: 20px;
    right: 40px;
    font-family: 'Pinyon Script', cursive;
    font-size: 200px;
    color: var(--gold);
    opacity: 0.1;
    line-height: 1;
    pointer-events: none;
  }

  .slide-message {
    font-family: 'Lora', serif;
    font-style: italic;
    font-size: clamp(18px, 3vw, 24px);
    line-height: 1.8;
    color: var(--text-dark);
    text-align: center;
    margin-bottom: 40px;
    position: relative;
    z-index: 1;
  }

  .slide-meta {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    position: relative;
    z-index: 1;
  }

  .slide-divider {
    width: 40px;
    height: 1px;
    background: var(--gold);
  }

  .slide-name {
    font-family: 'Pinyon Script', cursive;
    font-size: 32px;
    color: var(--gold-dark);
  }

  .slide-status {
    font-family: 'Cinzel', serif;
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--text-light);
  }

  .slide-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 40px;
    max-width: 750px;
    margin-left: auto;
    margin-right: auto;
  }

  .slide-arrow {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: white;
    border: 1px solid rgba(212, 169, 176, 0.3);
    color: var(--gold-dark);
    font-size: 18px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .slide-arrow:hover {
    background: var(--gold);
    color: white;
    transform: scale(1.1);
  }

  .slide-counter {
    font-family: 'Cinzel', serif;
    font-size: 12px;
    letter-spacing: 3px;
    color: var(--text-medium);
  }

  .slide-counter .current {
    color: var(--gold-dark);
    font-size: 16px;
    font-weight: 600;
  }

  .slide-dots {
    display: flex;
    gap: 6px;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
  }

  .slide-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(212, 169, 176, 0.3);
    cursor: pointer;
    transition: all 0.3s;
  }

  .slide-dot.active {
    background: var(--gold-dark);
    transform: scale(1.3);
  }

  /* ===== MOSAIC VIEW ===== */
  .mosaic-view {
    display: none;
    padding: 40px 20px 100px;
    max-width: 1100px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
  }

  .mosaic-view.active { display: block; }

  .mosaic-grid {
    columns: 3;
    column-gap: 16px;
  }

  .mosaic-card {
    break-inside: avoid;
    margin-bottom: 16px;
    padding: 30px 28px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.4s ease;
    border: 1px solid rgba(212, 169, 176, 0.15);
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: fadeInUp 0.8s ease forwards;
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .mosaic-card:nth-child(4n+1) { background: linear-gradient(135deg, #FFF5F0, #FFEFE8); border-left: 3px solid var(--gold); }
  .mosaic-card:nth-child(4n+2) { background: linear-gradient(135deg, #F0F5F0, #E8F0EA); border-left: 3px solid var(--sage-dark); }
  .mosaic-card:nth-child(4n+3) { background: linear-gradient(135deg, #F5F0F5, #F0E8F2); border-left: 3px solid var(--lavender); }
  .mosaic-card:nth-child(4n+4) { background: linear-gradient(135deg, #FFF0F0, #FFE8EA); border-left: 3px solid var(--dusty-rose); }

  .mosaic-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
  }

  .mosaic-message {
    font-family: 'Lora', serif;
    font-style: italic;
    font-size: 15px;
    line-height: 1.8;
    color: var(--text-dark);
    margin-bottom: 18px;
  }

  .mosaic-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 14px;
    border-top: 1px solid rgba(212, 169, 176, 0.15);
  }

  .mosaic-name {
    font-family: 'Cinzel', serif;
    font-size: 12px;
    letter-spacing: 2px;
    color: var(--text-dark);
    font-weight: 500;
  }

  .mosaic-badge {
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 20px;
    font-family: 'Cinzel', serif;
  }

  .mosaic-badge.accept {
    background: rgba(143, 186, 168, 0.15);
    color: var(--sage-dark);
  }

  .mosaic-badge.decline {
    background: rgba(200, 135, 135, 0.15);
    color: #A85858;
  }

  /* ===== EMPTY STATE ===== */
  .empty {
    text-align: center;
    padding: 100px 20px;
    position: relative;
    z-index: 2;
  }

  .empty .icon {
    font-size: 60px;
    color: var(--gold);
    opacity: 0.3;
    margin-bottom: 20px;
  }

  .empty h2 {
    font-family: 'Pinyon Script', cursive;
    font-size: 40px;
    color: var(--charcoal);
    margin-bottom: 12px;
  }

  .empty p {
    font-family: 'Lora', serif;
    color: var(--text-medium);
    font-style: italic;
  }

  /* ===== POLAROID ZOOM MODAL ===== */
  .polaroid-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(44, 44, 44, 0.85);
    backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    padding: 30px;
    cursor: zoom-out;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .polaroid-modal.open {
    display: flex;
    opacity: 1;
  }

  .polaroid-zoom {
    background: white;
    padding: 30px 30px 90px;
    max-width: 560px;
    width: 100%;
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    cursor: default;
    transform: scale(0.9) rotate(-2deg);
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
  }

  .polaroid-modal.open .polaroid-zoom {
    transform: scale(1) rotate(0deg);
  }

  .polaroid-zoom-content {
    background: linear-gradient(135deg, var(--ivory-warm), #FFF5F0);
    padding: 60px 40px;
    min-height: 340px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }

  .polaroid-zoom-content::before {
    content: '"';
    position: absolute;
    top: -30px;
    left: 20px;
    font-family: 'Pinyon Script', cursive;
    font-size: 200px;
    color: var(--gold);
    opacity: 0.15;
    line-height: 1;
  }

  .polaroid-zoom-message {
    font-family: 'Caveat', cursive;
    font-size: 30px;
    line-height: 1.5;
    color: var(--text-dark);
    text-align: center;
    position: relative;
    z-index: 1;
  }

  .polaroid-zoom-footer {
    position: absolute;
    bottom: 25px;
    left: 30px;
    right: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .polaroid-zoom-name {
    font-family: 'Cinzel', serif;
    font-size: 16px;
    letter-spacing: 3px;
    color: var(--text-dark);
    font-weight: 500;
  }

  .polaroid-zoom-status {
    font-family: 'Lora', serif;
    font-size: 12px;
    font-style: italic;
    color: var(--text-light);
  }

  .polaroid-close {
    position: absolute;
    top: -50px;
    right: -10px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: none;
    color: var(--text-dark);
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s;
  }

  .polaroid-close:hover { transform: scale(1.1) rotate(90deg); }

  .polaroid-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: white;
    border: none;
    color: var(--gold-dark);
    font-size: 22px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transition: all 0.3s;
    z-index: 10;
  }

  .polaroid-nav.prev { left: 30px; }
  .polaroid-nav.next { right: 30px; }

  .polaroid-nav:hover {
    background: var(--gold);
    color: white;
    transform: translateY(-50%) scale(1.1);
  }

  @media (max-width: 600px) {
    .polaroid-nav.prev { left: 10px; }
    .polaroid-nav.next { right: 10px; }
    .polaroid-nav { width: 40px; height: 40px; font-size: 18px; }
    .polaroid-close { top: -48px; right: 0; }
    .polaroid-zoom-message { font-size: 24px; }
  }

  .polaroid { cursor: zoom-in; }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 768px) {
    .back-link { top: 20px; left: 20px; }
    .header { padding: 80px 20px 30px; }
    .mosaic-grid { columns: 2; }
    .polaroid-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 30px 20px; }
    .slide { padding: 50px 30px; }
  }

  @media (max-width: 480px) {
    .mosaic-grid { columns: 1; }
    .header h1 { font-size: 44px; }
    .view-switcher { gap: 6px; }
    .view-btn, .shuffle-btn { padding: 8px 14px; font-size: 10px; }
  }
</style>
</head>
<body>

<a href="design_2.html" class="back-link">&larr; Back to Invitation</a>

<header class="header">
  <p class="tag">With Love From Friends &amp; Family</p>
  <h1>Messages of Love</h1>
  <div class="header-divider"></div>
  <p class="subtitle">Beautiful words from those who hold a special place in our hearts</p>
  <?php if ($total > 0): ?>
    <div class="count-badge"><?= $total ?> Heartfelt <?= $total === 1 ? 'Message' : 'Messages' ?></div>
  <?php endif; ?>
</header>

<?php if ($total === 0): ?>

  <div class="empty">
    <div class="icon">&#9825;</div>
    <h2>No messages yet</h2>
    <p>Be the first to leave a message of love!</p>
  </div>

<?php else: ?>

  <div class="view-switcher">
    <button class="view-btn active" data-view="slideshow" onclick="switchView('slideshow', this)">Slideshow</button>
    <button class="view-btn" data-view="wall" onclick="switchView('wall', this)">Polaroid Wall</button>
    <button class="view-btn" data-view="mosaic" onclick="switchView('mosaic', this)">Mosaic</button>
    <button class="shuffle-btn" onclick="shuffleMessages(this)"><span>&#8635;</span> Shuffle</button>
  </div>

  <!-- POLAROID WALL -->
  <section class="wall-view" id="wall-view">
    <div class="polaroid-grid" id="polaroidGrid">
      <?php foreach ($messages as $i => $m): ?>
        <div class="polaroid" style="animation-delay: <?= $i * 0.08 ?>s;"
             data-index="<?= $i ?>"
             data-name="<?= htmlspecialchars($m['name'], ENT_QUOTES) ?>"
             data-message="<?= htmlspecialchars($m['message'], ENT_QUOTES) ?>"
             data-attendance="<?= htmlspecialchars($m['attendance'], ENT_QUOTES) ?>"
             onclick="openPolaroid(this)">
          <div class="polaroid-content">
            <p class="polaroid-message"><?= nl2br(htmlspecialchars($m['message'])) ?></p>
          </div>
          <div class="polaroid-footer">
            <span class="polaroid-name"><?= htmlspecialchars($m['name']) ?></span>
            <span class="polaroid-badge"><?= $m['attendance'] === 'accept' ? '&#10084;' : '&#9825;' ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- SLIDESHOW -->
  <section class="slideshow-view active" id="slideshow-view">
    <div class="slide-container" id="slideContainer">
      <?php foreach ($messages as $i => $m): ?>
        <div class="slide <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>">
          <p class="slide-message"><?= nl2br(htmlspecialchars($m['message'])) ?></p>
          <div class="slide-meta">
            <div class="slide-divider"></div>
            <p class="slide-name"><?= htmlspecialchars($m['name']) ?></p>
            <p class="slide-status"><?= $m['attendance'] === 'accept' ? 'Joyfully Attending' : 'With Love From Afar' ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="slide-nav">
      <button class="slide-arrow" onclick="prevSlide()">&#8592;</button>
      <p class="slide-counter"><span class="current" id="currentSlide">1</span> / <?= $total ?></p>
      <button class="slide-arrow" onclick="nextSlide()">&#8594;</button>
    </div>

    <div class="slide-dots" id="slideDots">
      <?php for ($i = 0; $i < $total; $i++): ?>
        <span class="slide-dot <?= $i === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $i ?>)"></span>
      <?php endfor; ?>
    </div>
  </section>

  <!-- MOSAIC -->
  <section class="mosaic-view" id="mosaic-view">
    <div class="mosaic-grid" id="mosaicGrid">
      <?php foreach ($messages as $i => $m): ?>
        <div class="mosaic-card" style="animation-delay: <?= $i * 0.06 ?>s;">
          <p class="mosaic-message"><?= nl2br(htmlspecialchars($m['message'])) ?></p>
          <div class="mosaic-footer">
            <span class="mosaic-name"><?= htmlspecialchars($m['name']) ?></span>
            <span class="mosaic-badge <?= $m['attendance'] === 'accept' ? 'accept' : 'decline' ?>">
              <?= $m['attendance'] === 'accept' ? 'Attending' : 'Sending Love' ?>
            </span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

<?php endif; ?>

<!-- POLAROID ZOOM MODAL -->
<div class="polaroid-modal" id="polaroidModal" onclick="closePolaroid(event)">
  <button class="polaroid-nav prev" onclick="navPolaroid(-1, event)">&#8592;</button>
  <div class="polaroid-zoom" onclick="event.stopPropagation()">
    <button class="polaroid-close" onclick="closePolaroid(event)">&times;</button>
    <div class="polaroid-zoom-content">
      <p class="polaroid-zoom-message" id="zoomMessage"></p>
    </div>
    <div class="polaroid-zoom-footer">
      <span class="polaroid-zoom-name" id="zoomName"></span>
      <span class="polaroid-zoom-status" id="zoomStatus"></span>
    </div>
  </div>
  <button class="polaroid-nav next" onclick="navPolaroid(1, event)">&#8594;</button>
</div>

<script>
  // ===== FLOATING HEARTS =====
  (function spawnHearts() {
    const heartChars = ['&#9825;', '&#10084;', '&#10047;', '&#127800;'];
    const colors = ['#D4A9B0', '#E8B8C4', '#F5D5CE', '#B8D4C8', '#E0D8F0'];

    function makeHeart() {
      const h = document.createElement('div');
      h.className = 'bg-heart';
      h.innerHTML = heartChars[Math.floor(Math.random() * heartChars.length)];
      h.style.color = colors[Math.floor(Math.random() * colors.length)];
      h.style.fontSize = (12 + Math.random() * 20) + 'px';
      h.style.left = Math.random() * 100 + 'vw';
      const dur = 12 + Math.random() * 12;
      h.style.animationDuration = dur + 's';
      document.body.appendChild(h);
      setTimeout(() => h.remove(), dur * 1000);
    }

    for (let i = 0; i < 6; i++) setTimeout(makeHeart, i * 800);
    setInterval(makeHeart, 2500);
  })();

  // ===== VIEW SWITCHER =====
  function switchView(view, btn) {
    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.wall-view, .slideshow-view, .mosaic-view').forEach(v => {
      v.classList.remove('active');
    });
    document.getElementById(view + '-view').classList.add('active');

    // Restart animations on view switch
    if (view === 'wall') {
      document.querySelectorAll('.polaroid').forEach((p, i) => {
        p.style.animation = 'none';
        p.offsetHeight; // trigger reflow
        p.style.animation = `polaroidIn 0.8s ease forwards`;
        p.style.animationDelay = (i * 0.08) + 's';
      });
    } else if (view === 'mosaic') {
      document.querySelectorAll('.mosaic-card').forEach((c, i) => {
        c.style.animation = 'none';
        c.offsetHeight;
        c.style.animation = `fadeInUp 0.8s ease forwards`;
        c.style.animationDelay = (i * 0.06) + 's';
      });
    }
  }

  // ===== SHUFFLE =====
  function shuffleMessages(btn) {
    btn.classList.add('spinning');
    setTimeout(() => btn.classList.remove('spinning'), 600);

    // Shuffle polaroid grid
    shuffleGrid('polaroidGrid');
    // Shuffle mosaic grid
    shuffleGrid('mosaicGrid');
  }

  function shuffleGrid(gridId) {
    const grid = document.getElementById(gridId);
    if (!grid) return;
    const items = Array.from(grid.children);
    items.sort(() => Math.random() - 0.5);
    items.forEach((item, i) => {
      grid.appendChild(item);
      item.style.animation = 'none';
      item.offsetHeight;
      if (gridId === 'polaroidGrid') {
        item.style.animation = `polaroidIn 0.6s ease forwards`;
        item.style.animationDelay = (i * 0.05) + 's';
      } else {
        item.style.animation = `fadeInUp 0.6s ease forwards`;
        item.style.animationDelay = (i * 0.04) + 's';
      }
    });
  }

  // ===== SLIDESHOW =====
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.slide-dot');
  const totalSlides = slides.length;
  let currentSlideIdx = 0;

  function showSlide(idx) {
    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    slides[idx].classList.add('active');
    if (dots[idx]) dots[idx].classList.add('active');
    const counter = document.getElementById('currentSlide');
    if (counter) counter.textContent = idx + 1;
    currentSlideIdx = idx;
  }

  function nextSlide() {
    showSlide((currentSlideIdx + 1) % totalSlides);
  }

  function prevSlide() {
    showSlide((currentSlideIdx - 1 + totalSlides) % totalSlides);
  }

  function goToSlide(idx) {
    showSlide(idx);
  }

  // Keyboard navigation for slideshow
  document.addEventListener('keydown', (e) => {
    const slideshowActive = document.getElementById('slideshow-view')?.classList.contains('active');
    if (!slideshowActive) return;
    if (e.key === 'ArrowRight') nextSlide();
    if (e.key === 'ArrowLeft') prevSlide();
  });

  // Auto-advance slideshow every 7 seconds
  let autoPlayInterval = null;
  function startAutoPlay() {
    if (autoPlayInterval) clearInterval(autoPlayInterval);
    autoPlayInterval = setInterval(() => {
      const slideshowActive = document.getElementById('slideshow-view')?.classList.contains('active');
      if (slideshowActive) nextSlide();
    }, 7000);
  }
  startAutoPlay();

  // ===== POLAROID ZOOM =====
  let currentPolaroidIdx = 0;
  const polaroidModal = document.getElementById('polaroidModal');

  function openPolaroid(el) {
    currentPolaroidIdx = parseInt(el.dataset.index);
    showPolaroid(el.dataset.name, el.dataset.message, el.dataset.attendance);
    polaroidModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function showPolaroid(name, message, attendance) {
    document.getElementById('zoomName').textContent = name;
    document.getElementById('zoomMessage').innerHTML = message.replace(/\n/g, '<br>');
    document.getElementById('zoomStatus').textContent =
      attendance === 'accept' ? 'Joyfully Attending' : 'With Love From Afar';
  }

  function closePolaroid(e) {
    if (e) e.stopPropagation();
    polaroidModal.classList.remove('open');
    document.body.style.overflow = '';
  }

  function navPolaroid(dir, e) {
    if (e) e.stopPropagation();
    const polaroids = document.querySelectorAll('.polaroid');
    if (polaroids.length === 0) return;
    currentPolaroidIdx = (currentPolaroidIdx + dir + polaroids.length) % polaroids.length;
    const target = Array.from(polaroids).find(p => parseInt(p.dataset.index) === currentPolaroidIdx);
    if (target) {
      showPolaroid(target.dataset.name, target.dataset.message, target.dataset.attendance);
    }
  }

  // Keyboard navigation for polaroid modal
  document.addEventListener('keydown', (e) => {
    if (!polaroidModal.classList.contains('open')) return;
    if (e.key === 'Escape') closePolaroid();
    if (e.key === 'ArrowRight') navPolaroid(1);
    if (e.key === 'ArrowLeft') navPolaroid(-1);
  });
</script>

</body>
</html>
