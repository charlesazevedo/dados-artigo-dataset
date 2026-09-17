<?php
/**
 * filp_whoops:SNIPPET_0041
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/HtmlDumperOutput.php
 * Linhas ......: 14-36
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Used as output callable for Symfony\Component\VarDumper\Dumper\HtmlDumper::dump()
 *
 * @see TemplateHelper::dump()
 */
class HtmlDumperOutput
{
    private $output;
    public function __invoke($line, $depth)
    {
        // A negative depth means "end of dump"
        if ($depth >= 0) {
            // Adds a two spaces indentation to the line
            $this->output .= str_repeat('  ', $depth) . $line . "\n";
        }
    }
    public function getOutput()
    {
        return $this->output;
    }
    public function clear()
    {
        $this->output = null;
    }
}
