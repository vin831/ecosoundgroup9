#!/usr/bin/env python3
"""
Script to install Gemini AI dependencies
"""

import subprocess
import sys

def install_package(package):
    """Install a Python package using pip."""
    try:
        subprocess.check_call([sys.executable, "-m", "pip", "install", package])
        print(f"Successfully installed {package}")
        return True
    except subprocess.CalledProcessError as e:
        print(f"Failed to install {package}: {e}")
        return False
    except Exception as e:
        print(f"Error installing {package}: {e}")
        return False

def main():
    """Install required packages for Gemini AI integration."""
    packages = [
        "google-generativeai",
        "python-dotenv"
    ]
    
    print("Installing Gemini AI dependencies...")
    
    success = True
    for package in packages:
        print(f"Installing {package}...")
        if not install_package(package):
            success = False
    
    if success:
        print("\nAll packages installed successfully!")
        print("You can now test the Gemini AI integration.")
    else:
        print("\nSome packages failed to install.")
        print("Please check your internet connection and try again.")

if __name__ == "__main__":
    main()