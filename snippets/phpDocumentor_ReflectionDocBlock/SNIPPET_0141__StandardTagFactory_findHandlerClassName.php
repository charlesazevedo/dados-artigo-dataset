<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0141
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 272-286
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determines the Fully Qualified Class Name of the Factory or Tag (containing a Factory Method `create`).
 *
 * @return class-string<Tag>|Tag|Factory
 */
private function findHandlerClassName(string $tagName, TypeContext $context)
{
    $handlerClassName = Generic::class;
    if (isset($this->tagHandlerMappings[$tagName])) {
        $handlerClassName = $this->tagHandlerMappings[$tagName];
    } elseif ($this->isAnnotation($tagName)) {
        // TODO: Annotation support is planned for a later stage and as such is disabled for now
        $tagName = (string) $this->fqsenResolver->resolve($tagName, $context);
        if (isset($this->annotationMappings[$tagName])) {
            $handlerClassName = $this->annotationMappings[$tagName];
        }
    }
    return $handlerClassName;
}
