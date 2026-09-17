<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0124
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 354-367
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add all macroable classes which are not already loaded as an alias and have defined macros.
 *
 * @param Collection $aliases
 */
protected function addMacroableClasses(Collection $aliases)
{
    $macroable = $this->getMacroableClasses($aliases);
    foreach ($macroable as $class) {
        $reflection = new ReflectionClass($class);
        if (!$reflection->getStaticProperties()['macros']) {
            continue;
        }
        $aliases[] = new Alias($this->config, $class, $class, [], $this->interfaces);
    }
}
