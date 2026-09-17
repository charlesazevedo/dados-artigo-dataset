<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0116
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/MethodParameterFactory.php
 * Linhas ......: 74-94
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<(array<mixed>|int|float|bool|string|object|null)> $defaultValue
 */
private function formatArray(array $defaultValue): string
{
    $formatedValue = '[';
    foreach ($defaultValue as $key => $value) {
        $method = 'format' . ucfirst(gettype($value));
        if (!method_exists($this, $method)) {
            continue;
        }
        $formatedValue .= $this->{$method}($value);
        if ($key === array_key_last($defaultValue)) {
            continue;
        }
        $formatedValue .= ',';
    }
    return $formatedValue . ']';
}
