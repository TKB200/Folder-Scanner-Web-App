<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pen Drive Scanner</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .drive-list { margin-bottom: 20px; }
        .drive-list button { margin: 5px; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pen Drive Scanning Web Application</h1>
        <p>Select a drive or enter a path to scan:</p>
        
        <div class="drive-list">
            <h3>Available Drives:</h3>
            <?php
            // Get list of drives
            $drives = [];
            exec('wmic logicaldisk get name', $output);
            foreach ($output as $line) {
                $line = trim($line);
                if (preg_match('/^[A-Z]:$/', $line)) {
                    $drives[] = $line;
                }
            }
            foreach ($drives as $drive) {
                echo "<button onclick=\"scanDrive('$drive/')\">Scan $drive</button>";
            }
            ?>
        </div>
        
        <form action="scan.php" method="post">
            <label for="path">Or enter custom path:</label><br>
            <input type="text" id="path" name="path" placeholder="e.g., E:/" style="width: 300px; padding: 5px;"><br><br>
            <input type="submit" value="Scan Path">
        </form>
        
        <div id="results"></div>
    </div>

    <script>
        function scanDrive(drive) {
            document.getElementById('path').value = drive;
            document.forms[0].submit();
        }
    </script>
</body>
</html>