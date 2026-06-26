<?php
$galleryDir = __DIR__ . '/assets/uploads/gallery';
$galleryUrl = 'assets/uploads/gallery/';
$images = [];
if (is_dir($galleryDir)) {
    foreach (scandir($galleryDir) as $file) {
        if (preg_match('/\.(jpe?g|png|gif|webp|jfif)$/i', $file)) {
            $images[] = $file;
        }
    }
}
sort($images);
?>
<!doctype html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Past Events | Defence in Business</title>
  <meta name="description" content="Photos, testimonials and recent event themes from Defence in Business professional development and networking events.">
  <link rel="icon" href="assets/images/dib-clear.ico">
  <link rel="stylesheet" href="assets/css/site.css?v=20260618-3">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <nav class="nav" aria-label="Main navigation">
      <a class="brand" href="index.html"><img src="assets/images/DiB-long.png" alt="Defence in Business"></a>
      <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false">Menu</button>
      <ul class="nav-links" data-nav-links>
        <li><a href="index.html">Home</a></li>
        <li><a href="index.html#events">Events</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="committee.html">Committee</a></li>
        <li><a aria-current="page" href="events.php">Past Events</a></li>
        <li><a href="index.html#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main id="main">
    <section class="hero" style="--hero-image:url('assets/images/wideangle.jpg')">
      <div class="hero-inner">
        <p class="eyebrow">Past events</p>
        <h1>Professional conversations that keep moving after the room clears.</h1>
        <p class="hero-copy">DiB events bring presenters, employers, veterans, Defence industry, government and support organisations together for professional development and practical networking.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <h2>Recent themes</h2>
        <div class="grid three">
          <article class="card"><div class="card-body"><h3>Veteran leadership</h3><p>Leadership, transition and the value Defence experience brings to civilian organisations.</p></div></article>
          <article class="card"><div class="card-body"><h3>Defence industry</h3><p>Connecting industry partners, SMEs, primes and people interested in the broader Defence ecosystem.</p></div></article>
          <article class="card"><div class="card-body"><h3>Community support</h3><p>Creating space for veteran charities, families, friends and supporters to meet and collaborate.</p></div></article>
        </div>
        <div class="button-row">
          <a class="button outline" href="https://www.eventbrite.com.au/o/defence-in-business-28209412233">See DiB on Eventbrite</a>
        </div>
      </div>
    </section>

    <section class="section soft">
      <div class="container">
        <p class="eyebrow">Gallery</p>
        <h2>Photos from DiB events</h2>
        <?php if ($images): ?>
          <div class="gallery">
            <?php foreach ($images as $image): ?>
              <img src="<?php echo htmlspecialchars($galleryUrl . $image, ENT_QUOTES, 'UTF-8'); ?>" alt="Defence in Business event photo">
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="notice">Gallery photos will appear here after they are uploaded in Admin.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <p class="eyebrow">Testimonials</p>
        <h2>What attendees say</h2>
        <div class="grid two" data-testimonials>
          <div class="notice">Loading testimonials...</div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div><strong>Defence in Business</strong><br>Connecting business and those who have served their nation.</div>
      <div class="footer-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="committee.html">Committee</a><a href="privacy.html">Privacy</a></div>
      <div class="footer-links"><a href="https://www.linkedin.com/company/defence-in-business/">LinkedIn</a><a href="https://www.facebook.com/defenceinbusiness">Facebook</a></div>
    </div>
  </footer>
  <script src="assets/js/site.js?v=20260618-3"></script>
</body>
</html>
