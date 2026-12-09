# ProjetoGestaoBancaria
### Projeto CRUD


## 1. Introdução

### 1.1 Propósito
Este documento especifica os requisitos funcionais, não-funcionais e regras de negócio para o CRUD, seguindo as diretrizes de especificação do padrão ISO/IEC/IEEE 29148:2018.

### 1.2 Escopo
O sistema consistirá em uma aplicação de CRUD para gerenciar de forma volátil operações bancárias básicas de gerenciamento de alunos, incluindo cadastrar alunos, atualizar alunos, apagar alunos e vissualizar os alunos inseridos.

### 1.3 Definições e Acrônimos
- **RF**: Requisito Funcional (O que o sistema faz).
- **RN**: Regra de Negócio (Diretrizes financeiras e restrições operacionais do banco).
- **NS**: Necessidade do Stakeholder.

### 1.4 Referências
- ISO/IEC/IEEE 29148:2018 - *Systems and software engineering — Life cycle processes — Requirements engineering*.

---

## 2. Descrição Geral

### 2.1 Perspectiva do Produto
O sistema operará de forma dinamica.

### 2.2 Funções Principais
- Adicionar alunos.
- Atualizar alunos.
- Apagar alunos.
- Vissualizar alunos.

---

## 3. Requisitos Específicos

### 3.0 user story

Cliente do Sistema  - "Eu quero que o sisitema adicione, atualize, apague e vissualize os alunos, além do sistema solicitar uma senha para operar."

### 3.1 Requisitos Funcionais (RF)

#### RF-001: Cadastro de alunos
**Descrição**: O sistema deve permitir o cadastro de alunos.

**Prioridade**: Alta  
**Versão**: 1.0  
**Data**: 2026-09-25 

**Critérios de Aceitação**:
- [ ] O sistema não deve aceitar nomes de titulares vazios.

---

#### RF-002: Inclusão de novos alunos
**Descrição**: Inclusão de novos alunos no sistema com armazenamento direto no banco de dados.

**Prioridade**: Alta  
**Versão**: 1.0  
**Data**: 2026-09-25  

**Critérios de Aceitação**:
- [ ] Após o cadastro bem-sucedido, os dados devem ser salvos em memória.

**Dependências**: RF-001

---

#### RF-003: Realização de Saques
**Descrição**: Listagem completa de todos os alunos cadastrados no banco de dados.

**Prioridade**: Alta  
**Versão**: 1.0  
**Data**: 2026-09-25  



**Dependências**: RF-001, RN-001, RN-002

---

#### RF-004: Consulta de Extrato Dinâmico
**Descrição**: Busca específica para visualizar os dados de um único aluno utilizando a instrução WHERE.

**Prioridade**: Média  
**Versão**: 1.0  
**Data**: 2026-09-25 


**Critérios de Aceitação**:
- [ ] Exibir de forma legível o saldo atual total disponível do cliente.
- [ ] Apresentar a listagem histórica cronológica respeitando o limite máximo de registros ativos.

**Dependências**: RF-001, RN-003

---

#### RF-005: Menu Interativo CLI
**Descrição**: Edição e atualização de dados dos alunos existentes na base.

**Prioridade**: Média  
**Versão**: 1.0  
**Data**: 2026-09-25 
**Rastreabilidade**: Derivado de NS-005

**Dependências**: RF-001

---

#### RF-005: Menu Interativo CLI
**Descrição**: Exclusão permanente de registros de alunos do banco de dados.

**Prioridade**: Média  
**Versão**: 1.0  
**Data**: 2026-09-25 
**Rastreabilidade**: Derivado de NS-005

**Dependências**: RF-001

---

### 3.2 Regras de Negócio (RN)

#### RN-001: Validação de Saldo e Cheque Especial
**Descrição**: Nenhuma funcionalidade do CRUD pode ser executada sem a autenticação prévia do usuário por e-mail e senha.

**Prioridade**: Crítica  
**Versão**: 1.0  
**Data**: 2026-09-25 

---

#### RN-002: Cobrança de Taxa de Serviço
**Descrição**: Cada registro de aluno possui identificador exclusivo (id) para permitir consultas e alterações pontuais via filtro WHERE.

**Prioridade**: Crítica  
**Versão**: 1.0  
**Data**: 2026-09-25  

---

#### RN-003: Histórico Limitado do Extrato
**Descrição**: Qualquer alteração efetuada na aplicação reflete em tempo real na base de dados ESCOLA.

**Prioridade**: Média  
**Versão**: 1.0  
**Data**: 2026-09-25  


---

## 4. Controle de Versões

### Histórico de Alterações

| Versão | Data       | Autor                 | Modificações                                      |
|--------|------------|-----------------------|---------------------------------------------------|
| 1.0    | 2026-09-25 | Maria Eduarda         | Criação da especificação sob a ISO 29148.         |
|--------|------------|-----------------------|---------------------------------------------------|
