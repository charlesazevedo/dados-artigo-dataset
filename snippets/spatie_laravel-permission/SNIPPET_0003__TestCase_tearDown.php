<?php
/**
 * spatie_laravel-permission:SNIPPET_0003
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 73-80
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function tearDown(): void
{
    parent::tearDown();
    if (method_exists(AboutCommand::class, 'flushState')) {
        AboutCommand::flushState();
    }
}
