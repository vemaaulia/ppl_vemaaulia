<?php

// File: test_age.php

// masukkan validator
require_once "validator.php";

//test case 1; umur betul

try{
    $result = validateAge(25);
    echo "PASS: Umur 25 diterima\n";
} catch (Exception $e) {
    echo "FAIL: Umur 25 tidak diterima. Error:" . $e->getMessage() . "\n";

}