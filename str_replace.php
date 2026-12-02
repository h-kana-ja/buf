<pre>
<?php
/*$str = 'にわにはにわにわとりがいる';
print str_replace('には', 'ニワ', $str, $cnt). '<br/>';
print "{$cnt}個の置き換えをしました。";*/

$str = ['PHP　は良い言語です。', 'PHP　は良いサーバー実行環境です。'];
$src = ['PHP', '良い'];
$rep = ['PHP 8', '素晴らしい'];
print_r(str_replace($src, $rep, $str, $cnt));
print "{$cnt}個の置き換えをしました。";