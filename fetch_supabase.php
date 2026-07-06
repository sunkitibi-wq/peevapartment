<?php
$ref = getenv('SUPABASE_REF') ?: $_ENV['SUPABASE_REF'];
$token = getenv('SUPABASE_TOKEN') ?: $_ENV['SUPABASE_TOKEN'];
$url = "https://api.supabase.com/v1/projects/$ref/database/query";

$query = "SELECT table_name FROM information_schema.tables WHERE table_schema = 'public';";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['query' => $query]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
]);

$result = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpcode\n";
echo $result . "\n";
