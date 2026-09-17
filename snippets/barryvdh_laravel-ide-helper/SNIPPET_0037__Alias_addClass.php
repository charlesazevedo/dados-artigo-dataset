<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0037
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 118-128
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Type Inconsistency, Poor Error Reporting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add one or more classes to analyze
 *
 * @param array|string $classes
 */
public function addClass($classes)
{
    $classes = (array) $classes;
    foreach ($classes as $class) {
        if (class_exists($class) || interface_exists($class)) {
            $this->classes[] = $class;
        } else {
            echo "Class not exists: {$class}\r\n";
        }
    }
}
