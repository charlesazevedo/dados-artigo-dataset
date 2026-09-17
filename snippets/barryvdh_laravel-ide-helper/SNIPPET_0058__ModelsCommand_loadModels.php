<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0058
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 364-392
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Static Coupling, Unconditional If (Useless Condition)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function loadModels()
{
    $models = [];
    foreach ($this->dirs as $dir) {
        if (is_dir(base_path($dir))) {
            $dir = base_path($dir);
        }
        $dirs = glob($dir, GLOB_ONLYDIR);
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                $this->error("Cannot locate directory '{$dir}'");
                continue;
            }
            if (file_exists($dir)) {
                $classMap = ClassMapGenerator::createMap($dir);
                // Sort list so it's stable across different environments
                ksort($classMap);
                foreach ($classMap as $model => $path) {
                    $models[] = $model;
                }
            }
        }
    }
    return $models;
}
