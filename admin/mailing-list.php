<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_admin();

$connection = db();

function plain_response(string $value): never
{
    header('Content-Type: text/plain');
    echo $value;
    exit;
}

if ($connection && isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="dib-mailing-list.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id', 'email', 'firstname', 'lastname', 'jobtitle', 'company', 'region', 'level', 'subscribed', 'unsubscribed']);
    $result = $connection->query('SELECT id, email, firstname, lastname, jobtitle, company, region, level, subscribed, unsubscribed FROM users ORDER BY id');
    while ($row = $result->fetch_assoc()) {
        fputcsv($out, $row);
    }
    exit;
}

if ($connection && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        if ($id <= 0 || !$email) {
            plain_response('error');
        }

        $firstname = clean_text((string) ($_POST['firstname'] ?? ''), 50);
        $lastname = clean_text((string) ($_POST['lastname'] ?? ''), 50);
        $jobtitle = clean_text((string) ($_POST['jobtitle'] ?? ''), 100);
        $company = clean_text((string) ($_POST['company'] ?? ''), 120);
        $region = clean_text((string) ($_POST['region'] ?? ''), 20);
        $level = clean_text((string) ($_POST['level'] ?? ''), 50);
        $subscribed = clean_text((string) ($_POST['subscribed'] ?? ''), 30);
        $unsubscribed = clean_text((string) ($_POST['unsubscribed'] ?? ''), 30);

        $stmt = $connection->prepare('UPDATE users SET email=?, firstname=?, lastname=?, jobtitle=?, company=?, region=?, level=?, subscribed=?, unsubscribed=? WHERE id=?');
        $stmt->bind_param('sssssssssi', $email, $firstname, $lastname, $jobtitle, $company, $region, $level, $subscribed, $unsubscribed, $id);
        $stmt->execute();
        plain_response('success');
    }

    if ($action === 'remove') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            plain_response('error');
        }
        $stmt = $connection->prepare('DELETE FROM users WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        plain_response('success');
    }

    if ($action === 'add') {
        $email = filter_var((string) ($_POST['newemail'] ?? ''), FILTER_VALIDATE_EMAIL);
        if ($email) {
            $firstname = clean_text((string) ($_POST['newfirstname'] ?? ''), 50);
            $lastname = clean_text((string) ($_POST['newlastname'] ?? ''), 50);
            $jobtitle = clean_text((string) ($_POST['newjobtitle'] ?? ''), 100);
            $company = clean_text((string) ($_POST['newcompany'] ?? ''), 120);
            $region = clean_text((string) ($_POST['newregion'] ?? ''), 20);
            $level = clean_text((string) ($_POST['newlevel'] ?? ''), 50);
            $subscribed = clean_text((string) ($_POST['newsubscribed'] ?? date('YmdHis')), 30);
            $unsubscribed = clean_text((string) ($_POST['newunsubscribed'] ?? '0'), 30);
            $stmt = $connection->prepare('INSERT INTO users (email, firstname, lastname, jobtitle, company, region, level, subscribed, unsubscribed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssssss', $email, $firstname, $lastname, $jobtitle, $company, $region, $level, $subscribed, $unsubscribed);
            $stmt->execute();
        }
        redirect_to('mailing-list.php');
    }
}

admin_header('Mailing List');
?>
<h1>Mailing list</h1>
<?php if (!$connection): ?>
  <p class="notice">The mailing list database is unavailable.</p>
<?php else: ?>
  <?php
  $result = $connection->query('SELECT id, email, firstname, lastname, jobtitle, company, region, level, subscribed, unsubscribed FROM users ORDER BY id');
  $rows = $result->fetch_all(MYSQLI_ASSOC);
  $emailList = [];
  foreach ($rows as $row) {
      if ((string) ($row['unsubscribed'] ?? '0') === '0' || (string) ($row['unsubscribed'] ?? '') === '') {
          $emailList[] = (string) $row['email'];
      }
  }
  $emailListString = implode(';', $emailList);
  $csrf = csrf_token();
  ?>

  <div class="button-row">
    <a class="button outline" href="mailing-list.php?export=1">Export CSV</a>
  </div>

  <div class="legacy-table-wrap">
    <table id="users" class="legacy-users-table">
      <tr>
        <th>ID</th>
        <th>Email</th>
        <th>FirstName</th>
        <th>LastName</th>
        <th>JobTitle</th>
        <th>Company</th>
        <th>Region</th>
        <th>Level</th>
        <th>Subscribed</th>
        <th>Unsubscribed</th>
        <th></th>
        <th></th>
      </tr>
      <?php foreach ($rows as $row): ?>
        <tr data-id="<?php echo e((string) $row['id']); ?>">
          <td class="legacy-id-cell"><label class="legacy-id"><?php echo e((string) $row['id']); ?></label></td>
          <td class="legacy-email-cell"><input type="email" name="email" size="30" value="<?php echo e((string) $row['email']); ?>"></td>
          <td class="legacy-short-cell"><input type="text" name="firstname" size="10" value="<?php echo e((string) $row['firstname']); ?>"></td>
          <td class="legacy-short-cell"><input type="text" name="lastname" size="10" value="<?php echo e((string) $row['lastname']); ?>"></td>
          <td class="legacy-short-cell"><input type="text" name="jobtitle" size="10" value="<?php echo e((string) $row['jobtitle']); ?>"></td>
          <td class="legacy-short-cell"><input type="text" name="company" size="10" value="<?php echo e((string) $row['company']); ?>"></td>
          <td class="legacy-region-cell"><input type="text" name="region" size="3" value="<?php echo e((string) $row['region']); ?>"></td>
          <td class="legacy-number-cell"><input type="number" name="level" min="1" max="5" value="<?php echo e((string) $row['level']); ?>"></td>
          <td class="legacy-date-cell"><input type="text" name="subscribed" size="14" value="<?php echo e((string) $row['subscribed']); ?>"></td>
          <td class="legacy-date-cell"><input type="text" name="unsubscribed" size="14" value="<?php echo e((string) $row['unsubscribed']); ?>"></td>
          <td><button type="button" class="save-btn">Save</button></td>
          <td><button type="button" class="remove-btn">Remove</button></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <br>
  <form method="post" class="legacy-add-form">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>">
    <input type="hidden" name="action" value="add">
    <div class="legacy-table-wrap">
      <table class="legacy-users-table">
        <tr>
          <td class="legacy-id-cell"><label class="legacy-id">ID</label></td>
          <td class="legacy-email-cell"><input type="email" size="30" name="newemail" placeholder="Email" required></td>
          <td class="legacy-short-cell"><input type="text" size="10" name="newfirstname" placeholder="FirstName"></td>
          <td class="legacy-short-cell"><input type="text" size="10" name="newlastname" placeholder="LastName"></td>
          <td class="legacy-short-cell"><input type="text" size="10" name="newjobtitle" placeholder="JobTitle"></td>
          <td class="legacy-short-cell"><input type="text" size="10" name="newcompany" placeholder="Company"></td>
          <td class="legacy-region-cell"><input type="text" size="3" name="newregion" value="QLD"></td>
          <td class="legacy-number-cell"><input type="number" min="1" max="5" name="newlevel" value="2"></td>
          <td class="legacy-date-cell"><input type="text" size="14" name="newsubscribed" value="<?php echo e(date('YmdHis')); ?>"></td>
          <td class="legacy-date-cell"><input type="text" size="14" name="newunsubscribed" value="0"></td>
          <td><button type="submit">Add Record</button></td>
        </tr>
      </table>
    </div>
  </form>

  <br>
  <table class="legacy-copy-table">
    <tr>
      <td><button type="button" onclick="copyEmailList()">Copy</button></td>
      <td>Then paste into email from info@defenceinbusiness.com</td>
      <td><button type="button" onclick="refreshEmailList()">Update Email List</button></td>
    </tr>
  </table>
  <textarea id="emailList" rows="10" cols="50"><?php echo e($emailListString); ?></textarea>

  <br><br>
  <table class="legacy-copy-table">
    <tr>
      <td><button type="button" onclick="copyUnsubText()">Copy</button></td>
      <td>Then at the end of the message state:</td>
    </tr>
  </table>
  <textarea id="unsubtext" rows="3" cols="50">To unsubscribe visit https://defenceinbusiness.com/unsubscribe.php</textarea>

  <script>
    const csrfToken = <?php echo json_encode($csrf); ?>;

    function markEdited(input) {
      input.style.backgroundColor = "#FFCCCB";
    }

    function rowValue(row, name) {
      return row.querySelector(`[name="${name}"]`).value;
    }

    function postAction(data) {
      data.append("csrf", csrfToken);
      return fetch("mailing-list.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams(data).toString()
      }).then((response) => response.text());
    }

    function refreshEmailList() {
      const emails = Array.from(document.querySelectorAll("#users tr[data-id]"))
        .filter((row) => {
          const unsubscribed = rowValue(row, "unsubscribed").trim();
          return unsubscribed === "" || unsubscribed === "0";
        })
        .map((row) => rowValue(row, "email").trim())
        .filter(Boolean);
      document.getElementById("emailList").value = emails.join(";");
    }

    function copyEmailList() {
      refreshEmailList();
      document.getElementById("emailList").select();
      document.execCommand("copy");
    }

    function copyUnsubText() {
      document.getElementById("unsubtext").select();
      document.execCommand("copy");
    }

    document.querySelectorAll(".legacy-users-table input").forEach((input) => {
      input.addEventListener("input", () => markEdited(input));
    });

    document.getElementById("users").addEventListener("click", (event) => {
      const button = event.target.closest("button");
      if (!button) return;

      const row = button.closest("tr[data-id]");
      if (!row) return;

      if (button.classList.contains("save-btn")) {
        const data = new FormData();
        data.append("action", "update");
        data.append("id", row.dataset.id);
        ["email", "firstname", "lastname", "jobtitle", "company", "region", "level", "subscribed", "unsubscribed"].forEach((name) => {
          data.append(name, rowValue(row, name));
        });
        postAction(data).then((result) => {
          if (result.trim() === "success") {
            row.querySelectorAll("input").forEach((input) => input.style.backgroundColor = "transparent");
            refreshEmailList();
          } else {
            alert("Failed to update record " + row.dataset.id + ".");
          }
        });
      }

      if (button.classList.contains("remove-btn")) {
        const data = new FormData();
        data.append("action", "remove");
        data.append("id", row.dataset.id);
        postAction(data).then((result) => {
          if (result.trim() === "success") {
            row.remove();
            refreshEmailList();
          } else {
            alert("Failed to remove record " + row.dataset.id + ".");
          }
        });
      }
    });
  </script>
<?php endif; ?>
<?php admin_footer(); ?>
