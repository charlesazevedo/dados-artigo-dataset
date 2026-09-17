<?php
/**
 * lcobucci_jwt:SNIPPET_0094
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/ChainedFormatter.php
 * Linhas ......: 8-37
 * Tipo ........: class
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class ChainedFormatter implements ClaimsFormatter
{
    /** @var array<ClaimsFormatter> */
    private array $formatters;
    public function __construct(ClaimsFormatter ...$formatters)
    {
        $this->formatters = $formatters;
    }
    public static function default(): self
    {
        return new self(new UnifyAudience(), new MicrosecondBasedDateConversion());
    }
    public static function withUnixTimestampDates(): self
    {
        return new self(new UnifyAudience(), new UnixTimestampDates());
    }
    /** @inheritdoc */
    public function formatClaims(array $claims): array
    {
        foreach ($this->formatters as $formatter) {
            $claims = $formatter->formatClaims($claims);
        }
        return $claims;
    }
}
