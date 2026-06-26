<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$events = read_json_file('events.json', ['queensland' => [], 'victoria' => []]);
$message = '';
$eventUploadDir = dirname(__DIR__) . '/assets/uploads/events';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!is_dir($eventUploadDir)) {
        mkdir($eventUploadDir, 0755, true);
    }
    foreach (['queensland', 'victoria'] as $key) {
        $events[$key] = [
            'state' => $key === 'queensland' ? 'Queensland' : 'Victoria',
            'city' => clean_text((string) ($_POST[$key . '_city'] ?? ''), 80),
            'title' => clean_text((string) ($_POST[$key . '_title'] ?? ''), 160),
            'date' => clean_text((string) ($_POST[$key . '_date'] ?? ''), 80),
            'venue' => clean_text((string) ($_POST[$key . '_venue'] ?? ''), 120),
            'summary' => clean_text((string) ($_POST[$key . '_summary'] ?? ''), 500),
            'ticketUrl' => clean_text((string) ($_POST[$key . '_ticketUrl'] ?? ''), 300),
            'image' => $events[$key]['image'] ?? '',
            'published' => !empty($_POST[$key . '_published']),
        ];

        if (!empty($_FILES[$key . '_image']['tmp_name']) && is_uploaded_file($_FILES[$key . '_image']['tmp_name'])) {
            $info = getimagesize($_FILES[$key . '_image']['tmp_name']);
            if ($info) {
                $ext = image_type_to_extension($info[2], false) ?: 'jpg';
                $base = $key === 'queensland' ? 'qld-event' : 'vic-event';
                foreach (['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'] as $candidateExt) {
                    $oldPath = $eventUploadDir . '/' . $base . '.' . $candidateExt;
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $filename = $base . '.' . $ext;
                $target = $eventUploadDir . '/' . $filename;
                move_uploaded_file($_FILES[$key . '_image']['tmp_name'], $target);
                $events[$key]['image'] = 'assets/uploads/events/' . $filename;
            }
        }
    }
    write_json_file('events.json', $events);
    $message = 'Event details saved.';
}

admin_header('Manage Events');
?>
<h1>Manage events</h1>
<?php if ($message): ?><p class="notice"><?php echo e($message); ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <?php foreach (['queensland' => 'Queensland', 'victoria' => 'Victoria'] as $key => $label): $event = $events[$key] ?? []; ?>
    <article class="card">
      <div class="card-body">
        <h2><?php echo e($label); ?></h2>
        <div class="field-row">
          <label>City <input name="<?php echo $key; ?>_city" value="<?php echo e((string) ($event['city'] ?? '')); ?>"></label>
          <label>Date <input name="<?php echo $key; ?>_date" value="<?php echo e((string) ($event['date'] ?? '')); ?>"></label>
        </div>
        <label>Title <input name="<?php echo $key; ?>_title" value="<?php echo e((string) ($event['title'] ?? '')); ?>"></label>
        <label>Venue <input name="<?php echo $key; ?>_venue" value="<?php echo e((string) ($event['venue'] ?? '')); ?>"></label>
        <label>Eventbrite URL <input name="<?php echo $key; ?>_ticketUrl" value="<?php echo e((string) ($event['ticketUrl'] ?? '')); ?>"></label>
        <label>Summary <textarea name="<?php echo $key; ?>_summary"><?php echo e((string) ($event['summary'] ?? '')); ?></textarea></label>
        <label>Event image <input type="file" name="<?php echo $key; ?>_image" accept="image/*"></label>
        <label><input type="checkbox" name="<?php echo $key; ?>_published" <?php echo !empty($event['published']) ? 'checked' : ''; ?>> Published</label>
      </div>
    </article>
  <?php endforeach; ?>
  <button class="button primary" type="submit">Save events</button>
</form>
<?php admin_footer(); ?>
