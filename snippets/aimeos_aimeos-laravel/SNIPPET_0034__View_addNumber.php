<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0034
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/View.php
 * Linhas ......: 154-170
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the "number" helper to the view object
 *
 * @param \Aimeos\Base\View\Iface $view View object
 * @param \Aimeos\Base\Config\Iface $config Configuration object
 * @param string|null $locale Code of the current language or null for no translation
 * @return \Aimeos\Base\View\Iface Modified view object
 */
protected function addNumber(\Aimeos\Base\View\Iface $view, \Aimeos\Base\Config\Iface $config, ?string $locale = null): \Aimeos\Base\View\Iface
{
    if (config('shop.num_formatter', 'Locale') === 'Locale') {
        $pattern = $config->get('client/html/common/format/pattern');
        $helper = new \Aimeos\Base\View\Helper\Number\Locale($view, $locale, $pattern);
    } else {
        $sep1000 = $config->get('client/html/common/format/separator1000', '');
        $decsep = $config->get('client/html/common/format/separatorDecimal', '.');
        $helper = new \Aimeos\Base\View\Helper\Number\Standard($view, $decsep, $sep1000);
    }
    return $view->addHelper('number', $helper);
}
