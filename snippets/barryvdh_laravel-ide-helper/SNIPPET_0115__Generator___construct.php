<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0115
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 45-72
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Other, Null Safety, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param \Illuminate\Config\Repository $config
 * @param \Illuminate\View\Factory $view
 * @param ?OutputInterface $output
 * @param string $helpers
 */
public function __construct(
    /*ConfigRepository */
    $config,
    /* Illuminate\View\Factory */
    $view,
    ?OutputInterface $output = null,
    $helpers = ''
)
{
    $this->config = $config;
    $this->view = $view;
    $this->output = $output;
    // Find the drivers to add to the extra/interfaces
    $this->detectDrivers();
    $this->extra = array_merge($this->extra, $this->config->get('ide-helper.extra', []));
    $this->magic = array_merge($this->magic, $this->config->get('ide-helper.magic', []));
    $this->interfaces = array_merge($this->interfaces, $this->config->get('ide-helper.interfaces', []));
    Macro::setDefaultReturnTypes($this->config->get('ide-helper.macro_default_return_types', [\Illuminate\Http\Client\Factory::class => \Illuminate\Http\Client\PendingRequest::class]));
    // Make all interface classes absolute
    foreach ($this->interfaces as &$interface) {
        $interface = '\\' . ltrim($interface, '\\');
    }
    $this->helpers = $helpers;
}
