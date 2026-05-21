# ⚙️ Backend Rules (apiFinal)

This document governs the development of the Laravel backend API application.

## 🏗 Clean Architecture & DDD

- **Use Cases:** Responsible for orchestrating business logic and creating Domain Entities from DTOs.
- **Repositories:** Must ONLY receive Domain Entities for `create` or `update` methods, NOT DTOs.
- **Comments/Commits:** Technical inline comments and documentation must be written in English.

---

## 🔌 Request and Response API [Standard Protocol]

### Incoming Requests (Validation)
- **FormRequests:** Every writing request (`POST`, `PUT`, `PATCH`) **MUST** use a specific Laravel `FormRequest`.
- **Responsibility:** The `FormRequest` is solely responsible for validating data types, mandatory fields, and basic integrity rules before reaching the Controller.
- **DTO Transformation:** The Controller **MUST** extract validated data from the Request and transform it into a **DTO (Data Transfer Object)** before passing it to the UseCase.

### Outgoing Responses (Transformation)
- **JSON API Standard:** All responses must follow a consistent structure, wrapping the primary content in a `data` key.
- **Single Entities (`JsonResource`):** Use `JsonResource` to transform a single Domain Entity or DTO into a JSON response. This ensures internal fields are hidden and the structure is predictable.
- **Collections/Lists (`ResourceCollection`):** Use `ResourceCollection` for listings. This ensures that pagination metadata (`current_page`, `total`, `last_page`, etc.) is automatically included under the `meta` key.
- **Nomenclature:** API Payloads **MUST** use `snake_case` for consistency with Database and Backend conventions.

### Data Flow Architecture
```
Request (FormRequest) 
   └── Controller 
          └── DTO 
               └── UseCase 
                      └── Entity 
                           └── Repository 
                                  └── Entity 
                                       └── UseCase 
                                              └── JsonResource / ResourceCollection 
                                                     └── JSON Response (snake_case)
```

### Error Handling
- **Structure:** In case of failure (422, 401, 403, 500), the response must contain a `message` key (user-friendly description) and an optional `errors` key (object detailing validation failures or technical specifics).

---

## 🛡️ Mandatory Validations
Before finishing any task, the following tools MUST be executed:
- **Backend Components:** After creating or refactoring code in `apiFinal` (Domains, UseCases, Infrastructure), you MUST run `laravel-doctor`.
  - Commands: `./vendor/bin/larastan analyse` and `./vendor/bin/pint`.
  - Criterion: 0 errors in Larastan Level 5.

---

## 🛠 Skills & Workflows
- **Skill:** [laravel-doctor](file:///Users/danielmiranda/Develoment/Proyecto_DA/ERP-FINAL/.agents/skills/laravel-doctor/SKILL.md)
- **Skill:** [laravel-db-reset](file:///Users/danielmiranda/Develoment/Proyecto_DA/ERP-FINAL/.agents/skills/laravel-db-reset/SKILL.md)
