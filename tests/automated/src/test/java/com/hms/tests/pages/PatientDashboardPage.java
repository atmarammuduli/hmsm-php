package com.hms.tests.pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.openqa.selenium.support.ui.ExpectedConditions;

public class PatientDashboardPage {
    private WebDriver driver;
    private WebDriverWait wait;
    
    @FindBy(xpath = "//h1[contains(text(), 'Patient Dashboard')]")
    private WebElement dashboardTitle;
    
    @FindBy(xpath = "//a[contains(@href, 'appointments.php')]")
    private WebElement myAppointmentsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'medical_records.php')]")
    private WebElement medicalRecordsLink;
    
    @FindBy(xpath = "//a[contains(@href, 'billing.php')]")
    private WebElement billingLink;
    
    @FindBy(xpath = "//a[contains(@href, 'profile.php')]")
    private WebElement profileLink;
    
    public PatientDashboardPage(WebDriver driver) {
        this.driver = driver;
        this.wait = new WebDriverWait(driver, java.time.Duration.ofSeconds(10));
        PageFactory.initElements(driver, this);
    }
    
    public boolean isDashboardLoaded() {
        try {
            return dashboardTitle.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
    
    public void clickMyAppointments() {
        wait.until(ExpectedConditions.elementToBeClickable(myAppointmentsLink));
        myAppointmentsLink.click();
    }
    
    public void clickMedicalRecords() {
        wait.until(ExpectedConditions.elementToBeClickable(medicalRecordsLink));
        medicalRecordsLink.click();
    }
    
    public void clickBilling() {
        wait.until(ExpectedConditions.elementToBeClickable(billingLink));
        billingLink.click();
    }
    
    public void clickProfile() {
        wait.until(ExpectedConditions.elementToBeClickable(profileLink));
        profileLink.click();
    }
}
