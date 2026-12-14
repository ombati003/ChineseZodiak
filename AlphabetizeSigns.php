<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Alphabetize Signs</title>
</head>
<body>
<h1>Alphabetize Chinese Zodiac Signs</h1>
<?php
if (isset($_POST['submit'])) {
    $rawInput = trim($_POST['signs']);
    if ($rawInput === "") {
        echo "<p>Please enter the 12 zodiac signs separated by commas.</p>\n";
    } else {
        $parts = explode(",", $rawInput);
        $signs = array();
        foreach ($parts as $sign) {
            $cleanSign = trim($sign);
            if ($cleanSign !== "") {
                $signs[] = $cleanSign;
            }
        }
        sort($signs, SORT_STRING | SORT_FLAG_CASE);
        echo "<h2>Alphabetized Zodiac Signs</h2>\n";
        echo "<ol>\n";
        foreach ($signs as $sign) {
            echo "<li>" . htmlspecialchars($sign) . "</li>\n";
        }
        echo "</ol>\n";
        echo '<p><a href="AlphabetizeSigns.php">Enter Signs Again</a></p>' . "\n";
    }
}
?>
<form action="AlphabetizeSigns.php" method="post">
    <p>Enter the 12 Chinese zodiac signs in random order, separated by commas. Once submitted, they will be displayed in an alphabetized list.</p>
    <p><input type="text" name="signs" size="70" value="<?php echo isset($_POST['signs']) ? htmlspecialchars($_POST['signs']) : ''; ?>" /></p>
    <p><input type="submit" name="submit" value="Alphabetize Signs" /></p>
</form>
</body>
</html>