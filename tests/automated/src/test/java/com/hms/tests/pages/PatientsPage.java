package com.hms.tests.pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;
import java.util.List;

public class PatientsPage {
    private WebDriver driver;
    private WebDriverWait wait;
    
    @FindBy(xpath = "//h1[contains(text(), 'Patients')]")
    private WebElement pageTitle;
    
    @FindBy(xpath = "//button[contains(text(), 'Add New Patient')]")
    private WebElement addPatientButton;
    
    @FindBy(name = "name")
    private WebElement nameField;
    
    @FindBy(name = "email")
    private WebElement emailField;
    
    @FindBy(name = "contact")
    private WebElement contactField;
    
    @FindBy(name = "dob")
    private WebElement dobField;
    
    @FindBy(name = "gender")
    private WebElement genderSelect;
    
    @FindBy(name = "address")
    private WebElement addressField;
    
    @FindBy(name = "medical_history")
    private WebElement medicalHistoryField;
    
    @FindBy(xpath = "//button[@type='submit']")
    private WebElement saveButton;
    
    @FindBy(xpath = "//input[@type='search']")
    private WebElement searchField;
    
    @FindBy(xpath = "//table//tbody//tr")
    private List<WebElement> patientRows;
    
    @FindBy(className = "alert-success")
    private WebElement successMessage;
    
    @FindBy(className = "alert-danger")
    private WebElement errorMessage;
    
    public PatientsPage(WebDriver driver) {
        this.driver = driver;
        this.wait = new WebDriverWait(driver, java.time.Duration.ofSeconds(10));
        PageFactory.initElements(driver, this);
    }
    
    public boolean isPageLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(pageTitle));
            return pageTitle.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
    
    public void clickAddPatient() {
        wait.until(ExpectedConditions.elementToBeClickable(addPatientButton));
        addPatientButton.click();
    }
    
    public void fillPatientForm(String name, String email, String contact, String dob, 
                               String gender, String address, String medicalHistory) {
        wait.until(ExpectedConditions.visibilityOf(nameField));
        
        nameField.clear();
        nameField.sendKeys(name);
        
        emailField.clear();
        emailField.sendKeys(email);
        
        contactField.clear();
        contactField.sendKeys(contact);
        
        dobField.clear();
        dobField.sendKeys(dob);
        
        Select genderDropdown = new Select(genderSelect);
        genderDropdown.selectByVisibleText(gender);
        
        addressField.clear();
        addressField.sendKeys(address);
        
        medicalHistoryField.clear();
        medicalHistoryField.sendKeys(medicalHistory);
    }
    
    public void savePatient() {
        wait.until(ExpectedConditions.elementToBeClickable(saveButton));
        saveButton.click();
    }
    
    public void searchPatient(String searchTerm) {
        wait.until(ExpectedConditions.visibilityOf(searchField));
        searchField.clear();
        searchField.sendKeys(searchTerm);
    }
    
    public int getPatientCount() {
        return patientRows.size();
    }
    
    public boolean isSuccessMessageDisplayed() {
        try {
            return successMessage.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
    
    public String getSuccessMessage() {
        try {
            return successMessage.getText();
        } catch (Exception e) {
            return "";
        }
    }
    
    public boolean isErrorMessageDisplayed() {
        try {
            return errorMessage.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
    
    public String getErrorMessage() {
        try {
            return errorMessage.getText();
        } catch (Exception e) {
            return "";
        }
    }
    
    public boolean isOnPatientsPage() {
        return driver.getCurrentUrl().contains("admin/patients.php");
    }
}
