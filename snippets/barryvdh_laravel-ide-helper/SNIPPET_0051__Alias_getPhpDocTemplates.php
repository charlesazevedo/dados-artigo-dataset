<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0051
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 532-545
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param $prefix
 * @return string
 */
public function getPhpDocTemplates($prefix = "\t\t")
{
    $templateDoc = new DocBlock('');
    $serializer = new DocBlockSerializer(1, $prefix);
    foreach ($this->getTemplateNames() as $templateName) {
        $template = new TemplateTag('template', $templateName);
        $template->setBound('static');
        $template->setDocBlock($templateDoc);
        $templateDoc->appendTag($template);
    }
    return $serializer->getDocComment($templateDoc);
}
