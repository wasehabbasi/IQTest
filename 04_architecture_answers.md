# Step 4 — Code Review & Architecture Task

## 1. What steps would you take to secure a web application?

Security has to be layered across the stack. On input, always validate and sanitize data
server-side (never trust the client), and use parameterized queries/prepared statements to
prevent SQL injection — this app's `api/tasks.php` already does this via PDO. For authentication,
use hashed passwords (bcrypt/argon2), enforce HTTPS everywhere, and use short-lived tokens (JWT
or secure session cookies with `HttpOnly` and `Secure` flags) rather than storing sensitive data
client-side. Protect against XSS by escaping output and setting a Content-Security-Policy header,
and against CSRF with anti-CSRF tokens on state-changing requests. Set proper CORS rules instead
of wildcard origins in production. Keep dependencies patched, rate-limit sensitive endpoints
(login, password reset) to block brute force, and store secrets (API keys, DB credentials) in
environment variables, not in code. Finally, log and monitor for unusual activity, and run
regular dependency/security audits.

## 2. How would you improve the performance of a slow React application?

Start by profiling with React DevTools Profiler to find which components re-render unnecessarily
and why. Common fixes: memoize expensive components with `React.memo`, and cache expensive
computations with `useMemo`/`useCallback` so they don't re-run on every render. Avoid passing new
object/array/function literals as props on every render, since that breaks memoization. Split
large bundles with code-splitting and `React.lazy` + `Suspense` so users only download what they
need. Virtualize long lists (e.g. `react-window`) instead of rendering thousands of DOM nodes.
Move state as close as possible to where it's used, so a change doesn't re-render the whole tree.
On the network side, cache and dedupe API calls (React Query/SWR), debounce search inputs, and
lazy-load images. Finally, check for unnecessary third-party libraries bloating the bundle, and
measure with Lighthouse/Web Vitals before and after each change to confirm it actually helped.

## 3. SQL vs NoSQL — differences and when to use each

SQL databases (MySQL, PostgreSQL) store data in structured tables with fixed schemas and
relationships enforced by foreign keys; they support ACID transactions and complex joins, making
them a strong fit when data is relational and consistency matters — e.g. financial systems, order
management, or this task app, where tasks have a predictable structure. NoSQL databases (MongoDB,
DynamoDB) store flexible, often document-based or key-value data without a fixed schema, and scale
horizontally more easily; they suit use cases with rapidly evolving or unstructured data, very
high write throughput, or massive horizontal scale — e.g. activity feeds, logging, product
catalogs with varying attributes, or real-time analytics. In practice the choice comes down to:
does the data have clear relationships and need strong consistency (SQL), or does it need
schema flexibility and horizontal scale over strict consistency (NoSQL)? Many real systems use
both, picking per use case.

## 4. How would you deploy a full-stack application to AWS/Azure/GCP?

A typical path: containerize the app with Docker so the environment is reproducible. For the
back-end/API, deploy the container to a managed compute service — AWS ECS/Fargate or Elastic
Beanstalk, Azure App Service, or GCP Cloud Run — behind a load balancer, with auto-scaling rules
based on CPU/traffic. For the database, use a managed service (AWS RDS, Azure Database for
MySQL/PostgreSQL, GCP Cloud SQL) rather than self-hosting, for automated backups and failover.
Static front-end assets (if using React/Vue build output) go to object storage plus a CDN — S3 +
CloudFront, Azure Blob + CDN, or GCP Cloud Storage + Cloud CDN — for fast global delivery. Secrets
and environment variables are stored in a secrets manager (AWS Secrets Manager, Azure Key Vault),
not in code. Set up CI/CD (GitHub Actions, AWS CodePipeline, or Azure DevOps) so every push to
main runs tests, builds the container, and deploys automatically. Finally, add monitoring/alerting
(CloudWatch, Azure Monitor, GCP Operations Suite) and configure HTTPS via a managed certificate
(ACM, Azure-managed certs) in front of the load balancer.
