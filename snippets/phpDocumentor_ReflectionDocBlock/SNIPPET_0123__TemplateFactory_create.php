<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0123
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/TemplateFactory.php
 * Linhas ......: 32-50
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
    Assert::isInstanceOf($tagValue, TemplateTagValueNode::class);
    $name = $tagValue->name;
    $description = $tagValue->getAttribute('description');
    if (is_string($description) === false) {
        $description = $tagValue->description;
    }
    return new Template($name, $this->typeResolver->createType($tagValue->bound, $context), $this->typeResolver->createType($tagValue->default, $context), $this->descriptionFactory->create($description, $context));
}
