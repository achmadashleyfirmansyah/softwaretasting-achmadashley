<?php 

//ambil fungsi Validator.php

require_once "Validator.php";

//test case 1 : Nama harus huruf
try {
    $result =validateName("nama");
    echo "PASS : Nama sudah benar";
}catch (Exception $e){
echo "FAIL: gunakan hanya huruf.  error:  "  .$e->getMessage()  . "\n";
}
