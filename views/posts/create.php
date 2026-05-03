<?php
$action     = base_url('posts/store');
$buttonText = 'Create Post';
$isEditing  = false;
$post       = $post ?? []; 
require __DIR__ . '/_form.php';
?>