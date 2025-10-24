# Deploy to Azure - Alternative Methods

## Method 1: Azure Portal (No CLI Required)

### Step 1: Create Resources via Portal

#### Create Resource Group
1. Go to https://portal.azure.com
2. Click "Resource groups" → "+ Create"
3. Select subscription and enter name: `todo-app-rg`
4. Choose region: `East US`
5. Click "Review + Create" → "Create"

#### Create MySQL Database
1. Search for "Azure Database for MySQL flexible servers"
2. Click "+ Create"
3. Fill in:
   - Resource group: `todo-app-rg`
   - Server name: `todo-mysql-[unique-number]`
   - Region: Same as resource group
   - Admin username: `todoadmin`
   - Password: `SecureP@ssw0rd123!`
   - Compute + storage: `Burstable, B1ms` (cheapest)
   - MySQL version: `8.0`
4. Click "Networking" tab:
   - Check "Allow public access from any Azure service"
   - Add your current IP address
5. Click "Review + Create" → "Create"
6. Wait for deployment (3-5 minutes)

#### Import Database
1. Click "Go to resource" after MySQL deployment
2. Click "Databases" → "+ Add"
3. Database name: `todo_app`
4. Click "Save"
5. Use one of these methods to import `init.sql`:
   - **Cloud Shell:** Upload file and run `mysql` command
   - **MySQL Workbench:** Connect using server details
   - **phpMyAdmin alternative:** Use Azure Data Studio with MySQL extension

#### Create App Service
1. Search for "App Services" → "+ Create"
2. Fill in:
   - Resource group: `todo-app-rg`
   - Name: `todo-app-[unique-number]`
   - Publish: `Code`
   - Runtime stack: `PHP 8.2`
   - Operating System: `Linux`
   - Region: Same as resource group
3. App Service Plan:
   - Create new: `todo-app-plan`
   - SKU: `Basic B1` or `Free F1` for testing
4. Click "Review + Create" → "Create"

#### Configure App Settings
1. Go to your App Service → "Configuration"
2. Click "+ New application setting" for each:
   - Name: `DB_HOST`, Value: `todo-mysql-XXXX.mysql.database.azure.com`
   - Name: `DB_NAME`, Value: `todo_app`
   - Name: `DB_USER`, Value: `todoadmin`
   - Name: `DB_PASS`, Value: `YourPassword`
   - Name: `DB_SSL_ENABLED`, Value: `true`
3. Click "Save" → "Continue"

#### Enable HTTPS
1. In App Service → "Configuration" → "General settings"
2. Set "HTTPS Only" to "On"
3. Click "Save"

### Step 2: Deploy Code

#### Option A: FTP Deployment
1. App Service → "Deployment Center"
2. Select "FTP" → Click "Dashboard"
3. Note FTP hostname and credentials
4. Use FileZilla to upload files to `/site/wwwroot/`
5. **Important:** Copy `config.azure.php` as `config.php`

#### Option B: ZIP Deploy
1. Compress your project folder to ZIP
2. Rename `config.azure.php` to `config.php` before zipping
3. Go to: `https://<your-app>.scm.azurewebsites.net/ZipDeployUI`
4. Drag and drop your ZIP file

#### Option C: VS Code Extension
1. Install "Azure App Service" extension in VS Code
2. Sign in to Azure
3. Right-click project folder → "Deploy to Web App"
4. Select your app service

---

## Method 2: Using GitHub Actions (CI/CD)

### Step 1: Push Code to GitHub
```powershell
cd d:\Installed\xampp\htdocs\todo-php-mysql-secure
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin main
```

### Step 2: Create GitHub Workflow

Create `.github/workflows/azure-deploy.yml`:

```yaml
name: Deploy to Azure App Service

on:
  push:
    branches: [ main ]
  workflow_dispatch:

env:
  AZURE_WEBAPP_NAME: your-app-name
  PHP_VERSION: '8.2'

jobs:
  build-and-deploy:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ env.PHP_VERSION }}
    
    - name: Prepare config
      run: |
        cp config.azure.php config.php
    
    - name: Deploy to Azure Web App
      uses: azure/webapps-deploy@v2
      with:
        app-name: ${{ env.AZURE_WEBAPP_NAME }}
        publish-profile: ${{ secrets.AZURE_WEBAPP_PUBLISH_PROFILE }}
```

### Step 3: Get Publish Profile
1. In Azure Portal → Your App Service
2. Click "Get publish profile" (top menu)
3. Download file

### Step 4: Add to GitHub Secrets
1. Go to GitHub repo → Settings → Secrets and variables → Actions
2. Click "New repository secret"
3. Name: `AZURE_WEBAPP_PUBLISH_PROFILE`
4. Value: Paste entire contents of publish profile file
5. Click "Add secret"

### Step 5: Trigger Deployment
- Push to main branch
- Or go to Actions tab → Run workflow manually

---

## Method 3: Using Docker Container

### Step 1: Create Dockerfile

Create `Dockerfile` in project root:

```dockerfile
FROM php:8.2-apache

# Install MySQL extension
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Use Azure config
RUN cp /var/www/html/config.azure.php /var/www/html/config.php

# Expose port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
```

### Step 2: Create .dockerignore

```
.git
.vscode
*.md
config.local.php
deploy.zip
```

### Step 3: Deploy to Azure Container Instances

```powershell
# Variables
$RESOURCE_GROUP = "todo-app-rg"
$LOCATION = "eastus"
$ACR_NAME = "todoacr$(Get-Random -Maximum 9999)"
$IMAGE_NAME = "todo-app"
$CONTAINER_NAME = "todo-container"

# Create Azure Container Registry
az acr create `
  --resource-group $RESOURCE_GROUP `
  --name $ACR_NAME `
  --sku Basic `
  --admin-enabled true

# Build and push image
az acr build `
  --registry $ACR_NAME `
  --image ${IMAGE_NAME}:latest `
  --file Dockerfile `
  .

# Get ACR credentials
$ACR_PASSWORD = az acr credential show --name $ACR_NAME --query "passwords[0].value" -o tsv

# Create container instance
az container create `
  --resource-group $RESOURCE_GROUP `
  --name $CONTAINER_NAME `
  --image ${ACR_NAME}.azurecr.io/${IMAGE_NAME}:latest `
  --registry-username $ACR_NAME `
  --registry-password $ACR_PASSWORD `
  --dns-name-label "todo-app-$(Get-Random -Maximum 9999)" `
  --ports 80 `
  --environment-variables `
    DB_HOST="..." `
    DB_NAME="todo_app" `
    DB_USER="..." `
    DB_PASS="..."
```

---

## Method 4: Azure DevOps Pipelines

### Step 1: Create Azure DevOps Project
1. Go to https://dev.azure.com
2. Create new project
3. Push code to Azure Repos

### Step 2: Create Pipeline

Create `azure-pipelines.yml`:

```yaml
trigger:
- main

pool:
  vmImage: 'ubuntu-latest'

variables:
  webAppName: 'todo-app-name'

steps:
- task: UsePhpVersion@0
  inputs:
    versionSpec: '8.2'

- script: |
    cp config.azure.php config.php
  displayName: 'Prepare config'

- task: ArchiveFiles@2
  inputs:
    rootFolderOrFile: '$(System.DefaultWorkingDirectory)'
    includeRootFolder: false
    archiveType: 'zip'
    archiveFile: '$(Build.ArtifactStagingDirectory)/$(Build.BuildId).zip'

- task: AzureWebApp@1
  inputs:
    azureSubscription: 'YourServiceConnection'
    appName: '$(webAppName)'
    package: '$(Build.ArtifactStagingDirectory)/$(Build.BuildId).zip'
```

### Step 3: Configure Service Connection
1. Project Settings → Service connections
2. New service connection → Azure Resource Manager
3. Follow authentication steps

---

## Method 5: Using Azure CLI with Service Principal

For automated/CI deployments:

```powershell
# Create service principal
$SP = az ad sp create-for-rbac --name "todo-app-sp" --role contributor --scopes /subscriptions/YOUR_SUBSCRIPTION_ID | ConvertFrom-Json

# Use in CI/CD
az login --service-principal `
  --username $SP.appId `
  --password $SP.password `
  --tenant $SP.tenant

# Deploy
az webapp deployment source config-zip `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --src deploy.zip
```

---

## Method 6: Direct MySQL Import Options

### Using Azure Cloud Shell
1. Portal → Click Cloud Shell icon (>_)
2. Upload `init.sql`
3. Run:
```bash
mysql -h <server>.mysql.database.azure.com -u <user> -p <database> < init.sql
```

### Using MySQL Workbench
1. Download MySQL Workbench
2. New Connection:
   - Hostname: `server.mysql.database.azure.com`
   - Port: `3306`
   - Username: `username@servername`
   - Use SSL
3. Server → Data Import → Import from Self-Contained File
4. Select `init.sql` → Start Import

### Using phpMyAdmin Alternative
1. Install Azure Data Studio
2. Install MySQL extension
3. Connect to Azure MySQL server
4. Right-click database → New Query
5. Paste init.sql contents → Run

---

## Comparison of Methods

| Method | Difficulty | Best For | Time |
|--------|-----------|----------|------|
| Azure Portal | Easy | Beginners, One-time deploy | 15 min |
| Azure CLI | Medium | Developers, Automation | 10 min |
| GitHub Actions | Medium | CI/CD, Team projects | 20 min setup |
| Docker | Advanced | Containerized apps | 25 min |
| VS Code Extension | Easy | Quick deploys | 5 min |
| Azure DevOps | Advanced | Enterprise CI/CD | 30 min |

---

Choose the method that best fits your workflow and experience level!
