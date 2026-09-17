<?php
/**
 * api-platform_api-platform:SNIPPET_0034
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/NextPwaScaffold.php
 * Linhas ......: 112-151
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Complex Method, Other, Dead Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function approvePnpmWorkspaceBuilds(string $content): string
{
    $config = Yaml::parse($content);
    if (!\is_array($config)) {
        return $content;
    }
    $allowBuilds = $config['allowBuilds'] ?? null;
    if (!\is_array($allowBuilds)) {
        return $content;
    }
    $changed = false;
    foreach (self::PNPM_BUILD_APPROVALS as $package) {
        if (($allowBuilds[$package] ?? null) !== self::PNPM_BUILD_APPROVAL_PLACEHOLDER) {
            continue;
        }
        $allowBuilds[$package] = true;
        $changed = true;
    }
    if (!$changed) {
        return $content;
    }
    $config['allowBuilds'] = $allowBuilds;
    $ignoredBuilds = $config['ignoredBuiltDependencies'] ?? null;
    if (\is_array($ignoredBuilds)) {
        $ignoredBuilds = array_values(array_diff($ignoredBuilds, self::PNPM_BUILD_APPROVALS));
        if ([] === $ignoredBuilds) {
            unset($config['ignoredBuiltDependencies']);
        } else {
            $config['ignoredBuiltDependencies'] = $ignoredBuilds;
        }
    }
    return Yaml::dump($config, 4, 2);
}
