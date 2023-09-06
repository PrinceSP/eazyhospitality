<?php
class Loginen {

	function endect($action, $string)
	{
	    $output = false;
	    $encrypt_method = "AES-256-CBC";
	    $secret_key = 'ini rahasia aku kunci';
	    $secret_iv = 'dan ini rahasia aku iv';
	    // hash
	    $key = hash('sha256', $secret_key);
	    
	    $iv = substr(hash('sha256', $secret_iv), 0, 16);
	    if ( $action == 'encrypt' ) {
	        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
	        $output = base64_encode($output);
	    } else if( $action == 'decrypt' ) {
	        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
	    }
	    return $output;
	}

	function cariadd($data, $nama)
	{
		$harga = "0";
		for($a=0; $a < count($data); $a++)
		{
			$n = $data[$a]->name;
			if($nama == $n)
			{
				$harga = $data[$a]->price;
			}
		}
		
		return $harga;
	}
}

?>