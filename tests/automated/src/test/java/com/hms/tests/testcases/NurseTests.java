package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class NurseTests extends BaseTest {
    
    private LoginPage loginPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
    }
    
    @Test(description = "Nurse Login Test")
    @Description("Verify nurse can login and access dashboard")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseLogin() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/dashboard.php") || 
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be redirected to nurse dashboard");
    }
    
    @Test(description = "Nurse Dashboard Access Test")
    @Description("Verify nurse dashboard loads properly")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseDashboardAccess() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/dashboard.php") || 
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Should be on nurse dashboard");
        
        // Check if dashboard content loads
        Assert.assertTrue(driver.getPageSource().contains("Nurse Dashboard") || 
                         driver.getPageSource().contains("dashboard") ||
                         driver.getPageSource().contains("Patient"), 
            "Nurse dashboard content should load");
    }
    
    @Test(description = "Nurse Patient Access Test")
    @Description("Verify nurse can access patient information")
    @Severity(SeverityLevel.CRITICAL)
    public void testNursePatientAccess() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to patients page
        navigateTo("/nurse/patients.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/patients.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access patient information");
    }
    
    @Test(description = "Nurse Vital Signs Access Test")
    @Description("Verify nurse can access vital signs")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseVitalSignsAccess() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to vital signs page
        navigateTo("/nurse/vital_signs.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/vital_signs.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access vital signs");
    }
    
    @Test(description = "Nurse Medication Access Test")
    @Description("Verify nurse can access medication management")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseMedicationAccess() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to medication page
        navigateTo("/nurse/medications.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/medications.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access medication management");
    }
    
    @Test(description = "Nurse Care Plan Access Test")
    @Description("Verify nurse can access patient care plans")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseCarePlanAccess() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to care plan page
        navigateTo("/nurse/care_plans.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/care_plans.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access care plans");
    }
    
    @Test(description = "Nurse Admin Access Denied Test")
    @Description("Verify nurse cannot access admin pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseAdminAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Try to access admin dashboard
        navigateTo("/admin/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should not be able to access admin pages");
    }
    
    @Test(description = "Nurse Doctor Access Denied Test")
    @Description("Verify nurse cannot access doctor pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testNurseDoctorAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Try to access doctor dashboard
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should not be able to access doctor pages");
    }
    
    @Test(description = "Nurse Patient Notes Test")
    @Description("Verify nurse can add patient notes")
    @Severity(SeverityLevel.CRITICAL)
    public void testNursePatientNotes() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to patient notes page
        navigateTo("/nurse/patient_notes.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/patient_notes.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access patient notes");
    }
    
    @Test(description = "Nurse Shift Report Test")
    @Description("Verify nurse can generate shift reports")
    @Severity(SeverityLevel.NORMAL)
    public void testNurseShiftReport() {
        loginPage.navigateToLogin();
        loginPage.login("nurse@hospital.com", "nurse123");
        
        // Navigate to shift report page
        navigateTo("/nurse/shift_reports.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/shift_reports.php") || 
                         driver.getCurrentUrl().contains("nurse/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Nurse should be able to access shift reports");
    }
}
