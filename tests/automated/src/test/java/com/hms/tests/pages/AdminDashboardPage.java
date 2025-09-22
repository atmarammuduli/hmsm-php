package com.hms.tests.pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.openqa.selenium.support.ui.ExpectedConditions;
import java.util.List;

public class AdminDashboardPage {
    private WebDriver driver;
    private WebDriverWait wait;
    
    @FindBy(xpath = "//h1[contains(text(), 'Admin Dashboard')]")
    private WebElement dashboardTitle;
    
    @FindBy(className = "card")
    private List<WebElement> statCards;
    
    @FindBy(xpath = "//a[contains(@href, 'patients.php')]")
    private WebElement patientsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'doctors.php')]")
    private WebElement doctorsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'appointments.php')]")
    private WebElement appointmentsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'medical_records.php')]")
    private WebElement medicalRecordsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'billing.php')]")
    private WebElement billingLink;
    
    @FindBy(xpath = "//a[contains(@href, 'pharmacy.php')]")
    private WebElement pharmacyLink;
    
    @FindBy(xpath = "//a[contains(@href, 'reports.php')]")
    private WebElement reportsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'logout.php')]")
    private WebElement logoutLink;
    
    public AdminDashboardPage(WebDriver driver) {
        this.driver = driver;
        this.wait = new WebDriverWait(driver, java.time.Duration.ofSeconds(10));
        PageFactory.initElements(driver, this);
    }
    
    public boolean isDashboardLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(dashboardTitle));
            return dashboardTitle.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
    
    public int getStatCardsCount() {
        return statCards.size();
    }
    
    public void clickPatients() {
        wait.until(ExpectedConditions.elementToBeClickable(patientsLink));
        patientsLink.click();
    }
    
    public void clickDoctors() {
        wait.until(ExpectedConditions.elementToBeClickable(doctorsLink));
        doctorsLink.click();
    }
    
    public void clickAppointments() {
        wait.until(ExpectedConditions.elementToBeClickable(appointmentsLink));
        appointmentsLink.click();
    }
    
    public void clickMedicalRecords() {
        wait.until(ExpectedConditions.elementToBeClickable(medicalRecordsLink));
        medicalRecordsLink.click();
    }
    
    public void clickBilling() {
        wait.until(ExpectedConditions.elementToBeClickable(billingLink));
        billingLink.click();
    }
    
    public void clickPharmacy() {
        wait.until(ExpectedConditions.elementToBeClickable(pharmacyLink));
        pharmacyLink.click();
    }
    
    public void clickReports() {
        wait.until(ExpectedConditions.elementToBeClickable(reportsLink));
        reportsLink.click();
    }
    
    public void logout() {
        wait.until(ExpectedConditions.elementToBeClickable(logoutLink));
        logoutLink.click();
    }
    
    public boolean isOnAdminDashboard() {
        return driver.getCurrentUrl().contains("admin/dashboard.php");
    }
}
