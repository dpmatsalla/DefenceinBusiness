<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$galleryDir = dirname(__DIR__) . '/assets/uploads/gallery';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'upload' && !empty($_FILES['photo']['tmp_name']) && is_uploaded_file($_FILES['photo']['tmp_name'])) {
        $info = getimagesize($_FILES['photo']['tmp_name']);
        if ($info) {
            $ext = image_type_to_extension($info[2], false) ?: 'jpg';
            $base = preg_replace('/[^a-z0-9-]+/i', '-', pathinfo((string) $_FILES['photo']['name'], PATHINFO_FILENAME));
            $filename = strtolower(trim($base, '-') ?: 'event-photo') . '-' . date('YmdHis') . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], $galleryDir . '/' . $filename);
            $message = 'Photo uploaded.';
        } else {
            $message = 'Upload rejected because the file was not a valid image.';
        }
    }

    if ($action === 'delete') {
        $file = basename((string) ($_POST['file'] ?? ''));
        $path = $galleryDir . '/' . $file;
        if ($file !== '' && is_file($path)) {
            unlink($path);
            $message = 'Photo deleted.';
        }
    }
}

$images = [];
foreach (scandir($galleryDir) ?: [] as $file) {
    if (preg_match('/\.(jpe?g|png|gif|webp|jfif)$/i', $file)) {
        $images[] = $file;
    }
}
sort($images);

admin_header('Manage Gallery');
?>
<h1>Manage gallery</h1>
<?php if ($message): ?><p class="notice"><?php echo e($message); ?></p><?php endif; ?>
<article class="card">
  <div class="card-body">
    <h2>Upload photo</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
      <input type="hidden" name="action" value="upload">
      <label>Photo <input type="file" name="photo" accept="image/*" required></label>
      <button class="button primary" type="submit">Upload</button>
    </form>
  </div>
</article>

<h2>Current photos</h2>
<?php if ($images): ?>
  <div class="gallery">
    <?php foreach ($images as $image): ?>
      <article>
        <img src="../assets/uploads/gallery/<?php echo e($image); ?>" alt="">
        <form method="post">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="file" value="<?php echo e($image); ?>">
          <button class="button outline" type="submit">Delete</button>
        </form>
      </article>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p class="notice">No gallery photos uploaded yet.</p>
<?php endif; ?>
<?php admin_footer(); ?>
