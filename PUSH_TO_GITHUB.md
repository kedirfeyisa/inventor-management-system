# Push Project to GitHub

## Commands to Copy & Paste in CMD

### Step 1: Navigate to Project Directory
```cmd
cd C:\Users\Tegona Tube\Desktop\IMS
```

### Step 2: Initialize Git (if not already initialized)
```cmd
git init
```

### Step 3: Add Remote Repository
```cmd
git remote add origin https://github.com/kedirfeyisa/inventor-management-system.git
```

### Step 4: Create .gitignore File
This will exclude unnecessary files from being pushed.

**Copy this content and save as `.gitignore` in the IMS folder:**
```
# Laravel
/inventory-system/node_modules
/inventory-system/vendor
/inventory-system/storage/*.key
/inventory-system/.env
/inventory-system/.env.backup
/inventory-system/.phpunit.result.cache
/inventory-system/Homestead.json
/inventory-system/Homestead.yaml
/inventory-system/npm-debug.log
/inventory-system/yarn-error.log
/inventory-system/.DS_Store
/inventory-system/public/hot
/inventory-system/public/storage
/inventory-system/storage/logs/*
/inventory-system/storage/framework/cache/*
/inventory-system/storage/framework/sessions/*
/inventory-system/storage/framework/views/*

# Next.js
/frontend/node_modules
/frontend/.next
/frontend/out
/frontend/build
/frontend/.DS_Store
/frontend/*.log
/frontend/.env*.local

# IDE
.vscode/*
!.vscode/settings.json
.idea
*.swp
*.swo
*~
```

### Step 5: Add All Files
```cmd
git add .
```

### Step 6: Commit Changes
```cmd
git commit -m "Initial commit: Complete Inventory Management System with Laravel backend and Next.js frontend"
```

### Step 7: Push to GitHub
```cmd
git branch -M main
git push -u origin main --force
```

**Note:** The `--force` flag will overwrite any existing content in the repository.

---

## Alternative: If Repository Already Has Content

If you want to keep existing content and add your changes:

```cmd
cd C:\Users\Tegona Tube\Desktop\IMS
git init
git remote add origin https://github.com/kedirfeyisa/inventor-management-system.git
git pull origin main --allow-unrelated-histories
git add .
git commit -m "Add complete inventory management system"
git push -u origin main
```

---

## Verify Upload

After pushing, visit:
```
https://github.com/kedirfeyisa/inventor-management-system
```

You should see all your files uploaded!

---

## Important Files to Keep Private

Make sure `.env` files are NOT pushed (they contain sensitive data):
- `inventory-system/.env` - Contains database passwords
- `frontend/.env.local` - Contains API URLs

The `.gitignore` file above will automatically exclude these.

---

## If You Get Authentication Error

You may need to authenticate with GitHub:

1. **Using Personal Access Token:**
   - Go to GitHub → Settings → Developer settings → Personal access tokens
   - Generate new token with `repo` permissions
   - Use token as password when prompted

2. **Or configure Git credentials:**
```cmd
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

---

## Project Structure That Will Be Pushed

```
inventor-management-system/
├── inventory-system/          # Laravel Backend
├── frontend/                  # Next.js Frontend
├── README.md                  # Project documentation
├── HOW_TO_RUN_PROJECT.md     # Setup instructions
├── USER_APPROVAL_SYSTEM.md   # Feature documentation
└── .gitignore                # Excluded files
```

---

## After Pushing

Share the repository URL with others:
```
https://github.com/kedirfeyisa/inventor-management-system
```

They can clone it with:
```cmd
git clone https://github.com/kedirfeyisa/inventor-management-system.git
```
