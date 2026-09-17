<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0052
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 550-556
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return string[]
 */
public function getTemplateNames()
{
    if (!isset($this->templateNames)) {
        $this->detectTemplateNames();
    }
    return $this->templateNames;
}
