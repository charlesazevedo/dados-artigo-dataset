<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0026
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/InvalidTag.php
 * Linhas ......: 117-135
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param mixed $value
 *
 * @return mixed
 *
 * @throws ReflectionException
 */
private function flattenArguments($value)
{
    if ($value instanceof Closure) {
        $closureReflection = new ReflectionFunction($value);
        $value = sprintf('(Closure at %s:%s)', $closureReflection->getFileName(), $closureReflection->getStartLine());
    } elseif (is_object($value)) {
        $value = sprintf('object(%s)', get_class($value));
    } elseif (is_resource($value)) {
        $value = sprintf('resource(%s)', get_resource_type($value));
    } elseif (is_array($value)) {
        $value = array_map([$this, 'flattenArguments'], $value);
    }
    return $value;
}
