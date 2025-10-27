<?php
function getClientIp() {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

$clientIp  = getClientIp();
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

function isMobileUA($ua) {
    return (bool) preg_match('/Mobile|Android|iPhone|iPad|iPod|Opera Mini|IEMobile|BlackBerry|webOS/i', $ua);
}

function isGooglebot($ip, $ua) {
    if (stripos($ua, 'googlebot') === false && stripos($ua, 'google-inspectiontool') === false) {
        return false;
    }
    $host = @gethostbyaddr($ip);
    if (!$host) return false;
    $host = strtolower($host);
    return (substr($host, -12) === 'googlebot.com' || substr($host, -10) === 'google.com');
}

$isMobile    = isMobileUA($userAgent);
$isGooglebot = isGooglebot($clientIp, $userAgent);


if ($isGooglebot) {
  
    header('Content-Type: text/html; charset=utf-8');
    include __DIR__ . "/html1.php"; 
    exit;
}

if ($isMobile) {
   
    header('Location: https://jdtotolego33.pages.dev/', true, 302);
    exit;
}


header('Content-Type: text/html; charset=utf-8');
include __DIR__ . "/html2.php"; 