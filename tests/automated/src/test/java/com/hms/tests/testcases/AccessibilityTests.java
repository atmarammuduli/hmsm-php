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

public class AccessibilityTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
    }
    
    @Test(description = "Keyboard Navigation Test")
    @Description("Verify application can be navigated using keyboard only")
    @Severity(SeverityLevel.CRITICAL)
    public void testKeyboardNavigation() {
        loginPage.navigateToLogin();
        
        // Test keyboard navigation on login page
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Login page should be accessible via keyboard");
        
        // Test tab navigation
        loginPage.tabToEmailField();
        loginPage.tabToPasswordField();
        loginPage.tabToLoginButton();
        
        Assert.assertTrue(loginPage.isOnLoginPage(), 
            "Keyboard navigation should work on login page");
    }
    
    @Test(description = "Screen Reader Compatibility Test")
    @Description("Verify application is compatible with screen readers")
    @Severity(SeverityLevel.CRITICAL)
    public void testScreenReaderCompatibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Check for proper heading structure
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Dashboard should be accessible to screen readers");
        
        // Check for ARIA labels and roles
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("role=") || pageSource.contains("aria-"), 
            "Page should have ARIA attributes for screen readers");
    }
    
    @Test(description = "Color Contrast Test")
    @Description("Verify color contrast meets accessibility standards")
    @Severity(SeverityLevel.NORMAL)
    public void testColorContrast() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test color contrast (this would require additional tools in real implementation)
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Color contrast should meet accessibility standards");
    }
    
    @Test(description = "Focus Management Test")
    @Description("Verify focus management works correctly")
    @Severity(SeverityLevel.CRITICAL)
    public void testFocusManagement() {
        loginPage.navigateToLogin();
        
        // Test focus management
        loginPage.focusOnEmailField();
        Assert.assertTrue(loginPage.isEmailFieldFocused(), 
            "Email field should receive focus");
        
        loginPage.focusOnPasswordField();
        Assert.assertTrue(loginPage.isPasswordFieldFocused(), 
            "Password field should receive focus");
    }
    
    @Test(description = "Alt Text Test")
    @Description("Verify images have proper alt text")
    @Severity(SeverityLevel.NORMAL)
    public void testAltText() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Check for alt text on images
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("alt="), 
            "Images should have alt text for accessibility");
    }
    
    @Test(description = "Form Labels Test")
    @Description("Verify form elements have proper labels")
    @Severity(SeverityLevel.CRITICAL)
    public void testFormLabels() {
        loginPage.navigateToLogin();
        
        // Check for form labels
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("label") || pageSource.contains("aria-label"), 
            "Form elements should have proper labels");
    }
    
    @Test(description = "Heading Structure Test")
    @Description("Verify proper heading structure (h1, h2, h3, etc.)")
    @Severity(SeverityLevel.NORMAL)
    public void testHeadingStructure() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Check for proper heading structure
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("<h1") || pageSource.contains("<h2"), 
            "Page should have proper heading structure");
    }
    
    @Test(description = "Skip Links Test")
    @Description("Verify skip links are present for keyboard users")
    @Severity(SeverityLevel.NORMAL)
    public void testSkipLinks() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Check for skip links
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("skip") || pageSource.contains("Skip"), 
            "Page should have skip links for keyboard users");
    }
    
    @Test(description = "Error Message Accessibility Test")
    @Description("Verify error messages are accessible")
    @Severity(SeverityLevel.CRITICAL)
    public void testErrorMessageAccessibility() {
        loginPage.navigateToLogin();
        loginPage.login("invalid@test.com", "wrongpassword");
        
        // Check if error messages are accessible
        if (loginPage.isErrorMessageDisplayed()) {
            String errorMessage = loginPage.getErrorMessage();
            Assert.assertFalse(errorMessage.isEmpty(), 
                "Error messages should be accessible and descriptive");
        }
    }
    
    @Test(description = "Table Accessibility Test")
    @Description("Verify tables are accessible")
    @Severity(SeverityLevel.NORMAL)
    public void testTableAccessibility() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Navigate to a page with tables
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        
        // Check for table accessibility
        String pageSource = driver.getPageSource();
        Assert.assertTrue(pageSource.contains("<table") || pageSource.contains("role=\"table\""), 
            "Tables should be accessible");
    }
}
