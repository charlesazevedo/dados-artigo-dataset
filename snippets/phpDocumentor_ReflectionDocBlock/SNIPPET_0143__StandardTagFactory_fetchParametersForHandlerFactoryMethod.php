<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0143
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 338-348
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Retrieves a series of ReflectionParameter objects for the static 'create' method of the given
 * tag handler class name.
 *
 * @param class-string<Tag>|Tag|Factory $handler
 *
 * @return ReflectionParameter[]
 */
private function fetchParametersForHandlerFactoryMethod($handler): array
{
    $handlerClassName = is_object($handler) ? get_class($handler) : $handler;
    if (!isset($this->tagHandlerParameterCache[$handlerClassName])) {
        $methodReflection = new ReflectionMethod($handlerClassName, 'create');
        $this->tagHandlerParameterCache[$handlerClassName] = $methodReflection->getParameters();
    }
    return $this->tagHandlerParameterCache[$handlerClassName];
}
