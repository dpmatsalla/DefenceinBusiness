<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();
admin_header('DiB Admin');
?>
<h1>Admin dashboard</h1>
<div class="grid two">
  <article class="card"><div class="card-body"><h2>Upcoming events</h2><p>Edit Queensland and Victoria event details, images and Eventbrite links.</p><a class="button primary" href="events.php">Manage events</a></div></article>
  <article class="card"><div class="card-body"><h2>Mailing list</h2><p>View subscribers, copy active addresses and export a CSV.</p><a class="button primary" href="mailing-list.php">Manage mailing list</a></div></article>
  <article class="card"><div class="card-body"><h2>Gallery</h2><p>Upload photos for the previous-events page. The public page scans this folder automatically.</p><a class="button primary" href="gallery.php">Manage gallery</a></div></article>
  <article class="card"><div class="card-body"><h2>Testimonials</h2><p>Edit the short quotes shown on the homepage and events page.</p><a class="button primary" href="testimonials.php">Manage testimonials</a></div></article>
</div>
<?php admin_footer(); ?>
