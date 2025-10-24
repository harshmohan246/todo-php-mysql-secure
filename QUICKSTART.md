# Quick Start - Deploy to Azure in 10 Minutes

This is a rapid deployment guide for experienced users. For detailed explanations, see `AZURE_DEPLOYMENT_GUIDE.md`.

## Prerequisites
- Azure account with active subscription
- Azure CLI installed

## Step 1: Login and Setup (2 minutes)

```powershell
# Login to Azure
az login

# Set variables (CUSTOMIZE THESE!)
$RESOURCE_GROUP = "todo-app-rg"
$LOCATION = "eastus"
$MYSQL_SERVER = "todo-mysql-$(Get-Random -Maximum 9999)"
$MYSQL_ADMIN = "todoadmin"
$MYSQL_PASSWORD = "SecureP@ssw0rd123!"  # CHANGE THIS!
$DB_NAME = "todo_app"
$APP_SERVICE_PLAN = "todo-app-plan"
$WEB_APP_NAME = "todo-app-$(Get-Random -Maximum 9999)"

# Create resource group
az group create --name $RESOURCE_GROUP --location $LOCATION
```

## Step 2: Create MySQL Database (3 minutes)

```powershell
# Create MySQL server
az mysql flexible-server create `
  --resource-group $RESOURCE_GROUP `
  --name $MYSQL_SERVER `
  --location $LOCATION `
  --admin-user $MYSQL_ADMIN `
  --admin-password $MYSQL_PASSWORD `
  --sku-name Standard_B1ms `
  --tier Burstable `
  --storage-size 20 `
  --version 8.0 `
  --public-access 0.0.0.0 `
  --yes

# Create database
az mysql flexible-server db create `
  --resource-group $RESOURCE_GROUP `
  --server-name $MYSQL_SERVER `
  --database-name $DB_NAME

# Allow Azure services
az mysql flexible-server firewall-rule create `
  --resource-group $RESOURCE_GROUP `
  --name $MYSQL_SERVER `
  --rule-name AllowAzureServices `
  --start-ip-address 0.0.0.0 `
  --end-ip-address 0.0.0.0

# Import database schema
mysql -h $MYSQL_SERVER.mysql.database.azure.com -u $MYSQL_ADMIN -p$MYSQL_PASSWORD $DB_NAME < init.sql
```

## Step 3: Create App Service (2 minutes)

```powershell
# Create App Service Plan
az appservice plan create `
  --name $APP_SERVICE_PLAN `
  --resource-group $RESOURCE_GROUP `
  --location $LOCATION `
  --sku B1 `
  --is-linux

# Create Web App
az webapp create `
  --resource-group $RESOURCE_GROUP `
  --plan $APP_SERVICE_PLAN `
  --name $WEB_APP_NAME `
  --runtime "PHP:8.2"

# Configure app settings
az webapp config appsettings set `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --settings `
    DB_HOST="$MYSQL_SERVER.mysql.database.azure.com" `
    DB_NAME="$DB_NAME" `
    DB_USER="$MYSQL_ADMIN" `
    DB_PASS="$MYSQL_PASSWORD" `
    DB_SSL_ENABLED="true"

# Enable HTTPS only
az webapp update `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --set httpsOnly=true
```

## Step 4: Deploy Application (3 minutes)

```powershell
# Navigate to project directory
cd d:\Installed\xampp\htdocs\todo-php-mysql-secure

# Prepare config file
Copy-Item config.php config.local.php
Copy-Item config.azure.php config.php

# Initialize git (if needed)
git init
git add .
git commit -m "Deploy to Azure"

# Deploy using ZIP
Compress-Archive -Path * -DestinationPath deploy.zip -Force

az webapp deployment source config-zip `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --src deploy.zip

# Restart app
az webapp restart --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

## Step 5: Access Your App

```powershell
# Get URL
$APP_URL = "https://$WEB_APP_NAME.azurewebsites.net"
Write-Host "Application URL: $APP_URL"
Start-Process $APP_URL
```

## Verify Deployment

- Login with demo account: `demo@example.com` / `demopass`
- Create new tasks
- Check HTTPS is working
- Review logs if needed:

```powershell
az webapp log tail --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

## Cleanup (When Done)

```powershell
az group delete --name $RESOURCE_GROUP --yes --no-wait
```

---

## Troubleshooting

**Database connection fails:**
```powershell
# Check settings
az webapp config appsettings list --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME --output table
```

**Application errors:**
```powershell
# View logs
az webapp log tail --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

**Need to redeploy:**
```powershell
# Update code and redeploy
Compress-Archive -Path * -DestinationPath deploy.zip -Force
az webapp deployment source config-zip --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME --src deploy.zip
az webapp restart --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

---

For complete documentation, see `AZURE_DEPLOYMENT_GUIDE.md`
