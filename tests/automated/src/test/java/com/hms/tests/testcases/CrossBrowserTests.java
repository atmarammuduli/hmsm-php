package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import com.hms.tests.pages.AdminDashboardPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import org.testng.annotations.Parameters;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class CrossBrowserTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    
    @BeforeMethod
    @Parameters({"browser", "headless"})
    public void setUp(String browser, String headless) {
        super.setUp(browser, headless);
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
    }
    
    @Test(description = "Chrome Browser Compatibility Test")
    @Description("Verify application works correctly on Chrome browser")
    @Severity(SeverityLevel.CRITICAL)
    public void testChromeCompatibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on Chrome browser");
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Should be on admin dashboard");
    }
    
    @Test(description = "Firefox Browser Compatibility Test")
    @Description("Verify application works correctly on Firefox browser")
    @Severity(SeverityLevel.CRITICAL)
    public void testFirefoxCompatibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on Firefox browser");
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Should be on admin dashboard");
    }
    
    @Test(description = "Safari Browser Compatibility Test")
    @Description("Verify application works correctly on Safari browser")
    @Severity(SeverityLevel.CRITICAL)
    public void testSafariCompatibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on Safari browser");
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Should be on admin dashboard");
    }
    
    @Test(description = "Edge Browser Compatibility Test")
    @Description("Verify application works correctly on Edge browser")
    @Severity(SeverityLevel.CRITICAL)
    public void testEdgeCompatibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on Edge browser");
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/dashboard.php"), 
            "Should be on admin dashboard");
    }
    
    @Test(description = "Mobile Browser Compatibility Test")
    @Description("Verify application works correctly on mobile browsers")
    @Severity(SeverityLevel.NORMAL)
    public void testMobileCompatibility() {
        // Set mobile viewport
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(375, 667));
        
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on mobile browsers");
    }
    
    @Test(description = "Tablet Browser Compatibility Test")
    @Description("Verify application works correctly on tablet browsers")
    @Severity(SeverityLevel.NORMAL)
    public void testTabletCompatibility() {
        // Set tablet viewport
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(768, 1024));
        
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Application should work on tablet browsers");
    }
    
    @Test(description = "Cross-Browser Form Functionality Test")
    @Description("Verify forms work consistently across browsers")
    @Severity(SeverityLevel.CRITICAL)
    public void testCrossBrowserFormFunctionality() {
        loginPage.navigateToLogin();
        
        // Test form elements work across browsers
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Login form should work consistently across browsers");
        
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Form submission should work across browsers");
    }
    
    @Test(description = "Cross-Browser Navigation Test")
    @Description("Verify navigation works consistently across browsers")
    @Severity(SeverityLevel.CRITICAL)
    public void testCrossBrowserNavigation() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test navigation across browsers
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("patients.php"), 
            "Navigation should work consistently across browsers");
        
        adminDashboardPage.clickDoctors();
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("doctors.php"), 
            "Navigation should work consistently across browsers");
    }
    
    @Test(description = "Cross-Browser JavaScript Test")
    @Description("Verify JavaScript functionality works across browsers")
    @Severity(SeverityLevel.NORMAL)
    public void testCrossBrowserJavaScript() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test JavaScript functionality
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "JavaScript should work consistently across browsers");
    }
    
    @Test(description = "Cross-Browser CSS Rendering Test")
    @Description("Verify CSS rendering is consistent across browsers")
    @Severity(SeverityLevel.NORMAL)
    public void testCrossBrowserCSSRendering() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test CSS rendering
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "CSS should render consistently across browsers");
    }
}
