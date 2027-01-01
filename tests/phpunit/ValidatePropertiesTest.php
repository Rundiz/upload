<?php


namespace Rundiz\Upload\Tests;


class ValidatePropertiesTest extends UploadTestCase
{


    public function testAllowedFileExtension(): void
    {
        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');

        $Upload->allowed_file_extensions = 'invalidType';
        $Upload->validateOptionsProperties();
        $this->assertEquals(array('invalidType'), $Upload->allowed_file_extensions);

        $Upload->allowed_file_extensions = null;
        $Upload->validateOptionsProperties();
        $this->assertNull($Upload->allowed_file_extensions);

        unset($Upload);
    }// testAllowedFileExtension


    public function testFileExtensionsMimeTypes(): void
    {
        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');

        $Upload->file_extensions_mime_types = 'invalidType';
        $Upload->validateOptionsProperties();
        $this->assertNull($Upload->file_extensions_mime_types);

        $Upload->file_extensions_mime_types = null;
        $Upload->validateOptionsProperties();
        $this->assertNull($Upload->file_extensions_mime_types);

        unset($Upload);
    }// testFileExtensionsMimeTypes


    public function testMaxFileSize(): void
    {
        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');

        $Upload->max_file_size = '2.5';
        $Upload->validateOptionsProperties();
        $this->assertEquals(2, $Upload->max_file_size);

        $Upload->max_file_size = 'invalidType';
        $Upload->validateOptionsProperties();
        $this->assertNull($Upload->max_file_size);

        unset($Upload);
    }// testMaxFileSize


    public function testMaxImageDimension(): void
    {
        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');

        $Upload->max_image_dimensions = 'invalidType';
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(), $Upload->max_image_dimensions);

        $Upload->max_image_dimensions = array(500);
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(), $Upload->max_image_dimensions);

        $Upload->max_image_dimensions = array(500, 300);
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(500, 300), $Upload->max_image_dimensions);

        $Upload->max_image_dimensions = array(500, 300, 200);
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(), $Upload->max_image_dimensions);

        $Upload->max_image_dimensions = array('string', 300);
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(), $Upload->max_image_dimensions);

        $Upload->max_image_dimensions = array(500, 300, array(200, 100));
        $Upload->validateOptionsProperties();
        $this->assertEquals(array(), $Upload->max_image_dimensions);

        unset($Upload);
    }// testMaxImageDimension


    public function testNewFileName(): void
    {
        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');

        $Upload->new_file_name = array('newFileName');
        $Upload->validateOptionsProperties();
        $this->assertIsString($Upload->new_file_name);
        $this->assertEmpty($Upload->new_file_name);

        $Upload->new_file_name = 'newFileName';
        $Upload->validateOptionsProperties();
        $this->assertEquals('newFileName', $Upload->new_file_name);

        unset($Upload);
    }// testNewFileName


}
