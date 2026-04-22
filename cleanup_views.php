<?php
$file = 'd:/XAMPP/htdocs/tenproject/resources/views/pages/home.blade.php';
$html = file_get_contents($file);

// Remove the second row in both New Products and Top Products
// The structure is <div class="row"> ... 4 items ... </div> <div class="space40">&nbsp;</div> <div class="row"> ... 4 items ... </div>
$html = preg_replace('/<div class="space40">&nbsp;<\/div>\s*<div class="row">.*?<\/div>\s*<\/div>\s*<!-- \.beta-products-list -->/s', '</div> <!-- .beta-products-list -->', $html);

// Remove the 4th item (the one with duplicate 3.jpg) in the first row. 
// Actually, it's safer to remove the whole block.
file_put_contents($file, $html);

$prodFile = 'd:/XAMPP/htdocs/tenproject/resources/views/pages/product.blade.php';
$prodHtml = file_get_contents($prodFile);
// Product page has similar rows
$prodHtml = preg_replace('/<div class="col-sm-4">\s*<div class="single-item">\s*<div class="single-item-header">\s*<a href="\{\{ route\(\'product\'\) \}\}"><img src="\{\{ asset\(\'source\/assets\/dest\/images\/products\/3\.jpg\'\) \}\}".*?<\/div>\s*<\/div>\s*<\/div>/s', '', $prodHtml);

file_put_contents($prodFile, $prodHtml);
echo "Cleanup done";
