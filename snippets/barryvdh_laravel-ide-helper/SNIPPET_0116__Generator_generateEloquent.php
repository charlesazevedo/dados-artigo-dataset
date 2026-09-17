<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0116
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 91-115
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function generateEloquent()
{
    $name = 'Eloquent';
    $facade = Model::class;
    $magicMethods = array_key_exists($name, $this->magic) ? $this->magic[$name] : [];
    $alias = new Alias($this->config, $name, $facade, $magicMethods, $this->interfaces);
    if (!$alias->isValid()) {
        throw new \RuntimeException('Cannot generate Eloquent helper');
    }
    //Add extra methods, from other classes (magic static calls)
    if (array_key_exists($name, $this->extra)) {
        $alias->addClass($this->extra[$name]);
    }
    $app = app();
    return $this->view->make('ide-helper::helper')->with('namespaces_by_extends_ns', [])->with('namespaces_by_alias_ns', ['__root' => [$alias]])->with('real_time_facades', [])->with('helpers', '')->with('include_fluent', false)->with('factories', [])->render();
}
