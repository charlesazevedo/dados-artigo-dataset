<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0091
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AccountCommand.php
 * Linhas ......: 95-107
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the group to the given user
 *
 * @param \Aimeos\MShop\ContextIface $context Aimeos context object
 * @param \Aimeos\MShop\Customer\Item\Iface $user Aimeos customer object
 * @return \Aimeos\MShop\Customer\Item\Iface Updated customer object
 */
protected function addGroups(\Aimeos\MShop\ContextIface $context, \Aimeos\MShop\Customer\Item\Iface $user): \Aimeos\MShop\Customer\Item\Iface
{
    if ($this->option('admin')) {
        $user = $this->addGroup($context, $user, 'admin');
    }
    if ($this->option('editor')) {
        $user = $this->addGroup($context, $user, 'editor');
    }
    return $user;
}
