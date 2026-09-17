<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0100
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/SetupCommand.php
 * Linhas ......: 46-66
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Names Poorly Defined, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Execute the console command.
 *
 * @return mixed
 */
public function handle()
{
    \Aimeos\MShop::cache(false);
    \Aimeos\MAdmin::cache(false);
    $template = $this->argument('tplsite');
    if (($site = $this->argument('site')) === null) {
        $site = config('shop.mshop.locale.site', 'default');
    }
    $boostrap = $this->getLaravel()->make('aimeos')->get();
    $ctx = $this->getLaravel()->make('aimeos.context')->get(false, 'command');
    $this->info(sprintf('Initializing or updating the Aimeos database tables for site "%1$s"', $site));
    \Aimeos\Setup::use($boostrap)->verbose($this->option('q') ? '' : $this->option('v'))->context($this->addConfig($ctx->setEditor('aimeos:setup')))->up($site, $template);
}
