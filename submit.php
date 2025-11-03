<?php
// TODO: add CSRF protection (e.g. verify a token stored in session).

// allow GET or POST (this file will read from the appropriate superglobal)
if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'GET'], true)) {
	http_response_code(405);
	echo '<div class="card-result"><h2>Error</h2><p class="meta">Only GET or POST allowed.</p></div>';
	exit;
}

// pick the incoming source depending on method
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	$src = $_GET;
} else {
	$src = $_POST;
}

function esc($s) { return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }

$fullname = esc($src['fullname'] ?? '');
$email = esc($src['email'] ?? '');
$phone = esc($src['phone'] ?? '');
$dob = esc($src['dob'] ?? '');
$course = esc($src['course'] ?? '');
$about = nl2br(esc($src['about'] ?? ''));

// Simple server-side validation
$errors = [];
if (!$fullname) $errors[] = 'Full name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

if (count($errors) > 0) {
	echo '<div class="card-result"><h2>Validation errors</h2><ul class="meta">';
	foreach ($errors as $e) echo '<li>' . esc($e) . '</li>';
	echo '</ul></div>';
	exit;
}

// If validation passes, display the data formatted
?>


<div class="card-result">
<h2>Registration Submitted</h2>
<p class="meta">Thank you, <strong><?php echo $fullname; ?></strong>. Below are the details you submitted.</p>


<dl>
<dt class="key">Full name:</dt><dd class="value"><?php echo $fullname; ?></dd>
<dt class="key">Email:</dt><dd class="value"><?php echo $email; ?></dd>
<dt class="key">Phone:</dt><dd class="value"><?php echo $phone; ?></dd>
<dt class="key">Date of birth:</dt><dd class="value"><?php echo $dob ?: '-'; ?></dd>
<dt class="key">Course:</dt><dd class="value"><?php echo $course ?: '-'; ?></dd>
<dt class="key">About:</dt><dd class="value"><?php echo $about ?: '-'; ?></dd>
</dl>
</div>


<style>
/* small inline styles so output looks good when injected */
.card-result{background:#fff;padding:16px;border-radius:10px;box-shadow:0 6px 18px rgba(2,6,23,0.04)}
.card-result h2{margin:0 0 8px}
.card-result .meta{color:#6b7280;margin-bottom:12px}
.card-result dl{display:grid;grid-template-columns:140px 1fr;gap:8px 12px}
.card-result dt{font-weight:700;color:#111}
.card-result dd{margin:0}
</style>