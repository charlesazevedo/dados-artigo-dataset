<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0142
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 297-328
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Retrieves the arguments that need to be passed to the Factory Method with the given Parameters.
 *
 * @param ReflectionParameter[] $parameters
 * @param mixed[]               $locator
 *
 * @return mixed[] A series of values that can be passed to the Factory Method of the tag whose parameters
 *     is provided with this method.
 */
private function getArgumentsForParametersFromWiring(array $parameters, array $locator): array
{
    $arguments = [];
    foreach ($parameters as $parameter) {
        $type = $parameter->getType();
        $typeHint = null;
        if ($type instanceof ReflectionNamedType) {
            $typeHint = $type->getName();
            if ($typeHint === 'self') {
                $declaringClass = $parameter->getDeclaringClass();
                if ($declaringClass !== null) {
                    $typeHint = $declaringClass->getName();
                }
            }
        }
        $parameterName = $parameter->getName();
        if (isset($locator[$typeHint ?? ''])) {
            $arguments[$parameterName] = $locator[$typeHint ?? ''];
            continue;
        }
        if (isset($locator[$parameterName])) {
            $arguments[$parameterName] = $locator[$parameterName];
            continue;
        }
        $arguments[$parameterName] = null;
    }
    return $arguments;
}
