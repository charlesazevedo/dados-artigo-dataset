<?php
/**
 * api-platform_api-platform:SNIPPET_0052
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/AgentsScaffold.php
 * Linhas ......: 28-33
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param (callable(): ?string)|null $fetch fetches the canonical AGENTS.md; defaults to a download from skillset
 */
public function __construct(private readonly SymfonyStyle $io, ?callable $fetch = null)
{
    $this->fetch = $fetch ?? self::download(...);
}
