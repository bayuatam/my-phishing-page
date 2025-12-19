<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $imageData = $data['image'];

    // Simpan foto ke server
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = str_replace(' ', '+', $imageData);
    $imageData = base64_decode($imageData);
    $file = 'uploads/' . uniqid() . '.png';
    file_put_contents($file, $imageData);

    echo 'Photo received and saved successfully';
}
?>