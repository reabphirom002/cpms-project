<?php
// Load Config files first
require_once '../config/app.php';
require_once '../config/database.php';

// Load Helpers - This will start the session and make helper functions available globally
require_once '../src/helpers/SessionHelper.php';

// Autoload Core Libraries (App, Controller, Database, Language)
spl_autoload_register(function ($className) {
    // Define the path to the core directory
    $coreFile = '../src/core/' . $className . '.php';

    // Require the file if it exists
    if (file_exists($coreFile)) {
        require_once $coreFile;
    }
});

// Initialize the Core Application (Router)
$app = new App();
