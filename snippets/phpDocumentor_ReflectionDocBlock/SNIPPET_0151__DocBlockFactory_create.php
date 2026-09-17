<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0151
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 75-107
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param object|string $docblock A string containing the DocBlock to parse or an object supporting the
 *                                getDocComment method (such as a ReflectionClass object).
 */
public function create($docblock, ?Types\Context $context = null, ?Location $location = null): DocBlock
{
    if (is_object($docblock)) {
        if (!method_exists($docblock, 'getDocComment')) {
            $exceptionMessage = 'Invalid object passed; the given object must support the getDocComment method';
            throw new InvalidArgumentException($exceptionMessage);
        }
        $docblock = $docblock->getDocComment();
        Assert::string($docblock);
    }
    Assert::stringNotEmpty($docblock);
    if ($context === null) {
        $context = new Types\Context('');
    }
    $parts = $this->splitDocBlock($this->stripDocComment($docblock));
    [$templateMarker, $summary, $description, $tags] = $parts;
    return new DocBlock($summary, $description ? $this->descriptionFactory->create($description, $context) : null, $this->parseTagBlock($tags, $context), $context, $location, $templateMarker === '#@+', $templateMarker === '#@-');
}
