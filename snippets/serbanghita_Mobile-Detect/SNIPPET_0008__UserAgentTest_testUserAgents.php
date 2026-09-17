<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0008
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/UserAgentTest.php
 * Linhas ......: 165-192
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Boolean Parameter, Excessive Parameter List (EPL), Unused Formal Parameter, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @medium
 * @dataProvider userAgentData
 * @throws MobileDetectException
 */
public function testUserAgents(string $userAgent, bool $isMobile, bool $isTablet, ?array $version, ?string $model, string|int|null $vendor, ?bool $vendorCheck = false)
{
    //setup
    $this->detect->setUserAgent($userAgent);
    //is mobile?
    $this->assertEquals($isMobile, $this->detect->isMobile());
    //is tablet?
    $this->assertEquals($isTablet, $this->detect->isTablet(), "FAILED: \n----\nUA: {$userAgent}\n----\nisTablet: {$isTablet}");
    if ($version !== null) {
        foreach ($version as $condition => $assertion) {
            $this->assertEquals($assertion, $this->detect->version($condition), 'FAILED UA (version("' . $condition . '")): ' . $userAgent);
        }
        //version property tests
        foreach ($version as $property => $stringVersion) {
            $v = $this->detect->version($property);
            $this->assertSame($stringVersion, $v);
        }
    }
    if ($vendorCheck === true) {
        $method = "is{$vendor}";
        $this->assertTrue($this->detect->{$method}(), "Expected Mobile_Detect::{$method}() to be true.");
    }
}
