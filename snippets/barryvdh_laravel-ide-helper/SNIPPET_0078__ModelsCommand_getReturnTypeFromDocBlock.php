<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0078
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1431-1449
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get method return type based on it DocBlock comment
 *
 * @param \ReflectionMethod $reflection
 * @param ?\Reflector $reflectorForContext
 *
 * @return null|string
 */
protected function getReturnTypeFromDocBlock(\ReflectionMethod $reflection, ?\Reflector $reflectorForContext = null)
{
    $context = $this->getDocBlockContext($reflectorForContext ?? $reflection);
    $type = null;
    $phpdoc = new DocBlock($reflection, $context);
    if ($phpdoc->hasTag('return')) {
        $returnTag = $phpdoc->getTagsByName('return')[0];
        $typeParser = new PhpDocReturnTypeParser($returnTag->getContent(), $context->getNamespaceAliases());
        if ($typeAlias = $typeParser->parse()) {
            return $typeAlias;
        }
        $type = $phpdoc->getTagsByName('return')[0]->getType();
    }
    return $type;
}
