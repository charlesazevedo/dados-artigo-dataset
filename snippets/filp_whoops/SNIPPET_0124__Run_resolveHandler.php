<?php
/**
 * filp_whoops:SNIPPET_0124
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 572-586
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Resolves the giving handler.
 *
 * @param callable|HandlerInterface $handler
 *
 * @return HandlerInterface
 *
 * @throws InvalidArgumentException
 */
private function resolveHandler($handler)
{
    if (is_callable($handler)) {
        $handler = new CallbackHandler($handler);
    }
    if (!$handler instanceof HandlerInterface) {
        throw new InvalidArgumentException("Handler must be a callable, or instance of " . "Whoops\\Handler\\HandlerInterface");
    }
    return $handler;
}
