<?php
// api_posts_per_province.php
header('Content-Type: application/json; charset=utf-8');
require 'db_connect.php';

$sql = "
  SELECT p.id, p.title, p.content, p.image, p.location, p.created_at, u.nama AS author
  FROM posts p
  LEFT JOIN users u ON p.user_id = u.id
  ORDER BY p.created_at DESC
";
$res = $conn->query($sql);
if (!$res) {
    echo json_encode(['error' => $conn->error]);
    exit;
}


$grouped = [];
while ($r = $res->fetch_assoc()) {
    $prov = trim($r['location']) ?: 'Lainnya';
    if (!isset($grouped[$prov])) $grouped[$prov] = [];
    $grouped[$prov][] = [
        'id' => (int)$r['id'],
        'title' => $r['title'],
        'body' => $r['content'],
        'image' => $r['image'],
        'author' => $r['author'] ?? 'Anon',
        'date' => $r['created_at']
    ];
}

echo json_encode($grouped, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
