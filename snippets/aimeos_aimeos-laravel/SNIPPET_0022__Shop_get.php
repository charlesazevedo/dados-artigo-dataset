<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0022
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Shop.php
 * Linhas ......: 59-71
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the HTML client for the given name
 *
 * @param string $name Name of the shop component
 * @return \Aimeos\Client\Html\Iface HTML client
 */
public function get(string $name): \Aimeos\Client\Html\Iface
{
    if (!isset($this->objects[$name])) {
        $client = \Aimeos\Client\Html::create($this->context, $name);
        $client->setView(clone $this->view);
        $client->init();
        $this->objects[$name] = $client;
    }
    return $this->objects[$name];
}
