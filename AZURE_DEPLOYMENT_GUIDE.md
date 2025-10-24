# Deploying PHP Todo App to Azure - Complete Guide

## Overview
This guide will help you deploy your secure PHP/MySQL todo application to Microsoft Azure using:
- **Azure App Service** (for hosting the PHP application)
- **Azure Database for MySQL** (for the database)

## Prerequisites
- Active Azure subscription ([Create free account](https://azure.microsoft.com/free/))
- Azure CLI installed ([Download here](https://docs.microsoft.com/cli/azure/install-azure-cli))
- Git installed (for deployment)
- Your `init.sql` file ready

---

## Part 1: Prepare Your Local Environment

### Step 1: Install Azure CLI
1. Download and install Azure CLI from: https://aka.ms/installazurecliwindows
2. After installation, restart your PowerShell/Terminal
3. Verify installation:
   ```powershell
   az --version
   ```

### Step 2: Login to Azure
```powershell
az login
```
This will open a browser window for authentication.

### Step 3: Set Your Default Subscription (if you have multiple)
```powershell
# List all subscriptions
az account list --output table

# Set the subscription you want to use
az account set --subscription "YOUR_SUBSCRIPTION_ID"
```

---

## Part 2: Create Azure Resources

### Step 4: Create Resource Group
A resource group is a container for all your Azure resources.

```powershell
# Set variables (modify as needed)
$RESOURCE_GROUP = "todo-app-rg"
$LOCATION = "eastus"  # or westus, westeurope, etc.

# Create resource group
az group create --name $RESOURCE_GROUP --location $LOCATION
```

### Step 5: Create Azure Database for MySQL

#### Option A: MySQL Flexible Server (Recommended)
```powershell
# Set MySQL variables
$MYSQL_SERVER = "todo-mysql-server-$(Get-Random -Maximum 9999)"
$MYSQL_ADMIN = "todoadmin"
$MYSQL_PASSWORD = "SecureP@ssw0rd123!"  # Change this!
$DB_NAME = "todo_app"

# Create MySQL Flexible Server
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
```

**Important Notes:**
- The server name must be globally unique
- Keep your admin password secure
- `--public-access 0.0.0.0` allows connections from Azure services

#### Configure Firewall Rules
```powershell
# Allow Azure services
az mysql flexible-server firewall-rule create `
  --resource-group $RESOURCE_GROUP `
  --name $MYSQL_SERVER `
  --rule-name AllowAzureServices `
  --start-ip-address 0.0.0.0 `
  --end-ip-address 0.0.0.0

# Allow your current IP for database management (optional)
$MY_IP = (Invoke-WebRequest -Uri "https://api.ipify.org").Content
az mysql flexible-server firewall-rule create `
  --resource-group $RESOURCE_GROUP `
  --name $MYSQL_SERVER `
  --rule-name AllowMyIP `
  --start-ip-address $MY_IP `
  --end-ip-address $MY_IP
```

### Step 6: Import Your Database Schema

You have several options to import `init.sql`:

#### Option A: Using MySQL Workbench or Command Line Client
```powershell
# Install MySQL client if you don't have it
# Download from: https://dev.mysql.com/downloads/mysql/

# Connect and import
mysql -h $MYSQL_SERVER.mysql.database.azure.com -u $MYSQL_ADMIN -p$MYSQL_PASSWORD $DB_NAME < init.sql
```

#### Option B: Using Azure Cloud Shell
1. Go to https://portal.azure.com
2. Click the Cloud Shell icon (>_) in the top menu
3. Upload your `init.sql` file using the upload button
4. Run:
   ```bash
   mysql -h <your-server-name>.mysql.database.azure.com -u <admin-user> -p <database-name> < init.sql
   ```

#### Option C: Using Azure Portal Query Editor
1. Go to Azure Portal → Your MySQL Server → Databases → todo_app
2. Click "Query editor" (preview)
3. Copy and paste the contents of `init.sql`
4. Click "Run"

---

## Part 3: Create and Configure App Service

### Step 7: Create App Service Plan
```powershell
$APP_SERVICE_PLAN = "todo-app-plan"

az appservice plan create `
  --name $APP_SERVICE_PLAN `
  --resource-group $RESOURCE_GROUP `
  --location $LOCATION `
  --sku B1 `
  --is-linux
```

**Pricing Tiers:**
- `F1` - Free (limited, good for testing)
- `B1` - Basic (recommended minimum for production)
- `S1` - Standard (better performance)
- `P1V2` - Premium (high performance)

### Step 8: Create Web App
```powershell
$WEB_APP_NAME = "todo-app-$(Get-Random -Maximum 9999)"

az webapp create `
  --resource-group $RESOURCE_GROUP `
  --plan $APP_SERVICE_PLAN `
  --name $WEB_APP_NAME `
  --runtime "PHP:8.2"
```

### Step 9: Configure Application Settings
Set environment variables for database connection:

```powershell
az webapp config appsettings set `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --settings `
    DB_HOST="$MYSQL_SERVER.mysql.database.azure.com" `
    DB_NAME="$DB_NAME" `
    DB_USER="$MYSQL_ADMIN" `
    DB_PASS="$MYSQL_PASSWORD" `
    DB_SSL_ENABLED="true"
```

### Step 10: Enable HTTPS Only
```powershell
az webapp update `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --set httpsOnly=true
```

---

## Part 4: Deploy Your Application

### Step 11: Prepare Your Code

**IMPORTANT:** Update your `config.php` to use the Azure version:

You have two options:

#### Option A: Rename config.azure.php to config.php
```powershell
# Backup original config
Copy-Item config.php config.local.php

# Use Azure config
Copy-Item config.azure.php config.php
```

#### Option B: Update existing config.php
Add environment variable support to your existing `config.php` (see the `config.azure.php` file for reference).

### Step 12: Initialize Git Repository (if not already done)
```powershell
# Navigate to your project directory
cd d:\Installed\xampp\htdocs\todo-php-mysql-secure

# Initialize git (if not already a repo)
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit for Azure deployment"
```

### Step 13: Configure Deployment Credentials
```powershell
# Set deployment user credentials (do this once)
az webapp deployment user set `
  --user-name "deployuser" `
  --password "DeployP@ssw0rd123!"
```

### Step 14: Deploy Using Local Git

#### Get Git URL
```powershell
$GIT_URL = az webapp deployment source config-local-git `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --query url `
  --output tsv

Write-Host "Git URL: $GIT_URL"
```

#### Push to Azure
```powershell
# Add Azure as remote
git remote add azure $GIT_URL

# Push to Azure
git push azure master
```

You'll be prompted for the deployment credentials you set earlier.

---

## Part 5: Alternative Deployment Methods

### Method B: Deploy via ZIP File
```powershell
# Create ZIP file of your application
Compress-Archive -Path * -DestinationPath deploy.zip -Force

# Deploy ZIP
az webapp deployment source config-zip `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --src deploy.zip
```

### Method C: Deploy via FTP
1. Get FTP credentials:
   ```powershell
   az webapp deployment list-publishing-profiles `
     --resource-group $RESOURCE_GROUP `
     --name $WEB_APP_NAME `
     --query "[?publishMethod=='FTP'].{URL:publishUrl,Username:userName,Password:userPWD}" `
     --output table
   ```

2. Use FileZilla or any FTP client to upload files to `/site/wwwroot/`

### Method D: Deploy from GitHub (Recommended for CI/CD)
```powershell
# If your code is on GitHub
az webapp deployment source config `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --repo-url https://github.com/yourusername/your-repo `
  --branch main `
  --manual-integration
```

---

## Part 6: Post-Deployment Configuration

### Step 15: Configure PHP Settings
```powershell
# Enable PHP error logging
az webapp config set `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --php-version 8.2

# Set custom startup command (if needed)
az webapp config set `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --startup-file "index.php"
```

### Step 16: Enable Application Logging
```powershell
az webapp log config `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --application-logging filesystem `
  --level information
```

### Step 17: View Your Application
```powershell
# Get the URL
$APP_URL = "https://$WEB_APP_NAME.azurewebsites.net"
Write-Host "Your app is available at: $APP_URL"

# Open in browser
Start-Process $APP_URL
```

---

## Part 7: Monitoring and Troubleshooting

### View Live Logs
```powershell
az webapp log tail `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME
```

### View Application Logs via Portal
1. Go to Azure Portal
2. Navigate to your App Service
3. Select "Log stream" from the left menu
4. View real-time logs

### Common Issues and Solutions

#### Issue 1: Database Connection Fails
**Solution:** Check your connection settings
```powershell
# Verify app settings
az webapp config appsettings list `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --output table
```

#### Issue 2: SSL Certificate Errors
**Solution:** Ensure SSL is properly configured for MySQL:
- Set `DB_SSL_ENABLED="true"` in app settings
- Verify firewall rules allow App Service IP

#### Issue 3: 500 Internal Server Error
**Solution:** Check logs
```powershell
# Download logs
az webapp log download `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --log-file logs.zip

# Extract and check php_errors.log
```

#### Issue 4: Application Shows Old Version
**Solution:** Restart the app
```powershell
az webapp restart `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME
```

---

## Part 8: Security Best Practices

### Enable Managed Identity (Optional but Recommended)
```powershell
az webapp identity assign `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME
```

### Enable Application Insights (Monitoring)
```powershell
# Create Application Insights
az monitor app-insights component create `
  --app todo-app-insights `
  --location $LOCATION `
  --resource-group $RESOURCE_GROUP

# Get instrumentation key
$INSTRUMENTATION_KEY = az monitor app-insights component show `
  --app todo-app-insights `
  --resource-group $RESOURCE_GROUP `
  --query instrumentationKey `
  --output tsv

# Configure app to use it
az webapp config appsettings set `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --settings APPINSIGHTS_INSTRUMENTATIONKEY=$INSTRUMENTATION_KEY
```

### Configure Custom Domain (Optional)
```powershell
# Add custom domain
az webapp config hostname add `
  --resource-group $RESOURCE_GROUP `
  --webapp-name $WEB_APP_NAME `
  --hostname www.yourdomain.com

# Enable SSL
az webapp config ssl bind `
  --resource-group $RESOURCE_GROUP `
  --name $WEB_APP_NAME `
  --certificate-thumbprint <thumbprint> `
  --ssl-type SNI
```

---

## Part 9: Scaling and Performance

### Scale Up (Vertical Scaling)
```powershell
# Upgrade to a better tier
az appservice plan update `
  --resource-group $RESOURCE_GROUP `
  --name $APP_SERVICE_PLAN `
  --sku S1
```

### Scale Out (Horizontal Scaling)
```powershell
# Add more instances
az appservice plan update `
  --resource-group $RESOURCE_GROUP `
  --name $APP_SERVICE_PLAN `
  --number-of-workers 3
```

### Enable Auto-scaling
```powershell
az monitor autoscale create `
  --resource-group $RESOURCE_GROUP `
  --name autoscale-todo `
  --resource $WEB_APP_NAME `
  --resource-type Microsoft.Web/sites `
  --min-count 1 `
  --max-count 5 `
  --count 1
```

---

## Part 10: Backup and Disaster Recovery

### Configure Automated Backups
```powershell
# Requires Standard tier or higher
az webapp config backup create `
  --resource-group $RESOURCE_GROUP `
  --webapp-name $WEB_APP_NAME `
  --backup-name initial-backup
```

### Export Database
```powershell
# Regular database backups
mysqldump -h $MYSQL_SERVER.mysql.database.azure.com `
  -u $MYSQL_ADMIN `
  -p$MYSQL_PASSWORD `
  $DB_NAME > backup-$(Get-Date -Format 'yyyy-MM-dd').sql
```

---

## Part 11: Cost Optimization

### View Current Costs
```powershell
# Check costs in Azure Portal
az costmanagement query `
  --type Usage `
  --dataset-granularity Daily `
  --timeframe MonthToDate
```

### Free Tier Options
- **App Service:** F1 (Free tier available)
- **MySQL:** B1ms (Burstable, lowest cost)
- Use Azure Free Tier: https://azure.microsoft.com/free/

### Stop Resources When Not Needed
```powershell
# Stop web app (doesn't stop billing for app service plan)
az webapp stop --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME

# Stop MySQL server (stops billing)
az mysql flexible-server stop --resource-group $RESOURCE_GROUP --name $MYSQL_SERVER
```

---

## Part 12: Cleanup (When Done Testing)

### Delete All Resources
```powershell
# This will delete EVERYTHING in the resource group
az group delete --name $RESOURCE_GROUP --yes --no-wait
```

---

## Quick Reference Commands

### View Web App URL
```powershell
az webapp show --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME --query defaultHostName --output tsv
```

### Restart Web App
```powershell
az webapp restart --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

### View Connection String
```powershell
az mysql flexible-server show-connection-string --server-name $MYSQL_SERVER --database-name $DB_NAME --admin-user $MYSQL_ADMIN --admin-password $MYSQL_PASSWORD
```

### SSH into Container (for debugging)
```powershell
az webapp ssh --resource-group $RESOURCE_GROUP --name $WEB_APP_NAME
```

---

## Support and Resources

- **Azure Documentation:** https://docs.microsoft.com/azure/app-service/
- **PHP on Azure:** https://docs.microsoft.com/azure/app-service/quickstart-php
- **Azure MySQL:** https://docs.microsoft.com/azure/mysql/
- **Pricing Calculator:** https://azure.microsoft.com/pricing/calculator/
- **Azure Support:** https://azure.microsoft.com/support/

---

## Summary

You've successfully deployed your PHP/MySQL todo application to Azure! Here's what you created:

1. ✅ Azure Resource Group
2. ✅ Azure Database for MySQL (Flexible Server)
3. ✅ Azure App Service Plan
4. ✅ Azure Web App (PHP 8.2)
5. ✅ Configured environment variables
6. ✅ Enabled HTTPS
7. ✅ Deployed application code
8. ✅ Imported database schema

Your application is now live at: `https://<your-app-name>.azurewebsites.net`

---

## Next Steps

1. Test your application thoroughly
2. Set up custom domain (if needed)
3. Enable Application Insights for monitoring
4. Configure automated backups
5. Set up CI/CD pipeline for automated deployments
6. Review and optimize costs

Good luck with your deployment! 🚀
