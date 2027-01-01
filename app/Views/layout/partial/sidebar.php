<?php
$db = db_connect();
$logoRow = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
$logo = $logoRow ? $logoRow->Value : null;

helper('menu');
$user = user();
$group = isset($user->category) ? $user->category : 'admin';
?>

<aside class="sidebar-argon">
    <?= display_menu_backend(0, 1, isset(user()->category) ? user()->category : 'admin'); ?>
</aside>
