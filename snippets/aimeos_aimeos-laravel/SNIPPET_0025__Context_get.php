<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0025
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Context.php
 * Linhas ......: 71-108
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Type Inconsistency, High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the current context
 *
 * @param bool $locale True to add locale object to context, false if not (deprecated, use \Aimeos\Shop\Base\Locale)
 * @param string $type Configuration type, i.e. "frontend" or "backend" (deprecated, use \Aimeos\Shop\Base\Config)
 * @return \Aimeos\MShop\ContextIface Context object
 */
public function get(bool $locale = true, string $type = 'frontend'): \Aimeos\MShop\ContextIface
{
    $config = $this->config->get($type);
    if ($this->context === null) {
        $context = new \Aimeos\MShop\Context();
        $context->setConfig($config);
        $this->addDataBaseManager($context);
        $this->addFilesystemManager($context);
        $this->addMessageQueueManager($context);
        $this->addLogger($context);
        $this->addCache($context);
        $this->addMailer($context);
        $this->addNonce($context);
        $this->addPassword($context);
        $this->addProcess($context);
        $this->addSession($context);
        $this->addToken($context);
        $this->addUserGroups($context);
        $this->context = $context;
    }
    $this->context->setConfig($config);
    if ($locale === true) {
        $localeItem = $this->locale->get($this->context);
        $this->context->setLocale($localeItem);
        $this->context->setI18n($this->i18n->get(array($localeItem->getLanguageId())));
        $config->apply($localeItem->getSiteItem()->getConfig());
    }
    return $this->context;
}
