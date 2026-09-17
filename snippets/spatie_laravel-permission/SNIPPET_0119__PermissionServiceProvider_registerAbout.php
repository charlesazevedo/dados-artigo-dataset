<?php
/**
 * spatie_laravel-permission:SNIPPET_0119
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionServiceProvider.php
 * Linhas ......: 140-164
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Dead Code, Commented Out Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function registerAbout(): void
{
    if (!class_exists(InstalledVersions::class) || !class_exists(AboutCommand::class)) {
        return;
    }
    // array format: 'Display Text' => 'boolean-config-key name'
    $features = ['Teams' => 'teams', 'Wildcard-Permissions' => 'enable_wildcard_permission', 'Octane-Listener' => 'register_octane_reset_listener', 'Passport' => 'use_passport_client_credentials'];
    $config = $this->app['config'];
    AboutCommand::add('Spatie Permissions', static fn() => ['Features Enabled' => collect($features)->filter(fn(string $feature, string $name): bool => $config->get("permission.{$feature}"))->keys()->whenEmpty(fn(Collection $collection) => $collection->push('Default'))->join(', '), 'Version' => InstalledVersions::getPrettyVersion('spatie/laravel-permission')]);
}
