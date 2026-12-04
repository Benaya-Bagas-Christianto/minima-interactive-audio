<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Fast-path HTTP 206 Partial Content untuk file MP3 lokal (<1ms tanpa boot kernel Laravel & tanpa lock session DB)
$reqMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($reqMethod === 'GET' || $reqMethod === 'HEAD') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    if (preg_match('#/api/musics/(\d+)/stream$#', $reqPath, $m)) {
        $audioId = (int) $m[1];
        $mp3Path = __DIR__ . "/audio/{$audioId}.mp3";
        if ($audioId > 0 && is_file($mp3Path) && ($fileSize = filesize($mp3Path)) > 100000) {
            $mtime = filemtime($mp3Path) ?: 0;
            $etag = '"' . dechex($fileSize) . '-' . dechex($mtime) . '"';

            header('Content-Type: audio/mpeg');
            header('Accept-Ranges: bytes');
            header('Cache-Control: public, max-age=86400');
            header('ETag: ' . $etag);

            $rangeHeader = $_SERVER['HTTP_RANGE'] ?? '';
            $start = 0;
            $end = $fileSize - 1;

            if ($rangeHeader !== '' && preg_match('/bytes=(\d*)-(\d*)/i', $rangeHeader, $rm)) {
                if ($rm[1] === '' && $rm[2] !== '') {
                    $suffix = (int) $rm[2];
                    $start = max(0, $fileSize - $suffix);
                } else {
                    $start = ($rm[1] !== '') ? (int) $rm[1] : 0;
                    $end = ($rm[2] !== '') ? min($fileSize - 1, (int) $rm[2]) : ($fileSize - 1);
                }

                if ($start >= $fileSize || $start > $end || $start < 0) {
                    http_response_code(416);
                    header("Content-Range: bytes */{$fileSize}");
                    exit;
                }

                http_response_code(206);
                header("Content-Range: bytes {$start}-{$end}/{$fileSize}");
            } else {
                if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
                    http_response_code(304);
                    exit;
                }
                http_response_code(200);
            }

            $length = ($end - $start) + 1;
            header('Content-Length: ' . $length);

            if ($reqMethod === 'HEAD') {
                exit;
            }

            if (function_exists('ob_get_level')) {
                while (ob_get_level() > 0) {
                    @ob_end_clean();
                }
            }

            $fp = fopen($mp3Path, 'rb');
            if ($fp !== false) {
                if ($start > 0) {
                    fseek($fp, $start);
                }
                $remaining = $length;
                $chunkSize = 65536;
                while ($remaining > 0 && !feof($fp) && !connection_aborted()) {
                    $readLen = ($remaining > $chunkSize) ? $chunkSize : $remaining;
                    $buf = fread($fp, $readLen);
                    if ($buf === false || $buf === '') {
                        break;
                    }
                    echo $buf;
                    $remaining -= strlen($buf);
                }
                fclose($fp);
                exit;
            }
        }
    }
}

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
