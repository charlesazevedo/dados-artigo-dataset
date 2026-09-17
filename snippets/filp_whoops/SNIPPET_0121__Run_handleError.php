<?php
/**
 * filp_whoops:SNIPPET_0121
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 468-496
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Null Safety, Unnecessary Else, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Converts generic PHP errors to \ErrorException instances, before passing them off to be handled.
 *
 * This method MUST be compatible with set_error_handler.
 *
 * @param int         $level
 * @param string      $message
 * @param string|null $file
 * @param int|null    $line
 *
 * @return bool
 *
 * @throws ErrorException
 */
public function handleError($level, $message, $file = null, $line = null)
{
    if ($level & $this->system->getErrorReportingLevel()) {
        foreach ($this->silencedPatterns as $entry) {
            $pathMatches = (bool) preg_match($entry["pattern"], $file);
            $levelMatches = $level & $entry["levels"];
            if ($pathMatches && $levelMatches) {
                // Ignore the error, abort handling
                // See https://github.com/filp/whoops/issues/418
                return true;
            }
        }
        // XXX we pass $level for the "code" param only for BC reasons.
        // see https://github.com/filp/whoops/issues/267
        $exception = new ErrorException(
            $message,
            /*code*/
            $level,
            /*severity*/
            $level,
            $file,
            $line
        );
        if ($this->canThrowExceptions) {
            throw $exception;
        } else {
            $this->handleException($exception);
        }
        // Do not propagate errors which were already handled by Whoops.
        return true;
    }
    // Propagate error to the next handler, allows error_get_last() to
    // work on silenced errors.
    return false;
}
