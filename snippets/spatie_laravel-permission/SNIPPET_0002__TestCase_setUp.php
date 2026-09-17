<?php
/**
 * spatie_laravel-permission:SNIPPET_0002
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 57-71
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function setUp(): void
{
    parent::setUp();
    if (!self::$migration) {
        $this->prepareMigration();
    }
    // Note: this also flushes the cache from within the migration
    $this->setUpDatabase($this->app);
    $this->setUpBaseTestPermissions($this->app);
    $this->setUpRoutes();
}
