<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0024
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 223-249
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the description and get the inherited docs.
 *
 * @param DocBlock $phpdoc
 */
protected function normalizeDescription(DocBlock $phpdoc)
{
    //Get the short + long description from the DocBlock
    $description = $phpdoc->getText();
    //Loop through parents/interfaces, to fill in {@inheritdoc}
    if (strpos($description, '{@inheritdoc}') !== false) {
        $inheritdoc = $this->getInheritDoc($this->method);
        $inheritDescription = $inheritdoc->getText();
        $description = str_replace('{@inheritdoc}', $inheritDescription, $description);
        $phpdoc->setText($description);
        $this->normalizeParams($inheritdoc);
        $this->normalizeReturn($inheritdoc);
        //Add the tags that are inherited
        $inheritTags = $inheritdoc->getTags();
        if ($inheritTags) {
            /** @var Tag $tag */
            foreach ($inheritTags as $tag) {
                $tag->setDocBlock();
                $phpdoc->appendTag($tag);
            }
        }
    }
}
