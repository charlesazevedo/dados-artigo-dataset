<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0010
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectGeneralTest.php
 * Linhas ......: 210-227
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @dataProvider headersProvider
 * @param array $headers
 */
public function testHeaders(array $headers)
{
    $detect = new MobileDetect();
    $detect->setHttpHeaders($headers);
    foreach ($headers as $header => $value) {
        if (!str_starts_with($header, 'HTTP_')) {
            //make sure it wasn't set
            $this->assertNull($detect->getHttpHeader($value));
        } else {
            //make sure it's equal
            $this->assertEquals($value, $detect->getHttpHeader($header));
        }
    }
    //verify some headers work with the translated getter
    $this->assertEquals($headers['HTTP_USER_AGENT'], $detect->getHttpHeader('User-Agent'));
}
