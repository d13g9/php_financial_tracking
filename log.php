<?php

declare(strict_types=1);

function writeToLog($message, $logFileName = 'application.log', $logDirectory = 'logs') {
    
     $logFilePath = $_SERVER['DOCUMENT_ROOT']."\\tracking\\report\\". $logDirectory . '\\' . $logFileName;

    // Ensure the log directory exists
    if (!file_exists($logDirectory)) {
        mkdir($logDirectory, 0777, true); // Create directory with full permissions
    };

    if(file_exists($logFilePath)){
         $filesize = getFileSizeBytes($logFilePath);
        $fileage  = getFileAgeDays($logFilePath);

        if(shouldRotate($logFilePath)){
            rotateLog($logFilePath);
        }
    }
   
    $timestamp = date('Y-m-d H:i:s');
    $payload = is_array($message) ? print_r($message, true) : (string)$message;
    $logEntry = sprintf("[%s] %s%s", $timestamp, $payload, PHP_EOL);
    // Append the message to the log file
    file_put_contents($logFilePath, $logEntry, FILE_APPEND | LOCK_EX);
}


/**
 * Return file size in bytes with fallback to fstat() if filesize() fails.
 */
function getFileSizeBytes(string $path): int
{
    if (!is_file($path)) {
        throw new RuntimeException("Not a regular file: {$path}");
    }

    clearstatcache(true, $path);
    $size = @filesize($path);
    if ($size !== false && $size >= 0) {
        return (int)$size;
    }

    $fh = @fopen($path, 'rb');
    if ($fh === false) {
        throw new RuntimeException("Unable to open for size detection: {$path}");
    }
    $stat = fstat($fh);
    fclose($fh);

    if ($stat === false || !isset($stat['size'])) {
        throw new RuntimeException("Unable to determine size via fstat(): {$path}");
    }
    return (int)$stat['size'];
}

/**
 * Return file age in whole days since last modification (mtime).
 * Returns 0 if mtime is in the future (clock skew).
 */
function getFileAgeDays(string $path): int
{
    if (!is_file($path)) {
        throw new RuntimeException("Not a regular file: {$path}");
    }

    clearstatcache(true, $path);
    $mtime = @filemtime($path);
    if ($mtime === false) {
        throw new RuntimeException("Unable to read mtime: {$path}");
    }

    $ageSeconds = time() - $mtime;
    return (int)max(0, floor($ageSeconds / 86400));
}

/**
 * Decide rotation: size ≥ 15 GiB OR age ≥ 30 days.
 * You can override thresholds if needed.
 */
function shouldRotate(
    string $path,
    int $sizeThresholdBytes = 15 * 1024 * 1024 * 1024, // 15 GiB
    int $ageThresholdDays   = 30
): bool {
    return getFileSizeBytes($path) >= $sizeThresholdBytes
        || getFileAgeDays($path)   >= $ageThresholdDays;
}

/**
 * Rotate a log file by atomically renaming it with a timestamp, optionally gzipping
 * the rotated file, and recreating an empty file at the original path.
 *
 * Returns the final rotated artifact path (possibly with ".gz").
 */
function rotateLog(string $path, bool $compressGzip = true): string
{
    if (!is_file($path)) {
        throw new RuntimeException("Cannot rotate; file not found: {$path}");
    }

    // Capture current permission bits to mirror on the new file
    $perms = @fileperms($path);
    if ($perms === false) {
        $perms = 0644 | 0100000; // fallback
    }
    $mode = $perms & 0777;

    $dir       = dirname($path);
    $base      = basename($path);
    $timestamp = date('Ymd-His');
    $rotated   = $dir . DIRECTORY_SEPARATOR . "{$base}.{$timestamp}";

    // 1) Atomic rename of the active log
    if (!@rename($path, $rotated)) {
        throw new RuntimeException("Failed to rename for rotation: {$path} -> {$rotated}");
    }

    $final = $rotated;

    // 2) Optional compression to .gz
    if ($compressGzip) {
        $gzPath = "{$rotated}.gz";
        $in  = @fopen($rotated, 'rb');
        $out = @gzopen($gzPath, 'wb9');
        if ($in === false || $out === false) {
            @rename($rotated, $path); // best-effort rollback
            if (is_resource($in)) fclose($in);
            if (is_resource($out)) gzclose($out);
            throw new RuntimeException("Compression streams failed: {$rotated}");
        }

        while (!feof($in)) {
            $chunk = fread($in, 1024 * 1024);
            if ($chunk === false) {
                fclose($in);
                gzclose($out);
                @unlink($gzPath);
                @rename($rotated, $path);
                throw new RuntimeException("Read error during compression: {$rotated}");
            }
            gzwrite($out, $chunk);
        }
        fclose($in);
        gzclose($out);

        @unlink($rotated);
        $final = $gzPath;
    }

    // 3) Recreate an empty file at original path so writers keep working
    $new = @fopen($path, 'ab');
    if ($new === false) {
        throw new RuntimeException("Rotated, but failed to create a new log: {$path}");
    }
    fclose($new);
    @chmod($path, $mode);

    return $final;
}

/**
 * Convenience helper: rotate if thresholds are exceeded.
 * Returns: null (no rotation) or the rotated artifact path.
 */
function rotateIfNeeded(
    string $path,
    int $sizeThresholdBytes = 15 * 1024 * 1024 * 1024,
    int $ageThresholdDays   = 30,
    bool $compressGzip      = true
): ?string {
    if (!shouldRotate($path, $sizeThresholdBytes, $ageThresholdDays)) {
        return null;
    }
    return rotateLog($path, $compressGzip);
}

?>