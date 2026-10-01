# Session Protocols & Memory Logging

## Start of Session / First Turn

- **Read Architecture & Project Status First:** If you are new to the session or workspace, you MUST read `docs/architecture/architecture.md` and `docs/project-status/project-status.md` before performing tasks.
- **Review Related Memory:** Per prompt, check `docs/memory/` for recent session summaries or relevant active logs (`MM-DD-YY-SEQUENCE.md`) to maintain continuous context.

## Per-Prompt Memory Logging (MANDATORY)

For EVERY standard coding/feature prompt in a session, create or append to an active uncompacted memory log:
- **Location:** `docs/memory/MM-DD-YY-SEQUENCE.md` (e.g., `docs/memory/08-29-26-1.md`).
- **Template:** Strictly follow the format defined in `docs/memory/TEMPLATE.md`.
- **Contents:**
  ```markdown
  ## Prompt [Number]: [Title]
  **Timestamp:** YYYY-MM-DD HH:MM:SS (UTC+X)
  ### Prompt Goals
  ### Key Decisions & Rationale
  ### Files Created / Modified / Deleted
  ```
- **Exclusion Rule:** Do NOT log prompts that are purely informational questions, explanations, design discussions, clarifications, agent workflow executions, or operational slash commands (e.g., `/git-push`, `/end-session`) into the memory log. Memory logging is strictly reserved for actionable prompts involving code changes, feature implementations, bug fixes, refactoring, and architectural decisions.

## Session Compaction (/end-session)

When the user runs `/end-session` (or triggers `.agents/workflows/end-session.md`):
- Synthesize and consolidate the active `MM-DD-YY-SEQUENCE.md` log.
- Create a permanent titled summary: `docs/memory/MM-DD-YY-SEQUENCE-TITLE.md` (e.g., `docs/memory/08-29-26-1-workspace-and-architecture-init.md`).
- Clean up the raw sequence log.
