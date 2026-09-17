<?php
/**
 * filp_whoops:SNIPPET_0086
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 266-273
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Dump variable.
 *
 * @param mixed $var
 * @return void
 */
protected function dump($var)
{
    if ($this->dumper) {
        call_user_func($this->dumper, $var);
    } else {
        var_dump($var);
    }
}
