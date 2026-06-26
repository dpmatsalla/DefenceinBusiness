<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$items = read_json_file('testimonials.json', []);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $items = [];
    $quotes = $_POST['quote'] ?? [];
    foreach ($quotes as $i => $quote) {
        $quote = clean_text((string) $quote, 500);
        if ($quote === '') {
            continue;
        }
        $items[] = [
            'quote' => $quote,
            'name' => clean_text((string) ($_POST['name'][$i] ?? ''), 120),
            'role' => clean_text((string) ($_POST['role'][$i] ?? ''), 160),
            'published' => !empty($_POST['published'][$i]),
        ];
    }
    write_json_file('testimonials.json', $items);
    $message = 'Testimonials saved.';
}

$items[] = ['quote' => '', 'name' => '', 'role' => '', 'published' => true];
admin_header('Manage Testimonials');
?>
<h1>Manage testimonials</h1>
<?php if ($message): ?><p class="notice"><?php echo e($message); ?></p><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <?php foreach ($items as $i => $item): ?>
    <article class="card">
      <div class="card-body">
        <label>Quote <textarea name="quote[]"><?php echo e((string) ($item['quote'] ?? '')); ?></textarea></label>
        <div class="field-row">
          <label>Name <input name="name[]" value="<?php echo e((string) ($item['name'] ?? '')); ?>"></label>
          <label>Role/org <input name="role[]" value="<?php echo e((string) ($item['role'] ?? '')); ?>"></label>
        </div>
        <label><input type="checkbox" name="published[<?php echo $i; ?>]" <?php echo !empty($item['published']) ? 'checked' : ''; ?>> Published</label>
      </div>
    </article>
  <?php endforeach; ?>
  <button class="button primary" type="submit">Save testimonials</button>
</form>
<?php admin_footer(); ?>
