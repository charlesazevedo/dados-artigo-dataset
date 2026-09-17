<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0002
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/unit/DocBlock/Tags/InvalidTagTest.php
 * Linhas ......: 51-73
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testCreationWithErrorContainingClosure(): void
{
    try {
        $this->throwExceptionFromClosureWithClosureArgument();
    } catch (Throwable $e) {
        $parentException = new Exception('test', 0, $e);
        $tag = InvalidTag::create('Body', 'name')->withError($parentException);
        self::assertSame('name', $tag->getName());
        self::assertSame('@name Body', $tag->render());
        self::assertSame($parentException, $tag->getException());
        self::assertSame($e, $tag->getException()->getPrevious());
        $trace = $tag->getException()->getPrevious()->getTrace();
        if (isset($trace[0]['args'])) {
            // Not set by default on 7.4
            self::assertTrue(is_string($trace[0]['args'][0]));
            self::assertStringStartsWith('(Closure at', $trace[0]['args'][0]);
            self::assertStringContainsString(__FILE__, $trace[0]['args'][0]);
        }
        self::assertEquals($parentException, unserialize(serialize($parentException)));
    }
}
