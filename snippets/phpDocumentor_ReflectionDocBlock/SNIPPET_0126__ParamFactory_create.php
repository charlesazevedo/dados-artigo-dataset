<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0126
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/ParamFactory.php
 * Linhas ......: 39-76
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function create(PhpDocTagNode $node, Context $context): Tag
{
    $tagValue = $node->value;
    if ($tagValue instanceof InvalidTagValueNode) {
        return InvalidTag::create($tagValue->value, 'param')->withError(ParserException::from($tagValue->exception));
    }
    Assert::isInstanceOfAny($tagValue, [ParamTagValueNode::class, TypelessParamTagValueNode::class]);
    if (($tagValue->type ?? null) instanceof OffsetAccessTypeNode) {
        return InvalidTag::create((string) $tagValue, 'param');
    }
    $description = $tagValue->getAttribute('description');
    if (is_string($description) === false) {
        $description = $tagValue->description;
    }
    return new Param(trim($tagValue->parameterName, '$'), $this->typeResolver->createType($tagValue->type ?? new IdentifierTypeNode('mixed'), $context), $tagValue->isVariadic, $this->descriptionFactory->create($description, $context), $tagValue->isReference);
}
