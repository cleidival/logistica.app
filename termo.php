<?php

  include 'api/repository/conexao.php';
  include 'api/vinculos/fvinculos.php';

        $nome = "";
        $CPF = "";
        $telefone = "";
        $email = "";
        $modelo_aparelho = "";
        $numero_serie_aparelho = "";
        $numero_serie_bateria = "";
        $acessorios_inclusos = "";
        $local_nome = "";
    
    try{
        $vinculoId = isset($_GET["id"])?$_GET["id"]:0;
        //$vinculo = getVinculo($vinculoId, $pdo);

         $sql = "SELECT v.id, u.nome AS usuario, u.telefone, u.cpf, u.email, d.modelo AS dispositivo, d.serie_aparelho, l.nome_local AS local, v.data_vinculo
            FROM vinculos v
            JOIN usuarios u ON v.usuario_id = u.id
            JOIN dispositivos d ON v.dispositivo_id = d.id
            JOIN locais l ON v.local_id = l.id
            WHERE v.id =:id";
      

         // $data["id"] = $vinculoId;
          
          $stmt = $pdo->prepare($sql);
          $stmt->execute(['id' => $vinculoId]);
          $vinculo = $stmt->fetchAll(PDO::FETCH_ASSOC);


          //$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY nome");
          //echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

    }catch(Exception $e){
        die("Erro ao conectar com o banco de dados: ".$e->getMessage());
    }


   
    if($vinculo && count($vinculo) > 0) {
        
       /* $nome = isset($vinculo[0]["nome"])?$vinculo[0]["nome"]:"NAO DEFINIDO";
        $CPF = isset($vinculo[0]["cpf"])?$vinculo[0]["cpf"]:"000.000.000-00";
        $telefone = isset($vinculo["telefone"])?$vinculo["telefone"]:"(93) 9 0000-0000";
        $email = isset($vinculo["email"])?$vinculo["email"]:"";
        $modelo_aparelho = isset($vinculo["modelo_aparelho"])?$vinculo["modelo_aparelho"]:"NAO DEFINIDO";
        $numero_serie_aparelho = isset($vinculo["numero_serie_aparelho"])?$vinculo["numero_serie_aparelho"]:"NAO DEFINIDO";     
        $numero_serie_bateria = isset($vinculo["numero_serie_bateria"])?$vinculo["nomnumero_serie_bateriae"]:"NAO DEFINIDO";
        $acessorios_inclusos = isset($vinculo["acessorios_inclusos"])?$vinculo["acessorios_inclusos"]:"NAO DEFINIDO";
        $local_nome = isset($vinculo["local_nome"])?$vinculo["local_nome"]:"NAO DEFINIDO";
        */
        while($vinculo){
         
          $nome = isset($vinculo[0]["usuario"])?$vinculo[0]["usuario"]:"NAO DEFINIDO";
          $CPF = isset($vinculo[0]["cpf"])?$vinculo[0]["cpf"]:"000.000.000-00";
          $telefone = isset($vinculo[0]["telefone"])?$vinculo[0]["telefone"]:"(93) 9 0000-0000";
          $email = isset($vinculo[0]["email"])?$vinculo[0]["email"]:"";
          $modelo_aparelho = isset($vinculo[0]["dispositivo"])?$vinculo[0]["dispositivo"]:"NAO DEFINIDO";
          $numero_serie_aparelho = isset($vinculo[0]["serie_aparelho"])?$vinculo[0]["serie_aparelho"]:"NAO DEFINIDO";     
          $numero_serie_bateria = isset($vinculo[0]["numero_serie_bateria"])?$vinculo[0]["numero_serie_bateria"]:"NAO DEFINIDO";
          $acessorios_inclusos = isset($vinculo[0]["acessorios_inclusos"])?$vinculo[0]["acessorios_inclusos"]:"NAO DEFINIDO";
          $local_nome = isset($vinculo[0]["local"])?$vinculo[0]["local"]:"NAO DEFINIDO";
          break;
        }
       
    } else {
        die("Vínculo não encontrado.");
        exit;
    }

    

    // Define o locale para português do Brasil
    $formatter = new IntlDateFormatter(
        'pt_BR',
        IntlDateFormatter::FULL,
        IntlDateFormatter::FULL,
        'America/Sao_Paulo', // Opcional: define o fuso horário
        IntlDateFormatter::GREGORIAN
    );

    // Define um padrão específico: dia, mês por extenso e ano
    $formatter->setPattern("dd 'de' MMMM 'de' yyyy");

    // Cria um objeto DateTime para a data desejada
    $dateObj = new DateTime(); // Data atual');

    // Formata a data
    $formattedDate = $formatter->format($dateObj);

   // echo $formattedDate; // Saída: 25 de outubro de 2025



?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Termo de Responsabilidade</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9fafb;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      padding: 30px;
    }
    .card {
      max-width: 850px;
      margin: 0 auto;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
      border: none;
    }
    .card-header {
      background-color: #fff;
      border-bottom: 1px solid #e5e5e5;
    }
    h2 {
      color: #0d6efd;
      font-weight: 600;
    }
    h4 {
      font-weight: 600;
      text-align: center;
      margin-bottom: 15px;
    }
    .section-title {
      font-weight: 600;
      margin-top: 20px;
    }
    ul li {
      margin-bottom: 5px;
    }
    .assinatura {
      margin-top: 60px;
      text-align: center;
    }
    .assinatura hr {
      width: 60%;
      margin: 0 auto 5px auto;
    }
    @media print {
      .no-print {
        display: none;
      }
      body {
        padding: 0;
        background: #fff;
      }
      .card {
        box-shadow: none;
      }
    }
  </style>
</head>
<body>

  <div class="card">
<!--
    <div class="card-header d-flex justify-content-between align-items-center no-print">
      <button onclick="history.back()" class="btn btn-link text-decoration-none">
        ← Voltar
      </button>
      <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Imprimir</button>
    </div>
  -->
    <div class="card-body">
      <div class="text-center mb-4">
        <h4>Departamento de Informática</h4>
        <h5 class="fw-bold">Termo de Responsabilidade pela Guarda e Uso de Equipamento</h5>
      </div>

      <div class="mb-4">
        Empresa: <strong> Agronorte Construção</strong><br>
        CNPJ: <strong> 34.138.228/0001-75</strong><br>
        Endereço: <strong> Av Borges Leal, 1360 - Caranazal - Santarém - PA</strong>
      </div>


      <div class="text-center mb-4">
       <h5 class="fw-bold">Dados do Colaborador</h5>
      </div>

      <div class="mb-4">
        Nome: <strong><?=$nome?></strong><br>
        CPF: <strong><?=$CPF?></strong><br>
        Telefone: <strong><?=$telefone?></strong><br>
        E-mail: <strong><?=$email?></strong>
      </div>

     

        <p>
            Pelo presente termo, eu declaro para os devidos fins que recebo, a título de empréstimo para uso exclusivo no desempenho de minhas funções profissionais, o(s) equipamento(s) descrito(s) abaixo, comprometendo-me a observar as condições estabelecidas neste documento.
        </p>

        <h5>1. Dados do Equipamento</h5>

        <ul>
            <li>Modelo do Aparelho: <strong><?=$modelo_aparelho?></strong></li>
            <li>Número de Série do Aparelho: <strong><?=$numero_serie_aparelho?></strong></li>
            <li>Número de Série da Bateria: <strong><?=$numero_serie_bateria?></strong></li>
            <li>Acessórios Inclusos: <strong><?=$acessorios_inclusos?></strong></li>
            <li>Local de Uso: <strong><?=$local_nome?></strong></li>
        </ul>
        
        <h5>2. Responsabilidades do Colaborador</h5>
        
        Declaro estar ciente e de acordo com as seguintes condições:

        <ul>
            <li>Zelar pela guarda, conservação e correto uso do(s) equipamento(s), utilizando-o(s) exclusivamente para atividades profissionais vinculadas à empresa.</li>
            <li>Não ceder, emprestar, alugar ou transferir o(s) equipamento(s) a terceiros sem autorização prévia e por escrito da empresa.</li>
            <li>Comunicar imediatamente ao Departamento de Tecnologia da Informação (TI) qualquer dano, defeito, perda, roubo ou furto do(s) equipamento(s).</li>
            <li>Em caso de dano, inutilização ou extravio, reconheço que a empresa poderá efetuar o desconto do valor equivalente ao custo de reposição do equipamento de mesma marca e modelo (ou similar disponível no mercado), conforme o artigo 462 da CLT, por se tratar de prejuízo decorrente de dolo, negligência ou mau uso.</li>
            <li>Devolver o(s) equipamento(s) completo(s) e em perfeito estado de conservação, ressalvado o desgaste natural pelo uso regular, quando solicitado pela empresa ou no término do vínculo empregatício.</li>
            <li>Os equipamentos poderão ser inspecionados a qualquer momento, sem necessidade de aviso prévio, por colaboradores designados pela empresa.
            <li>Estou ciente de que o não cumprimento destas condições poderá resultar em responsabilização administrativa e financeira, conforme legislação vigente e políticas internas da empresa.</li>
            
        </ul>
        <h5>3. Disposições Gerais</h5>
        <ul>
            <li>O presente termo não transfere a propriedade do equipamento ao colaborador, sendo o mesmo de uso exclusivo e temporário enquanto perdurar a necessidade operacional.</li>
            <li>Este termo poderá ser revisado ou alterado a qualquer momento, mediante comunicação prévia ao colaborador.</li>
            <li>Em caso de dúvidas ou necessidade de esclarecimentos, o colaborador deverá entrar em contato com o Departamento de TI da empresa.</li>
            <li>A assinatura deste documento implica plena concordância com todas as cláusulas aqui descritas.</li>
            <li>Este termo passa a ter validade a partir da data de assinatura.</li>

        </ul>
        
      <p>
        Declaro estar ciente de todas as condições estabelecidas neste termo e assumo integral responsabilidade pelo(s) equipamento(s) ora recebido(s).
      </p>

      <div class="assinatura">
        Assinaturas
        Colaborador:
        <hr>
        Nome:<strong><?=$nome?></strong><br>
        CPF: <?=$CPF?><br>
        <br>
        Empresa:
        <hr>
        Responsável: Ceidival Fernandes
        Cargo: Analista de 
        Assinatura e Carimbo:
        <hr>
        Santarém, <?=$formattedDate?>.
      </div>


    </div>
  </div>

</body>
</html>


