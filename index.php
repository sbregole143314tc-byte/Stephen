<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Personal Profile Generator</title>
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
      --input-bg: #12121a;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Ambient background blobs */
    body::before {
      content: '';
      position: fixed;
      top: -20%;
      left: -10%;
      width: 60vw;
      height: 60vw;
      background: radial-gradient(circle, rgba(167,139,250,0.12) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }
    body::after {
      content: '';
      position: fixed;
      bottom: -20%;
      right: -10%;
      width: 50vw;
      height: 50vw;
      background: radial-gradient(circle, rgba(244,114,182,0.10) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }

    .wrapper {
      position: relative;
      z-index: 1;
      max-width: 860px;
      margin: 0 auto;
      padding: 48px 24px 80px;
    }

    /* Header */
    .header {
      text-align: center;
      margin-bottom: 52px;
      animation: fadeDown 0.7s ease both;
    }
    .header .badge {
      display: inline-block;
      background: linear-gradient(135deg, rgba(167,139,250,0.18), rgba(244,114,182,0.18));
      border: 1px solid rgba(167,139,250,0.3);
      color: var(--accent);
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      padding: 6px 16px;
      border-radius: 999px;
      margin-bottom: 20px;
    }
    .header h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 5vw, 3.2rem);
      font-weight: 900;
      line-height: 1.1;
      background: linear-gradient(135deg, #e2e8f0 30%, var(--accent) 70%, var(--accent2) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 12px;
    }
    .header p {
      color: var(--muted);
      font-size: 0.95rem;
      font-weight: 300;
    }

    /* Card */
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 48px 48px;
      animation: fadeUp 0.7s ease 0.1s both;
    }

    @media (max-width: 600px) {
      .card { padding: 28px 20px; }
    }

    /* Section dividers */
    .section-label {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
      margin-top: 40px;
    }
    .section-label:first-child { margin-top: 0; }
    .section-label .dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--accent);
      flex-shrink: 0;
    }
    .section-label span {
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--accent);
    }
    .section-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    /* Grid */
    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    @media (max-width: 580px) {
      .grid-2 { grid-template-columns: 1fr; }
    }

    /* Form fields */
    .field {
      margin-bottom: 20px;
    }
    .field label {
      display: block;
      font-size: 0.82rem;
      font-weight: 500;
      color: var(--muted);
      margin-bottom: 8px;
      letter-spacing: 0.02em;
    }
    .field label .req {
      color: var(--accent2);
      margin-left: 3px;
    }

    .field input[type="text"],
    .field input[type="number"],
    .field input[type="email"],
    .field textarea,
    .field input[type="file"] {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.92rem;
      padding: 13px 16px;
      transition: border-color 0.2s, box-shadow 0.2s;
      outline: none;
      appearance: none;
    }
    .field input:focus,
    .field textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(167,139,250,0.15);
    }
    .field textarea {
      resize: vertical;
      min-height: 110px;
      line-height: 1.6;
    }
    .field input[type="file"] {
      padding: 10px 16px;
      cursor: pointer;
    }
    .field input[type="file"]::-webkit-file-upload-button {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      border: none;
      border-radius: 6px;
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 6px 14px;
      cursor: pointer;
      margin-right: 12px;
    }

    /* Radio group */
    .radio-group {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .radio-group label {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 11px 18px;
      cursor: pointer;
      font-size: 0.88rem;
      font-weight: 400;
      color: var(--text);
      transition: border-color 0.2s, background 0.2s;
      margin-bottom: 0;
    }
    .radio-group input[type="radio"] { display: none; }
    .radio-group input[type="radio"]:checked + span {
      color: var(--accent);
      font-weight: 600;
    }
    .radio-group label:has(input:checked) {
      border-color: var(--accent);
      background: rgba(167,139,250,0.08);
    }
    .radio-pill {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .radio-pill .circle {
      width: 16px; height: 16px;
      border-radius: 50%;
      border: 2px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      transition: border-color 0.2s;
    }
    .radio-group label:has(input:checked) .circle {
      border-color: var(--accent);
      background: var(--accent);
      box-shadow: 0 0 0 3px rgba(167,139,250,0.2);
    }

    /* Checkbox grid */
    .checkbox-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
      gap: 10px;
    }
    .checkbox-grid label {
      display: flex;
      align-items: center;
      gap: 9px;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 10px 14px;
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 400;
      color: var(--text);
      transition: border-color 0.2s, background 0.2s;
    }
    .checkbox-grid input[type="checkbox"] { display: none; }
    .checkbox-grid label:has(input:checked) {
      border-color: var(--accent3);
      background: rgba(52,211,153,0.08);
      color: var(--accent3);
      font-weight: 500;
    }
    .cb-box {
      width: 16px; height: 16px;
      border-radius: 4px;
      border: 2px solid var(--border);
      flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
    }
    .checkbox-grid label:has(input:checked) .cb-box {
      border-color: var(--accent3);
      background: var(--accent3);
    }
    .checkbox-grid label:has(input:checked) .cb-box::after {
      content: '✓';
      color: #0d0d14;
      font-size: 10px;
      font-weight: 800;
    }
    .hint {
      font-size: 0.75rem;
      color: var(--muted);
      margin-top: 8px;
    }

    /* Submit button */
    .submit-wrap {
      margin-top: 40px;
      text-align: center;
    }
    .btn-submit {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
      border: none;
      border-radius: 12px;
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      font-weight: 600;
      padding: 15px 44px;
      cursor: pointer;
      letter-spacing: 0.03em;
      transition: transform 0.18s, box-shadow 0.18s, opacity 0.18s;
      box-shadow: 0 4px 24px rgba(167,139,250,0.35);
    }
    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 32px rgba(167,139,250,0.45);
    }
    .btn-submit:active { transform: translateY(0); }
    .btn-submit svg { width: 18px; height: 18px; }

    /* Error messages */
    .error-box {
      background: rgba(239,68,68,0.1);
      border: 1px solid rgba(239,68,68,0.35);
      border-radius: 12px;
      padding: 16px 20px;
      margin-bottom: 28px;
      color: #fca5a5;
      font-size: 0.87rem;
      line-height: 1.7;
    }

    @keyframes fadeDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <div class="badge">IT Profile System</div>
    <h1>Personal Profile Generator</h1>
    <p>Fill out the form below to generate your personal profile page.</p>
  </div>

  <div class="card">

    <?php
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $full_name  = trim($_POST['full_name']  ?? '');
      $age        = trim($_POST['age']        ?? '');
      $course     = trim($_POST['course']     ?? '');
      $email      = trim($_POST['email']      ?? '');
      $gender     = trim($_POST['gender']     ?? '');
      $hobbies    = $_POST['hobbies']         ?? [];
      $bio        = trim($_POST['bio']        ?? '');

      if ($full_name === '')      $errors[] = 'Full Name is required.';
      if ($age === '' || !is_numeric($age) || (int)$age < 1 || (int)$age > 120)
                                  $errors[] = 'Please enter a valid age (1–120).';
      if ($course === '')         $errors[] = 'Course / Program is required.';
      if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
                                  $errors[] = 'Please enter a valid email address.';
      if ($gender === '')         $errors[] = 'Please select your gender.';
      if (count($hobbies) < 5)   $errors[] = 'Please select at least 5 hobbies.';
      if ($bio === '')            $errors[] = 'Short Biography is required.';

      // File validation
      if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Please upload a profile image.';
      } elseif ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error. Please try again.';
      } else {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($_FILES['profile_image']['type'], $allowed)) {
          $errors[] = 'Profile image must be JPEG, PNG, GIF, or WebP.';
        }
        if ($_FILES['profile_image']['size'] > 5 * 1024 * 1024) {
          $errors[] = 'Profile image must be under 5 MB.';
        }
      }

      if (empty($errors)) {
        // Pass data to profile.php via POST (hidden form redirect pattern)
        // We use session to carry data across redirect
        session_start();
        $_SESSION['profile'] = [
          'full_name' => htmlspecialchars($full_name),
          'age'       => (int)$age,
          'course'    => htmlspecialchars($course),
          'email'     => htmlspecialchars($email),
          'gender'    => htmlspecialchars($gender),
          'hobbies'   => array_map('htmlspecialchars', $hobbies),
          'bio'       => htmlspecialchars($bio),
        ];

        // Handle file upload
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
          mkdir($upload_dir, 0755, true);
        }
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $new_filename = 'profile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $dest)) {
          $_SESSION['profile']['image_path'] = $dest;
        } else {
          $_SESSION['profile']['image_path'] = null;
        }

        header('Location: profile.php');
        exit;
      }
    }
    ?>

    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <?php foreach ($errors as $e): ?>
          ⚠ <?= $e ?><br>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" action="index.php" novalidate>

      <!-- Personal Info -->
      <div class="section-label"><div class="dot"></div><span>Personal Information</span></div>

      <div class="grid-2">
        <div class="field">
          <label>Full Name <span class="req">*</span></label>
          <input type="text" name="full_name" placeholder="e.g. Juan dela Cruz"
                 value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"/>
        </div>
        <div class="field">
          <label>Age <span class="req">*</span></label>
          <input type="number" name="age" placeholder="e.g. 20" min="1" max="120"
                 value="<?= htmlspecialchars($_POST['age'] ?? '') ?>"/>
        </div>
      </div>

      <div class="grid-2">
        <div class="field">
          <label>Course / Program <span class="req">*</span></label>
          <input type="text" name="course" placeholder="e.g. BS Information Technology"
                 value="<?= htmlspecialchars($_POST['course'] ?? '') ?>"/>
        </div>
        <div class="field">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" name="email" placeholder="e.g. juan@email.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
        </div>
      </div>

      <!-- Gender -->
      <div class="section-label"><div class="dot" style="background:var(--accent2)"></div><span>Gender</span></div>

      <div class="field">
        <div class="radio-group">
          <?php
          $genders = ['Male','Female','Non-binary','Prefer not to say'];
          $sel_gender = $_POST['gender'] ?? '';
          foreach ($genders as $g):
          ?>
          <label>
            <input type="radio" name="gender" value="<?= $g ?>" <?= $sel_gender === $g ? 'checked' : '' ?>>
            <div class="radio-pill">
              <div class="circle"></div>
              <span><?= $g ?></span>
            </div>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Hobbies -->
      <div class="section-label"><div class="dot" style="background:var(--accent3)"></div><span>Hobbies</span></div>

      <div class="field">
        <div class="checkbox-grid">
          <?php
          $all_hobbies = [
            'Reading','Gaming','Cooking','Traveling','Music',
            'Photography','Art & Drawing','Sports','Coding','Dancing',
            'Hiking','Movies','Writing','Gardening','Volunteering'
          ];
          $sel_hobbies = $_POST['hobbies'] ?? [];
          foreach ($all_hobbies as $h):
          ?>
          <label>
            <input type="checkbox" name="hobbies[]" value="<?= $h ?>"
                   <?= in_array($h, $sel_hobbies) ? 'checked' : '' ?>>
            <div class="cb-box"></div>
            <?= $h ?>
          </label>
          <?php endforeach; ?>
        </div>
        <div class="hint">Select at least 5 hobbies.</div>
      </div>

      <!-- Bio & Photo -->
      <div class="section-label"><div class="dot" style="background:#60a5fa"></div><span>About You</span></div>

      <div class="field">
        <label>Short Biography <span class="req">*</span></label>
        <textarea name="bio" placeholder="Tell us a little about yourself..."><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
      </div>

      <div class="field">
        <label>Profile Photo <span class="req">*</span></label>
        <input type="file" name="profile_image" accept="image/*"/>
        <div class="hint">Accepted formats: JPEG, PNG, GIF, WebP. Max size: 5 MB.</div>
      </div>

      <div class="submit-wrap">
        <button type="submit" class="btn-submit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
          Generate My Profile
        </button>
      </div>

    </form>
  </div>
</div>
</body>
</html>