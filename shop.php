<?php
    date_default_timezone_get(Asia/Bangkok)
    $shopName = 'ITM coffee Shop';
    $now = date('d/m/Y H:1');

    $features = 'อเมริกาโน่'
    $price = 60;
?>
<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?=shopName ?>
    </h1> 
    <p>
     Time now ... <?$now ?>
</p>
<p>
    สินค้าแนะนำ<?=$feature ?>ราคา <?=$price ?> บาท
  
</body>
</html>