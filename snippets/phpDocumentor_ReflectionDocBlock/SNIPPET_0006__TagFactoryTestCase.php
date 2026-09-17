<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0006
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/unit/DocBlock/Tags/Factory/TagFactoryTestCase.php
 * Linhas ......: 32-71
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract class TagFactoryTestCase extends TestCase
{
    public function parseTag(string $tag): PhpDocTagNode
    {
        $config = new ParserConfig(['indexes' => true, 'lines' => true]);
        $lexer = new Lexer($config);
        $constParser = new ConstExprParser($config);
        $phpDocParser = new PhpDocParser($config, new TypeParser($config, $constParser), $constParser);
        $tagNode = $phpDocParser->parseTag(new TokenIterator($lexer->tokenize($tag)));
        if (property_exists($tagNode->value, 'description') === true) {
            $tagNode->value->setAttribute('description', $tagNode->value->description);
        }
        return $tagNode;
    }
    public function giveTypeResolver(): TypeResolver
    {
        return new TypeResolver(new FqsenResolver());
    }
    public function givenDescriptionFactory(): DescriptionFactory
    {
        $factory = m::mock(DescriptionFactory::class);
        $factory->shouldReceive('create')->andReturnUsing(static fn($args) => new Description($args));
        return $factory;
    }
    /**
     * Call Mockery::close after each test.
     *
     * @after
     */
    public function closeMockery(): void
    {
        m::close();
    }
}
