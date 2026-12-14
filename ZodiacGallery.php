<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Zodiac Gallery</title>
<style type="text/css">
body {
    font-family: Arial, sans-serif;
}
table.gallery {
    border-collapse: collapse;
    margin-top: 15px;
}
table.gallery td {
    border: 1px solid #999999;
    padding: 10px;
    text-align: center;
    vertical-align: top;
    width: 140px;
}
img.thumb {
    width: 40px;
    height: 40px;
    border: 0;
}
span.caption {
    display: block;
    margin-top: 6px;
    font-size: 0.9em;
}
</style>
</head>
<body>
<h1>Chinese Zodiac Gallery</h1>
<p>Click any thumbnail image below to view the full-size zodiac sign image.</p>
<?php
$ZodiacGallery = array(
    "Rat.jpg"     => "Rat - Quick-witted and resourceful",
    "OX.jpg"      => "Ox - Diligent and dependable",
    "Tiger.jpg"   => "Tiger - Brave and confident",
    "Rabbit.jpg"  => "Rabbit - Gentle and compassionate",
    "Dragon.jpg"  => "Dragon - Energetic and charismatic",
    "Snake.jpg"   => "Snake - Wise and intuitive",
    "Horse.jpg"   => "Horse - Active and independent",
    "Goat.jpg"    => "Goat - Calm and creative",
    "Monkey.jpg"  => "Monkey - Clever and curious",
    "Rooster.jpg" => "Rooster - Observant and hardworking",
    "Dog.jpg"     => "Dog - Loyal and honest",
    "Pig.jpg"     => "Pig - Generous and sincere"
);

echo "<table class=\"gallery\">\n<tr>\n";
$count = 0;

foreach ($ZodiacGallery as $filename => $caption) {
    $imagePath = "images/" . $filename;
    echo "<td>\n";
    echo "<a href=\"" . htmlspecialchars($imagePath) . "\">";
    echo "<img class=\"thumb\" src=\"" . htmlspecialchars($imagePath) . "\" alt=\"" . htmlspecialchars($caption) . "\" />";
    echo "</a>\n";
    echo "<span class=\"caption\">" . htmlspecialchars($caption) . "</span>\n";
    echo "</td>\n";

    $count++;
    if ($count % 4 == 0 && $count < count($ZodiacGallery)) {
        echo "</tr>\n<tr>\n";
    }
}

echo "</tr>\n</table>\n";
?>
</body>
</html>