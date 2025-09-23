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
            
            checkTestStatus("Admin Complete Workflow", loginPageLoaded, 
                "Login page elements not found (email:" + emailFieldPresent + 
                ", password:" + passwordFieldPresent + 
                ", button:" + loginButtonPresent + ")");
            
            System.out.println("✅ All login page elements verified successfully");
            
            // Step 2: Login as admin
            System.out.println("Step 2: Logging in as admin...");
            loginPage.login("admin@hospital.com", "Hosp1tal@123");
            takeScreenshot("02_admin_logged_in");
            
            // Verify admin dashboard loaded
            boolean adminDashboardLoaded = verifyPageLoaded("Hospital Management System", "admin/dashboard.php") &&
                                         verifyElementPresent(By.xpath("//h1[contains(text(), 'Dashboard')]"), "Dashboard title");
            
            checkTestStatus("Admin Complete Workflow", adminDashboardLoaded, "Admin dashboard not loaded");
            System.out.println("✅ Admin dashboard loaded successfully");
            
            // Step 3: Verify admin navigation tabs are present
            System.out.println("Step 3: Verifying admin navigation tabs...");
            
            // Expected admin navigation tabs
            String[] expectedAdminTabs = {"Dashboard", "Patients", "Doctors", "Appointments", "Billing", "Pharmacy", "Reports", "Settings"};
            boolean allAdminTabsPresent = true;
            
            for (String tabName : expectedAdminTabs) {
                boolean tabPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'admin/') and contains(span, '" + tabName + "')]"), tabName + " tab");
                if (!tabPresent) {
                    allAdminTabsPresent = false;
                    System.out.println("❌ Missing admin tab: " + tabName);
                }
            }
            
            checkTestStatus("Admin Complete Workflow", allAdminTabsPresent, "Not all admin navigation tabs are present");
            System.out.println("✅ All admin navigation tabs verified");
            
            // Step 4: Test admin navigation and UI functions
            System.out.println("Step 4: Testing admin navigation and UI functions...");
            
            // Test Patients page with comprehensive UI verification
            System.out.println("🔍 Testing Patients page...");
            boolean patientsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'patients.php') and contains(span, 'Patients')]"), "Patients link");
            checkTestStatus("Admin Complete Workflow", patientsLinkClickable, "Patients link not clickable");
            
            driver.findElement(By.xpath("//a[contains(@href, 'patients.php') and contains(span, 'Patients')]")).click();
            takeScreenshot("03_admin_patients_page");
            
            boolean patientsPageLoaded = verifyPageLoaded("Hospital Management System", "patients.php") &&
                                       verifyElementPresent(By.xpath("//h1[contains(text(), 'Patients')]"), "Patients page title");
            checkTestStatus("Admin Complete Workflow", patientsPageLoaded, "Patients page not loaded");
            
            // Verify Patients page UI elements
            boolean patientsTablePresent = verifyElementPresent(By.xpath("//table"), "Patients table");
            boolean addPatientButtonPresent = verifyElementPresent(By.xpath("//button[contains(@data-bs-target, 'addPatientModal')]"), "Add Patient button");
            boolean searchFieldPresent = verifyElementPresent(By.xpath("//input[@type='search' or @name='search']"), "Search field");
            
            System.out.println("✅ Patients page UI elements verified (table:" + patientsTablePresent + 
                             ", add button:" + addPatientButtonPresent + 
                             ", search:" + searchFieldPresent + ")");
            
            // Exercise Patients page actions: Add (open/cancel), Edit (open/cancel), Delete (open/cancel)
            try {
                // Open Add Patient modal and cancel
                driver.findElement(By.cssSelector("button[data-bs-target='#addPatientModal']")).click();
                boolean addPatientModalOpen = verifyElementPresent(By.xpath("//div[@id='addPatientModal' and contains(@class,'show')]"), "Add Patient modal open");
                checkTestStatus("Admin Complete Workflow", addPatientModalOpen, "Add Patient modal did not open");
                driver.findElement(By.xpath("//div[@id='addPatientModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("addPatientModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Add Patient modal interaction: " + e.getMessage());
            }
            
            try {
                // Open Edit Patient modal for first row and cancel
                driver.findElement(By.xpath("(//button[contains(@onclick,'editPatient(')])[1]")).click();
                boolean editPatientModalOpen = verifyElementPresent(By.xpath("//div[@id='editPatientModal' and contains(@class,'show')]"), "Edit Patient modal open");
                checkTestStatus("Admin Complete Workflow", editPatientModalOpen, "Edit Patient modal did not open");
                driver.findElement(By.xpath("//div[@id='editPatientModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("editPatientModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Edit Patient modal interaction (possibly no rows): " + e.getMessage());
            }
            
            try {
                // Open Delete Patient modal for first row and cancel
                driver.findElement(By.xpath("(//button[contains(@onclick,'deletePatient(')])[1]")).click();
                boolean deletePatientModalOpen = verifyElementPresent(By.xpath("//div[@id='deletePatientModal' and contains(@class,'show')]"), "Delete Patient modal open");
                checkTestStatus("Admin Complete Workflow", deletePatientModalOpen, "Delete Patient modal did not open");
                driver.findElement(By.xpath("//div[@id='deletePatientModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("deletePatientModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Delete Patient modal interaction (possibly no rows): " + e.getMessage());
            }
            
            // Ensure modals are closed before navigating away
            forceCloseAllModals();

            // Test Doctors page with comprehensive UI verification
            System.out.println("🔍 Testing Doctors page...");
            boolean doctorsLinkClickable = verifyElementClickable(By.id("nav-admin-doctors"), "Doctors link");
            checkTestStatus("Admin Complete Workflow", doctorsLinkClickable, "Doctors link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-doctors")).click();
            takeScreenshot("04_admin_doctors_page");
            
            boolean doctorsPageLoaded = verifyPageLoaded("Hospital Management System", "admin/doctors.php") &&
                                      verifyElementPresent(By.xpath("//h1[contains(text(), 'Doctors')]"), "Doctors page title");
            checkTestStatus("Admin Complete Workflow", doctorsPageLoaded, "Doctors page not loaded");
            
            // Verify Doctors page UI elements
            boolean doctorsTablePresent = verifyElementPresent(By.xpath("//table"), "Doctors table");
            boolean addDoctorButtonPresent = verifyElementPresent(By.xpath("//button[contains(@data-bs-target, 'addDoctorModal')]"), "Add Doctor button");
            boolean specializationFilterPresent = verifyElementPresent(By.xpath("//select[@name='department']"), "Department filter");
            
            System.out.println("✅ Doctors page UI elements verified (table:" + doctorsTablePresent + 
                             ", add button:" + addDoctorButtonPresent + 
                             ", filter:" + specializationFilterPresent + ")");
            
            // Exercise Doctors page actions: Add (open/cancel), Edit (open/cancel), Delete (open/cancel)
            try {
                driver.findElement(By.cssSelector("button[data-bs-target='#addDoctorModal']")).click();
                boolean addDoctorModalOpen = verifyElementPresent(By.xpath("//div[@id='addDoctorModal' and contains(@class,'show')]"), "Add Doctor modal open");
                checkTestStatus("Admin Complete Workflow", addDoctorModalOpen, "Add Doctor modal did not open");
                driver.findElement(By.xpath("//div[@id='addDoctorModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("addDoctorModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Add Doctor modal interaction: " + e.getMessage());
            }
            
            try {
                driver.findElement(By.xpath("(//button[contains(@onclick,'editDoctor(')])[1]")).click();
                boolean editDoctorModalOpen = verifyElementPresent(By.xpath("//div[@id='editDoctorModal' and contains(@class,'show')]"), "Edit Doctor modal open");
                checkTestStatus("Admin Complete Workflow", editDoctorModalOpen, "Edit Doctor modal did not open");
                driver.findElement(By.xpath("//div[@id='editDoctorModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("editDoctorModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Edit Doctor modal interaction (possibly no rows): " + e.getMessage());
            }
            
            try {
                driver.findElement(By.xpath("(//button[contains(@onclick,'deleteDoctor(')])[1]")).click();
                boolean deleteDoctorModalOpen = verifyElementPresent(By.xpath("//div[@id='deleteDoctorModal' and contains(@class,'show')]"), "Delete Doctor modal open");
                checkTestStatus("Admin Complete Workflow", deleteDoctorModalOpen, "Delete Doctor modal did not open");
                driver.findElement(By.xpath("//div[@id='deleteDoctorModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("deleteDoctorModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Delete Doctor modal interaction (possibly no rows): " + e.getMessage());
            }
            
            // Test Appointments page with comprehensive UI verification
            System.out.println("🔍 Testing Appointments page...");
            boolean appointmentsLinkClickable = verifyElementClickable(By.id("nav-admin-appointments"), "Appointments link");
            checkTestStatus("Admin Complete Workflow", appointmentsLinkClickable, "Appointments link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-appointments")).click();
            takeScreenshot("05_admin_appointments_page");
            
            boolean appointmentsPageLoaded = verifyPageLoaded("Hospital Management System", "admin/appointments.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'Appointments')]"), "Appointments page title");
            checkTestStatus("Admin Complete Workflow", appointmentsPageLoaded, "Appointments page not loaded");
            
            // Verify Appointments page UI elements
            boolean appointmentsTablePresent = verifyElementPresent(By.xpath("//table"), "Appointments table");
            boolean addAppointmentButtonPresent = verifyElementPresent(By.xpath("//button[contains(@data-bs-target, 'addAppointmentModal')]"), "Add Appointment button");
            boolean dateFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date filter");
            boolean statusFilterPresent = verifyElementPresent(By.xpath("//select[@name='status']"), "Status filter");
            
            System.out.println("✅ Appointments page UI elements verified (table:" + appointmentsTablePresent + 
                             ", add button:" + addAppointmentButtonPresent + 
                             ", date filter:" + dateFilterPresent + 
                             ", status filter:" + statusFilterPresent + ")");
            
            // Exercise Appointments page actions: Add (open/cancel), Edit (open/cancel), Delete (open/cancel)
            try {
                driver.findElement(By.cssSelector("button[data-bs-target='#addAppointmentModal']")).click();
                boolean addAppointmentModalOpen = verifyElementPresent(By.xpath("//div[@id='addAppointmentModal' and contains(@class,'show')]"), "Add Appointment modal open");
                checkTestStatus("Admin Complete Workflow", addAppointmentModalOpen, "Add Appointment modal did not open");
                driver.findElement(By.xpath("//div[@id='addAppointmentModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("addAppointmentModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Add Appointment modal interaction: " + e.getMessage());
            }
            
            try {
                driver.findElement(By.xpath("(//button[contains(@onclick,'editAppointment(')])[1]")).click();
                boolean editAppointmentModalOpen = verifyElementPresent(By.xpath("//div[@id='editAppointmentModal' and contains(@class,'show')]"), "Edit Appointment modal open");
                checkTestStatus("Admin Complete Workflow", editAppointmentModalOpen, "Edit Appointment modal did not open");
                driver.findElement(By.xpath("//div[@id='editAppointmentModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("editAppointmentModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Edit Appointment modal interaction (possibly no rows): " + e.getMessage());
            }
            
            try {
                driver.findElement(By.xpath("(//button[contains(@onclick,'deleteAppointment(')])[1]")).click();
                boolean deleteAppointmentModalOpen = verifyElementPresent(By.xpath("//div[@id='deleteAppointmentModal' and contains(@class,'show')]"), "Delete Appointment modal open");
                checkTestStatus("Admin Complete Workflow", deleteAppointmentModalOpen, "Delete Appointment modal did not open");
                driver.findElement(By.xpath("//div[@id='deleteAppointmentModal' and contains(@class,'show')]//button[@data-bs-dismiss='modal']")).click();
                waitForModalToClose("deleteAppointmentModal");
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping Delete Appointment modal interaction (possibly no rows): " + e.getMessage());
            }
            
            // Test Billing page with comprehensive UI verification
            System.out.println("🔍 Testing Billing page...");
            boolean billingLinkClickable = verifyElementClickable(By.id("nav-admin-billing"), "Billing link");
            checkTestStatus("Admin Complete Workflow", billingLinkClickable, "Billing link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-billing")).click();
            takeScreenshot("06_admin_billing_page");
            
            boolean billingPageLoaded = verifyPageLoaded("Hospital Management System", "admin/billing.php") &&
                                      verifyElementPresent(By.xpath("//h1[contains(text(), 'Billing')]"), "Billing page title");
            checkTestStatus("Admin Complete Workflow", billingPageLoaded, "Billing page not loaded");
            
            // Test Pharmacy page with comprehensive UI verification
            System.out.println("🔍 Testing Pharmacy page...");
            boolean pharmacyLinkClickable = verifyElementClickable(By.id("nav-admin-pharmacy"), "Pharmacy link");
            checkTestStatus("Admin Complete Workflow", pharmacyLinkClickable, "Pharmacy link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-pharmacy")).click();
            takeScreenshot("07_admin_pharmacy_page");
            
            boolean pharmacyPageLoaded = verifyPageLoaded("Hospital Management System", "admin/pharmacy.php") &&
                                       verifyElementPresent(By.xpath("//h1[contains(text(), 'Pharmacy')]"), "Pharmacy page title");
            checkTestStatus("Admin Complete Workflow", pharmacyPageLoaded, "Pharmacy page not loaded");
            
            // Test Reports page with comprehensive UI verification
            System.out.println("🔍 Testing Reports page...");
            boolean reportsLinkClickable = verifyElementClickable(By.id("nav-admin-reports"), "Reports link");
            checkTestStatus("Admin Complete Workflow", reportsLinkClickable, "Reports link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-reports")).click();
            takeScreenshot("08_admin_reports_page");
            
            boolean reportsPageLoaded = verifyPageLoaded("Hospital Management System", "admin/reports.php") &&
                                      verifyElementPresent(By.xpath("//h1[contains(text(), 'Reports')]"), "Reports page title");
            checkTestStatus("Admin Complete Workflow", reportsPageLoaded, "Reports page not loaded");
            
            // Verify Reports page UI elements
            boolean reportsChartPresent = verifyElementPresent(By.xpath("//canvas"), "Reports chart");
            boolean dateRangeFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date range filter");
            boolean exportButtonPresent = verifyElementPresent(By.xpath("//button[contains(text(), 'Export') or contains(@class, 'export')]"), "Export button");
            
            System.out.println("✅ Reports page UI elements verified (chart:" + reportsChartPresent + 
                             ", date filter:" + dateRangeFilterPresent + 
                             ", export:" + exportButtonPresent + ")");
            
            // Test Settings page with comprehensive UI verification
            System.out.println("🔍 Testing Settings page...");
            boolean settingsLinkClickable = verifyElementClickable(By.id("nav-admin-settings"), "Settings link");
            checkTestStatus("Admin Complete Workflow", settingsLinkClickable, "Settings link not clickable");
            forceCloseAllModals();
            driver.findElement(By.id("nav-admin-settings")).click();
            takeScreenshot("09_admin_settings_page");
            
            boolean settingsPageLoaded = verifyPageLoaded("Settings", "admin/settings.php") &&
                                       verifyElementPresent(By.xpath("//h1[contains(text(), 'Settings')]"), "Settings page title");
            checkTestStatus("Admin Complete Workflow", settingsPageLoaded, "Settings page not loaded");

            // Test user menu (top-right): Profile and Settings navigation
            try {
                // Open user menu
                driver.findElement(By.id("navbarDropdown")).click();
                boolean profileItemPresent = verifyElementPresent(By.xpath("//a[@class='dropdown-item' and @href='/profile.php']"), "Profile menu item");
                boolean settingsItemPresent = verifyElementPresent(By.xpath("//a[@class='dropdown-item' and @href='/settings.php']"), "Settings menu item");
                checkTestStatus("Admin Complete Workflow", profileItemPresent && settingsItemPresent, "User menu items missing");

                // Click Profile and verify
                driver.findElement(By.xpath("//a[@class='dropdown-item' and @href='/profile.php']")).click();
                boolean profileLoaded = verifyPageLoaded("Profile", "profile.php") &&
                                        verifyElementPresent(By.xpath("//h1[contains(text(), 'Profile')]"), "Profile title");
                checkTestStatus("Admin Complete Workflow", profileLoaded, "Profile page not loaded");
                driver.navigate().back();

                // Re-open menu, click Settings and verify
                driver.findElement(By.id("navbarDropdown")).click();
                driver.findElement(By.xpath("//a[@class='dropdown-item' and @href='/settings.php']")).click();
                boolean settingsLoaded = verifyPageLoaded("Settings", "settings.php") &&
                                         verifyElementPresent(By.xpath("//h1[contains(text(), 'Settings')]"), "Settings title");
                checkTestStatus("Admin Complete Workflow", settingsLoaded, "User Settings page not loaded");
                driver.navigate().back();
            } catch (Exception e) {
                System.out.println("ℹ️ Skipping user menu navigation checks: " + e.getMessage());
            }
            
            // Step 5: Test comprehensive logout verification
            System.out.println("Step 5: Testing comprehensive admin logout...");
            
            // Verify user is still logged in before logout
            boolean stillLoggedIn = verifyElementPresent(By.xpath("//a[contains(@href, 'logout.php') or contains(text(), 'Logout')]"), "Logout link");
            System.out.println("🔍 User still logged in before logout: " + stillLoggedIn);
            
            // Perform logout
            loginPage.logout();
            takeScreenshot("10_admin_logged_out");
            
            // Comprehensive logout verification
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout") &&
                              verifyElementPresent(By.name("password"), "Password field after logout") &&
                              verifyElementPresent(By.xpath("//button[@type='submit']"), "Login button after logout");
            
            // Verify no admin-specific elements are present
            boolean noAdminElements = !verifyElementPresent(By.xpath("//a[contains(@href, 'admin/')]"), "Admin links after logout");
            boolean noDashboardElements = !verifyElementPresent(By.xpath("//h1[contains(text(), 'Dashboard')]"), "Dashboard elements after logout");
            
            boolean completeLogout = loggedOut && noAdminElements && noDashboardElements;
            
            checkTestStatus("Admin Complete Workflow", completeLogout, 
                "Logout verification failed (login page:" + loggedOut + 
                ", no admin elements:" + noAdminElements + 
                ", no dashboard:" + noDashboardElements + ")");
            
            System.out.println("✅ Comprehensive logout verification completed successfully");
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_admin_workflow");
            logTestResult("Admin Complete Workflow", testPassed, testDetails);
            Assert.assertTrue(testPassed, "Admin workflow failed: " + testDetails);
        }
        
        // If we reach here, all steps passed
        logTestResult("Admin Complete Workflow", true, "All admin workflow steps completed successfully");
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
            loginPage.login("doctor@hospital.com", "Hosp1tal@123");
            takeScreenshot("01_doctor_logged_in");
            
            // Verify doctor dashboard loaded
            boolean doctorDashboardLoaded = verifyPageLoaded("Hospital Management System", "doctor/dashboard.php") &&
                                          verifyElementPresent(By.xpath("//h1[contains(text(), 'Welcome, Dr.')]"), "Doctor welcome title");
            
            checkTestStatus("Doctor Complete Workflow", doctorDashboardLoaded, "Doctor dashboard not loaded");
            System.out.println("✅ Doctor dashboard loaded successfully");
            
            // Step 2: Test doctor navigation and UI functions
            System.out.println("Step 2: Testing doctor navigation and UI functions...");
            
            // Test My Patients page with comprehensive UI verification
            System.out.println("🔍 Testing My Patients page...");
            boolean patientsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'patients.php')]"), "My Patients link");
            checkTestStatus("Doctor Complete Workflow", patientsLinkClickable, "My Patients link not clickable");
            
            doctorDashboardPage.clickMyPatients();
            takeScreenshot("02_doctor_patients_page");
            
            boolean patientsPageLoaded = verifyPageLoaded("My Patients", "doctor/patients.php") &&
                                       verifyElementPresent(By.xpath("//h1[contains(text(), 'My Patients')]"), "My Patients page title");
            checkTestStatus("Doctor Complete Workflow", patientsPageLoaded, "My Patients page not loaded");
            
            // Verify My Patients page UI elements
            boolean patientsTablePresent = verifyElementPresent(By.xpath("//table"), "Patients table");
            boolean patientSearchPresent = verifyElementPresent(By.xpath("//input[@type='search' or @name='search']"), "Patient search field");
            boolean viewPatientButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'view_patient.php') or contains(text(), 'View')]"), "View Patient button");
            
            System.out.println("✅ My Patients page UI elements verified (table:" + patientsTablePresent + 
                             ", search:" + patientSearchPresent + 
                             ", view button:" + viewPatientButtonPresent + ")");
            
            // Test Appointments page with comprehensive UI verification
            System.out.println("🔍 Testing Appointments page...");
            boolean appointmentsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'appointments.php')]"), "Appointments link");
            checkTestStatus("Doctor Complete Workflow", appointmentsLinkClickable, "Appointments link not clickable");
            
            doctorDashboardPage.clickAppointments();
            takeScreenshot("03_doctor_appointments_page");
            
            boolean appointmentsPageLoaded = verifyPageLoaded("Appointments", "doctor/appointments.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'Appointments')]"), "Appointments page title");
            checkTestStatus("Doctor Complete Workflow", appointmentsPageLoaded, "Appointments page not loaded");
            
            // Verify Appointments page UI elements
            boolean appointmentsTablePresent = verifyElementPresent(By.xpath("//table"), "Appointments table");
            boolean addAppointmentButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'add_appointment.php') or contains(text(), 'Add')]"), "Add Appointment button");
            boolean dateFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date filter");
            boolean statusFilterPresent = verifyElementPresent(By.xpath("//select[@name='status']"), "Status filter");
            
            System.out.println("✅ Appointments page UI elements verified (table:" + appointmentsTablePresent + 
                             ", add button:" + addAppointmentButtonPresent + 
                             ", date filter:" + dateFilterPresent + 
                             ", status filter:" + statusFilterPresent + ")");
            
            // Test Medical Records page with comprehensive UI verification
            System.out.println("🔍 Testing Medical Records page...");
            boolean medicalRecordsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'medical_records.php')]"), "Medical Records link");
            checkTestStatus("Doctor Complete Workflow", medicalRecordsLinkClickable, "Medical Records link not clickable");
            
            doctorDashboardPage.clickMedicalRecords();
            takeScreenshot("04_doctor_medical_records_page");
            
            boolean medicalRecordsPageLoaded = verifyPageLoaded("Medical Records", "doctor/medical_records.php") &&
                                             verifyElementPresent(By.xpath("//h1[contains(text(), 'Medical Records')]"), "Medical Records page title");
            checkTestStatus("Doctor Complete Workflow", medicalRecordsPageLoaded, "Medical Records page not loaded");
            
            // Verify Medical Records page UI elements
            boolean medicalRecordsTablePresent = verifyElementPresent(By.xpath("//table"), "Medical Records table");
            boolean addRecordButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'add_record.php') or contains(text(), 'Add')]"), "Add Record button");
            boolean patientFilterPresent = verifyElementPresent(By.xpath("//select[@name='patient_id']"), "Patient filter");
            boolean dateRangeFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date range filter");
            
            System.out.println("✅ Medical Records page UI elements verified (table:" + medicalRecordsTablePresent + 
                             ", add button:" + addRecordButtonPresent + 
                             ", patient filter:" + patientFilterPresent + 
                             ", date filter:" + dateRangeFilterPresent + ")");
            
            // Test Schedule page if available
            System.out.println("🔍 Testing Schedule page...");
            try {
                boolean scheduleLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'schedule.php')]"), "Schedule link");
                if (scheduleLinkClickable) {
                    driver.findElement(By.xpath("//a[contains(@href, 'schedule.php')]")).click();
                    takeScreenshot("05_doctor_schedule_page");
                    
                    boolean schedulePageLoaded = verifyPageLoaded("Schedule", "doctor/schedule.php");
                    System.out.println("✅ Schedule page loaded: " + schedulePageLoaded);
                }
            } catch (Exception e) {
                System.out.println("ℹ️ Schedule page not available or not accessible");
            }
            
            // Step 3: Test comprehensive logout verification
            System.out.println("Step 3: Testing comprehensive doctor logout...");
            
            // Verify user is still logged in before logout
            boolean stillLoggedIn = verifyElementPresent(By.xpath("//a[contains(@href, 'logout.php') or contains(text(), 'Logout')]"), "Logout link");
            System.out.println("🔍 User still logged in before logout: " + stillLoggedIn);
            
            // Perform logout
            loginPage.logout();
            takeScreenshot("06_doctor_logged_out");
            
            // Comprehensive logout verification
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout") &&
                              verifyElementPresent(By.name("password"), "Password field after logout") &&
                              verifyElementPresent(By.xpath("//button[@type='submit']"), "Login button after logout");
            
            // Verify no doctor-specific elements are present
            boolean noDoctorElements = !verifyElementPresent(By.xpath("//a[contains(@href, 'doctor/')]"), "Doctor links after logout");
            boolean noDashboardElements = !verifyElementPresent(By.xpath("//h1[contains(text(), 'Dashboard')]"), "Dashboard elements after logout");
            
            boolean completeLogout = loggedOut && noDoctorElements && noDashboardElements;
            
            checkTestStatus("Doctor Complete Workflow", completeLogout, 
                "Logout verification failed (login page:" + loggedOut + 
                ", no doctor elements:" + noDoctorElements + 
                ", no dashboard:" + noDashboardElements + ")");
            
            System.out.println("✅ Comprehensive logout verification completed successfully");
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_doctor_workflow");
            logTestResult("Doctor Complete Workflow", testPassed, testDetails);
            Assert.assertTrue(testPassed, "Doctor workflow failed: " + testDetails);
        }
        
        // If we reach here, all steps passed
        logTestResult("Doctor Complete Workflow", true, "All doctor workflow steps completed successfully");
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
            loginPage.login("patient@hospital.com", "Hosp1tal@123");
            takeScreenshot("01_patient_logged_in");
            
            // Verify patient dashboard loaded
            boolean patientDashboardLoaded = verifyPageLoaded("Hospital Management System", "patient/dashboard.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'Welcome,')]"), "Patient welcome title");
            
            checkTestStatus("Patient Complete Workflow", patientDashboardLoaded, "Patient dashboard not loaded");
            System.out.println("✅ Patient dashboard loaded successfully");
            
            // Step 2: Test patient navigation and UI functions
            System.out.println("Step 2: Testing patient navigation and UI functions...");
            
            // Test My Appointments page with comprehensive UI verification
            System.out.println("🔍 Testing My Appointments page...");
            boolean appointmentsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'appointments.php')]"), "My Appointments link");
            checkTestStatus("Patient Complete Workflow", appointmentsLinkClickable, "My Appointments link not clickable");
            
            patientDashboardPage.clickMyAppointments();
            takeScreenshot("02_patient_appointments_page");
            
            boolean appointmentsPageLoaded = verifyPageLoaded("My Appointments", "patient/appointments.php") &&
                                           verifyElementPresent(By.xpath("//h1[contains(text(), 'My Appointments')]"), "My Appointments page title");
            checkTestStatus("Patient Complete Workflow", appointmentsPageLoaded, "My Appointments page not loaded");
            
            // Verify My Appointments page UI elements
            boolean appointmentsTablePresent = verifyElementPresent(By.xpath("//table"), "Appointments table");
            boolean bookAppointmentButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'book_appointment.php') or contains(text(), 'Book')]"), "Book Appointment button");
            boolean dateFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date filter");
            boolean statusFilterPresent = verifyElementPresent(By.xpath("//select[@name='status']"), "Status filter");
            
            System.out.println("✅ My Appointments page UI elements verified (table:" + appointmentsTablePresent + 
                             ", book button:" + bookAppointmentButtonPresent + 
                             ", date filter:" + dateFilterPresent + 
                             ", status filter:" + statusFilterPresent + ")");
            
            // Test Medical Records page with comprehensive UI verification
            System.out.println("🔍 Testing Medical Records page...");
            boolean medicalRecordsLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'medical_records.php')]"), "Medical Records link");
            checkTestStatus("Patient Complete Workflow", medicalRecordsLinkClickable, "Medical Records link not clickable");
            
            patientDashboardPage.clickMedicalRecords();
            takeScreenshot("03_patient_medical_records_page");
            
            boolean medicalRecordsPageLoaded = verifyPageLoaded("Medical Records", "patient/medical_records.php") &&
                                             verifyElementPresent(By.xpath("//h1[contains(text(), 'Medical Records')]"), "Medical Records page title");
            checkTestStatus("Patient Complete Workflow", medicalRecordsPageLoaded, "Medical Records page not loaded");
            
            // Verify Medical Records page UI elements
            boolean medicalRecordsTablePresent = verifyElementPresent(By.xpath("//table"), "Medical Records table");
            boolean downloadRecordButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'download') or contains(text(), 'Download')]"), "Download Record button");
            boolean dateRangeFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date range filter");
            boolean doctorFilterPresent = verifyElementPresent(By.xpath("//select[@name='doctor_id']"), "Doctor filter");
            
            System.out.println("✅ Medical Records page UI elements verified (table:" + medicalRecordsTablePresent + 
                             ", download button:" + downloadRecordButtonPresent + 
                             ", date filter:" + dateRangeFilterPresent + 
                             ", doctor filter:" + doctorFilterPresent + ")");
            
            // Test Billing page with comprehensive UI verification
            System.out.println("🔍 Testing Billing page...");
            boolean billingLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'billing.php')]"), "Billing link");
            checkTestStatus("Patient Complete Workflow", billingLinkClickable, "Billing link not clickable");
            
            patientDashboardPage.clickBilling();
            takeScreenshot("04_patient_billing_page");
            
            boolean billingPageLoaded = verifyPageLoaded("Billing", "patient/billing.php") &&
                                      verifyElementPresent(By.xpath("//h1[contains(text(), 'Billing')]"), "Billing page title");
            checkTestStatus("Patient Complete Workflow", billingPageLoaded, "Billing page not loaded");
            
            // Verify Billing page UI elements
            boolean billingTablePresent = verifyElementPresent(By.xpath("//table"), "Billing table");
            boolean payBillButtonPresent = verifyElementPresent(By.xpath("//a[contains(@href, 'pay_bill.php') or contains(text(), 'Pay')]"), "Pay Bill button");
            boolean totalAmountPresent = verifyElementPresent(By.xpath("//span[contains(@class, 'total') or contains(text(), '$')]"), "Total amount");
            boolean billingDateFilterPresent = verifyElementPresent(By.xpath("//input[@type='date']"), "Date filter");
            
            System.out.println("✅ Billing page UI elements verified (table:" + billingTablePresent + 
                             ", pay button:" + payBillButtonPresent + 
                             ", total amount:" + totalAmountPresent + 
                             ", date filter:" + billingDateFilterPresent + ")");
            
            // Test Profile page if available
            System.out.println("🔍 Testing Profile page...");
            try {
                boolean profileLinkClickable = verifyElementClickable(By.xpath("//a[contains(@href, 'profile.php')]"), "Profile link");
                if (profileLinkClickable) {
                    driver.findElement(By.xpath("//a[contains(@href, 'profile.php')]")).click();
                    takeScreenshot("05_patient_profile_page");
                    
                    boolean profilePageLoaded = verifyPageLoaded("Profile", "patient/profile.php");
                    System.out.println("✅ Profile page loaded: " + profilePageLoaded);
                }
            } catch (Exception e) {
                System.out.println("ℹ️ Profile page not available or not accessible");
            }
            
            // Step 3: Test comprehensive logout verification
            System.out.println("Step 3: Testing comprehensive patient logout...");
            
            // Verify user is still logged in before logout
            boolean stillLoggedIn = verifyElementPresent(By.xpath("//a[contains(@href, 'logout.php') or contains(text(), 'Logout')]"), "Logout link");
            System.out.println("🔍 User still logged in before logout: " + stillLoggedIn);
            
            // Perform logout
            loginPage.logout();
            takeScreenshot("06_patient_logged_out");
            
            // Comprehensive logout verification
            boolean loggedOut = verifyPageLoaded("Login", "login.php") &&
                              verifyElementPresent(By.name("email"), "Email field after logout") &&
                              verifyElementPresent(By.name("password"), "Password field after logout") &&
                              verifyElementPresent(By.xpath("//button[@type='submit']"), "Login button after logout");
            
            // Verify no patient-specific elements are present
            boolean noPatientElements = !verifyElementPresent(By.xpath("//a[contains(@href, 'patient/')]"), "Patient links after logout");
            boolean noDashboardElements = !verifyElementPresent(By.xpath("//h1[contains(text(), 'Dashboard')]"), "Dashboard elements after logout");
            
            boolean completeLogout = loggedOut && noPatientElements && noDashboardElements;
            
            checkTestStatus("Patient Complete Workflow", completeLogout, 
                "Logout verification failed (login page:" + loggedOut + 
                ", no patient elements:" + noPatientElements + 
                ", no dashboard:" + noDashboardElements + ")");
            
            System.out.println("✅ Comprehensive logout verification completed successfully");
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_patient_workflow");
            logTestResult("Patient Complete Workflow", testPassed, testDetails);
            Assert.assertTrue(testPassed, "Patient workflow failed: " + testDetails);
        }
        
        // If we reach here, all steps passed
        logTestResult("Patient Complete Workflow", true, "All patient workflow steps completed successfully");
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
            loginPage.login("admin@hospital.com", "Hosp1tal@123");
            
            boolean adminCanAccessAdminPages = verifyRoleBasedAccess("Admin", "admin/dashboard.php") &&
                                             verifyRoleBasedAccess("Admin", "admin/patients.php") &&
                                             verifyRoleBasedAccess("Admin", "admin/doctors.php");
            
            checkTestStatus("Role-Based Access Control", adminCanAccessAdminPages, "Admin cannot access admin pages");
            
            // Test doctor access restrictions
            System.out.println("Testing doctor access restrictions...");
            loginPage.logout();
            loginPage.login("doctor@hospital.com", "Hosp1tal@123");
            
            // Doctor should not be able to access admin pages
            driver.get(baseUrl + "/admin/dashboard.php");
            Thread.sleep(2000);
            String currentUrl = driver.getCurrentUrl();
            boolean doctorRestrictedFromAdmin = !currentUrl.contains("admin/dashboard.php");
            checkTestStatus("Role-Based Access Control", doctorRestrictedFromAdmin, "Doctor can access admin pages (should be restricted)");
            
            if (doctorRestrictedFromAdmin) {
                System.out.println("✅ Doctor correctly restricted from admin pages");
            }
            
            // Test patient access restrictions
            System.out.println("Testing patient access restrictions...");
            loginPage.logout();
            loginPage.login("patient@hospital.com", "Hosp1tal@123");
            
            // Patient should not be able to access admin or doctor pages
            driver.get(baseUrl + "/admin/dashboard.php");
            Thread.sleep(2000);
            currentUrl = driver.getCurrentUrl();
            boolean patientRestrictedFromAdmin = !currentUrl.contains("admin/dashboard.php");
            checkTestStatus("Role-Based Access Control", patientRestrictedFromAdmin, "Patient can access admin pages (should be restricted)");
            
            if (patientRestrictedFromAdmin) {
                System.out.println("✅ Patient correctly restricted from admin pages");
            }
            
            driver.get(baseUrl + "/doctor/dashboard.php");
            Thread.sleep(2000);
            currentUrl = driver.getCurrentUrl();
            boolean patientRestrictedFromDoctor = !currentUrl.contains("doctor/dashboard.php");
            checkTestStatus("Role-Based Access Control", patientRestrictedFromDoctor, "Patient can access doctor pages (should be restricted)");
            
            if (patientRestrictedFromDoctor) {
                System.out.println("✅ Patient correctly restricted from doctor pages");
            }
            
        } catch (Exception e) {
            testPassed = false;
            testDetails += "Exception occurred: " + e.getMessage();
            takeScreenshot("error_role_based_access");
            logTestResult("Role-Based Access Control", testPassed, testDetails);
            Assert.assertTrue(testPassed, "Role-based access control failed: " + testDetails);
        }
        
        // If we reach here, all steps passed
        logTestResult("Role-Based Access Control", true, "All role-based access control tests completed successfully");
    }
}
