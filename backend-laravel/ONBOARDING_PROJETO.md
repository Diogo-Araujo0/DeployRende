# Onboarding & Changelog — CoFlow Medical Training Backend

Este documento serve como referência viva para onboarding de novos devs e acompanhamento do progresso do backend (Laravel + Filament) do projeto CoFlow Medical Training. **Leia de cima para baixo para entender a estrutura, decisões, e o que já está feito. Novos desenvolvimentos e decisões importantes vão sendo adicionados ao final.**

---

## Estrutura Geral do Projeto

- **Monorepo**: Backend (Laravel + Filament3) está em `/backend-laravel/` dentro do projeto principal.
- **Stack**: Laravel 12+, Filament (admin SPA), PostgreSQL, integração com Unity (API RESTful).
- **Admin**: Painel moderno e SPA via Filament, sem Blade tradicional.
- **API**: Endpoints RESTful versionados (`/api/v1/...`), documentação automática via Scribe (`/docs`).
- **Autenticação**: Bearer Token fixo (sem tabela de users para já).
- **Permissões**: Apenas quem tem o token acede à API. Painel admin está livre (mas pronto para proteger no futuro).

---

## O que já está feito

- Estrutura do monorepo e versionamento (.gitignore, scripts, etc)
- Migrations, seeders e models Eloquent para todas entidades principais
- Relações entre entidades modeladas corretamente (incluindo casos ligados a pacientes por avatar_id)
- API RESTful completa para integração Unity (GET/POST/PUT/DELETE, autenticação, CORS, etc)
- Documentação automática e interativa da API via Scribe
- Painel admin Filament:
  - CRUD completo para todas entidades principais
  - UX moderna: filtros, buscas, bulk actions, visualização detalhada
  - **Página de Patient:**
    - Formulário com validação, descrição longa com RichEditor
    - Tabela de casos do paciente mostrando os campos corretos (títulos, tipo, duração, status, etc)
    - Relação Patient <-> CaseModel validada
  - RelationManagers e infolists configurados para melhor experiência
- Scripts de cache/clear e helpers para desenvolvimento

---

## Como contribuir / Desenvolver

1. **Lê este ficheiro por completo antes de começar.**
2. Novos desenvolvimentos: adiciona sempre um resumo da alteração no final deste ficheiro (ver exemplos abaixo).
3. Se adicionares entidades, migrations ou relações novas, documenta aqui!

---

---

## Como atualizar este ficheiro

Sempre que terminares uma task relevante, adiciona um bloco ao final deste ficheiro com a data, um resumo da alteração e, se necessário, links para docs/código. Mantém o histórico para facilitar onboarding de novos devs e parceiros.

---

## Changelog & Progresso Recente

### 2025-08-06
- **Implementação do `patient_prompt` Dinâmico:**
  - No Wizard de criação de Casos (`CasesResource`), foi adicionado um campo `patient_prompt` (read-only) no passo "Texts".
  - **Objetivo:** Gerar automaticamente um prompt de roleplay para IA com base no paciente, doença e cenário clínico selecionados nos passos anteriores.
  - A lógica de geração está no método `CasesResource::generatePatientPrompt()`.
- **Correção da Duplicação de Campos:** Removido um campo `patient_prompt` duplicado que existia no passo "Settings", garantindo que apenas a versão dinâmica e correta existe.
- **Outras Melhorias:**
  - Corrigida relação Patient <-> CaseModel: agora a tabela de casos na ficha do paciente mostra os campos certos (título, tipo, duração, status, etc).
  - Melhorada a UX do PatientResource: descrição longa, visualização detalhada, bulk actions, infolists, etc.
  - Onboarding e documentação inicial estruturados neste ficheiro.

### 2025-08-06
- **Aprimoramento do Wizard de Casos (CasesResource):**
  - Corrigida a lógica de geração automática do campo `patient_prompt` (prompt de roleplay do paciente) para usar nome do paciente, doença e nome da cena clínica, com atualização reativa e debug detalhado.
  - Implementado autofill do campo `description` com um parágrafo narrativo: inclui o nome do paciente, doença e a descrição clínica da doença, em linguagem natural e profissional.
  - Corrigido bug de hidratação/reação dos campos no Wizard (problemas de estado entre os passos), garantindo que tanto o prompt quanto a descrição aparecem corretamente na UI.

### 2025-08-07
- **Refactor da Visualização de Detalhes de Caso (Case Details View):**
  - Removidos campos obsoletos e repetidos (ex: outfit, guided, duration/preparation duplicados).
  - Agora os detalhes mostram nomes e links navegáveis para Patient, Clinical Scene e Disease, levando à página de visualização (view) de cada entidade no Filament.
  - Criada a página de visualização individual para Disease (`ViewDisease`) e registada rota `view` no `DiseaseResource`.
  - Critérios de avaliação agora agrupados por tipo (`type`) com separadores visuais e percentagem (%).
  - Todos os campos de tempo (duration, preparation, settings) exibem 'min' após o valor para clareza.
  - Ajustes de UX: links mais discretos, sem caixas azuis, navegação mais natural.



## Mudança de Estratégia: Seleção de Paciente/Doença

**[2025-08-07]**

Após várias tentativas de integrar modais Livewire customizados para seleção de paciente e doença no wizard do `CasesResource` (Filament), a abordagem foi oficialmente descartada. O motivo principal foi a dificuldade de garantir a abertura e sincronização visual dos modais dentro do contexto SPA do Filament 3, especialmente com Alpine.js, Livewire e a reatividade do wizard. Mesmo com eventos DOM, props `show` e integração Alpine/Livewire, os modais não eram exibidos corretamente e a DX ficou prejudicada.

### Nova Abordagem (a implementar):
- **Substituir os modais customizados por componentes nativos ou alternativos** do Filament (ex: `Select`, `SelectSearchable`, `RelationManager`, ou até um step/table customizado dentro do próprio wizard).
- **Priorização de UX:**
  - Busca e filtros continuam disponíveis, mas integrados diretamente no passo do wizard, sem abrir modal externo.
  - Preview e seleção visual serão feitos inline, usando recursos nativos do Filament (ex: `Select::make()->searchable()`, `TableRepeater`, etc).
  - Se necessário, criar um “step” intermediário com tabela filtrável, mas sempre dentro do fluxo do wizard.

### Vantagens:
  - Maior compatibilidade com o ciclo de vida do Filament e Livewire.
  - Menos dependências de JS customizado e menos risco de bugs de contexto.
  - Melhor manutenção futura e onboarding para novos devs.

### Observações Técnicas:
- Todo o código, blades e componentes referentes aos antigos modais foram removidos.
- O onboarding e histórico deste ficheiro foi limpo para refletir apenas a estratégia atual.
- Caso seja necessário reimplementar seleção avançada, priorizar sempre componentes nativos do Filament ou soluções já testadas pela comunidade.

### 2025-08-07
- **Nova Tabela de Pacientes (patients) e Modernização do Fluxo de Seleção:**
  - Foi criada uma nova tabela `patients` para representar pacientes de forma estruturada e realista no sistema.
  - **Estrutura dos campos:**
    - `id`, `name`, `avatar_id` (chave única para integração), `sex` (male/female), `age`, `description` (texto longo, realista), `enabled` (boolean).
  - **Motivação:**
    - Permitir cenários clínicos mais ricos e realistas, com pacientes variados (idade, sexo, histórico, descrição detalhada).
    - Facilitar a seleção visual e pesquisa de pacientes no wizard de criação de casos.
    - Preparar para futuras integrações (ex: avatares 3D, perfis de paciente, histórico clínico, etc).
  - **Seeders:**
    - O seeder `PatientSeeder` gera exemplos realistas e variados, como "A married man with anxiety problems", "An unemployed guy with an active life", etc.
  - **Integração com o Wizard de Casos:**
    - O passo de seleção de paciente foi modernizado: agora há um picker visual (tabela interativa) que permite buscar, filtrar (por nome, sexo, idade) e selecionar o paciente de forma intuitiva.
    - O picker mostra preview da descrição do paciente, com truncamento amigável e opção de expandir para ver tudo.
    - Busca e filtros: é possível filtrar por nome, sexo ("Any Sex", "Male", "Female") e faixa etária.
  - **Relação com casos:**
    - A relação Patient <-> CaseModel é feita via `avatar_id` (patients) e `patient_avatar_id` (cases).
    - A contagem de casos por paciente (`cases_count`) é exibida na tabela de pacientes do admin.
  - **UX:**
    - O fluxo ficou mais limpo, sem selects redundantes ou modais customizados.
    - Tudo é feito inline no wizard, com feedback visual e integração reativa.


## 2025-08-07 — Refactor Gender & UX Filament
- Correção do picker de paciente no wizard de criação de caso (campo patient_avatar_id).
- Melhoria do filtro de gênero (agora com botões em vez de dropdown).
- UI/UX do ViewCase modernizada: grid de cards coloridos, ícones, badges, layout responsivo.
- Espaçamento e alinhamento dos checkboxes dos critérios de avaliação melhorados.
- Observações sobre consistência de naming, UX e recomendações para testes finais.

## 2025-08-08 — Melhorias na Interface de Seleção de Paciente
- **Redesenho completo da tabela de seleção de pacientes** no wizard de criação de caso:
  - Container destacado com borda azul tracejada e fundo azul claro para melhor destaque
  - Feedback visual aprimorado ao passar o mouse sobre as linhas
  - Mensagem centralizada quando nenhum paciente está selecionado
  - Dicas visuais claras sobre como interagir com a tabela
- **Melhorias de usabilidade**:
  - Ícones de confirmação mais visíveis
  - Textos explicativos adicionados
  - Melhor hierarquia visual com tipografia aprimorada
  - Feedback imediato da seleção
  - Instruções claras para trocar a seleção

### 2025-08-08 — Prompt do Paciente Enriquecido + Atualizações de UX
- Prompt com contexto completo:
  - `CasesResource::generatePatientPrompt()` passou a aceitar e usar os campos opcionais do paciente: **gender**, **age** e **description**. O texto agora inclui uma frase demográfica (por ex.: "45-year-old female named Alice...") e um bloco de background quando disponível.
  - Adicionados estes campos tanto no cálculo quando muda a doença, como quando muda o paciente (ver abaixo).

- Reatividade — General Info (Condição):
  - No step "General Info", o `afterStateUpdated` do `condition_name` agora lê o paciente selecionado (via `patient_avatar_id_table`) e recupera do modelo `Patient` o `gender`, `age` e `description`.
  - Esses valores são passados para `generatePatientPrompt(...)` para regenerar o prompt imediatamente quando a condição muda.

- Reatividade — Patient (Picker/Tabela):
  - No step "Patient", o `afterStateUpdated` do picker `patient_avatar_id_table` foi expandido para também carregar `gender`, `age` e `description` do paciente escolhido.
  - O prompt é regenerado imediatamente ao trocar de paciente, garantindo sincronização total entre paciente e condição.

- Autofill de descrição do caso:
  - Mantido: se o campo `description` estiver vazio (ou no placeholder), é preenchido automaticamente via `generateCaseDescription()` com base em paciente, doença e cena clínica.

- Tabela/Picker de Paciente (UI):
  - Continua a ser a fonte de seleção do paciente no wizard. A lógica atual agora utiliza o `avatar_id` do paciente para buscar todos os campos necessários ao prompt.
  - O estado do picker está integrado com os steps "General Info" e "Texts" para atualizações reativas do prompt e da descrição.

- Evaluation Criteria — melhoria visual:
  - Ajustado o layout dos sliders (Content/Communication): aumento do espaçamento inferior do container para evitar sobreposição da “bolinha” do range sobre os números 1–5.
  - Resultado: rótulos sempre visíveis e leitura clara do weight selecionado.
  - As descrições dos critérios agora aparecem no wizard com truncagem e tooltip, e podem ser expandidas/colapsadas com um toggle "Show more/Show less". Isso garante leitura completa sem quebrar o layout.

### 2025-08-08 — Uploads com Backblaze B2 (privado) + Preview & TTL 2h

• __Objetivo__: Ter upload de ícones de casos no bucket privado Backblaze B2, sem CORS no browser, com URLs assinadas para consumo pelo Unity, e preview seguro no admin.

• __Principais mudanças__:
  - `config/filesystems.php`: adicionado disco `b2` (driver `s3`) com `endpoint` da B2, `use_path_style_endpoint: true`, `visibility: private`, `throw: true`.
  - `config/livewire.php`: criado/ajustado para forçar uploads temporários no `disk('local')` (evita direct-upload para S3/B2 e CORS).
  - `app/Filament/Resources/CasesResource.php`: campo `FileUpload('icon')` agora grava diretamente em `disk('b2')`, `directory('cases/icons')`, `visibility('private')`, com filename UUID e `->dehydrated(true)`.
  - `app/Http/Resources/CaseModelResource.php`: `icon_url` gera `temporaryUrl()` quando o disco é privado S3 (B2); __TTL alterado para 2 horas__ (`now()->addHours(2)`).
  - `resources/views/filament/resources/cases-resource/pages/view-case.blade.php`: preview do ícone usando `temporaryUrl()` (2h) quando privado, senão `url()`.

• __Env (.env)__ necessários para B2:
  - `B2_KEY_ID`, `B2_APPLICATION_KEY`, `B2_BUCKET`, `B2_REGION`, `B2_ENDPOINT` (com `https://`), opcional `B2_URL`.

• __Dependências__:
  - `league/flysystem-aws-s3-v3` instalada para driver S3.

• __Fluxo de upload__:
  1) Livewire faz upload temp local (por config).
  2) Filament move e grava o ficheiro no B2 (`cases/icons/…`) de forma privada.
  3) A coluna `cases.icon` guarda o path (`cases/icons/<uuid>.<ext>`).
  4) A API devolve `icon_url` como URL assinada (2h) para consumo do Unity.

• __Notas__:
  - O ficheiro no B2 __não expira__; apenas a URL assinada expira (2h). Basta pedir novamente o case à API para obter nova URL.
  - CORS do B2 deixa de ser bloqueio, pois o upload é server-side.
  - Em admin, previews usam `temporaryUrl()`; como é privado, não há link público permanente.


• __Scripts úteis__:
  - `./clear-cache.sh` para limpar/cachar config, rotas, views e Filament.

### 2025-08-13 — Multilíngua no Backend (EN como fallback) + Ajustes de API

• __Objetivo__: Preparar o backend para conteúdo multilíngua, mantendo EN como fallback e removendo texto EN das tabelas base.

• __Principais mudanças__:
  - Migração do conteúdo traduzível das tabelas base para tabelas `*_translations` (incluindo EN):
    - cases: `title_practice`, `title_exam`, `description`, `patient_prompt`, `condition_name`.
    - clinical_scenes: `name`, `description`.
    - evaluation_criteria: `name`, `description`.
    - patients: `description`.
    - diseases: `name`, `description`.
  - Seeders atualizados para inserir EN nas tabelas de tradução:
    - `ClinicalSceneSeeder`, `EvaluationCriteriaTableSeeder`, `PatientSeeder`, `CasesTableSeeder`, `DiseaseSeeder`.
  - Trait reutilizável `App\Models\Traits\HasTranslations` usada nos models para resolver traduções com candidatos: `requested -> base(pt) -> fallback(en)`.
  - Models e Resources preparados para consumir `translateFor($requested, $fallback='en')`.

• __API atualizada com `lang` e fallback__:
  - Endpoints “index” mantêm resposta normal.
  - Endpoints de pesquisa/filtragem aceitam `?lang=` (fallback EN) e retornam campos traduzidos:
    - `GET /api/v1/training-types/by-profession?profession_id=&lang=`
    - `GET /api/v1/case-types/by-training-type?training_type_id=&lang=`
    - `GET /api/v1/specialties/by-case-type?case_type_id=&lang=`
    - `GET /api/v1/cases/by-specialty?specialty_id=&lang=`
    - `GET /api/v1/clinical-scenes?lang=` (já suportava; removido `orderBy('name')` no base)
  - Controllers passam a usar `with('translations')` para evitar N+1 e Resources traduzem campos:
    - `TrainingTypeResource`, `CaseTypeResource`, `SpecialtyResource`, `ExamSetResource`, `CaseModelResource`, `EvaluationCriterionResource`, `ProfessionListResource`.
  - `ProfessionController@index` e `SpecialtyController@index` com eager loading de traduções.
  - `SpecialtyController@byCaseType` usa o nome traduzido do `CaseType` na descrição dinâmica.

• __Exemplos de chamada__:
```bash
curl -H "Authorization: Bearer <TOKEN>" "http://localhost:8000/api/v1/training-types/by-profession?profession_id=1&lang=pt"
curl -H "Authorization: Bearer <TOKEN>" "http://localhost:8000/api/v1/case-types/by-training-type?training_type_id=2&lang=es"
curl -H "Authorization: Bearer <TOKEN>" "http://localhost:8000/api/v1/specialties/by-case-type?case_type_id=3&lang=pt"
curl -H "Authorization: Bearer <TOKEN>" "http://localhost:8000/api/v1/cases/by-specialty?specialty_id=4&lang=fr"
curl -H "Authorization: Bearer <TOKEN>" "http://localhost:8000/api/v1/clinical-scenes?lang=pt"
```

• __Notas__:
  - As strings estáticas de descrição nas respostas permanecem em EN por enquanto (podemos mover para config/trans se necessário).
  - Removido `orderBy('name')` em `ClinicalSceneController@index` (campo agora vive em traduções).
  - Garantido fallback para EN quando `lang` não existe.


# Tente endpoints com e sem ?lang=
curl -H "Authorization: Bearer <TOKEN>" "http://127.0.0.1:8000/api/v1/specialties/by-case-type?case_type_id=1"
curl -H "Authorization: Bearer <TOKEN>" "http://127.0.0.1:8000/api/v1/specialties/by-case-type?case_type_id=1&lang=pt"

---

### 2025-08-13 — Wizard de Casos: Upload de Ícone Persistente (Fix Final)

• __Objetivo__: Resolver o problema em que o upload do ícone mostrava sucesso mas o estado era perdido ao navegar entre passos do wizard, resultando em `icon = null` no submit.

• __Resumo da solução__:
  - Adicionada persistência explícita do caminho do ficheiro via campo oculto `icon_path` no step "General Info".
  - `FileUpload('icon')` deixou de desidratar o estado (`->dehydrated(false)`) e passou a gravar o ficheiro imediatamente no B2 dentro de `afterStateUpdated`, escrevendo o path em `icon_path`.
  - No submit, o `CreateCases::handleRecordCreation()` agora dá preferência a `icon_path` para preencher `icon` antes da validação final.

• __Ficheiros e alterações__:
  - `app/Filament/Resources/CasesResource.php`
    - Adicionado `Hidden('icon_path')`.
    - `FileUpload('icon')`:
      - `->image()->multiple(false)` para garantir 1 ficheiro.
      - `->dehydrated(false)` para não depender do estado interno do componente entre passos.
      - `->afterStateUpdated(...)` robusto que:
        - Para `TemporaryUploadedFile`: cria filename UUID e faz `storeAs('cases/icons', ..., 'b2')`.
        - Atualiza `icon_path` com o caminho final (`cases/icons/<uuid>.<ext>`).
        - Trata também quando o estado chega como array (pega o primeiro) ou string (path já existente).
  - `app/Filament/Resources/CasesResource/Pages/CreateCases.php`
    - Logging temporário do payload (`icon`, `icon_path`) para diagnóstico.
    - Normalização: se `icon` vier como array, usa o primeiro elemento.
    - Fallback: se `icon` estiver vazio mas `icon_path` existir, define `icon = icon_path`.
    - Mantida validação no submit: `icon` obrigatório; se vazio, lança `ValidationException` com mensagem clara.

• __Resultado__:
  - O wizard permite avançar enquanto o upload decorre, sem bloquear UX.
  - Ao submeter, o backend recebe e guarda corretamente o caminho do ícone no campo `cases.icon`.
  - Voltar ao primeiro passo já não faz o ícone “sumir” logicamente; a submissão usa `icon_path` persistido.

• __Notas & próximos passos__:
  - O logging adicionado é apenas para diagnóstico e pode ser removido depois de estabilizar.
  - Recomenda-se alinhar `statePath` dos steps do wizard se surgirem outros sintomas de perda de estado (os `get()` já consideram caminhos relativos, mas `statePath` explícito aumenta a previsibilidade).

### 2025-08-13 — Resumo em alto nível (o que o sistema faz agora)

• __Multilíngua completo com fallback EN__: todas as entidades traduzíveis servem campos no idioma pedido (`?lang=`) com fallback para EN.

• __Tabelas de traduções dedicadas__: conteúdo dependente de idioma vive em `*_translations`; tabelas base guardam apenas campos não linguísticos.

• __Seeders atualizados para traduções__: dados iniciais inserem pelo menos EN (e PT/TR/DA quando disponível) nas tabelas de tradução.

• __API preparada para idiomas__: endpoints de listagem e filtragem aceitam `?lang=` e devolvem valores já traduzidos; respostas otimizadas com eager loading de traduções.

• __Filament atualizado para multilíngua__: listagens e formulários mostram nomes/descrições traduzidos; wizard de criação de casos usa traduções nos selects e textos.

• __Wizard de criação de casos robusto__: passos reativos para profissão/tipo/especialidade/doença/cena clínica, com geração automática de descrição e `patient_prompt` coerentes com o contexto selecionado.

• __Seleção de paciente modernizada__: picker em tabela com busca/filtros e contagens; integração direta com o wizard e com o prompt/descrição.

• __Upload de ícone confiável__: upload assíncrono para B2 (privado) com persistência entre passos; validação final no submit; URLs temporárias para consumo/preview.

• __Case creation alinhado ao modelo novo__: campos traduzíveis de `cases` são guardados nas `case_translations`; base armazena apenas referências e campos não linguísticos (incl. `icon`).

• __Views e detalhes de Case melhorados__: páginas de visualização mostram relações navegáveis (Patient, Clinical Scene, Disease) e organização por critérios com percentuais.

• __Validações e UX afinadas__: navegação do wizard sem bloqueios, mensagens claras de erro, placeholders úteis, sliders e toggles com layout estável.

• __Infra e config estáveis__: bearer token por config, limpeza de caches documentada, disco `b2` privado para armazenamento, documentação de endpoints.
