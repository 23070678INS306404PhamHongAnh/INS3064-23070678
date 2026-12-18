<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$hour = (int)date('G');
$greeting = $hour < 12 ? 'morning' : ($hour < 18 ? 'afternoon' : 'evening');
$remaining = date('t') - date('j');
echo "Good $greeting! Today is " . date('l') . ". Days left after today: $remaining.";
