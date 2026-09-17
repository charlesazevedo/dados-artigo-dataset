<?php
/**
 * filp_whoops:SNIPPET_0022
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Handler/CallbackHandlerTest.php
 * Linhas ......: 7-20
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class CallbackHandlerTest extends TestCase
{
    public function testSimplifiedBacktrace()
    {
        $handler = new CallbackHandler(function ($exception, $inspector, $run) {
            return debug_backtrace();
        });
        $backtrace = $handler->handle();
        foreach ($backtrace as $frame) {
            $this->assertStringNotContains('call_user_func', $frame['function']);
        }
    }
}
