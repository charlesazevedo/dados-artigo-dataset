<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0065
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/RouteParams.php
 * Linhas ......: 17-38
 * Tipo ........: class
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class RouteParams implements ParserContract
{
    use KeyTrait;
    /**
     * Try to get the token from the route parameters.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return null|string
     */
    public function parse(Request $request)
    {
        $route = $request->route();
        // Route may not be an instance of Illuminate\Routing\Route
        // (it's an array in Lumen <5.2) or not exist at all
        // (if the request was never dispatched)
        if (is_callable([$route, 'parameter'])) {
            return $route->parameter($this->key);
        }
    }
}
