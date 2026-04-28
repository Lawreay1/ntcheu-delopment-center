<?php
header('Content-Type: application/json');

// safety: prevent directory traversal
$folder = basename($_GET['folder'] ?? '');

$dir = __DIR__ . "/resources/" . $folder;

$files = [];

if (is_dir($dir)) {
    $allowed = ['pdf','jpg','jpeg','png','gif','exe','zip','docx'];

    foreach (scandir($dir) as $file) {
        if ($file === '.' || $file === '..') continue;

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $files[] = [
                "name" => $file,
                "path" => "resources/$folder/$file"
            ];
        }
    }
}

// ALWAYS return JSON
echo json_encode($files);
exit;
?>