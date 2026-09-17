<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0029
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/I18n.php
 * Linhas ......: 51-74
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates new translation objects.
 *
 * @param array $languageIds List of two letter ISO language IDs
 * @return \Aimeos\Base\Translation\Iface[] List of translation objects
 */
public function get(array $languageIds): array
{
    $i18nPaths = $this->aimeos->get()->getI18nPaths();
    foreach ($languageIds as $langid) {
        if (!isset($this->i18n[$langid])) {
            $i18n = new \Aimeos\Base\Translation\Gettext($i18nPaths, $langid);
            if ($this->config->get('shop.apc_enabled', false) == true) {
                $i18n = new \Aimeos\Base\Translation\Decorator\APC($i18n, $this->config->get('shop.apc_prefix', 'laravel:'));
            }
            if ($this->config->has('shop.i18n.' . $langid)) {
                $i18n = new \Aimeos\Base\Translation\Decorator\Memory($i18n, $this->config->get('shop.i18n.' . $langid));
            }
            $this->i18n[$langid] = $i18n;
        }
    }
    return $this->i18n;
}
