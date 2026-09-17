<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0042
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1583-1607
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming, Null Safety, Unnecessary Else, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find a detection rule that matches the current User-agent.
 * @return bool
 */
protected function matchUserAgentWithFirstFoundMatchingRule(): bool
{
    // Begin general search.
    foreach ($this->getRules() as $_regex) {
        if (empty($_regex)) {
            continue;
        }
        // regex is an array of "strings"
        if (is_array($_regex)) {
            foreach ($_regex as $regexString) {
                if ($this->match($regexString, $this->getUserAgent())) {
                    return true;
                }
            }
        } else if ($this->match($_regex, $this->getUserAgent())) {
            return true;
        }
    }
    return false;
}
