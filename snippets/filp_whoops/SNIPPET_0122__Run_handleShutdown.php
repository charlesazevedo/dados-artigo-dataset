<?php
/**
 * filp_whoops:SNIPPET_0122
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 503-527
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Special case to deal with Fatal errors and the like.
 *
 * @return void
 */
public function handleShutdown()
{
    // If we reached this step, we are in shutdown handler.
    // An exception thrown in a shutdown handler will not be propagated
    // to the exception handler. Pass that information along.
    $this->canThrowExceptions = false;
    // If we are not currently registered, we should not do anything
    if (!$this->isRegistered) {
        return;
    }
    $error = $this->system->getLastError();
    if ($error && Misc::isLevelFatal($error['type'])) {
        // If there was a fatal error,
        // it was not handled in handleError yet.
        $this->allowQuit = false;
        $this->handleError($error['type'], $error['message'], $error['file'], $error['line']);
    }
}
