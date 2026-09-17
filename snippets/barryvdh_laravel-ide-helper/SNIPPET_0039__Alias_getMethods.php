<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0039
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 230-239
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the methods found by this Alias
 *
 * @return array|Method[]
 */
public function getMethods()
{
    if (count($this->methods) > 0) {
        return $this->methods;
    }
    $this->addMagicMethods();
    $this->detectMethods();
    return $this->methods;
}
