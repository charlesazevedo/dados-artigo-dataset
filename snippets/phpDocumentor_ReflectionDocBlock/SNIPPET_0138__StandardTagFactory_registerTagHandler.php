<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0138
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 201-220
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** {@inheritDoc} */
public function registerTagHandler(string $tagName, $handler): void
{
    Assert::stringNotEmpty($tagName);
    if (strpos($tagName, '\\') !== false && $tagName[0] !== '\\') {
        throw new InvalidArgumentException('A namespaced tag must have a leading backslash as it must be fully qualified');
    }
    if (is_object($handler)) {
        Assert::isInstanceOf($handler, Factory::class);
        $this->tagHandlerMappings[$tagName] = $handler;
        return;
    }
    Assert::classExists($handler);
    Assert::implementsInterface($handler, Tag::class);
    $this->tagHandlerMappings[$tagName] = $handler;
}
