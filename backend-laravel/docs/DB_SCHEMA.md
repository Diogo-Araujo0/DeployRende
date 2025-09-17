# Database Schema Documentation

This document summarizes the database schema as defined in `database/migrations/` for the Laravel backend. It lists all tables, columns, types, constraints, and relationships, and includes a Mermaid ER diagram.

- Project path: `backend-laravel/`
- Migrations path: `backend-laravel/database/migrations/`

---

## Legend
- PK: Primary Key
- FK: Foreign Key
- UQ: Unique
- IDX: Indexed
- NN: Not Nullable (default)
- NULL: Nullable
- DEF: Default value

---

## Core Domain Tables

### professions
- PK: `id` (bigint)
- `enabled` boolean DEF true
- `icon` string NULL

Relationships:
- 1:N with `training_types` (training_types.profession_id)
- 1:N with `exam_sets` (exam_sets.profession_id)
- 1:N with `cases` (cases.profession_id)

---

### training_types
- PK: `id` (bigint)
- FK: `profession_id` -> `professions.id`
- `type` string DEF 'practice'
- `enabled` boolean DEF true
- `icon` string NULL

Relationships:
- N:1 `professions`
- 1:N `case_types` (case_types.training_type_id)
- 1:N `cases` (cases.training_type_id)

---

### case_types
- PK: `id` (bigint)
- FK: `training_type_id` -> `training_types.id`
- `supports_guided` boolean DEF false
- `enabled` boolean DEF true
- `icon` string NULL

Relationships:
- N:1 `training_types`
- 1:N `specialties` (specialties.case_type_id)
- 1:N `cases` (cases.case_type_id)

---

### specialties
- PK: `id` (bigint)
- FK: `case_type_id` -> `case_types.id`
- `enabled` boolean DEF true
- `icon` string NULL

Relationships:
- N:1 `case_types`
- 1:N `cases` (cases.specialty_id)
- 1:N `diseases` (diseases.specialty_id)

---

### exam_sets
- PK: `id` (bigint)
- FK: `profession_id` -> `professions.id`
- `case_count` integer NULL
- `duration_minutes` integer NULL
- `case_types` json NULL (list of applicable case types)
- `system_generated` json NULL (metadata)

Relationships:
- N:1 `professions`

---

### cases
- PK: `id` (bigint)
- FK: `profession_id` -> `professions.id`
- FK: `training_type_id` -> `training_types.id`
- FK: `case_type_id` -> `case_types.id`
- FK: `specialty_id` -> `specialties.id`
- `duration_minutes` integer NN
- `preparation_minutes` integer NN
- `supports_guided` boolean DEF false
- `enabled` boolean DEF true
- `icon` string NULL (path)
- `patient_avatar_id` string NULL (external ref to `patients.avatar_id`, no FK)
- `clinical_scene_id` string NULL (external ref to `clinical_scenes.scene_id`, no FK)
- `settings` json NULL (key-value settings, e.g. timers)
- `content_weight` unsignedTinyInteger NN
- `communication_weight` unsignedTinyInteger NN

Relationships:
- N:1 `professions`, `training_types`, `case_types`, `specialties`
- N:1 pseudo to `patients` via `patient_avatar_id` (no FK)
- N:1 pseudo to `clinical_scenes` via `clinical_scene_id` (no FK)
- N:M with `evaluation_criteria` via `case_evaluation_criteria`
- 1:N with `case_evaluation_criteria`

Notes:
- No timestamps defined in migration.

---

### patients
- PK: `id` (bigint)
- `name` string NN
- `avatar_id` string UQ NN (external avatar identifier)
- `gender` string NN
- `age` integer NN
- `enabled` boolean DEF true
- `created_at`/`updated_at` timestamps

Relationships:
- Referenced indirectly by `cases.patient_avatar_id` (string, not FK)

---

### clinical_scenes
- PK: `id` (bigint)
- `scene_id` string UQ NN
- `enabled` boolean DEF true
- `created_at`/`updated_at` timestamps

Relationships:
- Referenced indirectly by `cases.clinical_scene_id` (string, not FK)

---

### diseases
- PK: `id` (bigint)
- `enabled` boolean DEF true
- FK: `specialty_id` -> `specialties.id`
- `heart_auscultation` json NULL
- `lung_auscultation` json NULL
- `eye_exam` json NULL
- `created_at`/`updated_at` timestamps

Relationships:
- N:1 `specialties`

---

### evaluation_criteria
- PK: `id` (bigint)
- `type` enum('content','communication') NN
- `created_at`/`updated_at` timestamps

Relationships:
- N:M with `cases` via `case_evaluation_criteria`
- 1:N with `case_criteria_guided_questions` (through the pivot id)

---

### case_evaluation_criteria
- PK: `id` (bigint)
- FK: `case_id` -> `cases.id` ON DELETE CASCADE
- FK: `evaluation_criterion_id` -> `evaluation_criteria.id` ON DELETE CASCADE
- `weight` float DEF 50
- UQ: (`case_id`, `evaluation_criterion_id`) name: `case_evaluation_unique`
- `created_at`/`updated_at` timestamps

Relationships:
- N:1 `cases`
- N:1 `evaluation_criteria`
- 1:N `case_criteria_guided_questions`

---

### case_criteria_guided_questions
- PK: `id` (bigint)
- FK: `case_evaluation_criteria_id` -> `case_evaluation_criteria.id` ON DELETE CASCADE
- `display_order` unsignedSmallInteger DEF 0
- `created_at`/`updated_at` timestamps

Relationships:
- N:1 `case_evaluation_criteria`

---

## Laravel System Tables

---

## Translation Tables

### profession_translations
- PK: `id` (bigint)
- FK: `profession_id` -> `professions.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`profession_id`, `locale`)

### training_type_translations
- PK: `id` (bigint)
- FK: `training_type_id` -> `training_types.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`training_type_id`, `locale`)

### case_type_translations
- PK: `id` (bigint)
- FK: `case_type_id` -> `case_types.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`case_type_id`, `locale`)

### specialty_translations
- PK: `id` (bigint)
- FK: `specialty_id` -> `specialties.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`specialty_id`, `locale`)

### exam_set_translations
- PK: `id` (bigint)
- FK: `exam_set_id` -> `exam_sets.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`exam_set_id`, `locale`)

### disease_translations
- PK: `id` (bigint)
- FK: `disease_id` -> `diseases.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `description` text NULL
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`disease_id`, `locale`)

### patient_translations
- PK: `id` (bigint)
- FK: `patient_id` -> `patients.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `description` text NULL
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`patient_id`, `locale`)

### evaluation_criterion_translations
- PK: `id` (bigint)
- FK: `evaluation_criterion_id` -> `evaluation_criteria.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `name` string NN
- `description` text NULL
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`evaluation_criterion_id`, `locale`) name: `evaluation_criterion_locale_unique`

### case_translations
- PK: `id` (bigint)
- FK: `case_id` -> `cases.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `title_practice` string NN
- `title_exam` string NN
- `description` text NULL
- `patient_prompt` text NULL
- `condition_name` string NULL
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`case_id`, `locale`)

### case_criteria_guided_question_translations
- PK: `id` (bigint)
- FK: `case_criteria_guided_question_id` -> `case_criteria_guided_questions.id` ON DELETE CASCADE
- `locale` string(10) IDX
- `question_text` text NN
- `auto_generated` boolean DEF false
- `created_at`/`updated_at` timestamps
- UQ: (`case_criteria_guided_question_id`, `locale`) name: `ccgq_locale_unique`

### users
- PK: `id` (bigint)
- `name` string NN
- `email` string UQ NN
- `email_verified_at` timestamp NULL
- `password` string NN
- `remember_token` string NULL
- `created_at`/`updated_at` timestamps

### password_reset_tokens
- PK: `email` string
- `token` string NN
- `created_at` timestamp NULL

### sessions
- PK: `id` string
- FK: `user_id` bigint NULL IDX
- `ip_address` string(45) NULL
- `user_agent` text NULL
- `payload` longText NN
- `last_activity` integer IDX

### cache
- PK: `key` string
- `value` mediumText NN
- `expiration` integer NN

### cache_locks
- PK: `key` string
- `owner` string NN
- `expiration` integer NN

### jobs
- PK: `id` bigint
- `queue` string IDX
- `payload` longText NN
- `attempts` unsignedTinyInteger NN
- `reserved_at` unsignedInteger NULL
- `available_at` unsignedInteger NN
- `created_at` unsignedInteger NN

### job_batches
- PK: `id` string
- `name` string NN
- `total_jobs` integer NN
- `pending_jobs` integer NN
- `failed_jobs` integer NN
- `failed_job_ids` longText NN
- `options` mediumText NULL
- `cancelled_at` integer NULL
- `created_at` integer NN
- `finished_at` integer NULL

### failed_jobs
- PK: `id` bigint
- `uuid` string UQ NN
- `connection` text NN
- `queue` text NN
- `payload` longText NN
- `exception` longText NN
- `failed_at` timestamp DEF current

---

## Relationships Overview
- professions 1:N training_types, exam_sets, cases; 1:N profession_translations
- training_types 1:N case_types, cases; N:1 professions; 1:N training_type_translations
- case_types 1:N specialties, cases; N:1 training_types; 1:N case_type_translations
- specialties 1:N cases, diseases; N:1 case_types; 1:N specialty_translations
- exam_sets N:1 professions; 1:N exam_set_translations
- cases N:1 professions, training_types, case_types, specialties; N:M evaluation_criteria; 1:N case_translations; pseudo N:1 patients/clinical_scenes via string identifiers
- evaluation_criteria N:M cases (through case_evaluation_criteria); 1:N case_criteria_guided_questions; 1:N evaluation_criterion_translations
- case_evaluation_criteria N:1 cases, N:1 evaluation_criteria; 1:N case_criteria_guided_questions
- case_criteria_guided_questions N:1 case_evaluation_criteria; 1:N case_criteria_guided_question_translations
- diseases N:1 specialties; 1:N disease_translations

---

---

## Notes & Assumptions
- Pseudo relations are documented where string identifiers are used instead of FKs (e.g., `cases.patient_avatar_id`).
- JSON columns store structured data; see code usage for schemas.
- We separated Laravel system tables from domain tables for clarity.

---

## How to Regenerate
If migrations change, this doc should be regenerated by scanning `database/migrations/` and updating columns and relationships accordingly.
