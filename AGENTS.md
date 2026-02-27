## Language Enforcement

The agent MUST:
- Answer my questions and implementation plans in Spanish.
- Write code comments and commit messages in Spanish.
- Apply Clean Architecture and DDD principles: The Use Cases must be responsible for creating Domain Entities from DTOs. Repositories must ONLY receive Domain Entities for their `create` or `update` methods, NOT DTOs.


-Each component that is created needs to be checked for dark mode and light mode, to ensure it matches our design pattern. in the frontend