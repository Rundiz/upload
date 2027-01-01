<?php


namespace Rundiz\Upload\Tests;


use Rundiz\Upload\Tests\PHPUnitFunctions\Arrays;
use Rundiz\Upload\Upload;


class UploadValidationTest extends UploadTestCase
{


    public function testGetDefaultFileExtensionsMimeTypes(): void
    {
        $Upload = new Upload('filename');

        $defaultMimeTypes = $Upload->getDefaultFileExtensionsMimeTypes();
        $this->assertIsArray($defaultMimeTypes);
        $this->assertEmpty(
            Arrays::array_diff_assoc_recursive(
                array('txt' => array('text/plain')),
                $defaultMimeTypes
            )
        );

        unset($defaultMimeTypes, $Upload);
    }// testGetDefaultFileExtensionsMimeTypes


    public function testGetUploadMimeType(): void
    {
        $Upload = new Upload('filename');

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $this->assertStringContainsString('text/plain', $Upload->testGetUploadedMimetype('filename'));

        $_FILES = $this->makeUploadedFile('not-safe-text.txt', 'text/plain');
        $this->assertStringContainsString('text/plain', $Upload->testGetUploadedMimetype('filename'));

        $_FILES = $this->makeUploadedFile('false-image.jpg', 'image/jpeg');
        $this->assertStringContainsString('text/plain', $Upload->testGetUploadedMimetype('filename'));

        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');
        $this->assertStringContainsString('image/jpeg', $Upload->testGetUploadedMimetype('filename'));

        unset($Upload);
    }// testGetUploadMimeType


    public function testAllowedExtensionAndMimeType(): void
    {
        $Upload = new ExtendedUploadForTest('filename');
        $Upload->file_extensions_mime_types = $this->getDefaultMimeTypes();

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->allowed_file_extensions = array('txt');
        $this->assertTrue($Upload->validateExtensionAndMimeType());

        $_FILES = $this->makeUploadedFile('not-safe-text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->allowed_file_extensions = array('txt');
        $this->assertTrue($Upload->validateExtensionAndMimeType());

        $_FILES = $this->makeUploadedFile('false-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $Upload->allowed_file_extensions = array('jpg');
        $this->assertFalse($Upload->validateExtensionAndMimeType());

        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $Upload->allowed_file_extensions = array('jpg');
        $this->assertTrue($Upload->validateExtensionAndMimeType());

        unset($Upload);
    }// testAllowedExtensionAndMimeType


    public function testMaxFileSize(): void
    {
        $Upload = new ExtendedUploadForTest('filename');

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_file_size = 1500;
        $this->assertTrue($Upload->validateFileSize());

        $_FILES = $this->makeUploadedFile('not-safe-text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_file_size = 1500;
        $this->assertTrue($Upload->validateFileSize());

        $_FILES = $this->makeUploadedFile('false-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_file_size = 1500;
        $this->assertTrue($Upload->validateFileSize());

        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_file_size = 50000;
        $this->assertFalse($Upload->validateFileSize());

        unset($Upload);
    }// testMaxFileSize


    public function testMaxImageDimension(): void
    {
        $Upload = new ExtendedUploadForTest('filename');

        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_image_dimensions = array(500, 400);
        $this->assertTrue($Upload->validateImageDimension());
        $Upload->max_image_dimensions = array(400, 400);
        $this->assertFalse($Upload->validateImageDimension());
        $Upload->max_image_dimensions = array(500, 300);
        $this->assertFalse($Upload->validateImageDimension());
        $Upload->clear();

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setInputFileName('filename');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_image_dimensions = array(500, 400);
        $this->assertTrue($Upload->validateImageDimension());

        $_FILES = $this->makeUploadedFile('false-image.jpg', 'image/jpeg');
        $Upload->setInputFileName('filename');
        $Upload->setFilesPropertyForCheck();
        $Upload->max_image_dimensions = array(500, 400);
        $this->assertTrue($Upload->validateImageDimension());

        unset($Upload);
    }// testMaxImageDimension


}
