---
description: how to integrate Supabase into the BuyMore project
---

# Supabase Integration Workflow

This workflow describes how to transition from MySQL to Supabase for the BuyMore platform.

## 1. Prerequisites
- A Supabase account and project.
- Supabase Project URL and API Key.

## 2. Install Supabase PHP Client
Run the following command in the project root:
```bash
composer require supabase/supabase-php
```

## 3. Configure .env
Add the following variables to your `.env` file:
```text
SUPABASE_URL=your-project-url
SUPABASE_API_KEY=your-api-key
```

## 4. Update Database Configuration
Modify `config/database.php` to include a Supabase connection if you are using it as the primary database, OR update the Models to use the Supabase client for CRUD operations.

## 5. Migration to Supabase
You can use the Supabase Dashboard to create tables based on the `database/schema.sql` file provided in this project.

## 6. Using the Supabase MCP Server
If you have the Supabase MCP server configured in Antigravity, you can use natural language to:
- "Create a new table in Supabase called products with columns..."
- "List all products from the Supabase database."
- "Insert a sample product into Supabase."

To verify the MCP server is active, check the `mcp_config.json` in your Antigravity configuration directory.
