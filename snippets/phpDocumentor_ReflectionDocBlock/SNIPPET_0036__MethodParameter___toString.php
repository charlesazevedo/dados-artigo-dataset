<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0036
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/MethodParameter.php
 * Linhas ......: 79-90
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __toString(): string
{
    return $this->getType() . ' ' . ($this->isReference() ? '&' : '') . ($this->isVariadic() ? '...' : '') . '$' . $this->getName() . ($this->defaultValue !== self::NO_DEFAULT_VALUE ? ' = ' . (new MethodParameterFactory())->format($this->defaultValue) : '');
}
