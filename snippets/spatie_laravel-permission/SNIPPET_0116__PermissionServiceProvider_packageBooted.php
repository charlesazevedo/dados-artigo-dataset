<?php
/**
 * spatie_laravel-permission:SNIPPET_0116
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionServiceProvider.php
 * Linhas ......: 45-61
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function packageBooted(): void
{
    $this->registerMacroHelpers();
    $this->registerModelBindings();
    $this->registerOctaneListener();
    $this->callAfterResolving(Gate::class, function (Gate $gate, Application $app) {
        if ($this->app['config']->get('permission.register_permission_check_method')) {
            $permissionLoader = $app->get(PermissionRegistrar::class);
            $permissionLoader->clearPermissionsCollection();
            $permissionLoader->registerPermissions($gate);
        }
    });
    $this->app->singleton(PermissionRegistrar::class);
    $this->registerAbout();
}
