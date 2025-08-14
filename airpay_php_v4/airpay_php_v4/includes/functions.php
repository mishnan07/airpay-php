<?php
 
class functions
{
    public static function aes256encrypt($data, $cipher , $username, $password)//cipher-encryption algorithm
{
    $key            =   md5($username . "~:~" . $password);
    $iv             =   bin2hex(openssl_random_pseudo_bytes(8));
    $encrypted      =   openssl_encrypt($data, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
    $encryptedData  =   base64_encode($encrypted);
    return $iv . $encryptedData;
}
    public static function encrypt($request, $secretKey)
    {
        $iv  =   bin2hex(openssl_random_pseudo_bytes(8));
        $raw = openssl_encrypt($request, 'aes-256-cbc', $secretKey, OPENSSL_RAW_DATA, $iv);
        $data = $iv . base64_encode($raw);
        error_log("sk response2" . json_encode($data));
        return $data;
    }


    public static function encrypt_sha($data, $salt) {
            // Build a 256-bit $key which is a SHA256 hash of $salt and $password.
            $key = hash('SHA256', $salt.'@'.$data);
            return $key;
        }	

    public static function decrypt($requestData, $secretKey)
    {
        $data = $requestData['response'];
        error_log("sk encdata" . $requestData['response'] . "secret" . $secretKey);
        $iv = substr($data, 0, 16);
        $encryptedData = substr($data, 16);
        $raw = openssl_decrypt(base64_decode($encryptedData), 'AES-256-CBC', $secretKey, OPENSSL_RAW_DATA, $iv);
        return $raw;
    }

    public static function decrypt_string($requestData, $secretKey)
    {
        error_log("sk encdata" . $requestData . "secret" . $secretKey);
        $iv = substr($requestData, 0, 16);
        $encryptedData = substr($requestData, 16);
        $raw = openssl_decrypt(base64_decode($encryptedData), 'AES-256-CBC', $secretKey, OPENSSL_RAW_DATA, $iv);
        return $raw !=false ? $raw : '';
    }

    //calculates checksum for post data
    public static function checksumcal($postData)
    {
        ksort($postData);
        $data = '';
        foreach ($postData as $key => $value) {
            $data .= $value;
        }
        return self::calculateChecksumHelper($data . date('Y-m-d'));
    }
 
    private static function calculateChecksumHelper($data)
    {
        $checksum = self::makeEnc($data);
        return $checksum;
    }
    //generates a SHA256 hash.
    private static function makeEnc($data)
    {
        $key = hash('SHA256', $data);
        return $key;
    }
    //send the post data with the checksum to a specified URL using cURL, and then retrieve the response
    public static function sendPostData($tokenUrl, $postData)
    {
        $ch = curl_init($tokenUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        }
        curl_close($ch);
        return $response;
    }
}
?>
 