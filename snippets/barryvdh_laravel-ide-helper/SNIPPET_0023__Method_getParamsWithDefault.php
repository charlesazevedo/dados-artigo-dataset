<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0023
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 213-216
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the parameters for this method including default values
 *
 * @param bool $implode Whether to implode the array or not
 * @return string
 */
public function getParamsWithDefault($implode = true)
{
    return $implode ? implode(', ', $this->params_with_default) : $this->params_with_default;
}
