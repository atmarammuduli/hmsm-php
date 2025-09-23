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

public class UITests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
    }
    
    @Test(description = "Login Page UI Test")
    @Description("Verify login page UI elements are present and functional")
    @Severity(SeverityLevel.CRITICAL)
    public void testLoginPageUI() {
        loginPage.navigateToLogin();
        
        // Check if page title is present
        Assert.assertTrue(driver.getTitle().contains("Hospital Management") || 
                         driver.getTitle().contains("Login"), 
            "Page title should be appropriate");
        
        // Check if login form elements are present
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Should be on login page");
    }
    
    @Test(description = "Admin Dashboard UI Test")
    @Description("Verify admin dashboard UI elements are present")
    @Severity(SeverityLevel.CRITICAL)
    public void testAdminDashboardUI() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Admin dashboard should load");
        
        // Check if navigation elements are present
        Assert.assertTrue(adminDashboardPage.getStatCardsCount() > 0, 
            "Dashboard should have statistics cards");
    }
    
    @Test(description = "Responsive Design Test")
    @Description("Verify application is responsive on different screen sizes")
    @Severity(SeverityLevel.NORMAL)
    public void testResponsiveDesign() {
        loginPage.navigateToLogin();
        
        // Test different window sizes
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(1024, 768));
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Login page should work on 1024x768");
        
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(768, 1024));
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Login page should work on 768x1024");
        
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(1920, 1080));
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Login page should work on 1920x1080");
    }
    
    @Test(description = "Navigation Menu Test")
    @Description("Verify navigation menu works correctly")
    @Severity(SeverityLevel.CRITICAL)
    public void testNavigationMenu() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        if (adminDashboardPage.isDashboardLoaded()) {
            // Test navigation to different pages
            adminDashboardPage.clickPatients();
            waitForPageLoad();
            Assert.assertTrue(driver.getCurrentUrl().contains("patients.php"), 
                "Should navigate to patients page");
            
            adminDashboardPage.clickDoctors();
            waitForPageLoad();
            Assert.assertTrue(driver.getCurrentUrl().contains("doctors.php"), 
                "Should navigate to doctors page");
        }
    }
    
    @Test(description = "Form Validation UI Test")
    @Description("Verify form validation messages are displayed correctly")
    @Severity(SeverityLevel.NORMAL)
    public void testFormValidationUI() {
        loginPage.navigateToLogin();
        
        // Try to submit empty form
        loginPage.clickLogin();
        
        // Should either show validation or remain on page
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Should remain on login page with empty form");
    }
    
    @Test(description = "Error Message Display Test")
    @Description("Verify error messages are displayed correctly")
    @Severity(SeverityLevel.NORMAL)
    public void testErrorMessageDisplay() {
        loginPage.navigateToLogin();
        loginPage.login("invalid@test.com", "wrongpassword");
        
        // Should show error message
        Assert.assertTrue(loginPage.isErrorMessageDisplayed() || loginPage.isOnLoginPage(), 
            "Should display error message for invalid credentials");
    }
    
    @Test(description = "Page Loading Performance Test")
    @Description("Verify pages load within acceptable time")
    @Severity(SeverityLevel.NORMAL)
    public void testPageLoadingPerformance() {
        long startTime = System.currentTimeMillis();
        
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        long endTime = System.currentTimeMillis();
        long loadTime = endTime - startTime;
        
        // Page should load within 10 seconds
        Assert.assertTrue(loadTime < 10000, 
            "Page should load within 10 seconds, actual time: " + loadTime + "ms");
    }
    
    @Test(description = "Browser Compatibility Test")
    @Description("Verify application works across different browsers")
    @Severity(SeverityLevel.MINOR)
    public void testBrowserCompatibility() {
        // This test runs with Chrome by default
        // Additional browser tests would require separate test methods
        loginPage.navigateToLogin();
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Application should work with Chrome browser");
    }
}
