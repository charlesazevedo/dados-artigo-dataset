<?php
/**
 * api-platform_api-platform:SNIPPET_0043
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 212-245
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return array<string, mixed>
 */
public static function buildApiPlatformConfig(ScaffoldOptions $opts): array
{
    $formats = [];
    foreach ($opts->formats as $f) {
        if (isset(self::KNOWN_FORMATS[$f])) {
            $formats[$f] = [self::KNOWN_FORMATS[$f]];
        }
    }
    $config = ['title' => 'Hello API Platform', 'version' => '1.0.0', 'formats' => $formats, 'enable_swagger_ui' => \in_array('swagger_ui', $opts->docs, true), 'enable_re_doc' => \in_array('redoc', $opts->docs, true), 'enable_scalar' => \in_array('scalar', $opts->docs, true), 'defaults' => ['stateless' => true, 'cache_headers' => ['vary' => ['Content-Type', 'Authorization', 'Origin']]]];
    // Add the html format only when at least one HTML viewer is selected.
    // Never set enable_docs: false — it's a master switch in core that
    // forces hideHydraOperation: true and empties /docs.jsonld's
    // supportedClass, breaking Hydra clients like the bundled PWA.
    if ([] !== $opts->docs) {
        $config['formats']['html'] = ['text/html'];
    }
    return $config;
}
