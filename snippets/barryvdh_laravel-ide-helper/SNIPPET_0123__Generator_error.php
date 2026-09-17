<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0123
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 340-347
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Write a string as error output.
 *
 * @param  string  $string
 * @return void
 */
protected function error($string)
{
    if ($this->output) {
        $this->output->writeln("<error>{$string}</error>");
    } else {
        echo $string . "\r\n";
    }
}
