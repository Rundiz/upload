<?php


namespace Rundiz\Upload\Tests;


use PHPUnit\Framework\Attributes\DataProvider;


class SecurityScanTest extends UploadTestCase
{


    public static function disallowedPhpExtensionsProvider(): array
    {
        return array(
            'php with short echo tag' => array('test.php', 'not-safe-short-echo.txt'),
            'uppercase PHP extension' => array('test.PHP', 'not-safe-short-echo.txt'),
            'phtml extension' => array('test.phtml', 'not-safe-short-echo.txt'),
            'phar extension with binary prefix' => array('test.phar', 'binary-with-short-tag.bin'),
            'php with trailing dot for Windows' => array('test.php.', 'not-safe-short-echo.txt'),
        );
    }// disallowedPhpExtensionsProvider


    public function testSecurityScan(): void
    {
        $Upload = new ExtendedUploadForTest('filename');

        $_FILES = $this->makeUploadedFile('text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $this->assertTrue($Upload->securityScan());

        $_FILES = $this->makeUploadedFile('not-safe-text.txt', 'text/plain');
        $Upload->setFilesPropertyForCheck();
        $this->assertFalse($Upload->securityScan());

        $_FILES = $this->makeUploadedFile('false-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $this->assertTrue($Upload->securityScan());

        $_FILES = $this->makeUploadedFile('51KB-image.jpg', 'image/jpeg');
        $Upload->setFilesPropertyForCheck();
        $this->assertTrue($Upload->securityScan());

        unset($Upload);
    }// testSecurityScan


    public function testSecurityScanShortEchoTagInTextFile(): void
    {
        $_FILES = $this->makeUploadedFile('not-safe-short-echo.txt', 'text/plain');

        $Upload = new ExtendedUploadForTest('filename');
        $Upload->setFilesPropertyForCheck();
        $this->assertFalse($Upload->securityScan());
        $this->assertSame('RDU_SEC_ERR_PHP', $Upload->error_codes[0]['code']);

        unset($Upload);
    }// testSecurityScanShortEchoTagInTextFile


    #[DataProvider('disallowedPhpExtensionsProvider')]
    public function testSecurityScanDisallowedPhpExtensions(string $fileName, string $assetFileName): void
    {
        $_FILES = $this->makeUploadedFile($assetFileName, 'application/octet-stream', $fileName);

        $Upload = new ExtendedUploadForTest('filename');
        $Upload->move_uploaded_to = $this->temp_folder;
        $Upload->file_extensions_mime_types = array();
        $Upload->security_scan = true;
        $this->assertFalse($Upload->upload());
        $this->assertSame('RDU_SEC_ERR_PHP', $Upload->error_codes[0]['code']);

        unset($Upload);
    }// testSecurityScanDisallowedPhpExtensions


    public function testSecurityScanAllowsValidXmlAndBinaryWithShortTagBytes(): void
    {
        $Upload = new ExtendedUploadForTest('filename');

        $_FILES = $this->makeUploadedFile('valid.xml', 'application/xml');
        $Upload->setFilesPropertyForCheck();
        $this->assertTrue($Upload->securityScan());

        $_FILES = $this->makeUploadedFile('binary-with-short-tag.bin', 'application/octet-stream');
        $Upload->setFilesPropertyForCheck();
        $this->assertTrue($Upload->securityScan());

        unset($Upload);
    }// testSecurityScanAllowsValidXmlAndBinaryWithShortTagBytes


}
