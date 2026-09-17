<?php
/**
 * spatie_laravel-permission:SNIPPET_0005
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 139-170
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set up the database.
 *
 * @param  Application  $app
 */
protected function setUpDatabase($app)
{
    $schema = $app['db']->connection()->getSchemaBuilder();
    $schema->create('users', function (Blueprint $table) {
        $table->increments('id');
        $table->string('email');
        $table->softDeletes();
    });
    $schema->create('admins', function (Blueprint $table) {
        $table->increments('id');
        $table->string('email');
    });
    $schema->create('content', function (Blueprint $table) {
        $table->increments('id');
        $table->string('content');
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->timestamps();
    });
    if (Cache::getStore() instanceof DatabaseStore || $app[PermissionRegistrar::class]->getCacheStore() instanceof DatabaseStore) {
        $this->createCacheTable();
    }
    self::$migration->up();
    $this->testUser = User::create(['email' => 'test@user.com']);
    $this->testAdmin = Admin::create(['email' => 'admin@user.com']);
}
