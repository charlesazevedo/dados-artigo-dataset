<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0069
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1029-1039
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function setMethod($name, $type = '', $arguments = [], $comment = '')
{
    $methods = array_change_key_case($this->methods, CASE_LOWER);
    if (!isset($methods[strtolower($name)])) {
        $this->methods[$name] = [];
        $this->methods[$name]['type'] = $type;
        $this->methods[$name]['arguments'] = $arguments;
        $this->methods[$name]['comment'] = $comment;
    }
}
