<?php
// Configurações de erro para desenvolvimento
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Classe para interagir com a API REST Countries
class RestCountriesAPI {
    private $baseUrl = "https://restcountries.com/v3.1";
    
    // Busca por nome (pode ser parcial)
    public function buscarPorNome($nome) {
        $url = $this->baseUrl . "/name/" . urlencode($nome);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por código ISO (2 ou 3 letras)
    public function buscarPorCodigo($codigo) {
        $url = $this->baseUrl . "/alpha/" . urlencode($codigo);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por capital
    public function buscarPorCapital($capital) {
        $url = $this->baseUrl . "/capital/" . urlencode($capital);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por moeda (código ISO 4217)
    public function buscarPorMoeda($moeda) {
        $url = $this->baseUrl . "/currency/" . urlencode($moeda);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por idioma (código ISO 639-1)
    public function buscarPorIdioma($idioma) {
        $url = $this->baseUrl . "/lang/" . urlencode($idioma);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por região
    public function buscarPorRegiao($regiao) {
        $url = $this->baseUrl . "/region/" . urlencode($regiao);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por código de telefone
    public function buscarPorCodigoTelefone($codigo) {
        $url = $this->baseUrl . "/callingcode/" . urlencode($codigo);
        return $this->fazerRequisicao($url);
    }
    
    // Busca por bloco regional
    public function buscarPorBlocoRegional($bloco) {
        $url = $this->baseUrl . "/regionalbloc/" . urlencode($bloco);
        return $this->fazerRequisicao($url);
    }
    
    // Busca todos os países
    public function buscarTodos() {
        $url = $this->baseUrl . "/all";
        return $this->fazerRequisicao($url);
    }
    
    // Método privado para fazer requisições
    private function fazerRequisicao($url) {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: PHP RestCountries Client'
            ]
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if($error) {
            return ['erro' => "Erro na requisição: {$error}"];
        }
        
        if($httpCode !== 200) {
            return ['erro' => "Erro na API (Código: {$httpCode})"];
        }
        
        $data = json_decode($response, true);
        
        if(json_last_error() !== JSON_ERROR_NONE) {
            return ['erro' => 'Erro ao decodificar resposta JSON'];
        }
        
        return $data;
    }
}

// Inicializa a API
$api = new RestCountriesAPI();

// Processa o formulário
$resultado = null;
$erro = null;
$tipoBusca = 'nome';
$termoBusca = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoBusca = $_POST['tipo_busca'] ?? 'nome';
    $termoBusca = trim($_POST['termo'] ?? '');
    
    if(!empty($termoBusca)) {
        try {
            switch($tipoBusca) {
                case 'nome':
                    $resultado = $api->buscarPorNome($termoBusca);
                    break;
                case 'codigo':
                    $resultado = $api->buscarPorCodigo($termoBusca);
                    break;
                case 'capital':
                    $resultado = $api->buscarPorCapital($termoBusca);
                    break;
                case 'moeda':
                    $resultado = $api->buscarPorMoeda($termoBusca);
                    break;
                case 'idioma':
                    $resultado = $api->buscarPorIdioma($termoBusca);
                    break;
                case 'regiao':
                    $resultado = $api->buscarPorRegiao($termoBusca);
                    break;
                case 'telefone':
                    $resultado = $api->buscarPorCodigoTelefone($termoBusca);
                    break;
                case 'bloco':
                    $resultado = $api->buscarPorBlocoRegional($termoBusca);
                    break;
                default:
                    $erro = "Tipo de busca inválido.";
            }
            
            if(isset($resultado['erro'])) {
                $erro = $resultado['erro'];
                $resultado = null;
            }
        } catch(Exception $e) {
            $erro = "Erro ao processar busca: " . $e->getMessage();
        }
    } else {
        $erro = "Por favor, digite um termo para busca.";
    }
}

// Função auxiliar para formatar dados do país
function formatarDadosPais($pais) {
    $dados = [];
    
    // Informações básicas
    $dados['nome_comum'] = $pais['name']['common'] ?? 'N/A';
    $dados['nome_oficial'] = $pais['name']['official'] ?? 'N/A';
    $dados['capital'] = isset($pais['capital'][0]) ? $pais['capital'][0] : 'N/A';
    $dados['populacao'] = number_format($pais['population'] ?? 0, 0, ',', '.');
    $dados['area'] = number_format($pais['area'] ?? 0, 0, ',', '.');
    $dados['regiao'] = $pais['region'] ?? 'N/A';
    $dados['subregiao'] = $pais['subregion'] ?? 'N/A';
    $dados['continentes'] = implode(', ', $pais['continents'] ?? ['N/A']);
    
    // Coordenadas geográficas
    $dados['latlng'] = isset($pais['latlng']) ? implode(', ', $pais['latlng']) : 'N/A';
    
    // Moedas
    $moedas = [];
    if(isset($pais['currencies'])) {
        foreach($pais['currencies'] as $codigo => $moeda) {
            $moedas[] = $moeda['name'] . ' (' . $codigo . ')';
        }
    }
    $dados['moeda'] = !empty($moedas) ? implode(', ', $moedas) : 'N/A';
    
    // Idiomas
    $idiomas = [];
    if(isset($pais['languages'])) {
        $idiomas = array_values($pais['languages']);
    }
    $dados['idioma'] = !empty($idiomas) ? implode(', ', $idiomas) : 'N/A';
    
    // Fuso horário
    $fusos = $pais['timezones'] ?? [];
    $dados['fuso'] = !empty($fusos) ? implode(', ', $fusos) : 'N/A';
    
    // Domínios de internet
    $dominios = $pais['tld'] ?? [];
    $dados['dominio'] = !empty($dominios) ? implode(', ', $dominios) : 'N/A';
    
    // Código de telefone
    $codigoTelefone = '+' . ($pais['idd']['root'] ?? '');
    if(isset($pais['idd']['suffixes'])) {
        $codigoTelefone .= implode(', +', $pais['idd']['suffixes']);
    }
    $dados['telefone'] = $codigoTelefone;
    
    // Bandeira
    $dados['bandeira'] = $pais['flags']['png'] ?? '';
    $dados['bandeira_alt'] = $pais['flags']['alt'] ?? 'Bandeira de ' . $dados['nome_comum'];
    
    // Códigos ISO
    $dados['codigo_2'] = $pais['cca2'] ?? 'N/A';
    $dados['codigo_3'] = $pais['cca3'] ?? 'N/A';
    
    // Países vizinhos (borders)
    $vizinhos = $pais['borders'] ?? [];
    $dados['vizinhos'] = !empty($vizinhos) ? implode(', ', $vizinhos) : 'Nenhum';
    
    // Blocos regionais
    $blocos = [];
    if(isset($pais['regionalBlocs'])) {
        foreach($pais['regionalBlocs'] as $bloco) {
            $blocos[] = $bloco['name'] . ' (' . $bloco['acronym'] . ')';
        }
    }
    $dados['blocos'] = !empty($blocos) ? implode(', ', $blocos) : 'Nenhum';
    
    // Traduções do nome
    $traducoes = [];
    if(isset($pais['translations'])) {
        foreach($pais['translations'] as $lang => $traducao) {
            if(in_array($lang, ['br', 'pt', 'es', 'en', 'fr', 'de'])) {
                $traducoes[] = $traducao['common'] . ' (' . strtoupper($lang) . ')';
            }
        }
    }
    $dados['traducoes'] = !empty($traducoes) ? implode(', ', $traducoes) : 'N/A';
    
    return $dados;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador Avançado de Países - REST Countries API</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.8em;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .api-info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 0.9em;
        }
        
        .form-container {
            padding: 40px;
            background: #f8f9fa;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 2fr auto;
            gap: 20px;
            align-items: end;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1em;
        }
        
        .form-group select,
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            color: #1976d2;
            margin-bottom: 8px;
        }
        
        .info-box p {
            color: #424242;
            line-height: 1.5;
        }
        
        .resultado {
            padding: 40px;
            background: white;
        }
        
        .pais-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 6px solid #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .pais-card:hover {
            transform: translateY(-3px);
        }
        
        .pais-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #eee;
            padding-bottom: 20px;
        }
        
        .bandeira {
            width: 100px;
            height: auto;
            margin-right: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .pais-nome {
            flex: 1;
        }
        
        .pais-nome h2 {
            color: #2c3e50;
            font-size: 2.2em;
            margin-bottom: 8px;
        }
        
        .pais-nome .nome-oficial {
            color: #7f8c8d;
            font-size: 1.2em;
            font-style: italic;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .info-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #667eea;
        }
        
        .info-item h3 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 1.2em;
            display: flex;
            align-items: center;
        }
        
        .info-item h3::before {
            margin-right: 8px;
        }
        
        .info-item p {
            color: #2c3e50;
            line-height: 1.6;
            font-size: 1em;
        }
        
        .erro {
            background: #e74c3c;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            font-size: 1.1em;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .loading {
            text-align: center;
            padding: 30px;
            color: #667eea;
            font-size: 1.2em;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }
        
        .stats h3 {
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .stat-item {
            background: rgba(255,255,255,0.1);
            padding: 10px;
            border-radius: 8px;
        }
        
        .stat-item strong {
            display: block;
            font-size: 1.1em;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .pais-header {
                flex-direction: column;
                text-align: center;
            }
            
            .bandeira {
                margin-right: 0;
                margin-bottom: 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2.2em;
            }
            
            .pais-nome h2 {
                font-size: 1.8em;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 30px 20px;
            }
            
            .form-container,
            .resultado {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌍 Buscador Avançado de Países</h1>
            <p>Explore informações detalhadas sobre qualquer país do mundo</p>
            <div class="api-info">
                <strong>API Utilizada:</strong> REST Countries v3.1 | 
                <strong>Endpoints:</strong> Nome, Código ISO, Capital, Moeda, Idioma, Região, Telefone, Bloco Regional
            </div>
        </div>
        
        <div class="form-container">
            <div class="info-box">
                <h3>💡 Dicas de uso:</h3>
                <p>
                    • <strong>Nome:</strong> Digite o nome completo ou parcial do país (ex: "Brazil", "United")
                    <br>• <strong>Código ISO:</strong> Use códigos de 2 ou 3 letras (ex: "BR", "BRA")
                    <br>• <strong>Capital:</strong> Digite o nome da capital (ex: "Brasília", "Tokyo")
                    <br>• <strong>Moeda:</strong> Use o código ISO 4217 (ex: "BRL", "USD")
                    <br>• <strong>Idioma:</strong> Use códigos ISO 639-1 (ex: "pt", "en", "es")
                    <br>• <strong>Região:</strong> Use: Africa, Americas, Asia, Europe, Oceania
                    <br>• <strong>Telefone:</strong> Digite o código de país (ex: "55", "1")
                    <br>• <strong>Bloco Regional:</strong> Use: EU, NAFTA, USAN, ASEAN, etc.
                </p>
            </div>
            
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tipo_busca">Tipo de Busca:</label>
                        <select id="tipo_busca" name="tipo_busca">
                            <option value="nome" <?php echo $tipoBusca === 'nome' ? 'selected' : ''; ?>>🌍 Nome do País</option>
                            <option value="codigo" <?php echo $tipoBusca === 'codigo' ? 'selected' : ''; ?>>🏷️ Código ISO</option>
                            <option value="capital" <?php echo $tipoBusca === 'capital' ? 'selected' : ''; ?>>🏛️ Capital</option>
                            <option value="moeda" <?php echo $tipoBusca === 'moeda' ? 'selected' : ''; ?>>💰 Moeda</option>
                            <option value="idioma" <?php echo $tipoBusca === 'idioma' ? 'selected' : ''; ?>>🗣️ Idioma</option>
                            <option value="regiao" <?php echo $tipoBusca === 'regiao' ? 'selected' : ''; ?>>🌐 Região</option>
                            <option value="telefone" <?php echo $tipoBusca === 'telefone' ? 'selected' : ''; ?>>📞 Código Telefone</option>
                            <option value="bloco" <?php echo $tipoBusca === 'bloco' ? 'selected' : ''; ?>>🤝 Bloco Regional</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="termo">Termo de Busca:</label>
                        <input type="text" id="termo" name="termo" value="<?php echo htmlspecialchars($termoBusca); ?>" placeholder="Digite o termo para busca..." required>
                    </div>
                    
                    <button type="submit" class="btn">🔍 Buscar</button>
                </div>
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
                <div class="stats">
                    <h3>📊 Resultados Encontrados</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <strong><?php echo count($resultado); ?></strong>
                            <span>País(es) encontrado(s)</span>
                        </div>
                        <div class="stat-item">
                            <strong><?php echo htmlspecialchars($termoBusca); ?></strong>
                            <span>Termo buscado</span>
                        </div>
                        <div class="stat-item">
                            <strong><?php echo ucfirst($tipoBusca); ?></strong>
                            <span>Tipo de busca</span>
                        </div>
                    </div>
                </div>
                
                <?php foreach($resultado as $pais): 
                    $dados = formatarDadosPais($pais);
                ?>
                <div class="pais-card">
                    <div class="pais-header">
                        <?php if($dados['bandeira']): ?>
                            <img src="<?php echo htmlspecialchars($dados['bandeira']); ?>" alt="<?php echo htmlspecialchars($dados['bandeira_alt']); ?>" class="bandeira">
                        <?php endif; ?>
                        <div class="pais-nome">
                            <h2><?php echo htmlspecialchars($dados['nome_comum']); ?></h2>
                            <p class="nome-oficial"><?php echo htmlspecialchars($dados['nome_oficial']); ?></p>
                            <p style="margin-top: 8px; color: #667eea;">
                                <strong>Códigos:</strong> <?php echo htmlspecialchars($dados['codigo_2']); ?> / <?php echo htmlspecialchars($dados['codigo_3']); ?>
                            </p>
                        </div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <h3>🏛️ Capital</h3>
                            <p><?php echo htmlspecialchars($dados['capital']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>👥 População</h3>
                            <p><?php echo htmlspecialchars($dados['populacao']); ?> habitantes</p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📏 Área</h3>
                            <p><?php echo htmlspecialchars($dados['area']); ?> km²</p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌍 Região</h3>
                            <p><?php echo htmlspecialchars($dados['regiao']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📍 Sub-região</h3>
                            <p><?php echo htmlspecialchars($dados['subregiao']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌐 Continente</h3>
                            <p><?php echo htmlspecialchars($dados['continentes']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📍 Coordenadas</h3>
                            <p><?php echo htmlspecialchars($dados['latlng']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>💰 Moeda(s)</h3>
                            <p><?php echo htmlspecialchars($dados['moeda']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🗣️ Idioma(s)</h3>
                            <p><?php echo htmlspecialchars($dados['idioma']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🕐 Fuso Horário</h3>
                            <p><?php echo htmlspecialchars($dados['fuso']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌐 Domínio(s)</h3>
                            <p><?php echo htmlspecialchars($dados['dominio']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📞 Código Telefone</h3>
                            <p><?php echo htmlspecialchars($dados['telefone']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🤝 Países Vizinhos</h3>
                            <p><?php echo htmlspecialchars($dados['vizinhos']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>🌐 Blocos Regionais</h3>
                            <p><?php echo htmlspecialchars($dados['blocos']); ?></p>
                        </div>
                        
                        <div class="info-item">
                            <h3>📝 Traduções</h3>
                            <p><?php echo htmlspecialchars($dados['traducoes']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>