# Checklist Detalhado para Implementação de Backend Laravel + Filament + Integração Unity

## Objetivo
Construir um monorepo com:
- **Backend**: API RESTful em Laravel, base de dados Postgres, lógica de negócio.
- **Backoffice**: Interface administrativa (admin) para CRUD dos dados usando Filament (SPA, sem Blade/server-side rendering).
- **Frontend**: App Unity que comunica com o backend via API.

---

## 1. Planeamento Inicial
- [x] Levantar requisitos dos dados (analisar todos os .asset/.json de exemplo)
- [x] Definir entidades/tabelas e relações (modelagem do domínio)
- [x] Definir stack: Laravel + Filament (tudo no mesmo projeto, na pasta do Unity)
- [x] Definir estratégia de autenticação: Bearer Token fixo (sem login, token hardcoded nas apps)
- [x] Definir permissões básicas (acesso apenas com token válido)
- [x] Definir endpoints necessários para integração com Unity e backoffice

### Decisões tomadas
- Não haverá tabela de users nem tracking de resultados para já (resultados só no ecrã, não guardados).
- Separar case_details dos cases, tal como no fake backend.
- Estrutura modular, fácil de expandir.
- Laravel e Filament instalados com sucesso na pasta backend-laravel.
- Próximos passos: configurar .env, base de dados, gitignore, testar servidor e painel admin.

---

## 2. Setup do Monorepo
- [x] Criar pasta `backend-laravel/` dentro do projeto Unity
- [x] Instalar Laravel (API + Filament no mesmo projeto)
- [x] Configurar ambiente (.env, chaves, debug, conexão Postgres)
- [x] Setup de versionamento (Git, .gitignore, pre-commit hooks)

---

## 3. Modelagem de Dados
- [x] Mapear todos os .asset/.json para tabelas/entidades
- [x] Criar migrations para cada entidade
- [x] Validar integridade referencial (foreign keys, constraints)
- [x] Executar migrations com sucesso (dependências circulares resolvidas)
- [x] Criar seeders para dados de exemplo (importar dos .asset/.json)
- [x] Seeders completos e prontos, com todos os dados reais do fake backend
- [x] Criar models Eloquent com relações

### Notas
- Todos os seeders estão preenchidos com dados reais e prontos para popular a base de dados.
- Models Eloquent criados para todas as entidades principais, com relações.

#### Multilíngua (tabelas de traduções)
- Conteúdos traduzíveis foram movidos das tabelas base para tabelas `*_translations` com fallback para EN:
  - `cases`: `title_practice`, `title_exam`, `description`, `patient_prompt`, `condition_name`.
  - `clinical_scenes`: `name`, `description`.
  - `evaluation_criteria`: `name`, `description`.
  - `patients`: `description`.
  - `diseases`: `name`, `description`.
- Seeders atualizados para inserir pelo menos EN nas `*_translations`.
- Models usam `App\Models\Traits\HasTranslations` para resolver `requested -> base(pt) -> fallback(en)`.

---

## 4. API RESTful
- [x] Criar rotas API versionadas (`/api/v1/...`)
- [x] Implementar controladores para cada entidade
- [x] Implementar requests de validação (FormRequest)
- [x] Implementar Resource/ResourceCollection para responses
- [x] Implementar autenticação por Bearer Token fixo (middleware customizado)
- [x] Proteger todos os endpoints com o middleware do token
- [x] Testar endpoints com Postman (GET já funcional)
- [x] Documentar API (Laravel Scribe, docs interativa com autenticação Bearer Token)

#### Notas Laravel 12+
- O registo de middlewares agora é feito diretamente no `bootstrap/app.php`.
- O carregamento das rotas é feito via `withRouting` no `bootstrap/app.php`.
- Debug de problemas de rotas e middleware resolvido para Laravel 12.
- Scribe instalado e configurado para documentação automática da API, disponível em `/docs`.
- Testes interativos de endpoints protegidos por Bearer Token já possíveis na interface Scribe.

#### Multilíngua na API (`?lang=` + eager loading)
- Endpoints de pesquisa/filtragem aceitam `?lang=` e devolvem campos traduzidos com fallback EN.
- Controllers utilizam `with('translations')` para evitar N+1 e Resources aplicam tradução (ex.: `TrainingTypeResource`, `CaseTypeResource`, `SpecialtyResource`, `ExamSetResource`, `CaseModelResource`, `EvaluationCriterionResource`, `ProfessionListResource`).
- Exemplos:
  - `GET /api/v1/training-types/by-profession?profession_id=&lang=`
  - `GET /api/v1/case-types/by-training-type?training_type_id=&lang=`
  - `GET /api/v1/specialties/by-case-type?case_type_id=&lang=`
  - `GET /api/v1/cases/by-specialty?specialty_id=&lang=`
  - `GET /api/v1/clinical-scenes?lang=`

---

## 5. Backoffice/Admin (Filament)
- [x] Instalar e configurar Filament (SPA, sem Blade)
- [x] Criar resources/forms CRUD para cada entidade
- [x] Implementar filtros, pesquisa, ordenação
- [x] Implementar upload de ficheiros/imagens se necessário
- [x] Testar flows de criação, edição, remoção, listagem
- [ ] Proteger acesso ao painel Filament com Bearer Token fixo *(ignorado para já, acesso livre ao painel admin)*

### Notas
- O painel Filament já está funcional, com custom views, navegação por tabs e UI moderna.
- O acesso ao painel admin está livre para já (sem autenticação extra), mas pode ser protegido no futuro se necessário.

#### Pacientes e relação com Casos
- Nova tabela `patients` com campos: `name`, `avatar_id` (chave única p/ integração), `sex`, `age`, `description`, `enabled`.
- Relação Patient <-> CaseModel via `patients.avatar_id` e `cases.patient_avatar_id`.
- Tabela de `PatientResource` mostra coluna `cases_count` (total de casos por paciente) e a relação está validada.
- Picker de paciente no wizard de casos: tabela interativa com busca/filtros, integrada de forma reativa ao prompt/descrição do caso.

#### Upload de ícones (privado) + preview
- Campo `FileUpload('icon')` grava ficheiros no disco privado `b2` em `cases/icons`.
- Previews no admin e consumo pela API usam `temporaryUrl()` com TTL de 2 horas.

---

## 6. Integração com Unity
- [x] Definir formato de comunicação (JSON, autenticação via Bearer Token)
- [x] Criar endpoints específicos para Unity (ex: fetch de dados, envio de resultados)
- [x] Documentar exemplos de requests/responses para equipa Unity
- [x] Implementar CORS
- [x] Testar integração Unity <-> API
- [x] Validar parsing correto dos campos `title` e `profession` no Unity

### Notas
- URLs de ícones servidas pela API são temporárias (privadas) quando em `b2` e expiram em ~2h. Ao voltar a pedir o case à API é gerada nova URL.

---

## 7. Testes e Qualidade
- [ ] Escrever testes unitários (models, lógica de negócio)
- [ ] Escrever testes de integração (API, flows principais)
- [ ] Configurar code coverage
- [ ] Validar performance dos endpoints

### Notas
- Os testes manuais dos flows principais já foram realizados (CRUD, integração Unity, etc.).
- Próximo passo: automatizar testes unitários e de integração.

---

## 8. Segurança e Boas Práticas
- [x] Validar e sanitizar todos os inputs (via FormRequest)
- [x] Proteger endpoints com Bearer Token fixo
- [ ] Proteger uploads (validação de ficheiros, storage seguro) *(não aplicável se não houver uploads)*
- [ ] Encriptar dados sensíveis se necessário *(não aplicável para já)*
- [x] Rever permissões de acesso ao painel admin *(acesso livre, mas código preparado para proteger se necessário)*

### Infra de storage
- Disco `b2` (Backblaze B2) configurado via driver S3 (`league/flysystem-aws-s3-v3`) com `visibility: private` e `use_path_style_endpoint: true`.
- Uploads Livewire configurados para temporário local; gravação final para `b2` realizada server-side, evitando CORS no browser.

---

## 9. Deploy e Manutenção
- [ ] Preparar scripts de deploy (artisan, composer, etc)
- [ ] Configurar staging/produção
- [ ] Configurar monitorização/logs (Sentry, Bugsnag, etc)
- [ ] Documentar procedimentos de manutenção

---

## 10. Documentação
- [x] Documentar arquitetura do monorepo *(resumido no próprio .md, pode ser expandido)*
- [ ] Documentar modelo de dados (ERD)
- [ ] Documentar endpoints da API *(Scribe já gera docs interativas, mas pode ser expandido)*
- [x] Documentar flows do backoffice
- [x] Documentar integração Unity
- [ ] Checklist de onboarding para novos devs

---

## Progresso recente
- Debug e adaptação para Laravel 12 (middleware e rotas no bootstrap/app.php)
- Testes de GET na API funcionais via Postman
- Estrutura pronta para avançar para flows de POST/PUT/DELETE, integração com Filament e Unity
- Scribe instalado, documentação da API gerada e autenticação Bearer Token disponível para testes interativos em `/docs`.
- **Integração Unity <-> Backend (GET de detalhes de caso clínico) 100% funcional, parsing validado, pipeline JSON pronta para produção.**
- **CRUD de Cases e UI do painel admin (Filament) totalmente funcional, com navegação moderna e visual melhorado.**

- Multilíngua completo nas entidades traduzíveis, com fallback EN e tabelas `*_translations`; API aceita `?lang=` e usa eager loading de traduções.
- Nova entidade `patients` e fluxo de seleção moderno no wizard; relação Patient <-> CaseModel via `avatar_id`/`patient_avatar_id`; coluna `cases_count` na tabela de pacientes.
- Upload de ícones para Backblaze B2 (privado) com `temporaryUrl()` (TTL ~2h) para preview no admin e consumo pelo Unity; fluxo do wizard com persistência de `icon_path` entre passos.
- Melhorias de UX no Filament: view de detalhes com relações navegáveis, critérios agrupados por tipo com percentagens, sliders e descrições com truncagem/tooltip.

---

## Resumo rápido — Feito / Por fazer

### Feito
- CRUD para todas as tabelas principais no Filament (filtros, pesquisa, ordenação).
- API REST v1 com Bearer Token e CORS.
- Documentação via Scribe em `/docs` (com auth de token).
- Multilíngua: tabelas `*_translations` + API `?lang=` com fallback EN e eager loading.
- Pacientes: nova tabela `patients`, relação `avatar_id` ↔ `patient_avatar_id`, picker no wizard, `cases_count` na lista.
- Upload de ícones para Backblaze B2 (privado) + `temporaryUrl()` (TTL ~2h) para admin e API.
- Seeders reais completos e migrations executadas.
- Integração Unity validada (GET e parsing de campos críticos).
- Views de detalhe melhoradas (relações navegáveis, critérios agrupados e percentuais).
- Scripts utilitários de cache (`./clear-cache.sh`).

### Por fazer
- Testes automatizados (unitários e integração) e coverage.
- Scripts de deploy e ambientes de staging/produção.
- Proteger o painel Filament (se necessário) e reforços de segurança de upload.
- Documentação do ERD e expansão de docs de endpoints.
- Monitorização e logging em produção (Sentry/Bugsnag).
- Revisão e limpeza de logs temporários de debug (pós-estabilização).

---

## Próximos passos sugeridos
1. **Escrever testes automatizados** (unitários e de integração) para garantir robustez e facilitar manutenção.
2. **Melhorar documentação técnica**: ERD, endpoints detalhados, onboarding para novos devs.
3. **Preparar scripts de deploy** e ambiente de staging/produção para facilitar publicação e manutenção.
4. (Opcional) Expandir flows de uploads, permissões e segurança conforme necessidades futuras.

---

## Referências
- [Laravel Docs](https://laravel.com/docs)
- [Filament Admin](https://filamentphp.com/)
- [PostgreSQL](https://www.postgresql.org/)
- [Unity Web Requests](https://docs.unity3d.com/ScriptReference/Networking.UnityWebRequest.html)
- [Scribe Docs](https://scribe.knuckles.wtf/laravel/)
- Backblaze B2 S3 + Flysystem: `league/flysystem-aws-s3-v3`