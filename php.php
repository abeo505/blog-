<?php
// Call a Python script and capture output
$output = shell_exec("python3 /path/to/script.py");
echo "Python says: " . $output;
?>
