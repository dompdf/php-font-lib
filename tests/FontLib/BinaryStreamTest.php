<?php

namespace FontLib\Tests;

use FontLib\BinaryStream;
use PHPUnit\Framework\TestCase;

class BinaryStreamTest extends TestCase
{
    public function testDiskTempFileIsRemovedOnClose()
    {
        $file = BinaryStream::getTempFile(false);
        $path = stream_get_meta_data($file)['uri'];

        try {
            $this->assertTrue(is_file($path));
            fwrite($file, "\x00\xff");
            rewind($file);
            $this->assertSame("\x00\xff", fread($file, 2));
        } finally {
            fclose($file);
        }

        clearstatcache(true, $path);
        $this->assertFalse(file_exists($path));
    }
}
