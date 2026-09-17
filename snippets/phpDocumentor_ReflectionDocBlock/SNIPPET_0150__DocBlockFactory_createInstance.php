<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0150
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 57-69
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Factory method for easy instantiation.
 *
 * @param array<string, class-string<Tag>|Factory> $additionalTags
 */
public static function createInstance(array $additionalTags = []): DocBlockFactoryInterface
{
    $fqsenResolver = new FqsenResolver();
    $tagFactory = StandardTagFactory::createInstance($fqsenResolver);
    $descriptionFactory = new DescriptionFactory($tagFactory);
    $docBlockFactory = new self($descriptionFactory, $tagFactory);
    foreach ($additionalTags as $tagName => $tagHandler) {
        $docBlockFactory->registerTagHandler($tagName, $tagHandler);
    }
    return $docBlockFactory;
}
