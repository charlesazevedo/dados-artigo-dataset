<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0099
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/LaravelServiceProvider.php
 * Linhas ......: 17-70
 * Tipo ........: class
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class LaravelServiceProvider extends AbstractServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot()
    {
        $path = realpath(__DIR__ . '/../../config/config.php');
        $this->publishes([$path => config_path('jwt.php')], 'config');
        $this->mergeConfigFrom($path, 'jwt');
        $this->aliasMiddleware();
        $this->extendAuthGuard();
        $this->app['tymon.jwt.parser']->addParser([new RouteParams(), new Cookies($this->config('decrypt_cookies'))]);
    }
    /**
     * {@inheritdoc}
     */
    protected function registerStorageProvider()
    {
        $this->app->singleton('tymon.jwt.provider.storage', function () {
            $instance = $this->getConfigInstance('providers.storage');
            if (method_exists($instance, 'setLaravelVersion')) {
                $instance->setLaravelVersion($this->app->version());
            }
            return $instance;
        });
    }
    /**
     * Alias the middleware.
     *
     * @return void
     */
    protected function aliasMiddleware()
    {
        $router = $this->app['router'];
        $method = method_exists($router, 'aliasMiddleware') ? 'aliasMiddleware' : 'middleware';
        foreach ($this->middlewareAliases as $alias => $middleware) {
            $router->{$method}($alias, $middleware);
        }
    }
}
