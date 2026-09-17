<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0017
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Locale.php
 * Linhas ......: 48-74
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the locale item for the current request
 *
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @return \Aimeos\MShop\Locale\Item\Iface Locale item object
 */
public function get(\Aimeos\MShop\ContextIface $context): \Aimeos\MShop\Locale\Item\Iface
{
    if ($this->locale === null) {
        $site = config('shop.mshop.locale.site', 'default');
        $lang = app()->getLocale();
        $currency = '';
        if (Route::current()) {
            $site = Request::route('site', $site);
            $lang = Request::route('locale', $lang);
            $currency = Request::route('currency', $currency);
        }
        $site = Request::input('site', $site);
        $lang = Request::input('locale', $lang);
        $currency = Request::input('currency', $currency);
        $localeManager = \Aimeos\MShop::create($context, 'locale');
        $disableSites = $this->config->get('shop.disableSites', true);
        $this->locale = $localeManager->bootstrap($site, $lang, $currency, $disableSites);
    }
    return $this->locale;
}
