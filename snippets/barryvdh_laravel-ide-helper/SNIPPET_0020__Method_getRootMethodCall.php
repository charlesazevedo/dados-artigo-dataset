<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0020
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 136-143
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return string
 */
public function getRootMethodCall()
{
    if ($this->isInstanceCall()) {
        return "\$instance->{$this->getRealName()}({$this->getParams()})";
    } else {
        return "{$this->getRoot()}::{$this->getRealName()}({$this->getParams()})";
    }
}
