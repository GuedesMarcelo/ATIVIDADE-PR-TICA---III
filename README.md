# 🌍 Buscador de Países - REST Countries API

Este projeto contém duas páginas PHP que buscam informações detalhadas sobre países utilizando a API REST Countries.

## 📋 Descrição

O projeto consiste em duas implementações:

### 1. `paises.php` - Versão Básica
- Busca por nome do país
- Interface simples e intuitiva
- Exibe informações essenciais sobre os países

### 2. `paises_avancado.php` - Versão Avançada
- Múltiplos métodos de busca (nome, código ISO, capital, moeda, idioma, região, telefone, bloco regional)
- Interface mais completa com estatísticas
- Informações detalhadas incluindo coordenadas geográficas, vizinhos e blocos regionais

## 🚀 Funcionalidades

### Informações Disponíveis:
- **Dados Básicos**: Nome comum/oficial, capital, população, área territorial
- **Localização**: Região, sub-região, continente, coordenadas geográficas
- **Moedas**: Todas as moedas oficiais com códigos ISO
- **Idiomas**: Todos os idiomas oficiais
- **Fuso Horário**: Todos os fusos horários do país
- **Domínios**: Extensões de internet (.br, .com, etc.)
- **Telefone**: Códigos de país para ligações internacionais
- **Vizinhos**: Países que fazem fronteira
- **Blocos Regionais**: Uniões e acordos regionais (EU, NAFTA, USAN, etc.)
- **Traduções**: Nomes do país em diferentes idiomas
- **Bandeira**: Imagem da bandeira oficial

### Métodos de Busca (Versão Avançada):
1. **Nome do País**: Digite o nome completo ou parcial
2. **Código ISO**: Use códigos de 2 ou 3 letras (BR, BRA)
3. **Capital**: Nome da cidade capital
4. **Moeda**: Código ISO 4217 (BRL, USD, EUR)
5. **Idioma**: Código ISO 639-1 (pt, en, es)
6. **Região**: Africa, Americas, Asia, Europe, Oceania
7. **Código Telefone**: Código de país (55, 1, 33)
8. **Bloco Regional**: EU, NAFTA, USAN, ASEAN, etc.

## 📁 Estrutura do Projeto

```
atividade lll/
├── paises.php              # Versão básica
├── paises_avancado.php     # Versão avançada
└── README.md              # Este arquivo
```

## 🔧 Requisitos

- **PHP 7.0 ou superior**
- **Extensão cURL habilitada**
- **Conexão com internet** (para acessar a API)

## 🌐 API Utilizada

- **Nome**: REST Countries
- **Versão**: v3.1
- **Documentação**: https://restcountries.com/
- **Endpoints disponíveis**:
  - `/name/{nome}` - Busca por nome
  - `/alpha/{codigo}` - Busca por código ISO
  - `/capital/{capital}` - Busca por capital
  - `/currency/{moeda}` - Busca por moeda
  - `/lang/{idioma}` - Busca por idioma
  - `/region/{regiao}` - Busca por região
  - `/callingcode/{codigo}` - Busca por código telefone
  - `/regionalbloc/{bloco}` - Busca por bloco regional

## 💻 Como Usar

### Método 1: Versão Básica
1. Abra o arquivo `paises.php` em seu servidor web
2. Digite o nome de um país no campo de busca
3. Clique em "Buscar Informações"
4. Visualize os resultados

### Método 2: Versão Avançada
1. Abra o arquivo `paises_avancado.php` em seu servidor web
2. Selecione o tipo de busca desejado no dropdown
3. Digite o termo correspondente no campo de texto
4. Clique em "Buscar"
5. Explore as informações detalhadas e estatísticas

## 💡 Exemplos de Uso

### Busca por Nome:
- Digite: "Brazil"
- Resultado: Informações completas sobre o Brasil

### Busca por Código ISO:
- Digite: "BR" ou "BRA"
- Resultado: Mesmas informações sobre o Brasil

### Busca por Capital:
- Digite: "Brasília"
- Resultado: Informações sobre o Brasil

### Busca por Moeda:
- Digite: "BRL"
- Resultado: Todos os países que usam Real Brasileiro

### Busca por Idioma:
- Digite: "pt"
- Resultado: Todos os países que falam português

## 🎨 Características do Design

- **Responsivo**: Funciona em desktop, tablet e mobile
- **Interface Moderna**: Com gradientes e animações suaves
- **Acessível**: Cores com bom contraste e fontes legíveis
- **Intuitivo**: Formulários claros com dicas de uso

## ⚡ Performance

- **Cache implícito**: O navegador armazena as requisições
- **Timeout configurado**: 10-15 segundos por requisição
- **Tratamento de erros**: Mensagens claras para usuário
- **Validação de dados**: Verificação antes de cada requisição

## 🔒 Segurança

- **Sanitização de entrada**: Dados do usuário são limpos
- **Escape de saída**: Prevenção contra XSS
- **HTTPS**: Comunicação segura com a API
- **Sem armazenamento**: Nenhum dado é salvo localmente

## 🐛 Tratamento de Erros

O sistema lida com diversos tipos de erros:
- País não encontrado
- Código ISO inválido
- Erros de conexão com a API
- Timeouts na requisição
- Respostas mal formatadas

## 📊 Estatísticas da API

A API REST Countries fornece:
- ✅ 250+ países e territórios
- ✅ Dados atualizados regularmente
- ✅ Múltiplos formatos de resposta
- ✅ Sem necessidade de autenticação
- ✅ Gratuita para uso

## 🚀 Próximos Passos Sugeridos

1. **Adicionar cache local**: Armazenar resultados para reduzir requisições
2. **Exportar dados**: Funcionalidade para baixar resultados em CSV/JSON
3. **Comparar países**: Seleção múltipla para comparação lado a lado
4. **Mapa interativo**: Integração com APIs de mapas
5. **Tradução da interface**: Suporte para múltiplos idiomas

## 📞 Suporte

Para problemas ou dúvidas:
1. Verifique se o PHP está configurado corretamente
2. Certifique-se de que a extensão cURL está habilitada
3. Teste sua conexão com a internet
4. Verifique a documentação da API REST Countries

---

**Desenvolvido com ❤️ usando PHP e REST Countries API**