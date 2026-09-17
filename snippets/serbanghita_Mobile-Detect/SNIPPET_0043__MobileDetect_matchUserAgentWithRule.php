<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0043
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1617-1644
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Commented Out Code, Null Safety, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Search for a certain key in the rules array.
 * If the key is found then try to match the corresponding
 * regex against the User-Agent.
 *
 * @param string $ruleName
 * @return bool
 */
protected function matchUserAgentWithRule(string $ruleName): bool
{
    $result = false;
    // Make the keys lowercase, so we can match: isIphone(), isiPhone(), isiphone(), etc.
    $ruleName = strtolower($ruleName);
    // change the keys to lower case
    $_rules = array_change_key_case($this->getRules());
    if (false === empty($_rules[$ruleName])) {
        $regexString = $_rules[$ruleName];
        if (is_array($_rules[$ruleName])) {
            $regexString = implode("|", $_rules[$ruleName]);
        }
        $result = $this->match($regexString, $this->getUserAgent());
        //            if (is_array($_rules[$ruleName])) {
        //             foreach($_rules[$ruleName] as $ruleRegex) {
        //                 $result = $this->match($ruleRegex, $this->getUserAgent());
        //                 if ($result) {
        //                     return true;
        //                 }
        //             }
        //            } else {
        //                $result = $this->match($_rules[$ruleName], $this->getUserAgent());
        //            }
    }
    return $result;
}
