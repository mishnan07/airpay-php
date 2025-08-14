<?php

date_default_timezone_set('Asia/Kolkata');
header( 'Expires: Sat, 26 Jul 1997 05:00:00 GMT' );
header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s' ) . ' GMT' );
header( 'Cache-Control: no-store, no-cache, must-revalidate' );
header( 'Cache-Control: post-check=0, pre-check=0', false );
header( 'Pragma: no-cache' );
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

//collecting and processing data from a POST request
$data['buyer_email'] = $buyerEmail = trim($_POST['buyerEmail']);
$data['buyer_phone'] = $buyerPhone = trim($_POST['buyerPhone']);
$data['buyer_firstname'] = $buyerFirstName = trim($_POST['buyerFirstName']);
$data['buyer_lastname'] = $buyerLastName = trim($_POST['buyerLastName']);
$data['buyer_address'] = $buyerAddress = trim($_POST['buyerAddress']);
$data['amount'] = $amount = trim($_POST['amount']);
$data['buyer_city'] = $buyerCity = trim($_POST['buyerCity']);
$data['buyer_state'] = $buyerState = trim($_POST['buyerState']);
$data['buyer_pincode'] = $buyerPinCode = trim($_POST['buyerPinCode']);
$data['buyer_country'] = $buyerCountry = trim($_POST['buyerCountry']);
$data['orderid'] = $orderid = trim($_POST['orderid']);//Your System Generated Order ID
$data['currency'] =$currency= trim($_POST['currency']);
$data['currency_code'] = $curr_code= trim($_POST['currency']);
$data['iso_currency'] = $iso_curr=trim($_POST['isocurrency']);

include('config.php');
include('includes/validation.php');
include('includes/functions.php');
//Form validation
$formValidator = new FormValidator($_POST['buyerEmail'], $_POST['buyerPhone'], $_POST['buyerFirstName'], $_POST['buyerLastName'], $_POST['buyerAddress'], $_POST['buyerCity'], $_POST['buyerState'], $_POST['buyerCountry'], $_POST['buyerPinCode'], $_POST['amount']);
$errors = $formValidator->validateForm();
if (!empty($errors)) {
// Handle errors
    header('Location: error.php');
    exit;
}
$merchant_id = $_POST['mercid'] = $mercid;
$data['merchant_id'] = @(isset($_POST['mercid'])) ? trim($_POST['mercid']) : $merchant_id;	
//Oauth2
$accessToken = "";
$request = array();
//client id
$request['client_id'] = $client_id;
$request['client_secret'] = $client_secret;
$request['grant_type'] = 'client_credentials';
$request['merchant_id'] = $data['merchant_id'];

$secretKey = md5($username ."~:~" .$password);

$encre = functions::encrypt(json_encode($request), $secretKey);

$req = [
	'merchant_id' => $request['merchant_id'],
	"encdata" => $encre,
	"checksum" => functions::checksumcal($request)
];
$req_json = json_encode($req);

$access_token = functions::sendPostData($tokenUrl, $req);
$decryptData = functions::decrypt(json_decode($access_token, true), $secretKey);


$tokenResponse = json_decode($decryptData, true);

if ((isset($tokenResponse['success']) && !$tokenResponse['success']) || empty($access_token) || empty(trim($access_token))) 
{
	echo $tokenResponse['msg'];
	exit;
}
//token
$accessToken = $tokenResponse['data']['access_token'];

//token append to url
$URL .= '?token=' . $accessToken;
$alldata   = $buyerEmail.$buyerFirstName.$buyerLastName.$buyerAddress.$buyerCity.$buyerState.$buyerCountry.$amount.$orderid;
$privatekey = functions::encrypt_sha($username.":|:".$password, $secret);
$hiddenmod = "";
$checksumReq = functions::checksumcal($data);

$dataJson		= 	json_encode($data);

$request_data	=	functions::aes256encrypt($dataJson, 'aes-256-cbc', $username, $password);


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Airpay</title>
<script type="text/javascript">
function submitForm(){
	var form = document.forms[0];
	form.submit();
	}
</script>
</head>
<body onload="javascript:submitForm()">
<center>
<table width="500px;">
	<tr>
		<td align="center" valign="middle">Do Not Refresh or Press Back <br/> Redirecting to Airpay</td>
	</tr>
	<tr>
		<td align="center" valign="middle">
			<form action="<?php echo $URL; ?>" method="post">
                <input type="hidden" name="privatekey" value="<?php echo $privatekey; ?>">
                <input type="hidden" name="merchant_id" value="<?php echo $mercid; ?>">
				<input type="hidden" name="apyVer" value="<?php echo $apyVer; ?>">
				<input type="hidden" name="encdata" value="<?php echo $request_data; ?>">
				<input type="hidden" name="checksum" value="<?php echo $checksumReq; ?>">
				<input type="hidden" name="chmod" value="<?php echo $hiddenmod; ?>">	
						
				<?php
				?>
			</form>
		</td>
	</tr>
</table>
</center>
</body>
</html>
