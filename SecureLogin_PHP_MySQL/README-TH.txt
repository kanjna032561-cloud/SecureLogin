SECURELOGIN PHP + MYSQL

1) InfinityFree > MySQL Databases: create database and copy host, database name, username.
2) Open phpMyAdmin for that database, Import database.sql.
3) Edit config.php and replace the four database settings with your actual values.
4) Upload all files and includes folder into htdocs/work1 (or your chosen directory).
5) Open /work1/ to see index.php. Ensure PHP and MySQL are enabled by hosting.
6) Register an account, then log in.

Security included: password_hash/password_verify, PDO prepared statements, CSRF tokens, session cookie flags, session ID regeneration, 5 failed attempts -> 5-minute lockout, POST-only logout.

Important: do not upload Node .env, node_modules, or an old database with real user data. This is a starter migration; test on hosting before using with real accounts. Set HTTPS on the domain if available.
