<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0014
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Mcp/Server.php
 * Linhas ......: 18-48
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Laravel MCP server exposing the Aimeos administration tools
 */
class Server extends \Laravel\Mcp\Server
{
    protected string $name = 'Aimeos Admin';
    protected string $version = '1.0.0';
    protected string $instructions = 'Manage the Aimeos shop using the available administrative tools.';
    /**
     * Initializes the Aimeos context and tool catalog for the current request.
     */
    protected function boot(): void
    {
        if (config('shop.authorize', true)) {
            Gate::authorize('admin', [Server::class, array_merge(config('shop.roles', ['admin', 'editor']), ['api'])]);
        }
        $site = Request::route('site') ?? Request::get('site', config('shop.mshop.locale.site', 'default'));
        $lang = Request::get('locale', config('app.locale', 'en'));
        $context = app('aimeos.context')->get(false, 'backend');
        $context->setI18n(app('aimeos.i18n')->get([$lang, 'en']));
        $context->setLocale(app('aimeos.locale')->getBackend($context, $site));
        $context->config()->apply($context->locale()->getSiteItem()->getConfig());
        $context->setView(app('aimeos.view')->create($context, [], $lang));
        $this->tools = array_map(fn(\Aimeos\Admin\Mcp\Tool $tool) => new Tool($tool), array_values(\Aimeos\Admin\Mcp\Tools::create($context)));
    }
}
