<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0095
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/PropertyFactory.php
 * Linhas ......: 33-48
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
    Assert::isInstanceOf($tagValue, PropertyTagValueNode::class);
    $description = $tagValue->getAttribute('description');
    if (is_string($description) === false) {
        $description = $tagValue->description;
    }
    return new Property(trim($tagValue->propertyName, '$'), $this->typeResolver->createType($tagValue->type, $context), $this->descriptionFactory->create($description, $context));
}
