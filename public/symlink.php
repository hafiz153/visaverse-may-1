<?php
$targetFolder = '/home/u1212-1gksyenr7s9w/www/adntel.notionhive.com/public_html/public/storage/';
$linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';

// $targetFolder = '/home/sysadmin/adn-laravel-project/public/uploads';
// $linkFolder = $_SERVER['DOCUMENT_ROOT'].'/uploads';

echo $targetFolder;
echo "<br>";
echo $linkFolder;
symlink($targetFolder, $linkFolder);
echo 'Symlink process successfully completed';
