<!DOCTYPE html>
<html>
<head>
    <title>Activity PHP</title>
</head>
<body>

<h1>Exploring WordPress Customization</h1>

<p>Jacob Rosen</p>
<p><?php echo date("F j, Y"); ?></p>

<?php
// variables
$site = "WordPress";
$num = 1;
$flag = true;

// function i made
function showStuff($site, $num) {
    return "im learning " . $site . " and ive been practicing for " . $num . " semester";
}

// print it out
echo "<h2>" . showStuff($site, $num) . "</h2>";

// random comparison
echo "<p>javascript runs in the browser and handles what you see, php is more behind the scenes and is what wordpress uses to actually load pages and stuff</p>";
?>

</body>
</html>