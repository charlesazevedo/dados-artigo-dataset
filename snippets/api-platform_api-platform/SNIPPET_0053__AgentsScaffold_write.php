<?php
/**
 * api-platform_api-platform:SNIPPET_0053
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/AgentsScaffold.php
 * Linhas ......: 35-50
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function write(string $projectDir): void
{
    $agents = ($this->fetch)();
    if (null === $agents || '' === $agents) {
        // Non-critical: never abort a scaffold over a doc file the project
        // can add later. The skillset URL may be unreachable (offline, rate
        // limit), so warn and move on.
        $this->io->warning('Could not fetch AGENTS.md from the API Platform skillset; skipping AI agent instruction files.');
        return;
    }
    $this->io->writeln('<info>Writing AI agent instructions (AGENTS.md, CLAUDE.md)</info>');
    FileWriter::write($projectDir . '/AGENTS.md', $agents);
    FileWriter::write($projectDir . '/CLAUDE.md', "@AGENTS.md\n");
}
