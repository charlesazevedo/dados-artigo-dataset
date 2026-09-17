<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0115
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/MethodParameterFactory.php
 * Linhas ......: 33-41
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Formats the given default value to a string-able mixin
 *
 * @param mixed $defaultValue
 */
public function format($defaultValue): string
{
    $method = 'format' . ucfirst(gettype($defaultValue));
    if (method_exists($this, $method)) {
        return $this->{$method}($defaultValue);
    }
    return '';
}
