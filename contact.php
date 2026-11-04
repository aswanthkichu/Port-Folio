<?php
declare(strict_types=1);

$dbHost = 'localhost';
$dbName = 'portfolio_db';
$dbUser = 'root';
$dbPass = '';
$returnUrl = $portfolioReturnUrl ?? 'index.html#contact';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function renderPage(string $title, string $content, int $status = 200, string $returnUrl = 'index.html#contact'): never
{
    http_response_code($status);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . '</title>';
    echo '<style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;
        padding:24px;background:#0b090a;color:#fff;font:16px/1.6 Arial,sans-serif}
        main{width:min(100%,620px);padding:32px;border:1px solid #ffffff25;border-radius:24px;
        background:linear-gradient(135deg,#ffffff12,#ffffff06);box-shadow:0 20px 60px #0008}
        h1{margin-top:0;color:#ef233c}p{color:#ddd}.btn{display:inline-block;margin-top:14px;
        padding:11px 18px;border-radius:10px;background:#ef233c;color:#fff;text-decoration:none;font-weight:bold}
        li{color:#ffd6dc}
        </style></head><body><main><h1>' . h($title) . '</h1>' . $content .
        '<a class="btn" href="' . h($returnUrl) . '">Return to portfolio</a></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed. Please submit the contact form.');
}

$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$address = trim((string)($_POST['address'] ?? ''));
$message = trim((string)($_POST['query'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) > 100) {
    $errors[] = 'Enter your name (up to 100 characters).';
}
if ($phone === '' || mb_strlen($phone) > 20) {
    $errors[] = 'Enter a phone number (up to 20 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $errors[] = 'Enter a valid email address.';
}
if ($address === '' || mb_strlen($address) > 255) {
    $errors[] = 'Enter your address (up to 255 characters).';
}
if ($message === '') {
    $errors[] = 'Enter your query/message.';
}

if ($errors) {
    $list = '<p>Please correct the following:</p><ul>';
    foreach ($errors as $error) {
        $list .= '<li>' . h($error) . '</li>';
    }
    $list .= '</ul>';
    renderPage('Check your form', $list, 422, $returnUrl);
}

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $statement = $pdo->prepare(
        'INSERT INTO contact_messages (name, phone, email, address, query_message)
         VALUES (:name, :phone, :email, :address, :query_message)'
    );
    $statement->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':address' => $address,
        ':query_message' => $message,
    ]);

    renderPage(
        'Message saved successfully!',
        '<p>Thank you, ' . h($name) . '. Your contact message has been saved to the portfolio database.</p>',
        200,
        $returnUrl
    );
} catch (PDOException $exception) {
    error_log('Portfolio contact form database error: ' . $exception->getMessage());
    renderPage(
        'Could not save your message',
        '<p>There was a database connection or saving error. Check that Apache and MySQL are running, '
        . 'the <code>portfolio_db.contact_messages</code> table exists, and the credentials in '
        . '<code>contact.php</code> are correct.</p>',
        500,
        $returnUrl
    );
}
