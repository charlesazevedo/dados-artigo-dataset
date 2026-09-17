<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0018
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Locale.php
 * Linhas ......: 84-95
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the locale item for the current request
 *
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @param string $site Unique site code
 * @return \Aimeos\MShop\Locale\Item\Iface Locale item object
 */
public function getBackend(\Aimeos\MShop\ContextIface $context, string $site): \Aimeos\MShop\Locale\Item\Iface
{
    $localeManager = \Aimeos\MShop::create($context, 'locale');
    try {
        $localeItem = $localeManager->bootstrap($site, '', '', false, null, true);
    } catch (\Aimeos\MShop\Exception $e) {
        $localeItem = $localeManager->create();
    }
    return $localeItem->setCurrencyId(null)->setLanguageId(null);
}
