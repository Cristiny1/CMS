<?php
$heading = 'Create Category';
$action = base_url('categories/store');
$buttonText = 'Save Category';
$nameHelp = 'Use a unique, human-friendly name that editors can recognize quickly.';
$slugHelp = 'Leave blank to generate it automatically from the name.';
$redirectTo = 'categories/create';
require __DIR__ . '/_form.php';
?>
