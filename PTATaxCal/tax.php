<?php
$phoneModel="iPhone 16 Pro";
$basePrice=200000;
$isImported=true;
if($isImported){
    $tax= $basePrice * 0.20;
}
else{
    $tax=0;
}
$finalPrice =$basePrice + $tax;
echo "<h1>The final Price for $phoneModel is $finalPrice</h1>";
?>