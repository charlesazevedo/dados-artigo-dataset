<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0009
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: tests/AliasTest.php
 * Linhas ......: 18-112
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @internal
 * @coversDefaultClass \Barryvdh\LaravelIdeHelper\Alias
 */
class AliasTest extends TestCase
{
    /**
     * @covers ::detectMethods
     */
    public function testDetectMethodsMacroableMacros(): void
    {
        // Mock
        $macro = __FUNCTION__;
        $alias = new AliasMock();
        // Macros
        Builder::macro($macro, function () {
            // empty
        });
        // Prepare
        $alias->setClasses([Builder::class]);
        $alias->detectMethods();
        // Test
        $this->assertNotNull($this->getAliasMacro($alias, Builder::class, $macro));
    }
    /**
     * @covers ::detectMethods
     */
    public function testDetectMethodsEloquentBuilderMacros(): void
    {
        // Mock
        $macro = __FUNCTION__;
        $alias = new AliasMock();
        // Macros
        EloquentBuilder::macro($macro, function () {
            // empty
        });
        // Prepare
        $alias->setClasses([EloquentBuilder::class]);
        $alias->detectMethods();
        // Test
        $this->assertNotNull($this->getAliasMacro($alias, EloquentBuilder::class, $macro));
    }
    /**
     * @covers ::detectFake
     */
    public function testNoExceptionOnRequiredFakeParameters(): void
    {
        // Mock
        $alias = new AliasMock();
        // Prepare
        $alias->setFacade(MockFacade::class);
        $this->expectNotToPerformAssertions();
        // Test
        $alias->detectFake();
    }
    /**
     * @covers ::detectTemplateNames
     */
    public function testTemplateNamesAreDetected(): void
    {
        // Mock
        $alias = new AliasMock();
        // Prepare
        $alias->setClasses([EloquentBuilder::class]);
        // Test
        $this->assertSame(['TModel', 'TValue'], $alias->getTemplateNames());
    }
    protected function getAliasMacro(Alias $alias, string $class, string $method): ?Macro
    {
        return Arr::first($alias->getMethods(), function ($macro) use ($class, $method) {
            return $macro instanceof Macro && $macro->getDeclaringClass() === "\\{$class}" && $macro->getName() === $method;
        });
    }
}
