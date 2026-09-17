<?php
/**
 * filp_whoops:SNIPPET_0036
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 281-285
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Gets a single template variable, by its name, or
 * $defaultValue if the variable does not exist
 *
 * @param  string $variableName
 * @param  mixed  $defaultValue
 * @return mixed
 */
public function getVariable($variableName, $defaultValue = null)
{
    return isset($this->variables[$variableName]) ? $this->variables[$variableName] : $defaultValue;
}
