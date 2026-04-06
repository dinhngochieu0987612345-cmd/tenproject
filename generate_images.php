<?php
$img_base64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
$img = base64_decode($img_base64);
file_put_contents('public/images/xeA.jpg', $img);
file_put_contents('public/images/xeB.jpg', $img);
file_put_contents('public/images/xeC.jpg', $img);
echo "Images created.";
