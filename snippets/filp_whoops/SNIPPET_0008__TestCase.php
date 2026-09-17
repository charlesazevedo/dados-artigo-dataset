<?php
/**
 * filp_whoops:SNIPPET_0008
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/TestCase.php
 * Linhas ......: 11-82
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class TestCase extends BaseTestCase
{
    /**
     * @return Run
     */
    protected function getRunInstance()
    {
        $run = new Run();
        $run->allowQuit(false);
        return $run;
    }
    /**
     * @param  string $class
     * @return void
     */
    protected function expectExceptionOfType($class)
    {
        if (method_exists($this, 'expectException')) {
            $this->expectException($class);
        } else {
            $this->setExpectedException($class);
        }
    }
    /**
     * @param  string $a
     * @param  string $b
     * @return void
     */
    protected function assertStringContains($a, $b)
    {
        if (method_exists($this, 'assertStringContainsString')) {
            $this->assertStringContainsString($a, $b);
        } else {
            $this->assertContains($a, $b);
        }
    }
    /**
     * @param  string $a
     * @param  string $b
     * @return void
     */
    protected function assertStringNotContains($a, $b)
    {
        if (method_exists($this, 'assertStringNotContainsString')) {
            $this->assertStringNotContainsString($a, $b);
        } else {
            $this->assertNotContains($a, $b);
        }
    }
    /**
     * @param  object|string $class_or_object
     * @param  string        $method
     * @param  mixed[]       $args
     * @return mixed
     */
    public static function callPrivateMethod($class_or_object, $method, $args = [])
    {
        $ref = new \ReflectionMethod($class_or_object, $method);
        // setAccessible does not do anything starting with 8.1, throws starting with 8.5
        if (PHP_VERSION_ID < 80100) {
            $ref->setAccessible(true);
        }
        $object = is_object($class_or_object) ? $class_or_object : null;
        return $ref->invokeArgs($object, $args);
    }
}
