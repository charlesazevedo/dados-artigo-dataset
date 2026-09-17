<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0056
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Method.php
 * Linhas ......: 101-129
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Complex Method, Long Line, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __toString(): string
{
    $arguments = [];
    foreach ($this->parameters as $parameter) {
        $arguments[] = (string) $parameter;
    }
    $argumentStr = '(' . implode(', ', $arguments) . ')';
    if ($this->description) {
        $description = $this->description->render();
    } else {
        $description = '';
    }
    $static = $this->isStatic ? 'static' : '';
    $returnType = (string) $this->returnType;
    $methodName = $this->methodName;
    $reference = $this->returnsReference ? '&' : '';
    return $static . ($returnType !== '' ? ($static !== '' ? ' ' : '') . $returnType : '') . ($methodName !== '' ? ($static !== '' || $returnType !== '' ? ' ' : '') . $reference . $methodName : '') . $argumentStr . ($description !== '' ? ' ' . $description : '');
}
