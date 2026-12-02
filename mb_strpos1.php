<?php

/*print mb_strpos($str, 'にわ'). '<br>';
print mb_strpos($str, 'にわ', 2). '<br>';
print mb_strpos($str, 'にわ', -10). '<br>';
print mb_strpos($str, 'かに'). '<br>';
print mb_strrpos($str, 'にわ'). '<br>';
print mb_strrpos($str, 'にわ', -8). '<br>';

if(mb_strpos($str, 'にわ') !== false){
    print '文字列が見つかりました。';
}*/

$str = 'にわにはにわにわとりがいる';
print mb_substr_count($str, 'にわ'). '<br>';

$str = 'いちいちいちばにいち';
print mb_substr_count($str, 'いち');