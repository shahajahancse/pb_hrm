# Workspace Rules for Smart HRM

## 1. Always Auto-Open Modified Files in Antigravity IDE Editor Tabs
- Whenever you create, modify, or work on any file, you **MUST** automatically open all modified/created files in the user's active Antigravity IDE editor tabs at the exact modified line in a single command (putting the main modified file last so it stays focused and non-preview tabs are preserved).
- **CRITICAL**: Always include the `--verbose` flag and set `WaitMsBeforeAsync: 10000` when calling `antigravity-ide` so the CLI waits until `[main ...] Sent env to running instance. Terminating...` finishes before the shell session closes (without `--verbose`, `cli.js` detaches and the command runner kills the background process before it reaches the IDE):
  ```powershell
  $env:ELECTRON_RUN_AS_NODE = $null; antigravity-ide --verbose -r -g "<file1_path>:<line1>" "<main_file_path>:<line>" 2>&1
  ```
- Also create or update a user-facing Artifact (`UserFacing: true`) containing the complete `diff` (Before vs. After code) and a clear line-by-line explanation of what was changed and why.
- Provide direct clickable file links with exact line ranges (`file:///...#L...`) for every modified section.

## 2. Never Delete Temporary / Helper / Test Files
- If you create any temporary script, test file, SQL check script, or debug file during your work, **DO NOT delete or remove it** at the end of the task.
- Keep all such helper/scratch files intact, auto-open them in the IDE tab as well, and explicitly list and link them in your response so the user can inspect, learn from, and understand every step you performed.
