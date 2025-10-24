# Azure Deployment Checklist

## Pre-Deployment Checklist

### Azure Account Setup
- [ ] Azure account created and active
- [ ] Azure CLI installed and verified (`az --version`)
- [ ] Logged into Azure (`az login`)
- [ ] Correct subscription selected

### Local Environment
- [ ] Git installed and configured
- [ ] Project files backed up
- [ ] `init.sql` file ready
- [ ] Database connection details documented

---

## Azure Resource Creation Checklist

### Resource Group
- [ ] Resource group created
- [ ] Location/region selected
- [ ] Resource group name: `_____________________`

### MySQL Database
- [ ] MySQL Flexible Server created
- [ ] Server name (globally unique): `_____________________`
- [ ] Admin username: `_____________________`
- [ ] Admin password: `_____________________` (KEEP SECURE!)
- [ ] Database `todo_app` created
- [ ] Firewall rules configured (Azure services allowed)
- [ ] Firewall rule for your IP (optional, for management)
- [ ] `init.sql` imported successfully
- [ ] Demo user login tested (`demo@example.com` / `demopass`)

### App Service
- [ ] App Service Plan created
- [ ] Pricing tier selected: `_____________________`
- [ ] Web App created
- [ ] Web app name: `_____________________`
- [ ] PHP runtime version: 8.2
- [ ] HTTPS-only enabled

---

## Configuration Checklist

### Application Settings
- [ ] DB_HOST configured: `<server>.mysql.database.azure.com`
- [ ] DB_NAME set to: `todo_app`
- [ ] DB_USER configured
- [ ] DB_PASS configured
- [ ] DB_SSL_ENABLED set to: `true`

### Code Preparation
- [ ] `config.azure.php` renamed to `config.php` OR
- [ ] Existing `config.php` updated with environment variable support
- [ ] `web.config` file present in project root
- [ ] `.htaccess` file present (backup)
- [ ] Git repository initialized
- [ ] All files committed to Git

---

## Deployment Checklist

### Deployment Credentials
- [ ] Deployment user created
- [ ] Username: `_____________________`
- [ ] Password: `_____________________` (KEEP SECURE!)

### Code Deployment
Choose one method:
- [ ] **Method A:** Local Git deployment completed
- [ ] **Method B:** ZIP deployment completed
- [ ] **Method C:** FTP deployment completed
- [ ] **Method D:** GitHub deployment configured

### Deployment Verification
- [ ] Deployment completed without errors
- [ ] Application URL obtained: `_____________________`
- [ ] Web app accessible via browser
- [ ] Login page loads correctly
- [ ] Bootstrap styles loading
- [ ] Database connection working

---

## Post-Deployment Checklist

### Testing
- [ ] Demo user login works (`demo@example.com` / `demopass`)
- [ ] Can create new user account
- [ ] Can create new tasks
- [ ] Can mark tasks as done/undone
- [ ] Can delete tasks
- [ ] Logout works correctly
- [ ] HTTPS redirect working
- [ ] No console errors in browser

### Logging & Monitoring
- [ ] Application logging enabled
- [ ] Log stream accessible in Azure Portal
- [ ] PHP errors logging to `/home/LogFiles/php_errors.log`
- [ ] No critical errors in logs

### Security
- [ ] HTTPS enforced (http redirects to https)
- [ ] Security headers present (check browser developer tools)
- [ ] Session cookies set with `secure` and `httponly` flags
- [ ] CSRF protection working
- [ ] SQL injection protection (prepared statements) confirmed

### Optional Advanced Features
- [ ] Custom domain configured
- [ ] SSL certificate bound to custom domain
- [ ] Application Insights enabled
- [ ] Automated backups configured
- [ ] Auto-scaling configured
- [ ] Deployment slots created (for staging)

---

## Troubleshooting Checklist

If something doesn't work:

### Database Issues
- [ ] Verified MySQL server firewall allows Azure services (0.0.0.0)
- [ ] Checked DB_HOST format: `<server>.mysql.database.azure.com`
- [ ] Confirmed DB_USER and DB_PASS are correct
- [ ] SSL connection enabled (`DB_SSL_ENABLED=true`)
- [ ] Tested database connection from Azure Cloud Shell

### Application Issues
- [ ] Checked application logs (`az webapp log tail`)
- [ ] Downloaded and reviewed `/home/LogFiles/php_errors.log`
- [ ] Verified all files deployed correctly
- [ ] Restarted web app (`az webapp restart`)
- [ ] Checked PHP version compatibility (8.2)
- [ ] Verified `web.config` is in wwwroot

### Performance Issues
- [ ] Reviewed App Service Plan tier
- [ ] Checked database server tier
- [ ] Enabled Application Insights for detailed metrics
- [ ] Considered scaling up/out if needed

---

## Maintenance Checklist

### Regular Tasks
- [ ] Monitor application logs weekly
- [ ] Review cost analysis monthly
- [ ] Update PHP dependencies monthly
- [ ] Test disaster recovery procedures quarterly
- [ ] Review and rotate credentials quarterly
- [ ] Check for Azure platform updates monthly

### Backup Tasks
- [ ] Database backup configured and tested
- [ ] Application backup configured (Standard tier+)
- [ ] Backup restoration tested
- [ ] Backup retention policy defined

---

## Cost Management Checklist

- [ ] Reviewed Azure pricing calculator
- [ ] Set up cost alerts in Azure Portal
- [ ] Considered free tier options for development
- [ ] Scheduled to stop/deallocate resources when not in use
- [ ] Reviewed and optimized resource sizes

**Estimated Monthly Cost:**
- App Service (B1): ~$13-15/month
- MySQL Flexible Server (B1ms): ~$12-15/month
- **Total: ~$25-30/month**

(Free tier options available for testing)

---

## Emergency Contacts

- Azure Support: https://azure.microsoft.com/support/
- Account Owner: `_____________________`
- Technical Lead: `_____________________`
- Database Admin: `_____________________`

---

## Important URLs

- Azure Portal: https://portal.azure.com
- Application URL: `_____________________`
- MySQL Server: `_____________________`
- Resource Group: `_____________________`
- App Service: `_____________________`

---

## Notes
```
Date Deployed: _____________________
Deployed By: _____________________
Deployment Method: _____________________
Issues Encountered: 


Resolution:


```

---

**Deployment Status:** 
- [ ] Not Started
- [ ] In Progress
- [ ] Completed Successfully
- [ ] Completed with Issues (see notes)

---

## Sign-off

- [ ] Deployment verified by: _____________________ Date: _____
- [ ] Application tested by: _____________________ Date: _____
- [ ] Security review by: _____________________ Date: _____
- [ ] Go-live approved by: _____________________ Date: _____
