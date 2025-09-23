package com.hms.tests.utils;

import io.github.bonigarcia.wdm.WebDriverManager;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.JavascriptExecutor;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.chrome.ChromeOptions;
import org.openqa.selenium.firefox.FirefoxDriver;
import org.openqa.selenium.firefox.FirefoxOptions;
import org.openqa.selenium.edge.EdgeDriver;
import org.openqa.selenium.edge.EdgeOptions;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.openqa.selenium.TakesScreenshot;
import org.openqa.selenium.OutputType;
import org.testng.annotations.AfterMethod;
import org.testng.annotations.BeforeMethod;
import org.testng.annotations.Parameters;
import org.testng.annotations.Optional;

import java.time.Duration;
import java.io.File;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.text.SimpleDateFormat;
import java.util.Date;

public class BaseTest {
    protected static WebDriver driver;
    protected static WebDriverWait wait;
    protected String baseUrl = "http://localhost:8080";
    private static boolean driverInitialized = false;
    
    // Static block to add shutdown hook
    static {
        Runtime.getRuntime().addShutdownHook(new Thread(() -> {
            quitDriver();
        }));
    }
    
    @BeforeMethod
    @Parameters({"browser", "headless"})
    public void setUp(@Optional("chrome") String browser, @Optional("false") String headless) {
        // Reuse existing driver if available, otherwise create new one
        if (driver == null || !driverInitialized) {
            driver = createDriver(browser, headless);
            wait = new WebDriverWait(driver, Duration.ofSeconds(10));
            
            // Set window size for better visual testing
            if ("true".equalsIgnoreCase(headless)) {
                driver.manage().window().setSize(new org.openqa.selenium.Dimension(1920, 1080));
            } else {
                driver.manage().window().maximize();
            }
            
            driver.manage().timeouts().implicitlyWait(Duration.ofSeconds(5));
            driverInitialized = true;
        } else {
            // Clear browser state for new test
            clearBrowserState();
        }
        
        // Create screenshots directory
        createScreenshotsDirectory();
    }
    
    // Overloaded setUp method for tests that don't use parameters
    public void setUp(String testName) {
        setUp("chrome", "false"); // Default to Chrome with visible browser
    }
    
    @AfterMethod
    public void tearDown() {
        // Don't quit driver after each test - reuse it
        // Only clear browser state
        if (driver != null) {
            clearBrowserState();
        }
    }
    
    // Method to clear browser state between tests
    protected void clearBrowserState() {
        if (driver != null) {
            try {
                // Clear cookies
                driver.manage().deleteAllCookies();
                
                // Navigate to a blank page first
                driver.get("about:blank");
                
                // Wait for page to load
                Thread.sleep(1000);
                
                // Try to clear storage only if we're on a valid page
                try {
                    String currentUrl = driver.getCurrentUrl();
                    if (currentUrl != null && !currentUrl.startsWith("data:") && !currentUrl.equals("about:blank")) {
                        ((JavascriptExecutor) driver).executeScript("if (window.localStorage) window.localStorage.clear();");
                        ((JavascriptExecutor) driver).executeScript("if (window.sessionStorage) window.sessionStorage.clear();");
                    }
                } catch (Exception storageException) {
                    // Ignore storage clearing errors - they're not critical
                    System.out.println("Note: Could not clear storage (non-critical): " + storageException.getMessage());
                }
                
                // Navigate to a blank page
                driver.get("about:blank");
                
                // Wait a moment for cleanup
                Thread.sleep(500);
            } catch (Exception e) {
                System.err.println("Error clearing browser state: " + e.getMessage());
            }
        }
    }
    
    // Static method to quit driver when all tests are done
    public static void quitDriver() {
        if (driver != null) {
            try {
                driver.quit();
                driver = null;
                wait = null;
                driverInitialized = false;
            } catch (Exception e) {
                System.err.println("Error quitting driver: " + e.getMessage());
            }
        }
    }
    
    private WebDriver createDriver(String browser, String headless) {
        switch (browser.toLowerCase()) {
            case "chrome":
                return createChromeDriver(headless);
            case "firefox":
                return createFirefoxDriver(headless);
            case "edge":
                return createEdgeDriver(headless);
            default:
                return createChromeDriver(headless);
        }
    }
    
    private WebDriver createChromeDriver(String headless) {
        WebDriverManager.chromedriver().setup();
        ChromeOptions options = new ChromeOptions();
        
        if ("true".equalsIgnoreCase(headless)) {
            options.addArguments("--headless");
        }
        
        options.addArguments("--no-sandbox");
        options.addArguments("--disable-dev-shm-usage");
        options.addArguments("--window-size=1920,1080");
        options.addArguments("--disable-gpu");
        options.addArguments("--disable-extensions");
        return new ChromeDriver(options);
    }
    
    private WebDriver createFirefoxDriver(String headless) {
        WebDriverManager.firefoxdriver().setup();
        FirefoxOptions options = new FirefoxOptions();
        
        if ("true".equalsIgnoreCase(headless)) {
            options.addArguments("--headless");
        }
        
        return new FirefoxDriver(options);
    }
    
    private WebDriver createEdgeDriver(String headless) {
        WebDriverManager.edgedriver().setup();
        EdgeOptions options = new EdgeOptions();
        
        if ("true".equalsIgnoreCase(headless)) {
            options.addArguments("--headless");
        }
        
        return new EdgeDriver(options);
    }
    
    protected void navigateTo(String path) {
        driver.get(baseUrl + path);
    }
    
    protected void waitForPageLoad() {
        wait.until(webDriver -> 
            webDriver.getCurrentUrl().contains(baseUrl) && 
            ((JavascriptExecutor) webDriver).executeScript("return document.readyState").equals("complete")
        );
    }
    
    protected void takeScreenshot(String testName) {
        try {
            TakesScreenshot screenshot = (TakesScreenshot) driver;
            File sourceFile = screenshot.getScreenshotAs(OutputType.FILE);
            
            String timestamp = new SimpleDateFormat("yyyyMMdd_HHmmss").format(new Date());
            String fileName = testName + "_" + timestamp + ".png";
            Path destinationPath = Paths.get("target/screenshots/" + fileName);
            
            Files.createDirectories(destinationPath.getParent());
            Files.copy(sourceFile.toPath(), destinationPath);
            
            System.out.println("Screenshot saved: " + destinationPath.toString());
        } catch (IOException e) {
            System.err.println("Failed to take screenshot: " + e.getMessage());
        }
    }
    
    protected void takeScreenshotOnFailure(String testName) {
        takeScreenshot("FAILED_" + testName);
    }
    
    protected void takeScreenshotOnSuccess(String testName) {
        takeScreenshot("SUCCESS_" + testName);
    }
    
    private void createScreenshotsDirectory() {
        try {
            Path screenshotsDir = Paths.get("target/screenshots");
            Files.createDirectories(screenshotsDir);
        } catch (IOException e) {
            System.err.println("Failed to create screenshots directory: " + e.getMessage());
        }
    }
    
    protected void highlightElement(org.openqa.selenium.WebElement element) {
        // Highlight element for visual testing
        ((JavascriptExecutor) driver).executeScript("arguments[0].style.border='3px solid red'", element);
        try {
            Thread.sleep(1000); // Wait to see the highlight
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }
    }
    
    protected void scrollToElement(org.openqa.selenium.WebElement element) {
        // Scroll to element for better visibility
        ((JavascriptExecutor) driver).executeScript("arguments[0].scrollIntoView(true);", element);
        try {
            Thread.sleep(500); // Wait for scroll to complete
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }
    }
    
    // Enhanced UI verification methods
    protected boolean verifyPageLoaded(String expectedTitle, String expectedUrl) {
        try {
            // Wait for page to load
            wait.until(webDriver -> {
                String currentUrl = webDriver.getCurrentUrl();
                String currentTitle = webDriver.getTitle();
                boolean urlMatches = currentUrl.contains(expectedUrl);
                boolean titleMatches = currentTitle.contains(expectedTitle);
                
                System.out.println("🔍 Page verification - URL: " + currentUrl + " (contains '" + expectedUrl + "': " + urlMatches + ")");
                System.out.println("🔍 Page verification - Title: " + currentTitle + " (contains '" + expectedTitle + "': " + titleMatches + ")");
                
                return urlMatches && titleMatches;
            });
            return true;
        } catch (Exception e) {
            System.err.println("Page verification failed: " + e.getMessage());
            return false;
        }
    }
    
    protected boolean verifyElementPresent(org.openqa.selenium.By locator, String elementName) {
        try {
            wait.until(org.openqa.selenium.support.ui.ExpectedConditions.presenceOfElementLocated(locator));
            System.out.println("✅ " + elementName + " found");
            return true;
        } catch (Exception e) {
            System.err.println("❌ " + elementName + " not found: " + e.getMessage());
            return false;
        }
    }
    
    protected boolean verifyElementClickable(org.openqa.selenium.By locator, String elementName) {
        try {
            wait.until(org.openqa.selenium.support.ui.ExpectedConditions.elementToBeClickable(locator));
            System.out.println("✅ " + elementName + " is clickable");
            return true;
        } catch (Exception e) {
            System.err.println("❌ " + elementName + " not clickable: " + e.getMessage());
            return false;
        }
    }
    
    protected boolean verifyTextPresent(String expectedText, String context) {
        try {
            wait.until(webDriver -> webDriver.getPageSource().contains(expectedText));
            System.out.println("✅ Text '" + expectedText + "' found in " + context);
            return true;
        } catch (Exception e) {
            System.err.println("❌ Text '" + expectedText + "' not found in " + context);
            return false;
        }
    }
    
    protected boolean verifyRoleBasedAccess(String role, String expectedPage) {
        try {
            // Navigate to the expected page for the role
            driver.get(baseUrl + "/" + expectedPage);
            
            // Wait for page to load
            Thread.sleep(2000);
            
            // Check if we're on the correct page and not redirected to login
            String currentUrl = driver.getCurrentUrl();
            if (currentUrl.contains(expectedPage) && !currentUrl.contains("login.php")) {
                System.out.println("✅ " + role + " can access " + expectedPage);
                return true;
            } else {
                System.err.println("❌ " + role + " cannot access " + expectedPage + " (redirected to: " + currentUrl + ")");
                return false;
            }
        } catch (Exception e) {
            System.err.println("❌ Error verifying " + role + " access to " + expectedPage + ": " + e.getMessage());
            return false;
        }
    }
    
    protected void logTestResult(String testName, boolean passed, String details) {
        if (passed) {
            System.out.println("✅ " + testName + " - PASSED: " + details);
        } else {
            System.err.println("❌ " + testName + " - FAILED: " + details);
        }
    }
    
    // Comprehensive element verification for debugging
    protected void verifyPageElements(String pageName, org.openqa.selenium.By[] locators, String[] elementNames) {
        System.out.println("🔍 Verifying " + pageName + " elements...");
        boolean allElementsPresent = true;
        
        for (int i = 0; i < locators.length; i++) {
            boolean elementPresent = verifyElementPresent(locators[i], elementNames[i]);
            if (!elementPresent) {
                allElementsPresent = false;
            }
        }
        
        if (allElementsPresent) {
            System.out.println("✅ All " + pageName + " elements verified successfully");
        } else {
            System.err.println("❌ Some " + pageName + " elements are missing");
        }
    }
    
    // Method to capture page source for debugging
    protected void capturePageSource(String testName) {
        try {
            String pageSource = driver.getPageSource();
            String timestamp = new java.text.SimpleDateFormat("yyyyMMdd_HHmmss").format(new java.util.Date());
            String fileName = testName + "_page_source_" + timestamp + ".html";
            java.nio.file.Files.write(java.nio.file.Paths.get("target/screenshots/" + fileName), 
                                    pageSource.getBytes());
            System.out.println("📄 Page source captured: " + fileName);
        } catch (Exception e) {
            System.err.println("Failed to capture page source: " + e.getMessage());
        }
    }

    // Wait for a Bootstrap modal to close by ID
    protected void waitForModalToClose(String modalId) {
        try {
            wait.until(org.openqa.selenium.support.ui.ExpectedConditions.invisibilityOfElementLocated(org.openqa.selenium.By.id(modalId)));
        } catch (Exception e) {
            System.out.println("Note: Modal '" + modalId + "' may already be closed: " + e.getMessage());
        }
    }

    // Force close any open Bootstrap modals using JS and wait for none to be visible
    protected void forceCloseAllModals() {
        try {
            ((JavascriptExecutor) driver).executeScript(
                "document.querySelectorAll('.modal.show').forEach(m=>{m.classList.remove('show');m.style.display='none';});" +
                "document.querySelectorAll('.modal-backdrop').forEach(b=>b.parentNode.removeChild(b));" +
                "document.body.classList.remove('modal-open');document.body.style.removeProperty('overflow');document.body.style.removeProperty('padding-right');"
            );
        } catch (Exception ignore) {}

        try {
            wait.until(webDriver -> webDriver.findElements(org.openqa.selenium.By.cssSelector(".modal.show")).isEmpty());
        } catch (Exception e) {
            System.out.println("Note: Could not verify all modals closed: " + e.getMessage());
        }
    }
}
