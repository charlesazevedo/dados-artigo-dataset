<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0109
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/MethodFactory.php
 * Linhas ......: 38-67
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency, Long Line, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function create(PhpDocTagNode $node, Context $context): Tag
{
    $tagValue = $node->value;
    Assert::isInstanceOf($tagValue, MethodTagValueNode::class);
    return new Method($tagValue->methodName, array_map(function (MethodTagValueParameterNode $param) use ($context) {
        return new MethodParameter(trim($param->parameterName, '$'), $param->type === null ? new Mixed_() : $this->typeResolver->createType($param->type, $context), $param->isReference, $param->isVariadic, $param->defaultValue === null ? MethodParameter::NO_DEFAULT_VALUE : (string) $param->defaultValue);
    }, $tagValue->parameters), $this->createReturnType($tagValue, $context), $tagValue->isStatic, $this->descriptionFactory->create($tagValue->description, $context), false);
}
