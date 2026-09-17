<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0027
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 330-337
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Should the function return a value?
 *
 * @return bool
 */
public function shouldReturn()
{
    if ($this->return !== 'void' && $this->method->name !== '__construct') {
        return true;
    }
    return false;
}
