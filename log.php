<?php
function writeToLog($message, $logFileName = 'application.log', $logDirectory = 'logs') {
    // Ensure the log directory exists
    if (!file_exists($logDirectory)) {
        mkdir($logDirectory, 0777, true); // Create directory with full permissions
    }


    $logFilePath = $logDirectory . '/' . $logFileName;
    $timestamp = date('Y-m-d H:i:s');
    $payload = is_array($message) ? print_r($message, true) : (string)$message;
    $logEntry = sprintf("[%s] %s%s", $timestamp, $payload, PHP_EOL);
    // Append the message to the log file
    file_put_contents($logFilePath, $logEntry, FILE_APPEND | LOCK_EX);
}

// Example usage:

?>