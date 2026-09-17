<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0119
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 195-224
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Complex Method, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find all aliases that are valid for us to render
 *
 * @return Collection
 */
protected function getValidAliases()
{
    $aliases = new Collection();
    // Get all aliases
    foreach ($this->getAliases() as $name => $facade) {
        // Skip the Redis facade, if not available (otherwise Fatal PHP Error)
        if ($facade == 'Illuminate\Support\Facades\Redis' && $name == 'Redis' && !class_exists('Predis\Client')) {
            continue;
        }
        // Skip the swoole
        if ($facade == 'SwooleTW\Http\Server\Facades\Server' && $name == 'Server' && !class_exists('Swoole\Http\Server')) {
            continue;
        }
        $magicMethods = array_key_exists($name, $this->magic) ? $this->magic[$name] : [];
        $alias = new Alias($this->config, $name, $facade, $magicMethods, $this->interfaces);
        if ($alias->isValid()) {
            //Add extra methods, from other classes (magic static calls)
            if (array_key_exists($name, $this->extra)) {
                $alias->addClass($this->extra[$name]);
            }
            $aliases[] = $alias;
        }
    }
    return $aliases;
}
