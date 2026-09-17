<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0044
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 316-328
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Detect the class type
 */
protected function detectClassType()
{
    //Some classes extend the facade
    if (interface_exists($this->facade)) {
        $this->classType = 'interface';
        $this->extends = $this->facade;
    } else {
        $this->classType = 'class';
        if (class_exists($this->facade)) {
            $this->extends = $this->facade;
        }
    }
}
