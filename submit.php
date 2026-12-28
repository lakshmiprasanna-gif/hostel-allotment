<?php
date_default_timezone_set('Asia/Kolkata');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }

function field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }

$fees = json_decode(file_get_contents(__DIR__ . '/data/fees.json'), true);
$labels = ['name'=>'Full name', 'usn'=>'USN', 'email'=>'Email', 'phone'=>'Phone', 'dob'=>'Date of birth',
    'gender'=>'Gender', 'branch'=>'Branch', 'address'=>'Home address', 'gname'=>'Guardian name',
    'relation'=>'Relation', 'gphone'=>'Guardian phone', 'room'=>'Room type', 'mess'=>'Mess',
    'joining'=>'Joining date'];
$errors = [];
foreach ($labels as $key => $label) {
    if (field($key) === '') $errors[] = "$label is required.";
}

$today = date('Y-m-d');
if (!filter_var(field('email'), FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid.';
if (!preg_match('/^[6-9]\d{9}$/', field('phone'))) $errors[] = 'Phone must be a 10-digit mobile number.';
if (!preg_match('/^[6-9]\d{9}$/', field('gphone')) || field('gphone') === field('phone'))
    $errors[] = 'Guardian phone must be a different 10-digit number.';
if (strlen(field('password')) < 8 || field('password') !== field('confirm'))
    $errors[] = 'Passwords must match and have at least 8 characters.';
if (field('dob') > date('Y-m-d', strtotime('-16 years'))) $errors[] = 'Student must be at least 16.';
if (field('joining') < $today) $errors[] = 'Joining date cannot be in the past.';
if (!isset($fees['room'][field('room')])) $errors[] = 'Room type is not valid.';
if (!isset($fees['mess'][field('mess')])) $errors[] = 'Mess preference is not valid.';
if (field('agree') !== 'yes') $errors[] = 'You must accept the hostel rules.';

$facilities = [];
$chosen = isset($_POST['facility']) && is_array($_POST['facility']) ? $_POST['facility'] : [];
foreach ($fees['facility'] as $item => $cost) {
    if (in_array($item, $chosen, true)) $facilities[$item] = $cost;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Allotment request slip</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
<?php if ($errors): ?>
  <section class="slip"><h1>Request not submitted</h1>
    <ul><?php foreach ($errors as $error) echo '<li>' . e($error) . '</li>'; ?></ul>
    <p><a href="javascript:history.back()">Go back and correct the form</a></p>
  </section>
<?php else:
    $total = $fees['room'][field('room')] + $fees['mess'][field('mess')] + array_sum($facilities);
    $number = 'HST-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
?>
  <section class="slip"><h1>Allotment request slip</h1>
    <p class="success">Your request was submitted successfully.</p>
    <p>Request number <strong><?= e($number) ?></strong>, dated <?= date('d M Y') ?></p>
    <table>
      <?php foreach ($labels as $key => $label) echo "<tr><th>$label</th><td>" . e(field($key)) . '</td></tr>'; ?>
      <tr><th>Facilities</th><td><?= e($facilities ? implode(', ', array_keys($facilities)) : 'None') ?></td></tr>
      <tr><th>Yearly fee</th><td><strong>₹<?= number_format($total) ?></strong></td></tr>
    </table>
    <p><a href="index.html">Submit another request</a></p>
  </section>
<?php endif; ?>
</main>
</body>
</html>
