"""
Laravel Login Page Automation Script
Task 2: Automate login form filling with random values

This script:
1. Opens the Laravel login page
2. Fills email and password fields with random values
3. Exits the browser

Requirements:
- Python 3.x
- Selenium: pip install selenium
- Chrome WebDriver (automatically managed by selenium 4.6+)

Usage:
    python login_automation.py
"""

from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
import random
import string
import time

def generate_random_email():
    """Generate a random email address"""
    username_length = random.randint(5, 10)
    username = ''.join(random.choices(string.ascii_lowercase + string.digits, k=username_length))
    domains = ['example.com', 'test.com', 'demo.com', 'mail.com']
    domain = random.choice(domains)
    return f"{username}@{domain}"

def generate_random_password():
    """Generate a random password"""
    password_length = random.randint(8, 12)
    characters = string.ascii_letters + string.digits + string.punctuation
    return ''.join(random.choices(characters, k=password_length))

def automate_login(url="http://localhost:8000"):
    """
    Automate the login page form filling
    
    Args:
        url (str): The URL of the Laravel login page
    """
    # Configure Chrome options
    chrome_options = Options()
    # chrome_options.add_argument('--headless')  # Uncomment to run in headless mode
    chrome_options.add_argument('--start-maximized')
    chrome_options.add_argument('--disable-blink-features=AutomationControlled')
    
    # Initialize the Chrome driver
    print("Initializing Chrome WebDriver...")
    driver = webdriver.Chrome(options=chrome_options)
    
    try:
        # Navigate to the login page
        print(f"Opening login page: {url}")
        driver.get(url)
        
        # Wait for page to load
        wait = WebDriverWait(driver, 10)
        
        # Generate random credentials
        random_email = generate_random_email()
        random_password = generate_random_password()
        
        print(f"\nGenerated random credentials:")
        print(f"Email: {random_email}")
        print(f"Password: {random_password}")
        
        # Common selectors for email/username field
        email_selectors = [
            "input[name='email']",
            "input[type='email']",
            "input[id='email']",
            "#email",
            "input[placeholder*='email' i]",
            "input[placeholder*='Email' i]"
        ]
        
        # Common selectors for password field
        password_selectors = [
            "input[name='password']",
            "input[type='password']",
            "input[id='password']",
            "#password"
        ]
        
        # Try to find and fill email field
        email_field = None
        for selector in email_selectors:
            try:
                email_field = wait.until(
                    EC.presence_of_element_located((By.CSS_SELECTOR, selector))
                )
                print(f"\nEmail field found using selector: {selector}")
                break
            except:
                continue
        
        if email_field:
            email_field.clear()
            email_field.send_keys(random_email)
            print(f"✓ Email field filled with: {random_email}")
        else:
            print("✗ Email field not found!")
        
        # Try to find and fill password field
        password_field = None
        for selector in password_selectors:
            try:
                password_field = driver.find_element(By.CSS_SELECTOR, selector)
                print(f"Password field found using selector: {selector}")
                break
            except:
                continue
        
        if password_field:
            password_field.clear()
            password_field.send_keys(random_password)
            print(f"✓ Password field filled with: {random_password}")
        else:
            print("✗ Password field not found!")
        
        # Wait a moment to see the filled form
        print("\nWaiting 3 seconds before closing...")
        time.sleep(3)
        
        print("\n✓ Automation completed successfully!")
        
    except Exception as e:
        print(f"\n✗ An error occurred: {str(e)}")
        
    finally:
        # Close the browser
        print("Closing browser...")
        driver.quit()
        print("Browser closed.")

if __name__ == "__main__":
    print("=" * 60)
    print("Laravel Login Page Automation Script")
    print("=" * 60)
    
    # You can change the URL here if your Laravel app runs on a different port
    LOGIN_URL = "http://localhost:8000"
    
    # Alternative URLs you might need:
    # LOGIN_URL = "http://127.0.0.1:8000"
    # LOGIN_URL = "http://localhost:8000/login"
    # LOGIN_URL = "http://127.0.0.1:8000/login"
    
    print(f"\nTarget URL: {LOGIN_URL}")
    print("\nNote: Make sure your Laravel application is running before executing this script!")
    print("      Run 'php artisan serve' in your Laravel project directory.\n")
    
    input("Press Enter to start automation...")
    
    automate_login(LOGIN_URL)
    
    print("\n" + "=" * 60)
    print("Script execution completed!")
    print("=" * 60)
