<?php
/**
 * filp_whoops:SNIPPET_0094
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 139-178
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Other, Long Line, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Constructor.
 *
 * @return void
 */
public function __construct()
{
    if (ini_get('xdebug.file_link_format') || get_cfg_var('xdebug.file_link_format')) {
        // Register editor using xdebug's file_link_format option.
        $this->editors['xdebug'] = function ($file, $line) {
            return str_replace(['%f', '%l'], [$file, $line], ini_get('xdebug.file_link_format') ?: get_cfg_var('xdebug.file_link_format'));
        };
        // If xdebug is available, use it as default editor.
        $this->setEditor('xdebug');
    }
    // Add the default, local resource search path:
    $this->searchPaths[] = __DIR__ . "/../Resources";
    // blacklist php provided auth based values
    $this->blacklist('_SERVER', 'PHP_AUTH_PW');
    $this->templateHelper = new TemplateHelper();
    if (class_exists('Symfony\Component\VarDumper\Cloner\VarCloner')) {
        $cloner = new VarCloner();
        // Only dump object internals if a custom caster exists for performance reasons
        // https://github.com/filp/whoops/pull/404
        $cloner->addCasters(['*' => function ($obj, $a, $stub, $isNested, $filter = 0) {
            $class = $stub->class;
            $classes = [$class => $class] + class_parents($obj) + class_implements($obj);
            foreach ($classes as $class) {
                if (isset(AbstractCloner::$defaultCasters[$class])) {
                    return $a;
                }
            }
            // Remove all internals
            return [];
        }]);
        $this->templateHelper->setCloner($cloner);
    }
}
