<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0093
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AccountCommand.php
 * Linhas ......: 136-154
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the customer group item for the given code
 *
 * @param \Aimeos\MShop\ContextIface $context Aimeos context object
 * @param string $code Unique customer group code
 * @return \Aimeos\MShop\Group\Item\Iface Aimeos customer group item object
 */
protected function getGroupItem(\Aimeos\MShop\ContextIface $context, string $code): \Aimeos\MShop\Group\Item\Iface
{
    $manager = \Aimeos\MShop::create($context, 'group');
    try {
        $item = $manager->find($code);
    } catch (\Aimeos\MShop\Exception $e) {
        $item = $manager->create();
        $item->setLabel($code);
        $item->setCode($code);
        $manager->save($item);
    }
    return $item;
}
