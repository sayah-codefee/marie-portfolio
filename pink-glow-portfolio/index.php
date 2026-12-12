<?php
session_start();
if (empty($_SESSION['guestbook_token'])) {
    $_SESSION['guestbook_token'] = bin2hex(random_bytes(32));
}

$guestbookMessages = [];
$guestbookError = false;
try {
    require __DIR__ . '/config/database.php';
    $stmt = $pdo->query(
        "SELECT name, message, created_at
         FROM messages
         WHERE status = 'approved'
         ORDER BY created_at DESC
         LIMIT 30"
    );
    $guestbookMessages = $stmt->fetchAll();
} catch (Throwable $e) {
    // The page can still render if the database has not been configured yet.
    $guestbookError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Personal portfolio website">
  <title>Marie Kate Blazel Gonzaga | Creative Developer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="ambient ambient-one"></div>
  <div class="ambient ambient-two"></div>

  <header class="site-header">
    <a class="brand" href="#home" aria-label="Go to home"><span>Gonzaga</span><i>✿</i></a>
    <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span>
    </button>
    <nav class="nav" aria-label="Main navigation">
      <a class="nav-link active" href="#home">Home</a>
      <a class="nav-link" href="#about">About</a>
      <a class="nav-link" href="#certificates">Certificates</a>
      <a class="nav-link" href="#skills">Skills</a>
      <a class="nav-link" href="#projects">Projects</a>
      <a class="nav-link" href="#contact">Contact</a>
      <a class="nav-link" href="#guestbook">Guestbook</a>
      <a class="nav-cta" href="#contact">Hire me <span>↗</span></a>
    </nav>
  </header>

  <main>
    <section class="hero section-shell" id="home">
      <div class="hero-copy reveal">
        <p class="eyebrow">HELLO THERE, WELCOME TO MY PORTFOLIO</p>
        <h1>Hi, I'm <span class="pink">Marie Kate Blazel Gonzaga</span> <span class="flower">✿</span></h1>
        <p class="role-line">I'm a <span id="typed-role">Creative Developer</span><span class="cursor">|</span></p>
        <p class="hero-description">I enjoy turning ideas into clean, thoughtful digital experiences. I’m always learning, building, and finding creative ways to solve problems through design and code.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="assets/cv-template.txt" download>↓ Download CV</a>
          <div class="social-links" aria-label="Social links">
            <a href="https://github.com/" target="_blank" rel="noreferrer" aria-label="GitHub">⌘</a>
            <a href="https://www.instagram.com/" target="_blank" rel="noreferrer" aria-label="Instagram">◎</a>
            <a href="https://www.linkedin.com/" target="_blank" rel="noreferrer" aria-label="LinkedIn">in</a>
          </div>
        </div>
      </div>
      <div class="hero-art reveal">
        <div class="portrait-frame">
          <img class="portrait-image" src="mariekate.png" alt="Pink illustrated portrait of Marie Kate">
        </div>
      </div>
    </section>

    <div class="tech-strip">
      <div class="tech-track">
        <span>✿ HTML5</span><span>◇ CSS3</span><span>⌘ JavaScript</span><span>✦ Responsive Design</span><span>◈ UI / UX</span>
        <span>✿ HTML5</span><span>◇ CSS3</span><span>⌘ JavaScript</span><span>✦ Responsive Design</span><span>◈ UI / UX</span>
      </div>
    </div>

    <section class="about section-shell section-pad" id="about">
      <div class="about-art reveal">
        <div class="fan">
          <div class="fan-ribs"></div><div class="fan-handle"></div>
          <span class="fan-flower">✿</span>
        </div>
        <span class="about-art-note">A LITTLE BIT OF<br>CREATIVITY EVERY DAY</span>
      </div>
      <div class="about-copy reveal">
        <p class="eyebrow">GET TO KNOW ME</p>
        <h2>About <span class="pink">Me</span> <span class="flower">✿</span></h2>
        <p class="muted">I am an aspiring developer who loves creating beautiful and functional web experiences. I enjoy learning new tools, exploring fresh ideas, and transforming concepts into real projects through code and design.</p>
        <div class="stats">
          <div><strong>02+</strong><span>Years Learning</span></div>
          <div><strong>08+</strong><span>Projects Created</span></div>
          <div><strong>05+</strong><span>Skills Practiced</span></div>
          <div><strong>24/7</strong><span>Curiosity</span></div>
        </div>
      </div>
      <div class="about-notes reveal">
        <article class="note-card"><h3>My Philosophy</h3><p>Keep learning, stay curious, and make every detail meaningful. Good design should feel simple, useful, and welcoming.</p></article>
        <article class="note-card"><h3>My Mission</h3><p>To build accessible, responsive, and user-friendly digital experiences while growing as a developer and creative thinker.</p></article>
      </div>
    </section>

    <section class="section-shell section-pad" id="certificates">
      <div class="section-heading reveal"><p class="eyebrow">MILESTONES & LEARNING</p><h2><span class="flower">✿</span> Certificates <span class="flower">✿</span></h2><p class="muted">Courses and achievements I have completed</p></div>
      <div class="card-grid three">
        <article class="info-card reveal"><div class="card-top"><span class="card-icon">✧</span><span class="year">Certificate</span></div><h3>Multimedia Certificate</h3><p class="issuer">Certifications &amp; Achievements</p><div class="tags"><span>Multimedia</span><span>Creative Media</span></div></article>
        <article class="info-card reveal"><div class="card-top"><span class="card-icon">◇</span><span class="year">Certificate</span></div><img class="certificate-image" src="introduction-C.jpg" alt="C Programming Certificate"><h3>C Programming Certificate</h3><p class="issuer">Programming</p><div class="tags"><span>C</span><span>Programming</span></div></article>
        <article class="info-card reveal"><div class="card-top"><span class="card-icon">⌘</span><span class="year">Certificate</span></div><img class="certificate-image" src="Introduction-Java.jpg" alt="Java Programming Certificate"><h3>Java Programming Certificate</h3><p class="issuer">Programming</p><div class="tags"><span>Java</span><span>Programming</span></div></article>
        <article class="info-card reveal"><div class="card-top"><span class="card-icon">✦</span><span class="year">Certificate</span></div><img class="certificate-image" src="Responsive-Design.jpg" alt="freeCodeCamp Certificate"><h3>freeCodeCamp Certificate</h3><p class="issuer">freeCodeCamp</p><div class="tags"><span>HTML</span><span>CSS</span><span>Responsive Design</span></div></article>
      </div>
    </section>

    <section class="education section-shell section-pad" id="skills">
      <div class="education-art reveal"><div class="blossom">✿<span>✿</span><i>✿</i><b>✿</b><em>✿</em></div><p>GROWING WITH<br>EVERY EXPERIENCE</p></div>
      <div class="education-content">
        <div class="section-heading align-left reveal"><p class="eyebrow">MY JOURNEY SO FAR</p><h2><span class="flower">✿</span> Education & Skills</h2><p class="muted">The foundation behind what I create</p></div>
        <div class="timeline">
          <article class="timeline-card reveal"><span class="timeline-dot"></span><h3>College / University</h3><p class="pink small">Bachelor of Science in Information Technology (BSIT)</p><p class="muted">2026 – Present</p></article>
          <article class="timeline-card reveal"><span class="timeline-dot"></span><h3>Senior High School</h3><p class="pink small">Humanities and Social Sciences (HUMSS)</p><p class="muted">2023 – 2024 · Juan Pamplona National High School · Graduated With Honors</p></article>
        </div>
        <div class="skills-wrap reveal">
          <h3>Soft Skills</h3>
          <div class="tags"><span>Teamwork</span><span>Time Management</span><span>Adaptability</span><span>Problem-Solving</span><span>Creativity</span><span>Communication</span><span>Critical Thinking</span></div>
        </div>
      </div>
    </section>

    <section class="section-shell section-pad" id="projects">
      <div class="section-heading reveal"><p class="eyebrow">THINGS I'VE MADE</p><h2><span class="flower">✿</span> Featured Projects <span class="flower">✿</span></h2><p class="muted">A few projects that show what I have been learning</p></div>
      <div class="card-grid three project-grid">
        <article class="project-card reveal"><div class="project-preview preview-one"><span>01</span><div class="preview-window"><i></i><i></i><i></i><b>My<br>Website.</b></div></div><div class="project-info"><h3>Personal Website</h3><p>A responsive website introducing me, my interests, and my work.</p><div class="tags"><span>HTML</span><span>CSS</span></div><a href="#contact" class="text-link">↗ View project</a></div></article>
        <article class="project-card reveal"><div class="project-preview preview-two"><span>02</span><div class="preview-window todo-window"><b>Today</b><hr>☑ Study HTML<hr>☐ Practice CSS<hr>☐ Build something</div></div><div class="project-info"><h3>To-do List App</h3><p>A simple task manager for organizing daily activities and goals.</p><div class="tags"><span>JavaScript</span><span>DOM</span></div><a href="#contact" class="text-link">↗ View project</a></div></article>
        <article class="project-card reveal"><div class="project-preview preview-three"><span>03</span><div class="preview-window shop-window"><b>GOOD<br>THINGS.</b><small>your little online shop</small><div class="shop-circle"></div></div></div><div class="project-info"><h3>Mini Shop Landing Page</h3><p>A product landing page focused on clear layout and visual style.</p><div class="tags"><span>HTML</span><span>CSS</span><span>Design</span></div><a href="#contact" class="text-link">↗ View project</a></div></article>
      </div>
    </section>

    <section class="contact section-shell section-pad" id="contact">
      <div class="contact-panel reveal">
        <div><p class="eyebrow">LET'S CONNECT</p><h2>Have a project<br>in <span class="pink">mind?</span> ✿</h2><p class="muted">I’m open to learning opportunities, collaborations, and meaningful conversations. Send me a message!</p></div>
        <form id="contact-form">
          <label for="name">Your name</label><input id="name" name="name" type="text" placeholder="Enter your name" required>
          <label for="email">Email address</label><input id="email" name="email" type="email" placeholder="you@example.com" required>
          <label for="message">Message</label><textarea id="message" name="message" rows="4" placeholder="Write your message..." required></textarea>
          <button class="button button-primary" type="submit">Send a message ↗</button>
          <p class="form-note" id="form-note">This form opens your email app to send the message.</p>
        </form>
      </div>
    </section>

    <section class="guestbook section-shell section-pad" id="guestbook">
      <div class="section-heading reveal">
        <p class="eyebrow">A LITTLE SPACE FOR YOUR WORDS</p>
        <h2><span class="flower">✿</span> Guestbook <span class="flower">✿</span></h2>
        <p class="muted">Leave a message, feedback, or a little encouragement!</p>
      </div>

      <?php if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
        <p class="guestbook-alert success" role="status">Your message has been posted. Thank you for leaving a note! ♡</p>
      <?php elseif (isset($_GET['error'])): ?>
        <p class="guestbook-alert error" role="alert">Please check your name and message, then try again.</p>
      <?php endif; ?>

      <div class="guestbook-layout">
        <form class="guestbook-form reveal" action="send-message.php" method="POST">
          <h3>Write a message <span class="pink">♡</span></h3>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['guestbook_token'], ENT_QUOTES, 'UTF-8') ?>">
          <label for="guest-name">Your name</label>
          <input id="guest-name" name="name" type="text" maxlength="60" placeholder="Enter your name" required>
          <label for="guest-message">Your message</label>
          <textarea id="guest-message" name="message" rows="5" maxlength="500" placeholder="Write something nice..." required></textarea>
          <div class="guestbook-form-bottom">
            <span>Maximum 500 characters</span>
            <button class="button button-primary" type="submit">Post message ♡</button>
          </div>
          <div class="website-field" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>
          <p class="form-note">Your message will be visible to everyone who visits this portfolio.</p>
        </form>

        <div class="guestbook-feed reveal">
          <div class="guestbook-feed-heading">
            <h3>Recent messages</h3>
            <span class="message-count"><?= count($guestbookMessages) ?> posted</span>
          </div>
          <?php if ($guestbookError): ?>
            <div class="empty-messages">
              <span>✿</span>
              <p>Guestbook database is not connected yet.</p>
              <small>Import database.sql and check config/database.php to activate messages.</small>
            </div>
          <?php elseif (count($guestbookMessages) === 0): ?>
            <div class="empty-messages">
              <span>✿</span>
              <p>No messages yet. Be the first to leave a note!</p>
            </div>
          <?php else: ?>
            <?php foreach ($guestbookMessages as $entry): ?>
              <article class="guest-message">
                <div class="guest-avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($entry['name'], 0, 1)), ENT_QUOTES, 'UTF-8') ?></div>
                <div class="guest-message-content">
                  <div class="guest-message-meta">
                    <strong><?= htmlspecialchars($entry['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <time><?= htmlspecialchars(date('M j, Y · g:i A', strtotime($entry['created_at'])), ENT_QUOTES, 'UTF-8') ?></time>
                  </div>
                  <p><?= nl2br(htmlspecialchars($entry['message'], ENT_QUOTES, 'UTF-8')) ?></p>
                  <span class="guest-heart">♡ Thanks for sharing</span>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

  </main>

  <footer><a class="brand" href="#home">YOUR<span>NAME</span><i>✿</i></a><p>Designed with care and a little pink glow. © <span id="year"></span> Your Name</p><a href="#home" class="back-top">Back to top ↑</a></footer>
  <script src="script.js"></script>
</body>
</html>
