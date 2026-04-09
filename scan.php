<?php
function formatSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

function getFileType($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $types = [
        'exe' => 'Executable',
        'bat' => 'Batch File',
        'com' => 'Command File',
        'scr' => 'Screen Saver',
        'pif' => 'Program Information File',
        'vbs' => 'VBScript',
        'js' => 'JavaScript',
        'jar' => 'Java Archive',
        'pdf' => 'PDF Document',
        'doc' => 'Word Document',
        'docx' => 'Word Document',
        'xls' => 'Excel Spreadsheet',
        'xlsx' => 'Excel Spreadsheet',
        'ppt' => 'PowerPoint Presentation',
        'pptx' => 'PowerPoint Presentation',
        'txt' => 'Text File',
        'jpg' => 'JPEG Image',
        'png' => 'PNG Image',
        'gif' => 'GIF Image',
        'mp4' => 'MP4 Video',
        'avi' => 'AVI Video',
        'mp3' => 'MP3 Audio',
        'zip' => 'ZIP Archive',
        'rar' => 'RAR Archive',
    ];
    return isset($types[$ext]) ? $types[$ext] : 'Unknown';
}

function scanDirectory($dir, &$files = [], $level = 0) {
    if ($level > 10) return; // Prevent deep recursion
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $files[] = [
                'path' => $file->getPathname(),
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'type' => getFileType($file->getFilename()),
                'modified' => date('Y-m-d H:i:s', $file->getMTime()),
            ];
        }
    }
}

$path = isset($_POST['path']) ? trim($_POST['path']) : '';
$files = [];

if ($path && is_dir($path)) {
    scanDirectory($path, $files);
} elseif ($path) {
    echo "<p>Invalid path: $path</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .suspicious { background-color: #ffe6e6; }
        .back-link { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Scanner</a>
        <h1>Scan Results for: <?php echo htmlspecialchars($path); ?></h1>
        
        <?php if (empty($files)): ?>
            <p>No files found or invalid path.</p>
        <?php else: ?>
            <p>Total files: <?php echo count($files); ?></p>
            <table>
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Last Modified</th>
                        <th>Path</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr class="<?php echo in_array(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)), ['exe', 'bat', 'com', 'scr', 'pif', 'vbs', 'js', 'jar']) ? 'suspicious' : ''; ?>">
                            <td><?php echo htmlspecialchars($file['name']); ?></td>
                            <td><?php echo htmlspecialchars($file['type']); ?></td>
                            <td><?php echo formatSize($file['size']); ?></td>
                            <td><?php echo htmlspecialchars($file['modified']); ?></td>
                            <td><?php echo htmlspecialchars($file['path']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>