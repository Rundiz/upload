# Upload Component

PHP Upload.<br>
Upload single or multiple files with validations.

Tested up to PHP 8.6.

## Features

* allowed file extensions
* matched mime type
* max file size
* max image dimensions
* security scan
  * external security scan such as virus scan
* reserved file name
* safe for web file name

[![Latest Stable Version](https://poser.pugx.org/rundiz/upload/v/stable)](https://packagist.org/packages/rundiz/upload)
[![License](https://poser.pugx.org/rundiz/upload/license)](https://packagist.org/packages/rundiz/upload)
[![Total Downloads](https://poser.pugx.org/rundiz/upload/downloads)](https://packagist.org/packages/rundiz/upload)

## Example:

upload.php

```php
// You have to include/require files if you did not install it via Composer.
require_once __DIR__.DIRECTORY_SEPARATOR.'Rundiz'.DIRECTORY_SEPARATOR.'Upload'.DIRECTORY_SEPARATOR.'Upload.php';

if (strtolower($_SERVER['REQUEST_METHOD']) == 'post') {
    $Upload = new \Rundiz\Upload\Upload('filename');
    $Upload->move_uploaded_to = '/path/to/your/uploaded-files';
    // Allowed for gif, jpg, png
    $Upload->allowed_file_extensions = array('gif', 'jpg', 'jpeg', 'png');
    // Max file size is 900KB.
    $Upload->max_file_size = 900000;
    // Max image dimensions (width, height) in pixels. The array values must be integer only.
    // Please note that this cannot check all uploaded files correctly. For example: You allowed to upload txt and jpg, the txt file will be pass validated for max dimension. To make it more precise, please check it again file by file after move uploaded files are completed done.
    $Upload->max_image_dimensions = array(1280, 720);
    // You can name the uploaded file to new name or leave this to use its default name. Do not included extension into it.
    $Upload->new_file_name = 'new-uploaded-name';
    // Overwrite existing file? true = yes, false = no
    $Upload->overwrite = false;
    // Web safe file name is English, number, dash, underscore.
    $Upload->web_safe_file_name = true;
    // Scan for PHP executable extensions, embedded PHP (<?php, <?= in non-binary files), Perl, or shell scripts.
    $Upload->security_scan = true;
    // If you upload multiple files, do you want it to be stopped if error occur? (Set to false will skip the error files).
    $Upload->stop_on_failed_upload_multiple = false;
    // You may set calculate hash file to false if file size is too large to prevent execution timeout. (This is new since 2.0.13).
    $Upload->calculate_hash_file = true;

    // Begins upload
    $upload_result = $Upload->upload();
    // Get the uploaded file's data.
    $uploaded_data = $Upload->getUploadedData();

    if ($upload_result === true) {
        echo '<p>Upload successfully.</p>';
    }
    if (is_array($uploaded_data) && !empty($uploaded_data)) {
        echo '<pre>'.htmlspecialchars(stripslashes(var_export($uploaded_data, true))).'</pre>';
    }

    // To check for the errors.
    if (is_array($Upload->error_messages) && !empty($Upload->error_messages)) {
        echo '<h3>Error!</h3>';
        foreach ($Upload->error_messages as $error_message) {
            echo '<p>'.$error_message.'</p>'."\n";
        }// endforeach;
    }

    // To check for the errors and use your own text. (new in 2.0.1).
    if (is_array($Upload->error_codes) && !empty($Upload->error_codes)) {
       foreach ($Upload->error_codes as $errIndex => $errItem) {
           if (isset($errItem['code'])) {
               switch ($errItem['code']) {
                   case 'RDU_1':
                       echo 'You have uploaded the file that is larger than limit.';
                       break;
                   case 'RDU_xxx':
                       // See more in error_codes property to see its array format and all available error codes.
                       break;
               }// endswitch;
           }
       }// endforeach;
   }

    // To use your translation from raw error message in this class. (new in 2.0.5).
    if (is_array($Upload->error_messages) && !empty($Upload->error_messages)) {
        echo '<h3>Error!</h3>';
        foreach ($Upload->errorMessagesRaw as $error_message) {
            if (isset($error_message['message']) && isset($error_message['replaces'])) {
                echo '<p>'.vprintf(
                    gettext($error_message['message']), // this example use gettext to translate text.
                    $error_message['replaces']
                ).'</p>'."\n";
            }
        }// endforeach;
    }
}
```

test-upload-form.php

```html
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Test file upload.</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    </head>
    <body>
        <form method="post" enctype="multipart/form-data" action="upload.php">
            <input type="file" name="filename[]" multiple>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
        <!--
        If you want to upload single file, use this input form
        <input type="file" name="filename">
        -->
    </body>
</html>
```

### Example results of `getUploadedData()`
The uploaded files and moved successfully will be result in array with these key => value format.

```php
array (
    0 => 
    array (
        'name' => '2016-01-23_00001.jpg',
        'extension' => 'jpg',
        'size' => 599923,
        'new_name' => '2016-01-23_00001.jpg',
        'full_path_new_name' => '/path/to/your/uploaded-files/2016-01-23_00001.jpg',
        'mime' => 'image/jpeg',
        'md5_file' => 'c18b22a64cc71e1b1dfc930009e5f970',
    ),
    1 => 
    array (
        'name' => '2016-01-24_00001.jpg',
        'extension' => 'jpg',
        'size' => 260488,
        'new_name' => '2016-01-24_00001.jpg',
        'full_path_new_name' => '/path/to/your/uploaded-files/2016-01-24_00001.jpg',
        'mime' => 'image/jpeg',
        'md5_file' => 'a1b2ac1f19949d22ad02c37545d5285f',
    ),
)
```

### Example of external security scan

`$Upload->externalSecurityScan` requires an `array` callable and `$Upload->security_scan = true`.

```php
class MySecurityScanner
{
    public function scan($UploadClass, $fileUploadedPath, $fileContents, $fileOriginalName)
    {
        try {
            $ClamAv = new ClamAvClass(127.0.0.1);// for example only.
            $result = $ClamAv->scan($fileUploadedPath);// for example only.
            if (true === $result) {
                return true;
            }

            $UploadClass->externalSecurityScanResultMessage = 'Virus scan failed. (uploaded file name: ' . $fileOriginalName . '; scanned upload file (tmp): ' . $fileUploadedPath . ')';
            return false;
        } catch (\Exception $ex) {
            $UploadClass->externalSecurityScanResultMessage = $ex->getMessage();
            return false;
        }
    }
}

$Upload = new \Rundiz\Upload\Upload('filename');
$Upload->move_uploaded_to = '/path/to/your/uploaded-files';
$Upload->security_scan = true;
$Upload->externalSecurityScan = array(new MySecurityScanner(), 'scan');

$upload_result = $Upload->upload();
```

More example is in tests folder.

## Security notes

* **Validate extensions and MIME types:** For untrusted uploads, set `allowed_file_extensions` to only the file types you need and keep `file_extensions_mime_types` enabled. Setting `file_extensions_mime_types` to an empty array without an extension allowlist removes the primary protection against uploading executable files.
* **Treat `security_scan` as an extra layer:** `security_scan` is disabled by default and acts as a secondary check rather than a replacement for extension allowlists and MIME validation.
* **Prevent script execution in the upload folder:** As defense-in-depth, make sure the web server cannot execute files inside your upload directory even if an unexpected file gets through:
  * **For public files (e.g. images or downloads served from `www`):** Place them in a dedicated upload folder and configure your web server (Apache/Nginx/IIS) to disable PHP/script execution in that folder so files are only served as static assets.
  * **For private files (e.g. sensitive documents):** Store them outside the web root so they have no direct URL, and serve them through your application with proper access checks and headers.
