<?php
class FormValidator 
{
    private $buyerEmail;
    private $buyerPhone;
    private $buyerFirstName;
    private $buyerLastName;
    private $buyerAddress;
    private $buyerCity;
    private $buyerState;
    private $buyerCountry;
    private $buyerPinCode;
    private $amount;
 
    public function __construct($buyerEmail, $buyerPhone, $buyerFirstName, $buyerLastName, $buyerAddress, $buyerCity, $buyerState, $buyerCountry, $buyerPinCode, $amount)
     {
        $this->buyerEmail = $buyerEmail;
        $this->buyerPhone = $buyerPhone;
        $this->buyerFirstName = $buyerFirstName;
        $this->buyerLastName = $buyerLastName;
        $this->buyerAddress = $buyerAddress;
        $this->buyerCity = $buyerCity;
        $this->buyerState = $buyerState;
        $this->buyerCountry = $buyerCountry;
        $this->buyerPinCode = $buyerPinCode;
        $this->amount = $amount;
    }
 
    public function validateForm() {
        $this->validateNotEmpty();
        $this->validateEmail();
        $this->validatePhone();
        $this->validateFirstName($this->buyerFirstName, 'VFN');
        $this->validateLastName($this->buyerLastName, 'VLN');
        $this->validateAddress();
        $this->validateCity();
        $this->validateState();
        $this->validateCountry();
        $this->validatePinCode();
        $this->validateAmount();
    }
 
    private function validateNotEmpty() {
        // Check if fields are not empty
        $fields = ['buyerEmail', 'buyerPhone', 'buyerFirstName', 'buyerLastName', 'amount'];
        foreach ($fields as $field) {
            if (empty($this->$field)) {
                $this->sendError('ALL', $field, 'error.php');
            }
        }
    }
 
    private function validateEmail() {
        // Validate email format
        if (!filter_var($this->buyerEmail, FILTER_VALIDATE_EMAIL) || strlen($this->buyerEmail) > 50) {
            $this->sendError('VE', 'buyerEmail', 'error.php');
        }
    }
 
    private function validatePhone() {
        // Validate phone format
        $regex = '/^[0-9- ]{8,15}$/i';
        if (!preg_match($regex, $this->buyerPhone)) {
            $this->sendError('VBP', 'buyerPhone', 'error.php');
        }
    }
    private function validateFirstName($name, $errorCode) {
        // Validate name format
        $regex = '/^[a-z \d]{1,50}$/i';
        if (!preg_match($regex, $name)) {
            $this->sendError('VFN', 'buyerFirstName', 'error.php');
        }
    }
    private function validateLastName($name, $errorCode) {
        // Validate name format
        $regex = '/^[a-z \d]{1,50}$/i';
        if (!preg_match($regex, $name)) {
            $this->sendError('LN', 'buyerFirstName', 'error.php');
        }
    }
    private function validateAddress() {
        // Validate address format
        $regex = '/^[a-z ,;.#$\/( )-_\d]{4,255}$/i';
        if (!preg_match($regex, $this->buyerAddress)) {
            $this->sendError('VADD', 'buyerAddress', 'error.php?a=' . $this->buyerAddress);
        }
    }
 
    private function validateCity() {
        // Validate city format
        $regex = '/^[a-z \d]{2,50}$/i';
        if (!preg_match($regex, $this->buyerCity)) {
            $this->sendError('VCIT', 'buyerCity', 'error.php');
        }
    }
 
    private function validateState() {
        // Validate state format
        $regex = '/^[a-z \d]{2,50}$/i';
        if (!preg_match($regex, $this->buyerState)) {
            $this->sendError('VSTA', 'buyerState', 'error.php');
        }
    }
 
    private function validateCountry() {
        // Validate country format
        $regex = '/^[a-z \d]{2,50}$/i';
        if (!preg_match($regex, $this->buyerCountry)) {
            $this->sendError('VCON', 'buyerCountry', 'error.php');
        }
    }
 
    private function validatePinCode() {
        // Validate pincode format
        $regex = '/^[a-z\d]{4,8}$/i';
        if (!preg_match($regex, $this->buyerPinCode)) {
            $this->sendError('VPIN', 'buyerPinCode', 'error.php');
        }
    }
 
    private function validateAmount() {
        // Validate amount format
        $regex = '/^[0-9]{1,6}\.[0-9]{2,2}$/';
        if (!preg_match($regex, $this->amount)) {
            $this->sendError('VA', 'amount', 'error.php');
        }
    }
 
    private function sendError($errorCode, $id, $action) {
        echo '<!DOCTYPE HTML>';
        echo '<html lang="en">';
        echo '<head>';
        echo '<meta charset="utf-8" />';
        echo '</head>';
        echo '<body onLoad="javascript:document.errorform.submit();">';
        echo '<form name="errorform" id="errorform" method="post" action="' . $action . '">';
        echo '<input type="hidden" id="bac" name="bac" value="' . htmlspecialchars($_POST['bac']) . '">';
        echo '<input type="hidden" id="status" name="status" value="' . $errorCode . '">';
        echo '<input type="hidden" id="' . $id . '" name="' . $id . '" value="' . htmlspecialchars($_POST[$id]) . '">';
        echo '</form>';
        echo '</body>';
        echo '</html>';
        exit();
    }
}
?>
 