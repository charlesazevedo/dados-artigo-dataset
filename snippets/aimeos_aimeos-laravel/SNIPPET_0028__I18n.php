<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0028
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/I18n.php
 * Linhas ......: 14-75
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Service providing the internationalization objects
 */
class I18n
{
    /**
     * @var \Aimeos\Shop\Base\Aimeos
     */
    private $aimeos;
    /**
     * @var \Illuminate\Contracts\Config\Repository
     */
    private $config;
    /**
     * @var array
     */
    private $i18n = [];
    /**
     * Initializes the object
     *
     * @param \Illuminate\Contracts\Config\Repository $config Configuration object
     * @param \Aimeos\Shop\Base\Aimeos $aimeos Aimeos object
     */
    public function __construct(\Illuminate\Contracts\Config\Repository $config, \Aimeos\Shop\Base\Aimeos $aimeos)
    {
        $this->aimeos = $aimeos;
        $this->config = $config;
    }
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
}
