<?php
# ░▒█▀▀▀░▒█▀▀█░▒█░▒█░▀█▀░▒█▀▀█░▒█▀▀▀░░░▀▀▀█
# ░▒█▀▀▀░▒█░▒█░▒█░▒█░▒█░░▒█▄▄█░▒█▀▀▀░░░░░█░
# ░▒█▄▄▄░░▀▀█▄░░▀▄▄▀░▄█▄░▒█░░░░▒█▄▄▄░░░░▐▌░
session_start();
set_time_limit(0);
ignore_user_abort();
error_reporting(E_ERROR);
header('Content-Type: application/json');
date_default_timezone_set('America/Sao_Paulo');

function getStr($string, $start, $end) {
    $str = explode($start, $string);
    $str = explode($end, $str[1]);
    return $str[0];
}

$cpf = $_GET['cpf'];
$cpfL = str_replace(array('.', '-'), '', $cpf);

if (empty($cpf)) {
    die(json_encode(array(
        'message' => 'insira um cpf valido.',
        'dev' => '@Anjo',
        'grupo telegram' => '@EQUIPE7NAPISTA'
    ), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.thugapplications.xyz/api/cpf?cpf='.$cpfL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_POST, false);
$retorno = curl_exec($ch);
$dados = json_decode($retorno, true);
$numeroRG = $dados['rg']['numero'];

$bancodados = getStr($retorno,'"bancodados":"', '"');
$nome = getStr($retorno, '"nome":"', '"');
$cns = getStr($retorno, '"cns":"', '"');
$municipioNascimento = getStr($retorno, '"municipioNascimento":"', '"');
$municipio = getStr($retorno, '"municipio":"', '"');
$mae = getStr($retorno, '"mae":"', '"');
$pai = getStr($retorno, '"pai":"', '"');
$telefone = getStr($retorno, '"telefone":"', '"');
$rua = getStr($retorno, '"rua":"', '"');
$numero = getStr($retorno, '"numero":"', '"');
$bairro = getStr($retorno, '"bairro":"', '"');
$cidade = getStr($retorno, '"cidade":"', '"');
$cep = getStr($retorno, '"cep":"', '"');
$uf = getStr($retorno, '"uf":"', '"');
$orgao_emissor = getStr($retorno, '"":"', '"');
$data_emissao = getStr($retorno, '"data_emissao":"', '"');

$uf2 = empty($uf) ? 'Null' : $uf;
$numerorg2 = empty($numeroRG) ? 'Null' : $numeroRG;
$orgao_emissor2 = empty($orgao_emissor) ? 'Null' : $orgao_emissor;
$data_emissao2 = empty($data_emissao) ? 'Null' : $data_emissao;

if (strpos($retorno, 'DATASUS-2023')) {
    die(json_encode(array(
        'message' => 'sucess',
        'bancodados' => $bancodados,
        'nome' => $nome,
        'cpf' => $cpf,   
        'cns' => $cns,
        'municipioNascimento' => $municipioNascimento,
        'municipio' => $municipio,
        'mae' => $mae,
        'pai' => $pai,
        'telefone' => $telefone,
        'endereço' => array(
            'rua' => $rua,
            'numero' => $numero,
            'bairro' => $bairro,
            'cidade' => $cidade,
            'cep' => $cep,
        ),
        'RG' => array(
            'uf' => $uf2,
            'numero' => $numerorg2,
            'orgao_emissor' => $orgao_emissor2,
            'data_emissao' => $data_emissao2, 
        ),
        'dev ' => '@Anjo',
        'grupo telegram' => '@EQUIPE7NAPISTA'
    ), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
} 

if (strpos($retorno, 'CPF não encontrado')) {
    die(json_encode(array(
        'message' => 'CPF não encontrado',
        'dev ' => '@Anjo',
        'grupo telegram' => '@EQUIPE7NAPISTA'
    ), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
} 

die(json_encode(array(
    'error' => 'erro, não foi possivel realizar sua consulta.',
    'dev ' => '@Anjo',
    'grupo telegram' => '@EQUIPE7NAPISTA'
), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

# exemplo de uso: http://localhost/API-PUXADA-CPF-CADSUS-2K23-BY-@ANJO7-(EQUIPE7.COM).php/api/cpf?cpf=70463439180
# ativem o apache no xampp e colem no navegador

# ░▒█▀▀▀░▒█▀▀█░▒█░▒█░▀█▀░▒█▀▀█░▒█▀▀▀░░░▀▀▀█
# ░▒█▀▀▀░▒█░▒█░▒█░▒█░▒█░░▒█▄▄█░▒█▀▀▀░░░░░█░
# ░▒█▄▄▄░░▀▀█▄░░▀▄▄▀░▄█▄░▒█░░░░▒█▄▄▄░░░░▐▌░