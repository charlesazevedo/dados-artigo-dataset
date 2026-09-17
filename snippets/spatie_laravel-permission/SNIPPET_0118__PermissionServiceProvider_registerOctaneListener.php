<?php
/**
 * spatie_laravel-permission:SNIPPET_0118
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionServiceProvider.php
 * Linhas ......: 117-138
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function registerOctaneListener(): void
{
    if ($this->app->runningInConsole() || !$this->app['config']->get('octane.listeners')) {
        return;
    }
    $dispatcher = $this->app[Dispatcher::class];
    // @phpstan-ignore-next-line
    $dispatcher->listen(function (OperationTerminated $event) {
        // @phpstan-ignore-next-line
        $event->sandbox->make(PermissionRegistrar::class)->setPermissionsTeamId(null);
    });
    if (!$this->app['config']->get('permission.register_octane_reset_listener')) {
        return;
    }
    // @phpstan-ignore-next-line
    $dispatcher->listen(function (OperationTerminated $event) {
        // @phpstan-ignore-next-line
        $event->sandbox->make(PermissionRegistrar::class)->clearPermissionsCollection();
    });
}
