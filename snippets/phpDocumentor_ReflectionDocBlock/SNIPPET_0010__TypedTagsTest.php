<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0010
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/integration/TypedTagsTest.php
 * Linhas ......: 30-190
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @coversNothing
 */
final class TypedTagsTest extends TestCase
{
    /** @dataProvider typeProvider */
    public function testParamFormats(string $type, Type $expectedType): void
    {
        $docblock = <<<DOCBLOCK
        /**
         * @param {$type} \$param
         */
        DOCBLOCK;
        $factory = DocBlockFactory::createInstance();
        $phpdoc = $factory->create($docblock);
        $this->assertInstanceOf(Param::class, $phpdoc->getTags()[0]);
        $this->assertEquals($expectedType, $phpdoc->getTags()[0]->getType());
    }
    /** @dataProvider typeProvider */
    public function testVarFormats(string $type, Type $expectedType): void
    {
        $docblock = <<<DOCBLOCK
        /**
         * @var {$type} \$param
         */
        DOCBLOCK;
        $factory = DocBlockFactory::createInstance();
        $phpdoc = $factory->create($docblock);
        $this->assertInstanceOf(Var_::class, $phpdoc->getTags()[0]);
        $this->assertEquals($expectedType, $phpdoc->getTags()[0]->getType());
    }
    /** @dataProvider typeProvider */
    public function testMethodFormats(string $type, Type $expectedType): void
    {
        $docblock = <<<DOCBLOCK
        /**
         * @method {$type} setValue({$type} \$param)
         */
        DOCBLOCK;
        $factory = DocBlockFactory::createInstance();
        $phpdoc = $factory->create($docblock);
        $this->assertInstanceOf(Method::class, $phpdoc->getTags()[0]);
        $this->assertEquals($expectedType, $phpdoc->getTags()[0]->getReturnType());
        $this->assertEquals($expectedType, current($phpdoc->getTags()[0]->getParameters())->getType());
    }
    /** @dataProvider invalidFormatsProvider */
    public function testInvalidParam(string $type): void
    {
        $docblock = <<<DOCBLOCK
        /**
         * @param {$type} \$param
         */
        DOCBLOCK;
        $factory = DocBlockFactory::createInstance();
        $phpdoc = $factory->create($docblock);
        $this->assertInstanceOf(InvalidTag::class, $phpdoc->getTags()[0]);
        $this->assertEquals("{$type} \$param", (string) $phpdoc->getTags()[0]);
    }
    /** @dataProvider invalidFormatsProvider */
    public function testInvalidMethod(string $type): void
    {
        $docblock = <<<DOCBLOCK
        /**
         * @method {$type} setValue({$type} \$param)
         */
        DOCBLOCK;
        $factory = DocBlockFactory::createInstance();
        $phpdoc = $factory->create($docblock);
        $this->assertInstanceOf(InvalidTag::class, $phpdoc->getTags()[0]);
        $this->assertEquals("{$type} setValue({$type} \$param)", (string) $phpdoc->getTags()[0]);
    }
    public static function typeProvider(): array
    {
        return [['int', new Integer()], ['integer', new Integer()], ['string', new String_()], ['T', new Object_(new Fqsen('\T'))], ['array', new Array_()], ['int[]', new Array_(new Integer())], ['int[][]', new Array_(new Array_(new Integer()))], ['array<int, string>', new Array_(new String_(), new Integer())], ['array{
                   foo: int,
                   bar?: ?string
                }', new ArrayShape(new ArrayShapeItem('foo', new Integer(), false), new ArrayShapeItem('bar', new Nullable(new String_()), true))], ['Collection<int, string>', new Generic(new Fqsen('\Collection'), [new Integer(), new String_()])], ['Collection<TKey, Tvalue>', new Generic(new Fqsen('\Collection'), [new Object_(new Fqsen('\TKey')), new Object_(new Fqsen('\Tvalue'))])], ['Collection<Tvalue>', new Generic(new Fqsen('\Collection'), [new Object_(new Fqsen('\Tvalue'))])], ['callable(int $foo, string $bar): void', new Callable_('callable', [new CallableParameter(new Integer(), 'foo'), new CallableParameter(new String_(), 'bar')], new Void_())]];
    }
    public static function invalidFormatsProvider(): \Generator
    {
        foreach (['<', '{', '('] as $badChar) {
            yield "invalid format open {$badChar}" => ["array{$badChar}\\fooo"];
        }
        foreach (['>', '}', ')'] as $badChar) {
            yield "invalid format close {$badChar}" => ["array\\fooo{$badChar}"];
        }
    }
}
