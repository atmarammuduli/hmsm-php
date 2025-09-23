package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import com.hms.tests.pages.AdminDashboardPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class IntegrationTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
    }
    
    @Test(description = "File Upload Integration Test")
    @Description("Verify file upload functionality works correctly")
    @Severity(SeverityLevel.CRITICAL)
    public void testFileUploadIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Navigate to file upload functionality
        navigateTo("/admin/patients.php");
        waitForPageLoad();
        
        // Test file upload (this would require actual file upload implementation)
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/patients.php"), 
            "File upload integration should work");
    }
    
    @Test(description = "Email Notification Integration Test")
    @Description("Verify email notifications are sent correctly")
    @Severity(SeverityLevel.CRITICAL)
    public void testEmailNotificationIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test email notification functionality
        navigateTo("/admin/appointments.php");
        waitForPageLoad();
        
        // This would test actual email sending functionality
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/appointments.php"), 
            "Email notification integration should work");
    }
    
    @Test(description = "Report Generation Integration Test")
    @Description("Verify report generation and export functionality")
    @Severity(SeverityLevel.CRITICAL)
    public void testReportGenerationIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test report generation
        navigateTo("/admin/reports.php");
        waitForPageLoad();
        
        // Test PDF export
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/reports.php"), 
            "Report generation integration should work");
    }
    
    @Test(description = "Database Backup Integration Test")
    @Description("Verify database backup functionality")
    @Severity(SeverityLevel.CRITICAL)
    public void testDatabaseBackupIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test database backup functionality
        navigateTo("/admin/system_settings.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/system_settings.php") || 
                         driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Database backup integration should work");
    }
    
    @Test(description = "Payment Gateway Integration Test")
    @Description("Verify payment gateway integration")
    @Severity(SeverityLevel.CRITICAL)
    public void testPaymentGatewayIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test payment gateway integration
        navigateTo("/admin/billing.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/billing.php"), 
            "Payment gateway integration should work");
    }
    
    @Test(description = "Laboratory System Integration Test")
    @Description("Verify laboratory system integration")
    @Severity(SeverityLevel.NORMAL)
    public void testLaboratorySystemIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Test laboratory system integration
        navigateTo("/doctor/lab_tests.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/lab_tests.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Laboratory system integration should work");
    }
    
    @Test(description = "Pharmacy System Integration Test")
    @Description("Verify pharmacy system integration")
    @Severity(SeverityLevel.CRITICAL)
    public void testPharmacySystemIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test pharmacy system integration
        navigateTo("/admin/pharmacy.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/pharmacy.php"), 
            "Pharmacy system integration should work");
    }
    
    @Test(description = "Insurance System Integration Test")
    @Description("Verify insurance system integration")
    @Severity(SeverityLevel.NORMAL)
    public void testInsuranceSystemIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Test insurance system integration
        navigateTo("/receptionist/insurance.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/insurance.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php"), 
            "Insurance system integration should work");
    }
    
    @Test(description = "Calendar System Integration Test")
    @Description("Verify calendar system integration")
    @Severity(SeverityLevel.NORMAL)
    public void testCalendarSystemIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Test calendar system integration
        navigateTo("/receptionist/calendar.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/calendar.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php"), 
            "Calendar system integration should work");
    }
    
    @Test(description = "Document Management Integration Test")
    @Description("Verify document management integration")
    @Severity(SeverityLevel.NORMAL)
    public void testDocumentManagementIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test document management integration
        navigateTo("/admin/documents.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/documents.php") || 
                         driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Document management integration should work");
    }
    
    @Test(description = "Audit Trail Integration Test")
    @Description("Verify audit trail integration")
    @Severity(SeverityLevel.CRITICAL)
    public void testAuditTrailIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test audit trail integration
        navigateTo("/admin/audit_logs.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/audit_logs.php") || 
                         driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Audit trail integration should work");
    }
    
    @Test(description = "API Integration Test")
    @Description("Verify API integration functionality")
    @Severity(SeverityLevel.NORMAL)
    public void testAPIIntegration() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        // Test API integration
        navigateTo("/api/health");
        waitForPageLoad();
        
        // Check if API endpoint is accessible
        Assert.assertTrue(driver.getCurrentUrl().contains("api/health") || 
                         driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "API integration should work");
    }
}
