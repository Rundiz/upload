<?php


namespace Rundiz\Upload\Tests;


use Rundiz\Upload\Tests\PHPUnitFunctions\Arrays;


class UploadTest extends UploadTestCase
{


    private function makeMultipleUploadedFiles(): array
    {
        return array(
            'filename' => array(
                'name' => array(
                    0 => 'text.txt',
                    1 => 'not-safe-text.txt',
                    2 => 'false-image.jpg',
                    3 => '51KB-image.jpg',
                    4 => 'fakepng-butjpg.png',
                ),
                'type' => array(
                    0 => 'text/plain',
                    1 => 'text/plain',
                    2 => 'image/jpeg',
                    3 => 'image/jpeg',
                    4 => 'image/png',
                ),
                'tmp_name' => array(
                    0 => $this->temp_folder . 'text.txt',
                    1 => $this->temp_folder . 'not-safe-text.txt',
                    2 => $this->temp_folder . 'false-image.jpg',
                    3 => $this->temp_folder . '51KB-image.jpg',
                    4 => $this->temp_folder . 'fakepng-butjpg.png',
                ),
                'error' => array(
                    0 => 0,
                    1 => 0,
                    2 => 0,
                    3 => 0,
                    4 => 0,
                ),
                'size' => array(
                    0 => filesize($this->temp_folder . 'text.txt'),
                    1 => filesize($this->temp_folder . 'not-safe-text.txt'),
                    2 => filesize($this->temp_folder . 'false-image.jpg'),
                    3 => filesize($this->temp_folder . '51KB-image.jpg'),
                    4 => filesize($this->temp_folder . 'fakepng-butjpg.png'),
                ),
            ),
        );
    }// makeMultipleUploadedFiles


    public function testUploadMultiple(): void
    {
        $_FILES = $this->makeMultipleUploadedFiles();

        $Upload = new ExtendedUploadForTest('filename');
        $Upload->allowed_file_extensions = array('jpg', 'png', 'txt');
        $Upload->max_file_size = 60000;
        $Upload->file_extensions_mime_types = $this->getDefaultMimeTypes();
        $Upload->move_uploaded_to = $this->temp_folder;
        $Upload->overwrite = false;
        $Upload->security_scan = true;
        $Upload->stop_on_failed_upload_multiple = false;
        $Upload->web_safe_file_name = true;
        $upload_result = $Upload->upload();

        $this->assertCount(5, $_FILES['filename']);
        $this->assertTrue($upload_result);
        $this->assertGreaterThanOrEqual(3, count($Upload->error_messages));// not-safe-text.txt false-image.jpg fakepng-butjpg.png

        $Upload->clear();

        $Upload->setInputFileName('filename');
        $Upload->allowed_file_extensions = array('jpg', 'png', 'txt');
        $Upload->file_extensions_mime_types = array();
        $Upload->max_file_size = 60000;
        $Upload->move_uploaded_to = $this->temp_folder;
        $Upload->overwrite = false;
        $Upload->security_scan = false;
        $Upload->stop_on_failed_upload_multiple = false;
        $Upload->web_safe_file_name = true;
        $upload_result = $Upload->upload();

        $this->assertTrue($upload_result);
        $this->assertCount(0, $Upload->error_messages);

        unset($Upload, $upload_result);
    }// testUploadMultiple


    public function testUploadNotSet(): void
    {
        // will not set $_FILES and must not contains any error.
        unset($_FILES);

        $Upload = new ExtendedUploadForTest('filename');
        $Upload->upload();

        $expect = array(
            array(
                'code' => 'RDU_4',
            ),
        );
        $this->assertEmpty(
            Arrays::array_diff_assoc_recursive(
                $expect,
                $Upload->error_codes
            )
        );
    }// testUploadNotSet


    public function testUploadSingle(): void
    {
        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');

        $Upload = new ExtendedUploadForTest('filename');
        $Upload->setInputFileName('filename');
        $Upload->allowed_file_extensions = array('jpg');
        $Upload->max_file_size = 60000;
        $Upload->file_extensions_mime_types = $this->getDefaultMimeTypes();
        $Upload->move_uploaded_to = $this->temp_folder;
        $Upload->overwrite = false;
        $Upload->security_scan = true;
        $Upload->web_safe_file_name = true;
        $upload_result = $Upload->upload();

        $this->assertTrue($upload_result);
        $this->assertCount(0, $Upload->error_messages);

        unset($Upload, $upload_result);
    }// testUploadSingle


}
