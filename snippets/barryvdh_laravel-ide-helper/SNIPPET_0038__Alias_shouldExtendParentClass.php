<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0038
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 192-196
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if this class should extend the parent class
 */
public function shouldExtendParentClass()
{
    return $this->parentClass && !is_subclass_of($this->extends, Facade::class);
}
