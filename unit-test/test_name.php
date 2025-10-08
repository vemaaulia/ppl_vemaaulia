<?php
require_once 'validator.php';  // Pastikan file validator.php ada di folder yang sama

// Test Case 1: Input nama lengkap benar
$input1 = "Vema Aulia";
$result1 = validateName($input1);

// Test Case 2: Input nama dengan angka
$input2 = "Vema1212";
$result2 = validateName($input2);

// Test Case 3: Input kosong
$input3 = "";
$result3 = validateName($input3);

// Tampilkan hasil pengujian
echo "=== HASIL TESTING VALIDASI NAMA ===<br>";
echo "1. Input: '$input1' → Hasil: $result1<br>";
echo "2. Input: '$input2' → Hasil: $result2<br>";
echo "3. Input: (kosong) → Hasil: $result3<br>";
?>
