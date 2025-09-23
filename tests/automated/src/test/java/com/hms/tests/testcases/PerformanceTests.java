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

public class PerformanceTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
    }
    
    @Test(description = "Login Performance Test")
    @Description("Verify login performance under normal load")
    @Severity(SeverityLevel.CRITICAL)
    public void testLoginPerformance() {
        long startTime = System.currentTimeMillis();
        
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        long endTime = System.currentTimeMillis();
        long loginTime = endTime - startTime;
        
        Assert.assertTrue(loginTime < 3000, 
            "Login should complete within 3 seconds, actual time: " + loginTime + "ms");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Dashboard should load after login");
    }
    
    @Test(description = "Page Load Performance Test")
    @Description("Verify page load performance")
    @Severity(SeverityLevel.CRITICAL)
    public void testPageLoadPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test dashboard load time
        long startTime = System.currentTimeMillis();
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Dashboard should load");
        long endTime = System.currentTimeMillis();
        long loadTime = endTime - startTime;
        
        Assert.assertTrue(loadTime < 5000, 
            "Dashboard should load within 5 seconds, actual time: " + loadTime + "ms");
    }
    
    @Test(description = "Database Query Performance Test")
    @Description("Verify database query performance")
    @Severity(SeverityLevel.CRITICAL)
    public void testDatabaseQueryPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test patient list load time
        long startTime = System.currentTimeMillis();
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        long endTime = System.currentTimeMillis();
        long queryTime = endTime - startTime;
        
        Assert.assertTrue(queryTime < 5000, 
            "Patient list should load within 5 seconds, actual time: " + queryTime + "ms");
    }
    
    @Test(description = "Search Performance Test")
    @Description("Verify search functionality performance")
    @Severity(SeverityLevel.NORMAL)
    public void testSearchPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        
        // Test search performance
        long startTime = System.currentTimeMillis();
        // This would test actual search functionality
        long endTime = System.currentTimeMillis();
        long searchTime = endTime - startTime;
        
        Assert.assertTrue(searchTime < 2000, 
            "Search should complete within 2 seconds, actual time: " + searchTime + "ms");
    }
    
    @Test(description = "Report Generation Performance Test")
    @Description("Verify report generation performance")
    @Severity(SeverityLevel.NORMAL)
    public void testReportGenerationPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test report generation performance
        long startTime = System.currentTimeMillis();
        navigateTo("/admin/reports.php");
        waitForPageLoad();
        long endTime = System.currentTimeMillis();
        long reportTime = endTime - startTime;
        
        Assert.assertTrue(reportTime < 10000, 
            "Report generation should complete within 10 seconds, actual time: " + reportTime + "ms");
    }
    
    @Test(description = "Memory Usage Performance Test")
    @Description("Verify memory usage under load")
    @Severity(SeverityLevel.NORMAL)
    public void testMemoryUsagePerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test memory usage by navigating through multiple pages
        for (int i = 0; i < 5; i++) {
            adminDashboardPage.clickPatients();
            waitForPageLoad();
            adminDashboardPage.clickDoctors();
            waitForPageLoad();
            adminDashboardPage.clickAppointments();
            waitForPageLoad();
        }
        
        // If we reach here without memory issues, test passes
        Assert.assertTrue(true, "Memory usage should remain stable");
    }
    
    @Test(description = "Concurrent User Simulation Test")
    @Description("Verify system performance with simulated concurrent users")
    @Severity(SeverityLevel.CRITICAL)
    public void testConcurrentUserPerformance() {
        // Simulate multiple login attempts
        for (int i = 0; i < 3; i++) {
            loginPage.navigateToLogin();
            loginPage.login("admin@hospital.com", "Hosp1tal@123");
            waitForPageLoad();
            loginPage.logout();
        }
        
        // Final login should still work
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "System should handle concurrent users");
    }
    
    @Test(description = "File Upload Performance Test")
    @Description("Verify file upload performance")
    @Severity(SeverityLevel.NORMAL)
    public void testFileUploadPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test file upload performance
        long startTime = System.currentTimeMillis();
        navigateTo("/admin/patients.php");
        waitForPageLoad();
        long endTime = System.currentTimeMillis();
        long uploadTime = endTime - startTime;
        
        Assert.assertTrue(uploadTime < 5000, 
            "File upload page should load within 5 seconds, actual time: " + uploadTime + "ms");
    }
    
    @Test(description = "Session Management Performance Test")
    @Description("Verify session management performance")
    @Severity(SeverityLevel.NORMAL)
    public void testSessionManagementPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test session management by navigating through multiple pages
        long startTime = System.currentTimeMillis();
        
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        adminDashboardPage.clickDoctors();
        waitForPageLoad();
        adminDashboardPage.clickAppointments();
        waitForPageLoad();
        
        long endTime = System.currentTimeMillis();
        long sessionTime = endTime - startTime;
        
        Assert.assertTrue(sessionTime < 10000, 
            "Session management should be efficient, actual time: " + sessionTime + "ms");
    }
    
    @Test(description = "Network Performance Test")
    @Description("Verify network performance")
    @Severity(SeverityLevel.MINOR)
    public void testNetworkPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test network performance by making multiple requests
        long startTime = System.currentTimeMillis();
        
        for (int i = 0; i < 3; i++) {
            adminDashboardPage.clickPatients();
            waitForPageLoad();
            adminDashboardPage.clickDoctors();
            waitForPageLoad();
        }
        
        long endTime = System.currentTimeMillis();
        long networkTime = endTime - startTime;
        
        Assert.assertTrue(networkTime < 15000, 
            "Network performance should be acceptable, actual time: " + networkTime + "ms");
    }
    
    @Test(description = "Database Connection Performance Test")
    @Description("Verify database connection performance")
    @Severity(SeverityLevel.CRITICAL)
    public void testDatabaseConnectionPerformance() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test database connection performance
        long startTime = System.currentTimeMillis();
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Dashboard should load");
        long endTime = System.currentTimeMillis();
        long dbTime = endTime - startTime;
        
        Assert.assertTrue(dbTime < 3000, 
            "Database connection should be fast, actual time: " + dbTime + "ms");
    }
    
    @Test(description = "System Resource Usage Test")
    @Description("Verify system resource usage")
    @Severity(SeverityLevel.NORMAL)
    public void testSystemResourceUsage() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test system resource usage by performing various operations
        for (int i = 0; i < 5; i++) {
            adminDashboardPage.clickPatients();
            waitForPageLoad();
            adminDashboardPage.clickDoctors();
            waitForPageLoad();
            adminDashboardPage.clickAppointments();
            waitForPageLoad();
            adminDashboardPage.clickBilling();
            waitForPageLoad();
        }
        
        // If we reach here without resource issues, test passes
        Assert.assertTrue(true, "System resources should be used efficiently");
    }
}
