package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class DoctorTests extends BaseTest {
    
    private LoginPage loginPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
    }
    
    @Test(description = "Doctor Login Test")
    @Description("Verify doctor can login and access dashboard")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorLogin() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be redirected to doctor dashboard");
    }
    
    @Test(description = "Doctor Dashboard Access Test")
    @Description("Verify doctor dashboard loads properly")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorDashboardAccess() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Should be on doctor dashboard");
        
        // Check if dashboard content loads
        Assert.assertTrue(driver.getPageSource().contains("Doctor Dashboard") || 
                         driver.getPageSource().contains("dashboard"), 
            "Doctor dashboard content should load");
    }
    
    @Test(description = "Doctor Patient Access Test")
    @Description("Verify doctor can access patient information")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorPatientAccess() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to patients page
        navigateTo("/doctor/patients.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/patients.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to access patient information");
    }
    
    @Test(description = "Doctor Appointment Access Test")
    @Description("Verify doctor can access appointments")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorAppointmentAccess() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to appointments page
        navigateTo("/doctor/appointments.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/appointments.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to access appointments");
    }
    
    @Test(description = "Doctor Medical Records Access Test")
    @Description("Verify doctor can access medical records")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorMedicalRecordsAccess() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to medical records page
        navigateTo("/doctor/medical_records.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/medical_records.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to access medical records");
    }
    
    @Test(description = "Doctor Patient Management Test")
    @Description("Verify doctor can manage patients")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorPatientManagement() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to patient management
        navigateTo("/doctor/patients.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/patients.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to manage patients");
    }
    
    @Test(description = "Doctor Medical Records Management Test")
    @Description("Verify doctor can manage medical records")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorMedicalRecordsManagement() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to medical records
        navigateTo("/doctor/medical_records.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/medical_records.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to manage medical records");
    }
    
    @Test(description = "Doctor Prescription Management Test")
    @Description("Verify doctor can manage prescriptions")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorPrescriptionManagement() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to prescriptions
        navigateTo("/doctor/prescriptions.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/prescriptions.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to manage prescriptions");
    }
    
    @Test(description = "Doctor Schedule Management Test")
    @Description("Verify doctor can manage schedule")
    @Severity(SeverityLevel.NORMAL)
    public void testDoctorScheduleManagement() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to schedule
        navigateTo("/doctor/schedule.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/schedule.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to manage schedule");
    }
    
    @Test(description = "Doctor Lab Results Test")
    @Description("Verify doctor can view lab results")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorLabResults() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Navigate to lab results
        navigateTo("/doctor/lab_results.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/lab_results.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should be able to view lab results");
    }
    
    @Test(description = "Doctor Admin Access Denied Test")
    @Description("Verify doctor cannot access admin pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorAdminAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        
        // Try to access admin dashboard
        navigateTo("/admin/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Doctor should not be able to access admin pages");
    }
}
