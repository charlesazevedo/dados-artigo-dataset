<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0146
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Serializer.php
 * Linhas ......: 80-104
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generate a DocBlock comment.
 *
 * @param DocBlock $docblock The DocBlock to serialize.
 *
 * @return string The serialized doc block.
 */
public function getDocComment(DocBlock $docblock): string
{
    $indent = str_repeat($this->indentString, $this->indent);
    $firstIndent = $this->isFirstLineIndented ? $indent : '';
    // 3 === strlen(' * ')
    $wrapLength = $this->lineLength !== null ? $this->lineLength - strlen($indent) - 3 : null;
    $text = $this->removeTrailingSpaces($indent, $this->addAsterisksForEachLine($indent, $this->getSummaryAndDescriptionTextBlock($docblock, $wrapLength)));
    $comment = $firstIndent . "/**\n";
    if ($text) {
        $comment .= $indent . ' * ' . $text . "\n";
        $comment .= $indent . " *\n";
    }
    $comment = $this->addTagBlock($docblock, $wrapLength, $indent, $comment);
    return str_replace("\n", $this->lineEnding, $comment . $indent . ' */');
}
