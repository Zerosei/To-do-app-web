## To-Do App

### Project goal
This To-Do App is a full-stack project designed to practice a real-world workflow with a separated frontend and backend: an Angular SPA for the UI and a Symfony REST API for the business logic. It mainly focuses on:
- JWT authentication and authorization to protect endpoints and routes.
- Task management (CRUD) with filters/search plus proper loading/error handling in the UI.
- Clear separation of concerns: UI (Angular) ↔ API (Symfony) ↔ persistence (PostgreSQL).
- A solid base to add product-like features (roles, admin panel, notifications, etc.).

### Tech stack

**Frontend**
- Angular (SPA, standalone components, routing, guards, interceptors, reactive forms)
- Tailwind CSS (utility-first styling, responsive design, consistent focus/hover states)
- RxJS / Signals (state management, streams, component communication)

**Backend**
- Symfony (REST API)
- LexikJWTAuthenticationBundle (login + JWT token issuance/validation)
- Symfony Mailer + Twig (email notifications: welcome and password reset)

**Database**
- PostgreSQL (user and task persistence)

**Infra / Dev**
- Docker Compose (reproducible environment: Angular + Symfony + Postgres)
- Angular dev proxy (avoid CORS by using `/api` as base URL)

### Main features
- User registration and JWT login.
- Token persistence in the browser and session restore on reload.
- Authentication and role-based guards (`ROLE_USER` / `ROLE_ADMIN`).
- Task management:
- Listing from the API
- Create and update
- Status changes
- Filters and search
- Loading and error states in the UI
- Toast notifications for action feedback.
- Basic admin panel (role-restricted access).

### How to run
- Start the environment using Docker Compose (Angular + Symfony + PostgreSQL).
- Open the SPA at `http://localhost:4200`.
- The API runs at `http://localhost:8000` (consumed from Angular via `/api` using the proxy).

### Next steps (improvement ideas)

**Tasks**
- Full task editing (not only status).
- Pagination / infinite scroll.
- Sorting by due date / creation date.
- Advanced filters (real date ranges, tags, priorities).

**Emails and notifications**
- Email templates aligned with the app theme (logo, colors).
- Async sending with queues (Messenger) + retries.
- In-app notifications (in addition to email).

**Quality and testing**
- Unit tests for store/guards/interceptor.
- Integration tests for main endpoints.
- Lint/format (ESLint/Prettier) and pre-commit hooks.

### Author
Fernando Sánchez — GitHub: @Zerosei
