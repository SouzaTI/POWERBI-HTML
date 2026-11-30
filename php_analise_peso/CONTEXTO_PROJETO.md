# CONTEXTO DO PROJETO — ANÁLISE COMERCIAL E LOGÍSTICA

## 1. IDENTIFICAÇÃO DO PROJETO

- Empresa: Comercial Souza.
- Área responsável: Business Intelligence / Análise de Dados.
- Projeto: Análise Comercial e Logística.
- Versão de referência: V15 Web, refatorada e aprovada visualmente.
- Data de consolidação: 30/11/2026.
- Status: Operacional, com atualização automática.
- URL: http://192.168.0.63:8080/bi/php_analise_peso/
- Diretório de publicação: C:\xampp\htdocs\bi\php_analise_peso

O projeto foi desenvolvido e validado em etapas, começando pela investigação dos dados diretamente no ERP, passando por provas de conceito em HTML com importação de CSV, até a implementação definitiva integrada ao MariaDB.

A versão atual foi aprovada pelo responsável pelo projeto. Não realizar mudanças visuais, estruturais ou funcionais sem uma solicitação específica.

## 2. OBJETIVO DO DASHBOARD

O dashboard foi desenvolvido para atender uma necessidade gerencial de análise comercial e logística dos pedidos de venda.

O objetivo principal é entender a relação entre:

- Quantidade de pedidos.
- Valor financeiro dos pedidos.
- Peso total movimentado.
- Peso médio por pedido.
- Valor médio por quilograma.
- Pedidos digitados.
- Pedidos processados.
- Pedidos faturados.
- Evolução histórica.
- Crescimento ou redução entre períodos.

A análise permite identificar situações em que a operação logística movimenta mais peso, mas apresenta um valor financeiro proporcionalmente menor.

Exemplo:

Um período pode apresentar crescimento no peso médio dos pedidos e redução no valor médio por quilograma, indicando uma mudança no perfil comercial e logístico da operação.

Esses indicadores não representam diretamente margem de lucro, rentabilidade ou custo logístico, pois essas informações não fazem parte da análise atual.

## 3. ARQUITETURA GERAL

O projeto utiliza a seguinte arquitetura:

ERP Progress/OpenEdge
    ↓
Servidor 192.168.0.16
    ↓
Extração e sincronização Python
    ↓
Servidor 192.168.0.63
    ↓
MariaDB — banco onepage
    ↓
API PHP com consolidação e cache
    ↓
Dashboard Web modular
    ↓
Usuários e gestores

O navegador não acessa diretamente o Progress nem o MariaDB.

A separação entre extração, armazenamento, API e apresentação é intencional e deve ser preservada.

## 4. SERVIDOR DE EXTRAÇÃO — 192.168.0.16

Este é o ambiente autorizado a acessar diretamente o banco Progress do ERP.

Diretório do projeto:

C:\Scripts_Python\BI\Script_Peso_Pedidos

Estrutura principal:

- sincronizar_peso.py
- executar_sync.cmd
- .env
- base_inicial/
- logs/

Base histórica inicial:

C:\Scripts_Python\BI\Script_Peso_Pedidos\base_inicial\basekgatt.csv

Arquivo de log:

C:\Scripts_Python\BI\Script_Peso_Pedidos\logs\sync.log

O arquivo .env utilizado é exclusivamente o existente dentro do diretório Script_Peso_Pedidos.

Não utilizar automaticamente arquivos .env de outros projetos.

Não expor credenciais, senhas ou tokens em respostas, documentação pública ou logs.

### Tecnologias utilizadas

- Python 3.14.
- JPype.
- JDBC OpenEdge.
- PyMySQL.
- Agendador de Tarefas do Windows.

Executável Python identificado durante a implantação:

C:\Users\matheus.souza\AppData\Local\Programs\Python\Python314\python.exe

### Conexão com o Progress

- Servidor: PGRS01.
- Porta: 9760.
- Banco: g-com.
- Tabela principal: PUB."ped-venda".

O script deve realizar operações de leitura no Progress, sem modificar registros do ERP.

## 5. SINCRONIZAÇÃO AUTOMÁTICA

Nome da tarefa no Agendador de Tarefas:

BI - Sincronizacao Peso Pedidos

Configuração validada:

- Frequência: a cada 10 minutos.
- Conta de execução: SYSTEM.
- Executável intermediário: executar_sync.cmd.
- Proteção contra execuções simultâneas.
- Controle da última execução bem-sucedida.
- Preservação do histórico.
- Registro de logs.

A sincronização utiliza UPSERT, inserindo pedidos novos e atualizando os pedidos já existentes.

Não deve duplicar registros quando executada repetidamente.

A janela incremental padrão é de 30 dias, contemplando as datas relevantes de digitação, processamento, faturamento e cancelamento.

Pedidos pendentes também devem ser considerados na estratégia de reconsulta.

Um pedido antigo pode mudar de situação posteriormente. Portanto, não limitar a sincronização apenas aos pedidos recentemente digitados.

A reconciliação histórica completa existe como possibilidade de manutenção, mas ainda não possui agendamento periódico homologado.

Alterações retroativas que não modifiquem as datas utilizadas pelo incremental podem exigir reconciliação adicional.

### Modos do script Python

- check: validação das conexões.
- validate-csv: validação da base histórica.
- init: carga inicial.
- incremental: sincronização recorrente.
- full: reconciliação histórica.

Não executar novamente a carga inicial sem necessidade e autorização.

## 6. SERVIDOR DE PUBLICAÇÃO — 192.168.0.63

Ambiente:

- Windows Server.
- XAMPP.
- Apache.
- PHP.
- MariaDB 10.4.32.

Portas:

- Apache: 8080.
- MariaDB: 3307.

Banco de dados:

onepage

Tabelas principais:

- onepage.bi_peso_pedidos
- onepage.bi_peso_controle

O banco onepage também é utilizado por outros projetos de BI.

Não alterar tabelas de outros projetos.

A configuração externa do PHP está localizada em:

C:\xampp\config\analise_peso.php

A configuração contém informações de conexão e deve permanecer fora do htdocs.

## 7. ESTRUTURA DOS DADOS

A tabela bi_peso_pedidos possui NUMEROPEDIDO como chave primária.

Campos originalmente utilizados na estrutura:

- NUMEROPEDIDO
- CODIGOCLIENTE
- CODIGOTRANSACAO
- CATEGORIATRANSACAO
- DATAEMISSAO
- DATADIGITACAO
- HORADIGITACAO
- DATAPROCESSAMENTO
- HORAPROCESSAMENTO
- DATAFATURAMENTO
- HORAFATURAMENTO
- USUARIOFATURAMENTO
- DATACANCELAMENTO
- HORACANCELAMENTO
- SITUACAOORIGINAL
- SITUACAOANALISE
- VALORPEDIDO
- TOTALITENS
- PESOTOTAL
- PESOLIQUIDO
- PESOBRUTO
- VALORMEDIOKG

Consultar a estrutura real da tabela antes de realizar qualquer implementação que dependa de campos ou índices.

Os valores financeiros e pesos utilizam tipos DECIMAL.

A tabela bi_peso_controle registra informações como:

- id
- ultimo_inicio
- ultimo_sucesso
- quantidade

O campo ultimo_sucesso é a referência para identificar uma nova sincronização concluída.

Não confundir a quantidade total armazenada no banco com a quantidade de pedidos válidos exibida no dashboard.

## 8. HISTÓRICO DISPONÍVEL

O histórico armazenado no MariaDB começa em 2013.

A carga inicial continha 706.114 pedidos.

Entretanto, por decisão gerencial, o dashboard deve apresentar exclusivamente dados a partir de:

01/01/2019.

Essa restrição deve ser aplicada na API, e não somente na interface.

Os anos anteriores permanecem armazenados para auditorias e eventuais investigações.

Não excluir o histórico anterior a 2019.

Não voltar a disponibilizar os anos anteriores no dashboard sem autorização.

## 9. REGRAS DE NEGÓCIO

### Códigos de transação

Escopo comercial:

- 1 — Venda.
- 765 — Venda.

Escopo logístico:

- 1 — Venda.
- 765 — Venda.
- 782 — Venda.
- 6 — Bonificação.
- 766 — Bonificação.

Categorias:

- VENDA: 1, 765 e 782.
- BONIFICACAO: 6 e 766.

Os demais códigos de transação não fazem parte dos indicadores atuais.

### Classificação dos pedidos

A data de cancelamento possui prioridade sobre a situação original do ERP.

DIGITADO:

- Situação original DIGITADO.
- Sem data de faturamento.
- Sem data de cancelamento.

PROCESSADO:

- Situação original PROCESSADO.
- Sem data de faturamento.
- Sem data de cancelamento.

FATURADO:

- Situação original FATURADO.
- Data de faturamento preenchida.
- Sem data de cancelamento.

CANCELADO:

- Data de cancelamento preenchida sem faturamento, ou classificação de cancelamento conforme a regra existente.

DEVOLVIDO:

- Data de faturamento preenchida.
- Data de cancelamento preenchida.

INCONSISTENTE:

- Combinações que não atendem às regras de classificação existentes.

Cancelados, devolvidos e inconsistentes ficam fora dos indicadores válidos e podem ser apresentados na auditoria.

Na estrutura de armazenamento, a classificação PROCESSADO pode agrupar pedidos pendentes. A separação entre digitados e processados utiliza também SITUACAOORIGINAL.

Não alterar essa interpretação sem investigar o código existente.

### Fórmulas

Total válido:

Digitados + Processados + Faturados.

Valor total:

Soma de VALORPEDIDO.

Peso total:

Soma de PESOTOTAL.

Peso médio por pedido:

Soma do peso / Quantidade de pedidos.

Valor médio por kg:

Soma do valor / Soma do peso.

Ticket médio, quando utilizado:

Soma do valor / Quantidade de pedidos.

Variação percentual:

((Valor atual / Valor anterior) - 1) × 100.

Não utilizar média simples das médias de dias, meses ou anos.

As médias devem ser calculadas a partir dos totais consolidados.

Quando não existir denominador válido, apresentar ausência de indicador, em vez de inventar um resultado.

## 10. PERSPECTIVAS DE DATA

O dashboard possui duas perspectivas distintas.

### Data de digitação

Permite analisar os pedidos originados em determinado período e a situação atual desses pedidos.

Um pedido digitado em outubro e faturado em novembro continua pertencendo à análise comercial de outubro, mas aparece atualmente como faturado.

### Data de faturamento

Permite analisar os pedidos efetivamente faturados no período selecionado, independentemente da data original de digitação.

Não misturar essas duas perspectivas.

Faturamento não representa necessariamente comprovação de entrega física ao cliente.

O dashboard trabalha com a situação atual dos registros, e não com uma reconstrução histórica da carteira de pedidos em cada data passada.

## 11. API PHP

Diretório:

C:\xampp\htdocs\bi\php_analise_peso\api

Arquivos existentes:

- bootstrap.php
- indicadores.php
- atualizacao.php
- consultar_pedido.php
- exemplos.php
- teste.php

### Indicadores

http://192.168.0.63:8080/bi/php_analise_peso/api/indicadores.php?referencia=digitacao

http://192.168.0.63:8080/bi/php_analise_peso/api/indicadores.php?referencia=faturamento

Retorna os dados consolidados necessários aos filtros, gráficos e indicadores.

O agrupamento considera data, código de transação e situação.

Cada registro consolidado representa uma quantidade de pedidos, e não necessariamente um único pedido.

### Atualização

http://192.168.0.63:8080/bi/php_analise_peso/api/atualizacao.php

Retorna informações sobre a última sincronização do MariaDB.

### Consulta individual

http://192.168.0.63:8080/bi/php_analise_peso/api/consultar_pedido.php?pedido=970114

Permite consultar um pedido específico sob demanda.

### Teste

http://192.168.0.63:8080/bi/php_analise_peso/api/teste.php

Endpoint técnico de validação.

Pode apresentar totais históricos diferentes daqueles exibidos no dashboard, pois possui finalidade de diagnóstico.

Não alterar contratos JSON ou endpoints sem avaliar todos os consumidores.

## 12. CACHE E DESEMPENHO

Diretório de cache:

C:\xampp\config\analise_peso_cache

Exemplo de arquivo:

digitacao_desde2019_v1.json

A estratégia de cache permite reutilizar dados consolidados enquanto não houver uma nova sincronização.

Quando o campo ultimo_sucesso muda, o cache deve ser renovado conforme a implementação existente.

O navegador trabalha com dados consolidados em memória.

Não carregar centenas de milhares de pedidos individuais no navegador.

Não executar novas consultas pesadas ao MariaDB a cada alteração de filtro.

A consulta individual é realizada separadamente.

### Desempenho de referência

Medições reportadas após a refatoração de 30/11/2026, utilizando cache quente:

- Indicadores por digitação: 117,07 ms.
- Indicadores por faturamento: 72,14 ms.
- Controle de atualização: 9,80 ms.

Esses valores são referências históricas de testes, não garantias permanentes de desempenho.

Qualquer futura alteração deve preservar ou melhorar a performance existente.

## 13. ATUALIZAÇÃO DO DASHBOARD

O Python sincroniza os dados a cada 10 minutos.

O dashboard verifica periodicamente a existência de uma nova sincronização, aproximadamente a cada 60 segundos.

Quando houver dados novos:

- Atualizar os indicadores.
- Atualizar os gráficos.
- Atualizar o horário exibido.
- Preservar os filtros selecionados.
- Evitar recarregar toda a página.
- Evitar perda desnecessária do estado da interface.

Em caso de falha temporária de comunicação, preservar os últimos dados válidos e sinalizar a desatualização.

O botão Atualizar dados permite solicitar uma nova leitura dos dados disponíveis pela API.

Ele não deve ser confundido com um comando para disparar diretamente a extração do Progress.

O sistema possui atualização periódica automatizada, não transmissão contínua de eventos em tempo real.

## 14. FUNCIONALIDADES DO DASHBOARD

A versão atual possui:

- Quatro cards principais de situação.
- Indicadores secundários de evolução percentual.
- Filtro hierárquico semelhante ao Power BI.
- Seleção múltipla de anos, meses e dias.
- Período personalizado.
- Filtros de referência de data.
- Filtros de escopo.
- Filtros de categoria.
- Filtros de código de transação.
- Gráfico de evolução de pedidos por situação.
- Gráfico combinado de peso médio e valor médio.
- Cinco gráficos independentes de comparação histórica.
- Consolidado por período.
- Expansão mensal e diária.
- Consulta individual de pedidos.
- Auditoria recolhida.
- Atualização automática.
- Layout responsivo.

### Comparativos históricos

Ao selecionar exclusivamente um ano, o dashboard compara automaticamente com o ano anterior, conforme o recorte equivalente implementado.

Exemplos:

- 2026 × 2025.
- 2025 × 2024.
- Outubro/2026 × Outubro/2025.

Ao selecionar múltiplos anos, o comparativo considera os períodos selecionados e a lógica existente.

Os cards principais devem representar exclusivamente o período selecionado pelo usuário.

Os dados adicionais utilizados como referência comparativa não devem aumentar os totais dos cards.

Períodos com cobertura diferente ou incompleta devem ser interpretados com cautela.

Não estimar dados históricos ausentes.

## 15. PADRÃO VISUAL APROVADO

O dashboard utiliza tema escuro corporativo.

Identidade visual:

- Total válido: azul.
- Digitado: amarelo.
- Processado: laranja.
- Faturado: verde.

Os dois gráficos principais ficam lado a lado no desktop:

- Esquerda: pedidos por situação, em colunas empilhadas.
- Direita: evolução de peso e valor, em linhas combinadas.

No gráfico de linhas:

- Laranja: valor médio por kg.
- Azul: peso médio por pedido.

Os cinco indicadores comparativos são apresentados simultaneamente.

Crescimento é sinalizado em verde e redução em vermelho.

Essas cores indicam direção matemática, não necessariamente melhoria ou piora da operação.

Preservar valores completos, unidades, legibilidade, espaçamentos e responsividade.

O layout atual está aprovado. Não propor ou realizar redesign sem solicitação.

## 16. ARQUITETURA FRONTEND

Em 30/11/2026, o frontend foi refatorado pelo Codex.

Antes da refatoração:

- index.php monolítico.
- Aproximadamente 49.954 bytes.
- HTML, CSS, JavaScript, estado, gráficos e eventos concentrados no mesmo arquivo.

Após a refatoração:

- 8 componentes PHP de apresentação.
- 4 arquivos CSS por responsabilidade.
- 9 módulos JavaScript ES nativos.
- Estado centralizado.
- Ausência de frameworks pesados.
- Ausência de processo de build obrigatório.
- Testes automatizados de equivalência.
- Testes de navegador.

Estrutura geral:

php_analise_peso/
    index.php
    api/
    assets/
        css/
        js/
    components/
    tests/
    README.md
    AUDITORIA.md
    CHANGELOG.md
    CONTEXTO_PROJETO.md

Consultar os arquivos reais para identificar a responsabilidade exata de cada módulo.

Não voltar a concentrar toda a aplicação em um único arquivo.

Não introduzir frameworks ou dependências externas sem necessidade justificada.

## 17. DOCUMENTAÇÃO EXISTENTE

Arquivos importantes:

- README.md: documentação técnica e manutenção.
- AUDITORIA.md: levantamento estrutural e funcional.
- CHANGELOG.md: histórico de alterações.
- tests/: testes automatizados.

Antes de realizar qualquer modificação, ler esses arquivos e investigar a implementação existente.

Este documento de contexto complementa a documentação técnica, mas não substitui o código como fonte de verdade.

## 18. BACKUP E ROLLBACK

Backup criado antes da refatoração:

C:\xampp\backups\php_analise_peso\20261130_072404

O backup contém os arquivos originais, manifesto SHA-256 e respostas JSON congeladas utilizadas nos testes de equivalência.

O procedimento de rollback está documentado no README.md.

Antes de futuras alterações:

- Criar novo backup fora do htdocs.
- Registrar arquivos modificados.
- Preservar configurações sensíveis.
- Garantir possibilidade de reversão.
- Não restaurar versões antigas indiscriminadamente.

## 19. MONITORAMENTO OPERACIONAL

### Acompanhar o log em tempo real

PowerShell no servidor 192.168.0.16:

Get-Content "C:\Scripts_Python\BI\Script_Peso_Pedidos\logs\sync.log" -Encoding UTF8 -Tail 10 -Wait

### Verificar agendamento

Get-ScheduledTaskInfo -TaskName "BI - Sincronizacao Peso Pedidos"

Resultado esperado de uma execução concluída com sucesso:

LastTaskResult: 0

### Disparar sincronização manual

Start-ScheduledTask -TaskName "BI - Sincronizacao Peso Pedidos"

### Consultar última sincronização no MariaDB

SELECT * FROM onepage.bi_peso_controle;

### Verificar quantidade e duplicidades

SELECT COUNT(*) AS TotalRegistros, COUNT(DISTINCT NUMEROPEDIDO) AS PedidosUnicos, COUNT(*)-COUNT(DISTINCT NUMEROPEDIDO) AS Duplicados FROM onepage.bi_peso_pedidos;

### Monitorar a API continuamente

while ($true) { Clear-Host; (Invoke-RestMethod "http://192.168.0.63:8080/bi/php_analise_peso/api/atualizacao.php").controle | Format-List; Start-Sleep -Seconds 5 }

### Verificar arquivo de cache

Get-Item "C:\xampp\config\analise_peso_cache\digitacao_desde2019_v1.json" | Select-Object Name,Length,LastWriteTime

## 20. ÚLTIMO ESTADO OPERACIONAL DOCUMENTADO

Em 30/11/2026:

- Última sincronização observada: 07:48:15.
- Total armazenado: 706.517 pedidos.
- Pedidos reconsultados na execução: 8.194.
- Tempo aproximado da sincronização: 12 segundos.
- Execuções automáticas observadas a cada 10 minutos.
- API de atualização retornando corretamente os dados do MariaDB.

Esses valores são registros históricos da homologação e não devem ser tratados como números atuais fixos.

Consultar o ambiente para obter os valores atualizados.

## 21. TESTES REALIZADOS

Conforme relatório da refatoração:

- Sintaxe de 16 arquivos PHP aprovada.
- Sintaxe de 9 módulos JavaScript aprovada.
- Hashes dos 6 arquivos da API preservados.
- HTTP local retornando 200.
- Nenhuma exceção JavaScript nos testes.
- Equivalência de indicadores com respostas congeladas.
- Filtros anuais, mensais, diários e múltiplos.
- Filtros comerciais e logísticos.
- Filtros de transação e código.
- Consulta individual.
- Consolidado.
- Auditoria.
- Perspectiva de faturamento.
- Simulação de falha de rede.
- Preservação dos últimos dados válidos.
- Responsividade em diferentes resoluções.

As evidências detalhadas devem ser consultadas na documentação e nos testes existentes.

## 22. PENDÊNCIAS E LIMITAÇÕES CONHECIDAS

Não representam solicitações de implementação imediata:

- Confirmar a troca automática de versão dos dados na interface após a refatoração, durante uma sincronização real.
- Homologação visual final pelo gestor.
- Autenticação corporativa.
- Versionamento próprio no Git.
- Agendamento de reconciliação histórica completa.

O acesso pela rede interna está funcionando.

Não presumir que a aplicação possui autenticação corporativa implementada.

Não publicar externamente sem avaliar autenticação, permissões e segurança.

## 23. ORIENTAÇÕES PARA FUTURAS MANUTENÇÕES

Ao receber uma nova solicitação sobre este projeto:

1. Ler este documento.
2. Ler README.md, AUDITORIA.md e CHANGELOG.md.
3. Identificar a camada afetada.
4. Investigar o código existente.
5. Confirmar as regras de negócio relacionadas.
6. Priorizar alterações pontuais.
7. Criar backup antes de modificar arquivos.
8. Testar cada etapa.
9. Validar equivalência dos indicadores.
10. Registrar as alterações realizadas.

Não realizar refatorações gerais desnecessárias.

Não modificar backend para resolver problemas exclusivamente visuais.

Não modificar o Python para resolver problemas exclusivamente relacionados ao frontend.

Não alterar o banco ou criar índices sem evidência de necessidade.

Não substituir a aplicação atual por uma nova implementação sem autorização.

Preservar os demais projetos existentes nos servidores.

## 24. PREFERÊNCIAS DE TRABALHO

- Trabalhar por etapas.
- Priorizar ações práticas.
- Validar cada alteração antes de avançar.
- Evitar mudanças simultâneas em diversas camadas.
- Não presumir informações que podem ser consultadas no ambiente.
- Enviar comandos SQL, CMD e PowerShell sempre em uma única linha por comando.
- Não solicitar novamente informações já documentadas.
- Apresentar resultados esperados dos comandos.
- Informar riscos antes de operações destrutivas.
- Não declarar testes aprovados sem evidências.
- Manter soluções simples, eficientes e profissionais.

## 25. INSTRUÇÃO FINAL PARA O ASSISTENTE OU CODEX

Este projeto já está desenvolvido, operacional, otimizado e aprovado visualmente.

Não interprete este documento como uma solicitação para reconstruir, refatorar, corrigir ou melhorar automaticamente o projeto.

Utilize-o apenas como contexto para compreender sua arquitetura, funcionamento, regras de negócio, decisões anteriores e ambiente de execução.

Aguarde a solicitação específica do usuário.

Quando uma nova implementação for solicitada, preserve tudo o que estiver fora do escopo autorizado.

O objetivo é manter a estabilidade, confiabilidade e desempenho conquistados durante o desenvolvimento.