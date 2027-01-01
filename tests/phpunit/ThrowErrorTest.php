<?php


namespace Rundiz\Upload\Tests;


use DomainException;
use InvalidArgumentException;
use Rundiz\Upload\Upload;


class ThrowErrorTest extends UploadTestCase
{


    public function testInvalidInputFileNameType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new Upload(array('filename'));
        $Upload->move_uploaded_to = $this->temp_folder;
        $Upload->upload();
    }// testInvalidInputFileNameType


    public function testInvalidInputFileNameTypeForGetUploadedMimeType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new Upload('filename');
        $Upload->testGetUploadedMimetype(array('filename'));
    }// testInvalidInputFileNameTypeForGetUploadedMimeType


    public function testMoveUploadedToError(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('The move_uploaded_to property was not set');

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');

        $Upload = new Upload('filename');
        $Upload->move_uploaded_to = null;
        $Upload->upload();
    }// testMoveUploadedToError


}
