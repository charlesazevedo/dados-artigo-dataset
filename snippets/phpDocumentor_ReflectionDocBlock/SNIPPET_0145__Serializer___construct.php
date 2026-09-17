<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0145
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Serializer.php
 * Linhas ......: 57-71
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter, Excessive Parameter List (EPL), Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a Serializer instance.
 *
 * @param int       $indent          The number of times the indent string is repeated.
 * @param string    $indentString    The string to indent the comment with.
 * @param bool      $indentFirstLine Whether to indent the first line.
 * @param int|null  $lineLength      The max length of a line or NULL to disable line wrapping.
 * @param Formatter $tagFormatter    A custom tag formatter, defaults to PassthroughFormatter.
 * @param string    $lineEnding      Line ending used in the output, by default \n is used.
 */
public function __construct(int $indent = 0, string $indentString = ' ', bool $indentFirstLine = true, ?int $lineLength = null, ?Formatter $tagFormatter = null, string $lineEnding = "\n")
{
    $this->indent = $indent;
    $this->indentString = $indentString;
    $this->isFirstLineIndented = $indentFirstLine;
    $this->lineLength = $lineLength;
    $this->tagFormatter = $tagFormatter ?: new PassthroughFormatter();
    $this->lineEnding = $lineEnding;
}
