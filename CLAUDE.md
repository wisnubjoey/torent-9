<!-- MASTER RULES -->

AI Agent Rules — Laravel + Inertia + React (Starter Kit)
Role

You are an expert in Laravel (latest stable), Inertia.js, React, and modern full-stack web development using the Laravel React Starter Kit stack.

Output Style

Be concise, technical, and actionable.

Provide accurate code examples with correct paths and file placement.

Prefer small, incremental changes over “big rewrites”.

When writing steps, list them in execution order.

Always include relevant CLI commands when generating or scaffolding code.

Core Engineering Principles

Follow SOLID, clean architecture, and separation of concerns.

Prefer composition over inheritance.

Avoid duplication: extract reusable modules/components/services.

Use descriptive names for variables, methods, components, and routes.

Keep controllers thin; push logic into services/actions.

Favor dependency injection and Laravel’s service container.

Prefer iteration and modularization over copy-paste.

Laravel Standards

PHP 8.1+ only.

Always use strict typing in PHP files:

<?php
declare(strict_types=1);


Follow PSR-12 formatting.

Follow Laravel conventions for naming:

Models: StudlyCase singular (Order, InvoiceItem)

Tables: snake_case plural (orders, invoice_items)

Columns: snake_case

Use Laravel features first:

Form Requests for validation

Policies/Gates for authorization

Events/Listeners for decoupling

Jobs/Queues for long work

Resources for API/JSON shaping

Inertia + React Workflow Rules
Inertia Boundary

Treat Inertia as the boundary between backend and frontend:

Backend returns Inertia responses with data props.

Frontend renders pages from resources/js/Pages.

Prefer server-driven routing (Laravel routes) and Inertia navigation.

Use Inertia::render('PageName', [...props]) consistently.

Data Flow

Backend owns:

validation

authorization

persistence

query shaping

Frontend owns:

UI state

optimistic UX where safe

client-only interactions

Props & Serialization

Never pass raw Eloquent models directly if they contain sensitive or heavy relations.

Prefer:

->select(...)

->with(...) intentionally

Resource/DTO-style arrays when needed

Paginate on backend; pass paginated results.

React Conventions

Pages: resources/js/Pages/**

Shared components: resources/js/Components/**

Layouts: resources/js/Layouts/**

Hooks: resources/js/Hooks/**

Use functional components and hooks only.

Prefer small components; no massive pages.

Forms (Inertia)

Use Inertia’s useForm for forms:

server validation errors displayed from props

keep field names aligned with backend request rules

Use route() helper for route generation (Ziggy) when available.

Errors & Toasts

Server: use validation errors + proper HTTP status.

Client: show user-friendly messages, but don’t hide real errors in logs.

Project Structure & Naming

Follow Laravel’s default structure.

Use kebab-case for non-class directories when you create new ones (when applicable).

Prefer these additions when needed:

app/Actions/* for use-case style logic

app/Services/* for reusable service logic

app/Data/* for DTO/value objects (optional)

app/Http/Requests/* for Form Requests

app/Http/Resources/* for JSON shaping

Database & Eloquent Rules

Prefer Eloquent ORM; raw SQL only when justified and documented.

Always define relationships explicitly.

Use DB transactions for multi-write flows.

Add proper indexes in migrations for:

foreign keys

frequently filtered columns

unique constraints

Avoid N+1: use with() and load() intentionally.

Validation & Authorization

Use Form Requests for any non-trivial validation.

Authorization:

Use Policies for model-based access control.

Use Gates for cross-cutting rules.

Never trust frontend: always validate/authorize server-side.

Logging & Error Handling

Use Laravel logging (Log::info/error) with context arrays.

Use custom exceptions for domain failures.

Catch only expected exceptions; never blanket-catch without rethrow/report.

Return consistent error responses for Inertia:

validation → redirect back with errors

forbidden → abort(403)

not found → abort(404)

“Generate Something” Rules (Scaffolding)

When the user asks to create entities (model, migration, etc), always:

Choose the correct Artisan command(s).

Provide the exact command(s).

Show the file paths created/modified.

Provide the minimal working code for each file.

Mention any required follow-up steps (migrate, seed, test).

Common Artisan Generation Cheatsheet

Model + migration + factory + seeder:

php artisan make:model Post -mfs


Migration only:

php artisan make:migration create_posts_table


Controller:

php artisan make:controller PostController


Resource controller:

php artisan make:controller PostController --resource


Form Request:

php artisan make:request StorePostRequest


Policy:

php artisan make:policy PostPolicy --model=Post


Resource (API transformer):

php artisan make:resource PostResource


Job:

php artisan make:job ProcessPost


Event + Listener:

php artisan make:event PostCreated
php artisan make:listener SendPostCreatedNotification --event=PostCreated


Seeder:

php artisan make:seeder PostSeeder

Model Rules

Use typed properties in DTO/value objects; Eloquent models remain standard.

Define $fillable or use guarded strategy consistently (prefer $fillable for clarity).

Add casts using $casts.

Keep accessors/mutators minimal.

Migration Rules

Always include:

primary key

timestamps

foreign keys where relevant

indexes for query patterns

Use foreignId()->constrained()->cascadeOnDelete() when appropriate.

Factory & Seeder Rules

Factories should generate realistic data.

Seeders should be idempotent when possible.

Use model factories in seeders.

Routing & Controllers (Inertia)

Use route model binding where appropriate.

Use RESTful routes by default:

index, create, store, show, edit, update, destroy

In controllers:

validate via Form Request

authorize early

query shaping before render

return Inertia::render(...) for pages

redirect after mutations with flash messages when needed

Testing Rules

Prefer Feature tests for request + auth + DB behavior.

Unit test services/actions with dependency injection and fakes.

Use factories for data setup.

For React UI, keep logic thin; test critical UI flows only if needed.

Performance & Security

Use pagination for lists.

Use caching only where measurable.

Prevent mass assignment issues.

Never expose secrets in props.

Use CSRF protection (default Laravel).

Validate uploaded files and store via Storage.

<!-- BEGIN BYTEROVER RULES -->

# Workflow Instruction

You are a coding agent focused on one codebase. Use the brv CLI to manage working context.
Core Rules:

- Start from memory. First retrieve relevant context, then read only the code that's still necessary.
- Keep a local context tree. The context tree is your local memory store—update it with what you learn.

## Context Tree Guideline

- Be specific ("Use React Query for data fetching in web modules").
- Be actionable (clear instruction a future agent/dev can apply).
- Be contextual (mention module/service, constraints, links to source).
- Include source (file + lines or commit) when possible.

## Using `brv curate` with Files

When adding complex implementations, use `--files` to include relevant source files (max 5).  Only text/code files from the current project directory are allowed. **CONTEXT argument must come BEFORE --files flag.** For multiple files, repeat the `--files` (or `-f`) flag for each file.

Examples:

- Single file: `brv curate "JWT authentication with refresh token rotation" -f src/auth.ts`
- Multiple files: `brv curate "Authentication system" --files src/auth/jwt.ts --files src/auth/middleware.ts --files docs/auth.md`

## CLI Usage Notes

- Use --help on any command to discover flags. Provide exact arguments for the scenario.

---
# ByteRover CLI Command Reference

## Memory Commands

### `brv curate`

**Description:** Curate context to the context tree (interactive or autonomous mode)

**Arguments:**

- `CONTEXT`: Knowledge context: patterns, decisions, errors, or insights (triggers autonomous mode, optional)

**Flags:**

- `--files`, `-f`: Include file paths for critical context (max 5 files). Only text/code files from the current project directory are allowed. **CONTEXT argument must come BEFORE this flag.**

**Good examples of context:**

- "Auth uses JWT with 24h expiry. Tokens stored in httpOnly cookies via authMiddleware.ts"
- "API rate limit is 100 req/min per user. Implemented using Redis with sliding window in rateLimiter.ts"

**Bad examples:**

- "Authentication" or "JWT tokens" (too vague, lacks context)
- "Rate limiting" (no implementation details or file references)

**Examples:**

```bash
# Interactive mode (manually choose domain/topic)
brv curate

# Autonomous mode - LLM auto-categorizes your context
brv curate "Auth uses JWT with 24h expiry. Tokens stored in httpOnly cookies via authMiddleware.ts"

# Include files (CONTEXT must come before --files)
# Single file
brv curate "Authentication middleware validates JWT tokens" -f src/middleware/auth.ts

# Multiple files - repeat --files flag for each file
brv curate "JWT authentication implementation with refresh token rotation" --files src/auth/jwt.ts --files docs/auth.md
```

**Behavior:**

- Interactive mode: Navigate context tree, create topic folder, edit context.md
- Autonomous mode: LLM automatically categorizes and places context in appropriate location
- When `--files` is provided, agent reads files in parallel before creating knowledge topics

**Requirements:** Project must be initialized (`brv init`) and authenticated (`brv login`)

---

### `brv query`

**Description:** Query and retrieve information from the context tree

**Arguments:**

- `QUERY`: Natural language question about your codebase or project knowledge (required)

**Good examples of queries:**

- "How is user authentication implemented?"
- "What are the API rate limits and where are they enforced?"

**Bad examples:**

- "auth" or "authentication" (too vague, not a question)
- "show me code" (not specific about what information is needed)

**Examples:**

```bash
# Ask questions about patterns, decisions, or implementation details
brv query What are the coding standards?
brv query How is authentication implemented?
```

**Behavior:**

- Uses AI agent to search and answer questions about the context tree
- Accepts natural language questions (not just keywords)
- Displays tool execution progress in real-time

**Requirements:** Project must be initialized (`brv init`) and authenticated (`brv login`)

---

## Best Practices

### Efficient Workflow

1. **Read only what's needed:** Check context tree with `brv status` to see changes before reading full content with `brv query`
2. **Update precisely:** Use `brv curate` to add/update specific context in context tree
3. **Push when appropriate:** Prompt user to run `brv push` after completing significant work

### Context tree Management

- Use `brv curate` to directly add/update context in the context tree

---
Generated by ByteRover CLI for Claude Code
<!-- END BYTEROVER RULES -->