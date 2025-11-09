<?php
// Configurações de erro para desenvolvimento
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Função para buscar informações do país na API
function buscarPais($nomePais) {
    // Remove espaços e caracteres especiais da URL
    $nomePais = urlencode($nomePais);
    
    // URL da API REST Countries
    $url = "https://restcountries.com/v3.1/name/{$nomePais}";
    
    // Inicializa cURL
    $ch = curl_init();
    
    // Configura as opções do cURL
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    // Executa a requisição
    $response = curl_exec($ch);
    
    // Verifica se houve erro
    if(curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['erro' => "Erro na requisição: {$error}"];
    }
    
    // Obtém o código de resposta HTTP
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Verifica se a resposta foi bem sucedida
    if($httpCode !== 200) {
        return ['erro' => "País não encontrado ou erro na API (Código: {$httpCode})"];
    }
    
    // Decodifica o JSON
    $data = json_decode($response, true);
    
    if(json_last_error() !== JSON_ERROR_NONE) {
        return ['erro' => 'Erro ao decodificar resposta da API'];
    }
    
    return $data;
}

// Processa o formulário
$resultado = null;
$erro = null;

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pais'])) {
    $paisBuscado = trim($_POST['pais']);
    
    if(!empty($paisBuscado)) {
        $resultado = buscarPais($paisBuscado);
        
        // Verifica se houve erro no retorno
        if(isset($resultado['erro'])) {
            $erro = $resultado['erro'];
            $resultado = null;
        }
    } else {
        $erro = "Por favor, digite o nome de um país.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Países</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .form-container {
            padding: 30px;
            background: #f8f9fa;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .resultado {
            padding: 30px;
            background: white;
        }
        
        .pais-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
        }
        
        .pais-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }
        
        .bandeira {
            width: 80px;
            height: auto;
            margin-right: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .pais-nome {
            flex: 1;
        }
        
        .pais-nome h2 {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 5px;
        }
        
        .pais-nome .nome-oficial {
            color: #7f8c8d;
            font-size: 1.1em;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .info-item h3 {
            color: #667eea;
            margin-bottom: 8px;
            font-size: 1.1em;
        }
        
        .info-item p {
            color: #2c3e50;
            line-height: 1.5;
        }
        
        .erro {
            background: #e74c3c;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
            font-size: 1.1em;
        }
        
        @media (max-width: 600px) {
            .pais-header {
                flex-direction: column;
                text-align: center;
            }
            
            .bandeira {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌍 Buscador de Países</h1>
            <p>Descubra informações detalhadas sobre qualquer país do mundo</p>
        </div>
        
        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="pais">Digite o nome do país:</label>
                    <input type="text" id="pais" name="pais" placeholder="Ex: Brazil, Japan, France..." required>
                </div>
                <button type="submit" class="btn">🔍 Buscar Informações</button>
            </form>
        </div>
        
        <?php if($erro): ?>
            <div class="resultado">
                <div class="erro">
                    ⚠️ <?php echo htmlspecialchars($erro); ?>
                </div>
            </div>
        <?php elseif($resultado): ?>
            <div class="resultado">
                <?php foreach($resultado as $pais): 
                    // Extrai as principais informações do país
                    $nomeComum = $pais['name']['common'] ?? 'N/A';
                    $nomeOficial = $pais['name']['official'] ?? 'N/A';
                    $capital = isset($pais['capital'][0]) ? $pais['capital'][0] : 'N/A';
                    $populacao = number_format($pais['population'] ?? 0, 0, ',', '.');
                    $area = number_format($pais['area'] ?? 0, 0, ',', '.');
                    $regiao = $pais['region'] ?? 'N/A';
                    $subregiao = $pais['subregion'] ?? 'N/A';
                    $continentes = implode(', ', $pais['continents'] ?? ['N/A']);
                    
                    // Moeda
                    $moedas = [];
                    if(isset($pais['currencies'])) {
                        foreach($pais['currencies'] as $codigo => $moeda) {
                            $moedas[] = $moeda['name'] . ' (' . $codigo . ')';
                        }
                    }
                    $moeda = !empty($moedas) ? implode(', ', $moedas) : 'N/A';
                    
                    // Idiomas
                    $idiomas = [];
                    if(isset($pais['languages'])) {
                        $idiomas = array_values($pais['languages']);
                    }
                    $idioma = !empty($idiomas) ? implode(', ', $idiomas) : 'N/A';
                    
                    // Fuso horário
                    $fusos = [];
                    if(isset($pais['timezones'])) {
                        $fusos = $pais['timezones'];
                    }
                    $fuso = !empty($fusos) ? implode(', ', $fusos) : 'N/A';
                    
                    // Domínio de internet
                    $dominios = [];
                    if(isset($pais['tld'])) {
                        $dominios = $pais['tld'];
                    }
                    $dominio = !empty($dominios) ? implode(', ', $dominios) : 'N/A';
                    
                    // Código de telefone
                    $telefone = '+' . ($pais['idd']['root'] ?? '') . implode(', +', $pais['idd']['suffixes'] ?? ['']);
                    
                    // Bandeira
                    $bandeira = $pais['flags']['png'] ?? '';
                    $bandeiraAlt = $pais['flags']['alt'] ?? 'Bandeira de ' . $nomeComum;
                ?>
                <div class="pais-card">
                    <div class="pais-header">
                        <?php if($bandeira): ?>
                            <img src="<?php echo htmlspecialchars($bandeira); ?>" alt="<?php echo htmlspecialchars($bandeiraAlt); ?>" class="bandeira">
                        <?php endif; ?>
                        <div class="pais-nome">
                            <h2><?php echo htmlspecialchars($nomeComum); ?></h2>
                            <p class="nome-oficial"><?php echo htmlspecialchars($nomeOficial); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <h3>🏛️ Capital</h3>
                            <p><?php echo htmlspecialchars($capital); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>👥 População</h3>
                            <p><?php echo htmlspecialchars($populacao); ?> habitantes</p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📏 Área</h3>
                            <p><?php echo htmlspecialchars($area); ?> km²</p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌍 Região</h3>
                            <p><?php echo htmlspecialchars($regiao); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📍 Sub-região</h3>
                            <p><?php echo htmlspecialchars($subregiao); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌐 Continente</h3>
                            <p><?php echo htmlspecialchars($continentes); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>💰 Moeda</h3>
                            <p><?php echo htmlspecialchars($moeda); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🗣️ Idioma(s)</h3>
                            <p><?php echo htmlspecialchars($idioma); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🕐 Fuso Horário</h3>
                            <p><?php echo htmlspecialchars($fuso); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌐 Domínio da Internet</h3>
                            <p><?php echo htmlspecialchars($dominio); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📞 Código de Telefone</h3>
                            <p><?php echo htmlspecialchars($telefone); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>