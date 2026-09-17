<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0120
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 226-242
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Null Safety
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getRealTimeFacades()
{
    $facades = [];
    $realTimeFacadeFiles = glob(storage_path('framework/cache/facade-*.php'));
    foreach ($realTimeFacadeFiles as $file) {
        try {
            $name = $this->getFullyQualifiedClassNameInFile($file);
            if ($name) {
                $facades[$name] = $name;
            }
        } catch (\Throwable $e) {
            continue;
        }
    }
    return $facades;
}
