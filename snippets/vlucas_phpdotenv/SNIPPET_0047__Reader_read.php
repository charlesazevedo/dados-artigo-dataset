<?php
/**
 * vlucas_phpdotenv:SNIPPET_0047
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Store/File/Reader.php
 * Linhas ......: 43-58
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Read the file(s), and return their raw content.
 *
 * We provide the file path as the key, and its content as the value. If
 * short circuit mode is enabled, then the returned array with have length
 * at most one. File paths that couldn't be read are omitted entirely.
 *
 * @param string[]    $filePaths
 * @param bool        $shortCircuit
 * @param string|null $fileEncoding
 *
 * @throws \Dotenv\Exception\InvalidEncodingException
 *
 * @return array<string, string>
 */
public static function read(array $filePaths, bool $shortCircuit = true, ?string $fileEncoding = null)
{
    $output = [];
    foreach ($filePaths as $filePath) {
        $content = self::readFromFile($filePath, $fileEncoding);
        if ($content->isDefined()) {
            $output[$filePath] = $content->get();
            if ($shortCircuit) {
                break;
            }
        }
    }
    return $output;
}
