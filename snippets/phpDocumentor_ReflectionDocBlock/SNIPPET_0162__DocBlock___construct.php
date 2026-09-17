<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0162
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock.php
 * Linhas ......: 48-70
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Boolean Parameter, Long Line, Excessive Parameter List (EPL)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param DocBlock\Tag[] $tags
 * @param Types\Context  $context  The context in which the DocBlock occurs.
 * @param Location       $location The location within the file that this DocBlock occurs in.
 */
public function __construct(string $summary = '', ?DocBlock\Description $description = null, array $tags = [], ?Types\Context $context = null, ?Location $location = null, bool $isTemplateStart = false, bool $isTemplateEnd = false)
{
    Assert::allIsInstanceOf($tags, Tag::class);
    $this->summary = $summary;
    $this->description = $description ?: new DocBlock\Description('');
    foreach ($tags as $tag) {
        $this->addTag($tag);
    }
    $this->context = $context;
    $this->location = $location;
    $this->isTemplateEnd = $isTemplateEnd;
    $this->isTemplateStart = $isTemplateStart;
}
