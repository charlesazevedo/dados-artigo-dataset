<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0053
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 562-587
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return void
 * @throws \ReflectionException
 */
protected function detectTemplateNames()
{
    $templateNames = [];
    foreach ($this->classes as $class) {
        $reflection = new ReflectionClass($class);
        $traits = collect($reflection->getTraitNames());
        $phpdoc = new DocBlock($reflection);
        $templates = $phpdoc->getTagsByName('template');
        /** @var TemplateTag $template */
        foreach ($templates as $template) {
            $templateNames[] = $template->getTemplateName();
        }
        foreach ($traits as $trait) {
            $phpdoc = new DocBlock(new ReflectionClass($trait));
            $templates = $phpdoc->getTagsByName('template');
            /** @var TemplateTag $template */
            foreach ($templates as $template) {
                $templateNames[] = $template->getTemplateName();
            }
        }
    }
    $this->templateNames = $templateNames;
}
