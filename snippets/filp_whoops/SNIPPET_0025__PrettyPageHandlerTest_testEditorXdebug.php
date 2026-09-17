<?php
/**
 * filp_whoops:SNIPPET_0025
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Handler/PrettyPageHandlerTest.php
 * Linhas ......: 322-352
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testEditorXdebug()
{
    if (!extension_loaded('xdebug')) {
        // Even though this test only uses ini_set and ini_get,
        // without xdebug active, those calls do not work.
        // In particular, ini_get after ini_setting returns false.
        $this->markTestSkipped('The xdebug extension is not loaded.');
    }
    $originalValue = ini_get('xdebug.file_link_format');
    ini_set('xdebug.file_link_format', '%f:%l');
    $handler = $this->getHandler();
    $this->assertEquals($handler, $handler->setEditor('xdebug'));
    $this->assertEquals('/foo/bar.php:10', $handler->getEditorHref('/foo/bar.php', 10));
    ini_set('xdebug.file_link_format', 'subl://open?url=%f&line=%l');
    // xdebug doesn't do any URL encoded, matching that behaviour.
    $this->assertEquals('subl://open?url=/foo/with space?.php&line=2324', $handler->getEditorHref('/foo/with space?.php', 2324));
    ini_set('xdebug.file_link_format', $originalValue);
}
