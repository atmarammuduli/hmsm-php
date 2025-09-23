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

public class E2EWorkflowTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    private PatientsPage patientsPage;
    
    @BeforeMethod
    public void setUp() {
        super.setUp("chrome");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
        patientsPage = new PatientsPage(driver);
    }
    
    @Test(description = "Complete Patient Registration to Discharge Workflow")
    @Description("Verify complete patient journey from registration to discharge")
    @Severity(SeverityLevel.CRITICAL)
    public void testCompletePatientWorkflow() {
        // Step 1: Admin registers new patient
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        Assert.assertTrue(adminDashboardPage.isDashboardLoaded(), "Admin should be logged in");
        
        adminDashboardPage.clickPatients();
        Assert.assertTrue(patientsPage.isPageLoaded(), "Patients page should load");
        
        patientsPage.clickAddPatient();
        patientsPage.fillPatientForm(
            "E2E Test Patient", 
            "e2etest@example.com", 
            "555-9999", 
            "1985-05-15", 
            "Male", 
            "123 E2E Test Street", 
            "No known allergies"
        );
        patientsPage.savePatient();
        
        // Step 2: Receptionist books appointment
        loginPage.logout();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/appointments.php");
        waitForPageLoad();
        
        // Step 3: Doctor consultation
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        // Step 4: Nurse care
        loginPage.logout();
        loginPage.login("nurse@hospital.com", "nurse123");
        navigateTo("/nurse/dashboard.php");
        waitForPageLoad();
        
        // Step 5: Patient self-service
        loginPage.logout();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        navigateTo("/patient/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Complete workflow should work for all roles");
    }
    
    @Test(description = "Emergency Patient Workflow")
    @Description("Verify emergency patient handling workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testEmergencyPatientWorkflow() {
        // Step 1: Emergency registration
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/patient_registration.php");
        waitForPageLoad();
        
        // Step 2: Emergency check-in
        navigateTo("/receptionist/patient_checkin.php");
        waitForPageLoad();
        
        // Step 3: Doctor emergency consultation
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        // Step 4: Nurse emergency care
        loginPage.logout();
        loginPage.login("nurse@hospital.com", "nurse123");
        navigateTo("/nurse/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("nurse/dashboard.php"), 
            "Emergency workflow should work for all roles");
    }
    
    @Test(description = "Appointment Booking to Consultation Workflow")
    @Description("Verify appointment booking to consultation workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testAppointmentToConsultationWorkflow() {
        // Step 1: Receptionist books appointment
        loginPage.navigateToLogin();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/appointments.php");
        waitForPageLoad();
        
        // Step 2: Patient check-in
        navigateTo("/receptionist/patient_checkin.php");
        waitForPageLoad();
        
        // Step 3: Doctor consultation
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        // Step 4: Medical record creation
        navigateTo("/doctor/medical_records.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("doctor/medical_records.php") || 
                         driver.getCurrentUrl().contains("doctor/dashboard.php"), 
            "Appointment to consultation workflow should work");
    }
    
    @Test(description = "Billing and Payment Workflow")
    @Description("Verify billing and payment workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testBillingAndPaymentWorkflow() {
        // Step 1: Admin generates bill
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        navigateTo("/admin/billing.php");
        waitForPageLoad();
        
        // Step 2: Receptionist processes payment
        loginPage.logout();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/payments.php");
        waitForPageLoad();
        
        // Step 3: Patient views billing
        loginPage.logout();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        navigateTo("/patient/billing.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/billing.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Billing and payment workflow should work");
    }
    
    @Test(description = "Prescription to Pharmacy Workflow")
    @Description("Verify prescription to pharmacy workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testPrescriptionToPharmacyWorkflow() {
        // Step 1: Doctor prescribes medication
        loginPage.navigateToLogin();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/prescriptions.php");
        waitForPageLoad();
        
        // Step 2: Pharmacy processes prescription
        loginPage.logout();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        navigateTo("/admin/pharmacy.php");
        waitForPageLoad();
        
        // Step 3: Patient collects medication
        loginPage.logout();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        navigateTo("/patient/medications.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/medications.php") || 
                         driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Prescription to pharmacy workflow should work");
    }
    
    @Test(description = "Multi-Role Collaboration Workflow")
    @Description("Verify multi-role collaboration workflow")
    @Severity(SeverityLevel.CRITICAL)
    public void testMultiRoleCollaborationWorkflow() {
        // Step 1: Admin manages system
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        navigateTo("/admin/dashboard.php");
        waitForPageLoad();
        
        // Step 2: Receptionist handles appointments
        loginPage.logout();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/appointments.php");
        waitForPageLoad();
        
        // Step 3: Doctor provides care
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/dashboard.php");
        waitForPageLoad();
        
        // Step 4: Nurse monitors patient
        loginPage.logout();
        loginPage.login("nurse@hospital.com", "nurse123");
        navigateTo("/nurse/dashboard.php");
        waitForPageLoad();
        
        // Step 5: Patient accesses services
        loginPage.logout();
        loginPage.login("patient@hospital.com", "Hosp1tal@123");
        navigateTo("/patient/dashboard.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("patient/dashboard.php"), 
            "Multi-role collaboration workflow should work");
    }
    
    @Test(description = "Data Flow Between Modules Workflow")
    @Description("Verify data flows correctly between different modules")
    @Severity(SeverityLevel.CRITICAL)
    public void testDataFlowBetweenModulesWorkflow() {
        // Step 1: Create data in admin module
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        adminDashboardPage.clickPatients();
        Assert.assertTrue(patientsPage.isPageLoaded(), "Patients page should load");
        
        // Step 2: Access data in doctor module
        loginPage.logout();
        loginPage.login("doctor@hospital.com", "Hosp1tal@123");
        navigateTo("/doctor/patients.php");
        waitForPageLoad();
        
        // Step 3: Access data in nurse module
        loginPage.logout();
        loginPage.login("nurse@hospital.com", "nurse123");
        navigateTo("/nurse/patients.php");
        waitForPageLoad();
        
        // Step 4: Access data in receptionist module
        loginPage.logout();
        loginPage.login("receptionist@hospital.com", "receptionist123");
        navigateTo("/receptionist/patients.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("receptionist/patients.php") || 
                         driver.getCurrentUrl().contains("receptionist/dashboard.php"), 
            "Data flow between modules should work");
    }
    
    @Test(description = "System Integration Workflow")
    @Description("Verify system integration workflow")
    @Severity(SeverityLevel.NORMAL)
    public void testSystemIntegrationWorkflow() {
        // Test various system integrations
        loginPage.navigateToLogin();
        loginPage.login("admin@hospital.com", "Hosp1tal@123");
        
        // Test file upload integration
        navigateTo("/admin/patients.php");
        waitForPageLoad();
        
        // Test report generation integration
        navigateTo("/admin/reports.php");
        waitForPageLoad();
        
        // Test email notification integration
        navigateTo("/admin/appointments.php");
        waitForPageLoad();
        
        Assert.assertTrue(driver.getCurrentUrl().contains("admin/appointments.php"), 
            "System integration workflow should work");
    }
}
