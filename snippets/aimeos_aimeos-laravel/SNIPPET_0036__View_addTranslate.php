<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0036
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/View.php
 * Linhas ......: 242-258
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the "translate" helper to the view object
 *
 * @param \Aimeos\Base\View\Iface $view View object
 * @param string|null $locale ISO language code, e.g. "de" or "de_CH"
 * @return \Aimeos\Base\View\Iface Modified view object
 */
protected function addTranslate(\Aimeos\Base\View\Iface $view, ?string $locale = null): \Aimeos\Base\View\Iface
{
    if ($locale !== null) {
        $i18n = $this->i18n->get(array($locale));
        $translation = $i18n[$locale];
    } else {
        $translation = new \Aimeos\Base\Translation\None('en');
    }
    $helper = new \Aimeos\Base\View\Helper\Translate\Standard($view, $translation);
    $view->addHelper('translate', $helper);
    return $view;
}
