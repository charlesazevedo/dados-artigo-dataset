<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0092
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AccountCommand.php
 * Linhas ......: 117-126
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
 * @param string $group Unique customer group code
 */
protected function addGroup(\Aimeos\MShop\ContextIface $context, \Aimeos\MShop\Customer\Item\Iface $user, string $group): \Aimeos\MShop\Customer\Item\Iface
{
    $msg = 'Add "%1$s" group to user "%2$s" for site "%3$s"';
    $site = $this->argument('site') ?: config('shop.mshop.locale.site', 'default');
    $this->info(sprintf($msg, $group, $user->getCode(), $site));
    $item = $this->getGroupItem($context, $group);
    return $user->setGroups(array_merge($user->getGroups(), [$item->getId()]));
}
