<?php
/*$str = 'WINGSプロジェクト';
print mb_convert_kana($str, 'RKV');*/

file_put_contents('result.text',
mb_convert_encoding('こんにちは、赤ちゃん！', 'EUC-JP', 'UTF-8, SJIS, JIS'));