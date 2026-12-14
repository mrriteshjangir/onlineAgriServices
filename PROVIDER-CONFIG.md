# Provider configuration

Configure SMTP_USERNAME, SMTP_PASSWORD and optionally SMTP_FROM_ADDRESS in the deployment process environment. Do not commit active provider keys or passwords. PHP reads process environment variables directly; a .env file is not loaded automatically.

Rotate previously committed credentials with their providers and update all consumers before revoking old keys. Provider account permissions and delivery/response behavior still require staging verification using replacement credentials.

Missing news credentials leave the optional news feed empty; missing SMTP credentials make the mail function return false. SMTP TLS certificate and hostname checks are enabled.

Database settings use DB_HOST, DB_USER, DB_PASSWORD and DB_NAME in the process environment. Client IP headers no longer select database credentials. Set GEOLOCATION_API_KEY for the optional geolocation integration. Rotate the previously committed database, mail and API credentials before deployment. CI checks the database connection against isolated MySQL, not the production schema or provider accounts.
