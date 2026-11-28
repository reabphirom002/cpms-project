<?php
// Function to parse .env file
function loadEnv($path)
{
    if (!file_exists($path)) {
        throw new Exception(".env file not found.");
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Load .env file from project root
loadEnv(__DIR__ . '/../.env');

// Define App Constants
define('APPROOT', dirname(dirname(__FILE__)));

// *** THE CORRECT URLROOT FOR YOUR PROJECT ***
// Based on your video, your project is inside the 'ResearchProject' folder.
// This line has been updated to reflect that.
define('URLROOT', 'http://localhost/ResearchProject/cpms_project/public');

define('SITENAME', 'CPMS');
