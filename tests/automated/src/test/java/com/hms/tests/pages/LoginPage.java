package com.hms.tests.pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.openqa.selenium.support.ui.ExpectedConditions;

public class LoginPage {
    private WebDriver driver;
    private WebDriverWait wait;
    
    @FindBy(name = "email")
    private WebElement emailField;
    
    @FindBy(name = "password")
    private WebElement passwordField;
    
    @FindBy(xpath = "//button[@type='submit']")
    private WebElement loginButton;
    
    @FindBy(className = "alert-danger")
    private WebElement errorMessage;
    
    @FindBy(className = "alert-success")
    private WebElement successMessage;
    
    public LoginPage(WebDriver driver) {
        this.driver = driver;
        this.wait = new WebDriverWait(driver, java.time.Duration.ofSeconds(10));
        PageFactory.initElements(driver, this);
    }
    
    public void navigateToLogin() {
        driver.get("http://localhost:8080");
        waitForPageLoad();
    }
    
    public void enterEmail(String email) {
        wait.until(ExpectedConditions.visibilityOf(emailField));
        emailField.clear();
        emailField.sendKeys(email);
    }
    
    public void enterPassword(String password) {
        wait.until(ExpectedConditions.visibilityOf(passwordField));
        passwordField.clear();
        passwordField.sendKeys(password);
    }
    
    public void clickLogin() {
        wait.until(ExpectedConditions.elementToBeClickable(loginButton));
        loginButton.click();
    }
    
    public void login(String email, String password) {
        enterEmail(email);
        enterPassword(password);
        clickLogin();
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
    
    public boolean isOnLoginPage() {
        return driver.getCurrentUrl().contains("login.php") || 
               driver.getCurrentUrl().equals("http://localhost:8080/");
    }
    
    public void waitForPageLoad() {
        wait.until(ExpectedConditions.presenceOfElementLocated(org.openqa.selenium.By.name("email")));
    }
    
    // Logout method
    public void logout() {
        driver.get("http://localhost:8080/logout.php");
        waitForPageLoad();
    }
    
    // Accessibility methods
    public void tabToEmailField() {
        emailField.sendKeys(org.openqa.selenium.Keys.TAB);
    }
    
    public void tabToPasswordField() {
        passwordField.sendKeys(org.openqa.selenium.Keys.TAB);
    }
    
    public void tabToLoginButton() {
        loginButton.sendKeys(org.openqa.selenium.Keys.TAB);
    }
    
    public void focusOnEmailField() {
        emailField.click();
    }
    
    public boolean isEmailFieldFocused() {
        return emailField.equals(driver.switchTo().activeElement());
    }
    
    public void focusOnPasswordField() {
        passwordField.click();
    }
    
    public boolean isPasswordFieldFocused() {
        return passwordField.equals(driver.switchTo().activeElement());
    }
}
