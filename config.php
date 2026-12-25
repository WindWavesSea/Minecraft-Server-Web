<?php
// 此接口中的配置是公开的，切勿在 config.json 中存储密码等敏感信息。
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$content = @file_get_contents(__DIR__ . '/config.json');
if ($content === false || !is_array(json_decode($content, true)) || json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid server configuration']);
    exit;
}
echo $content;
