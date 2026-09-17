<?php
/**
 * lcobucci_jwt:SNIPPET_0004
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Keys.php
 * Linhas ......: 58-72
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

#[PHPUnit\BeforeClass]
public static function createEddsaKeys(): void
{
    if (isset(static::$eddsaKeys)) {
        return;
    }
    static::$eddsaKeys = ['private' => Key\InMemory::base64Encoded('K3NWT0XqaH+4jgi42gQmHnFE+HTPVhFYi3u4DFJ3OpRHRMt/aGRBoKD/Pt5H/iYgGCla7Q04CdjOUpLSrjZhtg=='), 'public1' => Key\InMemory::base64Encoded('R0TLf2hkQaCg/z7eR/4mIBgpWu0NOAnYzlKS0q42YbY='), 'public2' => Key\InMemory::base64Encoded('8uLLzCdMrIWcOrAxS/fteYyJhWIGH+wav2fNz8NZhvI=')];
}
