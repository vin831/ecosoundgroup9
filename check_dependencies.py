#!/usr/bin/env python3
"""
Dependency checker for EcoSound WebSocket server
"""

import sys

def check_package(package_name):
    try:
        __import__(package_name)
        print(f"✓ {package_name} is installed")
        return True
    except ImportError:
        print(f"✗ {package_name} is NOT installed")
        return False

def main():
    print("Checking EcoSound WebSocket server dependencies...")
    print("=" * 50)
    
    required_packages = [
        "websockets",
        "numpy"
    ]
    
    all_good = True
    for package in required_packages:
        if not check_package(package):
            all_good = False
    
    print("\n" + "=" * 50)
    if all_good:
        print("✓ All dependencies are installed!")
        print("You can now run the WebSocket server.")
    else:
        print("✗ Some dependencies are missing.")
        print("Please install them using: pip install websockets numpy")
    
    return 0 if all_good else 1

if __name__ == "__main__":
    sys.exit(main())