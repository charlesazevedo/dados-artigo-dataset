<?php
/**
 * vlucas_phpdotenv:SNIPPET_0060
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Value.php
 * Linhas ......: 57-63
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a new value instance, appending the characters.
 *
 * @param string $chars
 * @param bool   $var
 *
 * @return \Dotenv\Parser\Value
 */
public function append(string $chars, bool $var)
{
    return new self($this->chars . $chars, $var ? \array_merge($this->vars, [Str::len($this->chars)]) : $this->vars);
}
