<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0050
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 506-526
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Type Inconsistency, Unnecessary Object Allocation
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/*
 * Get the docblock for this alias
 *
 * @param string $prefix
 * @return mixed
 */
public function getDocComment($prefix = "\t\t")
{
    $serializer = new DocBlockSerializer(1, $prefix);
    if (!$this->phpdoc) {
        return '';
    }
    if ($this->config->get('ide-helper.include_class_docblocks')) {
        // if a class doesn't expose any DocBlock tags
        // we can perform reflection on the class and
        // add in the original class DocBlock
        if (count($this->phpdoc->getTags()) === 0) {
            $class = new ReflectionClass($this->root);
            $this->phpdoc = new DocBlock($class->getDocComment());
        }
    }
    $this->removeDuplicateMethodsFromPhpDoc();
    return $serializer->getDocComment($this->phpdoc);
}
