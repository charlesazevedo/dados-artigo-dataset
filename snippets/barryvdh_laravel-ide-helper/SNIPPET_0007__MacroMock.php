<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0007
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: tests/MacroTest.php
 * Linhas ......: 325-336
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @internal
 * @noinspection PhpMultipleClassesDeclarationsInOneFile
 */
class MacroMock extends Macro
{
    public function __construct()
    {
        // no need to call parent
    }
    public function getPhpDoc(ReflectionFunctionAbstract $method, ?ReflectionClass $class = null): DocBlock
    {
        return (new Macro($method, $class ?? $method->getClosureScopeClass()))->phpdoc;
    }
}
