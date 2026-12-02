<?php
$str = $_POST['text'];
print $str. '<br>';
print mb_convert_case($str, MB_CASE_UPPER) . '<br>';
print mb_convert_case($str, MB_CASE_LOWER) . '<br>';
print mb_convert_case($str, MB_CASE_TITLE) . '<br>';

print mb_substr($str, 5, 2). '<br>';
print mb_substr($str, 5). '<br>';
print mb_substr($str, 5, -4). '<br>';
print mb_substr($str, -6, 2). '<br>';

print mb_strlen($str);