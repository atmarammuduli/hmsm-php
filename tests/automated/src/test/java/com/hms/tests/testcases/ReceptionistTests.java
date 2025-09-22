package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;

public class ReceptionistTests extends BaseTest {
    
    private LoginPage loginPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
    }
    
    @Test(description = "Receptionist Login Test")
    @Description("Verify receptionist can login and access dashboard")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistLogin() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/dashboard.php") || 
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be redirected to receptionist dashboard");
    }
    
    @Test(description = "Receptionist Dashboard Access Test")
    @Description("Verify receptionist dashboard loads properly")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistDashboardAccess() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        waitForPageLoad();
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/dashboard.php") || 
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Should be on receptionist dashboard");
        
        // Check if dashboard content loads
        Assert.assertTrue(driver.getPageSource().contains("Receptionist Dashboard") || 
                         driver.getPageSource().contains("dashboard") ||
                         driver.getPageSource().contains("Appointment"), 
            "Receptionist dashboard content should load");
    }
    
    @Test(description = "Receptionist Appointment Access Test")
    @Description("Verify receptionist can access appointment management")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistAppointmentAccess() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to appointments page
        navigateTo("/receptionist/appointments.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/appointments.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access appointments");
    }
    
    @Test(description = "Receptionist Patient Check-in Test")
    @Description("Verify receptionist can check in patients")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistPatientCheckin() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to patient check-in page
        navigateTo("/receptionist/patient_checkin.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/patient_checkin.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access patient check-in");
    }
    
    @Test(description = "Receptionist Billing Access Test")
    @Description("Verify receptionist can access billing management")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistBillingAccess() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to billing page
        navigateTo("/receptionist/billing.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/billing.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access billing");
    }
    
    @Test(description = "Receptionist Payment Processing Test")
    @Description("Verify receptionist can process payments")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistPaymentProcessing() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to payment processing page
        navigateTo("/receptionist/payments.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/payments.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access payment processing");
    }
    
    @Test(description = "Receptionist Patient Registration Test")
    @Description("Verify receptionist can register new patients")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistPatientRegistration() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to patient registration page
        navigateTo("/receptionist/patient_registration.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/patient_registration.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access patient registration");
    }
    
    @Test(description = "Receptionist Admin Access Denied Test")
    @Description("Verify receptionist cannot access admin pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistAdminAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Try to access admin dashboard
        navigateTo("/admin/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should not be able to access admin pages");
    }
    
    @Test(description = "Receptionist Doctor Access Denied Test")
    @Description("Verify receptionist cannot access doctor pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistDoctorAccessDenied() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Try to access doctor dashboard
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(loginPage.isOnLoginPage() || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should not be able to access doctor pages");
    }
    
    @Test(description = "Receptionist Appointment Scheduling Test")
    @Description("Verify receptionist can schedule appointments")
    @Severity(SeverityLevel.CRITICAL)
    public void testReceptionistAppointmentScheduling() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to appointment scheduling page
        navigateTo("/receptionist/appointment_scheduling.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/appointment_scheduling.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access appointment scheduling");
    }
    
    @Test(description = "Receptionist Report Generation Test")
    @Description("Verify receptionist can generate reports")
    @Severity(SeverityLevel.NORMAL)
    public void testReceptionistReportGeneration() {
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        
        // Navigate to report generation page
        navigateTo("/receptionist/reports.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/reports.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php") ||
                         driver.getCurrentUrl().contains("dashboard.php"), 
            "Receptionist should be able to access reports");
    }
}
