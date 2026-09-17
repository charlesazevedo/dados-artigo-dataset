<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0071
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Middleware/BaseMiddleware.php
 * Linhas ......: 63-74
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Deep Nesting, High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempt to authenticate a user via the token in the request.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return void
 *
 * @throws \Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException
 */
public function authenticate(Request $request)
{
    $this->checkForToken($request);
    try {
        if (!$this->auth->parseToken()->authenticate()) {
            throw new UnauthorizedHttpException('jwt-auth', 'User not found');
        }
    } catch (JWTException $e) {
        throw new UnauthorizedHttpException('jwt-auth', $e->getMessage(), $e, $e->getCode());
    }
}
