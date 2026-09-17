<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0003
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: tests/Console/EloquentCommandTest.php
 * Linhas ......: 14-68
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class EloquentCommandTest extends TestCase
{
    public function testCommand()
    {
        $modelFilename = $this->getVendorModelFilename();
        $modelSource = file_get_contents($modelFilename);
        if (false !== strpos($modelSource, '* @mixin')) {
            $msg = sprintf('Class %s already contains the @mixin markers', Model::class);
            $this->markTestSkipped($msg);
        }
        $actualContent = null;
        $mockFilesystem = Mockery::mock(Filesystem::class)->makePartial();
        $mockFilesystem->shouldReceive('get')->andReturn('abstract class Model implements');
        // This is enough to trigger the replacement logic
        $mockFilesystem->shouldReceive('put')->with(
            Mockery::any(),
            // First arg is path, we don't care
            Mockery::capture($actualContent)
        )->andReturn(1)->once();
        $this->instance(Filesystem::class, $mockFilesystem);
        $command = $this->app->make(EloquentCommand::class);
        $tester = $this->runCommand($command);
        $this->assertMatchesTxtSnapshot($actualContent);
        $display = $tester->getDisplay();
        $this->assertMatchesRegularExpression(';Unexpected no document on Illuminate\\\\Database\\\\Eloquent\\\\Model;', $display);
        $modelClassFilePath = preg_quote(str_replace('/', DIRECTORY_SEPARATOR, '/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php'));
        $this->assertMatchesRegularExpression(';Wrote expected docblock to .*' . $modelClassFilePath . ';', $display);
    }
    private function getVendorModelFilename(): string
    {
        $class = Model::class;
        $reflectedClass = new ReflectionClass($class);
        return $reflectedClass->getFileName();
    }
}
