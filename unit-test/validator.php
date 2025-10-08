<?php
//File: validator.php
function validateAge($age){
    if (!is_numeric($age)){
        throw new InvalidArgumentException("Umur harus berupa angka");
    }
    if ($age < 0){
        throw new InvalidArgumentException("Umur tidak boleh negatif");
    }
    return true;
}
// Fungsi validasi nama
function validateName($name) {
    // Cek jika kosong
    if (empty($name)) {
        return "Nama tidak boleh kosong.";
    }

    // Cek hanya huruf dan spasi
    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        return "Nama hanya boleh berisi huruf dan spasi.";
    }

    // Jika valid
    return "Valid";
}
