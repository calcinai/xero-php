<?php

namespace XeroPHP\Tests;

use XeroPHP\Helpers;

class HelpersTest extends \PHPUnit_Framework_TestCase
{
    public function testXMLToArrayWithEmptyNodes()
    {
        $xml = new \SimpleXMLElement('<Test><A /><B></B></Test>');
        $arr = Helpers::XMLToArray($xml);

        $this->assertCount(2, $arr);
        $this->assertSame('', $arr['A']);
        $this->assertSame('', $arr['B']);
    }

    public function testXMLToArrayWithChildNodes()
    {
        $xml = new \SimpleXMLElement('<Test><Things><Thing>A</Thing><Thing>B</Thing></Things></Test>');
        $arr = Helpers::XMLToArray($xml);

        $this->assertCount(1, $arr);
        $this->assertCount(2, $arr['Things']);
        $this->assertContains('A', $arr['Things']);
        $this->assertContains('B', $arr['Things']);
    }

    public function testXMLToArrayWithAssocChildNodes()
    {
        $xml = new \SimpleXMLElement('<Test><Thing><Item>A</Item><Item>B</Item><C/></Thing></Test>');
        $arr = Helpers::XMLToArray($xml);

        $this->assertCount(1, $arr);
        $this->assertCount(2, $arr['Thing']);
        $this->assertSame('B', $arr['Thing']['Item']);
        $this->assertSame('', $arr['Thing']['C']);
    }

    public function testGetPackageVersionFallsBackWhenComposerDoesNotKnowPackage()
    {
        $helpers = dirname(__DIR__).'/src/XeroPHP/Helpers.php';
        $script = 'namespace Composer { class InstalledVersions { public static function getPrettyVersion($name) { throw new \\OutOfBoundsException($name); } } } '
            .'namespace { require '.var_export($helpers, true).'; echo \\XeroPHP\\Helpers::getPackageVersion(); }';

        exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($script), $output, $exitCode);

        $this->assertSame(0, $exitCode);
        $this->assertSame(Helpers::DEFAULT_VERSION, implode("\n", $output));
    }
}
