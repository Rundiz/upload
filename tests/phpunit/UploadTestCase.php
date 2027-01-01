<?php


namespace Rundiz\Upload\Tests;


use PHPUnit\Framework\TestCase;


abstract class UploadTestCase extends TestCase
{


    protected string $asset_folder = '';
    protected string $temp_folder = '';


    protected function cleanTempFiles(): void
    {
        if (empty($this->temp_folder) || stripos($this->temp_folder, DIRECTORY_SEPARATOR . 'temp') === false) {
            // on error, the temp folder property will not set, do nothing here.
            return;
        }

        $files = glob($this->temp_folder . '*');
        if (is_array($files)) {
            foreach ($files as $file) {
                if (is_file($file) && is_writable($file) && basename($file) !== '.gitkeep') {
                    unlink($file);
                }
            }
            unset($file);
        }
        unset($files);
    }// cleanTempFiles


    protected function getDefaultMimeTypes(): array
    {
        $default_mime_types_file = CommonConfig::getRundizUploadClassDir() . 'file-extensions-mime-types.php';
        if (is_file($default_mime_types_file)) {
            return include $default_mime_types_file;
        }

        return array();
    }// getDefaultMimeTypes


    protected function makeUploadedFile(string $assetFileName, string $mimeType, ?string $uploadName = null): array
    {
        $tmpFile = $this->temp_folder . $assetFileName;

        return array(
            'filename' => array(
                'name' => ($uploadName ?? $assetFileName),
                'type' => $mimeType,
                'tmp_name' => $tmpFile,
                'error' => 0,
                'size' => filesize($tmpFile),
            ),
        );
    }// makeUploadedFile


    protected function setUp(): void
    {
        $this->asset_folder = CommonConfig::getAssetsDir();
        $this->temp_folder = CommonConfig::getTempDir();

        // copy files from assets folder to temp to prevent file deletion while set it to $_FILES.
        $files = glob($this->asset_folder . '*.*');
        if (is_array($files)) {
            foreach ($files as $file) {
                $destination = str_replace($this->asset_folder, $this->temp_folder, $file);
                copy($file, $destination);
                unset($destination);
            }
            unset($file);
        }
        unset($files);
    }// setUp


    protected function tearDown(): void
    {
        $_FILES = array();
        $this->cleanTempFiles();
    }// tearDown


}
