<?php
/**
 * spatie_laravel-permission:SNIPPET_0006
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 192-209
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function setUpPassport(): void
{
    $app = $this->app;
    $app['config']->set('permission.use_passport_client_credentials', true);
    $app['config']->set('auth.guards.api', ['driver' => 'passport', 'provider' => 'users']);
    // mimic passport:install (must load migrations using our own call to loadMigrationsFrom() else rollbacks won't occur, and migrations will be left in skeleton directory
    // $this->artisan('passport:keys');
    $this->loadMigrationsFrom(__DIR__ . '/../../vendor/laravel/passport/database/migrations/');
    $provider = in_array('users', array_keys(config('auth.providers'))) ? 'users' : null;
    $this->artisan('passport:client', ['--personal' => true, '--name' => config('app.name') . ' Personal Access Client', '--provider' => $provider]);
    $this->artisan('passport:client', ['--password' => true, '--name' => config('app.name') . ' Password Grant Client', '--provider' => $provider]);
    $this->testClient = Client::create(['name' => 'Test', 'redirect_uris' => ['https://example.com'], 'grant_types' => [], 'revoked' => 0]);
    $this->testClientRole = $app[Role::class]->create(['name' => 'clientRole', 'guard_name' => 'api']);
    $this->testClientPermission = $app[Permission::class]->create(['name' => 'edit-posts', 'guard_name' => 'api']);
}
