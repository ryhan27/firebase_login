<?php

header('Content-Type: application/json');

function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function getAccessToken($serviceAccountPath) {
    if (!file_exists($serviceAccountPath)) {
        throw new Exception('File service-account.json tidak ditemukan.');
    }

    $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);
    $now = time();
    $header = base64UrlEncode(json_encode([
        'alg' => 'RS256',
        'typ' => 'JWT'
    ]));

    $claimSet = base64UrlEncode(json_encode([
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600
    ]));

    $signatureInput = $header . '.' . $claimSet;
    $signature = ''; openssl_sign($signatureInput, $signature, $serviceAccount['private_key'], OPENSSL_ALGO_SHA256);
    $jwt = $signatureInput . '.' . base64UrlEncode($signature);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]));

    $response = curl_exec($ch);
    curl_close($ch);

    $tokenData = json_decode($response, true);
    if (!isset($tokenData['access_token'])) { throw new Exception('Gagal mendapatkan access token: ' . $response);
    }

    return [
        'access_token' => $tokenData['access_token'],
        'project_id' => $serviceAccount['project_id']
    ];
}

function sendFcmNotification($targetType, $targetValue, $title, $body, $data = []) {
    $auth = getAccessToken(__DIR__ . '/service-account.json');
    $url = 'https://fcm.googleapis.com/v1/projects/' . $auth['project_id'] . '/messages:send';

    $message = [
        $targetType => $targetValue,
        'notification' => [
            'title' => $title,
            'body' => $body
        ]
    ];

    if (!empty($data)) {
        $stringData = [];
        foreach ($data as $k => $v) {
            $stringData[(string)$k] = (string)$v;
        }
        $message['data'] = $stringData;
    }

    $payload = json_encode(['message' => $message]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $auth['access_token'],
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'status' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $targetType = $input['target_type'] ?? 'topic';
    $targetValue = $input['target_value'] ?? 'kelas';
    $title = $input['title'] ?? 'Promo Spesial!';
    $body = $input['body'] ?? 'Diskon 50% khusus hari ini.';
    $data = $input['data'] ?? ['kategori' => 'promo'];

    $result = sendFcmNotification($targetType, $targetValue, $title, $body, $data);
    echo json_encode($result, JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()], JSON_PRETTY_PRINT);
}