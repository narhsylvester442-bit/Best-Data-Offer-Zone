
<?php
$payload=[
 'network'=>$_POST['network'],
 'volume'=>$_POST['volume'],
 'customer_number'=>$_POST['number']
];
$ch=curl_init("https://datawax.site/wp-json/api/v1/place");
curl_setopt($ch,CURLOPT_HTTPHEADER,[
 "X-API-KEY: YOUR_API_KEY",
 "Content-Type: application/json"
]);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($payload));
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
echo curl_exec($ch);
curl_close($ch);
?>
