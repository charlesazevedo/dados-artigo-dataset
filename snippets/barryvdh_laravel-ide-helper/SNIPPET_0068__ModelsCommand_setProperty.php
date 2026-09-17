<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0068
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1005-1027
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Dead Code, Excessive Parameter List (EPL)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string      $name
 * @param string|null $type
 * @param bool|null   $read
 * @param bool|null   $write
 * @param string|null $comment
 * @param bool        $nullable
 */
public function setProperty($name, $type = null, $read = null, $write = null, $comment = '', $nullable = false)
{
    if (!isset($this->properties[$name])) {
        $this->properties[$name] = [];
        $this->properties[$name]['type'] = 'mixed';
        $this->properties[$name]['read'] = false;
        $this->properties[$name]['write'] = false;
        $this->properties[$name]['comment'] = (string) $comment;
    }
    if ($type !== null) {
        $newType = $this->getTypeOverride($type);
        if ($nullable) {
            $newType = $this->wrapIntersectionType($newType) . '|null';
        }
        $this->properties[$name]['type'] = $newType;
    }
    if ($read !== null) {
        $this->properties[$name]['read'] = $read;
    }
    if ($write !== null) {
        $this->properties[$name]['write'] = $write;
    }
}
