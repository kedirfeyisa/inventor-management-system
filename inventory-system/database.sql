-- Create Database
CREATE DATABASE IF NOT EXISTS inventory_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE inventory_system;

-- Note: After creating the database, run the following Laravel commands:
-- php artisan migrate
-- php artisan db:seed (optional - for sample data)

-- This will automatically create all the required tables:
-- - categories
-- - products
-- - suppliers
-- - stock_movements
-- - migrations
-- - cache
-- - cache_locks
-- - jobs
-- - job_batches
-- - failed_jobs
-- - sessions
