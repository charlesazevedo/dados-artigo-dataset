<?php
/**
 * filp_whoops:SNIPPET_0114
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 205-224
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Registers this instance as an error handler.
 *
 * @return Run
 */
public function register()
{
    if (!$this->isRegistered) {
        // Workaround PHP bug 42098
        // https://bugs.php.net/bug.php?id=42098
        class_exists("\\Whoops\\Exception\\ErrorException");
        class_exists("\\Whoops\\Exception\\FrameCollection");
        class_exists("\\Whoops\\Exception\\Frame");
        class_exists("\\Whoops\\Exception\\Inspector");
        class_exists("\\Whoops\\Inspector\\InspectorFactory");
        $this->system->setErrorHandler([$this, self::ERROR_HANDLER]);
        $this->system->setExceptionHandler([$this, self::EXCEPTION_HANDLER]);
        $this->system->registerShutdownFunction([$this, self::SHUTDOWN_HANDLER]);
        $this->isRegistered = true;
    }
    return $this;
}
