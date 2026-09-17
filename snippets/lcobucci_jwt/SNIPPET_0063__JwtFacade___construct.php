<?php
/**
 * lcobucci_jwt:SNIPPET_0063
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/JwtFacade.php
 * Linhas ......: 24-34
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __construct(private Parser $parser = new Token\Parser(new JoseEncoder()), ?Clock $clock = null)
{
    $this->clock = $clock ?? new class implements Clock
    {
        public function now(): DateTimeImmutable
        {
            return new DateTimeImmutable();
        }
    };
}
