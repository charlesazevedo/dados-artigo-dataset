<?php
/**
 * filp_whoops:SNIPPET_0031
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 119-126
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Replace the part of the path that all files have in common.
 *
 * @param  string $path
 * @return string
 */
public function shorten($path)
{
    if ($this->applicationRootPath != "/") {
        $path = str_replace($this->applicationRootPath, '&hellip;', $path);
    }
    return $path;
}
