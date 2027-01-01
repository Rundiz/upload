<?php


namespace Rundiz\Upload\Tests;


class FileNameTest extends UploadTestCase
{


    public function testNewFileName(): void
    {
        $Upload = new ExtendedUploadForTest('filename');
        $the_new_file_name = 'TEST -= !@#$%^&*()_+ []\\ {}| ;\' :" ,./ <>? `~';
        $expect_new_file_name = 'TEST -= #$^&()_+ [] {} ;\'  ,.  `~';

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->new_file_name = $the_new_file_name;
        $Upload->setNewFileName();
        $this->assertEquals($expect_new_file_name, $Upload->new_file_name);

        unset($Upload);
    }// testNewFileName


    public function testWebSafeFileName(): void
    {
        $Upload = new ExtendedUploadForTest('filename');
        $the_new_file_name = 'TEST -= !@#$%^&*()_+ []\\ {}| ;\' :" ,./ <>? `~';
        $expect_new_file_name = 'TEST-_-';

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->new_file_name = $the_new_file_name;
        $Upload->setNewFileName();
        $Upload->setWebSafeFileName();
        $this->assertEquals($expect_new_file_name, $Upload->new_file_name);

        unset($expect_new_file_name, $the_new_file_name, $Upload);

        $Upload = new ExtendedUploadForTest('filename');
        $_FILES = array(
            'filename' => array(
                'name' => 'ชื่อไฟล์ภาษาไทย.jpg',
                'type' => 'image/jpeg',
                'tmp_name' => $this->temp_folder . 'ชื่อไฟล์ภาษาไทย.jpg',
                'error' => 0,
                'size' => 51000,
            ),
        );
        $Upload->setFilesPropertyForCheck();
        $Upload->new_file_name = '';
        $Upload->setNewFileName();
        $Upload->setWebSafeFileName();
        $this->assertNotSame('', $Upload->new_file_name);

        unset($Upload);
    }// testWebSafeFileName


}
