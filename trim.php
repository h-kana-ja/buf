<!-- trim.php -->
 
<pre>
<?php
$str="  こんにちは \t\n\r";
var_dump($str); // 結果:string(21)"uuこんにちは:Tab 改行
var_dump(trim($str)); // 結果:string(15)"こんにちは"
var_dump(ltrim($str)); // 結果:string(19)"こんにちはuTab 改行
var_dump(rtrim($str)); // 結果:string(17)"uuこんにちは"

$str2 = ' !======[PHP実習]======!';
var_dump(trim($str2,"!= [] ")); // 結果:string(9)"PHP実習"