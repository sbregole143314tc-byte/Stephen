<?php
session_start();

// Redirect back if no session data
if (empty($_SESSION['profile'])) {
  header('Location: index.php');
  exit;
}

$p = $_SESSION['profile'];
$full_name   = $p['full_name']   ?? 'Unknown';
$age         = $p['age']         ?? '';
$course      = $p['course']      ?? '';
$email       = $p['email']       ?? '';
$gender      = $p['gender']      ?? '';
$hobbies     = $p['hobbies']     ?? [];
$bio         = $p['bio']         ?? '';
$image_path  = $p['image_path']  ?? null;

// Initials fallback
$initials = '';
foreach (explode(' ', $full_name) as $word) {
  $initials .= strtoupper(mb_substr($word, 0, 1));
}
$initials = mb_substr($initials, 0, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $full_name ?> — Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #0d0d14;
      --surface: #16161f;
      --card: #1e1e2e;
      --border: #2e2e42;
      --accent: #a78bfa;
      --accent2: #f472b6;
      --accent3: #34d399;
      --text: #e2e8f0;
      --muted: #94a3b8;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      top: -10%;
      left: -10%;
      width: 55vw;
      height: 55vw;
      background: radial-gradient(circle, rgba(167,139,250,0.1) 0%, transparent 70%);
      pointer-events: none;
    }
    body::after {
      content: '';
      position: fixed;
      bottom: -15%;
      right: -10%;
      width: 45vw;
      height: 45vw;
      background: radial-gradient(circle, rgba(244,114,182,0.09) 0%, transparent 70%);
      pointer-events: none;
    }

    .wrapper {
      position: relative;
      z-index: 1;
      max-width: 820px;
      margin: 0 auto;
      padding: 56px 24px 80px;
    }

    /* Back link */
    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: var(--muted);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      margin-bottom: 40px;
      transition: color 0.2s;
    }
    .back-link:hover { color: var(--accent); }
    .back-link svg { width: 16px; height: 16px; }

    /* Hero card */
    .hero-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 24px;
      overflow: hidden;
      animation: fadeUp 0.6s ease both;
      margin-bottom: 24px;
    }

    .hero-banner {
      height: 140px;
      background: linear-gradient(135deg, #1a0a2e 0%, #2d1154 40%, #1a1a35 100%);
      position: relative;
    }
    .hero-banner::after {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        45deg,
        transparent,
        transparent 20px,
        rgba(167,139,250,0.04) 20px,
        rgba(167,139,250,0.04) 40px
      );
    }

    .hero-body {
      padding: 0 40px 40px;
      position: relative;
    }
    @media (max-width: 600px) {
      .hero-body { padding: 0 20px 28px; }
    }

    /* Avatar */
    .avatar-wrap {
      position: relative;
      display: inline-block;
      margin-top: -52px;
      margin-bottom: 16px;
    }
    .avatar {
      width: 104px;
      height: 104px;
      border-radius: 50%;
      border: 4px solid var(--card);
      object-fit: cover;
      display: block;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
    }
    .avatar-initials {
      width: 104px;
      height: 104px;
      border-radius: 50%;
      border: 4px solid var(--card);
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 900;
      color: #fff;
    }
    .avatar-ring {
      position: absolute;
      inset: -6px;
      border-radius: 50%;
      border: 2px solid transparent;
      background: linear-gradient(var(--card), var(--card)) padding-box,
                  linear-gradient(135deg, var(--accent), var(--accent2)) border-box;
    }

    .hero-name {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 4vw, 2.4rem);
      font-weight: 900;
      background: linear-gradient(135deg, var(--text) 40%, var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 4px;
    }
    .hero-sub {
      color: var(--muted);
      font-size: 0.9rem;
      margin-bottom: 24px;
    }
    .hero-sub span {
      color: var(--accent);
      font-weight: 500;
    }

    /* Stat pills */
    .stat-row {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 28px;
    }
    .stat-pill {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.04);
      border: 1px solid var(--border);
      border-radius: 999px;
      padding: 8px 16px;
      font-size: 0.82rem;
    }
    .stat-pill .icon { font-size: 0.95rem; }
    .stat-pill .label { color: var(--muted); margin-right: 4px; }

    /* Info sections */
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 24px;
    }
    @media (max-width: 600px) {
      .info-grid { grid-template-columns: 1fr; }
    }

    .info-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px 28px;
      animation: fadeUp 0.6s ease both;
    }
    .info-card.full { grid-column: 1 / -1; }

    .info-card-label {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 16px;
    }
    .info-card-label .dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: var(--accent);
    }

    /* Bio text */
    .bio-text {
      color: var(--muted);
      line-height: 1.75;
      font-size: 0.92rem;
      font-weight: 300;
    }

    /* Hobbies chips */
    .hobby-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .chip {
      background: rgba(52,211,153,0.1);
      border: 1px solid rgba(52,211,153,0.25);
      border-radius: 999px;
      color: var(--accent3);
      font-size: 0.8rem;
      font-weight: 500;
      padding: 6px 14px;
    }

    /* Detail row */
    .detail-row {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .detail-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .detail-item:last-child { border-bottom: none; }
    .detail-item .dk { color: var(--muted); font-size: 0.82rem; }
    .detail-item .dv { font-size: 0.88rem; font-weight: 500; text-align: right; }

    /* Actions */
    .actions {
      display: flex;
      gap: 12px;
      justify-content: center;
      margin-top: 36px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border-radius: 12px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.88rem;
      font-weight: 600;
      padding: 12px 28px;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.18s, box-shadow 0.18s;
    }
    .btn:hover { transform: translateY(-2px); }
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      border: none;
      color: #fff;
      box-shadow: 0 4px 20px rgba(167,139,250,0.3);
    }
    .btn-ghost {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--muted);
    }
    .btn-ghost:hover { border-color: var(--accent); color: var(--accent); }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="wrapper">
  <a href="index.php" class="back-link">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Back to Form
  </a>

  <!-- Hero Card -->
  <div class="hero-card">
    <div class="hero-banner"></div>
    <div class="hero-body">
      <div class="avatar-wrap">
        <div class="avatar-ring"></div>
        <?php if ($image_path && file_exists($image_path)): ?>
          <img src="<?= htmlspecialchars($image_path) ?>" alt="Profile photo of <?= $full_name ?>" class="avatar"/>
        <?php else: ?>
          <div class="avatar-initials"><?= htmlspecialchars($initials) ?></div>
        <?php endif; ?>
      </div>

      <div class="hero-name"><?= $full_name ?></div>
      <div class="hero-sub">
        <span><?= $course ?></span> &nbsp;·&nbsp; <?= $gender ?>
      </div>

      <div class="stat-row">
        <div class="stat-pill">
          <span class="icon">🎂</span>
          <span class="label">Age</span>
          <strong><?= $age ?></strong>
        </div>
        <div class="stat-pill">
          <span class="icon">✉️</span>
          <span class="label">Email</span>
          <strong><?= $email ?></strong>
        </div>
        <div class="stat-pill">
          <span class="icon">🎯</span>
          <span class="label">Hobbies</span>
          <strong><?= count($hobbies) ?> interests</strong>
        </div>
      </div>
    </div>
  </div>

  <!-- Info Grid -->
  <div class="info-grid">

    <!-- About / Bio -->
    <div class="info-card full" style="animation-delay:0.1s">
      <div class="info-card-label"><div class="dot"></div>About Me</div>
      <p class="bio-text"><?= nl2br($bio) ?></p>
    </div>

    <!-- Personal Details -->
    <div class="info-card" style="animation-delay:0.15s">
      <div class="info-card-label"><div class="dot" style="background:var(--accent2)"></div>Details</div>
      <div class="detail-row">
        <div class="detail-item">
          <span class="dk">Full Name</span>
          <span class="dv"><?= $full_name ?></span>
        </div>
        <div class="detail-item">
          <span class="dk">Age</span>
          <span class="dv"><?= $age ?> years old</span>
        </div>
        <div class="detail-item">
          <span class="dk">Gender</span>
          <span class="dv"><?= $gender ?></span>
        </div>
        <div class="detail-item">
          <span class="dk">Email</span>
          <span class="dv"><?= $email ?></span>
        </div>
        <div class="detail-item">
          <span class="dk">Program</span>
          <span class="dv"><?= $course ?></span>
        </div>
      </div>
    </div>

    <!-- Hobbies -->
    <div class="info-card" style="animation-delay:0.2s">
      <div class="info-card-label"><div class="dot" style="background:var(--accent3)"></div>Hobbies & Interests</div>
      <div class="hobby-chips">
        <?php foreach ($hobbies as $hobby): ?>
          <span class="chip"><?= $hobby ?></span>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <!-- Actions -->
  <div class="actions">
    <a href="index.php" class="btn btn-primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
      </svg>
      Edit Profile
    </a>
    <button onclick="window.print()" class="btn btn-ghost">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8"/>
      </svg>
      Print Profile
    </button>
  </div>

</div>
</body>
</html>