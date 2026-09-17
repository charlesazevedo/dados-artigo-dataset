<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0094
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AbstractCommand.php
 * Linhas ......: 17-92
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Common base class for all commands
 */
abstract class AbstractCommand extends Command
{
    /**
     * Adds the configuration options from the input object to the given context
     *
     * @param \Aimeos\MShop\ContextIface $ctx Context object
     */
    protected function addConfig(\Aimeos\MShop\ContextIface $ctx): \Aimeos\MShop\ContextIface
    {
        $config = $ctx->config();
        foreach ((array) $this->option('option') as $option) {
            list($name, $value) = explode(':', $option);
            $config->set($name, $value);
        }
        return $ctx;
    }
    /**
     * Executes the function for all given sites
     *
     * @param \Aimeos\MShop\ContextIface $context Context object
     * @param \Closure $fcn Function to execute
     * @param array|string|null $sites Site codes
     */
    protected function exec(\Aimeos\MShop\ContextIface $context, \Closure $fcn, $sites)
    {
        $process = $context->process();
        $aimeos = $this->getLaravel()->make('aimeos')->get();
        $siteManager = \Aimeos\MShop::create($context, 'locale/site');
        $localeManager = \Aimeos\MShop::create($context, 'locale');
        $filter = $siteManager->filter();
        $start = 0;
        if (!empty($sites)) {
            $filter->add(['locale.site.code' => !is_array($sites) ? explode(' ', (string) $sites) : $sites]);
        }
        do {
            $siteItems = $siteManager->search($filter->slice($start));
            foreach ($siteItems as $siteItem) {
                \Aimeos\MShop::cache(true);
                \Aimeos\MAdmin::cache(true);
                $localeItem = $localeManager->bootstrap($siteItem->getCode(), '', '', false);
                $localeItem->setLanguageId(null);
                $localeItem->setCurrencyId(null);
                $lcontext = clone $context;
                $lcontext->setLocale($localeItem);
                $tmplPaths = $aimeos->getTemplatePaths('controller/jobs/templates', $siteItem->getTheme());
                $view = $this->getLaravel()->make('aimeos.view')->create($lcontext, $tmplPaths);
                $lcontext->setView($view);
                $config = $lcontext->config();
                $config->apply($siteItem->getConfig());
                $process->start($fcn, [$lcontext, $aimeos], false);
            }
            $count = count($siteItems);
            $start += $count;
        } while ($count === $filter->getLimit());
        $process->wait();
    }
}
