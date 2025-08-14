<html>
	<head>
	<meta charset="utf-8">
	<title>Airpay Payment Gateway</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="">
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,700;1,600&family=Roboto:wght@300;400;700&display=swap"
		rel="stylesheet">
	<link type="text/css" rel="stylesheet" href="assets/style.css">
	</head>
	<style>
table {
  border-collapse: collapse;
  width: 50%;
}

th, td {
  text-align: left;
  padding: 8px;
}
.tdfail{
	color:red;
}
.tdsuccess{
	color:green;
}
	</style>
	<body>
    <div class="wrapper">
		<div class="contentbody">
			<div class="lside">

				<div class="lsidewrap">
					<div class="logo"><img src="assets/airpay-text-wh.svg"></div>
					<div class="coverimg"><img src="assets/coverimg.png"></div>
				</div>
			</div>
         <div class="rside">
				<div class="formwrap container-fluid">
<?php
date_default_timezone_set('Asia/Kolkata');

header( 'Expires: Sat, 26 Jul 1997 05:00:00 GMT' );
header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s' ) . ' GMT' );
header( 'Cache-Control: no-store, no-cache, must-revalidate' );
header( 'Cache-Control: post-check=0, pre-check=0', false );
header( 'Pragma: no-cache' );



include('config.php');
include('includes/functions.php');
$secretKey = md5($username ."~:~" .$password);
$error_msg="";
// This is landing page where you will receive response from airpay. 
if (!isset($_POST['response']) || empty($_POST['response'])) {
    $error_msg .= '<tr><td>Response is empty.</td></tr>';
} else {
    $response_data = $_POST['response'];
    $decryptdata = functions::decrypt_string($response_data, $secretKey);
 
    // Check if decryption was successful
    if ($decryptdata === '') {
        $error_msg .= '<tr><td>Decrypt Error</td></tr>';
    }
 else{
    // Check if the decrypted data is valid JSON
    $data = json_decode($decryptdata, true);
 
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_msg .= '<tr><td>JSON error'.json_last_error_msg() .'</td></tr>';
    }}
}if ($error_msg) {
    echo '<table><font color="red"><b>ERROR:</b> ' . $error_msg . '</font></table>';
    exit();
}

$TRANSACTIONID = trim($data['data']['orderid']);//TRANSACTIONID=orderid
$APTRANSACTIONID  = trim($data['data']['ap_transactionid']);
$AMOUNT  = trim($data['data']['amount']);
$TRANSACTIONSTATUS  = trim($data['data']['transaction_status']);
$MESSAGE  = trim($data['data']['message']);
$ap_SecureHash = trim($data['data']['ap_securehash']);
$CUSTOMVAR  = trim($data['data']['custom_var']);
$AP_SECUREHASH_data =  $TRANSACTIONID . ':' . $APTRANSACTIONID . ':' . $AMOUNT . ':' . $TRANSACTIONSTATUS . ':' . $MESSAGE . ':' . $mercid . ':' . $username;
$CHMOD = "";
if (isset($data['data']['chmod'])){
$CHMOD = trim($data['data']['chmod']);
}
if (isset($data['data']['custom_var'])){
    $CUSTOMVAR  = trim($data['data']['custom_var']);
   
}
else{
    $CUSTOMVAR  = "";
}

if(empty($TRANSACTIONID) || empty($APTRANSACTIONID) || empty($AMOUNT) || empty($TRANSACTIONSTATUS) || empty($ap_SecureHash)){
// Reponse has been compromised. So treat this transaction as failed.
if(empty($TRANSACTIONID)){ $error_msg = 'TRANSACTIONID '; } 
if(empty($APTRANSACTIONID)){ $error_msg .=  ' APTRANSACTIONID'; }
if(empty($AMOUNT)){ $error_msg .=  ' AMOUNT'; }
if(empty($TRANSACTIONSTATUS)){ $error_msg .=  ' TRANSACTIONSTATUS'; }
if(empty($ap_SecureHash)){ $error_msg .=  ' ap_SecureHash'; }
$error_msg .= '<tr><td>Variable(s) '. $error_msg.' is/are empty.</td></tr>';
//exit();
}

$CUSTOMERVPA = '';
if(strtolower($CHMOD) == 'upi'){
    $CUSTOMERVPA = ':'. trim($_POST['CUSTOMERVPA']);
}

// Generating Secure Hash
$merchant_secure_hash = sprintf("%u", crc32 ($TRANSACTIONID.':'.$APTRANSACTIONID.':'.$AMOUNT.':'.$TRANSACTIONSTATUS.':'.$MESSAGE.':'.$mercid.':'.$username. $CUSTOMERVPA));
//comparing Secure Hash with Hash sent by Airpay
if($ap_SecureHash != $merchant_secure_hash){
// Reponse has been compromised. So treat this transaction as failed.
$error_msg .= '<tr><td><font color="red">Secure Hash mismatch.</font></td></tr>';
}

if($error_msg){
echo '<table><font color="red"><b>ERROR:</b> '.$error_msg.'</font></table>';
echo '<table>
<tr><td><b>Variable Name</b></td><td><b> Value</b></td></tr>
<tr><td>TRANSACTIONID:</td><td> '.$TRANSACTIONID.'</td></tr>
<tr><td>APTRANSACTIONID:</td><td> '.$APTRANSACTIONID.'</td></tr>
<tr><td>AMOUNT:</td><td> '.$AMOUNT.'</td></tr>
<tr><td>TRANSACTIONSTATUS:</td><td> '.$TRANSACTIONSTATUS.'</td></tr>
<tr><td>CUSTOMVAR:</td><td> '.$CUSTOMVAR.'</td></tr>
</table>';
exit();
}

if($TRANSACTIONSTATUS == 200){
echo '<table><font color="green"><tr><td class="tdsuccess"><b>SUCCESS TRANSACTION</b></td></tr></font></table>
<table>
<tr><td><b>Variable Name</b></td><td><b>Value</b></td></tr>
<tr><td>TRANSACTIONID:</td><td> '.$TRANSACTIONID.'</td></tr>
<tr><td>APTRANSACTIONID:</td><td> '.$APTRANSACTIONID.'</td></tr>
<tr><td>AMOUNT:</td><td> '.$AMOUNT.'</td></tr>
<tr><td>TRANSACTIONSTATUS:</td><td> '.$TRANSACTIONSTATUS.'</td></tr>
<tr><td>MESSAGE:</td><td> '.$MESSAGE.'</td></tr>
<tr><td>CUSTOMVAR:</td><td> '.$CUSTOMVAR.'</td></tr>
</table>';
// Process Successfull transaction
}else{
echo '<table><font color="red"><tr><td class="tdfail"><b>FAILED TRANSACTION</b></td></tr></font></table>
<table>
<tr><td><b>Variable Name</b></td><td><b>Value</b></td></tr>
<tr><td>TRANSACTIONID:</td><td> '.$TRANSACTIONID.'</td></tr>
<tr><td>APTRANSACTIONID:</td><td> '.$APTRANSACTIONID.'</td></tr>
<tr><td>AMOUNT:</td><td> '.$AMOUNT.'</td></tr>
<tr><td>TRANSACTIONSTATUS:</td><td> '.$TRANSACTIONSTATUS.'</td></tr>
<tr><td>MESSAGE:</td><td> '.$MESSAGE.'</td></tr>
<tr><td>CUSTOMVAR:</td><td> '.$CUSTOMVAR.'</td></tr>
</table>';
// Process Failed Transaction
}
?>
 </div>
         </div>
      </div>
   </div>
</body>
</html>