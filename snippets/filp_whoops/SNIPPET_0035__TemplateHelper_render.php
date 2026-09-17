<?php
/**
 * filp_whoops:SNIPPET_0035
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 236-251
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Given a template path, render it within its own scope. This
 * method also accepts an array of additional variables to be
 * passed to the template.
 *
 * @param string $template
 */
public function render($template, ?array $additionalVariables = null)
{
    $variables = $this->getVariables();
    // Pass the helper to the template:
    $variables["tpl"] = $this;
    if ($additionalVariables !== null) {
        $variables = array_replace($variables, $additionalVariables);
    }
    call_user_func(function () {
        extract(func_get_arg(1));
        require func_get_arg(0);
    }, $template, $variables);
}
