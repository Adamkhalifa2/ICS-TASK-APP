<?php
// Include the class file
global $components, $formComponents, $conf;
require 'AutoLoad.php';

// Check if components are loaded properly
if ($components === null) {
    die("Error: Components not loaded properly");
}

if ($formComponents === null) {
    die("Error: Form components not loaded properly");
}

$components->formHeader($conf);
$formComponents->signup(); // This will now work with either signupForm() or signup()
$components->footer($conf);
?>
