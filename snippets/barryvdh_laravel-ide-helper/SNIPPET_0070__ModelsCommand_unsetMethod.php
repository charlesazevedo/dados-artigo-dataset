<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0070
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1041-1049
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function unsetMethod($name)
{
    foreach ($this->methods as $k => $v) {
        if (strtolower($k) === strtolower($name)) {
            unset($this->methods[$k]);
            return;
        }
    }
}
