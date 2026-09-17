<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0037
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1391-1401
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Magic overloading method.
 *
 * @param string $name
 * @param array $arguments
 * @return bool
 * @throws BadMethodCallException when the method doesn't exist and doesn't start with 'is'
 * @throws \Exception
 */
public function __call(string $name, array $arguments): bool
{
    // make sure the name starts with 'is', otherwise
    if (!str_starts_with($name, 'is')) {
        throw new BadMethodCallException("No such method exists: {$name}");
    }
    $ruleName = substr($name, 2);
    return $this->is($ruleName);
}
