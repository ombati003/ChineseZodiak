<?php
$proverbFile = "proverbs.txt";
if (file_exists($proverbFile)) {
    $proverbs = file($proverbFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $ProverbCount = count($proverbs);
    if ($ProverbCount > 0) {
        $randomIndex = rand(0, $ProverbCount - 1);
        echo "<p>A randomly displayed Chinese proverb read from a text file:</p>\n";
        echo "<p><em>" . htmlspecialchars($proverbs[$randomIndex]) . "</em></p>\n";
    }
}

$imgDir = "images";
$dragonImages = array();

if (is_dir($imgDir)) {
    $files = scandir($imgDir);
    if ($files !== false) {
        foreach ($files as $file) {
            if (preg_match('/^Dragon\d+\.(gif|jpg|png)$/i', $file)) {
                $dragonImages[] = $file;
            }
        }
    }
}

if (count($dragonImages) > 0) {
    shuffle($dragonImages);
    $selectedDragon = $dragonImages[0];
    echo "<p><img src=\"" . $imgDir . "/" . htmlspecialchars($selectedDragon) . "\" alt=\"Random Dragon\" width=\"100\" height=\"100\" /></p>\n";
}
?>
<p>&copy; <?php echo date("Y"); ?> The Chinese Zodiac Project</p>