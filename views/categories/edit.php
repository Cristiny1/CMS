<?php
$heading = 'Edit Category';
$action = base_url('categories/' . $category['id'] . '/update');
$buttonText = 'Update Category';
$nameHelp = 'Keep names unique so post organization stays clear.';
$slugHelp = 'Changing the slug also changes the public category URL.';
$redirectTo = 'categories/' . $category['id'] . '/edit';
require __DIR__ . '/_form.php';
?>
