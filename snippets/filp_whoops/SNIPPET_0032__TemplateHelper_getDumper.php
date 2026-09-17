<?php
/**
 * filp_whoops:SNIPPET_0032
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 128-153
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Long Line, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function getDumper()
{
    if (!$this->htmlDumper && class_exists('Symfony\Component\VarDumper\Cloner\VarCloner')) {
        $this->htmlDumperOutput = new HtmlDumperOutput();
        // re-use the same var-dumper instance, so it won't re-render the global styles/scripts on each dump.
        $this->htmlDumper = new HtmlDumper($this->htmlDumperOutput);
        $styles = ['default' => 'color:#FFFFFF; line-height:normal; font:12px "Inconsolata", "Fira Mono", "Source Code Pro", Monaco, Consolas, "Lucida Console", monospace !important; word-wrap: break-word; white-space: pre-wrap; position:relative; z-index:99999; word-break: normal', 'num' => 'color:#BCD42A', 'const' => 'color: #4bb1b1;', 'str' => 'color:#BCD42A', 'note' => 'color:#ef7c61', 'ref' => 'color:#A0A0A0', 'public' => 'color:#FFFFFF', 'protected' => 'color:#FFFFFF', 'private' => 'color:#FFFFFF', 'meta' => 'color:#FFFFFF', 'key' => 'color:#BCD42A', 'index' => 'color:#ef7c61'];
        $this->htmlDumper->setStyles($styles);
    }
    return $this->htmlDumper;
}
