package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import com.hms.tests.pages.AdminDashboardPage;
import com.hms.tests.pages.PatientsPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class VisualTestingDemo extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    private PatientsPage patientsPage;
    
    @BeforeMethod
    public void setUp() {
        // Force visual mode (headless=false) for this demo
        super.setUp("chrome", "false");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
        patientsPage = new PatientsPage(driver);
    }
    
    @Test(description = "Visual Login Flow Demo")
    @Description("Demonstrate visual login flow with screenshots")
    @Severity(SeverityLevel.CRITICAL)
    public void testVisualLoginFlow() {
        // Step 1: Navigate to login page
        System.out.println("🔍 Step 1: Navigating to login page...");
        loginPage.navigateToLogin();
        takeScreenshot("01_login_page");
        
        // Step 2: Enter credentials
        System.out.println("🔍 Step 2: Entering admin credentials...");
        loginPage.enterEmail("admin@hospital.com");
        takeScreenshot("02_email_entered");
        
        loginPage.enterPassword("Hosp1tal@123");
        takeScreenshot("03_password_entered");
        
        // Step 3: Click login
        System.out.println("🔍 Step 3: Clicking login button...");
        loginPage.clickLogin();
        waitForPageLoad();
        takeScreenshot("04_login_clicked");
        
        // Step 4: Verify dashboard
        System.out.println("🔍 Step 4: Verifying admin dashboard...");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), 
            "Admin dashboard should load after login");
        takeScreenshot("05_dashboard_loaded");
        
        System.out.println("✅ Visual login flow completed successfully!");
    }
    
    @Test(description = "Visual Navigation Demo")
    @Description("Demonstrate visual navigation through different pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testVisualNavigation() {
        // Login first
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        takeScreenshot("01_logged_in");
        
        // Navigate to Patients page
        System.out.println("🔍 Navigating to Patients page...");
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        takeScreenshot("02_patients_page");
        
        // Navigate to Doctors page
        System.out.println("🔍 Navigating to Doctors page...");
        adminDashboardPage.clickDoctors();
        waitForPageLoad();
        takeScreenshot("03_doctors_page");
        
        // Navigate to Appointments page
        System.out.println("🔍 Navigating to Appointments page...");
        adminDashboardPage.clickAppointments();
        waitForPageLoad();
        takeScreenshot("04_appointments_page");
        
        // Navigate to Billing page
        System.out.println("🔍 Navigating to Billing page...");
        adminDashboardPage.clickBilling();
        waitForPageLoad();
        takeScreenshot("05_billing_page");
        
        // Navigate to Pharmacy page
        System.out.println("🔍 Navigating to Pharmacy page...");
        adminDashboardPage.clickPharmacy();
        waitForPageLoad();
        takeScreenshot("06_pharmacy_page");
        
        // Navigate to Reports page
        System.out.println("🔍 Navigating to Reports page...");
        adminDashboardPage.clickReports();
        waitForPageLoad();
        takeScreenshot("07_reports_page");
        
        System.out.println("✅ Visual navigation completed successfully!");
    }
    
    @Test(description = "Visual Patient Management Demo")
    @Description("Demonstrate visual patient management workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testVisualPatientManagement() {
        // Login as admin
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        takeScreenshot("01_admin_logged_in");
        
        // Navigate to Patients page
        adminDashboardPage.clickPatients();
        waitForPageLoad();
        takeScreenshot("02_patients_page_loaded");
        
        // Click Add Patient button
        System.out.println("🔍 Clicking Add Patient button...");
        patientsPage.clickAddPatient();
        takeScreenshot("03_add_patient_form");
        
        // Fill patient form
        System.out.println("🔍 Filling patient form...");
        patientsPage.fillPatientForm(
            "Visual Test Patient", 
            "visualtest@example.com", 
            "555-VISUAL", 
            "1990-01-01", 
            "Male", 
            "123 Visual Test Street", 
            "No known allergies"
        );
        takeScreenshot("04_patient_form_filled");
        
        // Save patient
        System.out.println("🔍 Saving patient...");
        patientsPage.savePatient();
        waitForPageLoad();
        takeScreenshot("05_patient_saved");
        
        System.out.println("✅ Visual patient management completed successfully!");
    }
    
    @Test(description = "Visual Role-Based Access Demo")
    @Description("Demonstrate visual role-based access control")
    @Severity(SeverityLevel.CRITICAL)
    public void testVisualRoleBasedAccess() {
        // Test Admin access
        System.out.println("🔍 Testing Admin access...");
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        takeScreenshot("01_admin_access");
        
        // Test Doctor access
        System.out.println("🔍 Testing Doctor access...");
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        takeScreenshot("02_doctor_access");
        
        // Test Patient access
        System.out.println("🔍 Testing Patient access...");
        loginPage.logout();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        takeScreenshot("03_patient_access");
        
        // Test Nurse access
        System.out.println("🔍 Testing Nurse access...");
        loginPage.logout();
        loginPage.login("nurse@hospital.com", "nurse123");
        takeScreenshot("04_nurse_access");
        
        // Test Receptionist access
        System.out.println("🔍 Testing Receptionist access...");
        loginPage.logout();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        takeScreenshot("05_receptionist_access");
        
        System.out.println("✅ Visual role-based access testing completed successfully!");
    }
    
    @Test(description = "Visual Error Handling Demo")
    @Description("Demonstrate visual error handling")
    @Severity(SeverityLevel.NORMAL)
    public void testVisualErrorHandling() {
        // Test invalid login
        System.out.println("🔍 Testing invalid login...");
        loginPage.navigateToLogin();
        loginPage.login("invalid@test.com", "wrongpassword");
        takeScreenshot("01_invalid_login");
        
        // Test empty fields
        System.out.println("🔍 Testing empty fields...");
        loginPage.navigateToLogin();
        loginPage.login("", "");
        takeScreenshot("02_empty_fields");
        
        // Test SQL injection attempt
        System.out.println("🔍 Testing SQL injection attempt...");
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com' OR '1'='1", "Hosp1tal@123");
        takeScreenshot("03_sql_injection_attempt");
        
        // Test XSS attempt
        System.out.println("🔍 Testing XSS attempt...");
        loginPage.navigateToLogin();
        loginPage.login("<script>alert('xss')</script>", "Hosp1tal@123");
        takeScreenshot("04_xss_attempt");
        
        System.out.println("✅ Visual error handling testing completed successfully!");
    }
    
    @Test(description = "Visual Responsive Design Demo")
    @Description("Demonstrate visual responsive design testing")
    @Severity(SeverityLevel.NORMAL)
    public void testVisualResponsiveDesign() {
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test desktop size
        System.out.println("🔍 Testing desktop size (1920x1080)...");
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(1920, 1080));
        takeScreenshot("01_desktop_1920x1080");
        
        // Test laptop size
        System.out.println("🔍 Testing laptop size (1366x768)...");
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(1366, 768));
        takeScreenshot("02_laptop_1366x768");
        
        // Test tablet size
        System.out.println("🔍 Testing tablet size (768x1024)...");
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(768, 1024));
        takeScreenshot("03_tablet_768x1024");
        
        // Test mobile size
        System.out.println("🔍 Testing mobile size (375x667)...");
        driver.manage().window().setSize(new org.openqa.selenium.Dimension(375, 667));
        takeScreenshot("04_mobile_375x667");
        
        // Reset to full screen
        driver.manage().window().maximize();
        takeScreenshot("05_fullscreen_restored");
        
        System.out.println("✅ Visual responsive design testing completed successfully!");
    }
}
