<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0041
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1567-1577
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Some detection rules are relative (not standard),
 * because of the diversity of devices, vendors and
 * their conventions in representing the User-Agent or
 * the HTTP headers.
 *
 * This method will be used to check custom regexes against
 * the User-Agent string.
 *
 * @param string $regex
 * @param string $userAgent
 * @return bool
 *
 * @todo: search in the HTTP headers too.
 */
public function match(string $regex, string $userAgent): bool
{
    $match = (bool) preg_match(sprintf('#%s#is', $regex), $userAgent, $matches);
    // If positive match is found, store the results for debug.
    if ($match) {
        $this->matchingRegex = $regex;
        $this->matchesArray = $matches;
    }
    return $match;
}
