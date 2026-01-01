from playwright.sync_api import sync_playwright
import os

def run():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        page = browser.new_page()

        # Load the test file
        file_path = os.path.abspath("test_index.html")
        page.goto(f"file://{file_path}")

        # Click the search trigger first to open the modal
        page.click("#searchTrigger")

        # Wait for the modal to be visible
        page.wait_for_selector("#searchModal.active", state="visible")

        # Now click the search button inside the modal
        page.click("#navbarSearchBtn")

        browser.close()

if __name__ == "__main__":
    run()
