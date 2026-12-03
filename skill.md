# Skill: Sistema de Inscrição para Partidas de Futebol

## 1. Objetivo

Desenvolver um pequeno sistema web para gerenciamento de partidas de futebol. O administrador cadastra os jogos e disponibiliza um link público para inscrição dos jogadores.

O sistema terá uma área administrativa e uma página pública de inscrição.

## 2. Tecnologias

- **Backend:** Laravel Rust.
- **Ambiente local:** Lerd.
- **Banco de dados:** PostgreSQL.
- **Frontend:** Laravel Blade, com interface moderna, responsiva e simples.
- **Desenvolvimento:** ambiente local para testes antes da publicação em produção.

## 3. Área administrativa

### Gerenciar partidas
- Cadastrar partidas.
- Informar o nome dos dois times.
- Definir data e horário do jogo.
- Informar local da partida.
- Definir valor da inscrição por jogador.
- Ativar ou encerrar inscrições.
- Gerar link público exclusivo para cada partida.
- Visualizar jogadores inscritos em cada partida.

### Gerenciar jogadores
- Listar jogadores inscritos.
- Consultar o time escolhido por cada jogador.
- Permitir que o administrador altere manualmente o time de um jogador.
- Consultar os dados da inscrição.

### Gerenciar invoices
- Gerar automaticamente uma invoice individual para cada jogador inscrito.
- Vincular cada invoice ao jogador e à partida.
- Utilizar o valor definido pelo administrador no cadastro da partida.
- Listar todas as invoices no painel administrativo.
- Exibir jogador, partida, valor e situação da invoice.

Inicialmente, as invoices serão apenas registros internos, sem processamento de pagamentos.

## 4. Área pública

Cada partida cadastrada deverá gerar um link público exclusivo.

Exemplo:

`/partida/identificador-da-partida`

A página deverá apresentar:
- Nome dos dois times.
- Data e horário.
- Local da partida.
- Valor da inscrição.
- Formulário de inscrição.

### Formulário de inscrição
- Nome do jogador.
- Seleção do time em que deseja jogar.
- Botão para confirmar inscrição.

Após a inscrição:
- Salvar os dados do jogador.
- Vincular o jogador à partida.
- Gerar uma invoice individual.
- Exibir confirmação da inscrição.

## 5. Regras de negócio

1. Cada jogador inscrito deve possuir uma invoice individual.
2. O valor da invoice deve ser obtido da partida no momento da inscrição.
3. O administrador pode alterar o time do jogador sem cancelar sua inscrição.
4. Não permitir inscrições em partidas encerradas.
5. Evitar inscrições duplicadas do mesmo jogador na mesma partida.
6. Cada partida possui seu próprio link público.
7. Alterações posteriores no valor da partida não devem modificar invoices já geradas.
8. A alteração do time não deve modificar a invoice.

## 6. Fora do escopo inicial

Não desenvolver nesta primeira versão:

- Integração com Mercado Pago.
- Pagamento via PIX ou cartão.
- Webhooks de pagamento.
- Controle automático de pagamentos.
- Aplicativo mobile.
- Sistema de autenticação para jogadores.

A integração com Mercado Pago será desenvolvida em uma etapa futura. A estrutura das invoices deverá permitir adicionar essa integração posteriormente.

## 7. Diretrizes de desenvolvimento

- Priorizar simplicidade e organização.
- Utilizar migrations e relacionamentos do Laravel com PostgreSQL.
- Separar adequadamente a área administrativa e a área pública.
- Validar todos os dados recebidos.
- Utilizar identificadores públicos seguros para os links das partidas.
- Utilizar transações de banco de dados na inscrição e geração da invoice.
- Desenvolver uma interface intuitiva, inclusive para usuários sem conhecimento técnico.
- Manter o código preparado para futuras expansões sem criar complexidade desnecessária.

## 8. Estrutura inicial do banco de dados

Entidades principais:

- `matches`: partidas cadastradas.
- `players`: cadastro dos jogadores.
- `registrations`: inscrições e vínculo entre jogadores e partidas.
- `invoices`: invoices individuais dos jogadores.

## 9. Resultado esperado

Um sistema funcional onde o administrador cadastra uma partida, compartilha o link com os jogadores, recebe as inscrições, organiza os times e acompanha as invoices individuais de cada participante.