package com.hms.tests.testcases;

import com.hms.tests.utils.BaseTest;
import com.hms.tests.pages.LoginPage;
import com.hms.tests.pages.AdminDashboardPage;
import com.hms.tests.pages.DoctorDashboardPage;
import com.hms.tests.pages.PatientDashboardPage;
import org.testng.annotations.Test;
import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import io.qameta.allure.Description;
import io.qameta.allure.Severity;
import io.qameta.allure.SeverityLevel;
import org.openqa.selenium.By;

public class ComprehensiveFlowTests extends BaseTest {
    
    private LoginPage loginPage;
    private AdminDashboardPage adminDashboardPage;
    private DoctorDashboardPage doctorDashboardPage;
    private PatientDashboardPage patientDashboardPage;
    
    // Helper method to check test status and exit early if failed
    private void checkTestStatus(String testName, boolean condition, String failureMessage) {
        if (!condition) {
            logTestResult(testName, false, failureMessage);
            Assert.assertTrue(false, testName + " failed: " + failureMessage);
        }
    }
    
    @BeforeMethod
    public void setUp() {
        super.setUp("Comprehensive Flow Tests");
        loginPage = new LoginPage(driver);
        adminDashboardPage = new AdminDashboardPage(driver);
        doctorDashboardPage = new DoctorDashboardPage(driver);
        patientDashboardPage = new PatientDashboardPage(driver);
    }
    
    @Test(description = "Test complete Admin workflow with UI verification")
    @Description("Test admin login, dashboard access, and all admin functionalities")
    @Severity(SeverityLevel.CRITICAL)
    public void testAdminCompleteWorkflow() {
        System.out.println("🔍 Testing Admin Complete Workflow...");
        boolean testPassed = true;
        String testDetails = "";
        
        try {
            // Step 1: Navigate to login page
            System.out.println("Step 1: Navigating to login page...");
            loginPage.navigateToLogin();
            takeScreenshot("01_admin_login_page");
            
            // Verify login page elements with detailed reporting
            System.out.println("🔍 Verifying login page elements...");
            boolean emailFieldPresent = verifyElementPresent(By.name("email"), "Email field");
            boolean passwordFieldPresent = verifyElementPresent(By.name("password"), "Password field");
            boolean loginButtonPresent = verifyElementPresent(By.xpath("//button[@type='submit']"), "Login button");
            
            boolean loginPageLoaded = emailFieldPresent && passwordFieldPresent && loginButtonPresent;
            
            if (!loginPageLoaded) {
                testPassed = false;
                testDetails += "Login page elements not found (email:" + emailFieldPresent + 
                             ", password:" + passwordFieldPresent + 
                             ", button:" + loginButtonPresent + "); ";
                logTestResult("Admin Complete Workflow", testPassed, testDetails);
                Assert.assertTrue(testPassed, "Admin workflow failed: " + testDetails);
                return; // Stop execution immediately
            } else {
                System.out.println("✅ All login page elements verified successfully");
            }
            
            // Step 2: Login as admin
            System.out.println("Step 2: Logging in as admin...");
            loginPage.login("admin@hms.com", "admin123");
            takeScreenshot("02_admin_logged_in");
            
            // Verify admin dashboard loaded
            boolean adminDashboardLoaded = verifyPageLoaded("Admin Dashboard", "admin/dashboard.php") &&
                                         verifyElementPresent(By.xpath("//h1[contains(text(), 'Admin Dashboard')]"), "Admin Dashboard title");
            
            if (!adminDashboardLoaded) {
                testPassed = false;
                testDetails += "Admin dashboard not loaded; ";
                logTestResult("Admin Complete Workflow", testPassed, testDetails);
                Assert.assertTrue(testPassed, "Admin workflow failed: " + testDetails);
                return; // Stop execution immediately
            } else {
                System.out.println("✅ Admin dashboard loaded successfully");
            }
            
            // Step 3: Test admin navigation
            System.out.println("Step 3: Testing admin navigation...");
            
            // Test Patients page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'patients.php')]"), "Patients link")) {
                adminDashboardPage.clickPatients();
                takeScreenshot("03_admin_patients_page");
                
                boolean patientsPageLoaded = verifyPageLoaded("Patients", "admin/patients.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'Patients')]"), "Patients page title");
                
                if (!patientsPageLoaded) {
                    testPassed = false;
                    testDetails += "Patients page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Patients link not clickable; ";
            }
            
            // Test Doctors page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'doctors.php')]"), "Doctors link")) {
                adminDashboardPage.clickDoctors();
                takeScreenshot("04_admin_doctors_page");
                
                boolean doctorsPageLoaded = verifyPageLoaded("Doctors", "admin/doctors.php") &&
                                          verifyElementPresent(By.xpath("//h1[contains(text(), 'Doctors')]"), "Doctors page title");
                
                if (!doctorsPageLoaded) {
                    testPassed = false;
                    testDetails += "Doctors page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Doctors link not clickable; ";
            }
            
            // Test Appointments page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'appointments.php')]"), "Appointments link")) {
                adminDashboardPage.clickAppointments();
                takeScreenshot("05_admin_appointments_page");
                
                boolean appointmentsPageLoaded = verifyPageLoaded("Appointments", "admin/appointments.php") &&
                                               verifyElementPresent(By.xpath("//h1[contains(text(), 'Appointments')]"), "Appointments page title");
                
                if (!appointmentsPageLoaded) {
                    testPassed = false;
                    testDetails += "Appointments page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Appointments link not clickable; ";
            }
            
            // Test Reports page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'reports.php')]"), "Reports link")) {
                adminDashboardPage.clickReports();
                takeScreenshot("06_admin_reports_page");
                
                boolean reportsPageLoaded = verifyPageLoaded("Reports", "admin/reports.php") &&
                                          verifyElementPresent(By.xpath("//h1[contains(text(), 'Reports')]"), "Reports page title");
                
                if (!reportsPageLoaded) {
                    testPassed = false;
                    testDetails += "Reports page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Reports link not clickable; ";
            }
            
            // Step 4: Test logout
            System.out.println("Step 4: Testing admin logout...");
            loginPage.logout();
            takeScreenshot("07_admin_logged_out");
            
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout");
            
            if (!loggedOut) {
                testPassed = false;
                testDetails += "Logout not successful; ";
            }
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_admin_workflow");
        }
        
        logTestResult("Admin Complete Workflow", testPassed, testDetails);
        Assert.assertTrue(testPassed, "Admin workflow failed: " + testDetails);
    }
    
    @Test(description = "Test complete Doctor workflow with UI verification")
    @Description("Test doctor login, dashboard access, and all doctor functionalities")
    @Severity(SeverityLevel.CRITICAL)
    public void testDoctorCompleteWorkflow() {
        System.out.println("🔍 Testing Doctor Complete Workflow...");
        boolean testPassed = true;
        String testDetails = "";
        
        try {
            // Step 1: Login as doctor
            System.out.println("Step 1: Logging in as doctor...");
            loginPage.navigateToLogin();
            loginPage.login("doctor@hms.com", "doctor123");
            takeScreenshot("01_doctor_logged_in");
            
            // Verify doctor dashboard loaded
            boolean doctorDashboardLoaded = verifyPageLoaded("Doctor Dashboard", "doctor/dashboard.php") &&
                                          verifyElementPresent(By.xpath("//h1[contains(text(), 'Doctor Dashboard')]"), "Doctor Dashboard title");
            
            if (!doctorDashboardLoaded) {
                testPassed = false;
                testDetails += "Doctor dashboard not loaded; ";
            }
            
            // Step 2: Test doctor navigation
            System.out.println("Step 2: Testing doctor navigation...");
            
            // Test My Patients page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'patients.php')]"), "My Patients link")) {
                doctorDashboardPage.clickMyPatients();
                takeScreenshot("02_doctor_patients_page");
                
                boolean patientsPageLoaded = verifyPageLoaded("My Patients", "doctor/patients.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'My Patients')]"), "My Patients page title");
                
                if (!patientsPageLoaded) {
                    testPassed = false;
                    testDetails += "My Patients page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "My Patients link not clickable; ";
            }
            
            // Test Appointments page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'appointments.php')]"), "Appointments link")) {
                doctorDashboardPage.clickAppointments();
                takeScreenshot("03_doctor_appointments_page");
                
                boolean appointmentsPageLoaded = verifyPageLoaded("Appointments", "doctor/appointments.php") &&
                                               verifyElementPresent(By.xpath("//h1[contains(text(), 'Appointments')]"), "Appointments page title");
                
                if (!appointmentsPageLoaded) {
                    testPassed = false;
                    testDetails += "Appointments page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Appointments link not clickable; ";
            }
            
            // Test Medical Records page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'medical_records.php')]"), "Medical Records link")) {
                doctorDashboardPage.clickMedicalRecords();
                takeScreenshot("04_doctor_medical_records_page");
                
                boolean medicalRecordsPageLoaded = verifyPageLoaded("Medical Records", "doctor/medical_records.php") &&
                                                 verifyElementPresent(By.xpath("//h1[contains(text(), 'Medical Records')]"), "Medical Records page title");
                
                if (!medicalRecordsPageLoaded) {
                    testPassed = false;
                    testDetails += "Medical Records page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Medical Records link not clickable; ";
            }
            
            // Step 3: Test logout
            System.out.println("Step 3: Testing doctor logout...");
            loginPage.logout();
            takeScreenshot("05_doctor_logged_out");
            
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout");
            
            if (!loggedOut) {
                testPassed = false;
                testDetails += "Logout not successful; ";
            }
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_doctor_workflow");
        }
        
        logTestResult("Doctor Complete Workflow", testPassed, testDetails);
        Assert.assertTrue(testPassed, "Doctor workflow failed: " + testDetails);
    }
    
    @Test(description = "Test complete Patient workflow with UI verification")
    @Description("Test patient login, dashboard access, and all patient functionalities")
    @Severity(SeverityLevel.CRITICAL)
    public void testPatientCompleteWorkflow() {
        System.out.println("🔍 Testing Patient Complete Workflow...");
        boolean testPassed = true;
        String testDetails = "";
        
        try {
            // Step 1: Login as patient
            System.out.println("Step 1: Logging in as patient...");
            loginPage.navigateToLogin();
            loginPage.login("patient@hms.com", "patient123");
            takeScreenshot("01_patient_logged_in");
            
            // Verify patient dashboard loaded
            boolean patientDashboardLoaded = verifyPageLoaded("Patient Dashboard", "patient/dashboard.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'Patient Dashboard')]"), "Patient Dashboard title");
            
            if (!patientDashboardLoaded) {
                testPassed = false;
                testDetails += "Patient dashboard not loaded; ";
            }
            
            // Step 2: Test patient navigation
            System.out.println("Step 2: Testing patient navigation...");
            
            // Test My Appointments page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'appointments.php')]"), "My Appointments link")) {
                patientDashboardPage.clickMyAppointments();
                takeScreenshot("02_patient_appointments_page");
                
                boolean appointmentsPageLoaded = verifyPageLoaded("My Appointments", "patient/appointments.php") &&
                                               verifyElementPresent(By.xpath("//h1[contains(text(), 'My Appointments')]"), "My Appointments page title");
                
                if (!appointmentsPageLoaded) {
                    testPassed = false;
                    testDetails += "My Appointments page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "My Appointments link not clickable; ";
            }
            
            // Test Medical Records page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'medical_records.php')]"), "Medical Records link")) {
                patientDashboardPage.clickMedicalRecords();
                takeScreenshot("03_patient_medical_records_page");
                
                boolean medicalRecordsPageLoaded = verifyPageLoaded("Medical Records", "patient/medical_records.php") &&
                                                 verifyElementPresent(By.xpath("//h1[contains(text(), 'Medical Records')]"), "Medical Records page title");
                
                if (!medicalRecordsPageLoaded) {
                    testPassed = false;
                    testDetails += "Medical Records page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Medical Records link not clickable; ";
            }
            
            // Test Billing page
            if (verifyElementClickable(By.xpath("//a[contains(@href, 'billing.php')]"), "Billing link")) {
                patientDashboardPage.clickBilling();
                takeScreenshot("04_patient_billing_page");
                
                boolean billingPageLoaded = verifyPageLoaded("Billing", "patient/billing.php") &&
                                          verifyElementPresent(By.xpath("//h1[contains(text(), 'Billing')]"), "Billing page title");
                
                if (!billingPageLoaded) {
                    testPassed = false;
                    testDetails += "Billing page not loaded; ";
                }
            } else {
                testPassed = false;
                testDetails += "Billing link not clickable; ";
            }
            
            // Step 3: Test logout
            System.out.println("Step 3: Testing patient logout...");
            loginPage.logout();
            takeScreenshot("05_patient_logged_out");
            
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout");
            
            if (!loggedOut) {
                testPassed = false;
                testDetails += "Logout not successful; ";
            }
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_patient_workflow");
        }
        
        logTestResult("Patient Complete Workflow", testPassed, testDetails);
        Assert.assertTrue(testPassed, "Patient workflow failed: " + testDetails);
    }
    
    @Test(description = "Test role-based access control")
    @Description("Verify that users can only access their authorized pages")
    @Severity(SeverityLevel.CRITICAL)
    public void testRoleBasedAccessControl() {
        System.out.println("🔍 Testing Role-Based Access Control...");
        boolean testPassed = true;
        String testDetails = "";
        
        try {
            // Test admin access to admin pages
            System.out.println("Testing admin access to admin pages...");
            loginPage.navigateToLogin();
            loginPage.login("admin@hms.com", "admin123");
            
            boolean adminCanAccessAdminPages = verifyRoleBasedAccess("Admin", "admin/dashboard.php") &&
                                             verifyRoleBasedAccess("Admin", "admin/patients.php") &&
                                             verifyRoleBasedAccess("Admin", "admin/doctors.php");
            
            if (!adminCanAccessAdminPages) {
                testPassed = false;
                testDetails += "Admin cannot access admin pages; ";
            }
            
            // Test doctor access restrictions
            System.out.println("Testing doctor access restrictions...");
            loginPage.logout();
            loginPage.login("doctor@hms.com", "doctor123");
            
            // Doctor should not be able to access admin pages
            driver.get(baseUrl + "/admin/dashboard.php");
            Thread.sleep(2000);
            String currentUrl = driver.getCurrentUrl();
            if (currentUrl.contains("admin/dashboard.php")) {
                testPassed = false;
                testDetails += "Doctor can access admin pages (should be restricted); ";
            } else {
                System.out.println("✅ Doctor correctly restricted from admin pages");
            }
            
            // Test patient access restrictions
            System.out.println("Testing patient access restrictions...");
            loginPage.logout();
            loginPage.login("patient@hms.com", "patient123");
            
            // Patient should not be able to access admin or doctor pages
            driver.get(baseUrl + "/admin/dashboard.php");
            Thread.sleep(2000);
            currentUrl = driver.getCurrentUrl();
            if (currentUrl.contains("admin/dashboard.php")) {
                testPassed = false;
                testDetails += "Patient can access admin pages (should be restricted); ";
            } else {
                System.out.println("✅ Patient correctly restricted from admin pages");
            }
            
            driver.get(baseUrl + "/doctor/dashboard.php");
            Thread.sleep(2000);
            currentUrl = driver.getCurrentUrl();
            if (currentUrl.contains("doctor/dashboard.php")) {
                testPassed = false;
                testDetails += "Patient can access doctor pages (should be restricted); ";
            } else {
                System.out.println("✅ Patient correctly restricted from doctor pages");
            }
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_role_based_access");
        }
        
        logTestResult("Role-Based Access Control", testPassed, testDetails);
        Assert.assertTrue(testPassed, "Role-based access control failed: " + testDetails);
    }
}
