<?php
declare(strict_types=1);
require dirname(__DIR__) . '/helpers.php';
header('Content-Type: text/html; charset=UTF-8');
header('X-PHP-Lab-Day: Day05');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");

require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/src/MessageRepository.php';
use App\MessageRepository;

$sessionDirectory = dirname(__DIR__) . '/storage/sessions';
if (!is_dir($sessionDirectory)) { mkdir($sessionDirectory, 0700, true); }
session_save_path($sessionDirectory);
session_name('php_lab_day05');
session_start(['use_strict_mode' => 1, 'cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
$data = cleanContact([]);
$errors = [];

$repository = null;
$messages = [];
$databaseError = null;
try {
    $repository = new MessageRepository(connectDatabase());
    $messages = $repository->all();
} catch (Throwable $exception) {
    error_log('Contact database: ' . $exception->getMessage());
    $databaseError = 'MySQL is not ready. Start MySQL in XAMPP, import database/setup.sql using phpMyAdmin if needed, and check config.php.';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $data = cleanContact($_POST);
    $errors = validateContact($data);
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $errors['form'] = 'The form token is invalid or expired. Refresh the page and try again.';
        http_response_code(403);
    } elseif ($errors) {
        http_response_code(422);
    } elseif ($repository === null) {
        $errors['form'] = $databaseError;
        http_response_code(503);
    } else {
        try {
            $repository->save($data);
            $_SESSION['success'] = 'Your message was saved successfully. It appears in the table below.';
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: index.php', true, 303);
            exit;
        } catch (Throwable $exception) {
            error_log('Contact save: ' . $exception->getMessage());
            $errors['form'] = 'Unable to save the message. Check the database connection and try again.';
            http_response_code(503);
        }
    }
}

?>
<!doctype html>
<html lang="en" dir="ltr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Day 5: Contact Form</title><link rel="stylesheet" href="style.css"></head>
<body><main>

<?php if ($success): ?><div class="notice" role="status"><?= e($success) ?></div><?php endif; ?>
<?php if ($databaseError): ?><div class="notice error" role="alert"><?= e($databaseError) ?></div><?php endif; ?>
<section><h2>New Message</h2>

<?php if (isset($errors['form'])): ?><div class="notice error" role="alert"><?= e($errors['form']) ?></div><?php elseif ($errors): ?><div class="notice error" role="alert">Please check the highlighted fields below.</div><?php endif; ?>
<form method="post" action="index.php" novalidate>
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<?php foreach (['name' => ['Name', 'text', 100], 'email' => ['Email', 'email', 254], 'subject' => ['Subject', 'text', 150], 'message' => ['Message', 'textarea', 5000]] as $key => [$label, $type, $max]): ?>
<label for="<?= $key ?>"><?= e($label) ?></label>
<?php if ($type === 'textarea'): ?>
<textarea id="<?= $key ?>" name="<?= $key ?>" maxlength="<?= $max ?>" required aria-invalid="<?= isset($errors[$key]) ? 'true' : 'false' ?>" aria-describedby="<?= $key ?>-hint"><?= e($data[$key]) ?></textarea>
<?php else: ?>
<input id="<?= $key ?>" name="<?= $key ?>" type="<?= $type ?>" maxlength="<?= $max ?>" required value="<?= e($data[$key]) ?>" aria-invalid="<?= isset($errors[$key]) ? 'true' : 'false' ?>" aria-describedby="<?= $key ?>-hint" <?= $key === 'email' ? 'dir="ltr" autocomplete="email"' : ($key === 'name' ? 'autocomplete="name"' : '') ?>>
<?php endif; ?>
<small id="<?= $key ?>-hint" class="<?= isset($errors[$key]) ? 'error' : '' ?>"><?= e($errors[$key] ?? ($key === 'message' ? 'Between 10 and 5000 characters' : 'Maximum: ' . $max . ' characters')) ?></small>
<?php endforeach; ?>
<button type="submit" <?= $repository === null ? 'disabled' : '' ?>>Save Message</button>
</form>

</section>
<section><h2>Saved Messages</h2>
<div class="table-wrap"><table><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Created At (UTC)</th></tr></thead><tbody>
<?php foreach ($messages as $message): ?><tr>
<td><?= e($message['id']) ?></td><td><?= e($message['name']) ?></td><td dir="ltr"><?= e($message['email']) ?></td>
<td><?= e($message['subject']) ?></td><td class="message"><?= e($message['message']) ?></td><td dir="ltr"><?= e($message['created_at']) ?></td>
</tr><?php endforeach; ?>
<?php if (!$messages): ?><tr><td colspan="6"><?= $repository === null ? 'Set up the database connection first.' : 'No messages yet. Send your first message using the form.' ?></td></tr><?php endif; ?>
</tbody></table></div></section>
</main></body></html>
