<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0067
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/Cookies.php
 * Linhas ......: 18-48
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Cookies implements ParserContract
{
    use KeyTrait;
    /**
     * Decrypt or not the cookie while parsing.
     *
     * @var bool
     */
    private $decrypt;
    public function __construct($decrypt = true)
    {
        $this->decrypt = $decrypt;
    }
    /**
     * Try to parse the token from the request cookies.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return null|string
     */
    public function parse(Request $request)
    {
        if ($this->decrypt && $request->hasCookie($this->key)) {
            return Crypt::decrypt($request->cookie($this->key));
        }
        return $request->cookie($this->key);
    }
}
