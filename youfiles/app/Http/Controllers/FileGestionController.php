<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;

class FileGestionController extends Controller
{

    /**
     * Script that encrypt a file
     * 
     * @param array $file An array with infos about the file (from $_FILES)
     * 
     * @return array the path to the encrypted file and the initialisation vector
     */
    function file_encrypt(UploadedFile $file)
    {
        //Get the file name
        $file_name = $file->getClientOriginalName();

        //Get the file extention
        $file_extention = explode('.', $file_name)[1];

        //Encryption key
        $encryption_key = md5('jed4n j4k0 v3l1k1 kljuc');
        //Convert the file into code
        $data = file_get_contents($file->getPathName());
        //Select cipher method AES
        $cipher = "AES-128-CTR";

        //Create IV with correct length
        $iv_length = openssl_cipher_iv_length($cipher);

        // Non-NULL initialization vector for encryption 
        //Random length 16 bytes
        $encryption_iv = random_bytes($iv_length);

        // Encrypt data with openssl 
        $data = openssl_encrypt($data, $cipher, $encryption_key, 0, $encryption_iv);

        //Save data
        $encrypted_file = base64_encode($data);

        //Store the encrypted file
        $upload_path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/encrypted_" . $file_name;
        file_put_contents($upload_path, $encrypted_file);

        return array($upload_path, $encryption_iv);
    }

    /**
     * Script that decrypt a file
     * 
     * @param array $encrypted_info the path to the encrypted file and the initialisation vector
     * 
     * @return string the path to the file
     */
    function file_decrypt($encrypted_info)
    {

        $file = $encrypted_info[0];

        $path_array = explode("/", $file);
        $file_name = $path_array[array_key_last($path_array)];

        //Get the encrypted code.
        $encrypted_code = file_get_contents($file);

        //Create the key
        $decryption_key = md5('jed4n j4k0 v3l1k1 kljuc');

        //Select cipher method AES
        $cipher = "AES-128-CTR";

        // Non-NULL initialization vector for encryption 
        $decryption_iv = $encrypted_info[1];
        $data = base64_decode($encrypted_code);

        // Decrypt data:
        $data = openssl_decrypt($data, $cipher, $decryption_key, 0, $decryption_iv);

        $tmp_upload_path = sys_get_temp_dir() . $file_name;
        //Save the decrypted code somewhere.
        file_put_contents($tmp_upload_path, $data);

        return $tmp_upload_path;
    }
}
