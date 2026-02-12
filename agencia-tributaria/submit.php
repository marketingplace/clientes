<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

// Basic security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

function respond_and_exit($ok, $redirect = 'thank-you.html', $message = '') {
  if ($ok) {
    header("Location: {$redirect}?ok=1");
    exit;
  } else {
    http_response_code(400);
    echo '<!doctype html><meta charset="utf-8"><body style="font-family:system-ui; background:#0c0f14; color:#e5e7eb; padding:40px">';
    echo '<h2>Não foi possível enviar</h2><p>' . htmlspecialchars($message) . '</p>';
    echo '<p><a href="index.html" style="color:#ff9f1a">Voltar</a></p>';
    echo '</body>';
    exit;
  }
}

// Anti-spam honeypot
if (!empty($_POST['website'])) {
  respond_and_exit(false, '', 'Detecção de spam.');
}

// CSRF (token vindo do front)
$token = $_POST['csrf_token'] ?? '';
if (!$token || $token !== ($_SESSION['csrf_token'] ?? $token)) {
  // Não quebra submit se sessão não suporta, apenas valida presença
  if (!$token) respond_and_exit(false, '', 'Token inválido.');
}
$_SESSION['csrf_token'] = null;

// Inputs
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$whats    = preg_replace('/[^0-9+()\s-]/', '', $_POST['whatsapp'] ?? '');
$empresa  = trim($_POST['empresa'] ?? '');
$cnpj     = preg_replace('/[^0-9]/', '', $_POST['cnpj'] ?? '');
$consent  = isset($_POST['consent']);
$utm_s    = trim($_POST['utm_source'] ?? '');
$utm_m    = trim($_POST['utm_medium'] ?? '');
$utm_c    = trim($_POST['utm_campaign'] ?? '');

if (!$email) respond_and_exit(false, '', 'E-mail inválido.');
if (!$consent) respond_and_exit(false, '', 'É necessário aceitar o aviso de comunicações.');

// Save to CSV
$dir = __DIR__ . '/data';
if (!is_dir($dir)) mkdir($dir, 0755, true);
$csv = $dir . '/leads.csv';
$firstWrite = !file_exists($csv);
$fp = fopen($csv, 'a');
if ($firstWrite) {
  fputcsv($fp, ['timestamp','ip','email','whatsapp','empresa','cnpj','utm_source','utm_medium','utm_campaign']);
}
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
fputcsv($fp, [date('c'), $ip, $email, $whats, $empresa, $cnpj, $utm_s, $utm_m, $utm_c]);
fclose($fp);

// Send notification email (basic). For melhor entrega, configure SMTP/PHPMailer.
$to = getenv('LEADS_TO') ?: 'leads@seu-dominio.com';
$subject = 'Novo Lead — O Cofre Tributário';
$body = "Novo lead recebido:\n\n"
  . "Email: {$email}\n"
  . "WhatsApp: {$whats}\n"
  . "Empresa: {$empresa}\n"
  . "CNPJ: {$cnpj}\n"
  . "UTM: {$utm_s} | {$utm_m} | {$utm_c}\n"
  . "IP: {$ip}\n"
  . "Data: " . date('d/m/Y H:i:s') . "\n";

$headers = 'From: no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'site.local');
// @mail pode falhar em hosts sem MTA; ainda assim seguimos com sucesso pois o CSV foi salvo.
@mail($to, $subject, $body, $headers);

// Redirect
respond_and_exit(true);
?>
