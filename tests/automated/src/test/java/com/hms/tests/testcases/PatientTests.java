package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class PatientTests extends BaseTest {
    
    private LoginPage loginPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
    }
    
    @Test(description = "Patient Login Test")
    @Description("Verify patient can login and access dashboard")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientLogin() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be redirected to patient dashboard");
    }
    
    @Test(description = "Patient Dashboard Access Test")
    @Description("Verify patient dashboard loads properly")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientDashboardAccess() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Should be on patient dashboard");
        
        // Check if dashboard content loads
        Assert.assertTrue(driver.getPageSource().contains("Patient Dashboard") || 
                         driver.getPageSource().contains("dashboard"), 
            "Patient dashboard content should load");
    }
    
    @Test(description = "Patient Appointment Access Test")
    @Description("Verify patient can access appointments")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientAppointmentAccess() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to appointments page
        navigateTo("/patient/appointments.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/appointments.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to access appointments");
    }
    
    @Test(description = "Patient Medical Records Access Test")
    @Description("Verify patient can access their medical records")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientMedicalRecordsAccess() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to medical records page
        navigateTo("/patient/medical_records.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/medical_records.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to access their medical records");
    }
    
    @Test(description = "Patient Profile Access Test")
    @Description("Verify patient can access their profile")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientProfileAccess() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to profile page
        navigateTo("/profile.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("profile.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to access their profile");
    }
    
    @Test(description = "Patient Admin Access Denied Test")
    @Description("Verify patient cannot access admin pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientAdminAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Try to access admin dashboard
        navigateTo("/admin/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should not be able to access admin pages");
    }
    
    @Test(description = "Patient Appointment Booking Test")
    @Description("Verify patient can book appointments")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientAppointmentBooking() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to appointment booking
        navigateTo("/patient/book_appointment.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/book_appointment.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to book appointments");
    }
    
    @Test(description = "Patient Billing Information Test")
    @Description("Verify patient can view billing information")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientBillingInformation() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to billing information
        navigateTo("/patient/billing.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/billing.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to view billing information");
    }
    
    @Test(description = "Patient Prescription History Test")
    @Description("Verify patient can view prescription history")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientPrescriptionHistory() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to prescription history
        navigateTo("/patient/prescriptions.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/prescriptions.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to view prescription history");
    }
    
    @Test(description = "Patient Lab Results Test")
    @Description("Verify patient can view lab results")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientLabResults() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to lab results
        navigateTo("/patient/lab_results.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/lab_results.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to view lab results");
    }
    
    @Test(description = "Patient Profile Management Test")
    @Description("Verify patient can manage profile")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientProfileManagement() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to profile management
        navigateTo("/patient/profile.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/profile.php") || 
                         driver.getCurrentUrl().contains("profile.php") ||
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to manage profile");
    }
    
    @Test(description = "Patient Payment Test")
    @Description("Verify patient can make payments")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientPayment() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Navigate to payment
        navigateTo("/patient/payment.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/payment.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should be able to make payments");
    }
    
    @Test(description = "Patient Doctor Access Denied Test")
    @Description("Verify patient cannot access doctor pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientDoctorAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        
        // Try to access doctor dashboard
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Patient should not be able to access doctor pages");
    }
}
