<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0037
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/View.php
 * Linhas ......: 267-290
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the "url" helper to the view object
 *
 * @param \Aimeos\Base\View\Iface $view View object
 * @return \Aimeos\Base\View\Iface Modified view object
 */
protected function addUrl(\Aimeos\Base\View\Iface $view): \Aimeos\Base\View\Iface
{
    $fixed = ['site' => config('shop.multishop') ? config('shop.mshop.locale.site', 'default') : '', 'locale' => config('shop.multilocale') ? app()->getLocale() : '', 'currency' => ''];
    if (Route::current()) {
        $fixed['site'] = Request::route('site', $fixed['site']);
        $fixed['locale'] = Request::route('locale', $fixed['locale']);
        $fixed['currency'] = Request::route('currency', $fixed['currency']);
    }
    $fixed['site'] = Request::input('site', $fixed['site']);
    $fixed['locale'] = Request::input('locale', $fixed['locale']);
    $fixed['currency'] = Request::input('currency', $fixed['currency']);
    $helper = new \Aimeos\Base\View\Helper\Url\Laravel($view, app('url'), array_filter($fixed));
    $view->addHelper('url', $helper);
    return $view;
}
