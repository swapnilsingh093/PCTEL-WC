# Project Guidelines

## Git Workflow

- **Auto-commit changes**: Whenever you complete code, migration, view, config, or documentation changes in this repository, automatically stage only the files you intentionally changed and create a `git commit` with a clear, concise message—even if the user did not explicitly ask to commit.
- **Do not auto-push**: Never run `git push` unless the user explicitly requests it.
- **Protect local environment files**: Do not stage or commit `.env` (which holds local database/SMTP overrides) or unrelated `package-lock.json` modifications unless the user explicitly instructs you to include them.
