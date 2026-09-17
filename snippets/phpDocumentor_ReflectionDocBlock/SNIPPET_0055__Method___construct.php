<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0055
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Method.php
 * Linhas ......: 45-65
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Boolean Parameter, Long Line, Excessive Parameter List (EPL)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param MethodParameter[] $parameters
 */
public function __construct(string $methodName, array $parameters = [], ?Type $returnType = null, bool $static = false, ?Description $description = null, bool $returnsReference = false)
{
    Assert::stringNotEmpty($methodName);
    if ($returnType === null) {
        $returnType = new Void_();
    }
    $this->methodName = $methodName;
    $this->returnType = $returnType;
    $this->isStatic = $static;
    $this->description = $description;
    $this->returnsReference = $returnsReference;
    $this->parameters = $parameters;
}
