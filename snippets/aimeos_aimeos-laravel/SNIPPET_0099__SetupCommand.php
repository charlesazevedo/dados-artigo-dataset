<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0099
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/SetupCommand.php
 * Linhas ......: 18-67
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Names Poorly Defined, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Command for initializing or updating the Aimeos database tables
 */
class SetupCommand extends AbstractCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aimeos:setup
		{site? : Site for updating database entries}
		{tplsite=default : Site used as template for creating the new one}
		{--q : Quiet}
		{--v=v : Verbosity level}
		{--option=* : Setup configuration, name and value are separated by colon like "setup/default/demo:1"}
	';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize or update the Aimeos database tables';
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
}
