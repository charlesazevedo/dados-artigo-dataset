<?php
/**
 * spatie_laravel-permission:SNIPPET_0004
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 98-132
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set up the environment.
 *
 * @param  Application  $app
 */
protected function getEnvironmentSetUp($app)
{
    Model::preventLazyLoading();
    $app['config']->set('permission.register_permission_check_method', true);
    $app['config']->set('permission.teams', false);
    $app['config']->set('permission.testing', true);
    // fix sqlite
    $app['config']->set('permission.column_names.model_morph_key', 'model_test_id');
    $app['config']->set('permission.column_names.team_foreign_key', 'team_test_id');
    $app['config']->set('database.default', 'sqlite');
    $app['config']->set('database.connections.sqlite', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);
    $app['config']->set('permission.column_names.role_pivot_key', 'role_test_id');
    $app['config']->set('permission.column_names.permission_pivot_key', 'permission_test_id');
    $app['config']->set('view.paths', [__DIR__ . '/resources/views']);
    // ensure api guard exists, since we use it for testing multi-guard support
    $app['config']->set('auth.guards.api', ['driver' => 'session', 'provider' => 'users']);
    // Set-up admin guard
    $app['config']->set('auth.guards.admin', ['driver' => 'session', 'provider' => 'admins']);
    $app['config']->set('auth.providers.admins', ['driver' => 'eloquent', 'model' => Admin::class]);
    // Use test User model for users provider
    $app['config']->set('auth.providers.users.model', User::class);
    $app['config']->set('cache.prefix', 'spatie_tests---');
    $app['config']->set('cache.default', getenv('CACHE_DRIVER') ?: 'array');
    // FOR MANUAL TESTING OF ALTERNATE CACHE STORES:
    // $app['config']->set('cache.default', 'array');
    // Laravel supports: array, database, file
    // requires extensions: memcached, redis, dynamodb, octane
}
