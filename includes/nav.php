<?php
/**
 * Rang Vilas — Navigation Definition.
 */

$navLeft = [
    ['label' => 'About Us', 'href' => 'about.php', 'slug' => 'about'],
    ['label' => 'Stay', 'href' => 'stay.php', 'slug' => 'stay'],
    ['label' => 'Gallery', 'href' => 'gallery.php', 'slug' => 'gallery'],
];

$navRight = [
    ['label' => 'Discover Bundi', 'href' => 'discover-bundi.php', 'slug' => 'discover-bundi'],
    ['label' => 'Contact', 'href' => 'contact.php', 'slug' => 'contact'],
];

$navAll = array_merge($navLeft, $navRight);
